@extends('layouts.app')

@section('title', 'Produk Kami')

@section('content')
<style>
    .produk-section {
        padding: 45px 5%;
        background: #fff;
        min-height: 80vh;
    }

    .produk-heading {
        text-align: center;
        margin-bottom: 35px;
    }

    .produk-heading h1 {
        font-size: 36px;
        font-weight: 700;
        color: #333;
        margin-bottom: 12px;
    }

    .produk-heading p {
        color: #777;
        font-size: 16px;
    }

    /* Grid produk */
    .produk-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 25px;
        max-width: 1200px;
        margin: auto;
    }

    .produk-card {
        background: #fff;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 3px 15px rgba(0, 0, 0, .10);
        transition: transform .3s, box-shadow .3s;
        display: flex;
        flex-direction: column;
    }

    .produk-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 7px 22px rgba(0, 0, 0, .15);
    }

    .produk-image {
        width: 100%;
        height: 230px;
        object-fit: contain;
        padding: 15px;
        background: #faf8f5;
        box-sizing: border-box;
    }

    .produk-info {
        padding: 20px;
        display: flex;
        flex-direction: column;
        flex: 1;
    }

    .produk-info h3 {
        font-size: 23px;
        font-weight: 700;
        color: #333;
        margin: 0 0 12px;
    }

    .produk-info p {
        font-size: 15px;
        color: #777;
        line-height: 1.6;
        margin: 5px 0;
    }

    /* Tombol detail */
    .produk-button {
        display: block;
        width: 100%;
        margin-top: auto;
        padding: 13px;
        background: #b68a50;
        color: #fff;
        text-align: center;
        text-decoration: none;
        border-radius: 6px;
        font-size: 16px;
        font-weight: 600;
        box-sizing: border-box;
        transition: background .3s;
    }

    .produk-button:hover {
        background: #956b38;
        color: #fff;
    }

    .produk-empty {
        grid-column: 1 / -1;
        text-align: center;
        padding: 40px;
        color: #777;
    }

    /* PAGINATION CONTAINER */
    .produk-pagination {
        max-width: 1200px;
        margin: 35px auto 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
    }

    /* Tulisan jumlah produk */
    .produk-pagination-info {
        color: #777;
        font-size: 16px;
        line-height: 1.5;
    }

    /* Deretan tombol halaman */
    .produk-pagination-list {
        display: flex;
        flex-direction: row;
        align-items: stretch;
        justify-content: center;
        margin: 0;
        padding: 0;
        list-style: none;
    }

    .produk-pagination-list li {
        display: block;
        margin: 0;
        padding: 0;
    }

    .produk-pagination-list li + li {
        margin-left: -1px;
    }

    .produk-pagination-list a,
    .produk-pagination-list span {
        display: flex;
        align-items: center;
        justify-content: center;
        min-width: 68px;
        height: 62px;
        padding: 0 20px;
        box-sizing: border-box;
        border: 1px solid #dee2e6;
        background: #fff;
        color: #b68a50;
        text-decoration: none;
        font-size: 20px;
        line-height: 1;
    }

    /* Sudut kiri dan kanan */
    .produk-pagination-list li:first-child a,
    .produk-pagination-list li:first-child span {
        border-radius: 5px 0 0 5px;
    }

    .produk-pagination-list li:last-child a,
    .produk-pagination-list li:last-child span {
        border-radius: 0 5px 5px 0;
    }

    /* Halaman aktif */
    .produk-pagination-list li.active span {
        position: relative;
        z-index: 1;
        background: #b68a50;
        border-color: #b68a50;
        color: #fff;
        font-weight: 600;
    }

    /* Hover */
    .produk-pagination-list a:hover {
        position: relative;
        z-index: 2;
        background: #f7efe5;
        border-color: #b68a50;
        color: #956b38;
    }

    /* Tombol sebelumnya/selanjutnya saat nonaktif */
    .produk-pagination-list li.disabled span {
        background: #fff;
        color: #aaa;
        cursor: not-allowed;
    }

    .produk-pagination-list svg {
        width: 18px;
        height: 18px;
    }

    /* Tablet */
    @media (max-width: 900px) {
        .produk-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    /* HP */
    @media (max-width: 600px) {
        .produk-section {
            padding: 30px 5%;
        }

        .produk-grid {
            grid-template-columns: 1fr;
        }

        .produk-heading h1 {
            font-size: 28px;
        }

        .produk-pagination {
            flex-direction: column;
            align-items: center;
            gap: 15px;
        }

        .produk-pagination-info {
            text-align: center;
        }

        .produk-pagination-list a,
        .produk-pagination-list span {
            min-width: 42px;
            height: 42px;
            padding: 0 10px;
            font-size: 16px;
        }
    }
</style>

<section class="produk-section">

    <div class="produk-heading">
        <h1>Produk Dahlia</h1>
        <p>
            Temukan produk pilihan untuk membantu menjaga
            ruangan tetap harum dan nyaman.
        </p>
    </div>

    <div class="produk-grid">
        @forelse ($produks as $produk)

            <div class="produk-card">
                <img
                    class="produk-image"
                    src="{{ asset('images/produk/' . $produk->gambar) }}"
                    alt="{{ $produk->nama_produk }}"
                >

                <div class="produk-info">
                    <h3>{{ $produk->nama_produk }}</h3>

                    <p>
                        <strong>Kategori:</strong>
                        {{ $produk->kategori }}
                    </p>

                    <p>
                        <strong>Varian:</strong>
                        {{ $produk->varian }}
                    </p>

                    <a
                        href="{{ route('produk.detail', $produk->id) }}"
                        class="produk-button"
                    >
                        Lihat Detail Produk
                    </a>
                </div>
            </div>

        @empty

            <div class="produk-empty">
                <h3>Produk belum tersedia</h3>
                <p>Data produk akan ditampilkan di sini.</p>
            </div>

        @endforelse
    </div>

    {{-- PAGINATION --}}
    @if ($produks->total() > 0)

        <div class="produk-pagination">

            <div class="produk-pagination-info">
                Showing {{ $produks->firstItem() }}
                to {{ $produks->lastItem() }}
                of {{ $produks->total() }} results
            </div>

            <nav aria-label="Navigasi halaman produk">
                <ul class="produk-pagination-list">

                    {{-- Tombol Previous --}}
                    @if ($produks->onFirstPage())
                        <li class="disabled">
                            <span aria-disabled="true">&lsaquo;</span>
                        </li>
                    @else
                        <li>
                            <a
                                href="{{ $produks->previousPageUrl() }}"
                                aria-label="Halaman sebelumnya"
                            >&lsaquo;</a>
                        </li>
                    @endif

                    {{-- Nomor halaman --}}
                    @foreach ($produks->getUrlRange(1, $produks->lastPage()) as $page => $url)
                        @if ($page == $produks->currentPage())
                            <li class="active">
                                <span aria-current="page">{{ $page }}</span>
                            </li>
                        @else
                            <li>
                                <a href="{{ $url }}">{{ $page }}</a>
                            </li>
                        @endif
                    @endforeach

                    {{-- Tombol Next --}}
                    @if ($produks->hasMorePages())
                        <li>
                            <a
                                href="{{ $produks->nextPageUrl() }}"
                                aria-label="Halaman selanjutnya"
                            >&rsaquo;</a>
                        </li>
                    @else
                        <li class="disabled">
                            <span aria-disabled="true">&rsaquo;</span>
                        </li>
                    @endif

                </ul>
            </nav>

        </div>

    @endif

</section>
@endsection