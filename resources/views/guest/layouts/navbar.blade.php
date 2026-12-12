
<header class="header" id="header">
    <div class="header_toggle">
        <i class='bx bx-menu' id="header-toggle"></i>
    </div>

    <div class="row">
        <div class="col text-center">
            <a class="">
                <span class="buttondark">
                    <label class="switch" for="darkSwitch">
                        <input type="checkbox" id="darkSwitch">
                        <div class="darktogel">
                            <i class='btn-moon bxs-moon bx nav_icon'></i>
                            <i class='btn-sun bxs-sun d-none bx nav_icon'></i>
                        </div>
                    </label>
                </span>
            </a>
        </div>
    </div>
</header>

<div class="l-navbar" id="nav-bar">
    <nav class="nav">
        <div>
            <a href="{{ route('home') }}" class="img_logo">
                <img src="{{ asset('assets-guest/img/logo_01.webp') }}" alt="Logo HIMAMO">

                <span class="nav_logo-name">
                    <img src="{{ asset('assets-guest/img/logo_02.webp') }}" alt="HIMAMO">
                </span>
            </a>

            <div class="nav_list">

                {{-- 1. Home --}}
                <a href="{{ route('home') }}"
                    class="nav_link @if (Route::currentRouteNamed('home')) active @endif">
                    <i class='bx bx-home nav_icon'></i>
                    <span class="nav_name">Home</span>
                </a>

                {{-- 2. AE Informasi --}}
                <a href="{{ Route::currentRouteNamed('home') ? '#ae-informasi' : url('/#ae-informasi') }}"
                    class="nav_link @if (request()->routeIs('guest.information.*')) active @endif">
                    <i class='bx bxs-info-square nav_icon'></i>
                    <span class="nav_name">AE Informasi</span>
                </a>

                {{-- 3. AE Pustaka --}}
                <a href="{{ Route::currentRouteNamed('home') ? '#ae-pustaka' : url('/#ae-pustaka') }}"
                    class="nav_link @if (request()->routeIs('guest.library.*')) active @endif">
                    <i class='bx bxs-book nav_icon'></i>
                    <span class="nav_name">AE Pustaka</span>
                </a>

                {{-- 4. About --}}
                <a href="{{ Route::currentRouteNamed('home') ? '#about' : url('/#about') }}"
                    class="nav_link">
                    <i class='bx bx-info-circle nav_icon'></i>
                    <span class="nav_name">About</span>
                </a>

                {{-- 5. History --}}
                <a href="{{ Route::currentRouteNamed('home') ? '#history' : url('/#history') }}"
                    class="nav_link">
                    <i class='bx bx-time nav_icon'></i>
                    <span class="nav_name">History</span>
                </a>

                {{-- 6. Division --}}
                <a href="{{ Route::currentRouteNamed('home') ? '#division' : url('/#division') }}"
                    class="nav_link">
                    <i class='bx bxs-network-chart nav_icon'></i>
                    <span class="nav_name">Division</span>
                </a>

                {{-- 7. Leadership --}}
                <a href="{{ Route::currentRouteNamed('home') ? '#leader' : url('/#leader') }}"
                    class="nav_link">
                    <i class='bx bxs-user-account nav_icon'></i>
                    <span class="nav_name">Leadership</span>
                </a>

                {{-- 8. Kalender Kegiatan --}}
                <a href="{{ Route::currentRouteNamed('home') ? '#kalender-kegiatan' : url('/#kalender-kegiatan') }}"
                    class="nav_link">
                    <i class='bx bx-calendar-event nav_icon'></i>
                    <span class="nav_name">Kalender Kegiatan</span>
                </a>

                {{-- 9. Contact --}}
                <a href="{{ route('contact') }}"
                    class="nav_link @if (Route::currentRouteNamed('contact')) active @endif">
                    <i class='bx bxs-phone nav_icon'></i>
                    <span class="nav_name">Contact</span>
                </a>

            </div>
        </div>
    </nav>
</div>

