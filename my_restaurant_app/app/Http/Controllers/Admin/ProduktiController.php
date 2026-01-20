<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Produkti;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProduktiController extends Controller {
    // Shfaq listën e produkteve për adminin
    public function index() {
        $produktet = Produkti::all();
        return view('admin.produkte.index', compact('produktet'));
    }

    // Forma për shtim produkti (Pika A.3)
    public function create() {
        return view('admin.produkte.create');
    }

    // Ruajtja në DB me validim (Pika C.3)
    public function store(Request $request) {
        $request->validate([
            'emer' => 'required|string|max:255',
            'cmimi' => 'required|numeric',
            'sasia' => 'required|integer',
        ]);

        Produkti::create($request->all());
        return redirect()->route('admin.produkte.index')->with('success', 'Produkti u shtua!');
    }

    // Forma për editim (Pika A.3)
    public function edit($id) {
        $produkti = Produkti::findOrFail($id);
        return view('admin.produkte.edit', compact('produkti'));
    }

    // Përditësimi në DB
    public function update(Request $request, $id) {
        $request->validate([
            'emer' => 'required|string|max:255',
            'cmimi' => 'required|numeric',
            'sasia' => 'required|integer',
        ]);

        $produkti = Produkti::findOrFail($id);
        
        // Përdorim checkbox-in për 'aktiv': nëse nuk vjen është 0, ndryshe 1
        $data = $request->all();
        $data['aktiv'] = $request->has('aktiv') ? 1 : 0;

        $produkti->update($data);
        
        return redirect()->route('admin.produkte.index')->with('success', 'Produkti u përditësua!');
    }

    // Fshirja e produktit (Pika A.3)
    public function destroy($id) {
        Produkti::destroy($id);
        return back()->with('success', 'Produkti u fshi!');
    }

    public function dashboard() {
        $porosite = DB::table('porosi')
        ->join('klienti', 'porosi.klientID', '=', 'klienti.klientID')
        ->leftJoin('fature', 'porosi.porosiID', '=', 'fature.porosiID')
        ->select('porosi.*', 'klienti.emri', 'klienti.email', 'fature.totali as vleftaTotale')
        ->orderBy('dataPorosise', 'desc')
        ->get();

        return view('admin.dashboard', compact('porosite'));
    }
}