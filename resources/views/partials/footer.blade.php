<style>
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
        width: 68px;
        height: 68px;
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

    @media (max-width: 700px) {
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
</style>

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
                   target="_blank">
                    6287870221507
                </a>
            </p>

            <p>
                Instagram:
                <a href="https://www.instagram.com/rich_galleryimy/"
                   target="_blank">
                    @rich_galleryimy
                </a>
            </p>

            <p>
                TikTok:
                <a href="https://www.tiktok.com/@rich.gallery.indr"
                    target="_blank"
                    rel="noopener noreferrer">
                        @rich.gallery.indr
                </a>
            </p>
        </div>

    </div>

    <p class="copyright">
        &copy; {{ date('Y') }} Rich Gallery. Semua hak dilindungi.
    </p>

</footer>