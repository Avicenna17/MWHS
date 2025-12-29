<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm fixed-top compact-navbar" id="navbar">
    <div class="container">

        {{-- LOGO --}}
        <a class="navbar-brand d-flex align-items-center" href="{{ url('/beranda') }}">
            <img src="{{ asset('images/mwhs_logo2.svg') }}" alt="Logo MWHS" class="img-fluid" style="height:38px;">
        </a>

        {{-- TOGGLER (untuk mobile) --}}
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarmain"
            aria-controls="navbarmain" aria-expanded="false" aria-label="Toggle navigation">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"
                aria-hidden="true">
                <rect y="4" width="24" height="2" fill="currentColor" />
                <rect y="11" width="24" height="2" fill="currentColor" />
                <rect y="18" width="24" height="2" fill="currentColor" />
            </svg>
        </button>

        {{-- MENU --}}
        <div class="navbar-collapse" id="navbarmain">
            <ul class="navbar-nav ml-auto align-items-center">

                <li class="nav-item {{ request()->is('/') || request()->is('beranda') ? 'active' : '' }}">
                    <a class="nav-link compact-link {{ request()->is('/') || request()->is('beranda') ? 'active' : '' }}"
                        href="{{ url('/beranda') }}"
                        {{ request()->is('/') || request()->is('beranda') ? 'aria-current="page"' : '' }}>Beranda</a>
                </li>

                <li class="nav-item {{ request()->is('layanan') ? 'active' : '' }}">
                    <a class="nav-link compact-link {{ request()->is('layanan') ? 'active' : '' }}"
                        href="{{ url('/layanan') }}"
                        {{ request()->is('layanan') ? 'aria-current="page"' : '' }}>Layanan</a>
                </li>

                <li class="nav-item {{ request()->is('curhat') ? 'active' : '' }}">
                    <a class="nav-link compact-link {{ request()->is('curhat') ? 'active' : '' }}"
                        href="{{ url('/curhat') }}"
                        {{ request()->is('curhat') ? 'aria-current="page"' : '' }}>Curhat</a>
                </li>

                <li class="nav-item {{ request()->is('cek_data') ? 'active' : '' }}">
                    <a class="nav-link compact-link {{ request()->is('cek_data') ? 'active' : '' }}"
                        href="{{ url('/cek_data') }}" {{ request()->is('cek_data') ? 'aria-current="page"' : '' }}>Data Nakes & Fasyankes</a>
                </li>

                <li
                    class="nav-item dropdown {{ request()->is('faq') || request()->is('artikel*') || request()->is('media') ? 'active' : '' }}">
                    <a class="nav-link dropdown-toggle compact-link {{ request()->is('faq') || request()->is('artikel*') || request()->is('media') ? 'active' : '' }}"
                        href="#" id="informasiDropdown" role="button" data-toggle="dropdown" aria-haspopup="true"
                        aria-expanded="false"
                        {{ request()->is('faq') || request()->is('artikel*') || request()->is('media') ? 'aria-current="page"' : '' }}>
                        Informasi
                        <svg class="caret-icon" xmlns="http://www.w3.org/2000/svg" width="12" height="12"
                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <polyline points="6 9 12 15 18 9"></polyline>
                        </svg>
                    </a>

                    <div class="dropdown-menu compact-dropdown" aria-labelledby="informasiDropdown">
                        <a class="dropdown-item {{ request()->is('faq') ? 'active' : '' }}"
                            href="{{ url('/faq') }}">
                            <svg class="mr-2" xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"></circle>
                                <path d="M12 16v-4M12 8h.01"></path>
                            </svg>
                            FAQ
                        </a>

                        <a class="dropdown-item {{ request()->is('artikel') ? 'active' : '' }}"
                            href="{{ url('/artikel') }}">
                            <svg class="mr-2" xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path>
                                <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>
                            </svg>
                            Artikel
                        </a>

                        <a class="dropdown-item {{ request()->is('media') ? 'active' : '' }}"
                            href="{{ url('/media') }}">
                            <svg class="mr-2" xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round">
                                <rect x="2" y="2" width="20" height="20" rx="2.18" ry="2.18">
                                </rect>
                                <line x1="7" y1="2" x2="7" y2="22"></line>
                                <line x1="17" y1="2" x2="17" y2="22"></line>
                                <line x1="2" y1="12" x2="22" y2="12"></line>
                                <line x1="2" y1="7" x2="7" y2="7"></line>
                                <line x1="2" y1="17" x2="7" y2="17"></line>
                                <line x1="17" y1="17" x2="22" y2="17"></line>
                                <line x1="17" y1="7" x2="22" y2="7"></line>
                            </svg>
                            Media
                        </a>
                    </div>
                </li>
            </ul>
        </div>

    </div>
</nav>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        var toggler = document.querySelector('.navbar-toggler');
        var nav = document.getElementById('navbarmain');

        function setNavDisplayOnResize() {
            if (!nav) return;
            if (window.innerWidth >= 992) {
                nav.style.display = 'flex';
                nav.classList.add('show');
                if (toggler) toggler.setAttribute('aria-expanded', 'true');
            } else {
                if (!nav.classList.contains('show')) {
                    nav.style.display = 'none';
                    if (toggler) toggler.setAttribute('aria-expanded', 'false');
                } else {
                    nav.style.display = 'block';
                    if (toggler) toggler.setAttribute('aria-expanded', 'true');
                }
            }
        }

        setNavDisplayOnResize();
        window.addEventListener('resize', setNavDisplayOnResize);

        if (toggler) {
            toggler.addEventListener('click', function(e) {
                e.preventDefault();
                if (!nav) return;
                var isShown = nav.classList.toggle('show');
                nav.style.display = isShown ? 'block' : 'none';
                toggler.setAttribute('aria-expanded', isShown ? 'true' : 'false');
            });
        }

        // Make dropdowns toggle on mobile without relying on Bootstrap JS
        document.querySelectorAll('#navbarmain .dropdown-toggle').forEach(function(drop) {
            drop.addEventListener('click', function(e) {
                if (window.innerWidth < 992) {
                    e.preventDefault();
                    var menu = drop.nextElementSibling;
                    if (menu) menu.classList.toggle('show');
                }
            });
        });

        // Close nav when clicking outside on mobile
        document.addEventListener('click', function(e) {
            if (window.innerWidth < 992) {
                if (nav && toggler && !nav.contains(e.target) && !toggler.contains(e.target)) {
                    if (nav.classList.contains('show')) {
                        nav.classList.remove('show');
                        nav.style.display = 'none';
                        toggler.setAttribute('aria-expanded', 'false');
                    }
                }
            }
        });
    });
</script>
