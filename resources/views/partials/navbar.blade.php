<header class="navbar" id="navbar">

    <div class="nav-container">

        {{-- =====================================================
             LOGO
             ===================================================== --}}
        <a
            href="{{ url('/') }}"
            class="logo"
            aria-label="Sail & Hunt Chapter I"
        >
            <img
                src="{{ asset('assets/logo/logo-sailandhunt.png') }}"
                alt="Sail & Hunt Chapter I"
                class="logo-image"
            >
        </a>


        {{-- =====================================================
             MENU NAVIGASI
             HANYA DOWNLOAD
             ===================================================== --}}
        <nav
            class="nav-menu"
            id="navMenu"
            aria-label="Navigasi utama"
        >

            {{-- =================================================
                 DROPDOWN DOWNLOAD
                 ================================================= --}}
            <div class="nav-dropdown">

                <button
                    type="button"
                    class="nav-dropdown-toggle"
                    aria-expanded="false"
                    aria-haspopup="true"
                >
                    Download

                    <i class="fas fa-chevron-down"></i>
                </button>


                <div class="nav-dropdown-menu">

                    {{-- -----------------------------------------
                         DOKUMEN PUBLIK
                         ----------------------------------------- --}}
                    <span class="dropdown-category">
                        📄 Dokumen Publik
                    </span>


                    <a href="{{ route('download.show', 'juklak-juknis') }}">
                        <i class="fas fa-book"></i>
                        Juklak &amp; Juknis
                    </a>


                    <a
                        href="https://drive.google.com/drive/folders/1UBg9EhU_bgo2THztAnYfTby5IC2FmpUG?usp=sharing"
                        target="_blank"
                        rel="noopener noreferrer"
                    >
                        <i class="fas fa-folder-open"></i>
                        Sumber Materi
                    </a>


                    <div class="dropdown-divider"></div>


                    {{-- -----------------------------------------
                         DOKUMEN PESERTA
                         ----------------------------------------- --}}
                    <span class="dropdown-category">
                        📑 Dokumen Peserta
                    </span>


                    <a href="{{ route('download.show', 'surat-rekomendasi') }}">
                        <i class="fas fa-file-pdf"></i>
                        Surat Rekomendasi
                    </a>


                    <a href="{{ route('download.show', 'kartu-pp') }}">
                        <i class="fas fa-id-card"></i>
                        Kartu PP
                    </a>


                    <a href="{{ route('download.show', 'kartu-pk') }}">
                        <i class="fas fa-id-card"></i>
                        Kartu PK
                    </a>


                    <a href="{{ route('download.show', 'surat-undangan') }}">
                        <i class="fas fa-envelope"></i>
                        Surat Undangan
                    </a>

                </div>

            </div>

        </nav>


        {{-- =====================================================
             ACTION AREA
             ===================================================== --}}
        <div class="nav-action">

            @if(session('unit_id'))

                {{-- ---------------------------------------------
                     SUDAH LOGIN
                     --------------------------------------------- --}}
                <form
                    action="{{ route('logout') }}"
                    method="POST"
                    style="display: inline;"
                >
                    @csrf

                    <button
                        type="submit"
                        class="nav-logout"
                        aria-label="Keluar"
                        title="Keluar"
                    >
                        <i class="fas fa-right-from-bracket"></i>
                        <span>Keluar</span>
                    </button>
                </form>

            @else

                {{-- ---------------------------------------------
                     BELUM LOGIN
                     --------------------------------------------- --}}
                <a
                    href="{{ route('login') }}"
                    class="nav-auth-btn"
                    aria-label="Login"
                    title="Login"
                >
                    <i class="fas fa-right-to-bracket"></i>
                    <span>Login</span>
                </a>


                <a
                    href="{{ route('register') }}"
                    class="nav-auth-btn nav-register-btn"
                    aria-label="Daftar"
                    title="Daftar"
                >
                    <i class="fas fa-user-plus"></i>
                    <span>Daftar</span>
                </a>

            @endif

        </div>


        {{-- =====================================================
             HAMBURGER
             ===================================================== --}}
        <button
            type="button"
            class="nav-toggle"
            id="navToggle"
            aria-label="Buka menu navigasi"
            aria-expanded="false"
            aria-controls="navMenu"
        >
            <i class="fas fa-bars"></i>
        </button>

    </div>

</header>
