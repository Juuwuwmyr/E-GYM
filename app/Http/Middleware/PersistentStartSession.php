<?php

namespace App\Http\Middleware;

use Illuminate\Session\Middleware\StartSession;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Extends Laravel's StartSession to stamp an explicit Max-Age on the
 * session cookie so it survives browser close/tab close.
 *
 * Without this, Laravel sets no Max-Age and browsers treat the cookie
 * as a "session cookie" — deleted the moment the browser closes.
 */
class PersistentStartSession extends StartSession
{
    public function handleStatefulRequest(Request $request, $session, \Closure $next): Response
    {
        $response = parent::handleStatefulRequest($request, $session, $next);

        // Find the session cookie in the response and stamp Max-Age on it
        $sessionCookieName = config('session.cookie');
        $lifetimeMinutes   = (int) config('session.lifetime', 10080);
        $lifetimeSeconds   = $lifetimeMinutes * 60;

        foreach ($response->headers->getCookies() as $cookie) {
            if ($cookie->getName() === $sessionCookieName && $cookie->getExpiresTime() === 0) {
                // Replace the session cookie with one that has an explicit expiry
                $response->headers->removeCookie(
                    $cookie->getName(),
                    $cookie->getPath(),
                    $cookie->getDomain()
                );
                $response->headers->setCookie(
                    new \Symfony\Component\HttpFoundation\Cookie(
                        $cookie->getName(),
                        $cookie->getValue(),
                        time() + $lifetimeSeconds,   // Explicit Max-Age
                        $cookie->getPath(),
                        $cookie->getDomain(),
                        $cookie->isSecure(),
                        $cookie->isHttpOnly(),
                        $cookie->isRaw(),
                        $cookie->getSameSite()
                    )
                );
            }
        }

        return $response;
    }
}
