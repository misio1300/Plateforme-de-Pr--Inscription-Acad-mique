<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class RedirectIfAuthenticatedCustom
{
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check()) {

            $role = Auth::user()->role?->value ?? 'CANDIDAT';

            return match ($role) {
                'SUPERADMIN' => redirect()->route('superadmin.dashboard.index'),
                'ADMIN' => redirect()->route('admin.candidatures.index'),
                default => redirect()->route('candidat.dashboard'),
            };
        }

        return $next($request);
    }
}
