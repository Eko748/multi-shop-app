@php
    $catatanCount = auth()->user()->catatanBelumDibaca()->count();
    $daftarToko = Auth::user()->role_id == 1 ? \App\Models\Toko::all() : collect();
    $activeTokoId = session('active_toko_id', Auth::user()->toko_id ?? 'ALL');
    $tokoSingkatan = session('active_toko_singkatan', Auth::user()->toko->singkatan ?? 'APP');
@endphp

<style>
    /* ====== Tema: toko sparepart & aksesoris HP ====== */
    .lm-header-wrap {
        --lm-bg-1: #06251c;
        --lm-bg-2: #0b3d2e;
        --lm-accent: #2ecd7b;
        --lm-line: rgba(46, 205, 123, .22);
        position: relative;
        overflow: hidden;
        background: linear-gradient(135deg, var(--lm-bg-1) 0%, var(--lm-bg-2) 70%, #0f5a40 100%);
        color: #eafaf1;
    }

    .lm-bg-svg {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        pointer-events: none;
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

    .lm-header-wrap .neu-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 38px;
        height: 38px;
        margin-left: 8px;
        border-radius: 10px;
        color: #eafaf1;
        background: rgba(255, 255, 255, .08);
        border: 1px solid rgba(255, 255, 255, .18);
        transition: background .15s, border-color .15s;
    }

    .lm-header-wrap .neu-btn:hover,
    .lm-header-wrap .neu-btn.active {
        background: rgba(46, 205, 123, .25);
        border-color: var(--lm-accent);
        color: #fff;
        text-decoration: none;
    }

    .lm-header-wrap .neu-btn:focus-visible,
    .lm-header-wrap select:focus-visible {
        outline: 2px solid #fff;
        outline-offset: 2px;
    }

    .lm-header-wrap .neu-btn.text-danger {
        color: #ff9d9d !important;
        border-color: rgba(255, 120, 120, .6) !important;
    }

    /* ====== Kartu data ====== */
    .lm-hero {
        position: relative;
        z-index: 2;
        padding: 6px 16px 20px;
    }

    .lm-cards {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 12px;
    }

    .lm-card {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 14px;
        background: #fff;
        color: #0f172a;
        border-radius: 14px;
        border-left: 5px solid var(--lm-accent);
        box-shadow: 0 8px 20px rgba(0, 0, 0, .25);
        text-decoration: none !important;
        min-width: 0;
    }

    a.lm-card:hover {
        transform: translateY(-2px);
        transition: transform .15s;
    }

    .lm-card-icon {
        flex: 0 0 auto;
        width: 44px;
        height: 44px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        font-size: 20px;
        background: #e8f9f0;
        color: #12935a;
    }

    .lm-card.is-alert {
        border-left-color: #e5484d;
    }

    .lm-card.is-alert .lm-card-icon {
        background: #fdeaea;
        color: #d23a3f;
    }

    .lm-card-label {
        font-size: 12px;
        color: #64748b;
        line-height: 1.2;
    }

    .lm-card-value {
        font-size: 20px;
        font-weight: 800;
        line-height: 1.2;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    @media (max-width: 991.98px) {
        .lm-cards {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 420px) {
        .lm-card {
            padding: 10px;
            gap: 8px;
        }

        .lm-card-icon {
            width: 36px;
            height: 36px;
            font-size: 16px;
        }

        .lm-card-value {
            font-size: 16px;
        }
    }
</style>

<div class="lm-header-wrap">

    {{-- Background SVG: ikon sparepart & aksesoris HP (layar, chip, baterai, baut, earphone, kabel) --}}
    <svg class="lm-bg-svg" aria-hidden="true" focusable="false" xmlns="http://www.w3.org/2000/svg">
        <defs>
            <pattern id="lmPattern" width="200" height="200" patternUnits="userSpaceOnUse">
                <g fill="none" stroke="rgba(46,205,123,.22)" stroke-width="1.6" stroke-linecap="round"
                    stroke-linejoin="round">
                    <!-- HP -->
                    <g transform="translate(14 14) rotate(-12 18 30)">
                        <rect width="36" height="60" rx="6" />
                        <line x1="13" y1="6" x2="23" y2="6" />
                        <circle cx="18" cy="52" r="2.5" />
                    </g>
                    <!-- Chip / IC -->
                    <g transform="translate(110 16)">
                        <rect x="6" y="6" width="28" height="28" rx="4" />
                        <rect x="14" y="14" width="12" height="12" />
                        <path d="M12 0v6M20 0v6M28 0v6M12 34v6M20 34v6M28 34v6M0 12h6M0 20h6M0 28h6M34 12h6M34 20h6M34 28h6" />
                    </g>
                    <!-- Baterai -->
                    <g transform="translate(18 120) rotate(8 25 12)">
                        <rect width="50" height="24" rx="4" />
                        <rect x="50" y="8" width="5" height="8" rx="1" />
                        <path d="M27 5l-7 8h8l-6 7" />
                    </g>
                    <!-- Baut / sekrup -->
                    <g transform="translate(110 110)">
                        <circle cx="14" cy="14" r="13" />
                        <path d="M8 8l12 12M20 8L8 20" />
                    </g>
                    <!-- Earphone -->
                    <g transform="translate(150 140)">
                        <path d="M6 34V18a12 12 0 0 1 24 0v16" />
                        <rect x="2" y="26" width="8" height="14" rx="3" />
                        <rect x="26" y="26" width="8" height="14" rx="3" />
                    </g>
                    <!-- Kabel charger -->
                    <path d="M70 176c14-18 28 18 42 0s24-14 30-4" />
                    <rect x="142" y="168" width="14" height="9" rx="2" transform="rotate(-20 149 172)" />
                    <!-- Obeng -->
                    <g transform="translate(70 70) rotate(40)">
                        <rect width="8" height="26" rx="3" />
                        <path d="M4 26v14" />
                    </g>
                </g>
            </pattern>
            <radialGradient id="lmGlow" cx="85%" cy="0%" r="70%">
                <stop offset="0%" stop-color="#2ecd7b" stop-opacity=".35" />
                <stop offset="100%" stop-color="#2ecd7b" stop-opacity="0" />
            </radialGradient>
        </defs>
        <rect width="100%" height="100%" fill="url(#lmPattern)" />
        <rect width="100%" height="100%" fill="url(#lmGlow)" />
    </svg>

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

                                @if (Auth::user()->role_id == 1)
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
                            <button class="neu-btn" id="fullscreenBtn" title="Perluas layar">
                                <i class="feather icon-maximize"></i>
                            </button>
                            <a href="{{ route('user.profile') }}" class="neu-btn" title="Profile">
                                <i class="feather icon-user"></i>
                            </a>
                            <a href="#!"
                                onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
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

    {{-- Kartu data --}}
    <section class="lm-hero" aria-label="Ringkasan">
        <div class="lm-cards">
            <a href="{{ route('catatan.index') }}" class="lm-card {{ $catatanCount > 0 ? 'is-alert' : '' }}">
                <span class="lm-card-icon"><i class="feather icon-bell"></i></span>
                <span style="min-width:0">
                    <span class="lm-card-label d-block">Catatan belum dibaca</span>
                    <span class="lm-card-value d-block">{{ $catatanCount }}</span>
                </span>
            </a>

            <div class="lm-card">
                <span class="lm-card-icon"><i class="feather icon-smartphone"></i></span>
                <span style="min-width:0">
                    <span class="lm-card-label d-block">Toko aktif</span>
                    <span class="lm-card-value d-block">
                        {{ $activeTokoId == 'ALL' ? 'Semua toko' : $tokoSingkatan }}
                    </span>
                </span>
            </div>

            <div class="lm-card">
                <span class="lm-card-icon"><i class="feather icon-shield"></i></span>
                <span style="min-width:0">
                    <span class="lm-card-label d-block">Level akses</span>
                    <span class="lm-card-value d-block">{{ Auth::user()->leveluser->name }}</span>
                </span>
            </div>

            <div class="lm-card">
                <span class="lm-card-icon"><i class="feather icon-clock"></i></span>
                <span style="min-width:0">
                    <span class="lm-card-label d-block" id="lmDate">&nbsp;</span>
                    <span class="lm-card-value d-block" id="lmClock">--:--</span>
                </span>
            </div>
        </div>
    </section>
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
    document.addEventListener('DOMContentLoaded', function() {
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

        /* ---- Kartu tanggal & jam ---- */
        const dateEl = document.getElementById('lmDate');
        const clockEl = document.getElementById('lmClock');

        function tickClock() {
            const now = new Date();
            dateEl.textContent = now.toLocaleDateString('id-ID', {
                weekday: 'long',
                day: 'numeric',
                month: 'short',
                year: 'numeric'
            });
            clockEl.textContent = now.toLocaleTimeString('id-ID', {
                hour: '2-digit',
                minute: '2-digit'
            }).replace('.', ':');
        }

        if (dateEl && clockEl) {
            tickClock();
            setInterval(tickClock, 30000);
        }
    });
</script>
