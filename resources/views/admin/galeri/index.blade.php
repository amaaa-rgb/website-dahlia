@extends('admin.layout')

@section('title', 'Data Galeri')
@section('heading', 'Data Galeri')

@section('content')

<div class="content-card">

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h5 class="fw-bold mb-1">Galeri Perusahaan</h5>
            <p class="text-muted mb-0">
                Kelola dokumentasi foto PT. Unitama Sari Mas.
            </p>
        </div>

        <a href="{{ route('admin.galeri.create') }}" class="btn btn-primary">
            + Tambah Foto
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="row g-3">

        @forelse($galeris as $galeri)
            <div class="col-md-4 col-lg-3">
                <div class="card h-100 shadow-sm">

                    <img src="{{ asset($galeri->gambar) }}"
                         class="card-img-top"
                         alt="{{ $galeri->judul }}"
                         style="height: 180px; object-fit: cover;">

                    <div class="card-body">
                        <h6 class="fw-bold mb-2">
                            {{ $galeri->judul }}
                        </h6>

                        <span class="badge bg-primary mb-2">
                            {{ $galeri->kategori }}
                        </span>

                        <p class="text-muted small mb-2">
                            {{ $galeri->deskripsi ?? 'Tidak ada deskripsi.' }}
                        </p>

                        <p class="text-muted small mb-3">
                            {{ $galeri->tanggal ? $galeri->tanggal->format('d-m-Y') : '-' }}
                        </p>

                        <div class="d-flex gap-2">
                            <a href="{{ route('admin.galeri.edit', $galeri->id) }}"
                               class="btn btn-warning btn-sm">
                                Edit
                            </a>

                            <form action="{{ route('admin.galeri.destroy', $galeri->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Yakin ingin menghapus foto ini?')">
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn btn-danger btn-sm">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </div>

                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="text-center text-muted py-5">
                    Belum ada foto di galeri perusahaan.
                </div>
            </div>
        @endforelse

    </div>

</div>

@endsection