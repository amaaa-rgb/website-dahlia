@extends('admin.layout')

@section('title', 'Dashboard')

@section('heading', 'Dashboard')

@section('content')

<div class="content-card">
    <h5>Selamat datang di Admin Panel Dahlia</h5>

    <p class="text-muted mb-0">
        Gunakan menu admin untuk menambah, melihat,
        mengedit, atau menghapus data yang ditampilkan
        pada halaman website.
    </p>
</div>

<div class="row">

    <div class="col-md-4 mb-3">
        <div class="content-card">
            <h6>Total Produk</h6>
            <h2>{{ $totalProduk }}</h2>
            <p class="text-muted mb-0">Data produk Dahlia</p>
        </div>
    </div>

    <div class="col-md-4 mb-3">
        <div class="content-card">
            <h6>Total Artikel</h6>
            <h2>{{ $totalArtikel }}</h2>
            <p class="text-muted mb-0">Artikel dan berita perusahaan</p>
        </div>
    </div>

    <div class="col-md-4 mb-3">
        <div class="content-card">
            <h6>Total Profil Perusahaan</h6>
            <h2>{{ $totalProfil }}</h2>
            <p class="text-muted mb-0">Data profil perusahaan</p>
        </div>
    </div>

    <div class="col-md-4 mb-3">
        <div class="content-card">
            <h6>Total Galeri</h6>
            <h2>{{ $totalGaleri }}</h2>
            <p class="text-muted mb-0">Dokumentasi foto perusahaan</p>
        </div>
    </div>

    <div class="col-md-4 mb-3">
        <div class="content-card">
            <h6>Status Sistem</h6>
            <h2 class="text-success">Aktif</h2>
            <p class="text-muted mb-0">Sistem berjalan</p>
        </div>
    </div>

</div>

@endsection