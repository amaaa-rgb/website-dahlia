@extends('admin.layout')

@section('title', 'Data Artikel')
@section('heading', 'Data Artikel')

@section('content')

<div class="content-card">

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h5>Daftar Artikel & Berita</h5>
            <p class="text-muted mb-0">
                Kelola informasi dan kegiatan perusahaan Dahlia.
            </p>
        </div>

        <a href="{{ route('admin.artikel.create') }}" class="btn btn-primary">
            + Tambah Artikel
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('admin.artikel.index') }}" method="GET"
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
            <input type="text" name="search"
                   class="form-control form-control-sm"
                   placeholder="Cari artikel..."
                   value="{{ $search ?? '' }}">

            <button type="submit" class="btn btn-primary btn-sm">Cari</button>

            <a href="{{ route('admin.artikel.index') }}"
               class="btn btn-secondary btn-sm">Reset</a>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Gambar</th>
                    <th>Judul Artikel</th>
                    <th>Kategori</th>
                    <th>Tanggal Publikasi</th>
                    <th>Isi Artikel</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($artikels as $artikel)
                    <tr>
                        <td>{{ $artikels->firstItem() + $loop->index }}</td>

                        <td>
                            @if($artikel->gambar)
                                <img src="{{ asset($artikel->gambar) }}"
                                     alt="{{ $artikel->judul }}"
                                     style="width: 65px; height: 55px; object-fit: cover;">
                            @else
                                <span class="text-muted">Tidak ada</span>
                            @endif
                        </td>

                        <td>{{ $artikel->judul }}</td>
                        <td>{{ $artikel->kategori }}</td>
                        <td>{{ $artikel->tanggal_publikasi->format('d-m-Y') }}</td>
                        <td>
                            {{ \Illuminate\Support\Str::limit(strip_tags($artikel->isi), 50) }}
                        </td>

                        <td>
                            <a href="{{ route('admin.artikel.edit', $artikel->id) }}"
                               class="btn btn-warning btn-sm mb-1">
                                Edit
                            </a>

                            <form action="{{ route('admin.artikel.destroy', $artikel->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Yakin ingin menghapus artikel ini?')">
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
                        <td colspan="7" class="text-center">
                            Belum ada data artikel.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="d-flex flex-wrap justify-content-between align-items-center mt-3">
        <div class="text-muted small">
            @if($artikels->total() > 0)
                Menampilkan {{ $artikels->firstItem() }} sampai
                {{ $artikels->lastItem() }} dari {{ $artikels->total() }} data
            @else
                Tidak ada data yang ditampilkan
            @endif
        </div>

        {{ $artikels->links('pagination::bootstrap-5') }}
    </div>

</div>

@endsection