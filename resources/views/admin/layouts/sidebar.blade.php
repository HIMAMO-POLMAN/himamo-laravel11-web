<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
    <div class="app-brand demo">
        <a href="{{ route('dashboard') }}" class="app-brand-link">
            <span class="app-brand-logo demo">
                <img src="{{ asset('assets/img/icons/logo_01.webp') }}" alt="Logo">
            </span>
            <span class="app-brand-text demo menu-text fw-bolder ms-2">
                <img src="{{ asset('assets/img/icons/logo_02.webp') }}" alt="Logo">
            </span>
        </a>

        <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto d-block d-xl-none">
            <i class="bx bx-chevron-left bx-sm align-middle"></i>
        </a>
    </div>

    <div class="menu-inner-shadow"></div>
    <ul class="menu-inner py-1">
        <li class="menu-item {{ Request::is('dashboard') ? 'active' : '' }}">
            <a href="{{ route('dashboard') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-home-circle"></i>
                <div data-i18n="Analytics">Beranda</div>
            </a>
        </li>


        {{-- MENU KONTROL AKSES --}}
        @if (
            auth()->user()->can('user.view') ||
            auth()->user()->can('role.view') ||
            auth()->user()->can('permission.view')
        )
            <li class="menu-header small text-uppercase">
                <span class="menu-header-text">Kontrol Akses</span>
            </li>

            <li class="menu-item {{ Request::is('user*') || Request::routeIs('role*') || Request::routeIs('permission*') ? 'active open' : '' }}">
                <a href="javascript:void(0)" class="menu-link menu-toggle">
                    <i class="menu-icon tf-icons bx bx-user"></i>
                    <div>Pengguna</div>
                </a>

                <ul class="menu-sub">
                    @can('user.view')
                        <li class="menu-item {{ Request::routeIs('user.*') ? 'active' : '' }}">
                            <a href="{{ route('user.index') }}" class="menu-link">
                                <i class="menu-icon tf-icons bx bx-show"></i>
                                <div>Lihat Pengguna</div>
                            </a>
                        </li>
                    @endcan

                    @can('role.view')
                        <li class="menu-item {{ Request::routeIs('role.*') ? 'active' : '' }}">
                            <a href="{{ route('role.index') }}" class="menu-link">
                                <i class="menu-icon tf-icons bx bx-id-card"></i>
                                <div>Role</div>
                            </a>
                        </li>
                    @endcan

                    @can('permission.view')
                        <li class="menu-item {{ Request::routeIs('permission.*') ? 'active' : '' }}">
                            <a href="{{ route('permission.index') }}" class="menu-link">
                                <i class="menu-icon tf-icons bx bx-lock"></i>
                                <div>Permission</div>
                            </a>
                        </li>
                    @endcan
                </ul>
            </li>
        @endif

        {{-- MENU INFORMASI --}}
        @if (auth()->user()->can('information.view'))
            <li class="menu-header small text-uppercase">
                <span class="menu-header-text">Informasi & Pustaka</span>
            </li>

            <li class="menu-item {{ Request::is('ae-information*') || Request::routeIs('information-categories*') ? 'active open' : '' }}">
                <a href="javascript:void(0)" class="menu-link menu-toggle">
                    <i class="menu-icon tf-icons bx bx-book-open"></i>
                    <div>AE Informasi</div>
                </a>

                <ul class="menu-sub">
                    <li class="menu-item {{ Request::routeIs('ae-information.index') || Request::routeIs('ae-information.edit*') ? 'active' : '' }}">
                        <a href="{{ route('ae-information.index') }}" class="menu-link">
                            <i class="menu-icon tf-icons bx bx-show"></i>
                            <div>Lihat Informasi</div>
                        </a>
                    </li>

                    <li class="menu-item {{ Request::routeIs('ae-information.create') ? 'active' : '' }}">
                        <a href="{{ route('ae-information.create') }}" class="menu-link">
                            <i class="menu-icon tf-icons bx bx-plus"></i>
                            <div>Tambah Informasi</div>
                        </a>
                    </li>

                    <li class="menu-item {{ Request::routeIs('information-categories*') ? 'active' : '' }}">
                        <a href="{{ route('information-categories.index') }}" class="menu-link">
                            <i class="menu-icon tf-icons bx bx-bookmark"></i>
                            <div>Kategori</div>
                        </a>
                    </li>
                </ul>
            </li>
        @endif

        {{-- MENU PUSTAKA --}}
        @if (auth()->user()->can('library.view'))
            <li class="menu-item {{ Request::is('ae-library*') || Request::routeIs('library-collection*') ? 'active open' : '' }}">
                <a href="javascript:void(0)" class="menu-link menu-toggle">
                    <i class="menu-icon tf-icons bx bx-library"></i>
                    <div>AE Pustaka</div>
                </a>

                <ul class="menu-sub">
                    <li class="menu-item {{ Request::routeIs('ae-library.index') || Request::routeIs('ae-library.edit') ? 'active' : '' }}">
                        <a href="{{ route('ae-library.index') }}" class="menu-link">
                            <i class="menu-icon tf-icons bx bx-show"></i>
                            <div>Lihat Pustaka</div>
                        </a>
                    </li>

                    <li class="menu-item {{ Request::routeIs('ae-library.create') ? 'active' : '' }}">
                        <a href="{{ route('ae-library.create') }}" class="menu-link">
                            <i class="menu-icon tf-icons bx bx-plus"></i>
                            <div>Tambah Pustaka</div>
                        </a>
                    </li>

                    <li class="menu-item {{ Request::routeIs('library-collection*') ? 'active' : '' }}">
                        <a href="{{ route('library-collection.index') }}" class="menu-link">
                            <i class="menu-icon tf-icons bx bx-tag"></i>
                            <div>Koleksi</div>
                        </a>
                    </li>
                </ul>
            </li>
        @endif

        {{-- MENU ORGANISASI DARI MAIN --}}
        @if (auth()->user()->role === 'admin')
            <li class="menu-header small text-uppercase">
                <span class="menu-header-text">Organisasi</span>
            </li>

            <li class="menu-item {{ Request::routeIs('ae-leader.index') ? 'active' : '' }}">
                <a href="{{ route('ae-leader.index') }}" class="menu-link">
                    <i class="menu-icon tf-icons bx bx-crown"></i>
                    <div data-i18n="Ketua Himpunan">Ketua Himpunan</div>
                </a>
            </li>
        @endif

        @if (auth()->user()->role === 'admin')
            <li class="menu-header small text-uppercase">
                <span class="menu-header-text">Pengguna</span>
            </li>
            <li
                class="menu-item {{ Request::routeIs('user.index') || Request::routeIs('user.edit') || Request::routeIs('user.create') ? 'active' : '' }}">
                <a href="{{ route('user.index') }}" class="menu-link">
                    <i class="menu-icon tf-icons bx bx-user-pin"></i>
                    <div data-i18n="Documentation">Pengguna</div>
                </a>
            </li>
        @endif

        <li class="menu-header small text-uppercase">
            <span class="menu-header-text">Informasi & Pustaka</span>
        </li>
        <li
            class="menu-item {{ Request::is('ae-information*') || Request::routeIs('information-categories.index') ? 'active open' : '' }}">
            <a href="javascript:void(0)" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons bx bx-book-open"></i>
                <div data-i18n="AE Information">AE Informasi</div>
            </a>
            <ul class="menu-sub">
                <li
                    class="menu-item {{ Request::routeIs('ae-information.index') || Request::routeIs('ae-information.edit') ? 'active' : '' }}">
                    <a href="{{ route('ae-information.index') }}" class="menu-link">
                        <i class="menu-icon tf-icons bx bx-show"></i>
                        <div data-i18n="Lihat Data">Lihat Data</div>
                    </a>
                </li>
                <li class="menu-item {{ Request::routeIs('ae-information.create') ? 'active' : '' }}">
                    <a href="{{ route('ae-information.create') }}" class="menu-link">
                        <i class="menu-icon tf-icons bx bx-plus"></i>
                        <div data-i18n="Tambah Data">Tambah Data</div>
                    </a>
                </li>
                <li class="menu-item {{ Request::routeIs('information-categories.index') ? 'active' : '' }}">
                    <a href="{{ route('information-categories.index') }}" class="menu-link">
                        <i class="menu-icon tf-icons bx bx-category-alt"></i>
                        <div data-i18n="Kategori">Kategori</div>
                    </a>
                </li>
            </ul>
        </li>


        <li class="menu-item {{ Request::is('ae-library*') ? 'active open' : '' }}">
            <a href="javascript:void(0)" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons bx bx-library"></i>
                <div data-i18n="AE Pustaka">AE Pustaka</div>
            </a>
            <ul class="menu-sub">
                <li
                    class="menu-item {{ Request::routeIs('ae-library.index') || Request::routeIs('ae-library.edit') ? 'active' : '' }}">
                    <a href="{{ route('ae-library.index') }}" class="menu-link">
                        <i class="menu-icon tf-icons bx bx-show"></i>
                        <div data-i18n="Lihat Data">Lihat Data</div>
                    </a>
                </li>
                <li class="menu-item {{ Request::routeIs('ae-library.create') ? 'active' : '' }}">
                    <a href="{{ route('ae-library.create') }}" class="menu-link">
                        <i class="menu-icon tf-icons bx bx-plus"></i>
                        <div data-i18n="Tambah Data">Tambah Data</div>
                    </a>
                </li>
                <li class="menu-item {{ Request::routeIs('library-collection.index') ? 'active' : '' }}">
                    <a href="{{ route('library-collection.index') }}" class="menu-link">
                        <i class="menu-icon tf-icons bx bx-tag"></i>
                        <div data-i18n="Koleksi">Koleksi</div>
                    </a>
                </li>
            </ul>
        </li>

        <li class="menu-header small text-uppercase">
            <span class="menu-header-text">Organisasi</span>
        </li>
        <li class="menu-item {{ Request::routeIs('ae-leader.index') ? 'active' : '' }}">
            <a href="{{ route('ae-leader.index') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-crown"></i>
                <div data-i18n="Ketua Himpunan">Ketua Himpunan</div>
            </a>
        </li>



        <!-- MENU JADWAL KEGIATAN -->
        @can('kegiatan.view')
            <li class="menu-header small text-uppercase">
                <span class="menu-header-text">Jadwal Kegiatan</span>
            </li>

            <li class="menu-item {{ Request::is('ae-kegiatan*') ? 'active open' : '' }}">
                <a href="javascript:void(0)" class="menu-link menu-toggle">
                    <i class="menu-icon tf-icons bx bx-calendar-event"></i>
                    <div>Jadwal Kegiatan</div>
                </a>

                <ul class="menu-sub">

                    {{-- Lihat Kegiatan --}}
                    <li class="menu-item {{ Request::routeIs('ae-kegiatan.index') ? 'active' : '' }}">
                        <a href="{{ route('ae-kegiatan.index') }}" class="menu-link">
                            <i class="menu-icon tf-icons bx bx-show"></i>
                            <div>Lihat Kegiatan</div>
                        </a>
                    </li>

                    {{-- Kategori --}}
                    <li class="menu-item {{ Request::routeIs('ae-kegiatan.kategori') ? 'active' : '' }}">
                        <a href="{{ route('ae-kegiatan.kategori') }}" class="menu-link">
                            <i class="menu-icon tf-icons bx bx-category"></i>
                            <div>Kategori</div>
                        </a>
                    </li>

                </ul>
            </li>
        @endcan


        <li class="menu-header small text-uppercase">
            <span class="menu-header-text">Bantuan</span>
        </li>
        <li class="menu-item">
            <a href="https://drive.google.com/file/d/165go2KqCWyCx2Z6a9ZuGmGCEjeZ7sLum/view?usp=drive_link" target="_blank" class="menu-link">
                <i class="menu-icon tf-icons bx bx-file"></i>
                <div data-i18n="Documentation">Dokumentasi</div>
            </a>
        </li>
    </ul>
</aside>
