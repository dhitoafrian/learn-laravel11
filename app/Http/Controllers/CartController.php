<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CartController extends Controller
{
    // Tampilkan form dan cart
    public function index(Request $request)
    {
        // Ambil cart dari session, default empty array
        $cart = session('cart', []);
        return view('cart.index', compact('cart'));
    }

    // Tambah item ke cart (data dari user)
    public function add(Request $request)
    {
        // Validasi input (simple)
        $data = $request->validate([
            'nama' => 'required|string|max:255',
            'harga' => 'required|numeric|min:0',
            'qty' => 'required|integer|min:1',
        ]);

        // Buat id unik untuk item ini (bukan id produk)
        $id = (string) Str::uuid();

        $item = [
            'id' => $id,
            'nama' => $data['nama'],
            'harga' => (float) $data['harga'],
            'qty' => (int) $data['qty'],
            'subtotal' => (float) $data['harga'] * (int) $data['qty'],
            'added_at' => now()->toDateTimeString(),
        ];

        // Ambil cart dari session (atau kosong kalau belum ada)
        $cart = session('cart', []);

        // Tambah item
        $cart[$id] = $item; // pakai associative keyed by id supaya gampang update/hapus

        // Simpan kembali ke session
        session(['cart' => $cart]);

        // Flash message untuk notif singkat
        session()->flash('success', 'Item ditambahkan ke cart.');

        return redirect()->route('cart.index');
    }

    // Update qty item
    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'qty' => 'required|integer|min:1',
        ]);

        $cart = session('cart', []);
        if (!isset($cart[$id])) {
            session()->flash('error', 'Item tidak ditemukan di cart.');
            return redirect()->route('cart.index');
        }

        $cart[$id]['qty'] = (int) $data['qty'];
        $cart[$id]['subtotal'] = $cart[$id]['harga'] * $cart[$id]['qty'];
        session(['cart' => $cart]);

        session()->flash('success', 'Qty item berhasil diupdate.');
        return redirect()->route('cart.index');
    }

    // Remove item by id
    public function remove(Request $request, $id)
    {
        $cart = session('cart', []);
        if (isset($cart[$id])) {
            unset($cart[$id]);
            session(['cart' => $cart]);
            session()->flash('success', 'Item dihapus dari cart.');
        } else {
            session()->flash('error', 'Item tidak ditemukan.');
        }

        return redirect()->route('cart.index');
    }

    // Clear cart (hapus semua)
    public function clear(Request $request)
    {
        // Cara 1: hapus key tertentu
        session()->forget('cart');

        // Cara 2: session()->flush(); // HATI-HATI: menghapus semua session (termasuk login)
        session()->flash('success', 'Cart dikosongkan.');
        return redirect()->route('cart.index');
    }

    // Checkout (contoh: hanya flash dan clear)
    public function checkout(Request $request)
    {
        $cart = session('cart', []);
        if (empty($cart)) {
            session()->flash('error', 'Cart kosong. Tidak bisa checkout.');
            return redirect()->route('cart.index');
        }

        // Simulasi checkout: mis. proses pembayaran, dsb.
        // Karena kita tidak pakai DB, kita hanya flash summary dan clear cart.

        $total = array_sum(array_map(fn($i) => $i['subtotal'], $cart));
        session()->flash('success', "Checkout sukses. Total: Rp " . number_format($total, 0, ',', '.'));
        session()->forget('cart');

        return redirect()->route('cart.index');
    }
}
