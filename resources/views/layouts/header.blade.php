<style>
    /* ===== Header bertema Toko ===== */
    .shop-header.pcoded-header {
        position: relative;
        background:
            radial-gradient(120% 140% at 85% 0%, rgba(46, 205, 123, .28) 0%, transparent 55%),
            linear-gradient(135deg, #0a3527 0%, #0f5a41 55%, #17805a 100%) !important;
        color: #fff;
        box-shadow: 0 4px 14px rgba(5, 40, 28, .35);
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

    .shop-header .m-header {
        padding-top: 16px !important;
        padding-bottom: 6px !important;
    }

    /* Kanopi toko */
    .sh-awning {
        position: absolute;
        top: 0;
        left: 0;
        display: block;
        transform-origin: top;
        filter: drop-shadow(0 2px 2px rgba(0, 0, 0, .25));
        animation: sh-sway 5s ease-in-out infinite;
    }

    @keyframes sh-sway {

        0%,
        100% {
            transform: scaleY(1);
        }

        50% {
            transform: scaleY(1.14);
        }
    }

    /* Barang melayang */
    .sh-item {
        position: absolute;
        width: 22px;
        height: 22px;
        color: #fff;
        opacity: .16;
        fill: none;
        stroke: currentColor;
        stroke-width: 1.6;
        stroke-linejoin: round;
        stroke-linecap: round;
        animation: sh-float 6s ease-in-out infinite;
    }

    .sh-item.amber {
        color: #ffb020;
        opacity: .32;
    }

    .sh-item:nth-of-type(2) {
        animation-delay: -1.5s;
        animation-duration: 7s;
    }

    .sh-item:nth-of-type(3) {
        animation-delay: -3s;
    }

    .sh-item:nth-of-type(4) {
        animation-delay: -4.5s;
        animation-duration: 8s;
    }

    @keyframes sh-float {

        0%,
        100% {
            transform: translateY(0) rotate(-5deg);
        }

        50% {
            transform: translateY(-7px) rotate(5deg);
        }
    }

    /* Jalan + troli yang melintas */
    .sh-road {
        position: absolute;
        left: 0;
        bottom: 3px;
        display: block;
    }

    .sh-road line {
        stroke: rgba(255, 255, 255, .28);
        stroke-width: 2;
        stroke-dasharray: 6 9;
        animation: sh-dash 1.2s linear infinite;
    }

    @keyframes sh-dash {
        to {
            stroke-dashoffset: -15;
        }
    }

    .sh-cart {
        position: absolute;
        bottom: 4px;
        left: 0;
        width: 36px;
        height: 24px;
        color: #fff;
        opacity: .6;
        animation: sh-roll 22s linear infinite;
    }

    .sh-cart .wheel {
        transform-box: fill-box;
        transform-origin: center;
        animation: sh-spin .7s linear infinite;
    }

    @keyframes sh-roll {
        from {
            transform: translateX(-60px);
        }

        to {
            transform: translateX(calc(100vw + 60px));
        }
    }

    @keyframes sh-spin {
        to {
            transform: rotate(360deg);
        }
    }

    /* Papan nama toko */
    .shop-header .logo {
        position: relative;
        min-width: 40px;
        height: 38px;
        padding: 0 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        background: #ffb020;
        color: #3b2a00;
        font-weight: 800;
        font-size: 12px;
        letter-spacing: .3px;
        box-shadow: 0 2px 0 #c98200, 0 4px 8px rgba(0, 0, 0, .25);
    }

    .shop-header .logo::before,
    .shop-header .logo::after {
        content: "";
        position: absolute;
        top: -6px;
        width: 2px;
        height: 6px;
        background: rgba(255, 255, 255, .55);
    }

    .shop-header .logo::before {
        left: 8px;
    }

    .shop-header .logo::after {
        right: 8px;
    }

    .shop-header .brand .font-weight-bold {
        color: #fff;
        text-shadow: 0 1px 2px rgba(0, 0, 0, .25);
    }

    .shop-header .site-tag {
        color: rgba(255, 255, 255, .8);
        font-size: 12px;
    }

    /* Tombol */
    .shop-header .neu-btn {
        width: 38px;
        height: 38px;
        margin-left: 6px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        color: #fff;
        background: rgba(255, 255, 255, .12);
        border: 1px solid rgba(255, 255, 255, .28);
        box-shadow: none;
        backdrop-filter: blur(6px);
        transition: background .2s, transform .2s;
    }

    .shop-header .neu-btn:hover,
    .shop-header .neu-btn.active {
        background: rgba(255, 255, 255, .26);
        color: #fff;
        transform: translateY(-1px);
    }

    .shop-header .neu-btn:focus-visible {
        outline: 2px solid #ffb020;
        outline-offset: 2px;
    }

    .shop-header .neu-btn .fa-volume-up {
        color: #7dffb8;
    }

    .shop-header .neu-btn.is-danger {
        background: rgba(198, 51, 51, .85);
        border-color: #ff9b9b;
    }

    @media (prefers-reduced-motion: reduce) {

        .sh-bg *,
        .sh-awning {
            animation: none !important;
        }

        .sh-cart {
            left: 72%;
        }
    }
</style>

<header class="site-header shop-header navbar pcoded-header navbar-expand-lg" id="siteHeader" role="banner"
    aria-label="Site header">

    {{-- Latar SVG animasi bertema toko --}}
    <div class="sh-bg" aria-hidden="true">
        <svg width="0" height="0" style="position:absolute">
            <defs>
                <symbol id="sh-bag" viewBox="0 0 24 24">
                    <path d="M5 8h14l-1 12H6z" />
                    <path d="M9 8V6a3 3 0 0 1 6 0v2" />
                </symbol>
                <symbol id="sh-tag" viewBox="0 0 24 24">
                    <path d="M3 12V4h8l9 9-8 8z" />
                    <circle cx="7.5" cy="8.5" r="1.2" />
                </symbol>
                <symbol id="sh-coin" viewBox="0 0 24 24">
                    <circle cx="12" cy="12" r="9" />
                    <text x="12" y="15.5" text-anchor="middle" font-size="9" font-weight="700" fill="currentColor"
                        stroke="none">Rp</text>
                </symbol>
                <symbol id="sh-box" viewBox="0 0 24 24">
                    <path d="M3 7l9-4 9 4-9 4z" />
                    <path d="M3 7v10l9 4 9-4V7" />
                    <path d="M12 11v10" />
                </symbol>
            </defs>
        </svg>

        {{-- Kanopi bergaris --}}
        <svg class="sh-awning" width="100%" height="14">
            <defs>
                <pattern id="shAwn" width="32" height="14" patternUnits="userSpaceOnUse">
                    <path d="M0 0H16V6a8 8 0 0 1-16 0z" fill="#2ecd7b" />
                    <path d="M16 0H32V6a8 8 0 0 1-16 0z" fill="#f4fff9" />
                </pattern>
            </defs>
            <rect width="100%" height="14" fill="url(#shAwn)" />
        </svg>

        {{-- Barang melayang --}}
        <svg class="sh-item amber" style="left:34%; top:26px;"><use href="#sh-coin" /></svg>
        <svg class="sh-item d-none d-md-block" style="left:52%; top:34px;"><use href="#sh-bag" /></svg>
        <svg class="sh-item" style="left:68%; top:24px;"><use href="#sh-tag" /></svg>
        <svg class="sh-item d-none d-md-block" style="left:84%; top:32px;"><use href="#sh-box" /></svg>

        {{-- Jalan & troli --}}
        <svg class="sh-road" width="100%" height="2">
            <line x1="0" y1="1" x2="100%" y2="1" />
        </svg>
        <svg class="sh-cart" viewBox="0 0 36 24" fill="none" stroke="currentColor" stroke-width="1.8"
            stroke-linecap="round" stroke-linejoin="round">
            <path d="M1 2h4l3 12h17l3-9H7" />
            <path d="M12 5v6M18 5v6M24 5v6" opacity=".5" />
            <g class="wheel">
                <circle cx="12" cy="20" r="2.4" />
                <path d="M12 17.6v4.8" stroke-width="1" />
            </g>
            <g class="wheel">
                <circle cx="24" cy="20" r="2.4" />
                <path d="M24 17.6v4.8" stroke-width="1" />
            </g>
        </svg>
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
