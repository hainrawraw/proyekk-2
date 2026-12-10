<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Rich Gallery')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap"
          rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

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
            background: #fffafa;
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

        .container {
            width: 90%;
            max-width: 1200px;
            margin: auto;
        }

        /* NAVBAR */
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
            color: var(--brown);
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
            color: var(--brown);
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
            background: var(--pink-soft);
            padding: 10px 16px;
            border-radius: 8px;
        }

        .nav-menu .nav-cta:hover {
            background: #f4cdd9;
            color: var(--brown);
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
            color: var(--brown);
            font-size: 28px;
            cursor: pointer;
        }

        /* FOOTER */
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
            color: #f2dce4;
            font-size: 13px !important;
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {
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
    </style>

    @stack('styles')
</head>

<body>

    @include('partials.navbar')

    <main>
        @yield('content')
    </main>

    @if (request()->is('/') || request()->routeIs('home'))
        @include('partials.footer')
    @endif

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

    @stack('scripts')

</body>
</html>