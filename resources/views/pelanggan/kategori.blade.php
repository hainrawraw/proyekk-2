<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        @if (!empty($kategori) && strtolower(trim($kategori)) !== 'semua')
            {{ $kategori }} | Rich Gallery
        @else
            Katalog Buket | Rich Gallery
        @endif
    </title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap"
          rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
            scroll-padding-top: 100px;
        }

        body {
            font-family: 'DM Sans', Arial, sans-serif;
            background: linear-gradient(180deg, #fff9fa 0%, #fff1f3 100%);
            color: #62434f;
            line-height: 1.7;
        }

        :root {
            --pink: #e8b6c5;
            --pink-light: #fff0f4;
            --pink-soft: #f9e1e8;
            --brown: #62434f;
            --cream: #fffafa;
            --white: #ffffff;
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
            font-family: 'DM Sans', Arial, sans-serif;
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
           KONTEN KATEGORI & PRODUK
        ========================= */

        .catalog-container {
            padding: 36px 24px 75px;
            max-width: 1120px;
            margin: auto;
        }

        .title {
            text-align: center;
            padding: 36px 20px;
            margin-bottom: 24px;
            border-radius: 20px;
            background: linear-gradient(135deg, #f9dfe5, #fff0f2, #f6d6df);
            border: 1px solid #f2d0da;
            box-shadow: 0 5px 18px rgba(180, 105, 130, 0.08);
        }

        .subtitle {
            display: inline-block;
            width: fit-content;
            color: #bd748c;
            background: #fbe5ec;
            padding: 7px 18px;
            border-radius: 999px;
            font-size: 11.5px;
            font-weight: 700;
            letter-spacing: 1.5px;
            margin-bottom: 14px;
        }

        .title h1 {
            font-family: 'Playfair Display', Georgia, serif;
            font-size: 38px;
            color: #62434f;
            margin-bottom: 10px;
        }

        .title p {
            max-width: 620px;
            margin: auto;
            color: #866e78;
            font-size: 15px;
        }

        .category-filter {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 8px;
            margin-bottom: 30px;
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
        }

        @media (max-width: 550px) {
            .products {
                grid-template-columns: 1fr;
            }

            .catalog-container {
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
            'Fresh Flower'       => ['fresh flower', 'fresh'],
            'Artificial Flower'  => ['artificial flower', 'artificial'],
            'Hot Air Balon'      => ['hot air balon', 'balon', 'balloon'],
            'Sun Flower'         => ['sun flower', 'sunflower', 'bunga matahari'],
            'Bouquet Graduation' => ['bouquet graduation', 'graduation bouquet', 'graduation', 'wisuda'],
            'Money Bouquet'      => ['money bouquet', 'money', 'uang'],
            'Bouquet Snack'      => ['bouquet snack', 'snack', 'snak'],
        ];

        $rawKategori = trim((string) ($kategori ?? request('kategori', '')));
        $normInput = strtolower($rawKategori);
        $isSemua = ($rawKategori === '' || $normInput === 'semua' || $normInput === 'all');

        $judulKategori = 'Katalog Buket';
        $aliasesAktif = [];

        if (!$isSemua) {
            foreach ($daftarKategori as $namaResmi => $aliases) {
                if ($normInput === strtolower($namaResmi) || in_array($normInput, $aliases, true)) {
                    $judulKategori = $namaResmi;
                    $aliasesAktif = array_merge([strtolower($namaResmi)], $aliases);
                    break;
                }
            }

            if ($judulKategori === 'Katalog Buket') {
                $judulKategori = $rawKategori;
                $aliasesAktif = [$normInput];
            }
        }

        $semuaProduk = collect($produks ?? []);
        if ($semuaProduk->isEmpty() && class_exists(\App\Models\Product::class)) {
            $semuaProduk = \App\Models\Product::where('aktif', 1)->orderBy('nama_produk', 'asc')->get();
        }

        $deteksiKategoriProduk = function ($item) use ($daftarKategori) {
            $kat = strtolower(trim((string) ($item->kategori ?? '')));
            $nama = strtolower(trim((string) ($item->nama_produk ?? '')));
            $teksGabungan = trim($kat . ' ' . $nama);

            foreach ($daftarKategori as $namaResmi => $aliases) {
                foreach ($aliases as $alias) {
                    if ($teksGabungan !== '' && str_contains($teksGabungan, $alias)) {
                        return $namaResmi;
                    }
                }
            }

            return trim((string) ($item->kategori ?? '')) ?: 'Buket';
        };

        $produkTampil = $semuaProduk;

        if (!$isSemua && !empty($aliasesAktif)) {
            $produkTampil = $semuaProduk->filter(function ($item) use ($aliasesAktif, $deteksiKategoriProduk) {
                $katProduk = strtolower(trim((string) ($item->kategori ?? '')));
                $namaProduk = strtolower(trim((string) ($item->nama_produk ?? '')));
                $katTerdeteksi = strtolower($deteksiKategoriProduk($item));

                foreach ($aliasesAktif as $alias) {
                    if (
                        ($katProduk !== '' && str_contains($katProduk, $alias)) ||
                        ($katTerdeteksi !== '' && str_contains($katTerdeteksi, $alias)) ||
                        ($katProduk === '' && $namaProduk !== '' && str_contains($namaProduk, $alias))
                    ) {
                        return true;
                    }
                }
                return false;
            });
        }

        $produkTampil = $produkTampil->sortBy(function ($item) {
            return strtolower(trim((string) ($item->nama_produk ?? '')));
        }, SORT_NATURAL | SORT_FLAG_CASE)->values();
    @endphp

    @include('partials.navbar')

    <main class="catalog-container">

        <div class="title">
            <span class="subtitle">RICH GALLERY COLLECTION</span>
            <h1>{{ $judulKategori }}</h1>
            <p>
                Setiap buket memiliki cerita dan makna tersendiri.
                Pilih kategori buket favoritmu atau lihat seluruh buket yang tersedia.
            </p>
        </div>

        <div class="category-filter" aria-label="Filter kategori produk">
            <a href="{{ url('/kategori') }}"
               class="filter-pill {{ $isSemua ? 'active' : '' }}">
                Semua
            </a>
            @foreach ($daftarKategori as $namaKat => $aliasKat)
                <a href="{{ url('/kategori?kategori=' . urlencode($namaKat)) }}"
                   class="filter-pill {{ !$isSemua && $judulKategori === $namaKat ? 'active' : '' }}">
                    {{ $namaKat }}
                </a>
            @endforeach
        </div>

        <section class="products">

            @forelse ($produkTampil as $produk)
                @php
                    $labelKategoriProduk = $deteksiKategoriProduk($produk);
                    $fallbackImg = asset('images/bunga.png');
                    $namaFoto = trim((string) ($produk->foto ?? ''));

                    if ($namaFoto === '') {
                        $fotoSrc = $fallbackImg;
                    } elseif (file_exists(public_path('images/' . $namaFoto))) {
                        $fotoSrc = asset('images/' . $namaFoto);
                    } elseif (file_exists(public_path('storage/' . $namaFoto))) {
                        $fotoSrc = asset('storage/' . $namaFoto);
                    } else {
                        $fotoSrc = $fallbackImg;
                    }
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
                            Rp{{ number_format((float) $produk->harga, 0, ',', '.') }}
                        </p>

                        <p class="stock">
                            Stok: {{ $produk->stok }}
                        </p>

                        <a
                            href="{{ url('/produk/' . $produk->id) }}"
                            class="detail"
                        >
                            Lihat Detail
                        </a>

                    </div>
                </div>

            @empty

                <div class="empty">
                    <h3>Produk belum tersedia</h3>
                    <p>Belum ada produk untuk kategori ini. Silakan pilih kategori lain atau tambahkan produk di database.</p>
                </div>

            @endforelse

        </section>

    </main>

    <script>
        (function () {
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
        })();
    </script>

</body>
</html>