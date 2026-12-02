<header class="navbar">
    <div class="nav-content">
        <a href="{{ url('/') }}" class="logo">
            <img src="{{ asset('images/logo.png') }}" alt="Logo Rich Gallery">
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