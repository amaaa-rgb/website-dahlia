@extends('admin.layout')

@section('title', 'Data Produk')
@section('heading', 'Data Produk')

@section('content')

<div class="content-card">

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h5>Daftar Produk</h5>
            <p class="text-muted mb-0">
                Semua data produk yang ditampilkan pada website Dahlia.
            </p>
        </div>

        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('admin.produk.laporan') }}" class="btn btn-danger">
                <i class="bi bi-file-earmark-pdf"></i> Download PDF
            </a>

            <a href="{{ route('admin.produk.create') }}" class="btn btn-primary">
                + Tambah Produk
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('admin.produk.index') }}" method="GET"
          class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">

        <div class="d-flex align-items-center gap-2">
            <span>Tampilkan</span>

            <select name="entries" class="form-select form-select-sm"
                    style="width: 80px;" onchange="this.form.submit()">
                @foreach([5, 10, 25, 50, 100] as $jumlah)
                    <option value="{{ $jumlah }}"
                        {{ (int) $entries === $jumlah ? 'selected' : '' }}>
                        {{ $jumlah }}
                    </option>
                @endforeach
            </select>

            <span>data</span>
        </div>

        <div class="d-flex gap-2">
            <input type="text" name="search" class="form-control form-control-sm"
                   placeholder="Cari produk..." value="{{ $search ?? '' }}">

            <button type="submit" class="btn btn-primary btn-sm">Cari</button>

            <a href="{{ route('admin.produk.index') }}"
               class="btn btn-secondary btn-sm">Reset</a>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Gambar</th>
                    <th>Nama Produk</th>
                    <th>Kategori</th>
                    <th>Varian</th>
                    <th>Ukuran</th>
                    <th>Deskripsi</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($produks as $produk)
                    <tr>
                        <td>{{ $produks->firstItem() + $loop->index }}</td>

                        <td>
                            @if($produk->gambar)
                                <img
                                    src="{{ asset('images/produk/' . basename($produk->gambar)) }}"
                                    class="product-image"
                                    alt="{{ $produk->nama_produk }}"
                                    style="width: 65px; height: 55px; object-fit: contain;"
                                >
                            @else
                                <span class="text-muted">Tidak ada</span>
                            @endif
                        </td>

                        <td>{{ $produk->nama_produk }}</td>
                        <td>{{ $produk->kategori }}</td>
                        <td>{{ $produk->varian }}</td>
                        <td>{{ $produk->ukuran }}</td>
                        <td>{{ \Illuminate\Support\Str::limit($produk->deskripsi, 50) }}</td>

                        <td>
                            <a href="{{ route('admin.produk.edit', $produk->id) }}"
                               class="btn btn-warning btn-sm mb-1">
                                Edit
                            </a>

                            <form action="{{ route('admin.produk.destroy', $produk->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn btn-danger btn-sm">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center">
                            Belum ada data produk.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="d-flex flex-wrap justify-content-between align-items-center mt-3">
        <div class="text-muted small">
            @if($produks->total() > 0)
                Menampilkan {{ $produks->firstItem() }} sampai
                {{ $produks->lastItem() }} dari {{ $produks->total() }} data
            @else
                Tidak ada data yang ditampilkan
            @endif
        </div>

        <div>
            {{ $produks->links('pagination::bootstrap-5') }}
        </div>
    </div>

</div>

@endsection