<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\Produk;
class ProdukSeeder extends Seeder
{
    public function run(): void
    {
        $produks = [
            [
                'nama_produk' => 'Aerosolmatic',
                'kategori' => 'Pengharum Ruangan',
                'varian' => 'Aerosolmatic',
                'ukuran' => 'Sesuai kemasan',
                'deskripsi' => 'Produk pengharum ruangan dari Dahlia.',
                'gambar' => 'aerosolmatic.jpg',
            ],
            [
                'nama_produk' => 'Air Freshener',
                'kategori' => 'Pengharum Ruangan',
                'varian' => 'Air Freshener',
                'ukuran' => 'Sesuai kemasan',
                'deskripsi' => 'Pengharum ruangan untuk menciptakan suasana nyaman.',
                'gambar' => 'air freshener.jpg',
            ],
            [
                'nama_produk' => 'Kamper Doubleball',
                'kategori' => 'Kamper',
                'varian' => 'Doubleball',
                'ukuran' => 'Sesuai kemasan',
                'deskripsi' => 'Produk kamper untuk kebutuhan rumah tangga.',
                'gambar' => 'kamper doubleball.jpg',
            ],
            [
                'nama_produk' => 'Kamper Refill',
                'kategori' => 'Kamper',
                'varian' => 'Refill',
                'ukuran' => 'Sesuai kemasan',
                'deskripsi' => 'Produk kamper dalam kemasan isi ulang.',
                'gambar' => 'kamper refill.jpg',
            ],
            [
                'nama_produk' => 'Kamper Dahlia',
                'kategori' => 'Kamper',
                'varian' => 'Kamper',
                'ukuran' => 'Sesuai kemasan',
                'deskripsi' => 'Produk kamper untuk kebutuhan sehari-hari.',
                'gambar' => 'kamper1.jpg',
            ],
            [
                'nama_produk' => 'Kamper Varian 3',
                'kategori' => 'Kamper',
                'varian' => 'Kamper',
                'ukuran' => 'Sesuai kemasan',
                'deskripsi' => 'Pilihan produk kamper dari Dahlia.',
                'gambar' => 'kamper3.jpg',
            ],
            [
                'nama_produk' => 'Lem Lalat',
                'kategori' => 'Pengendali Serangga',
                'varian' => 'Lem Lalat',
                'ukuran' => 'Sesuai kemasan',
                'deskripsi' => 'Produk perekat untuk membantu menangkap lalat.',
                'gambar' => 'lem lalat.jpg',
            ],
            [
                'nama_produk' => 'Minipuff',
                'kategori' => 'Produk Rumah Tangga',
                'varian' => 'Minipuff',
                'ukuran' => 'Sesuai kemasan',
                'deskripsi' => 'Produk Dahlia untuk kebutuhan rumah tangga.',
                'gambar' => 'minipuff.jpg',
            ],
            [
                'nama_produk' => 'Red Diffuser',
                'kategori' => 'Pengharum Ruangan',
                'varian' => 'Diffuser',
                'ukuran' => 'Sesuai kemasan',
                'deskripsi' => 'Produk diffuser untuk menambah keharuman ruangan.',
                'gambar' => 'red diffuser.jpg',
            ],
            [
                'nama_produk' => 'Serap Lembab',
                'kategori' => 'Penyerap Kelembapan',
                'varian' => 'Serap Lembab',
                'ukuran' => 'Sesuai kemasan',
                'deskripsi' => 'Produk untuk membantu menyerap kelembapan.',
                'gambar' => 'serap lembab.jpg',
            ],
        ];
        foreach ($produks as $produk) {
            Produk::create($produk);
        }
    }
}