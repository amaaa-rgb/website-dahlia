<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Artikel;
use App\Models\Profil;
use App\Models\Galeri;

class HalamanController extends Controller
{
    // HALAMAN HOME
    public function home()
    {
        $profil = Profil::latest()->first();
        $produks = Produk::latest()->take(6)->get();
        $artikels = Artikel::latest()->take(3)->get();
        $galeris = Galeri::latest()->take(6)->get();

        return view('page.home', compact(
            'profil',
            'produks',
            'artikels',
            'galeris'
        ));
    }

    // HALAMAN TENTANG KAMI
    public function about()
    {
        $profil = Profil::latest()->first();

        return view('page.about', compact('profil'));
    }

    // HALAMAN KONTAK
    public function kontak()
    {
        $profil = Profil::latest()->first();

        return view('page.kontak', compact('profil'));
    }

    // HALAMAN PRODUK
    public function produk()
    {
        $produks = Produk::latest()->paginate(5);

        return view('page.produk', compact('produks'));
    }

    // DETAIL PRODUK
    public function detailProduk($id)
    {
        $produk = Produk::findOrFail($id);

        return view('page.detail-produk', compact('produk'));
    }

    // HALAMAN ARTIKEL
    public function artikel()
    {
        $artikels = Artikel::latest()->paginate(6);

        return view('page.artikel', compact('artikels'));
    }

    // HALAMAN GALERI
    public function galeri()
    {
        $galeris = Galeri::latest()->paginate(12);

        return view('page.galeri', compact('galeris'));
    }
}