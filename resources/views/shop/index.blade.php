@extends('layouts.app') <!-- pastikan kamu sudah punya layout app.blade.php -->

@section('content')
<div class="container py-4">
    <h1 class="mb-4">Produk Kami</h1>
    <div class="row">
        @foreach ($products as $product)
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                @if($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}" class="card-img-top" alt="{{ $product->name }}">
                @else
                    <img src="https://via.placeholder.com/300x200?text=No+Image" class="card-img-top" alt="No Image">
                @endif
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title">{{ $product->name }}</h5>
                    <p class="card-text flex-grow-1">{{ $product->description }}</p>
                    <p class="card-text fw-bold">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                    <a href="#" class="btn btn-primary mt-auto">Tambah ke Keranjang</a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection
