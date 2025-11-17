@extends('layouts.app')

@section('title', 'Edit Produk')

@section('content')
<div class="container py-4">
    <h2>Edit Produk</h2>

    <form method="POST" action="{{ route('products.update', $product->id) }}">
        @method('PATCH')
        @csrf

        <div class="mb-3">
            <label class="form-label">Nama Produk</label>
            <input type="text" name="nama" class="form-control" value="{{ old('nama') ?? $product->nama }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Harga</label>
            <input type="number" name="harga" class="form-control" value="{{ old('harga') ?? $product->harga }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Deskripsi</label>
            <textarea name="deskripsi" class="form-control">{{ old('deskripsi') ?? $product->deskripsi }}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Link Gambar</label>
            <input type="text" name="gambar" class="form-control" value="{{ old('gambar') ?? $product->gambar }}">
        </div>

        <button class="btn btn-primary">Update</button>
    </form>
</div>
@endsection
