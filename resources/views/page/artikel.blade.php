@extends('layouts.app')

@section('title', 'Artikel')

@section('content')

<style>
    .artikel-section {
        padding: 45px 5%;
        min-height: 80vh;
        background: #fff;
    }

    .artikel-heading {
        text-align: center;
        margin-bottom: 35px;
    }

    .artikel-heading h1 {
        font-size: 36px;
        font-weight: 700;
        color: #333;
    }

    .artikel-heading p {
        color: #777;
    }

    .artikel-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 25px;
        max-width: 1200px;
        margin: auto;
    }

    .artikel-card {
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 3px 15px rgba(0,0,0,.10);
        background: #fff;
        display: flex;
        flex-direction: column;
    }

    .artikel-image {
        width: 100%;
        height: 220px;
        object-fit: cover;
        background: #faf8f5;
    }

    .artikel-info {
        padding: 20px;
        flex: 1;
    }

    .artikel-info h3 {
        font-size: 21px;
        font-weight: 700;
        color: #333;
        margin-bottom: 12px;
    }

    .artikel-info p {
        color: #777;
        line-height: 1.6;
        font-size: 15px;
    }

    .artikel-tanggal {
        color: #b68a50;
        font-size: 13px;
        margin-bottom: 10px;
    }

    .artikel-empty {
        grid-column: 1 / -1;
        text-align: center;
        padding: 40px;
        color: #777;
    }

    .artikel-pagination {
        margin-top: 30px;
    }

    @media (max-width: 900px) {
        .artikel-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 600px) {
        .artikel-grid {
            grid-template-columns: 1fr;
        }

        .artikel-heading h1 {
            font-size: 28px;
        }
    }
</style>

<section class="artikel-section">

    <div class="artikel-heading">
        <h1>Artikel Dahlia</h1>
        <p>
            Informasi, berita, dan kegiatan seputar PT Unitama Sari Mas.
        </p>
    </div>

    <div class="artikel-grid">

        @forelse ($artikels as $artikel)

            <div class="artikel-card">

                @if($artikel->gambar)
                    <img
                        src="{{ asset('images/artikel/' . $artikel->gambar) }}"
                        alt="{{ $artikel->judul }}"
                        class="artikel-image"
                    >
                @endif

                <div class="artikel-info">

                    @if($artikel->tanggal)
                        <div class="artikel-tanggal">
                            {{ \Carbon\Carbon::parse($artikel->tanggal)->format('d M Y') }}
                        </div>
                    @endif

                    <h3>{{ $artikel->judul }}</h3>

                    <p>
                        {{ \Illuminate\Support\Str::limit($artikel->isi, 150) }}
                    </p>

                </div>

            </div>

        @empty

            <div class="artikel-empty">
                <h3>Artikel belum tersedia</h3>
                <p>Artikel yang ditambahkan oleh admin akan tampil di sini.</p>
            </div>

        @endforelse

    </div>

    <div class="artikel-pagination d-flex justify-content-center">
        {{ $artikels->links() }}
    </div>

</section>

@endsection