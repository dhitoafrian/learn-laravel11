<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = session('cart', []);

        return view('cart.cart', compact('cart'));
    }

    public function store(Request $request)
    {
        $cart = session()->get('cart', []);

        // ambil data input dari form user
        $name = $request->input('name');
        $price = (int) $request->input('price');

        // bikin id unik (bebas, hanya pembeda)
        $id = uniqid();

        // jika produk dengan nama yang sama sudah ada, tambahkan qty
        $found = false;
        foreach ($cart as $key => $item) {
            if ($item['name'] === $name) {
                $cart[$key]['qty'] += 1;
                $found = true;
                break;
            }
        }

        if (! $found) {
            $cart[$id] = [
                'id' => $id,
                'name' => $name,
                'price' => $price,
                'qty' => 1,
            ];
        }

        session(['cart' => $cart]);

        return redirect()->route('cart.index')->with('success', 'Produk berhasil ditambahkan!');
    }
}
