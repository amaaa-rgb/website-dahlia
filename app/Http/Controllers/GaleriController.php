<?php

namespace App\Http\Controllers;

use App\Models\Galeri;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class GaleriController extends Controller
{
    public function index()
    {
        $galeris = Galeri::latest()->get();

        return view('admin.galeri.index', compact('galeris'));
    }

    public function create()
    {
        return view('admin.galeri.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'kategori' => 'required|in:Kegiatan Perusahaan,Fasilitas Pabrik,Produk',
            'deskripsi' => 'nullable|string',
            'gambar' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
            'tanggal' => 'nullable|date',
        ]);

        unset($validated['gambar']);

        if ($request->hasFile('gambar')) {
            $folder = public_path('images/uploads/galeri');

            if (!is_dir($folder)) {
                mkdir($folder, 0755, true);
            }

            $namaGambar = Str::uuid() . '.' . $request->file('gambar')->extension();
            $request->file('gambar')->move($folder, $namaGambar);

            $validated['gambar'] = 'images/galeri/' . $namaGambar;
        }

        Galeri::create($validated);

        return redirect()->route('admin.galeri.index')
            ->with('success', 'Foto galeri berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $galeri = Galeri::findOrFail($id);

        return view('admin.galeri.edit', compact('galeri'));
    }

    public function update(Request $request, $id)
    {
        $galeri = Galeri::findOrFail($id);

        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'kategori' => 'required|in:Kegiatan Perusahaan,Fasilitas Pabrik,Produk',
            'deskripsi' => 'nullable|string',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'tanggal' => 'nullable|date',
        ]);

        unset($validated['gambar']);

        if ($request->hasFile('gambar')) {
            if ($galeri->gambar && file_exists(public_path($galeri->gambar))) {
                unlink(public_path($galeri->gambar));
            }

            $folder = public_path('images/galeri');

            if (!is_dir($folder)) {
                mkdir($folder, 0755, true);
            }

            $namaGambar = Str::uuid() . '.' . $request->file('gambar')->extension();
            $request->file('gambar')->move($folder, $namaGambar);

            $validated['gambar'] = 'images/galeri/' . $namaGambar;
        }

        $galeri->update($validated);

        return redirect()->route('admin.galeri.index')
            ->with('success', 'Foto galeri berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $galeri = Galeri::findOrFail($id);

        if ($galeri->gambar && file_exists(public_path($galeri->gambar))) {
            unlink(public_path($galeri->gambar));
        }

        $galeri->delete();

        return redirect()->route('admin.galeri.index')
            ->with('success', 'Foto galeri berhasil dihapus!');
    }
}