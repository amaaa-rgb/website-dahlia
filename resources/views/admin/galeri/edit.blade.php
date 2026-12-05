@extends('admin.layout')

@section('title', 'Edit Foto Galeri')
@section('heading', 'Edit Foto Galeri')

@section('content')

<div class="content-card">

    <div class="mb-4">
        <h5 class="fw-bold mb-1">Edit Foto Galeri</h5>
        <p class="text-muted mb-0">
            Perbarui informasi dokumentasi perusahaan.
        </p>
    </div>

    <form action="{{ route('admin.galeri.update', $galeri->id) }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label fw-semibold">Judul Foto</label>
            <input type="text"
                   name="judul"
                   class="form-control"
                   value="{{ old('judul', $galeri->judul) }}"
                   required>
            @error('judul')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Kategori</label>
            <select name="kategori" class="form-select" required>
                <option value="Kegiatan Perusahaan" {{ old('kategori', $galeri->kategori) == 'Kegiatan Perusahaan' ? 'selected' : '' }}>Kegiatan Perusahaan</option>
                <option value="Fasilitas Pabrik" {{ old('kategori', $galeri->kategori) == 'Fasilitas Pabrik' ? 'selected' : '' }}>Fasilitas Pabrik</option>
                <option value="Produk" {{ old('kategori', $galeri->kategori) == 'Produk' ? 'selected' : '' }}>Produk</option>
            </select>
            @error('kategori')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Deskripsi</label>
            <textarea name="deskripsi"
                      class="form-control"
                      rows="4">{{ old('deskripsi', $galeri->deskripsi) }}</textarea>
            @error('deskripsi')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Tanggal Foto</label>
            <input type="date"
                   name="tanggal"
                   class="form-control"
                   value="{{ old('tanggal', $galeri->tanggal ? $galeri->tanggal->format('Y-m-d') : '') }}">
            @error('tanggal')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="mb-4">
            <label class="form-label fw-semibold">Foto Saat Ini</label>

            <div class="mb-3">
                <img src="{{ asset($galeri->gambar) }}"
                     width="180"
                     style="height: 120px; object-fit: cover; border-radius: 8px;">
            </div>

            <label class="form-label fw-semibold">Ganti Foto</label>
            <input type="file"
                   name="gambar"
                   class="form-control"
                   accept="image/*">

            <small class="text-muted">
                Kosongkan jika tidak ingin mengganti foto. Maksimal 2 MB.
            </small>

            @error('gambar')
                <small class="text-danger d-block">{{ $message }}</small>
            @enderror
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">
                Simpan Perubahan
            </button>

            <a href="{{ route('admin.galeri.index') }}"
               class="btn btn-secondary">
                Kembali
            </a>
        </div>

    </form>

</div>

@endsection