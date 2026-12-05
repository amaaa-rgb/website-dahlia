@extends('admin.layout')

@section('title', 'Tambah Foto Galeri')
@section('heading', 'Tambah Foto Galeri')

@section('content')

<div class="content-card">

    <div class="mb-4">
        <h5 class="fw-bold mb-1">Form Tambah Foto</h5>
        <p class="text-muted mb-0">
            Tambahkan dokumentasi kegiatan dan fasilitas perusahaan.
        </p>
    </div>

    <form action="{{ route('admin.galeri.store') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf

        <div class="mb-3">
            <label class="form-label fw-semibold">Judul Foto</label>
            <input type="text"
                   name="judul"
                   class="form-control"
                   value="{{ old('judul') }}"
                   placeholder="Contoh: Perayaan 17 Agustus"
                   required>
            @error('judul')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Kategori</label>
            <select name="kategori" class="form-select" required>
                <option value="">-- Pilih Kategori --</option>
                <option value="Kegiatan Perusahaan" {{ old('kategori') == 'Kegiatan Perusahaan' ? 'selected' : '' }}>Kegiatan Perusahaan</option>
                <option value="Fasilitas Pabrik" {{ old('kategori') == 'Fasilitas Pabrik' ? 'selected' : '' }}>Fasilitas Pabrik</option>
                <option value="Produk" {{ old('kategori') == 'Produk' ? 'selected' : '' }}>Produk</option>
            </select>
            @error('kategori')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Deskripsi</label>
            <textarea name="deskripsi"
                      class="form-control"
                      rows="4"
                      placeholder="Ceritakan tentang foto ini">{{ old('deskripsi') }}</textarea>
            @error('deskripsi')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Tanggal Foto</label>
            <input type="date"
                   name="tanggal"
                   class="form-control"
                   value="{{ old('tanggal') }}">
            @error('tanggal')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="mb-4">
            <label class="form-label fw-semibold">Upload Foto</label>
            <input type="file"
                   name="gambar"
                   class="form-control"
                   accept="image/*"
                   required>
            <small class="text-muted">
                Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
            </small>
            @error('gambar')
                <small class="text-danger d-block">{{ $message }}</small>
            @enderror
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">
                Simpan Foto
            </button>

            <a href="{{ route('admin.galeri.index') }}"
               class="btn btn-secondary">
                Kembali
            </a>
        </div>

    </form>

</div>

@endsection