<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produkti;

class CartController extends Controller
{
    // Shfaq shportën
    public function index()
    {
        $cart = session()->get('cart', []);
        $total = 0;
        foreach($cart as $item) {
            $total += $item['cmimi'] * $item['quantity'];
        }
        return view('cart.index', compact('cart', 'total'));
    }

    // Shto produkt në shportë
    public function addToCart($id)
    {
        $produkti = Produkti::find($id);

        if(!$produkti) {
            return redirect()->back()->with('error', 'Produkti nuk u gjet!');
        }

        $cart = session()->get('cart', []);

        // Nëse produkti ekziston, rrit sasinë
        if(isset($cart[$id])) {
            $cart[$id]['quantity']++;
        } else {
            // Shto produkt të ri
            $cart[$id] = [
                "emer" => $produkti->emer,
                "quantity" => 1,
                "cmimi" => $produkti->cmimi,
                "produktID" => $produkti->produktID
            ];
        }

        session()->put('cart', $cart);
        return redirect()->back()->with('success', 'Produkti u shtua në shportë!');
    }

    // Zvogëlo sasinë
    public function decreaseQuantity($id)
    {
        $cart = session()->get('cart', []);

        if(isset($cart[$id])) {
            if($cart[$id]['quantity'] > 1) {
                $cart[$id]['quantity']--;
                session()->put('cart', $cart);
            } else {
                // Nëse është 1, e heqim fare
                unset($cart[$id]);
                session()->put('cart', $cart);
            }
        }
        return redirect()->back()->with('success', 'Sasia u përditësua!');
    }

    // Hiq nga shporta
    public function removeFromCart($id)
    {
        $cart = session()->get('cart', []);
        if(isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }
        return redirect()->back()->with('success', 'Produkti u hoq nga shporta!');
    }

    // Pastro shportën
    public function clearCart()
    {
        session()->forget('cart');
        return redirect()->back()->with('success', 'Shporta u pastrua!');
    }
}
