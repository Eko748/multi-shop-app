@php
    $catatanCount = auth()->user()->catatanBelumDibaca()->count();
    $canSwitchToko = Auth::user()->canSwitchToko();
    $daftarToko = $canSwitchToko ? \App\Models\Toko::all() : collect();
    $activeTokoId = session('active_toko_id', Auth::user()->toko_id ?? 'ALL');
    $tokoSingkatan = session('active_toko_singkatan', Auth::user()->toko->singkatan ?? 'APP');
    $userLocationName = session('user_location_name');
@endphp

<style>
    /* ====== Tema: toko sparepart & aksesoris HP ====== */
    .lm-header-wrap {
        --lm-bg-1: #06251c;
        --lm-bg-2: #0b3d2e;
        --lm-accent: #2ecd7b;
        --lm-line: rgba(46, 205, 123, .22);
        position: relative;
        height: var(--lm-h-full);
        z-index: 1029;
    }

    /* Header + navbar jadi satu unit yang menempel di atas saat scroll */
    :root {
        --lm-h-full: 64px;
        --lm-h: 64px;
    }

    @media (min-width: 992px) {
        :root {
            --lm-h-full: 100px;
            --lm-h: 100px;
        }

        html.lm-scrolled {
            --lm-h: 64px;
        }

        /* Navbar horizontal ikut menempel tepat di bawah header (tanpa celah) */
        .pcoded-navbar.theme-horizontal {
            position: fixed !important;
            top: var(--lm-h) !important;
            margin-top: 0 !important;
            z-index: 1028;
            transition: top .25s ease;
            border-bottom: 3px solid #2ecd7b;
            box-shadow: 0 6px 16px rgba(6, 37, 28, .22);
        }
    }

    .lm-header-bar {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        height: var(--lm-h);
        z-index: 1029;
        display: flex;
        align-items: center;
        background: linear-gradient(135deg, var(--lm-bg-1) 0%, var(--lm-bg-2) 70%, #0f5a40 100%);
        color: #eafaf1;
        box-shadow: 0 4px 14px rgba(0, 0, 0, .25);
        transition: height .25s ease;
    }

    .lm-header-bar #siteHeader {
        position: relative !important;
        top: auto !important;
        left: auto !important;
        width: 100%;
        height: 100%;
        min-height: 0;
        margin: 0;
        padding: 0 12px;
        display: flex;
        align-items: center;
    }

    .lm-bg {
        position: absolute;
        inset: 0;
        overflow: hidden;
        pointer-events: none;
        z-index: 0;
    }

    .lm-bg-svg {
        display: block;
        width: 100%;
        height: 100%;
    }

    .lm-header-wrap .site-header {
        position: relative;
        z-index: 2;
        background: transparent !important;
        box-shadow: none;
    }

    .lm-logo {
        min-width: 42px;
        height: 42px;
        padding: 0 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        font-weight: 800;
        font-size: 14px;
        color: #06251c;
        background: var(--lm-accent);
        box-shadow: 0 0 0 3px rgba(46, 205, 123, .25);
    }

    .lm-header-wrap .brand .font-weight-bold {
        color: #fff;
    }

    .lm-header-wrap .site-tag {
        color: #b6e8cf;
        font-size: 12px;
    }

    /* ====== Tombol: solid, kontras, mudah dilihat ====== */
    .lm-header-bar .neu-btn {
        position: relative;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 40px;
        height: 40px;
        margin-left: 8px;
        padding: 0;
        border-radius: 10px;
        color: #0b3d2e !important;
        background: #fff !important;
        border: 1px solid #fff !important;
        box-shadow: 0 2px 6px rgba(0, 0, 0, .3) !important;
        outline: none;
        transition: background .15s, color .15s, transform .15s;
    }

    .lm-header-bar .neu-btn i {
        color: inherit !important;
        font-size: 16px;
    }

    .lm-header-bar .neu-btn:hover,
    .lm-header-bar .neu-btn.active {
        background: #2ecd7b !important;
        color: #06251c !important;
        text-decoration: none;
        transform: translateY(-1px);
    }

    .lm-header-bar .neu-btn:focus-visible,
    .lm-header-bar select:focus-visible {
        outline: 2px solid #7dffb8;
        outline-offset: 2px;
    }

    /* Logout: merah jelas */
    .lm-header-bar .neu-btn.text-danger {
        color: #c62828 !important;
        border-color: #fff !important;
    }

    .lm-header-bar .neu-btn.text-danger:hover {
        background: #e5484d !important;
        color: #fff !important;
    }

    /* Suara notifikasi: cukup titik status kecil (hijau = aktif, abu-abu = mati) */
    #soundToggleBtn::after {
        content: '';
        position: absolute;
        top: -3px;
        right: -3px;
        width: 10px;
        height: 10px;
        border-radius: 50%;
        background: #2ecd7b;
        border: 2px solid #fff;
    }

    #soundToggleBtn:has(.fa-volume-mute, .fa-volume-off, .fa-volume-xmark, .fa-volume-times, .fa-volume-slash)::after {
        background: #9aa5a0;
    }

    #soundToggleBtn:has(.fa-volume-mute, .fa-volume-off, .fa-volume-xmark, .fa-volume-times, .fa-volume-slash) i {
        color: #8a948f !important;
    }

    /* ====== Animasi SVG ====== */
    .lm-bg-svg .lm-anim {
        transform-box: fill-box;
        transform-origin: center;
    }

    .lm-float {
        animation: lmFloat var(--d, 7s) ease-in-out var(--dl, 0s) infinite;
    }

    .lm-spin {
        animation: lmSpin var(--d, 14s) linear infinite;
    }

    .lm-spin-rev {
        animation: lmSpin var(--d, 10s) linear infinite reverse;
    }

    .lm-pulse {
        animation: lmPulse 2.4s ease-in-out var(--dl, 0s) infinite;
    }

    .lm-charge {
        transform-origin: left center;
        animation: lmCharge 4s ease-in-out infinite;
    }

    .lm-flow {
        stroke-dasharray: 55 945;
        animation: lmFlow var(--d, 6s) linear var(--dl, 0s) infinite;
    }

    .lm-sweep {
        animation: lmSweep 11s ease-in-out infinite;
    }

    .lm-shine {
        animation: lmShine 5s ease-in-out infinite;
    }

    @keyframes lmFloat {

        0%,
        100% {
            transform: translateY(0) rotate(-2deg);
        }

        50% {
            transform: translateY(-7px) rotate(3deg);
        }
    }

    @keyframes lmSpin {
        to {
            transform: rotate(360deg);
        }
    }

    @keyframes lmPulse {

        0%,
        100% {
            opacity: .25;
        }

        50% {
            opacity: 1;
        }
    }

    @keyframes lmCharge {
        0% {
            transform: scaleX(.05);
        }

        80%,
        100% {
            transform: scaleX(1);
        }
    }

    @keyframes lmFlow {
        from {
            stroke-dashoffset: 55;
        }

        to {
            stroke-dashoffset: -945;
        }
    }

    @keyframes lmSweep {

        0% {
            transform: translateX(-500px);
        }

        55%,
        100% {
            transform: translateX(2100px);
        }
    }

    @keyframes lmShine {
        from {
            transform: translate(-30px, 10px);
        }

        to {
            transform: translate(30px, -10px);
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .lm-bg-svg * {
            animation: none !important;
        }
    }

    /* ====== SVG harus tajam: matikan blur/efek kaca dari CSS tema ====== */
    .lm-header-bar,
    .lm-header-bar #siteHeader,
    .lm-header-bar .m-header,
    .lm-header-bar .navbar-collapse,
    .lm-bg,
    .lm-bg-svg,
    .lm-bg-svg * {
        -webkit-backdrop-filter: none !important;
        backdrop-filter: none !important;
        filter: none !important;
    }

    .lm-header-bar #siteHeader::before,
    .lm-header-bar #siteHeader::after,
    .lm-header-bar::before,
    .lm-header-bar::after {
        content: none !important;
        display: none !important;
    }

    .lm-header-bar #siteHeader {
        background: transparent !important;
        background-image: none !important;
    }

    .lm-bg {
        z-index: 0;
    }

    .lm-header-bar #siteHeader > .container-fluid {
        position: relative;
        z-index: 1;
    }

    .lm-header-location {
        position: absolute;
        left: 50%;
        transform: translateX(-50%);
        background: rgba(6, 37, 28, 0.78);
        -webkit-backdrop-filter: blur(8px) !important;
        backdrop-filter: blur(8px) !important;
        border: 1px solid rgba(46, 205, 123, 0.5);
        color: #eafaf1;
        padding: 6px 16px;
        border-radius: 999px;
        font-size: 13px;
        white-space: nowrap;
        max-width: 340px;
        overflow: hidden;
        text-overflow: ellipsis;
        z-index: 2;
        box-shadow: 0 4px 14px rgba(0, 0, 0, 0.35);
    }

    .lm-header-location i {
        color: #2ecd7b;
    }
