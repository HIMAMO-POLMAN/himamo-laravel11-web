
<header class="header top-navbar" id="header">

    {{-- LOGO --}}
    <a href="{{ route('home') }}" class="top-navbar-brand">
        <img src="{{ asset('assets-guest/img/himamo.webp') }}" alt="HIMAMO">
    </a>

    {{-- TOMBOL MENU MOBILE --}}
    <button type="button" class="top-navbar-toggle" id="topNavbarToggle" aria-label="Buka menu">
        <i class='bx bx-menu'></i>
    </button>

    {{-- MENU NAVBAR --}}
    <nav class="top-navbar-menu" id="topNavbarMenu">

        {{-- HOME --}}
        <a href="{{ route('home') }}"
            class="top-nav-link"
            data-section="home">
            Home
        </a>

        {{-- DROPDOWN TENTANG KAMI --}}
        <div class="top-nav-dropdown">

            <a href="#" class="top-nav-link top-nav-dropdown-toggle">
                Tentang Kami
                <i class='bx bx-chevron-down'></i>
            </a>

            <div class="top-nav-dropdown-menu">

                {{-- ABOUT --}}
                <a href="{{ Route::currentRouteNamed('home') ? '#history' : url('/#history') }}"
                    class="top-nav-link"
                    data-section="history">
                    About
                </a>

                {{-- HISTORY --}}
                <a href="{{ Route::currentRouteNamed('home') ? '#about' : url('/#about') }}"
                    class="top-nav-link"
                    data-section="about">
                    History
                </a>

                {{-- DIVISION --}}
                <a href="{{ Route::currentRouteNamed('home') ? '#leader' : url('/#leader') }}"
                    class="top-nav-link"
                    data-section="leader">
                    Division
                </a>

                {{-- LEADERSHIP --}}
                <a href="{{ Route::currentRouteNamed('home') ? '#division' : url('/#division') }}"
                    class="top-nav-link"
                    data-section="division">
                    Leadership
                </a>

            </div>
        </div>

        {{-- AE INFORMASI --}}
        <a href="{{ Route::currentRouteNamed('home') ? '#ae-informasi' : url('/#ae-informasi') }}"
            class="top-nav-link"
            data-section="ae-informasi">
            AE Informasi
        </a>

        {{-- AE PUSTAKA --}}
        <a href="{{ Route::currentRouteNamed('home') ? '#ae-pustaka' : url('/#ae-pustaka') }}"
            class="top-nav-link"
            data-section="ae-pustaka">
            AE Pustaka
        </a>

        {{-- KALENDER KEGIATAN --}}
        <a href="{{ Route::currentRouteNamed('home') ? '#kalender-kegiatan' : url('/#kalender-kegiatan') }}"
            class="top-nav-link"
            data-section="kalender-kegiatan">
            Kalender Kegiatan
        </a>

        {{-- CONTACT --}}
        <a href="{{ route('contact') }}"
            class="top-nav-link @if (Route::currentRouteNamed('contact')) active @endif">
            Contact
        </a>

        {{-- DARK MODE --}}
        <div class="top-navbar-dark">
            <label class="switch" for="darkSwitch">
                <input type="checkbox" id="darkSwitch">

                <div class="darktogel">
                    <i class='btn-moon bxs-moon bx nav_icon'></i>
                    <i class='btn-sun bxs-sun d-none bx nav_icon'></i>
                </div>
            </label>
        </div>

    </nav>

</header>
