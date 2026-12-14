@php
    $apk = env('APP_NAME', 'GSS');

    if (auth()->user()->canSwitchToko()) {
        $activeTokoId = session('active_toko_id', 'ALL');

        if ($activeTokoId !== 'ALL') {
            // Ambil singkatan dari session atau query toko jika memilih toko spesifik
            $apk = session('active_toko_singkatan')
                ?? optional(auth()->user()->toko)->singkatan
                ?? env('APP_NAME', 'GSS');
        } else {
            $apk = env('APP_NAME', 'GSS') . ' (ALL)';
        }
    } else {
        // Menggunakan optional() agar aman jika relasi toko bernilai null
        $apk = optional(auth()->user()->toko)->singkatan ?? env('APP_NAME', 'GSS');
    }
@endphp

<style>
    /* ====== Footer: seragam dengan header (hijau gelap + SVG sparepart HP) ====== */
    .app-footer.lm-footer {
        --lm-bg-1: #06251c;
        --lm-bg-2: #0b3d2e;
        --lm-accent: #2ecd7b;
        position: relative !important;
        overflow: hidden;
        min-height: 64px;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 0 16px;
        background: linear-gradient(135deg, var(--lm-bg-1) 0%, var(--lm-bg-2) 70%, #0f5a40 100%) !important;
        border-top: 3px solid var(--lm-accent);
        color: #eafaf1;
    }

    /* SVG harus tajam: matikan efek blur dari CSS tema */
    .app-footer.lm-footer,
    .app-footer.lm-footer .lmf-bg,
    .app-footer.lm-footer .lmf-svg,
    .app-footer.lm-footer .lmf-svg * {
        -webkit-backdrop-filter: none !important;
        backdrop-filter: none !important;
        filter: none !important;
    }

    .app-footer.lm-footer::before,
    .app-footer.lm-footer::after {
        content: none !important;
        display: none !important;
    }

    .lmf-bg {
        position: absolute;
        inset: 0;
        overflow: hidden;
        pointer-events: none;
    }

    .lmf-svg {
        display: block;
        width: 100%;
        height: 100%;
    }

    .lm-footer .footer-bottom {
        position: relative;
        z-index: 1;
        padding: 8px 0;
        font-size: 14px;
        font-weight: 600;
        text-align: center;
        color: #eafaf1;
        text-shadow: 0 1px 2px rgba(0, 0, 0, .5);
    }

    /* ====== Animasi ====== */
    .lmf-svg .lmf-anim {
        transform-box: fill-box;
        transform-origin: center;
    }

    .lmf-float {
        animation: lmfFloat var(--d, 7s) ease-in-out var(--dl, 0s) infinite;
    }

    .lmf-spin {
        animation: lmfSpin var(--d, 14s) linear infinite;
    }

    .lmf-pulse {
        animation: lmfPulse 2.4s ease-in-out var(--dl, 0s) infinite;
    }

    .lmf-charge {
        transform-origin: left center;
        animation: lmfCharge 4s ease-in-out infinite;
    }

    .lmf-flow {
        stroke-dasharray: 55 945;
        animation: lmfFlow var(--d, 7s) linear var(--dl, 0s) infinite;
    }

    @keyframes lmfFloat {

        0%,
        100% {
            transform: translateY(0) rotate(-2deg);
        }

        50% {
            transform: translateY(-5px) rotate(3deg);
        }
    }

    @keyframes lmfSpin {
        to {
            transform: rotate(360deg);
        }
    }

    @keyframes lmfPulse {

        0%,
        100% {
            opacity: .25;
        }

        50% {
            opacity: 1;
        }
    }

    @keyframes lmfCharge {
        0% {
            transform: scaleX(.05);
        }

        80%,
        100% {
            transform: scaleX(1);
        }
    }

    @keyframes lmfFlow {
        from {
            stroke-dashoffset: 55;
        }

        to {
            stroke-dashoffset: -945;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .lmf-svg * {
            animation: none !important;
        }
    }
</style>

<footer class="app-footer lm-footer">
    <div class="lmf-bg" aria-hidden="true">
        <svg class="lmf-svg" viewBox="0 0 1600 64" preserveAspectRatio="xMidYMid slice" focusable="false"
            xmlns="http://www.w3.org/2000/svg">
            <defs>
                <linearGradient id="lmfFadeCenter" x1="0" x2="1" y1="0" y2="0">
                    <stop offset="0" stop-color="#06251c" stop-opacity="0" />
                    <stop offset=".3" stop-color="#06251c" stop-opacity=".7" />
                    <stop offset=".7" stop-color="#06251c" stop-opacity=".7" />
                    <stop offset="1" stop-color="#06251c" stop-opacity="0" />
                </linearGradient>
            </defs>

            <!-- Jalur PCB -->
            <g fill="none" stroke="rgba(46,205,123,.34)" stroke-width="1.6" stroke-linejoin="round">
                <path d="M0 22H300L322 42H700L722 22H1000L1022 42H1300L1322 22H1600" />
                <path d="M0 54H480L500 46H1100L1120 54H1600" />
            </g>

            <!-- Pulsa data -->
            <g fill="none" stroke="#7dffb8" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"
                opacity=".85">
                <path class="lmf-flow" style="--d:8s" pathLength="1000"
                    d="M0 22H300L322 42H700L722 22H1000L1022 42H1300L1322 22H1600" />
                <path class="lmf-flow" style="--d:6s;--dl:-2.5s" pathLength="1000"
                    d="M0 54H480L500 46H1100L1120 54H1600" />
            </g>

            <!-- Ikon sparepart & aksesoris (kiri dan kanan, tengah dikosongkan untuk teks) -->
            <g fill="none" stroke="rgba(150,255,200,.78)" stroke-width="2" stroke-linecap="round"
                stroke-linejoin="round">

                <!-- Chip -->
                <g transform="translate(110 12)">
                    <g class="lmf-anim lmf-float" style="--d:8s">
                        <rect x="6" y="6" width="28" height="28" rx="4" transform="scale(.8)" />
                        <rect x="12" y="12" width="16" height="16" transform="scale(.8)" />
                        <g class="lmf-pulse">
                            <path d="M10 0v5M17 0v5M24 0v5M10 27v5M17 27v5M24 27v5" />
                        </g>
                    </g>
                </g>

                <!-- Baterai (mengisi) -->
                <g transform="translate(260 22)">
                    <g class="lmf-anim lmf-float" style="--d:7s;--dl:-2s">
                        <rect x="0" y="0" width="38" height="20" rx="3.5" />
                        <rect x="38" y="6" width="4" height="8" rx="1.2" />
                        <rect class="lmf-charge" x="3" y="3" width="32" height="14" rx="2" fill="#2ecd7b"
                            stroke="none" opacity=".6" />
                    </g>
                </g>

                <!-- Gear -->
                <g transform="translate(420 12)">
                    <g class="lmf-anim lmf-spin" style="--d:16s">
                        <circle cx="16" cy="16" r="11" stroke-width="6" stroke-dasharray="4.4 4.4" />
                        <circle cx="16" cy="16" r="8" />
                        <circle cx="16" cy="16" r="2.8" />
                    </g>
                </g>

                <!-- HP -->
                <g transform="translate(1130 10)">
                    <g class="lmf-anim lmf-float" style="--d:7.5s;--dl:-1s">
                        <rect width="22" height="38" rx="4.5" />
                        <line x1="8" y1="4.5" x2="14" y2="4.5" />
                        <circle cx="11" cy="32" r="2" />
                    </g>
                </g>

                <!-- Earphone -->
                <g transform="translate(1290 12)">
                    <g class="lmf-anim lmf-float" style="--d:6.5s;--dl:-3s">
                        <path d="M4 28V18a12 12 0 0 1 24 0v10" />
                        <rect x="1" y="23" width="7" height="12" rx="3" />
                        <rect x="24" y="23" width="7" height="12" rx="3" />
                    </g>
                </g>

                <!-- Kabel + USB -->
                <g transform="translate(1430 22)">
                    <g class="lmf-anim lmf-float" style="--d:8.5s;--dl:-4s">
                        <path d="M0 14c8-12 16 12 24 0s10-8 16-3" />
                        <rect x="40" y="6" width="20" height="10" rx="2.5" />
                        <path d="M45 11h10" />
                    </g>
                </g>
            </g>

            <!-- Pudarkan bagian tengah agar teks copyright terbaca -->
            <rect width="1600" height="64" fill="url(#lmfFadeCenter)" />
        </svg>
    </div>

    <div class="footer-bottom">
        © {{ now()->year }} {{ $apk }}. All rights reserved.
    </div>
</footer>
