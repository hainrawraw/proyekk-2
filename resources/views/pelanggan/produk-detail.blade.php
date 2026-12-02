@extends('layouts.app')

@section('title', ($produk->nama_produk ?? 'Detail Produk') . ' | Rich Gallery')

@section('content')

@php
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

    $kategoriProduk = trim((string) ($produk->kategori ?? '')) ?: 'Buket';
    $hargaFormat = 'Rp' . number_format((float) ($produk->harga ?? 0), 0, ',', '.');
    $stokProduk = (int) ($produk->stok ?? 0);

    $pesanWaCustom = urlencode(
        "Halo Rich Gallery, saya ingin konsultasi / pesan custom buket:\n" .
        "• Referensi Produk: " . ($produk->nama_produk ?? '-') . "\n" .
        "• Kategori: " . $kategoriProduk
    );
    $linkWaCustom = "https://wa.me/6287870221507?text=" . $pesanWaCustom;
@endphp

<style>
    .detail-page {
        padding: 40px 0 80px;
        background: linear-gradient(180deg, #fff9fa 0%, #fff1f3 100%);
        min-height: 75vh;
    }

    .detail-breadcrumb {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 24px;
        font-size: 13px;
        font-weight: 600;
        color: #9e4f6a;
        text-decoration: none;
        background: #ffffff;
        border: 1px solid #f2dce3;
        padding: 8px 16px;
        border-radius: 999px;
        transition: 0.2s;
    }

    .detail-breadcrumb:hover {
        background: #fce9ef;
        color: #62434f;
    }

    .detail-card {
        background: #ffffff;
        border: 1px solid #f4dde4;
        border-radius: 22px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(150, 90, 110, 0.08);
        display: grid;
        grid-template-columns: 1fr 1.1fr;
        gap: 36px;
        align-items: start;
    }

    .detail-photo-box {
        background: linear-gradient(135deg, #f8e5e9, #f0d8df);
        border-radius: 16px;
        overflow: hidden;
        aspect-ratio: 4 / 4;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .detail-photo-box img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .detail-category {
        display: inline-block;
        width: fit-content;
        background: #f9dfe5;
        color: #a85f76;
        padding: 6px 14px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 700;
        margin-bottom: 12px;
    }

    .detail-info h1 {
        font-family: 'Playfair Display', Georgia, serif;
        font-size: clamp(26px, 3.5vw, 36px);
        color: #62434f;
        line-height: 1.25;
        margin-bottom: 14px;
    }

    .detail-price {
        font-size: 24px;
        font-weight: 700;
        color: #b85879;
        margin-bottom: 10px;
    }

    .detail-stock {
        display: inline-block;
        font-size: 13px;
        font-weight: 600;
        color: #62434f;
        background: #fff0f4;
        border: 1px solid #f2dce3;
        padding: 6px 14px;
        border-radius: 8px;
        margin-bottom: 20px;
    }

    .detail-desc-label {
        font-size: 13px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.6px;
        color: #947d86;
        margin-bottom: 8px;
    }

    .detail-desc {
        font-size: 14px;
        color: #79616b;
        line-height: 1.75;
        margin-bottom: 28px;
        white-space: pre-line;
    }

    .detail-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
    }

    .btn-order-online {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(90deg, #c98294, #b96f84);
        color: #ffffff;
        padding: 13px 22px;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 700;
        text-decoration: none;
        transition: 0.2s;
    }

    .btn-order-online:hover {
        background: #a95e74;
        transform: translateY(-2px);
    }

    .btn-wa-custom {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: #fff0f4;
        color: #b85879;
        border: 1px solid #e7ccd4;
        padding: 13px 18px;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 700;
        text-decoration: none;
        transition: 0.2s;
    }

    .btn-wa-custom:hover {
        background: #fce9ef;
    }

    .btn-back {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: #fffafa;
        color: #62434f;
        border: 1px solid #e7ccd4;
        padding: 13px 18px;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 600;
        text-decoration: none;
        transition: 0.2s;
    }

    .btn-back:hover {
        background: #fce9ef;
    }

    @media (max-width: 800px) {
        .detail-card {
            grid-template-columns: 1fr;
            gap: 24px;
            padding: 20px;
        }
    }
</style>

<section class="detail-page">
    <div class="container">

        <a href="{{ url('/kategori?kategori=' . urlencode($kategoriProduk)) }}" class="detail-breadcrumb">
            Kembali ke {{ $kategoriProduk }}
        </a>

        <div class="detail-card">
            <div class="detail-photo-box">
                <img
                    src="{{ $fotoSrc }}"
                    alt="{{ $produk->nama_produk }}"
                    onerror="this.onerror=null; this.src='{{ $fallbackImg }}';"
                >
            </div>

            <div class="detail-info">
                <span class="detail-category">{{ $kategoriProduk }}</span>

                <h1>{{ $produk->nama_produk }}</h1>

                <div class="detail-price">{{ $hargaFormat }}</div>

                <div class="detail-stock">
                    @if ($stokProduk > 0)
                        Stok tersedia: {{ $stokProduk }}
                    @else
                        Stok habis
                    @endif
                </div>

                <div class="detail-desc-label">Deskripsi Produk</div>
                <p class="detail-desc">
                    {{ $produk->deskripsi ?: 'Buket cantik buatan Rich Gallery yang dirangkai penuh perhatian untuk menemani momen spesialmu.' }}
                </p>

                <div class="detail-actions">
                    @if ($stokProduk > 0)
                        <a href="{{ route('orders.create', ['product_id' => $produk->id]) }}" class="btn-order-online">
                            Pesan Sekarang
                        </a>
                    @endif

                    <a href="{{ $linkWaCustom }}" target="_blank" rel="noopener" class="btn-wa-custom">
                        Custom / Konsultasi
                    </a>

                    <a href="{{ route('orders.riwayat') }}" class="btn-back">
                        Riwayat Pemesanan
                    </a>
                </div>
            </div>
        </div>

    </div>
</section>

@endsection