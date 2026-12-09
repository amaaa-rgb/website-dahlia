@extends('layouts.app')

@section('title', 'Beranda')

@section('content')

<style>
    .home-section {
        padding: 35px 5%;
    }

    .hero {
        margin-top: 20px;
    }
</style>

<div class="container">

    {{-- HERO --}}
    <section class="hero">
        <p>SELAMAT DATANG DI PT UNITAMA SARI MAS</p>

        <h1>Hadirkan Kesegaran<br>di Setiap Ruangan</h1>

        <p>
            Temukan produk pengharum ruangan dan kamper Dahlia
            untuk membantu menjaga ruangan tetap harum dan nyaman.
        </p>

        <a href="{{ route('produk') }}" class="button">
            Lihat Produk Kami
        </a>
    </section>

</div>

@endsection