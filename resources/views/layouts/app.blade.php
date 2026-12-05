<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') | PT. Unitama Sari Mas</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            color: #444444;
            background: #ffffff;
            line-height: 1.7;
        }

        header {
            background: #ffffff;
            padding: 18px 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
            box-shadow: 0 2px 10px #eeeeee;
        }

        .logo a {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            color: #393939;
            font-size: 23px;
            font-weight: bold;
            letter-spacing: 1px;
        }

        .logo img {
            width: 85px;
            height: 75px;
            object-fit: contain;
        }

        nav {
            display: flex;
            align-items: center;
            gap: 25px;
            flex-wrap: wrap;
        }

        nav a {
            text-decoration: none;
            color: #b49a75;
            font-size: 16px;
            font-weight: bold;
            transition: 0.3s;
        }

        nav a:hover {
            color: #393939;
        }

        main {
            min-height: 65vh;
        }

        .container {
            padding: 55px 8%;
        }

        .hero {
            background: #f5f4ef;
            padding: 75px 8%;
            border-radius: 10px;
        }

        .hero h1 {
            font-size: 40px;
            color: #393939;
            line-height: 1.3;
            margin-bottom: 18px;
        }

        h2 {
            color: #393939;
            margin-bottom: 18px;
        }

        p {
            margin-bottom: 12px;
        }

        .button {
            display: inline-block;
            background: #b49a75;
            color: white;
            padding: 12px 25px;
            border-radius: 5px;
            text-decoration: none;
            margin-top: 20px;
            transition: 0.3s;
        }

        .button:hover {
            background: #927853;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(
                auto-fit,
                minmax(220px, 1fr)
            );
            gap: 25px;
            margin-top: 25px;
        }

        .card {
            background: white;
            padding: 22px;
            border-radius: 10px;
            box-shadow: 0 3px 15px #eeeeee;
        }

        .card img {
            width: 100%;
            height: 210px;
            object-fit: contain;
            margin-bottom: 12px;
        }

        .card h3 {
            color: #393939;
            margin-bottom: 8px;
        }

        footer {
            background: #393939;
            color: white;
            text-align: center;
            padding: 25px 5%;
            margin-top: 30px;
        }

        footer p {
            margin-bottom: 5px;
        }

        @media (max-width: 600px) {
            header {
                padding: 15px 5%;
                flex-direction: column;
                align-items: flex-start;
            }

            .logo a {
                font-size: 17px;
                gap: 8px;
            }

            .logo img {
                width: 65px;
                height: 55px;
            }

            nav {
                gap: 15px;
            }

            nav a {
                font-size: 14px;
            }

            .container {
                padding: 35px 5%;
            }

            .hero {
                padding: 40px 6%;
            }

            .hero h1 {
                font-size: 30px;
            }
        }
    </style>
</head>

<body>

    <header>
        <div class="logo">
            <a href="{{ route('home') }}">
                <img
                    src="{{ asset('images/logo-unitama.png') }}"
                    alt="Logo PT. Unitama Sari Mas"
                >
                <span>PT. Unitama Sari Mas</span>
            </a>
        </div>

        <nav>
            <a href="{{ route('home') }}">Home</a>
            <a href="{{ route('about') }}">About</a>
            <a href="{{ route('produk') }}">Products</a>
            <a href="{{ route('kontak') }}">Contact</a>
            <a href="{{ route('login') }}">Admin</a>
        </nav>
    </header>

    <main>
        @yield('content')
    </main>

    <footer>
        <p><strong>PT. Unitama Sari Mas</strong></p>
        <p>Produsen produk rumah tangga merek Dahlia.</p>
        <p>&copy; {{ date('Y') }} PT. Unitama Sari Mas. All rights reserved.</p>
    </footer>

</body>
</html>