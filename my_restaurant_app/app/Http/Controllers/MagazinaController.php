<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produkti;
use Illuminate\Support\Facades\DB;

class MagazinaController extends Controller {
    // Shfaq stokun aktual (Pika A.6)
    public function index() {
        $produktet = Produkti::all();
        return view('magazina.stoku', compact('produktet'));
    }

    // Përditësimi i stokut (Pika A.6)
    public function shtoStok(Request $request) {
        $request->validate([
            'produktID' => 'required|exists:produkt,produktID',
            'sasia_re' => 'required|integer|min:1'
        ]);

        // Pika B.2: Përdorim Transaksion për siguri
        DB::transaction(function () use ($request) {
            $produkti = Produkti::find($request->produktID);
            $produkti->increment('sasia', $request->sasia_re);
        });

        return back()->with('success', 'Stoku u përditësua me sukses!');
    }
}