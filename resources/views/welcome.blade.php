<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dahlia | Company Profile</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            scroll-behavior: smooth;
        }

        body {
            font-family: Arial, sans-serif;
            color: #20264a;
            background: #f7f8ff;
        }

        header {
            background: #1729a8;
            padding: 20px 8%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            flex-wrap: wrap;
        }

        .logo {
            color: white;
            font-size: 25px;
            font-weight: bold;
            letter-spacing: 2px;
        }

        nav {
            display: flex;
            gap: 25px;
            flex-wrap: wrap;
        }

        nav a {
            color: white;
            text-decoration: none;
            font-size: 14px;
        }

        nav a:hover {
            color: #bfcaff;
        }

        .hero {
            min-height: 480px;
            padding: 70px 8%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 45px;
            flex-wrap: wrap;
            background: linear-gradient(120deg, #e7ecff, #ffffff);
        }

        .hero-text {
            flex: 1 1 320px;
        }

        .tag {
            display: inline-block;
            background: #dce4ff;
            color: #1729a8;
            padding: 10px 16px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: bold;
            margin-bottom: 22px;
        }

        h1 {
            font-size: clamp(36px, 5vw, 55px);
            line-height: 1.15;
            margin-bottom: 20px;
        }

        h1 span {
            color: #263fc4;
        }

        .hero-text p {
            color: #606781;
            line-height: 1.8;
            max-width: 500px;
        }

        .button {
            display: inline-block;
            margin-top: 25px;
            padding: 14px 24px;
            border-radius: 8px;
            background: #2439bd;
            color: white;
            text-decoration: none;
            font-weight: bold;
        }

        .button:hover {
            background: #101d79;
        }

        .hero-art {
            flex: 1 1 280px;
            min-height: 300px;
            border-radius: 25px;
            background: linear-gradient(145deg, #263fc4, #101d79);
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            padding: 30px;
            box-shadow: 0 15px 35px #1729a826;
        }

        .flower {
            font-size: 90px;
            margin-bottom: 12px;
        }

        .hero-art h2 {
            font-size: 35px;
            letter-spacing: 4px;
            margin-bottom: 10px;
        }

        section {
            padding: 75px 8%;
        }

        .section-title {
            text-align: center;
            margin-bottom: 40px;
        }

        .section-title h2 {
            font-size: 32px;
            margin-bottom: 12px;
        }

        .section-title p {
            color: #737991;
            line-height: 1.7;
        }

        .about {
            background: white;
            text-align: center;
        }

        .about-text {
            max-width: 780px;
            margin: auto;
            color: #606781;
            line-height: 1.9;
        }

        .products {
            display: grid;
            grid-template-columns: repeat(
                auto-fit,
                minmax(220px, 1fr)
            );
            gap: 25px;
        }

        .product-card {
            background: white;
            border-radius: 16px;
            padding: 25px;
            text-align: center;
            box-shadow: 0 5px 25px #1729a80d;
            transition: transform 0.3s;
        }

        .product-card:hover {
            transform: translateY(-6px);
        }

        .product-icon {
            height: 145px;
            background: #edf0ff;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 60px;
            margin-bottom: 20px;
        }

        .product-card h3 {
            margin-bottom: 12px;
        }

        .product-card p {
            color: #737991;
            font-size: 14px;
            line-height: 1.7;
        }

        .badge {
            display: inline-block;
            margin-top: 15px;
            padding: 7px 13px;
            border-radius: 20px;
            color: #2439bd;
            background: #e7ecff;
            font-size: 12px;
        }

        .contact {
            background: #1729a8;
            color: white;
            text-align: center;
        }

        .contact .section-title p {
            color: #e2e6ff;
        }

        .contact-info {
            line-height: 2;
            color: #e2e6ff;
        }

        .contact .button {
            background: white;
            color: #1729a8;
        }

        footer {
            padding: 25px 8%;
            text-align: center;
            background: #101d79;
            color: white;
            font-size: 13px;
            line-height: 1.8;
        }

        @media (max-width: 600px) {
            header {
                padding: 20px 6%;
            }

            nav {
                gap: 15px;
            }

            .hero {
                padding: 50px 6%;
            }

            section {
                padding: 55px 6%;
            }
        }
    </style>
</head>

<body>

    <header>
        <div class="logo">DAHLIA.</div>

        <nav>
            <a href="#home">Home</a>
            <a href="#tentang">Tentang Kami</a>
            <a href="#produk">Produk</a>
            <a href="#kontak">Kontak</a>
        </nav>
    </header>

    <main>
        <section class="hero" id="home">
            <div class="hero-text">
                <span class="tag">COMPANY PROFILE</span>

                <h1>
                    Kesegaran untuk
                    <span>Setiap Ruangan</span>
                </h1>

                <p>
                    Kenali produk Dahlia, pilihan produk pewangi
                    dan kebutuhan rumah tangga untuk membantu
                    menciptakan suasana rumah yang nyaman dan segar.
                </p>

                <a href="#produk" class="button">
                    Jelajahi Produk →
                </a>
            </div>

            <div class="hero-art">
                <div class="flower">✿</div>
                <h2>DAHLIA</h2>
                <p>Freshness for Your Home</p>
            </div>
        </section>

        <section class="about" id="tentang">
            <div class="section-title">
                <h2>Tentang Kami</h2>
                <p>Mengenal Dahlia lebih dekat</p>
            </div>

            <p class="about-text">
                Dahlia merupakan merek produk kebutuhan rumah tangga,
                termasuk produk kamper dan pengharum ruangan.
                Halaman ini dibuat untuk memperkenalkan kategori
                produk, informasi, serta kegunaan produk Dahlia
                kepada pengunjung website.
            </p>
        </section>

        <section id="produk">
            <div class="section-title">
                <h2>Kategori Produk</h2>
                <p>Produk untuk membantu menjaga kenyamanan rumah.</p>
            </div>

            <div class="products">
                <div class="product-card">
                    <div class="product-icon">🧺</div>
                    <h3>Kamper Lemari</h3>
                    <p>
                        Produk untuk membantu menjaga kesegaran
                        area penyimpanan pakaian dan lemari.
                    </p>
                    <span class="badge">Produk Kamper</span>
                </div>

                <div class="product-card">
                    <div class="product-icon">🌸</div>
                    <h3>Air Freshener</h3>
                    <p>
                        Pengharum ruangan untuk membantu
                        menciptakan suasana yang lebih segar.
                    </p>
                    <span class="badge">Pengharum Ruangan</span>
                </div>

                <div class="product-card">
                    <div class="product-icon">✨</div>
                    <h3>Varian Produk</h3>
                    <p>
                        Kenali pilihan varian produk berdasarkan
                        aroma dan jenis kemasan yang tersedia.
                    </p>
                    <span class="badge">Pilihan Varian</span>
                </div>
            </div>
        </section>

        <section class="contact" id="kontak">
            <div class="section-title">
                <h2>Hubungi Kami</h2>
                <p>Ingin mengetahui informasi lebih lanjut?</p>
            </div>

            <div class="contact-info">
                <p><strong>DAHLIA</strong></p>
                <p>Informasi produk dan kebutuhan rumah tangga.</p>
                <p>Informasi kontak resmi dapat ditambahkan di sini.</p>
            </div>
        </section>
    </main>

    <footer>
        <p>© 2026 Dahlia Company Profile</p>
        <p>Website tugas praktikum Rekayasa Web</p>
    </footer>

</body>
</html>