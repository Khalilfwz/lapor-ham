<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdminMfaVerified
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! Auth::check()) {
            return redirect()->route('login');
        }

        if (Auth::user()->role !== 'admin') {
            abort(403, 'Akses ditolak.');
        }

        if ($request->session()->get('admin_mfa_verified') !== true) {
            return redirect()->route('admin.mfa.show');
        }

        return $next($request);
    }
}