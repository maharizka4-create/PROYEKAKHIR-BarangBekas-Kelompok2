<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CekAksesAdmin
{
    public function handle(Request $request, Closure $next, string $akses): Response
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $email = strtolower(auth()->user()->email);

        if ($akses === 'admin' && $email !== 'admin@example.com') {
            abort(403, 'Anda tidak memiliki akses ke halaman Admin.');
        }

        if ($akses === 'keuangan' && $email !== 'keuangan@example.com') {
            abort(403, 'Anda tidak memiliki akses ke halaman Admin Keuangan.');
        }

        return $next($request);
    }
}