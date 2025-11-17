@extends('layouts.app')

@section('title', 'Detail Produk')

@section('content')
<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>{{ $product->nama }}</h2>
        <a href="{{ route('products.edit', $product->id) }}" class="btn btn-warning">Edit</a>
    </div>

    @if(session()->has('pesan'))
        <div class="alert alert-success">{{ session('pesan') }}</div>
    @endif

    <p><strong>Harga:</strong> Rp {{ number_format($product->harga) }}</p>
    <p><strong>Deskripsi:</strong> {{ $product->deskripsi }}</p>

    @if($product->gambar)
        <img src="{{ $product->gambar }}" width="300">
    @endif

    <hr>

    <form action="{{ route('products.destroy', $product->id) }}" method="POST">
        @method('DELETE')
        @csrf
        <button class="btn btn-danger">Hapus Produk</button>
    </form>

</div>
@endsection
