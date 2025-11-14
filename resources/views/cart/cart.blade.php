@extends('layout')

@section('content')
<div class="container py-4">
    <h2 class="mb-4 text-center">🛒 Mini Cart Session</h2>

    {{-- Form Tambah Produk --}}
    <div class="card mb-4">
        <div class="card-header bg-primary text-white">Tambah Produk</div>
        <div class="card-body">
            <form action="{{ route('cart.store') }}" method="POST" class="row g-3">
                @csrf
                <div class="col-md-6">
                    <input type="text" name="name" class="form-control" placeholder="Nama produk..." required>
                </div>
                <div class="col-md-3">
                    <input type="number" name="price" class="form-control" placeholder="Harga" required>
                </div>
                <div class="col-md-3">
                    <button class="btn btn-success w-100">Tambah</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Tabel Cart --}}
    <div class="card">
        <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
            <span>Isi Keranjang</span>
            <a href="{{ route('cart.clear') }}" class="btn btn-sm btn-danger">Hapus Semua</a>
        </div>
        <div class="card-body">
            @if(!empty($cart) && count($cart) > 0)
                <table class="table table-bordered">
                    <thead class="table-light">
                        <tr>
                            <th>Nama</th>
                            <th>Harga</th>
                            <th>Jumlah</th>
                            <th>Total</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($cart as $id => $item)
                        <tr>
                            <td>{{ $item['name'] }}</td>
                            <td>Rp{{ number_format($item['price'], 0, ',', '.') }}</td>
                            <td>{{ $item['qty'] }}</td>
                            <td>Rp{{ number_format($item['price'] * $item['qty'], 0, ',', '.') }}</td>
                            <td>
                                <a href="{{ route('cart.remove', $id) }}" class="btn btn-sm btn-outline-danger">Hapus</a>
                            </td>
                            <td>
                                <a href="{{ route('cart.edit', $id)}}" name="id" class="btn btn-sm btn-outline-danger">+</a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <p class="text-center text-muted">Keranjang masih kosong 😴</p>
            @endif
        </div>
    </div>
</div>
@endsection
