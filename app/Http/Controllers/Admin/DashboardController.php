<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use App\Models\Artikel;
use App\Models\Profil;
use App\Models\Galeri;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProduk = Produk::count();
        $totalArtikel = Artikel::count();
        $totalProfil = Profil::count();
        $totalGaleri = Galeri::count();

        return view('admin.dashboard', compact(
            'totalProduk',
            'totalArtikel',
            'totalProfil',
            'totalGaleri'
        ));
    }
}