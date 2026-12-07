<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class WebPushService
{
    private const P256_SPKI_PREFIX = '3059301306072a8648ce3d020106082a8648ce3d030107034200';
    private const P256_OID_DER     = '06082a8648ce3d030107';

    public static function publicKey(): ?string
    {
        $key = trim((string) config('services.vapid.public_key', ''));
        return $key !== '' ? $key : null;
    }

    public static function isConfigured(): bool
    {
        return self::publicKey() !== null
            && trim((string) config('services.vapid.private_key', '')) !== '';
    }

    /**
     * Generate a fresh P-256 ECDSA VAPID keypair encoded in unpadded base64url.
     *
     * @return array{public_key: string, private_key: string}
     */
    public static function generateVapidKeys(): array
    {
        $res = self::newEcKey();
        if ($res === false) {
            throw new \RuntimeException('Unable to generate EC P-256 keypair via OpenSSL.');
        }

        $details = openssl_pkey_get_details($res);
        if (!is_array($details) || empty($details['ec']['x']) || empty($details['ec']['y']) || empty($details['ec']['d'])) {
            throw new \RuntimeException('OpenSSL did not return expected EC parameters.');
        }

        $x = str_pad($details['ec']['x'], 32, "\x00", STR_PAD_LEFT);
        $y = str_pad($details['ec']['y'], 32, "\x00", STR_PAD_LEFT);
        $d = str_pad($details['ec']['d'], 32, "\x00", STR_PAD_LEFT);

        return [
            'public_key'  => self::base64UrlEncode("\x04" . $x . $y),
            'private_key' => self::base64UrlEncode($d),
        ];
    }

    /**
     * Send push notifications to all active subscriptions of a specific user+role.
     */
    public static function sendToUser(int $userId, string $role, array $payload): int
    {
        if (!self::isConfigured() || !Schema::hasTable('push_subscriptions')) {
            return 0;
        }

        $subs = DB::table('push_subscriptions')
            ->where('user_id', $userId)
            ->where('user_role', $role)
            ->get()
            ->all();

        return self::sendToSubscriptions($subs, $payload);
    }

    /**
     * Send push notifications to all active admin subscribers.
     */
    public static function sendToAdmins(array $payload): int
    {
        if (!self::isConfigured() || !Schema::hasTable('push_subscriptions')) {
            return 0;
        }

        $subs = DB::table('push_subscriptions')
            ->where('user_role', 'admin')
            ->get()
            ->all();

        return self::sendToSubscriptions($subs, $payload);
    }

    /**
     * Send a Web Push message to a batch of subscription rows using cURL multi.
     *
     * @param  array<int, object>  $subscriptions
     */
    public static function sendToSubscriptions(array $subscriptions, array $payload): int
    {
        if (empty($subscriptions) || !self::isConfigured() || !function_exists('curl_init')) {
            return 0;
        }

        $publicKey  = trim((string) config('services.vapid.public_key'));
        $privateKey = trim((string) config('services.vapid.private_key'));
        $subject    = trim((string) config('services.vapid.subject', 'mailto:admin@mgso.gov.ph'));
        $json       = json_encode($payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        if ($json === false) {
            return 0;
        }

        $mh      = curl_multi_init();
        $handles = [];
        $seenEndpoints = [];

        foreach ($subscriptions as $sub) {
            if (empty($sub->endpoint) || empty($sub->public_key) || empty($sub->auth_token)) {
                continue;
            }
            $epKey = hash('sha256', (string) $sub->endpoint);
            if (isset($seenEndpoints[$epKey])) {
                continue;
            }
            $seenEndpoints[$epKey] = true;

            try {
                $body = self::encryptPayload($json, (string) $sub->public_key, (string) $sub->auth_token);
                if ($body === null) {
                    continue;
                }
                $authHeader = self::buildVapidAuthHeader((string) $sub->endpoint, $subject, $publicKey, $privateKey);
            } catch (\Throwable) {
                continue;
            }

            $ch = curl_init((string) $sub->endpoint);
            curl_setopt_array($ch, [
                CURLOPT_POST           => true,
                CURLOPT_POSTFIELDS     => $body,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_CONNECTTIMEOUT => 5,
                CURLOPT_TIMEOUT        => 8,
                CURLOPT_HTTPHEADER     => [
                    'Content-Type: application/octet-stream',
                    'Content-Encoding: aes128gcm',
                    'TTL: 86400',
                    'Urgency: high',
                    'Authorization: ' . $authHeader,
                    'Content-Length: ' . strlen($body),
                ],
            ]);

            curl_multi_add_handle($mh, $ch);
            $handles[] = ['ch' => $ch, 'sub' => $sub];
        }

        if (empty($handles)) {
            curl_multi_close($mh);
            return 0;
        }

        do {
            $status = curl_multi_exec($mh, $active);
            if ($active) {
                curl_multi_select($mh, 1.0);
            }
        } while ($active && $status === CURLM_OK);

        $sentCount  = 0;
        $expiredIds = [];
        $sentIds    = [];

        foreach ($handles as $item) {
            $ch   = $item['ch'];
            $sub  = $item['sub'];
            $code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);

            if ($code >= 200 && $code < 300) {
                $sentCount++;
                if (isset($sub->id)) {
                    $sentIds[] = (int) $sub->id;
                }
            } elseif (in_array($code, [404, 410], true) && isset($sub->id)) {
                $expiredIds[] = (int) $sub->id;
            }

            curl_multi_remove_handle($mh, $ch);
            curl_close($ch);
        }

        curl_multi_close($mh);

        if (!empty($expiredIds)) {
            try {
                DB::table('push_subscriptions')->whereIn('id', $expiredIds)->delete();
            } catch (\Throwable) {}
        }

        if (!empty($sentIds)) {
            try {
                DB::table('push_subscriptions')->whereIn('id', $sentIds)->update(['last_sent_at' => now()]);
            } catch (\Throwable) {}
        }

        return $sentCount;
    }

    /**
     * Encrypt payload according to RFC 8291 (aes128gcm content encoding).
     */
    public static function encryptPayload(string $payload, string $p256dhB64, string $authB64): ?string
    {
        $uaPublic   = self::base64UrlDecode($p256dhB64);
        $authSecret = self::base64UrlDecode($authB64);

        if ($uaPublic === false || strlen($uaPublic) !== 65 || $uaPublic[0] !== "\x04") {
            return null;
        }
        if ($authSecret === false || strlen($authSecret) !== 16) {
            return null;
        }

        $asKey = self::newEcKey();
        if ($asKey === false) {
            return null;
        }

        $asDetails = openssl_pkey_get_details($asKey);
        if (!is_array($asDetails) || empty($asDetails['ec']['x']) || empty($asDetails['ec']['y'])) {
            return null;
        }
        $asPublic = "\x04"
            . str_pad($asDetails['ec']['x'], 32, "\x00", STR_PAD_LEFT)
            . str_pad($asDetails['ec']['y'], 32, "\x00", STR_PAD_LEFT);

        $peerPem = self::publicKeyToPem($uaPublic);
        $peerKey = openssl_pkey_get_public($peerPem);
        if ($peerKey === false) {
            return null;
        }

        $sharedSecret = openssl_pkey_derive($peerKey, $asKey, 32);
        if ($sharedSecret === false || $sharedSecret === '') {
            return null;
        }
        $sharedSecret = str_pad($sharedSecret, 32, "\x00", STR_PAD_LEFT);

        $salt    = random_bytes(16);
        $ikmInfo = "WebPush: info\x00" . $uaPublic . $asPublic;
        $ikm     = hash_hkdf('sha256', $sharedSecret, 32, $ikmInfo, $authSecret);
        $cek     = hash_hkdf('sha256', $ikm, 16, "Content-Encoding: aes128gcm\x00", $salt);
        $nonce   = hash_hkdf('sha256', $ikm, 12, "Content-Encoding: nonce\x00", $salt);

        $padded = $payload . "\x02";
        $tag    = '';
        $cipher = openssl_encrypt($padded, 'aes-128-gcm', $cek, OPENSSL_RAW_DATA, $nonce, $tag, '', 16);
        if ($cipher === false || strlen($tag) !== 16) {
            return null;
        }

        $header = $salt . pack('N', 4096) . chr(strlen($asPublic)) . $asPublic;

        return $header . $cipher . $tag;
    }

    /**
     * Build RFC 8292 VAPID Authorization header using ES256 JWT.
     */
    public static function buildVapidAuthHeader(string $endpoint, string $subject, string $publicKeyB64, string $privateKeyB64): string
    {
        $parts = parse_url($endpoint);
        if (empty($parts['scheme']) || empty($parts['host'])) {
            throw new \InvalidArgumentException('Invalid push endpoint URL.');
        }

        $audience = $parts['scheme'] . '://' . $parts['host'] . (isset($parts['port']) ? ':' . $parts['port'] : '');
        if (!str_starts_with($subject, 'mailto:') && !str_starts_with($subject, 'https://')) {
            $subject = 'mailto:admin@mgso.gov.ph';
        }

        $header = self::base64UrlEncode(json_encode(['typ' => 'JWT', 'alg' => 'ES256']));
        $claims = self::base64UrlEncode(json_encode([
            'aud' => $audience,
            'exp' => time() + 43200,
            'sub' => $subject,
        ], JSON_UNESCAPED_SLASHES));

        $signingInput = $header . '.' . $claims;

        $rawPub  = self::base64UrlDecode($publicKeyB64);
        $rawPriv = self::base64UrlDecode($privateKeyB64);
        if ($rawPub === false || strlen($rawPub) !== 65 || $rawPriv === false) {
            throw new \RuntimeException('Invalid VAPID key format.');
        }
        $rawPriv = str_pad($rawPriv, 32, "\x00", STR_PAD_LEFT);

        $ecPem = self::sec1PrivateKeyToPem($rawPriv, $rawPub);
        $ecKey = openssl_pkey_get_private($ecPem);
        if ($ecKey === false) {
            throw new \RuntimeException('Unable to load VAPID private key.');
        }

        $derSig = '';
        if (!openssl_sign($signingInput, $derSig, $ecKey, OPENSSL_ALGO_SHA256)) {
            throw new \RuntimeException('Failed to sign VAPID JWT.');
        }

        $rawSig = self::derSignatureToRaw($derSig);
        $jwt    = $signingInput . '.' . self::base64UrlEncode($rawSig);

        return 'vapid t=' . $jwt . ', k=' . $publicKeyB64;
    }

    public static function publicKeyToPem(string $rawUncompressedPublicKey): string
    {
        $der = hex2bin(self::P256_SPKI_PREFIX) . $rawUncompressedPublicKey;
        return "-----BEGIN PUBLIC KEY-----\n" . chunk_split(base64_encode($der), 64, "\n") . "-----END PUBLIC KEY-----\n";
    }

    private static function sec1PrivateKeyToPem(string $rawPriv, string $rawPub): string
    {
        $seq = "\x02\x01\x01"
            . "\x04\x20" . $rawPriv
            . "\xa0\x0a" . hex2bin(self::P256_OID_DER)
            . "\xa1\x44\x03\x42\x00" . $rawPub;

        $der = "\x30" . chr(strlen($seq)) . $seq;

        return "-----BEGIN EC PRIVATE KEY-----\n"
            . chunk_split(base64_encode($der), 64, "\n")
            . "-----END EC PRIVATE KEY-----\n";
    }

    private static function derSignatureToRaw(string $der): string
    {
        $offset = 2;
        if (ord($der[1]) & 0x80) {
            $offset += (ord($der[1]) & 0x7f);
        }

        if (ord($der[$offset]) !== 0x02) {
            throw new \RuntimeException('Invalid ECDSA DER signature (R tag).');
        }
        $rLen = ord($der[$offset + 1]);
        $r    = substr($der, $offset + 2, $rLen);
        $offset += 2 + $rLen;

        if (ord($der[$offset]) !== 0x02) {
            throw new \RuntimeException('Invalid ECDSA DER signature (S tag).');
        }
        $sLen = ord($der[$offset + 1]);
        $s    = substr($der, $offset + 2, $sLen);

        $r = substr(str_pad(ltrim($r, "\x00"), 32, "\x00", STR_PAD_LEFT), -32);
        $s = substr(str_pad(ltrim($s, "\x00"), 32, "\x00", STR_PAD_LEFT), -32);

        return $r . $s;
    }

    private static function newEcKey(): \OpenSSLAsymmetricKey|false
    {
        $opts = [
            'curve_name'       => 'prime256v1',
            'private_key_type' => OPENSSL_KEYTYPE_EC,
        ];

        $res = @openssl_pkey_new($opts);
        if ($res !== false) {
            return $res;
        }

        $candidates = [
            dirname(PHP_BINARY) . '/extras/ssl/openssl.cnf',
            dirname(PHP_BINARY) . '/openssl.cnf',
            dirname(dirname(PHP_BINARY)) . '/extras/ssl/openssl.cnf',
            '/etc/ssl/openssl.cnf',
            '/etc/pki/tls/openssl.cnf',
        ];
        foreach ($candidates as $cnf) {
            if (is_file($cnf)) {
                $opts['config'] = $cnf;
                $res = @openssl_pkey_new($opts);
                if ($res !== false) {
                    return $res;
                }
            }
        }

        return false;
    }

    public static function base64UrlEncode(string $data): string
    {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }

    public static function base64UrlDecode(string $data): string|false
    {
        $pad = strlen($data) % 4;
        if ($pad > 0) {
            $data .= str_repeat('=', 4 - $pad);
        }
        return base64_decode(strtr($data, '-_', '+/'), true);
    }
}
