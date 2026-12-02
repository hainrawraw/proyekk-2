<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        @if (!empty($kategori))
            {{ $kategori }} | Rich Gallery
        @else
            Katalog Buket | Rich Gallery
        @endif
    </title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'DM Sans', Arial, sans-serif;
            background: linear-gradient(180deg, #fff9fa 0%, #fff1f3 100%);
            color: #62434f;
            line-height: 1.7;
        }

        /* =========================
           NAVBAR (SERAGAM)
        ========================= */

        .navbar {
            background: rgba(255, 250, 250, 0.97);
            border-bottom: 1px solid #f3e3e8;
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .nav-content {
            width: 90%;
            max-width: 1200px;
            min-height: 82px;
            margin: auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 25px;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-shrink: 0;
            text-decoration: none;
        }

        .logo img {
            width: 58px;
            height: 58px;
            border-radius: 50%;
            object-fit: contain;
            flex-shrink: 0;
        }

        .logo-text {
            font-family: 'Playfair Display', Georgia, serif;
            font-size: 23px;
            font-weight: 700;
            color: #62434f;
        }

        .nav-menu {
            display: flex;
            align-items: center;
            gap: 27px;
            list-style: none;
            margin: 0;
            padding: 0;
        }

        .nav-menu a {
            color: #62434f;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            transition: 0.2s;
            border-radius: 8px;
        }

        .nav-menu a:hover {
            color: #c17c94;
        }

        .nav-menu a:active {
            transform: scale(0.97);
            color: #9e4f6a;
        }

        .nav-menu a.active {
            color: #b85879;
            font-weight: 700;
        }

        .nav-menu .nav-cta {
            background: #f9e1e8;
            padding: 10px 16px;
            border-radius: 8px;
        }

        .nav-menu .nav-cta:hover {
            background: #f4cdd9;
            color: #62434f;
        }

        .nav-menu .nav-cta.active {
            background: #e6b2c3;
            color: #4f2f3b;
            box-shadow: 0 0 0 2px #c17c94;
        }

        .nav-toggle {
            display: none;
            border: 0;
            background: transparent;
            color: #62434f;
            font-size: 28px;
            cursor: pointer;
        }

        /* =========================
           KONTEN PRODUK
        ========================= */

        .container {
            padding: 34px 24px 75px;
            max-width: 1120px;
            margin: auto;
        }

        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 18px;
            gap: 12px;
            flex-wrap: wrap;
        }

        .back {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            text-decoration: none;
            color: #62434f;
            background: #fff;
            border: 1px solid #f0dce3;
            padding: 8px 16px;
            border-radius: 999px;
            font-size: 13px;
            font-weight: 600;
            transition: 0.2s;
        }

        .back:hover {
            background: #fce9ef;
            color: #a85f76;
        }

        .category-filter {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 8px;
            margin-bottom: 26px;
        }

        .filter-pill {
            display: inline-block;
            width: fit-content;
            text-decoration: none;
            background: #ffffff;
            color: #62434f;
            border: 1px solid #f0dce3;
            padding: 7px 15px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 600;
            transition: 0.2s;
        }

        .filter-pill:hover,
        .filter-pill.active {
            background: #bd718a;
            border-color: #bd718a;
            color: #ffffff;
        }

        .title {
            text-align: center;
            padding: 35px 20px;
            margin-bottom: 24px;
            border-radius: 20px;
            background: linear-gradient(135deg, #f9dfe5, #fff0f2, #f6d6df);
            border: 1px solid #f2d0da;
            box-shadow: 0 5px 18px rgba(180, 105, 130, 0.08);
        }

        .title h1 {
            font-family: 'Playfair Display', Georgia, serif;
            font-size: 38px;
            color: #62434f;
            margin-bottom: 10px;
        }

        .title p {
            color: #866e78;
            font-size: 15px;
        }

        /* Kotak nama kategori pas mengikuti teks */
        .category-badge {
            display: inline-block;
            width: fit-content;
            max-width: 100%;
            background: #f9dfe5;
            color: #a85f76;
            padding: 5px 12px;
            border-radius: 999px;
            font-size: 11.5px;
            line-height: 1.3;
            margin-bottom: 10px;
            font-weight: 700;
            letter-spacing: 0.2px;
        }

        .products {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 20px;
            max-width: 980px;
            margin: auto;
        }

        .card {
            background: rgba(255, 255, 255, 0.95);
            border: 1px solid #f5e1e6;
            border-radius: 17px;
            overflow: hidden;
            box-shadow: 0 5px 18px rgba(150, 90, 110, 0.09);
            transition: transform 0.2s, box-shadow 0.2s;
            display: flex;
            flex-direction: column;
        }

        .card:hover {
            transform: translateY(-4px);
            box-shadow: 0 9px 23px rgba(150, 90, 110, 0.15);
        }

        .photo {
            height: 195px;
            margin: 10px 10px 0;
            border-radius: 12px;
            background: linear-gradient(135deg, #f8e5e9, #f0d8df);
            display: flex;
            justify-content: center;
            align-items: center;
            color: #9c7180;
            overflow: hidden;
        }

        .photo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .card-content {
            padding: 15px 16px 18px;
            display: flex;
            flex-direction: column;
            flex: 1;
        }

        .card h3 {
            margin-bottom: 8px;
            font-family: 'Playfair Display', Georgia, serif;
            font-size: 18px;
            color: #62434f;
        }

        .description {
            font-size: 13px;
            color: #866e78;
            margin-bottom: 12px;
            line-height: 1.55;
            flex: 1;
        }

        .price {
            color: #b85879;
            font-weight: 700;
            font-size: 17px;
            margin-bottom: 6px;
        }

        .stock {
            font-size: 13px;
            color: #866e78;
            margin-bottom: 14px;
        }

        .detail {
            display: block;
            text-align: center;
            background: linear-gradient(90deg, #c98294, #b96f84);
            color: white;
            text-decoration: none;
            padding: 11px;
            border-radius: 25px;
            font-size: 14px;
            font-weight: 700;
            transition: 0.2s;
        }

        .detail:hover {
            background: #a95e74;
        }

        .empty {
            grid-column: 1 / -1;
            text-align: center;
            background: white;
            padding: 35px;
            border-radius: 15px;
            border: 1px solid #f3dce3;
        }

        .empty h3 {
            font-family: 'Playfair Display', Georgia, serif;
            margin-bottom: 8px;
        }

        .empty p {
            color: #866e78;
            font-size: 14px;
        }

        /* =========================
           FOOTER (SERAGAM)
        ========================= */

        .footer {
            background: #62434f;
            color: white;
            padding: 48px 0 22px;
        }

        .footer-content {
            width: 90%;
            max-width: 1200px;
            margin: auto;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 50px;
            padding-bottom: 36px;
        }

        .footer .logo {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 16px;
            text-decoration: none;
        }

        .footer .logo img {
            width: 58px;
            height: 58px;
            border-radius: 50%;
            object-fit: contain;
            flex-shrink: 0;
        }

        .footer .logo-text {
            color: white;
            font-family: 'Playfair Display', Georgia, serif;
            font-size: 28px;
            font-weight: 700;
        }

        .footer p {
            color: #f2dce4;
            font-size: 15px;
            line-height: 1.8;
            margin-bottom: 8px;
        }

        .footer h3 {
            font-family: 'Playfair Display', Georgia, serif;
            font-size: 22px;
            margin-bottom: 14px;
            color: white;
        }

        .footer a {
            color: #f2dce4;
            text-decoration: none;
            font-size: 15px;
        }

        .footer a:hover {
            color: #f6c9d8;
        }

        .copyright {
            text-align: center;
            border-top: 1px solid #866774;
            padding-top: 18px;
            margin-bottom: 0 !important;
            font-size: 13px !important;
        }

        /* =========================
           RESPONSIVE
        ========================= */

        @media (max-width: 800px) {
            .products {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .title h1 {
                font-size: 32px;
            }
        }

        @media (max-width: 700px) {
            .nav-content {
                min-height: 72px;
            }

            .nav-toggle {
                display: block;
            }

            .nav-menu {
                display: none;
                position: absolute;
                top: 72px;
                left: 0;
                width: 100%;
                background: #fffafa;
                padding: 20px 5%;
                flex-direction: column;
                align-items: flex-start;
                gap: 20px;
                border-bottom: 1px solid #f3e3e8;
            }

            .nav-menu.show {
                display: flex;
            }

            .footer {
                padding: 38px 0 20px;
            }

            .footer-content {
                grid-template-columns: 1fr;
                gap: 28px;
            }

            .footer .logo-text {
                font-size: 24px;
            }

            .footer h3 {
                font-size: 20px;
            }

            .footer p,
            .footer a {
                font-size: 14px;
            }
        }

        @media (max-width: 550px) {
            .products {
                grid-template-columns: 1fr;
            }

            .container {
                padding: 20px 15px 45px;
            }

            .title {
                padding: 28px 12px;
            }

            .title h1 {
                font-size: 28px;
            }

            .photo {
                height: 220px;
            }
        }
    </style>
</head>

<body>

    @php
        $daftarKategori = [
            'Fresh Flower'      => ['fresh flower', 'fresh'],
            'Artificial Flower' => ['artificial flower', 'artificial'],
            'Hot Air Balon'     => ['hot air balon', 'balon', 'balloon'],
            'Sun Flower'        => ['sun flower', 'sunflower', 'flower'],
            'Bouquet Graduation'=> ['bouquet graduation', 'graduation', 'wisuda'],
            'Money Bouquet'     => ['money bouquet', 'money', 'uang'],
            'Bouquet Snack'     => ['bouquet snack', 'snack', 'snak'],
        ];

        $rawKategori = trim((string) ($kategori ?? request('kategori', '')));
        $normInput = strtolower($rawKategori);

        $judulKategori = 'Katalog Buket';
        $aliasesAktif = [];

        foreach ($daftarKategori as $namaResmi => $aliases) {
            if ($normInput === strtolower($namaResmi) || in_array($normInput, $aliases, true)) {
                $judulKategori = $namaResmi;
                $aliasesAktif = array_merge([strtolower($namaResmi)], $aliases);
                break;
            }
        }

        if ($judulKategori === 'Katalog Buket' && $rawKategori !== '') {
            $judulKategori = $rawKategori;
            $aliasesAktif = [$normInput];
        }

        $produkTampil = collect($produks ?? []);
        if (!empty($aliasesAktif)) {
            $filtered = $produkTampil->filter(function ($item) use ($aliasesAktif) {
                $katProduk = strtolower(trim((string) ($item->kategori ?? '')));
                if ($katProduk === '') {
                    return false;
                }
                foreach ($aliasesAktif as $alias) {
                    if ($katProduk === $alias || str_contains($katProduk, $alias)) {
                        return true;
                    }
                }
                return false;
            });

            // Jika controller belum memfilter, pakai hasil filter; jika sudah difilter oleh controller, pertahankan
            if ($filtered->isNotEmpty() || request()->has('kategori')) {
                $produkTampil = $filtered;
            }
        }
    @endphp

    <!-- NAVBAR -->
    <header class="navbar">
        <div class="nav-content">

            <a href="{{ url('/') }}" class="logo">
                <img src="{{ asset('images/logo.png') }}"
                     alt="Logo Rich Gallery">

                <span class="logo-text">Rich Gallery</span>
            </a>

            <button class="nav-toggle"
                    id="navToggle"
                    type="button"
                    aria-label="Buka menu navigasi"
                    aria-expanded="false">
                ☰
            </button>

            <ul class="nav-menu" id="navMenu">
                <li>
                    <a href="{{ url('/') }}"
                       class="{{ request()->is('/') ? 'active' : '' }}"
                       data-route-home="true">
                        Beranda
                    </a>
                </li>

                <li>
                    <a href="{{ url('/kategori') }}"
                       class="{{ request()->is('kategori*') || request()->is('produk*') ? 'active' : '' }}">
                        Katalog
                    </a>
                </li>

                <li>
                    <a href="{{ url('/#tentang') }}"
                       class="nav-anchor"
                       data-hash="#tentang">
                        Tentang Kami
                    </a>
                </li>

                <li>
                    <a href="{{ url('/#kontak') }}"
                       class="nav-anchor"
                       data-hash="#kontak">
                        Kontak
                    </a>
                </li>

                <li>
                    <a href="{{ url('/#custom') }}"
                       class="nav-cta nav-anchor"
                       data-hash="#custom">
                        Custom Buket
                    </a>
                </li>
            </ul>

        </div>
    </header>

    <!-- ISI KATALOG PRODUK -->
    <main class="container">

        <div class="top-bar">
            <a href="{{ url('/kategori') }}" class="back">
                ← Kembali ke Kategori
            </a>
        </div>

        <div class="title">
            <h1>{{ $judulKategori }}</h1>
            <p>Pilih buket untuk momen spesialmu</p>
        </div>

        <!-- PILIHAN JENIS KATEGORI -->
        <div class="category-filter" aria-label="Filter kategori produk">
            <a href="{{ url('/produk') }}"
               class="filter-pill {{ $rawKategori === '' ? 'active' : '' }}">
                Semua
            </a>
            @foreach ($daftarKategori as $namaKat => $aliasKat)
                <a href="{{ url('/produk?kategori=' . urlencode($namaKat)) }}"
                   class="filter-pill {{ $judulKategori === $namaKat ? 'active' : '' }}">
                    {{ $namaKat }}
                </a>
            @endforeach
        </div>

        <section class="products">

            @forelse ($produkTampil as $produk)
                @php
                    $labelKategoriProduk = trim((string) ($produk->kategori ?? ''));
                    if ($labelKategoriProduk === '') {
                        $labelKategoriProduk = $judulKategori !== 'Katalog Buket' ? $judulKategori : 'Buket';
                    }
                    $fallbackImg = asset('images/bunga.png');
                    $fotoSrc = $produk->foto ? asset('storage/' . $produk->foto) : $fallbackImg;
                @endphp

                <div class="card">

                    <div class="photo">
                        <img
                            src="{{ $fotoSrc }}"
                            alt="{{ $produk->nama_produk }}"
                            onerror="this.onerror=null; this.src='{{ $fallbackImg }}';"
                        >
                    </div>

                    <div class="card-content">

                        <span class="category-badge">
                            {{ $labelKategoriProduk }}
                        </span>

                        <h3>{{ $produk->nama_produk }}</h3>

                        <p class="description">
                            {{ $produk->deskripsi ?: 'Buket cantik dari Rich Gallery.' }}
                        </p>

                        <p class="price">
                            Rp{{ number_format($produk->harga, 0, ',', '.') }}
                        </p>

                        <p class="stock">
                            Stok: {{ $produk->stok }}
                        </p>

                        <a
                            href="{{ route('produk.detail', $produk->id) }}"
                            class="detail"
                        >
                            Lihat Detail
                        </a>

                    </div>
                </div>

            @empty

                <div class="empty">
                    <h3>Produk belum tersedia</h3>
                    <p>Belum ada produk untuk kategori ini. Silakan pilih kategori lain atau cek kembali nanti.</p>
                </div>

            @endforelse

        </section>

    </main>

    <!-- FOOTER -->
    <footer class="footer">

        <div class="footer-content">

            <div>
                <a href="{{ url('/') }}" class="logo">
                    <img src="{{ asset('images/logo.png') }}"
                         alt="Logo Rich Gallery">
                    <span class="logo-text">Rich Gallery</span>
                </a>

                <p>
                    Hadiah kecil dengan makna besar.
                    Temukan buket cantik untuk setiap momen spesialmu.
                </p>
            </div>

            <div>
                <h3>Hubungi Kami</h3>

                <p>
                    Jl. Olahraga No. 27, Kabupaten Indramayu,
                    Jawa Barat 45219, Indonesia
                </p>

                <p>
                    WhatsApp:
                    <a href="https://wa.me/6287870221507"
                       target="_blank"
                       rel="noopener noreferrer">
                        Hubungi Kami
                    </a>
                </p>

                <p>
                    Instagram:
                    <a href="https://www.instagram.com/rich_galleryimy/"
                       target="_blank"
                       rel="noopener noreferrer">
                        @rich_galleryimy
                    </a>
                </p>

                <p>
                    TikTok:
                    <a href="https://www.tiktok.com/@rich_galleryimy"
                       target="_blank"
                       rel="noopener noreferrer">
                        @rich_galleryimy
                    </a>
                </p>
            </div>

        </div>

        <p class="copyright">
            &copy; {{ date('Y') }} Rich Gallery. Semua hak dilindungi.
        </p>

    </footer>

    <script>
        const navToggle = document.getElementById('navToggle');
        const navMenu = document.getElementById('navMenu');
        const allNavLinks = document.querySelectorAll('#navMenu a');
        const anchorNavLinks = document.querySelectorAll('#navMenu a.nav-anchor');
        const homeNavLink = document.querySelector('#navMenu a[data-route-home="true"]');

        if (navToggle && navMenu) {
            navToggle.addEventListener('click', function () {
                navMenu.classList.toggle('show');
                const terbuka = navMenu.classList.contains('show');
                navToggle.setAttribute('aria-expanded', terbuka);
                navToggle.textContent = terbuka ? '×' : '☰';
            });
        }

        function setActiveByHash() {
            const hash = window.location.hash;
            if (!hash) return;

            const targetLink = document.querySelector(`#navMenu a[data-hash="${hash}"]`);
            if (targetLink) {
                allNavLinks.forEach(function (item) {
                    item.classList.remove('active');
                });
                targetLink.classList.add('active');
            }
        }

        anchorNavLinks.forEach(function (link) {
            link.addEventListener('click', function () {
                allNavLinks.forEach(function (item) {
                    item.classList.remove('active');
                });
                this.classList.add('active');
            });
        });

        if (homeNavLink) {
            homeNavLink.addEventListener('click', function () {
                if (window.location.pathname === '/') {
                    allNavLinks.forEach(function (item) {
                        item.classList.remove('active');
                    });
                    this.classList.add('active');
                }
            });
        }

        allNavLinks.forEach(function (link) {
            link.addEventListener('click', function () {
                if (navMenu && navToggle) {
                    navMenu.classList.remove('show');
                    navToggle.setAttribute('aria-expanded', 'false');
                    navToggle.textContent = '☰';
                }
            });
        });

        window.addEventListener('hashchange', setActiveByHash);
        window.addEventListener('DOMContentLoaded', setActiveByHash);
    </script>

</body>
</html>