</style>

<div class="lm-header-wrap">
<div class="lm-header-bar">

    {{-- Background SVG animasi: jalur PCB + sparepart & aksesoris HP yang bergerak --}}
    <div class="lm-bg" aria-hidden="true">
        <svg class="lm-bg-svg" viewBox="0 0 1600 110" preserveAspectRatio="xMidYMid slice" focusable="false"
            xmlns="http://www.w3.org/2000/svg">
            <defs>
                <linearGradient id="lmFadeLeft" x1="0" x2="1" y1="0" y2="0">
                    <stop offset="0" stop-color="#06251c" stop-opacity=".6" />
                    <stop offset="1" stop-color="#06251c" stop-opacity="0" />
                </linearGradient>
                <linearGradient id="lmSweepGrad" x1="0" x2="1" y1="0" y2="0">
                    <stop offset="0" stop-color="#fff" stop-opacity="0" />
                    <stop offset=".5" stop-color="#9dffcb" stop-opacity=".16" />
                    <stop offset="1" stop-color="#fff" stop-opacity="0" />
                </linearGradient>
                <clipPath id="lmPhoneClip"><rect width="26" height="44" rx="5" /></clipPath>
            </defs>

            <!-- Jalur PCB (statis) -->
            <g fill="none" stroke="rgba(46,205,123,.34)" stroke-width="1.6" stroke-linejoin="round">
                <path id="lmT1" pathLength="1000"
                    d="M0 84H260L290 56H620L650 84H980L1010 56H1400L1430 84H1600" />
                <path id="lmT2" pathLength="1000"
                    d="M0 30H180L210 62H500L530 30H900L930 62H1250L1280 30H1600" />
                <path id="lmT3" pathLength="1000" d="M0 102H400L420 94H1100L1120 102H1600" />
            </g>

            <!-- Pulsa data yang mengalir di jalur -->
            <g fill="none" stroke="#7dffb8" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"
                opacity=".85">
                <path class="lm-flow" style="--d:6s" pathLength="1000"
                    d="M0 84H260L290 56H620L650 84H980L1010 56H1400L1430 84H1600" />
                <path class="lm-flow" style="--d:8s;--dl:-3s" pathLength="1000"
                    d="M0 30H180L210 62H500L530 30H900L930 62H1250L1280 30H1600" />
                <path class="lm-flow" style="--d:5s;--dl:-1.5s" pathLength="1000"
                    d="M0 102H400L420 94H1100L1120 102H1600" />
            </g>

            <!-- Ikon sparepart & aksesoris -->
            <g fill="none" stroke="rgba(150,255,200,.78)" stroke-width="2" stroke-linecap="round"
                stroke-linejoin="round">

                <!-- HP + kilau tempered glass -->
                <g transform="translate(360 14)">
                    <g class="lm-anim lm-float" style="--d:7s">
                        <rect width="26" height="44" rx="5" />
                        <line x1="9" y1="5" x2="17" y2="5" />
                        <g clip-path="url(#lmPhoneClip)">
                            <rect class="lm-shine" x="-6" y="-4" width="12" height="56" fill="#9dffcb"
                                stroke="none" opacity=".35" transform="rotate(20 13 22)" />
                        </g>
                    </g>
                </g>

                <!-- Kartu SIM -->
                <g transform="translate(500 30)">
                    <g class="lm-anim lm-float" style="--d:8s;--dl:-2s">
                        <path d="M0 0H22L30 8V38H0Z" />
                        <rect x="7" y="14" width="16" height="14" rx="2" />
                        <path d="M7 21h16M15 14v14" />
                    </g>
                </g>

                <!-- Chip IC -->
                <g transform="translate(670 22)">
                    <g class="lm-anim lm-float" style="--d:9s;--dl:-4s">
                        <rect x="8" y="8" width="26" height="26" rx="4" />
                        <rect x="15" y="15" width="12" height="12" />
                        <g class="lm-pulse" style="--dl:0s">
                            <path d="M14 0v8M21 0v8M28 0v8M14 34v8M21 34v8M28 34v8" />
                        </g>
                        <g class="lm-pulse" style="--dl:1.2s">
                            <path d="M0 14h8M0 21h8M0 28h8M34 14h8M34 21h8M34 28h8" />
                        </g>
                    </g>
                </g>

                <!-- Baterai (mengisi daya) -->
                <g transform="translate(840 38)">
                    <g class="lm-anim lm-float" style="--d:7.5s;--dl:-1s">
                        <rect x="0" y="0" width="46" height="24" rx="4" />
                        <rect x="46" y="7" width="5" height="10" rx="1.5" />
                        <rect class="lm-charge" x="4" y="4" width="38" height="16" rx="2" fill="#2ecd7b"
                            stroke="none" opacity=".6" />
                        <path d="M25 4l-7 9h8l-6 8" stroke="#06251c" />
                    </g>
                </g>

                <!-- Gear servis -->
                <g transform="translate(1010 20)">
                    <g class="lm-anim lm-spin" style="--d:16s">
                        <circle cx="20" cy="20" r="14" stroke-width="7" stroke-dasharray="5.5 5.5" />
                        <circle cx="20" cy="20" r="10" />
                        <circle cx="20" cy="20" r="3.5" />
                    </g>
                </g>

                <!-- Earphone -->
                <g transform="translate(1140 18)">
                    <g class="lm-anim lm-float" style="--d:6.5s;--dl:-3s">
                        <path d="M5 34V22a15 15 0 0 1 30 0v12" />
                        <rect x="1" y="28" width="9" height="15" rx="3.5" />
                        <rect x="30" y="28" width="9" height="15" rx="3.5" />
                    </g>
                </g>

                <!-- Baut + obeng -->
                <g transform="translate(1260 24)">
                    <g class="lm-anim lm-spin-rev" style="--d:9s">
                        <circle cx="18" cy="18" r="15" />
                        <path d="M9 9l18 18M27 9L9 27" />
                    </g>
                </g>

                <!-- Kabel + colokan USB -->
                <g transform="translate(1360 34)">
                    <g class="lm-anim lm-float" style="--d:8.5s;--dl:-5s">
                        <path d="M0 22c10-16 20 16 30 0s14-10 22-4" />
                        <rect x="52" y="12" width="26" height="12" rx="3" />
                        <path d="M58 18h14" />
                    </g>
                </g>

                <!-- Sinyal / Bluetooth -->
                <g transform="translate(1500 20)">
                    <g class="lm-pulse" style="--dl:0s"><path d="M6 30a22 22 0 0 1 28 0" /></g>
                    <g class="lm-pulse" style="--dl:.4s"><path d="M12 36a13 13 0 0 1 16 0" /></g>
                    <g class="lm-pulse" style="--dl:.8s"><circle cx="20" cy="42" r="2.5" fill="#7dffb8" />
                    </g>
                </g>
            </g>

            <!-- Kilau yang menyapu header -->
            <rect class="lm-sweep" x="0" y="-10" width="320" height="140" fill="url(#lmSweepGrad)"
                transform="skewX(-20)" />

            <!-- Pudarkan sisi kiri supaya nama & logo tetap terbaca -->
            <rect width="340" height="110" fill="url(#lmFadeLeft)" />
        </svg>
    </div>

    <header class="site-header navbar pcoded-header navbar-expand-lg" id="siteHeader" role="banner"
        aria-label="Site header">
        <div class="container-fluid p-0">
            <div class="m-header p-2 d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center">
                    <a class="neu-btn d-md-none mr-2" id="mobile-collapse" href="#!" aria-label="Buka menu samping">
                        <i class="fa fa-bars"></i>
                    </a>
                    <div class="brand d-flex align-items-center">
                        <div class="lm-logo mr-2" aria-hidden="true">{{ $tokoSingkatan }}</div>
                        <div>
                            <div class="font-weight-bold" style="line-height: 1.2;">
                                {{ Auth::user()->leveluser->name }}</div>
                            <div class="site-tag d-flex align-items-center">
                                <span class="text-truncate" style="max-width: 80px;">{{ Auth::user()->nama }}</span>

                                @if ($canSwitchToko)
                                    <select id="selectTokoHeader" onchange="switchTokoHeader(this.value)"
                                        aria-label="Pilih toko" class="custom-select custom-select-sm ml-1"
                                        style="width: 70px; height: 22px; padding: 0 16px 0 6px; font-size: 10px; font-weight: bold; background-color: #ffffff !important; color: #0f172a !important; border: 1px solid #cbd5e1; border-radius: 4px; cursor: pointer;">
                                        <option value="ALL" {{ $activeTokoId == 'ALL' ? 'selected' : '' }}>Semua
                                        </option>
                                        @foreach ($daftarToko as $toko)
                                            <option value="{{ $toko->id }}"
                                                {{ $activeTokoId == $toko->id ? 'selected' : '' }}>
                                                {{ $toko->singkatan }}
                                            </option>
                                        @endforeach
                                    </select>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tampilan Mobile -->
                <ul class="d-md-none navbar-nav align-items-center">
                    <li class="nav-item position-relative">
                        <a class="neu-btn position-relative" href="#!" id="lumoaMobileBtn" role="button"
                            title="Menu">
                            <i class="feather icon-more-vertical" id="lumoaMobileIcon"></i>
                            @if ($catatanCount > 0)
                                <span class="badge badge-danger position-absolute" id="lumoaMobileBadge"
                                    style="top:-6px; right:-3px; font-size:9px; padding: 2px 5px;">
                                    {{ $catatanCount }}
                                </span>
                            @endif
                        </a>

                        <div class="dropdown-menu dropdown-menu-right shadow-lg border-0 mt-2"
                            id="lumoaMobileContent"
                            style="position: absolute; right: 0; left: auto; min-width: 180px; max-width: 220px; border-radius: 8px; z-index: 1050;">

                            <a href="{{ route('catatan.index') }}"
                                class="dropdown-item d-flex align-items-center justify-content-between py-2">
                                <span><i class="feather icon-bell mr-2 text-primary"></i> Catatan</span>
                                @if ($catatanCount > 0)
                                    <span class="badge badge-danger badge-pill"
                                        style="font-size: 10px;">{{ $catatanCount }}</span>
                                @endif
                            </a>
                            <a href="#!" id="soundToggleBtnMobile"
                                onclick="event.preventDefault(); toggleSoundNotification();"
                                class="dropdown-item d-flex align-items-center py-2">
                                <i class="fa fa-volume-up mr-2 text-success" id="soundToggleIconMobile"></i>
                                <span id="soundToggleTextMobile">Suara: Aktif</span>
                            </a>
                            <a href="#!" id="themeToggleBtnMobile" onclick="toggleGssTheme()"
                                class="dropdown-item d-flex align-items-center py-2">
                                <i class="fa fa-moon mr-2 text-warning" id="themeToggleIconMobile"></i>
                                <span id="themeToggleTextMobile">Tema: Terang</span>
                            </a>
                            <a href="#!" id="fullscreenBtnMobile"
                                class="dropdown-item d-flex align-items-center py-2">
                                <i class="feather icon-maximize mr-2 text-info"></i> Perluas Layar
                            </a>
                            <a href="{{ route('user.profile') }}"
                                class="dropdown-item d-flex align-items-center py-2">
                                <i class="feather icon-user mr-2 text-success"></i> Profil
                            </a>
                            <div class="dropdown-divider"></div>
                            <a href="#!"
                                onclick="confirmLogout(event);"
                                class="dropdown-item d-flex align-items-center py-2 text-danger">
                                <i class="feather icon-log-out mr-2"></i> Keluar
                            </a>
                        </div>
                    </li>
                </ul>
            </div>

            <!-- Tampilan Desktop -->
            @if ($userLocationName)
                <div class="lm-header-location d-none d-lg-flex align-items-center" title="Lokasi Anda: {{ session('user_location_full', $userLocationName) }}">
                    <i class="fa fa-map-marker-alt mr-2"></i>
                    <span>Lokasi Anda: <strong>{{ $userLocationName }}</strong></span>
                </div>
            @endif
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav ml-auto align-items-center">
                    <li class="d-none d-lg-block p-0">
                        <div class="d-flex align-items-end">
                            <a href="{{ route('catatan.index') }}"
                                class="neu-btn position-relative {{ request()->routeIs('catatan.*') ? 'active' : '' }}"
                                title="Catatan">
                                <i class="feather icon-bell"></i>
                                @if ($catatanCount > 0)
                                    <span class="badge badge-danger position-absolute"
                                        style="top:-5px; right:-5px; font-size:10px;">
                                        {{ $catatanCount }}
                                    </span>
                                @endif
                            </a>
                            <button type="button" class="neu-btn" id="soundToggleBtn"
                                onclick="toggleSoundNotification()"
                                title="Suara Notifikasi: Aktif (Klik untuk matikan)">
                                <i class="fa fa-volume-up text-success" id="soundToggleIcon"></i>
                            </button>
                            <button type="button" class="neu-btn" id="themeToggleBtn"
                                onclick="toggleGssTheme()"
                                title="Ganti Tema (Terang / Gelap)">
                                <i class="fa fa-moon" id="themeToggleIcon"></i>
                            </button>
                            <button class="neu-btn" id="fullscreenBtn" title="Perluas layar">
                                <i class="feather icon-maximize"></i>
                            </button>
                            <a href="{{ route('user.profile') }}" class="neu-btn" title="Profile">
                                <i class="feather icon-user"></i>
                            </a>
                            <a href="#!"
                                onclick="confirmLogout(event);"
                                class="neu-btn text-danger" title="Logout" style="border: 2px solid #c63333dc;">
                                <i class="feather icon-log-out"></i>
                            </a>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </header>

    {{-- Form logout dipindah ke luar blok desktop agar tetap ada di tampilan mobile --}}
    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
        @csrf
    </form>

    </div>{{-- /.lm-header-bar --}}
