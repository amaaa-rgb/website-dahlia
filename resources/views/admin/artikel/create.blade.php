@extends('admin.layout')

@section('title', 'Tambah Artikel')
@section('heading', 'Tambah Artikel')

@section('content')

<div class="content-card">

    <h5 class="mb-4">Form Tambah Artikel</h5>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.artikel.store') }}"
          method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label class="form-label">Judul Artikel</label>
            <input type="text" name="judul" class="form-control"
                   value="{{ old('judul') }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Kategori</label>
            <select name="kategori" class="form-select" required>
                <option value="">-- Pilih Kategori --</option>
                @foreach(['Berita Perusahaan', 'Kegiatan', 'Informasi Produk'] as $kategori)
                    <option value="{{ $kategori }}"
                        {{ old('kategori') == $kategori ? 'selected' : '' }}>
                        {{ $kategori }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Tanggal Publikasi</label>
            <input type="date" name="tanggal_publikasi" class="form-control"
                   value="{{ old('tanggal_publikasi', date('Y-m-d')) }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Isi Artikel</label>
            <textarea name="isi" class="form-control" rows="7"
                      required>{{ old('isi') }}</textarea>
        </div>

        <div class="mb-4">
            <label class="form-label">Gambar Artikel</label>
            <input type="file" name="gambar" class="form-control"
                   accept="image/jpeg,image/png,image/webp">
            <small class="text-muted">Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.</small>
        </div>

        <button type="submit" class="btn btn-primary">Simpan Artikel</button>
        <a href="{{ route('admin.artikel.index') }}" class="btn btn-secondary">Kembali</a>
    </form>

</div>

@endsection