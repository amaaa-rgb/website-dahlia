@extends('layouts.app')
@section('title', $produk->nama_produk)
@section('content')
<style>
    .detail-container {
        max-width: 1000px;
        margin: 50px auto;
        padding: 25px;
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 35px;
        align-items: center;
    }
    .detail-gambar {
        width: 100%;
        height: 380px;
        object-fit: contain;
        background: #faf8f5;
        border-radius: 12px;
        padding: 20px;
        box-sizing: border-box;
    }
    .detail-info h1 {
        font-size: 32px;
        margin-bottom: 20px;
        color: #333;
    }
    .detail-info p {
        line-height: 1.8;
        color: #666;
    }
    .detail-tombol {
        display: inline-block;
        margin-top: 20px;
        padding: 12px 22px;
        background: #b68a50;
        color: white;
        text-decoration: none;
        border-radius: 6px;
    }
    @media (max-width: 650px) {
        .detail-container {
            grid-template-columns: 1fr;
        }
    }
</style>
<div class="detail-container">
    <img
        class="detail-gambar"
        src="{{ asset('images/produk/' . $produk->gambar) }}"
        alt="{{ $produk->nama_produk }}"
    >
    <div class="detail-info">
        <h1>{{ $produk->nama_produk }}</h1>
        <p><strong>Kategori:</strong> {{ $produk->kategori }}</p>
        <p><strong>Varian:</strong> {{ $produk->varian }}</p>
        <p><strong>Ukuran:</strong> {{ $produk->ukuran }}</p>
        <h3>Deskripsi Produk</h3>
        <p>{{ $produk->deskripsi }}</p>
        <a href="{{ route('produk') }}" class="detail-tombol">
            Kembali ke Produk
        </a>
    </div>
</div>
@endsection