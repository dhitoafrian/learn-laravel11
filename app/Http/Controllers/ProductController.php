<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        return view('product');
    }

    public function store(Request $request)
    {
        // validasi
        $request->validate([
            'name' => 'required|min:3',
        ]);

        session()->flash('success', 'produk ' . $request->name . ' berhasil di tambah');

        return redirect()->route('product.index');
    }

}
