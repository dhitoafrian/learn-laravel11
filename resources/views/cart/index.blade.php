@extends('layouts.app')

@section('content')
<div class="mb-6">
    <form action="{{ route('cart.add') }}" method="POST" class="grid grid-cols-4 gap-3">
        @csrf
        <input name="nama" placeholder="Nama produk" value="{{ old('nama') }}" class="border p-2 col-span-2" />
        <input name="harga" placeholder="Harga" value="{{ old('harga') }}" class="border p-2" />
        <input name="qty" placeholder="Qty" value="{{ old('qty', 1) }}" class="border p-2" />
        <button class="bg-blue-600 text-white px-4 py-2 rounded col-span-4 md:col-span-1 mt-1">Tambah ke Cart</button>

        @error('nama') <div class="text-red-600 col-span-4">{{ $message }}</div> @enderror
        @error('harga') <div class="text-red-600 col-span-4">{{ $message }}</div> @enderror
        @error('qty') <div class="text-red-600 col-span-4">{{ $message }}</div> @enderror
    </form>
</div>

<div class="mb-4">
    <form action="{{ route('cart.clear') }}" method="POST" style="display:inline">
        @csrf
        <button class="bg-yellow-400 px-3 py-1 rounded">Kosongkan Cart</button>
    </form>
    <form action="{{ route('cart.checkout') }}" method="POST" style="display:inline; margin-left:8px;">
        @csrf
        <button class="bg-green-600 text-white px-3 py-1 rounded">Checkout</button>
    </form>
</div>

<table class="w-full border">
    <thead class="bg-gray-50">
        <tr>
            <th class="p-2 text-left">Nama</th>
            <th class="p-2 text-left">Harga</th>
            <th class="p-2 text-left">Qty</th>
            <th class="p-2 text-left">Subtotal</th>
            <th class="p-2">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($cart as $item)
            <tr class="border-t">
                <td class="p-2">{{ $item['nama'] }}</td>
                <td class="p-2">Rp {{ number_format($item['harga'],0,',','.') }}</td>
                <td class="p-2">
                    <form action="{{ route('cart.update', $item['id']) }}" method="POST" class="flex items-center">
                        @csrf
                        <input name="qty" type="number" value="{{ $item['qty'] }}" min="1" class="border p-1 w-20" />
                        <button class="ml-2 bg-indigo-600 text-white px-2 py-1 rounded">Ubah</button>
                    </form>
                </td>
                <td class="p-2">Rp {{ number_format($item['subtotal'],0,',','.') }}</td>
                <td class="p-2">
                    <form action="{{ route('cart.remove', $item['id']) }}" method="POST">
                        @csrf
                        <button class="bg-red-600 text-white px-2 py-1 rounded">Hapus</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td class="p-3 text-center" colspan="5">Cart kosong</td>
            </tr>
        @endforelse
    </tbody>
    @if (!empty($cart))
        <tfoot>
            <tr class="border-t font-bold">
                <td class="p-2" colspan="3">Total</td>
                <td class="p-2">
                    Rp {{ number_format(array_sum(array_map(fn($i) => $i['subtotal'], $cart)),0,',','.') }}
                </td>
                <td></td>
            </tr>
        </tfoot>
    @endif
</table>
@endsection
