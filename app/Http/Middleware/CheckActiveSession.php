<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\SessionInscription;

class CheckActiveSession
{
    public function handle(Request $request, Closure $next): Response
    {
        $sessionActive = SessionInscription::where('est_active', true)->first();

        if (!$sessionActive) {
            return redirect('/')->with('error', 'Les inscriptions sont fermées ou ne sont pas encore ouvertes.');
        }

        
        $request->merge(['active_session' => $sessionActive]);

        return $next($request);
    }
}