</div>

<div id="global-loading-overlay"
    style="display: none; position: fixed; top: 0; left: 0; width: 100vw; height: 100vh; background-color: rgba(255, 255, 255, 0.85); z-index: 9999999; backdrop-filter: blur(4px);">
    <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); text-align: center;">
        <div class="spinner-border text-success" role="status" style="width: 3rem; height: 3rem;">
            <span class="sr-only">Memuat...</span>
        </div>
        <p class="mt-3 font-weight-bold text-dark" style="font-size: 14px; letter-spacing: 0.5px;">
            Mengganti Toko...
        </p>
    </div>
</div>

<script>
    function syncThemeToggleUI() {
        const isDark = document.documentElement.classList.contains('gss-dark');
        const desktopBtn = document.getElementById('themeToggleBtn');
        const desktopIcon = document.getElementById('themeToggleIcon');
        const mobileIcon = document.getElementById('themeToggleIconMobile');
        const mobileText = document.getElementById('themeToggleTextMobile');

        if (desktopBtn && desktopIcon) {
            desktopIcon.className = isDark ? 'fa fa-sun text-warning' : 'fa fa-moon';
            desktopBtn.title = isDark ? 'Tema: Gelap (Klik untuk Terang)' : 'Tema: Terang (Klik untuk Gelap)';
            desktopBtn.classList.toggle('active', isDark);
        }

        if (mobileIcon && mobileText) {
            mobileIcon.className = isDark ? 'fa fa-sun mr-2 text-warning' : 'fa fa-moon mr-2 text-secondary';
            mobileText.textContent = isDark ? 'Tema: Gelap' : 'Tema: Terang';
        }
    }

    function toggleGssTheme() {
        const isDark = document.documentElement.classList.toggle('gss-dark');
        localStorage.setItem('gss_theme', isDark ? 'dark' : 'light');
        syncThemeToggleUI();
    }

    function playLogoutSound() {
        if (localStorage.getItem('gss_sound_enabled') === 'false') return;
        const Ctx = window.AudioContext || window.webkitAudioContext;
        if (!Ctx) return;

        try {
            const ctx = new Ctx();
            if (ctx.state === 'suspended') {
                ctx.resume().catch(() => {});
            }

            const notes = [
                { freq: 783.99, offset: 0.00, dur: 0.12, type: 'triangle', gain: 0.16 }, // G5
                { freq: 659.25, offset: 0.09, dur: 0.14, type: 'triangle', gain: 0.15 }, // E5
                { freq: 523.25, offset: 0.18, dur: 0.24, type: 'sine', gain: 0.17 },     // C5
            ];

            notes.forEach((n) => {
                const now = ctx.currentTime + n.offset;
                const osc = ctx.createOscillator();
                const gain = ctx.createGain();
                osc.type = n.type;
                osc.frequency.setValueAtTime(n.freq, now);
                gain.gain.setValueAtTime(0.0001, now);
                gain.gain.exponentialRampToValueAtTime(n.gain, now + 0.015);
                gain.gain.exponentialRampToValueAtTime(0.0001, now + n.dur);
                osc.connect(gain);
                gain.connect(ctx.destination);
                osc.start(now);
                osc.stop(now + n.dur + 0.02);
            });
        } catch (e) {}
    }

    function submitLogoutWithSound(logoutForm) {
        playLogoutSound();
        setTimeout(() => {
            logoutForm.submit();
        }, 320);
    }

    function confirmLogout(event) {
        if (event) event.preventDefault();
        const logoutForm = document.getElementById('logout-form');
        if (!logoutForm) return;

        if (typeof Swal !== 'undefined' && typeof Swal.fire === 'function') {
            Swal.fire({
                title: 'Konfirmasi Logout',
                text: 'Apakah Anda yakin ingin keluar dari aplikasi?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#e5484d',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Keluar',
                cancelButtonText: 'Batal',
                reverseButtons: true,
            }).then((result) => {
                if (result && result.isConfirmed) {
                    submitLogoutWithSound(logoutForm);
                }
            });
            return;
        }

        if (typeof swal === 'function') {
            swal({
                title: 'Konfirmasi Logout',
                text: 'Apakah Anda yakin ingin keluar dari aplikasi?',
                type: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#e5484d',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Keluar',
                cancelButtonText: 'Batal',
                reverseButtons: true,
            }).then((isConfirmed) => {
                if (isConfirmed) {
                    submitLogoutWithSound(logoutForm);
                }
            }).catch(function() {});
            return;
        }

        if (window.confirm('Apakah Anda yakin ingin keluar dari aplikasi?')) {
            submitLogoutWithSound(logoutForm);
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        syncThemeToggleUI();
        /* ---- Dropdown mobile ---- */
        const btn = document.getElementById('lumoaMobileBtn');
        const menu = document.getElementById('lumoaMobileContent');
        const icon = document.getElementById('lumoaMobileIcon');

        function toggleLumoaDropdown(forceState) {
            const isOpen = forceState !== undefined ? forceState : !menu.classList.contains('show');
            menu.classList.toggle('show', isOpen);
            if (icon) icon.className = isOpen ? 'feather icon-x' : 'feather icon-more-vertical';
        }

        if (btn && menu) {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                toggleLumoaDropdown();
            });

            document.addEventListener('click', function(e) {
                if (!e.target.closest('#lumoaMobileBtn') && !e.target.closest('#lumoaMobileContent')) {
                    toggleLumoaDropdown(false);
                }
            });
        }

        /* ---- Header mengecil saat scroll (navbar mengikuti lewat --lm-h) ---- */
        const root = document.documentElement;
        let ticking = false;

        function syncScrolled() {
            root.classList.toggle('lm-scrolled', window.scrollY > 24);
            ticking = false;
        }

        window.addEventListener('scroll', function() {
            if (!ticking) {
                ticking = true;
                requestAnimationFrame(syncScrolled);
            }
        }, {
            passive: true
        });
        syncScrolled();
    });
</script>
