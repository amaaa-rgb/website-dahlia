@extends('admin.layout')

@section('title', 'Edit Profil Perusahaan')
@section('heading', 'Edit Profil Perusahaan')

@section('content')

<div class="content-card">

    <div class="mb-4">
        <h5 class="fw-bold mb-1">Edit Profil Perusahaan</h5>
        <p class="text-muted mb-0">
            Perbarui informasi PT. Unitama Sari Mas.
        </p>
    </div>

    <form action="{{ route('admin.profil.update', $profil->id) }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label fw-semibold">Nama Perusahaan</label>
            <input type="text"
                   name="nama_perusahaan"
                   class="form-control"
                   value="{{ old('nama_perusahaan', $profil->nama_perusahaan) }}"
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
                      required>{{ old('deskripsi', $profil->deskripsi) }}</textarea>
            @error('deskripsi')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Alamat</label>
            <textarea name="alamat"
                      class="form-control"
                      rows="2">{{ old('alamat', $profil->alamat) }}</textarea>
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
                       value="{{ old('telepon', $profil->telepon) }}">
                @error('telepon')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label fw-semibold">Email</label>
                <input type="email"
                       name="email"
                       class="form-control"
                       value="{{ old('email', $profil->email) }}">
                @error('email')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Visi</label>
            <textarea name="visi"
                      class="form-control"
                      rows="3">{{ old('visi', $profil->visi) }}</textarea>
            @error('visi')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Misi</label>
            <textarea name="misi"
                      class="form-control"
                      rows="4">{{ old('misi', $profil->misi) }}</textarea>
            @error('misi')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="mb-4">
            <label class="form-label fw-semibold">Gambar Perusahaan</label>

            @if($profil->gambar)
                <div class="mb-2">
                    <img src="{{ asset($profil->gambar) }}"
                         width="150"
                         style="border-radius: 8px; object-fit: cover;">
                </div>
            @endif

            <input type="file"
                   name="gambar"
                   class="form-control"
                   accept="image/*">

            <small class="text-muted">
                Kosongkan jika tidak ingin mengganti gambar. Maksimal 2 MB.
            </small>

            @error('gambar')
                <small class="text-danger d-block">{{ $message }}</small>
            @enderror
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">
                Simpan Perubahan
            </button>

            <a href="{{ route('admin.profil.index') }}"
               class="btn btn-secondary">
                Kembali
            </a>
        </div>

    </form>

</div>

@endsection