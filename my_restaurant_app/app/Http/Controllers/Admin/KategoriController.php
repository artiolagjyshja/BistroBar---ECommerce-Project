<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KategoriController extends Controller 
{
    // Shfaq listën e kategorive (Pika A.3)
    public function index() 
    {
        $kategorite = DB::table('kategori')->get();
        return view('admin.kategori.index', compact('kategorite'));
    }

    // Ruajtja e kategorisë së re
    public function store(Request $request) 
    {
        // Pika C.3: Kontrolli i rreptë i inputeve (Validimi)
        $request->validate([
            'emriKategorise' => 'required|string|max:100'
        ]);

        // Ruajtja në tabelën 'kategori'
        DB::table('kategori')->insert([
            'emriKategorise' => $request->emriKategorise
        ]);

        return back()->with('success', 'Kategoria u shtua me sukses!');
    }
}