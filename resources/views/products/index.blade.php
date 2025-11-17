@extends('layouts.app')

@section('title', 'Daftar Produk')

@section('content')
<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Daftar Produk</h2>
        <a href="{{ route('products.create') }}" class="btn btn-primary">Tambah Produk</a>
    </div>

    @if(session()->has('pesan'))
        <div class="alert alert-success">{{ session('pesan') }}</div>
    @endif

    <table class="table table-striped">
        <thead>
            <tr>
                <th>Nama</th>
                <th>Harga</th>
                <th>Detail</th>
            </tr>
        </thead>
        <tbody>
            @foreach($products as $p)
            <tr>
                <td>{{ $p->nama }}</td>
                <td>Rp {{ number_format($p->harga) }}</td>
                <td>
                    <a href="{{ route('products.show', $p->id) }}" class="btn btn-sm btn-info">Lihat</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

</div>
@endsection
