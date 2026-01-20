<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\PorosiaController;
use App\Http\Controllers\Admin\ProduktiController;
use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\MagazinaController;
use App\Models\Produkti;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});


/**
 * Rruga për Rregullimin e Plotë të Adminit (Fix Admin)
 * Kjo rruge ben:
 * 1. Zhbllokimin e IP-se (RateLimiter clear)
 * 2. Zgjerimin e kolones password ne DB
 * 3. Krijimin ose Resetimin e Adminit (admin@gmail.com / password123)
 */
Route::get('/fix-admin', function () {
    try {
        // 1. ZHBLLOKIMI (Rate Limiter)
        $ip = request()->ip();
        \Illuminate\Support\Facades\RateLimiter::clear($ip);
        \Illuminate\Support\Facades\RateLimiter::clear('login-attempts:' . $ip);
        \Illuminate\Support\Facades\RateLimiter::clear('login-attempts:admin@gmail.com');

        // 2. STRUKTURA E DATABAZES
        // Zgjerojmë kolonën password
        DB::statement("ALTER TABLE klienti MODIFY password VARCHAR(255) NOT NULL");
        
        // Shtojmë kolonën 'roli' nëse mungon
        if (!Schema::hasColumn('klienti', 'roli')) {
             DB::statement("ALTER TABLE klienti ADD roli VARCHAR(20) DEFAULT 'klient'");
        }

        // C.5: Kolonat për sigurinë (Bllokimi i llogarisë)
        if (!Schema::hasColumn('klienti', 'verification_code')) {
            DB::statement("ALTER TABLE klienti ADD verification_code VARCHAR(10) NULL");
        }
        if (!Schema::hasColumn('klienti', 'blocked_at')) {
            DB::statement("ALTER TABLE klienti ADD blocked_at TIMESTAMP NULL");
        }

        // 3. MEDIA & CONFIG
        // Pastrojmë cache-in e aplikacionit për siguri
        \Illuminate\Support\Facades\Artisan::call('optimize:clear');

        // 4. ADMIN USER
        $adminEmail = 'admin@gmail.com'; 
        $adminPass = Hash::make('password123'); // Fjalëkalimi i ri i hash-uar

        // Kontrollojmë nëse ekziston
        $k = DB::select("SELECT * FROM klienti WHERE email = ?", [$adminEmail]);

        if (count($k) > 0) {
            // Update ekzistues
            DB::update(
                "UPDATE klienti SET password = ?, roli = 'admin' WHERE email = ?", 
                [$adminPass, $adminEmail]
            );
            $msg = "Admini ekzistues u resetua.";
        } else {
            // Insert i ri
            DB::insert(
                "INSERT INTO klienti (emri, mbiemri, email, password, adresa, phone, roli) VALUES (?, ?, ?, ?, ?, ?, ?)",
                ['Admin', 'User', $adminEmail, $adminPass, 'Tirane', '0690000000', 'admin']
            );
            $msg = "Admini u krijua nga e para.";
        }

        return "
        <h1>SUKSES!</h1>
        <p>Hapat e kryer:</p>
        <ul>
            <li>IP u zhbllokua ($ip).</li>
            <li>Struktura e DB u rregullua.</li>
            <li>Cache u pastrua.</li>
            <li>$msg</li>
        </ul>
        <p><strong>Login:</strong> admin@gmail.com</p>
        <p><strong>Password:</strong> password123</p>
        <br>
        <a href='/login'>SHKO TE LOGINI</a>
        ";

    } catch (\Exception $e) {
        return "<h1>GABIM!</h1><p>" . $e->getMessage() . "</p>";
    }
});

// ROUTE PER DEBUG PËR TË PARË PSE DËSHTON LOGINI
Route::get('/debug-login', function () {
    $creds = ['email' => 'admin@gmail.com', 'password' => 'password123'];
    
    // 1. Kontrollojmë Userin
    $user = \App\Models\Klienti::where('email', 'admin@gmail.com')->first();
    echo "<h1>Debug Login</h1>";
    
    if (!$user) {
        echo "<p style='color:red'>Useri 'admin@gmail.com' nuk gjendet ne DB!</p>";
        return;
    }
    echo "<p>Useri u gjet: " . $user->emri . " (ID: " . $user->klientID . ")</p>";
    echo "<p>Hash në DB: " . $user->password . " (Gjatësia: " . strlen($user->password) . ")</p>";

    // 2. Testojmë Hashin
    if (\Illuminate\Support\Facades\Hash::check('password123', $user->password)) {
        echo "<p style='color:green'>Hash Check: SUCCESS! Fjalëkalimi përputhet.</p>";
    } else {
        echo "<p style='color:red'>Hash Check: FAIL! Fjalëkalimi nuk përputhet.</p>";
    }

    // 3. Testojmë Auth::attempt
    if (\Illuminate\Support\Facades\Auth::guard('klient')->attempt($creds)) {
        echo "<p style='color:green'>Auth::attempt: SUCCESS! Logini punon.</p>";
    } else {
        echo "<p style='color:red'>Auth::attempt: FAIL! Logini dështon te guard 'klient'.</p>";
    }

    echo "<br><a href='/fix-admin'>Rinovo Adminin (/fix-admin)</a>";
});

