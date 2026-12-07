<?php

namespace App\Console\Commands;

use App\Support\WebPushService;
use Illuminate\Console\Command;

class GenerateVapidKeysCommand extends Command
{
    protected $signature = 'pwa:vapid-keys
        {--show : Display the keys instead of modifying .env}
        {--force : Overwrite existing VAPID keys in .env}
        {--subject=mailto:admin@mgso.gov.ph : Contact mailto: or https:// URL for VAPID claims}';

    protected $description = 'Generate ECDSA P-256 VAPID keys for PWA Web Push notifications';

    public function handle(): int
    {
        $keys    = WebPushService::generateVapidKeys();
        $subject = (string) $this->option('subject');

        if ($this->option('show')) {
            $this->line('VAPID_SUBJECT="' . $subject . '"');
            $this->line('VAPID_PUBLIC_KEY=' . $keys['public_key']);
            $this->line('VAPID_PRIVATE_KEY=' . $keys['private_key']);
            return self::SUCCESS;
        }

        $envPath = base_path('.env');
        if (!is_file($envPath)) {
            $this->warn('.env file not found. Here are your generated VAPID keys:');
            $this->line('VAPID_SUBJECT="' . $subject . '"');
            $this->line('VAPID_PUBLIC_KEY=' . $keys['public_key']);
            $this->line('VAPID_PRIVATE_KEY=' . $keys['private_key']);
            return self::SUCCESS;
        }

        $env = (string) file_get_contents($envPath);
        if (!$this->option('force') && preg_match('/^VAPID_PUBLIC_KEY=\S+/m', $env) && preg_match('/^VAPID_PRIVATE_KEY=\S+/m', $env)) {
            $this->info('VAPID keys already exist in .env. Use --force to regenerate or --show to print a new pair.');
            return self::SUCCESS;
        }

        $env = $this->upsertEnv($env, 'VAPID_SUBJECT', '"' . $subject . '"');
        $env = $this->upsertEnv($env, 'VAPID_PUBLIC_KEY', $keys['public_key']);
        $env = $this->upsertEnv($env, 'VAPID_PRIVATE_KEY', $keys['private_key']);

        file_put_contents($envPath, $env);

        $this->info('VAPID keys generated and written to .env.');
        $this->line('VAPID_PUBLIC_KEY=' . $keys['public_key']);

        return self::SUCCESS;
    }

    private function upsertEnv(string $contents, string $key, string $value): string
    {
        $line = $key . '=' . $value;
        if (preg_match('/^' . preg_quote($key, '/') . '=.*$/m', $contents)) {
            return (string) preg_replace('/^' . preg_quote($key, '/') . '=.*$/m', $line, $contents, 1);
        }

        return rtrim($contents, "\r\n") . PHP_EOL . $line . PHP_EOL;
    }
}
