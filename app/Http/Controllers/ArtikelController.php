<?php

namespace App\Http\Controllers;

use App\Models\Artikel;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ArtikelController extends Controller
{
    public function index(Request $request)
    {
        $entries = (int) $request->get('entries', 10);

        if (!in_array($entries, [5, 10, 25, 50, 100])) {
            $entries = 10;
        }

        $search = $request->get('search');

        $artikels = Artikel::when($search, function ($query) use ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                    ->orWhere('kategori', 'like', "%{$search}%");
            });
        })
        ->latest()
        ->paginate($entries)
        ->withQueryString();

        return view('admin.artikel.index', compact(
            'artikels',
            'search',
            'entries'
        ));
    }

    public function create()
    {
        return view('admin.artikel.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'kategori' => 'required|in:Berita Perusahaan,Kegiatan,Informasi Produk',
            'isi' => 'required|string',
            'tanggal_publikasi' => 'required|date',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        unset($validated['gambar']);

        if ($request->hasFile('gambar')) {
            $folder = public_path('images/uploads/artikel');

            if (!is_dir($folder)) {
                mkdir($folder, 0755, true);
            }

            $namaGambar = Str::uuid() . '.' .
                $request->file('gambar')->extension();

            $request->file('gambar')->move($folder, $namaGambar);

            $validated['gambar'] = 'images/uploads/artikel/' . $namaGambar;
        }

        Artikel::create($validated);

        return redirect()->route('admin.artikel.index')
            ->with('success', 'Artikel berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $artikel = Artikel::findOrFail($id);

        return view('admin.artikel.edit', compact('artikel'));
    }

    public function update(Request $request, $id)
    {
        $artikel = Artikel::findOrFail($id);

        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'kategori' => 'required|in:Berita Perusahaan,Kegiatan,Informasi Produk',
            'isi' => 'required|string',
            'tanggal_publikasi' => 'required|date',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        unset($validated['gambar']);

        if ($request->hasFile('gambar')) {
            if ($artikel->gambar && file_exists(public_path($artikel->gambar))) {
                unlink(public_path($artikel->gambar));
            }

            $folder = public_path('images/artikel');

            if (!is_dir($folder)) {
                mkdir($folder, 0755, true);
            }

            $namaGambar = Str::uuid() . '.' .
                $request->file('gambar')->extension();

            $request->file('gambar')->move($folder, $namaGambar);

            $validated['gambar'] = 'images/artikel/' . $namaGambar;
        }

        $artikel->update($validated);

        return redirect()->route('admin.artikel.index')
            ->with('success', 'Artikel berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $artikel = Artikel::findOrFail($id);

        if ($artikel->gambar && file_exists(public_path($artikel->gambar))) {
            unlink(public_path($artikel->gambar));
        }

        $artikel->delete();

        return redirect()->route('admin.artikel.index')
            ->with('success', 'Artikel berhasil dihapus!');
    }
}