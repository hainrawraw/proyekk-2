
@extends('layouts.app')

@section('content')

<style>
    * {
        box-sizing: border-box;
    }

    body {
        font-family: 'DM Sans', sans-serif;
        background: #fffafa;
        color: #62434f;
        line-height: 1.7;
    }

    .container {
        width: 90%;
        max-width: 1200px;
        margin: auto;
    }

    .section {
        padding: 85px 0;
    }

    .section-title {
        text-align: center;
        margin-bottom: 12px;
        font-family: 'Playfair Display', serif;
        font-size: clamp(28px, 4vw, 38px);
        color: #62434f;
    }

    .section-description {
        max-width: 620px;
        margin: 0 auto 40px;
        text-align: center;
        color: #8b737c;
        font-size: 14px;
    }

    .eyebrow {
        display: inline-block;
        color: #b26f86;
        background: #fce9ef;
        padding: 7px 15px;
        border-radius: 30px;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 1px;
        margin-bottom: 18px;
    }

    .btn {
        display: inline-block;
        border: 1px solid #62434f;
        background: #62434f;
        color: white;
        padding: 13px 24px;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 600;
        text-decoration: none;
        transition: 0.3s;
    }

    .btn:hover {
        background: #805966;
        color: white;
        transform: translateY(-2px);
    }

    .btn-outline {
        background: transparent;
        color: #62434f;
    }

    .btn-outline:hover {
        color: white;
    }

    /* HERO */

    .hero {
        padding: 65px 0 75px;
        background:
            radial-gradient(circle at 10% 10%, #fff0f4, transparent 35%),
            linear-gradient(120deg, #fffafa, #fff2f5);
        overflow: hidden;
    }

    .hero-content {
        display: grid;
        grid-template-columns: 1.05fr 0.95fr;
        align-items: center;
        gap: 55px;
    }

    .hero h1 {
        font-family: 'Playfair Display', serif;
        font-size: clamp(37px, 5vw, 58px);
        line-height: 1.2;
        color: #62434f;
        margin-bottom: 20px;
    }

    .hero h1 span {
        color: #c67f98;
    }

    .hero-text {
        max-width: 510px;
        color: #866e78;
        font-size: 15px;
        margin-bottom: 28px;
    }

    .hero-buttons {
        display: flex;
        flex-wrap: wrap;
        gap: 13px;
    }

    .hero-note {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-top: 30px;
        font-size: 12px;
        color: #947d86;
    }

    .hero-note::before {
        content: "";
        width: 35px;
        height: 1px;
        background: #c67f98;
    }

    .hero-image {
        height: 430px;
        position: relative;
        overflow: hidden;
        border-radius: 180px 180px 22px 22px;
        border: 8px solid white;
        box-shadow: 0 15px 45px rgba(117, 67, 84, 0.10);
        background: #f9e1e8;
    }

    .hero-image img {
        display: block;
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center;
    }

    .floating-note {
        position: absolute;
        bottom: 25px;
        left: -15px;
        background: white;
        border-radius: 12px;
        padding: 15px 20px;
        box-shadow: 0 8px 30px rgba(117, 67, 84, 0.12);
        font-size: 12px;
    }

    .floating-note strong {
        display: block;
        font-size: 14px;
        color: #62434f;
    }

    /* KEUNGGULAN */

    .benefits {
        background: white;
        border-top: 1px solid #f5e7eb;
        border-bottom: 1px solid #f5e7eb;
    }

    .benefit-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 25px;
        padding: 28px 0;
    }

    .benefit-item {
        text-align: center;
        padding: 12px;
    }

    .benefit-item h3 {
        font-size: 15px;
        margin-bottom: 5px;
    }

    .benefit-item p {
        font-size: 12px;
        color: #947d86;
    }

    /* KATEGORI */
    /* Mengurangi jarak antara keunggulan dan kategori */
#kategori {
    padding-top: 35px;
    padding-bottom: 85px;
}

