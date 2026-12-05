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

    .home-heading {
        text-align: center;
        margin-bottom: 30px;
    }

    .home-heading h2 {
        font-weight: 700;
        color: #333;
    }

    .home-heading p {
        color: #777;
    }

    .home-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 22px;
    }

    .home-card {
        background: #fff;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 3px 15px rgba(0,0,0,.10);
        height: 100%;
    }

    .home-card img {
        width: 100%;
        height: 210px;
        object-fit: cover;
        background: #faf8f5;
    }

    .home-card-info {
        padding: 18px;
    }

    .home-card-info h3 {
        font-size: 20px;
        font-weight: 700;
        color: #333;
    }

    .home-card-info p {
        color: #777;
        font-size: 14px;
        line-height: 1.6;
    }

    .home-button {
        display: inline-block;
        margin-top: 15px;
        padding: 10px 20px;
        background: #b68a50;
        color: #fff;
        text-decoration: none;
        border-radius: 6px;
        font-weight: 600;
    }

    .home-button:hover {
        background: #956b38;
        color: #fff;
    }

    .home-empty {
        text-align: center;
        color: #777;
        padding: 25px;
        grid-column: 1 / -1;
    }

    @media (max-width: 900px) {
        .home-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 600px) {
        .home-grid {
            grid-template-columns: 1fr;
        }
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

    {{-- PROFIL --}}
    <section class="home-section">

        <div class="home-heading">
            <h2>Mengenal Dahlia</h2>
        </div>

        @if($profil)
            <div class="row align-items-center g-4">

                <div class="col-md-7">
                    <h3>{{ $profil->nama_perusahaan }}</h3>

                    <p style="line-height: 1.8; color: #777;">
                        {{ \Illuminate\Support\Str::limit($profil->deskripsi, 350) }}
                    </p>

                    <a href="{{ route('about') }}" class="home-button">
                        Selengkapnya
                    </a>
                </div>

                <div class="col-md-5">
                    @if($profil->gambar)
                        <img
                            src="{{ asset($profil->gambar) }}"
                            alt="{{ $profil->nama_perusahaan }}"
                            class="img-fluid rounded shadow"
                        >
                    @endif
                </div>

            </div>
        @else
            <p>Informasi profil perusahaan belum tersedia.</p>
        @endif

    </section>

    {{-- PRODUK --}}
    <section class="home-section">

        <div class="home-heading">
            <h2>Produk Kami</h2>
            <p>Temukan produk pilihan dari Dahlia.</p>
        </div>

        <div class="home-grid">

            @forelse($produks as $produk)

                <div class="home-card">

                    <img
                        src="{{ asset('images/produk/' . $produk->gambar) }}"
                        alt="{{ $produk->nama_produk }}"
                    >

                    <div class="home-card-info">
                        <h3>{{ $produk->nama_produk }}</h3>

                        <p>Kategori: {{ $produk->kategori }}</p>

                        <a
                            href="{{ route('produk.detail', $produk->id) }}"
                            class="home-button"
                        >
                            Lihat Detail
                        </a>
                    </div>

                </div>

            @empty
                <div class="home-empty">
                    Produk belum tersedia.
                </div>
            @endforelse

        </div>

        <div class="text-center mt-4">
            <a href="{{ route('produk') }}" class="home-button">
                Lihat Semua Produk
            </a>
        </div>

    </section>

    {{-- ARTIKEL --}}
    <section class="home-section">

        <div class="home-heading">
            <h2>Artikel Terbaru</h2>
            <p>Informasi dan berita seputar perusahaan.</p>
        </div>

        <div class="home-grid">

            @forelse($artikels as $artikel)

                <div class="home-card">

                    @if($artikel->gambar)
                        <img
                            src="{{ asset($artikel->gambar) }}"
                            alt="{{ $artikel->judul }}"
                        >
                    @endif

                    <div class="home-card-info">

                        <h3>{{ $artikel->judul }}</h3>

                        <p>
                            {{ \Illuminate\Support\Str::limit($artikel->isi, 120) }}
                        </p>

                    </div>

                </div>

            @empty
                <div class="home-empty">
                    Artikel belum tersedia.
                </div>
            @endforelse

        </div>

        <div class="text-center mt-4">
            <a href="{{ route('artikel') }}" class="home-button">
                Lihat Semua Artikel
            </a>
        </div>

    </section>

    {{-- GALERI --}}
    <section class="home-section">

        <div class="home-heading">
            <h2>Galeri Kegiatan</h2>
            <p>Dokumentasi kegiatan dan fasilitas perusahaan.</p>
        </div>

        <div class="home-grid">

            @forelse($galeris as $galeri)

                <div class="home-card">

                    <img
                        src="{{ asset($galeri->gambar) }}"
                        alt="{{ $galeri->judul }}"
                    >

                    <div class="home-card-info">
                        <h3>{{ $galeri->judul }}</h3>
                        <p>{{ $galeri->kategori }}</p>
                    </div>

                </div>

            @empty
                <div class="home-empty">
                    Galeri belum tersedia.
                </div>
            @endforelse

        </div>

        <div class="text-center mt-4">
            <a href="{{ route('galeri') }}" class="home-button">
                Lihat Semua Galeri
            </a>
        </div>

    </section>

</div>

@endsection