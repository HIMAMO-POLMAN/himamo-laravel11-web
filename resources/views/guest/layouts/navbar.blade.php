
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
        
        {{-- DROPDOWN TENTANG KAMI --}}
        <div class="top-nav-dropdown">

            <a href="#" class="top-nav-link top-nav-dropdown-toggle">
                Tentang Kami
                <i class='bx bx-chevron-down'></i>
            </a>

            <div class="top-nav-dropdown-menu">

                {{-- PROFIL --}}
                <a href="{{ route('about') }}" class="top-nav-link">
                    Profil
                </a>

                {{-- JURUSAN --}}
                <div class="top-nav-dropdown">

                    <a href="#" class="top-nav-link top-nav-dropdown-toggle">
                        Program Studi
                        <i class='bx bx-chevron-left'></i>
                    </a>

                    <div class="top-nav-dropdown-menu">

                        <a href="{{ route('prodi-d4-tro') }}" class="top-nav-link">
                            Teknologi Rekayasa Otomasi (TRO)
                        </a>

                        <a href="{{ route('prodi-d4-trmo') }}" class="top-nav-link">
                            Teknologi Rekayasa Mekatronika (TRMO)
                        </a>

                        <a href="{{ route('prodi-d4-trin') }}" class="top-nav-link">
                            Teknologi Rekayasa Informatika Industri (TRIN)
                        </a>

                        <a href="https://polman-bandung.ac.id/sarjana-terapan-teknologi-rekayasa-sistem-aerial-nirawak/" target="_blank" rel="noopener noreferrer" class="top-nav-link">
                            Teknologi Rekayasa Aerial Niarawak (TRSA)
                        </a>

                         <a href="https://polman-bandung.ac.id/magister-terapan-sistem-siber-fisik-cyber-physical-system/" target="_blank" rel="noopener noreferrer" class="top-nav-link">
                            S2T-Sistem Siber Fisik
                        </a>
                        

                    </div>
                </div>

                {{-- KABINET --}}
                <div class="top-nav-dropdown">
                    <a href="#" class="top-nav-link top-nav-dropdown-toggle">
                        Kabinet <i class='bx bx-chevron-left'></i>
                    </a>

                    <div class="top-nav-dropdown-menu">
                        <a href="{{ route('home') }}#division" class="top-nav-link">
                            Melaju Bersama 2025/2026
                        </a>
                    </div>
                </div>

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
            Hubungi Kami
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
