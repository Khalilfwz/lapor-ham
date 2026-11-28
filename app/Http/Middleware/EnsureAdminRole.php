<?php

namespace App\Http\Middleware;

use App\Services\SecurityLogger;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdminRole
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! Auth::check()) {
            return redirect()->route('login');
        }

        if (Auth::user()->role !== 'admin') {
            SecurityLogger::log(
                'UNAUTHORIZED_ACCESS_403',
                'Pengguna non-admin mencoba mengakses rute admin: /' . ltrim($request->path(), '/'),
                Auth::id(),
                Auth::user()->email,
                $request->ip()
            );

            abort(403, 'Akses ditolak. Halaman ini hanya dapat diakses oleh Admin Verifikator HAM.');
        }

        return $next($request);
    }
}