/* Merapikan jarak judul kategori */
.category-heading {
    margin-bottom: 25px;
}
    .category-heading {
        margin-bottom: 30px;
    }

    .category-heading .section-title {
        text-align: left;
        margin-bottom: 8px;
    }

    .category-heading .section-description {
        text-align: left;
        margin: 0;
    }

    .category-heading-row {
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        gap: 16px;
        margin-bottom: 30px;
    }

    .category-heading-row .category-heading {
        margin-bottom: 0;
    }

    .category-more-link {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        width: fit-content;
        background: #fce9ef;
        color: #b26f86;
        border: 1px solid #f2d0da;
        padding: 9px 18px;
        border-radius: 999px;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        white-space: nowrap;
        transition: 0.2s ease;
    }

    .category-more-link:hover {
        background: #bd718a;
        border-color: #bd718a;
        color: #ffffff;
        transform: translateY(-2px);
    }
    
    .category-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 22px;
    }

    .category-card {
        background: white;
        border: 1px solid #f1dce3;
        border-radius: 16px;
        padding: 12px;
        transition: 0.3s;
    }

    .category-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 25px rgba(117, 67, 84, 0.08);
    }

    .category-card img {
        width: 100%;
        height: 180px;
        object-fit: cover;
        border-radius: 10px;
        display: block;
        margin-bottom: 15px;
    }

    .category-card h3,
    .featured-card h3 {
        font-family: 'Playfair Display', serif;
        font-size: 19px;
        margin: 0 0 8px;
    }

    .category-card p,
    .featured-card p {
        font-size: 13px;
        color: #947d86;
        margin-bottom: 12px;
    }

    .card-link {
        color: #b26f86;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
    }

    /* PILIHAN MOMEN */

    .featured {
        background: #fff0f4;
    }

    .featured-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 25px;
    }

    .featured-card {
        background: white;
        border: 1px solid #f1dce3;
        border-radius: 16px;
        padding: 12px;
    }

    .featured-card img {
        width: 100%;
        height: 210px;
        object-fit: cover;
        border-radius: 10px;
        display: block;
        margin-bottom: 15px;
    }

    /* CUSTOM */

    .custom-section {
        padding: 85px 0;
        background: #fffafa;
    }

    .custom-box {
        width: 90%;
        max-width: 1200px;
        margin: auto;
        padding: 55px 30px;
        text-align: center;
        border-radius: 22px;
        border: 1px solid #f1d3de;
        background: linear-gradient(120deg, #f9dce6, #fff0f4);
    }

    .custom-box h2 {
        font-family: 'Playfair Display', serif;
        font-size: clamp(28px, 4vw, 38px);
        margin: 10px 0 15px;
    }

    .custom-box p {
        max-width: 650px;
        margin: 0 auto 25px;
        font-size: 14px;
        color: #866e78;
    }

    /* TENTANG */

    .about {
        background: white;
    }

    .about-content {
        display: grid;
        grid-template-columns: 1fr 1fr;
        align-items: center;
        gap: 55px;
    }

    .about-image {
        background: #fff0f4;
        border-radius: 18px;
        padding: 35px;
        text-align: center;
    }

    .about-image img {
        width: 100%;
        max-width: 300px;
        height: 300px;
        object-fit: contain;
    }

    .about-text h2 {
        font-family: 'Playfair Display', serif;
        font-size: clamp(28px, 4vw, 38px);
        line-height: 1.3;
        margin-bottom: 18px;
    }

    .about-text p {
        font-size: 14px;
        color: #866e78;
        margin-bottom: 12px;
    }

    /* KONTAK */

    .contact {
        background: #fff0f4;
    }

    .contact-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 22px;
    }

    .contact-card {
        background: white;
        border: 1px solid #f1dce3;
        border-radius: 15px;
        padding: 25px;
        text-align: center;
    }

    .contact-card h3 {
        font-family: 'Playfair Display', serif;
        font-size: 21px;
        margin-bottom: 10px;
    }

    .contact-card p {
        font-size: 13px;
        color: #947d86;
    }

    .contact-card a {
        color: #b26f86;
        font-weight: 700;
        text-decoration: none;
    }

    /* RESPONSIVE */

    @media (max-width: 900px) {
        .hero-content,
        .about-content {
            grid-template-columns: 1fr 1fr;
            gap: 25px;
        }

        .category-grid {
            grid-template-columns: repeat(2, 1fr);
        }

        .featured-grid {
            grid-template-columns: repeat(2, 1fr);
        }

        .hero-image {
            height: 350px;
        }
    }

    @media (max-width: 700px) {
        .hero-content,
        .about-content {
            grid-template-columns: 1fr;
        }

        .hero-image {
            height: 380px;
            border-radius: 150px 150px 20px 20px;
        }

        .benefit-grid,
        .featured-grid,
        .contact-grid {
            grid-template-columns: 1fr;
        }

        .category-grid {
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }

        .category-card img {
            height: 140px;
        }

        .featured-card img {
            height: 190px;
        }

        .section {
            padding: 60px 0;
        }
    }
