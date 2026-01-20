<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        // Kontrollojmë nëse përdoruesi është loguar dhe ka rolin admin
        if (Auth::guard('klient')->check() && Auth::guard('klient')->user()->roli === 'admin') {
            $response = $next($request);
            
            // C.2 & C.1: Parandalimi i Caching (Back History)
            return $response->header('Cache-Control', 'nocache, no-store, max-age=0, must-revalidate')
                            ->header('Pragma', 'no-cache')
                            ->header('Expires', 'Sun, 02 Jan 1990 00:00:00 GMT');
        }

        return redirect('/login')->with('error', 'Kjo faqe lejohet vetëm për administratorët.');
    }
}