<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

//middleware //verifikasi
class EnsureAlumniVerified
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login');
        }

        // admin tetap diizinkan melewati middleware ini untuk fitur bersama seperti direktori
        if ($user->role === 'admin') {
            return $next($request);
        }

        if ($user->alumniProfile?->status_verifikasi !== 'verified') {
            return redirect()->route('alumni.status');
        }

        return $next($request);
    }
}
