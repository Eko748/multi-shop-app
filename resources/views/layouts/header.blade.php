<style>
    /* ===== Header bertema Kasir / POS ===== */
    .shop-header.pcoded-header {
        position: relative;
        background:
            radial-gradient(rgba(125, 255, 184, .10) 1px, transparent 1.5px) 0 0 / 14px 14px,
            linear-gradient(135deg, #051c16 0%, #0a3529 58%, #0f4f3a 100%) !important;
        color: #fff;
        box-shadow: 0 4px 14px rgba(3, 25, 19, .45);
    }

    /* Lapisan latar: overflow disembunyikan di sini saja, supaya dropdown tidak terpotong */
    .shop-header .sh-bg {
        position: absolute;
        inset: 0;
        overflow: hidden;
        pointer-events: none;
        z-index: 0;
    }

    .shop-header .sh-content {
        position: relative;
        z-index: 2;
    }

    /* Laser scanner yang menyapu seluruh header */
    .sh-laser {
        position: absolute;
        top: 0;
        bottom: 0;
        left: 0;
        width: 2px;
        background: #ff3b3b;
        box-shadow: 0 0 10px 3px rgba(255, 59, 59, .65);
        opacity: 0;
        animation: sh-scan 6.5s ease-in-out infinite;
    }

    .sh-laser::before {
        content: "";
        position: absolute;
        top: 0;
        bottom: 0;
        right: 2px;
        width: 70px;
        background: linear-gradient(90deg, transparent, rgba(255, 59, 59, .18));
    }

    @keyframes sh-scan {
        0% {
            transform: translateX(-10px);
            opacity: 0;
        }

        6% {
            opacity: 1;
        }

        46% {
            opacity: 1;
        }

        52%,
        100% {
            transform: translateX(calc(100vw + 10px));
            opacity: 0;
        }
    }

    /* Barcode di tengah (hanya desktop) */
    .sh-barcode {
        position: absolute;
        left: 50%;
        top: 50%;
        transform: translate(-50%, -50%);
        color: #fff;
        opacity: .2;
    }

    /* Ikon melayang */
    .sh-item {
        position: absolute;
        width: 22px;
        height: 22px;
        fill: none;
        stroke: currentColor;
        stroke-width: 1.6;
        stroke-linejoin: round;
        stroke-linecap: round;
        color: #7dffb8;
        opacity: .25;
        animation: sh-float 6s ease-in-out infinite;
    }

    .sh-item.amber {
        color: #ffb020;
        opacity: .4;
        animation-delay: -2s;
    }

    @keyframes sh-float {

        0%,
        100% {
            transform: translateY(0) rotate(-5deg);
        }

        50% {
            transform: translateY(-6px) rotate(5deg);
        }
    }

    /* Pita struk berjalan di bagian bawah */
    .sh-tape {
        position: absolute;
        left: 0;
        right: 0;
        bottom: 3px;
        overflow: hidden;
        white-space: nowrap;
        font: 700 10px/1.2 ui-monospace, "SFMono-Regular", Menlo, Consolas, monospace;
        color: rgba(125, 255, 184, .38);
    }

    .sh-tape-track {
        display: inline-flex;
        width: max-content;
        animation: sh-tape 32s linear infinite;
    }

    .sh-tape-track span {
        padding-right: 28px;
    }

    @keyframes sh-tape {
        to {
            transform: translateX(-50%);
        }
    }

    /* Badge toko ala layar kasir */
    .shop-header .logo {
        min-width: 40px;
        height: 38px;
        padding: 0 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        background: #04120d;
        color: #7dffb8;
        border: 1px solid rgba(125, 255, 184, .55);
        font: 800 13px/1 ui-monospace, "SFMono-Regular", Menlo, Consolas, monospace;
        letter-spacing: .5px;
        text-shadow: 0 0 8px rgba(125, 255, 184, .7);
        box-shadow: inset 0 0 10px rgba(125, 255, 184, .18), 0 2px 6px rgba(0, 0, 0, .35);
    }

    .shop-header .brand .font-weight-bold {
        color: #fff;
        text-shadow: 0 1px 2px rgba(0, 0, 0, .3);
    }

    .shop-header .site-tag {
        color: rgba(255, 255, 255, .78);
        font-size: 12px;
    }

    /* Tombol ala tuts kalkulator */
    .shop-header .neu-btn {
        width: 38px;
        height: 38px;
        margin-left: 6px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        color: #fff;
        background: #14473a;
        border: 1px solid rgba(255, 255, 255, .16);
        border-bottom: 3px solid #072a21;
        box-shadow: none;
        transition: background .15s, transform .08s, border-bottom-width .08s;
    }

    .shop-header .neu-btn:hover,
    .shop-header .neu-btn.active {
        background: #1b5d4c;
        color: #fff;
    }

    .shop-header .neu-btn:active {
        transform: translateY(2px);
        border-bottom-width: 1px;
    }

    .shop-header .neu-btn:focus-visible {
        outline: 2px solid #ffb020;
        outline-offset: 2px;
    }

    .shop-header .neu-btn .fa-volume-up {
        color: #7dffb8;
    }

    .shop-header .neu-btn.is-danger {
        background: #a62b2b;
        border-bottom-color: #5e1616;
    }

    @media (prefers-reduced-motion: reduce) {

        .sh-bg *,
        .sh-item {
            animation: none !important;
        }

        .sh-laser {
            left: 62%;
            opacity: .7;
        }
    }
</style>

<header class="site-header shop-header navbar pcoded-header navbar-expand-lg" id="siteHeader" role="banner"
    aria-label="Site header">

    {{-- Latar SVG animasi bertema kasir --}}
    <div class="sh-bg" aria-hidden="true">
        <svg width="0" height="0" style="position:absolute">
            <defs>
                <symbol id="sh-coin" viewBox="0 0 24 24">
                    <circle cx="12" cy="12" r="9" />
                    <text x="12" y="15.5" text-anchor="middle" font-size="9" font-weight="700" fill="currentColor"
                        stroke="none">Rp</text>
                </symbol>
                <symbol id="sh-receipt" viewBox="0 0 24 24">
                    <path d="M6 3h12v18l-2-1.5-2 1.5-2-1.5-2 1.5-2-1.5L6 21z" />
                    <path d="M9 8h6M9 12h6M9 16h4" />
                </symbol>
            </defs>
        </svg>

        {{-- Barcode produk --}}
        <svg class="sh-barcode d-none d-md-block" width="150" height="44" viewBox="0 0 150 44">
            <path d="M0 14H150" stroke="currentColor" stroke-width="28"
                stroke-dasharray="2 2 1 3 3 1 2 2 4 2 1 1 3 3 2 1 1 2 4 2 2 3 1 2 3 2 1 3 2 2 4 1 1 2 3 2 2 1 3 3 1 2 2 4 1 1 2 3 1 2 3 2 1 2 2 3 4 1 2 2 1 3 2 2 3 1 1 2 4 2 2 1 3 1 2 3 2 2 1 4" />
            <text x="75" y="40" text-anchor="middle" font-size="7" letter-spacing="2.5" fill="currentColor"
                font-family="monospace">8 992761 130012</text>
        </svg>

        {{-- Ikon melayang --}}
        <svg class="sh-item amber d-none d-md-block" style="left:30%; top:14px;"><use href="#sh-coin" /></svg>
        <svg class="sh-item d-none d-md-block" style="left:68%; top:16px;"><use href="#sh-receipt" /></svg>

        {{-- Laser scanner --}}
        <div class="sh-laser"></div>

        {{-- Pita struk --}}
        <div class="sh-tape">
            <div class="sh-tape-track">
                <span>12.500 + 8.000 + 45.000 + 3.500 + 27.000 = TOTAL 96.000 TUNAI 100.000 KEMBALI 4.000</span>
                <span>12.500 + 8.000 + 45.000 + 3.500 + 27.000 = TOTAL 96.000 TUNAI 100.000 KEMBALI 4.000</span>
            </div>
        </div>
    </div>

    <div class="container-fluid p-0 sh-content">
        <div class="m-header p-2 d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center">
                <a class="neu-btn d-md-none mr-2" id="mobile-collapse" href="#!" aria-label="Buka menu samping">
                    <i class="fa fa-bars"></i>
                </a>
                <div class="brand d-flex align-items-center">
                    <div class="logo mr-2" aria-hidden="true">
                        {{ session('active_toko_singkatan', Auth::user()->toko->singkatan ?? 'APP') }}
                    </div>
                    <div>
                        <div class="font-weight-bold" style="line-height: 1.2;">{{ Auth::user()->leveluser->name }}
                        </div>
                        <div class="site-tag d-flex align-items-center">
                            <span class="text-truncate" style="max-width: 80px;">{{ Auth::user()->nama }}</span>

                            @if (Auth::user()->role_id == 1)
                                @php
                                    $daftarToko = \App\Models\Toko::all();
                                    $activeTokoId = session('active_toko_id', Auth::user()->toko_id ?? 'ALL');
                                @endphp

                                <select id="selectTokoHeader" onchange="switchTokoHeader(this.value)"
                                    class="custom-select custom-select-sm ml-1"
                                    style="width: 70px; height: 22px; padding: 0 16px 0 6px; font-size: 10px; font-weight: bold; background-color: #ffffff !important; color: #0f172a !important; border: 1px solid #cbd5e1; border-radius: 4px; cursor: pointer;">
                                    <option value="ALL" {{ $activeTokoId == 'ALL' ? 'selected' : '' }}>Semua</option>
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

            <!-- Tampilan Mobile (Menggunakan ID unik lumoa) -->
            <ul class="d-md-none navbar-nav align-items-center">
                <li class="nav-item position-relative">
                    @php
                        $countMobile = auth()->user()->catatanBelumDibaca()->count();
                    @endphp

                    <a class="neu-btn position-relative" href="#!" id="lumoaMobileBtn" role="button"
                        title="Menu">
                        <i class="feather icon-more-vertical" id="lumoaMobileIcon"></i>
                        @if ($countMobile > 0)
                            <span class="badge badge-danger position-absolute" id="lumoaMobileBadge"
                                style="top:-6px; right:-3px; font-size:9px; padding: 2px 5px;">
                                {{ $countMobile }}
                            </span>
                        @endif
                    </a>

                    <div class="dropdown-menu dropdown-menu-right shadow-lg border-0 mt-2" id="lumoaMobileContent"
                        style="position: absolute; right: 0; left: auto; min-width: 180px; max-width: 220px; border-radius: 8px; z-index: 1050;">

                        <a href="{{ route('catatan.index') }}"
                            class="dropdown-item d-flex align-items-center justify-content-between py-2">
                            <span><i class="feather icon-bell mr-2 text-primary"></i> Catatan</span>
                            @if ($countMobile > 0)
                                <span class="badge badge-danger badge-pill"
                                    style="font-size: 10px;">{{ $countMobile }}</span>
                            @endif
                        </a>
                        <a href="#!" id="soundToggleBtnMobile" onclick="event.preventDefault(); toggleSoundNotification();"
                            class="dropdown-item d-flex align-items-center py-2">
                            <i class="fa fa-volume-up mr-2 text-success" id="soundToggleIconMobile"></i>
                            <span id="soundToggleTextMobile">Suara: Aktif</span>
                        </a>
                        <a href="#!" id="fullscreenBtnMobile" class="dropdown-item d-flex align-items-center py-2">
                            <i class="feather icon-maximize mr-2 text-info"></i> Perluas Layar
                        </a>
                        <a href="{{ route('user.profile') }}" class="dropdown-item d-flex align-items-center py-2">
                            <i class="feather icon-user mr-2 text-success"></i> Profil
                        </a>
                        <div class="dropdown-divider"></div>
                        <a href=""
                            onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                            class="dropdown-item d-flex align-items-center py-2 text-danger">
                            <i class="feather icon-log-out mr-2"></i> Keluar
                        </a>
                    </div>
                </li>
            </ul>
        </div>

        <!-- Tampilan Desktop -->
        <div class="collapse navbar-collapse">
            <ul class="navbar-nav ml-auto align-items-center">
                <li class="d-none d-lg-block p-0">
                    <div class="d-flex align-items-end">
                        @php
                            $count = auth()->user()->catatanBelumDibaca()->count();
                        @endphp

                        <a href="{{ route('catatan.index') }}"
                            class="neu-btn position-relative {{ request()->routeIs('catatan.*') ? 'active' : '' }}"
                            title="Catatan">
                            <i class="feather icon-bell"></i>
                            @if ($count > 0)
                                <span class="badge badge-danger position-absolute"
                                    style="top:-5px; right:-5px; font-size:10px;">
                                    {{ $count }}
                                </span>
                            @endif
                        </a>
                        <button type="button" class="neu-btn" id="soundToggleBtn" onclick="toggleSoundNotification()"
                            title="Suara Notifikasi: Aktif (Klik untuk matikan)">
                            <i class="fa fa-volume-up" id="soundToggleIcon"></i>
                        </button>
                        <button class="neu-btn" id="fullscreenBtn" title="Perluas layar">
                            <i class="feather icon-maximize"></i>
                        </button>
                        <a href="{{ route('user.profile') }}" class="neu-btn" title="Profile">
                            <i class="feather icon-user"></i>
                        </a>
                        <a href=""
                            onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                            class="neu-btn is-danger" title="Logout">
                            <i class="feather icon-log-out"></i>
                        </a>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                            @csrf
                        </form>
                    </div>
                </li>
            </ul>
        </div>
    </div>
</header>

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

<!-- Script Eksklusif dengan ID Lumoa -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const btn = document.getElementById('lumoaMobileBtn');
        const menu = document.getElementById('lumoaMobileContent');
        const icon = document.getElementById('lumoaMobileIcon');

        function toggleLumoaDropdown(forceState) {
            const isOpen = forceState !== undefined ? forceState : !menu.classList.contains('show');

            if (isOpen) {
                menu.classList.add('show');
                if (icon) icon.className = 'feather icon-x';
            } else {
                menu.classList.remove('show');
                if (icon) icon.className = 'feather icon-more-vertical';
            }
        }

        if (btn && menu) {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                toggleLumoaDropdown();
            });

            document.addEventListener('click', function(e) {
                const targetBtn = e.target.closest('#lumoaMobileBtn');
                const targetMenu = e.target.closest('#lumoaMobileContent');

                if (!targetBtn && !targetMenu) {
                    toggleLumoaDropdown(false);
                }
            });
        }
    });
</script>
