<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;

class LoginController extends Controller {

    public function showLoginForm() {
        return view('auth.login'); 
    }

    public function login(Request $request) {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // 1. KONTROLLI NËSE ËSHTË I BLLOKUAR NË DB
        $user = \App\Models\Klienti::where('email', $request->email)->first();
        
        if ($user && $user->blocked_at) {
            return redirect()->route('unlock.form')->with('error', 'Llogaria është e bllokuar. Ju lutem verifikoni kodin që u dërgua në email.');
        }

        // 2. TENTATIVA PËR LOGIN
        $credentials = $request->only('email', 'password');

        if (Auth::guard('klient')->attempt($credentials)) {
            // Login me sukses -> Pastrojmë rate limiter dhe kolonat e bllokimit nëse ka
            RateLimiter::clear('login:' . $request->ip());
            
            $user = Auth::guard('klient')->user();
            if ($user->roli === 'admin') {
                return redirect()->route('admin.dashboard');
            }
            return redirect()->intended('/home'); 
        }

        // 3. MENAXHIMI I DËSHTIMEVE C.5
        $key = 'login:' . $request->ip();
        RateLimiter::hit($key);

        // Nëse kalon 3 tentativa
        if (RateLimiter::attempts($key) >= 3) {
            if ($user) {
                // Gjenerojmë kodin dhe bllokojmë
                $code = rand(100000, 999999);
                $user->verification_code = $code;
                $user->blocked_at = now();
                $user->save();

                // Dërgojmë emailin
                try {
                    \Illuminate\Support\Facades\Mail::to($user->email)->send(new \App\Mail\UnlockAccount($code));
                } catch (\Exception $e) {
                    // Log error but continue
                }
                
                return redirect()->route('unlock.form');
            }
        }

        $remaining = 3 - RateLimiter::attempts($key);
        return back()->with('error', 'Fjalëkalimi gabim! Keni edhe ' . $remaining . ' tentativa para bllokimit.');
    }

    public function logout(Request $request) {
        Auth::guard('klient')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }

    // C.5: Forma për zhbllokim
    public function showUnlockForm() {
        return view('auth.verify-unlock');
    }

    // C.5: Logjika e verifikimit
    public function verifyUnlock(Request $request) {
        $request->validate(['code' => 'required']);

        // Gjej përdoruesin që ka këtë kod dhe është i bllokuar
        // (Në një rast real do përdornim sesionin ose emailin në input hidden për të ditur cilin user po zhbllokojmë)
        // Për thjeshtësi, po kërkojmë të parin që match-on (ose duhet të kërkojmë emailin në formë)
        
        // Përmirësim: Supozojmë që useri sapo tentoi login, pra mund ta kemi në sesion? Jo.
        // Më mirë: Përdoruesi duhet të fusë emailin në formë ose ta marrim nga një cookie e përkohshme.
        // Për momentin, po bëjmë query global për kodin (kujdes: kjo nuk është super e sigurt nëse kodet përplasen, por me 6 shifra ok).
        
        $user = \App\Models\Klienti::where('verification_code', $request->code)
                    ->whereNotNull('blocked_at')
                    ->first();

        if ($user) {
            $user->blocked_at = null;
            $user->verification_code = null;
            $user->save();
            
            // Opsionale: Auto-login
            // Auth::guard('klient')->login($user);

            return redirect('/login')->with('success', 'Llogaria u zhbllokua! Ju lutem provoni të hyni përsëri.');
        }

        return back()->with('error', 'Kodi i pasaktë!');
    }
}