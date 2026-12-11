<?php

namespace App\Http\Controllers;

use App\Models\Profil;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProfilController extends Controller
{
    public function index()
    {
        $profils = Profil::latest()->get();

        return view('admin.profil.index', compact('profils'));
    }

    public function create()
    {
        return view('admin.profil.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_perusahaan' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'alamat' => 'nullable|string',
            'telepon' => 'nullable|string|max:30',
            'email' => 'nullable|email|max:255',
            'visi' => 'nullable|string',
            'misi' => 'nullable|string',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        unset($validated['gambar']);

        if ($request->hasFile('gambar')) {
            $folder = public_path('images/uploads/profil');

            if (!is_dir($folder)) {
                mkdir($folder, 0755, true);
            }

            $namaGambar = Str::uuid() . '.' . $request->file('gambar')->extension();
            $request->file('gambar')->move($folder, $namaGambar);

            $validated['gambar'] = 'images/uploads/profil/' . $namaGambar;
        }

        Profil::create($validated);

        return redirect()->route('admin.profil.index')
            ->with('success', 'Profil perusahaan berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $profil = Profil::findOrFail($id);

        return view('admin.profil.edit', compact('profil'));
    }

    public function update(Request $request, $id)
    {
        $profil = Profil::findOrFail($id);

        $validated = $request->validate([
            'nama_perusahaan' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'alamat' => 'nullable|string',
            'telepon' => 'nullable|string|max:30',
            'email' => 'nullable|email|max:255',
            'visi' => 'nullable|string',
            'misi' => 'nullable|string',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        unset($validated['gambar']);

        if ($request->hasFile('gambar')) {
            if ($profil->gambar && file_exists(public_path($profil->gambar))) {
                unlink(public_path($profil->gambar));
            }

            $folder = public_path('images/profil');

            if (!is_dir($folder)) {
                mkdir($folder, 0755, true);
            }

            $namaGambar = Str::uuid() . '.' . $request->file('gambar')->extension();
            $request->file('gambar')->move($folder, $namaGambar);

            $validated['gambar'] = 'images/profil/' . $namaGambar;
        }

        $profil->update($validated);

        return redirect()->route('admin.profil.index')
            ->with('success', 'Profil perusahaan berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $profil = Profil::findOrFail($id);

        if ($profil->gambar && file_exists(public_path($profil->gambar))) {
            unlink(public_path($profil->gambar));
        }

        $profil->delete();

        return redirect()->route('admin.profil.index')
            ->with('success', 'Profil perusahaan berhasil dihapus!');
    }
}