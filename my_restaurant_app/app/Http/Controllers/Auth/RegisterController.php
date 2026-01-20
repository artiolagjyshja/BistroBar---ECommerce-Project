<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Klienti;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class RegisterController extends Controller
{
    // Shfaq formën e regjistrimit
    public function showRegistrationForm() {
        return view('auth.register');
    }

    // Përpunon regjistrimin
    public function register(Request $request) {
        $request->validate([
            'emri' => 'required|string|max:50',
            'mbiemri' => 'required|string|max:50',
            'email' => 'required|email|unique:klienti,email',
            'password' => 'required|min:6|confirmed',
            'adresa' => 'required|string',
            'phone' => 'required|string|max:20',
        ], [
            'email.unique' => 'Ky email ekziston tashmë.',
            'password.confirmed' => 'Fjalëkalimet nuk përputhen.',
            'password.min' => 'Fjalëkalimi duhet të ketë të paktën 6 karaktere.'
        ]);

        // Krijimi i Klientit
        $user = Klienti::create([
            'emri' => $request->emri,
            'mbiemri' => $request->mbiemri,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'adresa' => $request->adresa,
            'phone' => $request->phone,
            'roli' => 'klient'
        ]);

        // Auto Login
        Auth::guard('klient')->login($user);

        return redirect()->route('home')->with('success', 'Regjistrimi u krye me sukses!');
    }
}
