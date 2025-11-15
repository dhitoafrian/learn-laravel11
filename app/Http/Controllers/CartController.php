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

    // public function store(Request $request)
    // {
    //     $cart = session()->get('cart', []);

    //     // ambil data input dari form user
    //     $name = $request->input('name');
    //     $price = (int) $request->input('price');

    //     // bikin id unik (bebas, hanya pembeda)
    //     $id = uniqid();

    //     // jika produk dengan nama yang sama sudah ada, tambahkan qty
    //     $found = false;
    //     foreach ($cart as $key => $item) {
    //         if ($item['name'] === $name) {
    //             $cart[$key]['qty'] += 1;
    //             $found = true;
    //             break;
    //         }
    //     }

    //     if (! $found) {
    //         $cart[$id] = [
    //             'id' => $id,
    //             'name' => $name,
    //             'price' => $price,
    //             'qty' => 1,
    //         ];
    //     }

    //     session(['cart' => $cart]);

    //     return redirect()->route('cart.index')->with('success', 'Produk berhasil ditambahkan!');
    // }

    public function store(Request $request)
    {
        // cek apakah cart punya data yg serupa atau tidak
        $cart = session()->get('cart', []);

        //ambil inputan user
        $name = $request->input('name');
        $price = (int) $request->input('price');

        $id = uniqid();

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
        };

        session(['cart' => $cart]);

        return redirect()->route('cart.index')->with('success', 'cart added successfully!');
    }

    public function edit(Request $request, $id)
    {

        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            $cart[$id]['qty']++;
        } else {
            // Jika ID tidak ditemukan (misalnya: produk sudah dihapus), berikan error
            return redirect()->route('cart.index')->with('error', 'Produk tidak ditemukan di keranjang!');
        }


        session()->put('cart', $cart);

        return redirect()->route('cart.index')->with('success', 'Quantity succeedfully!');
    }

    public function delete(Request $request)
    {
        $id = $request->input('id');
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart'. $cart);
            return redirect()->route('cart.index')->with('success', 'cart deleted successfully');
        }

        return redirect()->route('cart.index')->with('error', 'cart not found!');
    }

    public function clear()
    {
        session()->forget('cart');

        return redirect()->route('cart.index')->with('success', 'cart deleted all seccessfully!');
    }
}
