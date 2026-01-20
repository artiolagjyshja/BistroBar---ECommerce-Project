<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckAdmin {
    public function handle(Request $request, Closure $next) {
        // Kontrollojmë nëse përdoruesi është i loguar dhe nëse ka rolin 'admin'
        if (Auth::guard('klient')->check() && Auth::guard('klient')->user()->roli === 'admin') {
            return $next($request);
        }

        // Nëse nuk është admin, ktheje te home me mesazh gabimi (Pika C.2)
        return redirect('/home')->with('error', 'Nuk keni privilegje administratori!');
    }
}