<style>
    /* ===== Header bertema Konter HP: aksesoris, sparepart, kartu data ===== */
    .shop-header.pcoded-header {
        position: relative;
        background:
            radial-gradient(rgba(255, 255, 255, .07) 1px, transparent 1.5px) 0 0 / 14px 14px,
            linear-gradient(120deg, #08205a 0%, #0f3a9e 55%, #1456d9 100%) !important;
        color: #fff;
        border-bottom: 3px solid #ffc61a;
        box-shadow: 0 4px 14px rgba(8, 32, 90, .4);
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

    /* Ikon produk melayang */
    .sh-item {
        position: absolute;
        width: 24px;
        height: 24px;
        fill: none;
        stroke: currentColor;
        stroke-width: 1.5;
        stroke-linejoin: round;
        stroke-linecap: round;
        color: #bcd2ff;
        opacity: .38;
        animation: sh-float 6s ease-in-out infinite;
    }

    .sh-item.gold {
        color: #ffc61a;
        opacity: .5;
    }

    .sh-item:nth-of-type(2) { animation-delay: -1.5s; }
    .sh-item:nth-of-type(3) { animation-delay: -3s; }
    .sh-item:nth-of-type(4) { animation-delay: -4.5s; }

    @keyframes sh-float {
        0%, 100% { transform: translateY(0) rotate(-4deg); }
        50% { transform: translateY(-5px) rotate(4deg); }
    }

    /* Indikator sinyal (empat batang) */
    .sh-signal {
        position: absolute;
        right: 235px;
        top: 12px;
        display: flex;
        align-items: flex-end;
        gap: 3px;
        height: 18px;
    }

    .sh-signal i {
        display: block;
        width: 4px;
        border-radius: 1px;
        background: #ffc61a;
        opacity: .25;
        animation: sh-bar 2.4s ease-in-out infinite;
    }

    .sh-signal i:nth-child(1) { height: 5px; }
    .sh-signal i:nth-child(2) { height: 9px; animation-delay: .2s; }
    .sh-signal i:nth-child(3) { height: 13px; animation-delay: .4s; }
    .sh-signal i:nth-child(4) { height: 18px; animation-delay: .6s; }

    @keyframes sh-bar {
        0%, 100% { opacity: .2; }
        40%, 70% { opacity: .85; }
    }

    /* Papan layanan berjalan di bagian bawah, seperti spanduk konter */
    .sh-tape {
        position: absolute;
        left: 0;
        right: 0;
        bottom: 3px;
        overflow: hidden;
        white-space: nowrap;
        font: 700 10px/1.2 system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
        letter-spacing: .6px;
        color: rgba(255, 255, 255, .5);
    }

    .sh-tape-track {
        display: inline-flex;
        width: max-content;
        animation: sh-tape 38s linear infinite;
    }

    .sh-tape-track span {
        padding-right: 22px;
    }

    .sh-tape-track span::after {
        content: "";
        display: inline-block;
        width: 5px;
        height: 5px;
        margin-left: 22px;
        vertical-align: middle;
        background: #ffc61a;
        transform: rotate(45deg);
        opacity: .8;
    }

    @keyframes sh-tape {
        to { transform: translateX(-50%); }
    }

    /* Badge toko berbentuk kartu SIM */
    .shop-header .logo {
        min-width: 44px;
        height: 38px;
        padding: 0 9px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(145deg, #ffd84d, #f5b400);
        color: #3b2a00;
        font: 800 13px/1 system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
        letter-spacing: .4px;
        border-radius: 6px;
        clip-path: polygon(0 0, 72% 0, 100% 30%, 100% 100%, 0 100%);
        box-shadow: inset 0 0 0 2px rgba(255, 255, 255, .35);
    }

    .shop-header .brand .font-weight-bold {
        color: #fff;
        text-shadow: 0 1px 2px rgba(0, 0, 0, .3);
    }

    .shop-header .site-tag {
        color: rgba(255, 255, 255, .8);
        font-size: 12px;
    }

    /* Tombol bulat seperti tombol fisik ponsel */
    .shop-header .neu-btn {
        width: 38px;
        height: 38px;
        margin-left: 6px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        color: #fff;
        background: rgba(255, 255, 255, .12);
        border: 1px solid rgba(255, 255, 255, .22);
        box-shadow: inset 0 1px 0 rgba(255, 255, 255, .15);
        transition: background .15s, transform .08s;
    }

    .shop-header .neu-btn:hover {
        background: rgba(255, 255, 255, .22);
        color: #fff;
    }

    .shop-header .neu-btn.active {
        background: #ffc61a;
        border-color: #ffc61a;
        color: #3b2a00;
    }

    .shop-header .neu-btn:active {
        transform: scale(.93);
    }

    .shop-header .neu-btn:focus-visible {
        outline: 2px solid #ffc61a;
        outline-offset: 2px;
    }

    .shop-header .neu-btn .fa-volume-up {
        color: #ffc61a;
    }

    .shop-header .neu-btn.is-danger {
        background: #d93a3a;
        border-color: #f28b8b;
    }

    @media (prefers-reduced-motion: reduce) {
        .sh-bg *,
        .sh-item {
            animation: none !important;
        }

        .sh-signal i {
            opacity: .7;
        }
    }
</style>

<header class="site-header shop-header navbar pcoded-header navbar-expand-lg" id="siteHeader" role="banner"
    aria-label="Site header">

    {{-- Latar SVG bertema konter HP --}}
    <div class="sh-bg" aria-hidden="true">
        <svg width="0" height="0" style="position:absolute">
            <defs>
                <symbol id="sh-phone" viewBox="0 0 24 24">
                    <rect x="7" y="2" width="10" height="20" rx="2.5" />
                    <path d="M10.5 18.5h3" />
                </symbol>
                <symbol id="sh-sim" viewBox="0 0 24 24">
                    <path d="M7 3h7l4 4v14H7z" />
                    <rect x="9.5" y="11" width="5" height="6" rx="1" />
                    <path d="M9.5 14h5M12 11v6" />
                </symbol>
                <symbol id="sh-buds" viewBox="0 0 24 24">
                    <path d="M4 14v-2a8 8 0 0 1 16 0v2" />
                    <rect x="3" y="14" width="4" height="6" rx="1.5" />
                    <rect x="17" y="14" width="4" height="6" rx="1.5" />
                </symbol>
                <symbol id="sh-plug" viewBox="0 0 24 24">
                    <path d="M9 2v5M15 2v5M6 7h12v4a6 6 0 0 1-12 0z" />
                    <path d="M12 17v5" />
                </symbol>
            </defs>
        </svg>

        {{-- Ikon produk melayang (desktop saja) --}}
        <svg class="sh-item d-none d-md-block" style="left:28%; top:14px;"><use href="#sh-phone" /></svg>
        <svg class="sh-item gold d-none d-md-block" style="left:42%; top:12px;"><use href="#sh-sim" /></svg>
        <svg class="sh-item d-none d-md-block" style="left:58%; top:15px;"><use href="#sh-buds" /></svg>
        <svg class="sh-item d-none d-md-block" style="left:72%; top:13px;"><use href="#sh-plug" /></svg>

        {{-- Indikator sinyal --}}
        <div class="sh-signal d-none d-lg-flex"><i></i><i></i><i></i><i></i></div>

        {{-- Papan layanan --}}
        <div class="sh-tape">
            <div class="sh-tape-track">
                <span>PULSA SEMUA OPERATOR</span><span>PAKET DATA</span><span>KARTU PERDANA</span><span>CASING &amp; TEMPERED GLASS</span><span>CHARGER &amp; KABEL DATA</span><span>TWS &amp; HEADSET</span><span>LCD, BATERAI &amp; SPAREPART</span><span>SERVICE HP</span>
                <span>PULSA SEMUA OPERATOR</span><span>PAKET DATA</span><span>KARTU PERDANA</span><span>CASING &amp; TEMPERED GLASS</span><span>CHARGER &amp; KABEL DATA</span><span>TWS &amp; HEADSET</span><span>LCD, BATERAI &amp; SPAREPART</span><span>SERVICE HP</span>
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
        <div class="spinner-border text-primary" role="status" style="width: 3rem; height: 3rem;">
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
