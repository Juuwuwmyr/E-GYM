<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Exceptions\ThrottleRequestsException;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->append(\App\Http\Middleware\SecurityHeadersMiddleware::class);

        // Run session restore INSIDE the web group so session + cookies are available
        $middleware->web(append: [
            \App\Http\Middleware\RestoreSessionFromCookie::class,
            \App\Http\Middleware\ApplySystemTimezone::class,
        ]);

        $middleware->alias([
            'admin.auth'      => \App\Http\Middleware\AdminMiddleware::class,
            'admin.only'      => \App\Http\Middleware\AdminOnlyMiddleware::class,
            'organizer.auth'  => \App\Http\Middleware\OrganizerMiddleware::class,
            'login.throttle'  => \App\Http\Middleware\LoginThrottle::class,
            'session.timeout' => \App\Http\Middleware\SessionTimeout::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );

        $exceptions->render(function (ThrottleRequestsException $e, Request $request) {
            if ($request->routeIs('admin.login.submit', 'organizer.login.submit', 'organizer.register')) {
                $isRegister = $request->routeIs('organizer.register');
                $message = $isRegister
                    ? 'Too many registration attempts. Please try again later.'
                    : 'Too many login attempts. Please try again later.';

                if ($request->expectsJson()) {
                    return response()->json(['message' => $message], 429);
                }

                return back()
                    ->withInput($request->except('password', 'password_confirmation'))
                    ->with('error', $message)
                    ->with('auth_tab', $isRegister ? 'register' : 'login');
            }

            return null;
        });
    })->create();
