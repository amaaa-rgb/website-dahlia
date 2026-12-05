@extends('layouts.app')

@section('title', 'Tentang Kami')

@section('content')

<div class="container py-5">

    @if($profil)

        <div class="row align-items-center g-4 mb-5">

            <div class="col-md-6">
                <h2 class="fw-bold mb-3">
                    {{ $profil->nama_perusahaan }}
                </h2>

                <p class="text-muted" style="line-height: 1.8;">
                    {{ $profil->deskripsi }}
                </p>
            </div>

            <div class="col-md-6">
                @if($profil->gambar)
                    <img
                        src="{{ asset($profil->gambar) }}"
                        alt="{{ $profil->nama_perusahaan }}"
                        class="img-fluid rounded shadow"
                        style="width: 100%; max-height: 350px; object-fit: cover;"
                    >
                @endif
            </div>

        </div>

        <div class="row g-4 mb-5">

            <div class="col-md-6">
                <div class="p-4 bg-light rounded h-100">
                    <h3 class="fw-bold mb-3">Visi</h3>
                    <p>{{ $profil->visi ?? 'Informasi visi belum tersedia.' }}</p>
                </div>
            </div>

            <div class="col-md-6">
                <div class="p-4 bg-light rounded h-100">
                    <h3 class="fw-bold mb-3">Misi</h3>
                    <p style="white-space: pre-line;">
                        {{ $profil->misi ?? 'Informasi misi belum tersedia.' }}
                    </p>
                </div>
            </div>

        </div>

        <div class="p-4 rounded shadow-sm mb-4" style="background: #fff8e5;">
            <h3 class="fw-bold mb-3">Informasi Perusahaan</h3>

            <p><strong>Nama Perusahaan:</strong> {{ $profil->nama_perusahaan }}</p>
            <p><strong>Alamat:</strong> {{ $profil->alamat }}</p>
            <p><strong>Telepon:</strong> {{ $profil->telepon }}</p>
            <p><strong>Email:</strong> {{ $profil->email }}</p>
        </div>

    @else

        <div class="text-center py-5">
            <h2>Tentang Kami</h2>
            <p>Informasi profil perusahaan belum tersedia.</p>
        </div>

    @endif

</div>

@endsection