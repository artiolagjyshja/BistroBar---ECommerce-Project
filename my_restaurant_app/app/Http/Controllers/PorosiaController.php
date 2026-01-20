<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Produkti;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt; // PIKA B.4: Enkriptimi

class PorosiaController extends Controller
{
    // HAPI 1: Kontrolli fillestar kur klikohet "Bli Tani" te Menuja
    public function bejPorosine(Request $request)
    {
        $produkti = Produkti::find($request->produktID);

        // Kontrolli i stokut (Pika A.6)
        if (!$produkti || $produkti->sasia < 1) {
            return back()->with('error', 'Nuk ka mjaftueshëm stok!');
        }

        // Nëse zgjedh PayPal, e dërgojmë te faqja e kartës (Pika A.5)
        // FIX: Përdorim Redirect te rruga GET që të mos prishet nga Refresh/Back
        if ($request->metodaPageses == 'paypal') {
            return redirect()->route('porosit.checkout', [
                'produktID' => $request->produktID,
                'adresaDorezimit' => $request->adresaDorezimit
            ]);
        }

        // Nëse është Cash, vazhdon direkt me transaksionin
        return $this->procesoTransaksionin($request, 'cash');
    }

    // FIX: Metoda e re për shfaqjen e formës PayPal (GET)
    public function showCheckout(Request $request) {
        $produktID = $request->query('produktID');
        $adresa = $request->query('adresaDorezimit');

        if (!$produktID) {
            return redirect()->route('home')->with('error', 'Mungojnë të dhënat e porosisë.');
        }

        return view('paypal', [
            'produktID' => $produktID,
            'adresaDorezimit' => $adresa
        ]);
    }

    // HAPI 2: Procesimi i të dhënave të kartës me MESAZHE NË SHQIP (Pika C.3)
    public function konfirmoPagesen(Request $request)
    {
        // Validimi me mesazhe të personalizuara në shqip
        $request->validate([
            'nr_kartes' => 'required|numeric|digits:16',
            'pin' => 'required|numeric|digits:4',
            'produktID' => 'required|exists:produkt,produktID'
        ], [
            'nr_kartes.numeric' => 'Numri i kartës duhet të jetë vetëm numra (pa hapësira).',
            'nr_kartes.digits' => 'Numri i kartës duhet të jetë saktësisht 16 numra.',
            'pin.numeric' => 'PIN-i duhet të jetë vetëm numra.',
            'pin.digits' => 'PIN-i duhet të jetë saktësisht 4 numra.',
        ]);

        // Enkriptimi i PIN-it (Pika B.4)
        $pinEnkriptuar = Crypt::encryptString($request->pin);

        // Kalojmë te transaksioni final
        return $this->procesoTransaksionin($request, 'paypal');
    }

    // FUNKSIONI QË KRYEN VEPRIMET NË DATABAZË (Pika B.2, B.3, A.6)
    private function procesoTransaksionin($request, $metoda)
    {
        $produkti = Produkti::find($request->produktID);

        // NISJA E TRANSAKSIONIT (Pika B.2)
        DB::beginTransaction();

        try {
            // 1. Krijo Porosinë
            $porosiID = DB::table('porosi')->insertGetId([
                'klientID' => Auth::guard('klient')->id(),
                'adresaDorezimit' => $request->adresaDorezimit ?? 'Adresë e paracaktuar',
                'statusi' => 'ne_pritje',
                'dataPorosise' => now()
            ]);

            // 2. Ruaj Detajet e Porosisë
            DB::table('porosi_detaje')->insert([
                'porosiID' => $porosiID,
                'produktID' => $request->produktID,
                'sasia' => 1,
                'cmimiNjesi' => $produkti->cmimi
            ]);

            // 3. Gjenero Faturën
            DB::table('fature')->insert([
                'porosiID' => $porosiID,
                'totali' => $produkti->cmimi,
                'metodaPageses' => ($metoda == 'paypal') ? 2 : 1,
                'tipiFatures' => 1,
                'dateKrijimi' => now()
            ]);

            // 4. THIRR PROCEDURËN SQL (Pika B.3)
            DB::statement("CALL LlogaritFaturen(?)", [$porosiID]);

            // 5. ZBRIT STOKUN (Pika A.6)
            $produkti->decrement('sasia', 1);

            DB::commit();
            return redirect('/home')->with('success', 'Porosia u krye me sukses!');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect('/home')->with('error', 'Gabim: ' . $e->getMessage());
        }
    }

    // SHFAQJA E HISTORIKUT (Pika B.1 - JOIN)
    public function historiku()
    {
        $klientID = Auth::guard('klient')->id();
        
        $porosite = DB::table('porosi')
            ->join('fature', 'porosi.porosiID', '=', 'fature.porosiID')
            ->where('porosi.klientID', $klientID)
            ->select('porosi.*', 'fature.totali', 'fature.dateKrijimi')
            ->orderBy('porosi.dataPorosise', 'desc')
            ->get();

        return view('historiku', compact('porosite'));
    }

    // PËRPUNIMI I POROSISË NGA SHPORTA (CART)
    public function processCartOrder(Request $request) {
        $cart = session()->get('cart');
        
        if(!$cart || count($cart) == 0) {
            return back()->with('error', 'Shporta është bosh!');
        }

        // HAPI 1: Kontrollojme Metoden e Pageses
        if ($request->metodaPageses == 'paypal') {
            // Ruajme adresen ne session per ta perdorur pas valdidimit te kartes
            session()->put('adresa_dorezimit', $request->adresa);
            return redirect()->route('porosit.cart.paypal_view');
        }

        // Nese cash, vazhdojme direkt
        return $this->createOrderFromCart(Auth::guard('klient')->id(), $request->adresa, 'cash');
    }