// DEBUG SCHEMA
Route::get('/debug-schema', function() {
    $first = \Illuminate\Support\Facades\DB::table('kategori')->first();
    return response()->json($first);
});

// --- Faqet e Autentikimit ---
// Regjistrimi
Route::get('/register', [App\Http\Controllers\Auth\RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [App\Http\Controllers\Auth\RegisterController::class, 'register']);

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
// C.5 Route për zhbllokim
Route::get('/unlock', [LoginController::class, 'showUnlockForm'])->name('unlock.form');
Route::post('/unlock', [LoginController::class, 'verifyUnlock'])->name('unlock.verify');

/**
 * GRUPI PËR KLIENTËT E LOGUAR
 * Mbrohet nga guard-i 'klient'
 */
Route::middleware('auth:klient')->group(function () {
    
    // Menuja kryesore
    Route::get('/home', function () {
        $produktet = Produkti::all(); 
        return view('home', compact('produktet'));
    })->name('home');

    // Procesimi i porosive dhe pagesave
    Route::post('/porosit', [PorosiaController::class, 'bejPorosine'])->name('porosit.bej');
    // FIX: Rruga GET për faqen e pagesës (që të punojë refresh/validation redirect)
    Route::get('/checkout', [PorosiaController::class, 'showCheckout'])->name('porosit.checkout');
    Route::post('/konfirmo-pagesen', [PorosiaController::class, 'konfirmoPagesen'])->name('porosit.konfirmo_pagesen');
    
    // Historiku i faturave (Pika B.1)
    Route::get('/historiku', [PorosiaController::class, 'historiku'])->name('porosite.historiku');

    // Menaxhimi i Magazinës (Aksesi varet nga roli)
    Route::get('/magazina', [MagazinaController::class, 'index'])->name('magazina.index');
    Route::post('/magazina/shto', [MagazinaController::class, 'shtoStok'])->name('magazina.shto');
});

/**
 * GRUPI I MBROJTUR PËR ADMININ
 * Kërkon që përdoruesi të jetë i loguar DHE të ketë rolin 'admin'
 */
Route::middleware(['auth:klient', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    
    // Dashboard kryesor i Adminit
    Route::get('/dashboard', [ProduktiController::class, 'dashboard'])->name('dashboard');

    // Menaxhimi i Produkteve (Shtim/Fshirje)
    Route::get('/produkte', [ProduktiController::class, 'index'])->name('produkte.index');
    Route::get('/produkte/create', [ProduktiController::class, 'create'])->name('produkte.create');
    Route::post('/produkte/store', [ProduktiController::class, 'store'])->name('produkte.store');
    Route::get('/produkte/{id}/edit', [ProduktiController::class, 'edit'])->name('produkte.edit');
    Route::put('/produkte/{id}', [ProduktiController::class, 'update'])->name('produkte.update');
    Route::delete('/produkte/{id}', [ProduktiController::class, 'destroy'])->name('produkte.destroy');
    
    // Menaxhimi i Kategorive
    Route::get('/kategori', [KategoriController::class, 'index'])->name('kategori.index');
    Route::post('/kategori/store', [KategoriController::class, 'store'])->name('kategori.store');
});

// --- SHPORTA (CART) ---
Route::get('/cart', [App\Http\Controllers\CartController::class, 'index'])->name('cart.index');
Route::get('/add-to-cart/{id}', [App\Http\Controllers\CartController::class, 'addToCart'])->name('cart.add');
Route::get('/cart/decrease/{id}', [App\Http\Controllers\CartController::class, 'decreaseQuantity'])->name('cart.decrease');
Route::get('/cart/remove/{id}', [App\Http\Controllers\CartController::class, 'removeFromCart'])->name('cart.remove');
Route::get('/cart/clear', [App\Http\Controllers\CartController::class, 'clearCart'])->name('cart.clear');

// Checkout nga Shporta
Route::post('/porosit-cart', [PorosiaController::class, 'processCartOrder'])->name('porosit.cart');

// PayPal Cart Routes
Route::get('/cart/paypal', [PorosiaController::class, 'showCartPayPal'])->name('porosit.cart.paypal_view');
Route::post('/cart/paypal/confirm', [PorosiaController::class, 'konfirmoCartPagesen'])->name('porosit.cart.konfirmo');
Route::get('/paypal/dashboard', [PorosiaController::class, 'showPayPalDashboard'])->name('paypal.dashboard');