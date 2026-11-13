<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // Jika belum login, arahkan ke halaman login
        if (!auth()->check()) {
            return redirect('/login');
        }

        $user = auth()->user();

        // Cek apakah role user saat ini diizinkan
        if (in_array($user->role, $roles)) {
            return $next($request);
        }

        // Jika tidak punya akses, tampilkan error 403
        abort(403, 'Unauthorized action.');
    }
}