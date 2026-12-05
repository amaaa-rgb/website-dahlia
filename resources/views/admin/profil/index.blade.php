@extends('admin.layout')

@section('title', 'Data Profil Perusahaan')
@section('heading', 'Data Profil Perusahaan')

@section('content')

<div class="content-card">

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h5 class="fw-bold mb-1">Profil Perusahaan</h5>
            <p class="text-muted mb-0">
                Kelola informasi profil PT. Unitama Sari Mas.
            </p>
        </div>

        <a href="{{ route('admin.profil.create') }}" class="btn btn-primary">
            + Tambah Profil
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th width="60">No</th>
                    <th>Nama Perusahaan</th>
                    <th>Alamat</th>
                    <th>Email</th>
                    <th>Gambar</th>
                    <th width="160">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($profils as $profil)
                    <tr>
                        <td>{{ $loop->iteration }}</td>

                        <td class="fw-semibold">
                            {{ $profil->nama_perusahaan }}
                        </td>

                        <td>{{ $profil->alamat ?? '-' }}</td>

                        <td>{{ $profil->email ?? '-' }}</td>

                        <td>
                            @if($profil->gambar)
                                <img src="{{ asset($profil->gambar) }}"
                                     width="75"
                                     height="55"
                                     style="object-fit: cover; border-radius: 6px;">
                            @else
                                -
                            @endif
                        </td>

                        <td>
                            <a href="{{ route('admin.profil.edit', $profil->id) }}"
                               class="btn btn-warning btn-sm">
                                Edit
                            </a>

                            <form action="{{ route('admin.profil.destroy', $profil->id) }}"
                                  method="POST"
                                  class="d-inline"
                                  onsubmit="return confirm('Yakin ingin menghapus profil ini?')">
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
                        <td colspan="6" class="text-center text-muted py-4">
                            Belum ada data profil perusahaan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

@endsection