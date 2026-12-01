<?php

use App\Http\Middleware\CheckRole;
use App\Http\Middleware\EnsureAlumniVerified;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

//middleware
return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'role' => CheckRole::class,
            'alumni.verified' => EnsureAlumniVerified::class,
        ]);

        // arahkan tamu yang belum login ke halaman login dan pengguna login ke beranda
        $middleware->redirectGuestsTo(fn () => route('login'));
        $middleware->redirectUsersTo(function (Request $request) {
            $user = $request->user();
            if ($user?->role === 'admin') {
                return route('admin.dashboard');
            }
            if ($user?->alumniProfile?->status_verifikasi !== 'verified') {
                return route('alumni.status');
            }

            return route('home');
        });
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
