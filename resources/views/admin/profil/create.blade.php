@extends('admin.layout')

@section('title', 'Tambah Profil Perusahaan')
@section('heading', 'Tambah Profil Perusahaan')

@section('content')

<div class="content-card">

    <div class="mb-4">
        <h5 class="fw-bold mb-1">Form Tambah Profil</h5>
        <p class="text-muted mb-0">
            Masukkan informasi mengenai PT. Unitama Sari Mas.
        </p>
    </div>

    <form action="{{ route('admin.profil.store') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf

        <div class="mb-3">
            <label class="form-label fw-semibold">Nama Perusahaan</label>
            <input type="text"
                   name="nama_perusahaan"
                   class="form-control"
                   value="{{ old('nama_perusahaan') }}"
                   placeholder="Masukkan nama perusahaan"
                   required>
            @error('nama_perusahaan')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Deskripsi Perusahaan</label>
            <textarea name="deskripsi"
                      class="form-control"
                      rows="4"
                      placeholder="Masukkan deskripsi perusahaan"
                      required>{{ old('deskripsi') }}</textarea>
            @error('deskripsi')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Alamat</label>
            <textarea name="alamat"
                      class="form-control"
                      rows="2"
                      placeholder="Masukkan alamat perusahaan">{{ old('alamat') }}</textarea>
            @error('alamat')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label fw-semibold">Nomor Telepon</label>
                <input type="text"
                       name="telepon"
                       class="form-control"
                       value="{{ old('telepon') }}"
                       placeholder="Masukkan nomor telepon">
                @error('telepon')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label fw-semibold">Email</label>
                <input type="email"
                       name="email"
                       class="form-control"
                       value="{{ old('email') }}"
                       placeholder="Masukkan email perusahaan">
                @error('email')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Visi</label>
            <textarea name="visi"
                      class="form-control"
                      rows="3"
                      placeholder="Masukkan visi perusahaan">{{ old('visi') }}</textarea>
            @error('visi')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Misi</label>
            <textarea name="misi"
                      class="form-control"
                      rows="4"
                      placeholder="Masukkan misi perusahaan">{{ old('misi') }}</textarea>
            @error('misi')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="mb-4">
            <label class="form-label fw-semibold">Gambar Perusahaan</label>
            <input type="file"
                   name="gambar"
                   class="form-control"
                   accept="image/*">
            <small class="text-muted">Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.</small>
            @error('gambar')
                <small class="text-danger d-block">{{ $message }}</small>
            @enderror
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">
                Simpan Profil
            </button>

            <a href="{{ route('admin.profil.index') }}"
               class="btn btn-secondary">
                Kembali
            </a>
        </div>

    </form>

</div>

@endsection