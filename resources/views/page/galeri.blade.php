@extends('layouts.app')

@section('title', 'Galeri')

@section('content')

<style>
    .galeri-section {
        padding: 45px 5%;
        min-height: 80vh;
        background: #fff;
    }

    .galeri-heading {
        text-align: center;
        margin-bottom: 35px;
    }

    .galeri-heading h1 {
        font-size: 36px;
        font-weight: 700;
        color: #333;
    }

    .galeri-heading p {
        color: #777;
    }

    .galeri-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 25px;
        max-width: 1200px;
        margin: auto;
    }

    .galeri-card {
        background: #fff;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 3px 15px rgba(0,0,0,.10);
    }

    .galeri-image {
        width: 100%;
        height: 240px;
        object-fit: cover;
        background: #faf8f5;
    }

    .galeri-info {
        padding: 18px;
    }

    .galeri-info h3 {
        font-size: 20px;
        font-weight: 700;
        color: #333;
        margin-bottom: 8px;
    }

    .galeri-info p {
        color: #777;
        font-size: 14px;
        line-height: 1.6;
    }

    .galeri-kategori {
        display: inline-block;
        background: #f7efe5;
        color: #956b38;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 12px;
        margin-bottom: 10px;
    }

    .galeri-empty {
        grid-column: 1 / -1;
        text-align: center;
        padding: 40px;
        color: #777;
    }

    @media (max-width: 900px) {
        .galeri-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 600px) {
        .galeri-grid {
            grid-template-columns: 1fr;
        }

        .galeri-heading h1 {
            font-size: 28px;
        }
    }
</style>

<section class="galeri-section">

    <div class="galeri-heading">
        <h1>Galeri Dahlia</h1>
        <p>
            Dokumentasi kegiatan, fasilitas, dan produk PT Unitama Sari Mas.
        </p>
    </div>

    <div class="galeri-grid">

        @forelse ($galeris as $galeri)

            <div class="galeri-card">

                <img
                    src="{{ asset('images/galeri/' . $galeri->gambar) }}"
                    alt="{{ $galeri->judul }}"
                    class="galeri-image"
                >

                <div class="galeri-info">

                    <span class="galeri-kategori">
                        {{ $galeri->kategori }}
                    </span>

                    <h3>{{ $galeri->judul }}</h3>

                    <p>
                        {{ $galeri->deskripsi }}
                    </p>

                    @if($galeri->tanggal)
                        <small class="text-muted">
                            {{ \Carbon\Carbon::parse($galeri->tanggal)->format('d M Y') }}
                        </small>
                    @endif

                </div>

            </div>

        @empty

            <div class="galeri-empty">
                <h3>Galeri belum tersedia</h3>
                <p>Foto yang ditambahkan oleh admin akan tampil di sini.</p>
            </div>

        @endforelse

    </div>

    <div class="d-flex justify-content-center mt-4">
        {{ $galeris->links() }}
    </div>

</section>

@endsection