</style>

<!-- HERO / BERANDA -->
<section class="hero" id="beranda">
    <div class="container hero-content">

        <div class="hero-text-content">
            <span class="eyebrow">BLOOM WITH LOVE</span>

            <h1>
                Hadiah Kecil,<br>
                <span>Makna Besar.</span>
            </h1>

            <p class="hero-text">
                Temukan buket cantik untuk menemani setiap momen spesialmu.
                Dibuat dengan penuh perhatian agar setiap hadiah memiliki
                cerita dan makna tersendiri.
            </p>

            <div class="hero-buttons">
                <a href="{{ url('/kategori') }}" class="btn">
                    Lihat Katalog
                </a>

                <a href="#tentang" class="btn btn-outline">
                    Tentang Kami
                </a>
            </div>

            <div class="hero-note">
                Buket spesial untuk momen yang tak terlupakan.
            </div>
        </div>

        <div class="hero-image">
            <img src="{{ asset('images/bunga.png') }}"
                 alt="Buket bunga Rich Gallery">

            <div class="floating-note">
                <strong>Made with Love</strong>
                Hadiah penuh cerita.
            </div>
        </div>

    </div>
</section>

<!-- KEUNGGULAN TOKO -->
<section class="benefits">
    <div class="container benefit-grid">

        <div class="benefit-item">
            <h3>Buket Penuh Makna</h3>
            <p>Cocok untuk berbagai momen spesial.</p>
        </div>

        <div class="benefit-item">
            <h3>Bisa Custom</h3>
            <p>Sesuaikan buket dengan keinginanmu.</p>
        </div>

        <div class="benefit-item">
            <h3>Pemesanan Mudah</h3>
            <p>Hubungi kami untuk informasi pesanan.</p>
        </div>

    </div>
</section>

<!-- KATEGORI PILIHAN --> 
<section class="section" id="kategori">
    <div class="container">

        <div class="category-heading-row">
            <div class="category-heading">
                <span class="eyebrow">TEMUKAN FAVORITMU</span>

                <h2 class="section-title">Kategori Pilihan</h2>

                <p class="section-description">
                    Temukan buket yang sesuai untuk setiap momen spesialmu.
                </p>
            </div>

            <a href="{{ url('/kategori') }}" class="category-more-link">
                Lainnya  
            </a>
        </div>

        <div class="category-grid">

            <div class="category-card">
                <img src="{{ asset('images/bunga.png') }}"
                     alt="Fresh Flower">

                <h3>Fresh Flower</h3>
                <p>Buket bunga segar untuk momen istimewa.</p>

                <a href="{{ url('/kategori?kategori=Fresh+Flower') }}" class="card-link">
                    Lihat Kategori 
                </a>
            </div>

            <div class="category-card">
                <img src="{{ asset('images/artificial.png') }}"
                     alt="Artificial Flower">

                <h3>Artificial Flower</h3>
                <p>Buket bunga cantik yang tahan lama.</p>

                <a href="{{ url('/kategori?kategori=Artificial+Flower') }}" class="card-link">
                    Lihat Kategori 
                </a>
            </div>

            <div class="category-card">
                <img src="{{ asset('images/balon.png') }}"
                     alt="Hot Air Balon">

                <h3>Hot Air Balon</h3>
                <p>Hadiah unik dengan tampilan istimewa.</p>

                <a href="{{ url('/kategori?kategori=Hot+Air+Balon') }}" class="card-link">
                    Lihat Kategori  
                </a>
            </div>

            <div class="category-card">
                <img src="{{ asset('images/SunKecil.png') }}"
                     alt="Sun Flower">

                <h3>Sun Flower</h3>
                <p>Buket bunga matahari yang ceria.</p>

                <a href="{{ url('/kategori?kategori=Sun+Flower') }}" class="card-link">
                    Lihat Kategori 
                </a>
            </div>

        </div>
    </div>
