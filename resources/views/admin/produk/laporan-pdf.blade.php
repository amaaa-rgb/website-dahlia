<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Produk Dahlia</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 11px;
            color: #333;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        .header h2 {
            margin-bottom: 5px;
            color: #174a85;
        }

        .header p {
            margin: 3px;
        }

        .line {
            border-top: 2px solid #174a85;
            margin: 15px 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th, td {
            border: 1px solid #999;
            padding: 7px;
            text-align: center;
            vertical-align: middle;
        }

        th {
            background-color: #174a85;
            color: white;
        }

        .gambar {
            width: 55px;
            height: 50px;
        }

        .deskripsi {
            text-align: left;
        }

        .total {
            margin-top: 15px;
            font-weight: bold;
        }

        .tanggal {
            text-align: right;
            margin-top: 25px;
        }
    </style>
</head>

<body>

    <div class="header">
        <h2>DAHLIA</h2>
        <h3>LAPORAN DATA PRODUK</h3>
        <p>Daftar produk yang ditampilkan pada website Dahlia</p>
    </div>

    <div class="line"></div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Gambar</th>
                <th>Nama Produk</th>
                <th>Kategori</th>
                <th>Varian</th>
                <th>Ukuran</th>
                <th>Deskripsi</th>
            </tr>
        </thead>

        <tbody>
            @forelse($produks as $produk)
                <tr>
                    <td>{{ $loop->iteration }}</td>

                    <td>
                        @php
                            $gambarPath = $produk->gambar
                                ? public_path('images/produk/' . basename($produk->gambar))
                                : null;
                        @endphp

                        @if($gambarPath && file_exists($gambarPath))
                            <img src="{{ $gambarPath }}" class="gambar">
                        @else
                            -
                        @endif
                    </td>

                    <td>{{ $produk->nama_produk }}</td>
                    <td>{{ $produk->kategori }}</td>
                    <td>{{ $produk->varian }}</td>
                    <td>{{ $produk->ukuran }}</td>
                    <td class="deskripsi">{{ $produk->deskripsi }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">Belum ada data produk.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <p class="total">
        Total Produk: {{ $produks->count() }} produk
    </p>

    <div class="tanggal">
        Dicetak pada: {{ date('d-m-Y H:i') }}
    </div>

</body>
</html>