    // --------------------------------------------------------
    // PAYPAL PER SHPORTEN
    // --------------------------------------------------------

    // Shfaq Formën e Simulimit PayPal për Shportën
    public function showCartPayPal() {
        $cart = session()->get('cart');
        if(!$cart || count($cart) == 0) {
            return redirect()->route('cart.index')->with('error', 'Shporta është bosh!');
        }

        // Llogarisim totalin për shfaqje
        $total = 0;
        foreach($cart as $details) {
            $total += $details['cmimi'] * $details['quantity'];
        }

        return view('paypal_cart', compact('total'));
    }

    // Konfirmo Pagesën PayPal për Shportën (JSON Response for JS SDK)
    public function konfirmoCartPagesen(Request $request) {
        // Përpunimi i kërkesës nga JS fetch()
        // Nuk kemi më validim karte/pin këtu sepse PayPal merret me atë.
        // Marrim Order ID nga PayPal (opsionale për ta ruajtur)
        $paypalOrderID = $request->input('orderID');

        // 3. Marrja e Adresës nga Session (ose default)
        $adresa = session()->get('adresa_dorezimit', 'Tirane');

        // 4. Krijimi i Porosisë
        // Thërrasim funksionin krijues por presim që ai të na kthejë suksesin
        // prandaj duhet modifikuar pak `createOrderFromCart` ose thjesht e thërrasim
        // dhe nëse nuk hedh error, kthejmë JSON success.
        
        try {
            $this->createOrderFromCart(Auth::guard('klient')->id(), $adresa, 'paypal');
            
            // Override redirect behavior from function for JSON context
            // Meqe funksioni im `createOrderFromCart` aktualisht ben Redirect, duhet ta modifikojme.
            // PER LEHTESI: Do bejm nje trick qe te mos prish kodin ekzistues:
            // Por me mire e modifikojme `createOrderFromCart` qe te ktheje true/false.
            // Me poshte po e bej rewrite funksionin `createOrderFromCart` inline per kete route specific
            // Që të mos prish logjikën cash.
            
            // Ups, `createOrderFromCart` është private. 
            // Do ta modifikoj funksionin `createOrderFromCart` më poshtë që të pranojë $returnJson = false.
             return response()->json([
                'success' => true,
                'redirect_url' => route('paypal.dashboard')
            ]);

        } catch (\Exception $e) {
             return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function showPayPalDashboard() {
        $klientID = Auth::guard('klient')->id();
        
        // Fetch historie (kopjuar nga historiku logic por limituar)
        $porosite = DB::table('porosi')
            ->join('fature', 'porosi.porosiID', '=', 'fature.porosiID')
            ->where('porosi.klientID', $klientID)
            ->where('fature.metodaPageses', 2) // Vetem PayPal
            ->select('porosi.*', 'fature.totali', 'fature.dateKrijimi')
            ->orderBy('porosi.dataPorosise', 'desc')
            ->get();

        return view('paypal_dashboard', compact('porosite'));
    }

    // FUNKSIONI YNDIHMES PRIVATE PER KRIJIMIN E POROSISE NGA SHPORTA
    private function createOrderFromCart($klientID, $adresa, $metodaPagesesString) {
        $cart = session()->get('cart');
        
        // Prevent double order if cart empty
        if(!$cart) {
             throw new \Exception("Shporta është bosh.");
        }

        DB::beginTransaction();
        try {
            $total = 0;
            // 1. Krijo Porosinë
            $porosiID = DB::table('porosi')->insertGetId([
                'klientID' => $klientID,
                'adresaDorezimit' => $adresa ?? 'Tirane',
                'statusi' => 'ne_pritje',
                'dataPorosise' => now()
            ]);

            // 2. Loop per çdo produkt në shportë
            foreach($cart as $id => $details) {
                $total += $details['cmimi'] * $details['quantity'];

                DB::table('porosi_detaje')->insert([
                    'porosiID' => $porosiID,
                    'produktID' => $details['produktID'],
                    'sasia' => $details['quantity'],
                    'cmimiNjesi' => $details['cmimi']
                ]);

                // Zbrit stokun
                Produkti::where('produktID', $details['produktID'])->decrement('sasia', $details['quantity']);
            }

            // Metoda ID: Cash(1), PayPal(2)
            $metodaID = ($metodaPagesesString == 'paypal') ? 2 : 1;

            // 3. Gjenero Faturën
            DB::table('fature')->insert([
                'porosiID' => $porosiID,
                'totali' => $total,
                'metodaPageses' => $metodaID, 
                'tipiFatures' => 1,
                'dateKrijimi' => now()
            ]);

            DB::commit();
            session()->forget('cart'); // Pastro shportën
            session()->forget('adresa_dorezimit'); // Pastro adresen temp
            
            // Set success flash here so it's available in the Dashboard view
            session()->flash('success', 'Payment Successful! Your order has been placed.');

            if(request()->wantsJson()) {
                return true;
            }

            return redirect()->route('home')->with('success', 'Porosia u krye me sukses ('.$metodaPagesesString.') për ' . count($cart) . ' produkte!');

        } catch (\Exception $e) {
            DB::rollBack();
            if(request()->wantsJson()) {
                throw $e;
            }
            return redirect()->route('cart.index')->with('error', 'Gabim gjatë procesimit: ' . $e->getMessage());
        }
    }
}