</section>

<!-- PILIHAN MOMEN SPESIAL -->
<section class="section featured">
    <div class="container">

        <h2 class="section-title">Pilihan untuk Momen Spesial</h2>

        <p class="section-description">
            Temukan inspirasi hadiah yang bisa kamu pilih untuk orang-orang tersayang.
        </p>

        <div class="featured-grid">

            <div class="featured-card">
                <img src="{{ asset('images/duit20Lmbr.png') }}"
                     alt="Buket Duit">

                <h3>Money Bouquet</h3>
                <p>Hadiah manis untuk merayakan kelulusan.</p>

                <a href="{{ url('kategori?kategori=Money+Bouquet') }}" class="card-link">
                    Jelajahi Katalog 
                </a>
            </div>

            <div class="featured-card">
                <img src="{{ asset('images/bunga.png') }}"
                     alt="Buket Bunga">

                <h3>Buket Bunga</h3>
                <p>Pilihan buket untuk menyampaikan perasaan.</p>

                <a href="{{ url('/kategori?kategori=Fresh+Flower') }}" class="card-link">
                    Jelajahi Katalog 
                </a>
            </div>

            <div class="featured-card">
                <img src="{{ asset('images/buah.png') }}"
                     alt="Buket Custom">

                <h3>Custom</h3>
                <p>Inspirasi buket sesuai keinginanmu.</p>

                <a href="#custom" class="card-link">
                    Buat Custom 
                </a>
            </div>

        </div>
    </div>
</section>

<!-- CUSTOM BUKET -->
<section class="custom-section" id="custom">
    <div class="custom-box">

        <span class="eyebrow">YOUR IDEA, YOUR BOUQUET</span>

        <h2>Buket Impianmu, Pilihanmu</h2>

        <p>
            Punya ide buket sendiri? Ceritakan keinginanmu kepada Rich Gallery
            dan diskusikan desain, warna, serta detail buket yang kamu inginkan.
        </p>

        <a href="https://wa.me/6287870221507"
           target="_blank"
           class="btn">
            Konsultasi Custom via WhatsApp
        </a>

    </div>
</section>

<!-- TENTANG RICH GALLERY -->
<section class="section about" id="tentang">
    <div class="container about-content">

        <div class="about-image">
            <img src="{{ asset('images/logo.png') }}"
                 alt="Rich Gallery">
        </div>

        <div class="about-text">
            <span class="eyebrow">ABOUT RICH GALLERY</span>

            <h2>Setiap Buket Punya Ceritanya Sendiri</h2>

            <p>
                Rich Gallery merupakan toko buket yang menyediakan berbagai
                pilihan hadiah untuk menemani momen spesialmu.
            </p>

            <p>
                Kami ingin membantu kamu menyampaikan perhatian dan perasaan
                melalui buket yang sesuai dengan kebutuhan dan keinginanmu.
            </p>

            <p>
                Kamu juga bisa menghubungi kami untuk mendiskusikan pesanan
                custom sesuai konsep yang kamu inginkan.
            </p>

            <a href="#kontak" class="btn">
                Hubungi Kami
            </a>
        </div>

    </div>
</section>

<!-- KONTAK -->
<section class="section contact" id="kontak">
    <div class="container">

        <h2 class="section-title">Hubungi Rich Gallery</h2>

        <p class="section-description">
            Ada pertanyaan atau ingin memesan buket?
            Hubungi kami melalui informasi berikut.
        </p>

        <div class="contact-grid">

            <div class="contact-card">
                <h3>Alamat Toko</h3>

                <p>
                    Jl. Olahraga No. 27, Kabupaten Indramayu,
                    Jawa Barat 45219, Indonesia
                </p>
            </div>

            <div class="contact-card">
                <h3>WhatsApp</h3>

                <p>
                    <a href="https://wa.me/6287870221507"
                       target="_blank">
                        Hubungi via WhatsApp
                    </a>
                </p>
            </div>

            <div class="contact-card">
                <h3>Instagram</h3>

                <p>
                    <a href="https://www.instagram.com/rich_galleryimy/"
                       target="_blank">
                        @rich_galleryimy
                    </a>
                </p>
            </div>

        </div>
    </div>
</section>

@endsection
