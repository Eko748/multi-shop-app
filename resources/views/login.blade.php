<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport"
        content="width=device-width, initial-scale=1.0, maximum-scale=5.0, minimum-scale=1.0" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge" />
    <meta name="author" content="GSS">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login</title>
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('images/logo/logo.png') }}">
    <link rel="stylesheet" href="{{ asset('css/login/slick.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/login/aos.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/login/output.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/login/style.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/sweetalert2.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/login/loading.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/fontawesome.min.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" />

    <script>
        (function() {
            if (localStorage.getItem('gss_theme') === 'dark') {
                document.documentElement.classList.add('gss-dark');
            }
        })();

        document.onreadystatechange = function() {
            var state = document.readyState;
            if (state == 'complete') {
                setTimeout(function() {
                    var preloader = document.getElementById('preloaderLoadingPage');
                    if (preloader) preloader.style.display = 'none';
                    const htmlElement = document.documentElement;
                    if (htmlElement.classList.contains('dark')) {
                        htmlElement.classList.remove('dark');
                        htmlElement.classList.add('light');
                    }
                }, 100);
            }
        }
    </script>

    <style>
        :root {
            --lm-bg-1: #06251c;
            --lm-bg-2: #0b3d2e;
            --lm-bg-3: #0f5a40;
            --lm-accent: #2ecd7b;
            --lm-mint: #7dffb8;
            --lm-soft: #9dffcb;
            --lm-text: #eafaf1;
        }

        * {
            box-sizing: border-box;
        }

        html,
        body {
            margin: 0;
            padding: 0;
            min-height: 100%;
            font-family: 'Inter', 'Segoe UI', system-ui, -apple-system, sans-serif;
            background: #ffffff;
            color: #0f172a;
            overflow-x: hidden;
        }

        /* ====== Background SVG seragam dengan Header & Footer ====== */
        .lm-login-bg {
            position: fixed;
            inset: 0;
            overflow: hidden;
            pointer-events: none;
            z-index: 0;
        }

        .lm-login-svg {
            display: block;
            width: 100%;
            height: 100%;
        }

        .lm-login-svg .lm-anim,
        .lm-transition-svg .lm-anim {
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

        .lm-flow-fast {
            stroke-dasharray: 75 925;
            animation: lmFlow var(--d, 2.8s) linear var(--dl, 0s) infinite;
        }

        .lm-sweep {
            animation: lmSweep 11s ease-in-out infinite;
        }

        .lm-shine {
            animation: lmShine 5s ease-in-out infinite;
        }

        @keyframes lmFloat {
            0%, 100% {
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
            0%, 100% {
                opacity: .25;
            }
            50% {
                opacity: .95;
            }
        }

        @keyframes lmCharge {
            0% { transform: scaleX(.2); opacity: .35; }
            65% { transform: scaleX(1); opacity: .85; }
            100% { transform: scaleX(1); opacity: .35; }
        }

        @keyframes lmFlow {
            from { stroke-dashoffset: 1000; }
            to { stroke-dashoffset: 0; }
        }

        @keyframes lmSweep {
            0% { transform: translateX(-450px) skewX(-20deg); }
            55%, 100% { transform: translateX(1950px) skewX(-20deg); }
        }

        @keyframes lmShine {
            0%, 60% { transform: translateX(-34px) rotate(20deg); }
            100% { transform: translateX(64px) rotate(20deg); }
        }

        /* Ambient emerald glow */
        .ambient-orb {
            position: fixed;
            border-radius: 50%;
            filter: blur(85px);
            opacity: 0.35;
            pointer-events: none;
            z-index: 0;
            animation: orbFloat 12s ease-in-out infinite alternate;
        }

        .ambient-orb.orb-1 {
            width: 340px;
            height: 340px;
            background: rgba(46, 205, 123, 0.16);
            top: -80px;
            left: -80px;
        }

        .ambient-orb.orb-2 {
            width: 380px;
            height: 380px;
            background: rgba(16, 185, 129, 0.14);
            bottom: -100px;
            right: -80px;
            animation-delay: -5s;
        }

        @keyframes orbFloat {
            0% { transform: translate(0, 0) scale(1); }
            100% { transform: translate(30px, -25px) scale(1.1); }
        }

        /* Main layout container */
        .login-shell {
            position: relative;
            z-index: 1;
            min-height: 100vh;
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem 1rem;
            transition: transform 0.65s cubic-bezier(0.22, 1, 0.36, 1),
                opacity 0.55s ease,
                filter 0.55s ease;
        }

        .login-shell.page-leaving {
            opacity: 0;
            transform: scale(1.04) translateY(-10px);
            filter: blur(8px);
        }

        .login-wrapper {
            width: 100%;
            max-width: 1080px;
            display: grid;
            grid-template-columns: 1fr;
            gap: 2rem;
            align-items: center;
        }

        @media (min-width: 992px) {
            .login-wrapper {
                grid-template-columns: minmax(0, 460px) minmax(0, 1fr);
                gap: 3rem;
            }
        }

        /* Glassmorphic login card on white background */
        .login-glass-card {
            position: relative;
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(46, 205, 123, 0.38);
            border-radius: 24px;
            padding: 2.25rem 2rem;
            box-shadow:
                0 20px 45px -12px rgba(6, 37, 28, 0.14),
                0 0 32px rgba(46, 205, 123, 0.12),
                inset 0 1px 0 rgba(255, 255, 255, 0.9);
            overflow: hidden;
            animation: cardEntrance 0.7s cubic-bezier(0.22, 1, 0.36, 1) both;
        }

        .login-glass-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 60%;
            height: 2px;
            background: linear-gradient(90deg, transparent, var(--lm-accent), var(--lm-mint), transparent);
            animation: topBorderScan 4.5s linear infinite;
        }

        @keyframes topBorderScan {
            0% { left: -60%; }
            100% { left: 120%; }
        }

        @keyframes cardEntrance {
            from { opacity: 0; transform: translateY(22px) scale(0.98); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }

        @media (max-width: 575px) {
            .login-glass-card {
                padding: 1.75rem 1.25rem;
                border-radius: 20px;
            }
        }

        .brand-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.35rem 0.9rem;
            border-radius: 9999px;
            background: rgba(46, 205, 123, 0.12);
            border: 1px solid rgba(46, 205, 123, 0.42);
            color: #0b3d2e;
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            margin-bottom: 1rem;
        }

        .brand-badge-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: var(--lm-accent);
            box-shadow: 0 0 10px var(--lm-accent);
            animation: pulseDot 1.6s ease-in-out infinite;
        }

        @keyframes pulseDot {
            0%, 100% { transform: scale(1); opacity: 1; }
            50% { transform: scale(1.4); opacity: 0.6; }
        }

        .login-title {
            font-size: 1.65rem;
            font-weight: 800;
            letter-spacing: 0.02em;
            color: #06251c;
            margin: 0;
            line-height: 1.25;
        }

        .login-subtitle {
            margin-top: 0.45rem;
            font-size: 0.875rem;
            color: #475569;
        }

        /* Futuristic inputs */
        .futuristic-field {
            position: relative;
            margin-bottom: 1.15rem;
        }

        .futuristic-label {
            display: block;
            font-size: 0.78rem;
            font-weight: 700;
            letter-spacing: 0.04em;
            color: #0b3d2e;
            margin-bottom: 0.45rem;
            text-transform: uppercase;
        }

        .futuristic-input-wrap {
            position: relative;
            display: flex;
            align-items: center;
        }

        .futuristic-input-icon {
            position: absolute;
            left: 1rem;
            color: #10b981;
            opacity: 0.85;
            pointer-events: none;
            display: inline-flex;
            align-items: center;
            transition: color 0.25s ease, opacity 0.25s ease;
        }

        .futuristic-input {
            width: 100%;
            height: 52px;
            padding: 0.75rem 2.9rem 0.75rem 2.8rem;
            border-radius: 14px;
            border: 1px solid #cbd5e1;
            background: #f8fafc;
            color: #0f172a;
            font-size: 0.95rem;
            outline: none;
            transition: border-color 0.25s ease, box-shadow 0.25s ease, background 0.25s ease;
        }

        .futuristic-input::placeholder {
            color: #94a3b8;
        }

        .futuristic-input:focus {
            border-color: var(--lm-accent);
            background: #ffffff;
            box-shadow: 0 0 0 3px rgba(46, 205, 123, 0.2), 0 4px 14px rgba(46, 205, 123, 0.12);
        }

        .futuristic-input-wrap:focus-within .futuristic-input-icon {
            color: #059669;
            opacity: 1;
        }

        .toggle-password-btn {
            position: absolute;
            right: 0.85rem;
            top: 50%;
            transform: translateY(-50%);
            background: transparent;
            border: none;
            padding: 0.35rem;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #64748b;
            transition: color 0.2s ease;
        }

        .toggle-password-btn:hover {
            color: #059669;
        }

        /* Custom Futuristic Animated Submit Button */
        .btn-futuristic-login {
            position: relative;
            width: 100%;
            height: 54px;
            margin-top: 0.5rem;
            border: none;
            border-radius: 14px;
            padding: 0 1.5rem;
            cursor: pointer;
            overflow: hidden;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.65rem;
            font-size: 1rem;
            font-weight: 800;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            color: #06251c;
            background: linear-gradient(120deg, #2ecd7b, #7dffb8, #10b981, #2ecd7b);
            background-size: 300% 300%;
            animation: btnGradientFlow 5s ease infinite;
            box-shadow:
                0 10px 25px -5px rgba(46, 205, 123, 0.45),
                0 0 20px rgba(125, 255, 184, 0.25),
                inset 0 1px 1px rgba(255, 255, 255, 0.45);
            transition: transform 0.28s cubic-bezier(0.22, 1, 0.36, 1),
                box-shadow 0.28s ease,
                opacity 0.25s ease,
                filter 0.25s ease;
            user-select: none;
        }

        .btn-futuristic-login::before {
            content: '';
            position: absolute;
            top: 0;
            left: -75%;
            width: 50%;
            height: 100%;
            background: linear-gradient(120deg, transparent, rgba(255, 255, 255, 0.5), transparent);
            transform: skewX(-22deg);
            animation: btnSheenSweep 3.2s ease-in-out infinite;
            pointer-events: none;
        }

        .btn-futuristic-login::after {
            content: '';
            position: absolute;
            inset: 2px;
            border-radius: 12px;
            border: 1px solid rgba(255, 255, 255, 0.35);
            pointer-events: none;
        }

        .btn-futuristic-login:hover:not(:disabled) {
            transform: translateY(-3px) scale(1.012);
            box-shadow:
                0 16px 32px -6px rgba(46, 205, 123, 0.6),
                0 0 28px rgba(125, 255, 184, 0.45),
                inset 0 1px 1px rgba(255, 255, 255, 0.55);
        }

        .btn-futuristic-login:hover:not(:disabled) .btn-arrow-icon {
            transform: translateX(5px);
        }

        .btn-futuristic-login:active:not(:disabled) {
            transform: translateY(0) scale(0.99);
        }

        .btn-futuristic-login:disabled,
        .btn-futuristic-login.is-loading {
            cursor: not-allowed;
            pointer-events: none;
            opacity: 0.85;
            filter: saturate(0.85);
            transform: none;
        }

        .btn-arrow-icon {
            transition: transform 0.25s ease;
            display: inline-flex;
            align-items: center;
        }

        .btn-cyber-spinner {
            width: 20px;
            height: 20px;
            border-radius: 50%;
            border: 2.5px solid rgba(6, 37, 28, 0.25);
            border-top-color: #06251c;
            border-right-color: #0b3d2e;
            animation: spinCyber 0.75s linear infinite;
            display: inline-block;
            flex-shrink: 0;
        }

        @keyframes btnGradientFlow {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        @keyframes btnSheenSweep {
            0% { left: -75%; }
            45%, 100% { left: 135%; }
        }

        @keyframes spinCyber {
            to { transform: rotate(360deg); }
        }

        /* Right side showcase */
        .showcase-panel {
            display: none;
            flex-direction: column;
            align-items: center;
            text-align: center;
            padding: 1.5rem;
            animation: showcaseEntrance 0.85s cubic-bezier(0.22, 1, 0.36, 1) 0.1s both;
        }

        @media (min-width: 992px) {
            .showcase-panel {
                display: flex;
            }
        }

        @keyframes showcaseEntrance {
            from { opacity: 0; transform: translateX(24px); }
            to { opacity: 1; transform: translateX(0); }
        }

        .showcase-visual {
            position: relative;
            max-width: 380px;
            width: 100%;
            margin-bottom: 1.75rem;
        }

        .showcase-visual::before {
            content: '';
            position: absolute;
            inset: 12%;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(46, 205, 123, 0.3), rgba(15, 90, 64, 0.12), transparent 70%);
            filter: blur(22px);
            z-index: 0;
        }

        .showcase-visual img {
            position: relative;
            z-index: 1;
            width: 100%;
            height: auto;
            filter: drop-shadow(0 20px 30px rgba(0, 0, 0, 0.45));
            animation: floatIllust 5.5s ease-in-out infinite;
        }

        @keyframes floatIllust {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }

        .showcase-title {
            font-size: 1.95rem;
            font-weight: 800;
            color: #06251c;
            line-height: 1.25;
            margin-bottom: 0.75rem;
            background: linear-gradient(135deg, #06251c 0%, #0b3d2e 55%, #10b981 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .showcase-desc {
            font-size: 0.95rem;
            color: #475569;
            max-width: 480px;
            line-height: 1.65;
            margin-bottom: 1.5rem;
        }

        .showcase-pills {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 0.65rem;
        }

        .showcase-pill {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            padding: 0.45rem 0.9rem;
            border-radius: 9999px;
            background: rgba(255, 255, 255, 0.92);
            border: 1px solid rgba(46, 205, 123, 0.42);
            color: #06251c;
            font-size: 0.78rem;
            font-weight: 600;
            box-shadow: 0 4px 12px rgba(6, 37, 28, 0.06);
        }

        .showcase-pill svg {
            color: #10b981;
            flex-shrink: 0;
        }

        /* Dashboard Transition Overlay - Background Putih + PCB SVG Hijau */
        .login-transition-overlay {
            position: fixed;
            inset: 0;
            z-index: 99999;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #ffffff;
            overflow: hidden;
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
            transition: opacity 0.45s cubic-bezier(0.22, 1, 0.36, 1), visibility 0.45s ease;
        }

        .login-transition-overlay.active {
            opacity: 1;
            visibility: visible;
            pointer-events: all;
        }

        .lm-transition-svg {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
        }

        .transition-box {
            position: relative;
            z-index: 2;
            text-align: center;
            padding: 2.25rem 2.5rem;
            border-radius: 22px;
            background: rgba(255, 255, 255, 0.94);
            border: 1px solid rgba(46, 205, 123, 0.42);
            box-shadow: 0 20px 50px rgba(6, 37, 28, 0.14), 0 0 36px rgba(46, 205, 123, 0.15);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            transform: scale(0.92);
            transition: transform 0.5s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .login-transition-overlay.active .transition-box {
            transform: scale(1);
        }

        .transition-check {
            width: 64px;
            height: 64px;
            margin: 0 auto 1.1rem;
            border-radius: 50%;
            background: linear-gradient(135deg, #2ecd7b, #10b981);
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.65rem;
            box-shadow: 0 0 0 6px rgba(46, 205, 123, 0.18), 0 10px 26px rgba(46, 205, 123, 0.4);
            animation: popIn 0.4s cubic-bezier(0.22, 1, 0.36, 1) both;
        }

        @keyframes popIn {
            from { transform: scale(0.5); opacity: 0; }
            to { transform: scale(1); opacity: 1; }
        }

        .transition-title {
            font-size: 1.35rem;
            font-weight: 800;
            color: #06251c;
            letter-spacing: 0.02em;
            margin-bottom: 0.35rem;
        }

        .transition-subtitle {
            font-size: 0.9rem;
            color: #475569;
        }

        .transition-bar-track {
            width: 240px;
            height: 5px;
            border-radius: 9999px;
            background: rgba(46, 205, 123, 0.16);
            margin: 1.2rem auto 0;
            overflow: hidden;
        }

        .transition-bar-fill {
            width: 0%;
            height: 100%;
            background: linear-gradient(90deg, #2ecd7b, #10b981, #7dffb8);
            border-radius: 9999px;
            transition: width 0.7s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .login-transition-overlay.active .transition-bar-fill {
            width: 100%;
        }

        /* Toastr custom styling */
        #toast-container > div {
            border-radius: 12px !important;
            box-shadow: 0 12px 28px rgba(0, 0, 0, 0.45) !important;
            opacity: 0.96 !important;
            backdrop-filter: blur(8px);
        }

        /* Tombol Ganti Tema di Halaman Login */
        .login-theme-toggle {
            position: fixed;
            top: 18px;
            right: 18px;
            z-index: 20;
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            padding: 0.5rem 0.9rem;
            border-radius: 9999px;
            border: 1px solid rgba(46, 205, 123, 0.45);
            background: rgba(255, 255, 255, 0.92);
            color: #06251c;
            font-size: 0.78rem;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 6px 18px rgba(6, 37, 28, 0.12);
            backdrop-filter: blur(10px);
            transition: transform 0.2s ease, background 0.25s ease, color 0.25s ease, box-shadow 0.25s ease;
        }

        .login-theme-toggle:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 22px rgba(46, 205, 123, 0.25);
        }

        /* ====== DARK THEME (html.gss-dark) UNTUK HALAMAN LOGIN & TRANSISI ====== */
        html.gss-dark,
        html.gss-dark body {
            background: linear-gradient(135deg, var(--lm-bg-1) 0%, var(--lm-bg-2) 60%, var(--lm-bg-3) 100%) !important;
            color: var(--lm-text) !important;
        }

        html.gss-dark .login-theme-toggle {
            background: rgba(6, 37, 28, 0.85);
            color: #eafaf1;
            border-color: rgba(46, 205, 123, 0.5);
        }

        html.gss-dark .login-glass-card {
            background: rgba(6, 37, 28, 0.84);
            border-color: rgba(46, 205, 123, 0.42);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.65), 0 0 40px rgba(46, 205, 123, 0.14);
        }

        html.gss-dark .brand-badge {
            background: rgba(46, 205, 123, 0.14);
            color: var(--lm-mint);
        }

        html.gss-dark .login-title {
            color: #ffffff;
        }

        html.gss-dark .login-subtitle {
            color: #b6e8cf;
        }

        html.gss-dark .futuristic-label {
            color: #d1fae5;
        }

        html.gss-dark .futuristic-input {
            background: rgba(4, 24, 18, 0.82);
            border-color: rgba(46, 205, 123, 0.32);
            color: #ffffff;
        }

        html.gss-dark .futuristic-input::placeholder {
            color: #6ee7b7;
            opacity: 0.45;
        }

        html.gss-dark .futuristic-input:focus {
            background: rgba(4, 24, 18, 0.96);
            border-color: var(--lm-accent);
        }

        html.gss-dark .toggle-password-btn {
            color: #a7f3d0;
        }

        html.gss-dark .showcase-title {
            background: linear-gradient(135deg, #ffffff 0%, #9dffcb 60%, #2ecd7b 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        html.gss-dark .showcase-desc {
            color: #b6e8cf;
        }

        html.gss-dark .showcase-pill {
            background: rgba(6, 37, 28, 0.78);
            border-color: rgba(46, 205, 123, 0.4);
            color: #eafaf1;
        }

        html.gss-dark .login-transition-overlay {
            background: linear-gradient(135deg, var(--lm-bg-1) 0%, var(--lm-bg-2) 65%, var(--lm-bg-3) 100%);
        }

        html.gss-dark .transition-box {
            background: rgba(6, 37, 28, 0.86);
            border-color: rgba(46, 205, 123, 0.45);
            box-shadow: 0 25px 60px rgba(0, 0, 0, 0.55), 0 0 40px rgba(46, 205, 123, 0.18);
        }

        html.gss-dark .transition-title {
            color: #ffffff;
        }

        html.gss-dark .transition-subtitle {
            color: #b6e8cf;
        }

        html.gss-dark .swal2-popup {
            background: #0b1b26 !important;
            color: #e2e8f0 !important;
            border: 1px solid rgba(46, 205, 123, 0.3) !important;
        }

        html.gss-dark .swal2-title,
        html.gss-dark .swal2-title span {
            color: #f8fafc !important;
        }

        html.gss-dark .swal2-html-container p {
            color: #94a3b8 !important;
        }

        html.gss-dark .toko-card {
            background: #112230 !important;
            border-color: #1e3a4c !important;
        }

        html.gss-dark .toko-card div[style*="color: #0f172a"] {
            color: #f8fafc !important;
        }

        html.gss-dark .toko-card div[style*="color: #64748b"] {
            color: #94a3b8 !important;
        }

        /* Styling Tombol Bulat Close di Pojok Kanan Atas Modal */
        .custom-swal-close-btn {
            position: absolute !important;
            top: 16px !important;
            right: 16px !important;
            width: 34px !important;
            height: 34px !important;
            border-radius: 50% !important;
            background-color: #f1f5f9 !important;
            color: #64748b !important;
            font-size: 18px !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            transition: all 0.2s ease !important;
            border: 1px solid #e2e8f0 !important;
            outline: none !important;
            box-shadow: none !important;
        }

        .custom-swal-close-btn:hover {
            background-color: #ef4444 !important;
            color: #ffffff !important;
            border-color: #ef4444 !important;
            transform: rotate(90deg);
        }

        .loader {
            position: absolute;
            top: calc(50% - 32px);
            left: calc(50% - 32px);
            width: 64px;
            height: 64px;
            border-radius: 50%;
            perspective: 800px;
        }

        .inner {
            position: absolute;
            box-sizing: border-box;
            width: 100%;
            height: 100%;
            border-radius: 50%;
        }

        .inner.one { left: 0%; top: 0%; animation: rotate-one 1s linear infinite; border-bottom: 3px solid #1abc9c; }
        .inner.two { right: 0%; top: 0%; animation: rotate-two 1s linear infinite; border-right: 3px solid #1abc9c; }
        .inner.three { right: 0%; bottom: 0%; animation: rotate-three 1s linear infinite; border-top: 3px solid #1abc9c; }

        @keyframes rotate-one {
            0% { transform: rotateX(35deg) rotateY(-45deg) rotateZ(0deg); }
            100% { transform: rotateX(35deg) rotateY(-45deg) rotateZ(360deg); }
        }
        @keyframes rotate-two {
            0% { transform: rotateX(50deg) rotateY(10deg) rotateZ(0deg); }
            100% { transform: rotateX(50deg) rotateY(10deg) rotateZ(360deg); }
        }
        @keyframes rotate-three {
            0% { transform: rotateX(35deg) rotateY(55deg) rotateZ(0deg); }
            100% { transform: rotateX(35deg) rotateY(55deg) rotateZ(360deg); }
        }
    </style>
</head>

<body>
    <button type="button" id="loginThemeToggleBtn" class="login-theme-toggle" onclick="toggleLoginTheme()"
        aria-label="Ganti Tema Terang atau Gelap">
        <span id="loginThemeIcon" aria-hidden="true"></span>
        <span id="loginThemeLabel">Tema: Terang</span>
    </button>

    <div class="ambient-orb orb-1"></div>
    <div class="ambient-orb orb-2"></div>

    {{-- Background SVG animasi seragam dengan Header & Footer (jalur PCB + sparepart & aksesoris HP) --}}
    <div class="lm-login-bg" aria-hidden="true">
        <svg class="lm-login-svg" viewBox="0 0 1600 900" preserveAspectRatio="xMidYMid slice" focusable="false"
            xmlns="http://www.w3.org/2000/svg">
            <defs>
                <linearGradient id="lmLoginSweep" x1="0" x2="1" y1="0" y2="0">
                    <stop offset="0" stop-color="#fff" stop-opacity="0" />
                    <stop offset=".5" stop-color="#9dffcb" stop-opacity=".14" />
                    <stop offset="1" stop-color="#fff" stop-opacity="0" />
                </linearGradient>
                <clipPath id="lmLoginPhoneClip"><rect width="32" height="54" rx="6" /></clipPath>
            </defs>

            <!-- Jalur PCB (statis) -->
            <g fill="none" stroke="rgba(46,205,123,.28)" stroke-width="1.8" stroke-linejoin="round">
                <path pathLength="1000" d="M0 120H260L300 80H620L660 120H980L1020 80H1380L1420 120H1600" />
                <path pathLength="1000" d="M0 280H190L230 320H540L580 280H920L960 320H1260L1300 280H1600" />
                <path pathLength="1000" d="M0 540H320L360 500H720L760 540H1140L1180 500H1440L1480 540H1600" />
                <path pathLength="1000" d="M0 780H240L280 740H640L680 780H1040L1080 740H1380L1420 780H1600" />
            </g>

            <!-- Pulsa data mengalir di jalur PCB -->
            <g fill="none" stroke="#2ecd7b" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" opacity=".9">
                <path class="lm-flow" style="--d:7s" pathLength="1000"
                    d="M0 120H260L300 80H620L660 120H980L1020 80H1380L1420 120H1600" />
                <path class="lm-flow" style="--d:9s;--dl:-3s" pathLength="1000"
                    d="M0 280H190L230 320H540L580 280H920L960 320H1260L1300 280H1600" />
                <path class="lm-flow" style="--d:8s;--dl:-5s" pathLength="1000"
                    d="M0 540H320L360 500H720L760 540H1140L1180 500H1440L1480 540H1600" />
                <path class="lm-flow" style="--d:6.5s;--dl:-2s" pathLength="1000"
                    d="M0 780H240L280 740H640L680 780H1040L1080 740H1380L1420 780H1600" />
            </g>

            <!-- Ikon sparepart & aksesoris -->
            <g fill="none" stroke="rgba(16,185,129,.48)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <!-- HP + kilau tempered glass -->
                <g transform="translate(120 165)">
                    <g class="lm-anim lm-float" style="--d:7s">
                        <rect width="32" height="54" rx="6" />
                        <line x1="11" y1="6" x2="21" y2="6" />
                        <g clip-path="url(#lmLoginPhoneClip)">
                            <rect class="lm-shine" x="-6" y="-4" width="14" height="66" fill="#9dffcb"
                                stroke="none" opacity=".35" transform="rotate(20 16 27)" />
                        </g>
                    </g>
                </g>

                <!-- Kartu SIM -->
                <g transform="translate(760 130)">
                    <g class="lm-anim lm-float" style="--d:8s;--dl:-2s">
                        <path d="M0 0H24L34 10V44H0Z" />
                        <rect x="8" y="16" width="18" height="16" rx="2" />
                        <path d="M8 24h18M17 16v16" />
                    </g>
                </g>

                <!-- Chip IC -->
                <g transform="translate(1390 155)">
                    <g class="lm-anim lm-float" style="--d:9s;--dl:-4s">
                        <rect x="10" y="10" width="32" height="32" rx="5" />
                        <rect x="18" y="18" width="16" height="16" />
                        <g class="lm-pulse" style="--dl:0s">
                            <path d="M18 0v10M26 0v10M34 0v10M18 42v10M26 42v10M34 42v10" />
                        </g>
                        <g class="lm-pulse" style="--dl:1.2s">
                            <path d="M0 18h10M0 26h10M0 34h10M42 18h10M42 26h10M42 34h10" />
                        </g>
                    </g>
                </g>

                <!-- Baterai mengisi daya -->
                <g transform="translate(80 650)">
                    <g class="lm-anim lm-float" style="--d:7.5s;--dl:-1s">
                        <rect x="0" y="0" width="52" height="28" rx="5" />
                        <rect x="52" y="8" width="6" height="12" rx="2" />
                        <rect class="lm-charge" x="4" y="4" width="44" height="20" rx="2" fill="#2ecd7b"
                            stroke="none" opacity=".55" />
                        <path d="M28 5l-8 10h9l-7 9" stroke="#06251c" />
                    </g>
                </g>

                <!-- Gear servis -->
                <g transform="translate(520 680)">
                    <g class="lm-anim lm-spin" style="--d:16s">
                        <circle cx="24" cy="24" r="17" stroke-width="8" stroke-dasharray="6.5 6.5" />
                        <circle cx="24" cy="24" r="12" />
                        <circle cx="24" cy="24" r="4" />
                    </g>
                </g>

                <!-- Earphone -->
                <g transform="translate(960 665)">
                    <g class="lm-anim lm-float" style="--d:6.5s;--dl:-3s">
                        <path d="M6 40V26a18 18 0 0 1 36 0v14" />
                        <rect x="1" y="32" width="11" height="18" rx="4" />
                        <rect x="36" y="32" width="11" height="18" rx="4" />
                    </g>
                </g>

                <!-- Baut + obeng -->
                <g transform="translate(1420 630)">
                    <g class="lm-anim lm-spin-rev" style="--d:10s">
                        <circle cx="22" cy="22" r="18" />
                        <path d="M11 11l22 22M33 11L11 33" />
                    </g>
                </g>

                <!-- Kabel + colokan USB -->
                <g transform="translate(1160 400)">
                    <g class="lm-anim lm-float" style="--d:8.5s;--dl:-5s">
                        <path d="M0 24c12-18 24 18 36 0s16-12 26-5" />
                        <rect x="62" y="12" width="30" height="14" rx="3" />
                        <path d="M69 19h16" />
                    </g>
                </g>

                <!-- Sinyal / Bluetooth -->
                <g transform="translate(1480 390)">
                    <g class="lm-pulse" style="--dl:0s"><path d="M6 34a26 26 0 0 1 32 0" /></g>
                    <g class="lm-pulse" style="--dl:.4s"><path d="M13 41a15 15 0 0 1 18 0" /></g>
                    <g class="lm-pulse" style="--dl:.8s"><circle cx="22" cy="48" r="3" fill="#7dffb8" /></g>
                </g>
            </g>

            <!-- Kilau yang menyapu layar -->
            <rect class="lm-sweep" x="0" y="-20" width="380" height="940" fill="url(#lmLoginSweep)"
                transform="skewX(-20)" />
        </svg>
    </div>

    <div id="preloaderLoadingPage">
        <div class="sk-three-bounce">
            <div class="centerpreloader">
                <div class="loader">
                    <div class="inner one"></div>
                    <div class="inner two"></div>
                    <div class="inner three"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Overlay Animasi Perpindahan ke Dashboard (Background Putih + PCB Hijau) -->
    <div id="login-transition-overlay" class="login-transition-overlay" aria-hidden="true">
        <svg class="lm-transition-svg" viewBox="0 0 1600 900" preserveAspectRatio="xMidYMid slice" focusable="false"
            xmlns="http://www.w3.org/2000/svg">
            <g fill="none" stroke="rgba(46,205,123,.28)" stroke-width="2" stroke-linejoin="round">
                <path pathLength="1000" d="M0 160H320L360 120H780L820 160H1220L1260 120H1600" />
                <path pathLength="1000" d="M0 450H420L460 410H1140L1180 450H1600" />
                <path pathLength="1000" d="M0 740H300L340 700H860L900 740H1280L1320 700H1600" />
            </g>
            <g fill="none" stroke="#2ecd7b" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" opacity=".95">
                <path class="lm-flow-fast" style="--d:2.4s" pathLength="1000"
                    d="M0 160H320L360 120H780L820 160H1220L1260 120H1600" />
                <path class="lm-flow-fast" style="--d:2.1s;--dl:-0.8s" pathLength="1000"
                    d="M0 450H420L460 410H1140L1180 450H1600" />
                <path class="lm-flow-fast" style="--d:2.6s;--dl:-1.4s" pathLength="1000"
                    d="M0 740H300L340 700H860L900 740H1280L1320 700H1600" />
            </g>
            <g fill="none" stroke="rgba(16,185,129,.48)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <g transform="translate(220 230)">
                    <g class="lm-anim lm-spin" style="--d:10s">
                        <circle cx="22" cy="22" r="16" stroke-width="7" stroke-dasharray="6 6" />
                        <circle cx="22" cy="22" r="10" />
                    </g>
                </g>
                <g transform="translate(1320 220)">
                    <g class="lm-anim lm-float" style="--d:4s">
                        <rect x="0" y="0" width="46" height="24" rx="4" />
                        <rect x="46" y="7" width="5" height="10" rx="1.5" />
                        <rect class="lm-charge" x="4" y="4" width="38" height="16" rx="2" fill="#2ecd7b" stroke="none" opacity=".7" />
                    </g>
                </g>
                <g transform="translate(260 580)">
                    <g class="lm-anim lm-float" style="--d:4.5s">
                        <rect width="26" height="44" rx="5" />
                        <line x1="9" y1="5" x2="17" y2="5" />
                    </g>
                </g>
                <g transform="translate(1280 580)">
                    <g class="lm-anim lm-spin-rev" style="--d:8s">
                        <circle cx="18" cy="18" r="15" />
                        <path d="M9 9l18 18M27 9L9 27" />
                    </g>
                </g>
            </g>
        </svg>
        <div class="transition-box">
            <div class="transition-check" aria-hidden="true">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="20 6 9 17 4 12"></polyline>
                </svg>
            </div>
            <div class="transition-title">Login Berhasil</div>
            <div class="transition-subtitle">Mengalihkan ke Dashboard...</div>
            <div class="transition-bar-track">
                <div class="transition-bar-fill"></div>
            </div>
        </div>
    </div>

    <main class="login-shell" id="login-shell">
        <div class="login-wrapper">
            <!-- Left: Futuristic Login Card -->
            <div class="login-glass-card">
                <header class="text-center mb-6">
                    <div class="brand-badge">
                        <span class="brand-badge-dot"></span>
                        <span>System Access</span>
                    </div>
                    <h1 class="login-title">MASUK KE APLIKASI</h1>
                    <p class="login-subtitle">Silakan masukkan kredensial akun Anda untuk melanjutkan</p>

                    <div id="error-message"
                        class="hidden mt-4 p-3 rounded-lg text-sm font-medium text-left"
                        style="background: #fef2f2; border: 1px solid #fecaca; color: #b91c1c;">
                    </div>

                    @if ($errors->any())
                        <div class="mt-4 p-3 rounded-lg text-sm font-medium text-left"
                            style="background: #fef2f2; border: 1px solid #fecaca; color: #b91c1c;">
                            @foreach ($errors->all() as $error)
                                <p class="mb-0">{{ $error }}</p>
                            @endforeach
                        </div>
                    @endif
                </header>

                <form id="login-form" novalidate>
                    <div class="futuristic-field">
                        <label for="username" class="futuristic-label">Username</label>
                        <div class="futuristic-input-wrap">
                            <span class="futuristic-input-icon" aria-hidden="true">
                                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                    <circle cx="12" cy="7" r="4"></circle>
                                </svg>
                            </span>
                            <input type="text" id="username" name="username" autocomplete="username"
                                class="futuristic-input" placeholder="Masukkan username" />
                        </div>
                    </div>

                    <div class="futuristic-field">
                        <label for="password" class="futuristic-label">Kata Sandi</label>
                        <div class="futuristic-input-wrap">
                            <span class="futuristic-input-icon" aria-hidden="true">
                                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                                    <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                                </svg>
                            </span>
                            <input type="password" id="password" name="password" autocomplete="current-password"
                                class="futuristic-input" placeholder="Masukkan kata sandi" />
                            <button type="button" id="togglePassword" class="toggle-password-btn"
                                aria-label="Tampilkan atau sembunyikan kata sandi">
                                <svg id="eyeIcon" width="20" height="18" viewBox="0 0 22 20" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path d="M2 1L20 19" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                    <path
                                        d="M9.58445 8.58704C9.20917 8.96205 8.99823 9.47079 8.99805 10.0013C8.99786 10.5319 9.20844 11.0408 9.58345 11.416C9.95847 11.7913 10.4672 12.0023 10.9977 12.0024C11.5283 12.0026 12.0372 11.7921 12.4125 11.417"
                                        stroke="currentColor" stroke-width="1.6" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                    <path
                                        d="M8.363 3.36506C9.22042 3.11978 10.1082 2.9969 11 3.00006C15 3.00006 18.333 5.33306 21 10.0001C20.222 11.3611 19.388 12.5241 18.497 13.4881M16.357 15.3491C14.726 16.4491 12.942 17.0001 11 17.0001C7 17.0001 3.667 14.6671 1 10.0001C2.369 7.60506 3.913 5.82506 5.632 4.65906"
                                        stroke="currentColor" stroke-width="1.6" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <button type="submit" id="btn-login" class="btn-futuristic-login">
                        <span class="btn-label">Masuk</span>
                        <span class="btn-arrow-icon" aria-hidden="true">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="5" y1="12" x2="19" y2="12"></line>
                                <polyline points="12 5 19 12 12 19"></polyline>
                            </svg>
                        </span>
                    </button>
                </form>

                <p class="text-center text-xs mt-6" style="color: #64748b;">
                    &copy; {{ now()->year }} &bull; All Rights Reserved
                </p>
            </div>

            <!-- Right: Futuristic Feature Showcase (visible on desktop) -->
            <div class="showcase-panel">
                <div class="showcase-visual">
                    <img src="{{ asset('images/shapes/login.svg') }}?v={{ filemtime(public_path('images/shapes/login.svg')) }}" alt="Ilustrasi Aplikasi" />
                </div>
                <h2 class="showcase-title">
                    Transaksi, Pengiriman &amp; Penjualan
                </h2>
                <p class="showcase-desc">
                    Platform terintegrasi untuk mencatat transaksi, memantau pengiriman dan penjualan secara real-time,
                    serta menyajikan laporan pendapatan yang akurat.
                </p>
                <div class="showcase-pills">
                    <span class="showcase-pill">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"></polygon></svg>
                        Cepat &amp; Real-time
                    </span>
                    <span class="showcase-pill">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
                        Akses Aman
                    </span>
                    <span class="showcase-pill">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="23 6 13.5 15.5 8.5 10.5 1 18"></polyline><polyline points="17 6 23 6 23 12"></polyline></svg>
                        Laporan Terperinci
                    </span>
                </div>
            </div>
        </div>
    </main>

    <!-- Scripts -->
    <script src="{{ asset('js/jquery.js') }}"></script>
    <script src="{{ asset('js/login/aos.js') }}"></script>
    <script src="{{ asset('js/login/slick.min.js') }}"></script>
    <script src="{{ asset('js/toastr.min.js') }}"></script>
    <script>
        if (typeof AOS !== 'undefined') {
            AOS.init();
        }
        if (typeof toastr !== 'undefined') {
            toastr.options = {
                closeButton: true,
                progressBar: true,
                newestOnTop: true,
                preventDuplicates: true,
                positionClass: 'toast-top-right',
                timeOut: 4000,
                extendedTimeOut: 1500
            };
        }
    </script>
    <script src="{{ asset('js/sweetalert2.js') }}"></script>
    <script src="{{ asset('js/axios.js') }}"></script>
    <script src="{{ asset('js/restAPI.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        function syncLoginThemeUI() {
            const isDark = document.documentElement.classList.contains('gss-dark');
            const iconEl = document.getElementById('loginThemeIcon');
            const labelEl = document.getElementById('loginThemeLabel');

            if (iconEl) {
                iconEl.innerHTML = isDark
                    ? '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#facc15" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="5"></circle><line x1="12" y1="1" x2="12" y2="3"></line><line x1="12" y1="21" x2="12" y2="23"></line><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"></line><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"></line><line x1="1" y1="12" x2="3" y2="12"></line><line x1="21" y1="12" x2="23" y2="12"></line><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"></line><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"></line></svg>'
                    : '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#0b3d2e" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path></svg>';
            }
            if (labelEl) {
                labelEl.textContent = isDark ? 'Tema: Gelap' : 'Tema: Terang';
            }
        }

        function toggleLoginTheme() {
            const isDark = document.documentElement.classList.toggle('gss-dark');
            localStorage.setItem('gss_theme', isDark ? 'dark' : 'light');
            syncLoginThemeUI();
        }

        document.addEventListener('DOMContentLoaded', syncLoginThemeUI);

        const passwordInput = document.getElementById('password');
        const togglePasswordButton = document.getElementById('togglePassword');
        const eyeIcon = document.getElementById('eyeIcon');

        togglePasswordButton.addEventListener('click', () => {
            const isPassword = passwordInput.getAttribute('type') === 'password';
            passwordInput.setAttribute('type', isPassword ? 'text' : 'password');

            if (isPassword) {
                eyeIcon.innerHTML = `<path
                    d="M8.363 3.36506C9.22042 3.11978 10.1082 2.9969 11 3.00006C15 3.00006 18.333 5.33306 21 10.0001C20.222 11.3611 19.388 12.5241 18.497 13.4881M16.357 15.3491C14.726 16.4491 12.942 17.0001 11 17.0001C7 17.0001 3.667 14.6671 1 10.0001C2.369 7.60506 3.913 5.82506 5.632 4.65906"
                    stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" />`;
            } else {
                eyeIcon.innerHTML = `<path d="M2 1L20 19" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" />
                    <path d="M9.58445 8.58704C9.20917 8.96205 8.99823 9.47079 8.99805 10.0013C8.99786 10.5319 9.20844 11.0408 9.58345 11.416C9.95847 11.7913 10.4672 12.0023 10.9977 12.0024C11.5283 12.0026 12.0372 11.7921 12.4125 11.417"
                        stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" />
                    <path d="M8.363 3.36506C9.22042 3.11978 10.1082 2.9969 11 3.00006C15 3.00006 18.333 5.33306 21 10.0001C20.222 11.3611 19.388 12.5241 18.497 13.4881M16.357 15.3491C14.726 16.4491 12.942 17.0001 11 17.0001C7 17.0001 3.667 14.6671 1 10.0001C2.369 7.60506 3.913 5.82506 5.632 4.65906"
                        stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" />`;
            }
        });

        function loadingPage(show) {
            const preloader = document.getElementById('preloaderLoadingPage');
            if (!preloader) return;
            preloader.style.display = show ? '' : 'none';
        }

        function notificationAlert(type, title, message) {
            if (typeof toastr !== 'undefined' && typeof toastr[type] === 'function') {
                toastr[type](message, title);
                return;
            }
            swal(title, message, type);
        }

        let errorTimeout = null;
        let isSubmitting = false;
        let loginAudioCtx = null;

        function getLoginAudioContext() {
            if (!loginAudioCtx) {
                const Ctx = window.AudioContext || window.webkitAudioContext;
                if (Ctx) {
                    loginAudioCtx = new Ctx();
                }
            }
            if (loginAudioCtx && loginAudioCtx.state === 'suspended') {
                loginAudioCtx.resume().catch(() => {});
            }
            return loginAudioCtx;
        }

        function playLoginTone(ctx, freq, startOffset, duration, type = 'sine', peakGain = 0.16, slideToFreq = null) {
            const now = ctx.currentTime + startOffset;
            const osc = ctx.createOscillator();
            const gain = ctx.createGain();

            osc.type = type;
            osc.frequency.setValueAtTime(freq, now);
            if (slideToFreq) {
                osc.frequency.exponentialRampToValueAtTime(slideToFreq, now + duration);
            }

            gain.gain.setValueAtTime(0.0001, now);
            gain.gain.exponentialRampToValueAtTime(peakGain, now + 0.015);
            gain.gain.exponentialRampToValueAtTime(0.0001, now + duration);

            osc.connect(gain);
            gain.connect(ctx.destination);

            osc.start(now);
            osc.stop(now + duration + 0.02);
        }

        function playLoginSound(kind) {
            if (localStorage.getItem('gss_sound_enabled') === 'false') return;
            const ctx = getLoginAudioContext();
            if (!ctx) return;

            if (kind === 'success') {
                // Suara khas berhasil login: cyber-unlock arpeggio naik yang cerah & harmonis
                playLoginTone(ctx, 523.25, 0.00, 0.14, 'triangle', 0.16); // C5
                playLoginTone(ctx, 659.25, 0.08, 0.16, 'triangle', 0.17); // E5
                playLoginTone(ctx, 783.99, 0.16, 0.18, 'triangle', 0.18); // G5
                playLoginTone(ctx, 1046.50, 0.24, 0.42, 'sine', 0.20);    // C6
                playLoginTone(ctx, 1567.98, 0.26, 0.34, 'sine', 0.08);    // G6 shimmer
            } else if (kind === 'error') {
                // Suara khas gagal login: nada peringatan turun 2-ketukan yang tegas
                playLoginTone(ctx, 311.13, 0.00, 0.14, 'sawtooth', 0.11, 277.18); // Eb4 -> C#4
                playLoginTone(ctx, 220.00, 0.16, 0.26, 'sawtooth', 0.13, 174.61); // A3 -> F3
                playLoginTone(ctx, 196.00, 0.16, 0.26, 'triangle', 0.10, 164.81);
            }
        }

        function setLoginButtonLoading(loading) {
            const $btn = $('#btn-login');
            if (loading) {
                $btn.prop('disabled', true)
                    .addClass('is-loading')
                    .attr('aria-busy', 'true')
                    .html('<span class="btn-cyber-spinner" aria-hidden="true"></span><span>Memproses...</span>');
            } else {
                $btn.prop('disabled', false)
                    .removeClass('is-loading')
                    .removeAttr('aria-busy')
                    .html('<span class="btn-label">Masuk</span><span class="btn-arrow-icon" aria-hidden="true"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg></span>');
            }
        }

        function showLoginError(msg) {
            playLoginSound('error');

            if (typeof toastr !== 'undefined') {
                toastr.error(msg, 'Login Gagal');
            }

            const $errBox = $('#error-message');
            if (errorTimeout) {
                clearTimeout(errorTimeout);
            }
            $errBox.html(msg).removeClass('hidden').stop(true, true).fadeIn(200);

            errorTimeout = setTimeout(function() {
                $errBox.fadeOut(300, function() {
                    $(this).addClass('hidden').html('');
                });
            }, 4000);
        }

        function navigateToDashboardWithTransition(targetUrl) {
            playLoginSound('success');

            const shell = document.getElementById('login-shell');
            const overlay = document.getElementById('login-transition-overlay');

            if (typeof loadingPage === 'function') {
                loadingPage(false);
            }
            if (shell) {
                shell.classList.add('page-leaving');
            }
            if (overlay) {
                overlay.classList.add('active');
                overlay.setAttribute('aria-hidden', 'false');
            }

            setTimeout(function() {
                window.location.href = targetUrl || '/dashboard';
            }, 750);
        }

        function updateCsrfToken(newToken) {
            if (!newToken) return;
            $('meta[name="csrf-token"]').attr('content', newToken);
            $('input[name="_token"]').val(newToken);
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': newToken,
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });
        }

        function resetFormLogin() {
            $('#password').val('');
            $('#username, #password').prop('disabled', false);
            setLoginButtonLoading(false);
            $('#password').focus();
        }

        // --- GEOLOCATION HELPER ---
        window.loginCoordinates = {
            latitude: null,
            longitude: null
        };

        function fetchGeolocation(timeoutMs = 5000) {
            return new Promise((resolve) => {
                if (window.loginCoordinates.latitude !== null && window.loginCoordinates.longitude !== null) {
                    resolve({ ...window.loginCoordinates, errorCode: null });
                    return;
                }
                if (!navigator.geolocation) {
                    resolve({ latitude: null, longitude: null, errorCode: 'UNSUPPORTED' });
                    return;
                }
                navigator.geolocation.getCurrentPosition(
                    (position) => {
                        window.loginCoordinates = {
                            latitude: position.coords.latitude,
                            longitude: position.coords.longitude
                        };
                        resolve({ ...window.loginCoordinates, errorCode: null });
                    },
                    (err) => {
                        resolve({
                            latitude: null,
                            longitude: null,
                            errorCode: err ? err.code : 'UNKNOWN'
                        });
                    },
                    {
                        enableHighAccuracy: false,
                        timeout: timeoutMs,
                        maximumAge: 60000
                    }
                );
            });
        }

        fetchGeolocation(5000);

        // --- 1. FUNCTION SUBMIT LOGIN ---
        window.submitLogin = async function() {
            if (isSubmitting) return;
            getLoginAudioContext();

            const username = ($('#username').val() || '').trim();
            const password = $('#password').val() || '';
            const csrfToken = $('meta[name="csrf-token"]').attr('content');

            if (!username || !password) {
                showLoginError('Username dan Password wajib diisi.');
                return;
            }

            isSubmitting = true;
            setLoginButtonLoading(true);

            const coords = await fetchGeolocation(5000);

            if (coords.latitude === null || coords.longitude === null) {
                isSubmitting = false;
                setLoginButtonLoading(false);

                let geoMsg = 'Akses lokasi (Geolocation) wajib diaktifkan untuk login. Silakan izinkan akses lokasi pada browser Anda lalu coba lagi.';
                if (coords.errorCode === 'UNSUPPORTED') {
                    geoMsg = 'Browser Anda tidak mendukung Geolocation. Gunakan browser modern dan aktifkan akses lokasi untuk login.';
                } else if (coords.errorCode === 2) {
                    geoMsg = 'Lokasi tidak tersedia. Pastikan GPS / layanan lokasi perangkat Anda aktif lalu coba lagi.';
                } else if (coords.errorCode === 3) {
                    geoMsg = 'Gagal mendapatkan lokasi (timeout). Pastikan izin lokasi aktif dan sinyal baik lalu coba lagi.';
                }

                showLoginError(geoMsg);
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'error',
                        title: 'Geolocation Wajib Aktif',
                        text: geoMsg,
                        confirmButtonText: 'Mengerti',
                        confirmButtonColor: '#2563eb',
                        didOpen: (popup) => {
                            const btn = popup.querySelector('.swal2-confirm');
                            if (btn) {
                                btn.style.backgroundColor = '#2563eb';
                                btn.style.color = '#ffffff';
                                btn.style.border = 'none';
                                btn.style.borderRadius = '8px';
                                btn.style.padding = '10px 24px';
                                btn.style.fontWeight = '600';
                                btn.style.cursor = 'pointer';
                            }
                        }
                    });
                }
                return;
            }

            $.ajax({
                url: '{{ route('post_login') }}',
                type: 'POST',
                data: {
                    _token: csrfToken,
                    username: username,
                    password: password,
                    latitude: coords.latitude,
                    longitude: coords.longitude
                },
                success: function(response) {
                    if (response.new_csrf_token) {
                        updateCsrfToken(response.new_csrf_token);
                    }

                    if (response.status_code === 300 || response.error === true) {
                        isSubmitting = false;
                        showLoginError(response.message || 'Username atau password salah.');
                        resetFormLogin();
                        return;
                    }

                    if (response.data && response.data.show_toko_selection) {
                        isSubmitting = false;
                        setLoginButtonLoading(false);
                        showTokoModal(response.data.daftar_toko, response.data.route_redirect);
                    } else if (response.data && response.data.route_redirect) {
                        navigateToDashboardWithTransition(response.data.route_redirect);
                    } else {
                        navigateToDashboardWithTransition('{{ route('dashboard.index') }}');
                    }
                },
                error: function(xhr) {
                    isSubmitting = false;
                    const res = xhr.responseJSON;
                    const message = res?.message || 'Username atau password salah.';

                    showLoginError(message);

                    if (res && res.new_csrf_token) {
                        updateCsrfToken(res.new_csrf_token);
                    }

                    resetFormLogin();
                }
            });
        };

        $('#login-form').on('submit', function(e) {
            e.preventDefault();
            submitLogin();
        });

        // --- 2. FUNCTION SHOW TOKO MODAL ---
        window.showTokoModal = async function(daftarToko, defaultRedirect) {
            let cardsHtml = `
                <div class="toko-card" data-id="ALL" onclick="selectTokoCard(this, '${defaultRedirect}')" style="
                    border: 1px solid #e2e8f0;
                    border-radius: 14px;
                    padding: 14px 16px;
                    cursor: pointer;
                    transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
                    background: #ffffff;
                    display: flex;
                    align-items: center;
                    gap: 14px;
                    box-shadow: 0 2px 4px rgba(0,0,0,0.02);
                " onmouseover="this.style.borderColor='#2563eb'; this.style.transform='translateY(-3px)'; this.style.boxShadow='0 10px 15px -3px rgba(37,99,235,0.1)'"
                   onmouseout="this.style.borderColor='#e2e8f0'; this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 4px rgba(0,0,0,0.02)'">

                    <div style="
                        background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
                        color: #ffffff;
                        border-radius: 50%;
                        width: 44px;
                        height: 44px;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        font-weight: 700;
                        font-size: 18px;
                        flex-shrink: 0;
                        box-shadow: 0 4px 6px -1px rgba(59, 130, 246, 0.3);
                    ">
                        🌟
                    </div>

                    <div style="text-align: left; min-width: 0; flex: 1;">
                        <div style="font-weight: 700; color: #0f172a; font-size: 14px; line-height: 1.2;">SEMUA TOKO</div>
                        <div style="font-size: 12px; color: #64748b; margin-top: 3px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                            Akses seluruh toko
                        </div>
                    </div>
                </div>
            `;

            if (Array.isArray(daftarToko)) {
                daftarToko.forEach(toko => {
                    let label = '';
                    let bgColor = '';
                    let textColor = '#ffffff';

                    if (toko.parent_id === null || toko.parent_id === undefined) {
                        label = 'Gudang';
                        bgColor = '#ffc107';
                        textColor = '#000000';
                    } else if (toko.mitra) {
                        label = 'Mitra';
                        bgColor = '#dc3545';
                    } else {
                        label = 'Cabang';
                        bgColor = '#0d6efd';
                    }

                    let labelToko = label ?
                        `<sup><span style="background-color: ${bgColor}; color: ${textColor}; padding: 1px 4px; font-size: 9px; font-weight: 600; border-radius: 3px; line-height: 1; display: inline-block;">${label}</span></sup>` :
                        '';
                    let namaToko = toko.nama || toko.nama_toko || 'Toko ' + toko.id;
                    let alamatToko = toko.alamat ? toko.alamat : 'Alamat tidak tersedia';
                    let singkatanToko = toko.singkatan ? toko.singkatan.trim() : (namaToko.charAt(0) || toko.id);

                    let fontSize = '15px';
                    if (singkatanToko.length === 3) fontSize = '12px';
                    else if (singkatanToko.length === 4) fontSize = '10px';
                    else if (singkatanToko.length > 4) fontSize = '9px';

                    cardsHtml += `
                        <div class="toko-card" data-id="${toko.id}" onclick="selectTokoCard(this, '${defaultRedirect}')" style="
                            border: 1px solid #e2e8f0;
                            border-radius: 14px;
                            padding: 14px 16px;
                            cursor: pointer;
                            transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
                            background: #ffffff;
                            display: flex;
                            align-items: center;
                            gap: 14px;
                            box-shadow: 0 2px 4px rgba(0,0,0,0.02);
                        " onmouseover="this.style.borderColor='#2563eb'; this.style.transform='translateY(-3px)'; this.style.boxShadow='0 10px 15px -3px rgba(37,99,235,0.1)'"
                           onmouseout="this.style.borderColor='#e2e8f0'; this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 4px rgba(0,0,0,0.02)'">

                            <div style="
                                background: #f1f5f9;
                                color: #1e293b;
                                border-radius: 50%;
                                width: 44px;
                                height: 44px;
                                display: flex;
                                align-items: center;
                                justify-content: center;
                                font-weight: 700;
                                font-size: ${fontSize};
                                letter-spacing: -0.5px;
                                flex-shrink: 0;
                                border: 1px solid #cbd5e1;
                                text-transform: uppercase;
                                overflow: hidden;
                                padding: 2px;
                            ">
                                ${singkatanToko}
                            </div>

                            <div style="text-align: left; min-width: 0; flex: 1;">
                                <div style="font-weight: 700; color: #0f172a; font-size: 14px; line-height: 1.2; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" title="${namaToko}">
                                    ${labelToko} ${namaToko}
                                </div>
                                <div style="font-size: 12px; color: #64748b; margin-top: 3px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" title="${alamatToko}">
                                    ${alamatToko}
                                </div>
                            </div>
                        </div>
                    `;
                });
            }

            Swal.fire({
                title: '<span style="font-size: 22px; font-weight: 800; color: #0f172a;">Pilih Toko</span>',
                html: `
                    <p style="font-size: 13px; color: #64748b; margin-bottom: 20px;">
                        Klik salah satu toko di bawah ini untuk melanjutkan ke dashboard:
                    </p>
                    <div id="toko-grid-container" style="
                        display: grid;
                        grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
                        gap: 14px;
                        max-height: 380px;
                        overflow-y: auto;
                        padding: 4px;
                    ">
                        ${cardsHtml}
                    </div>
                `,
                showConfirmButton: false,
                showCancelButton: false,
                showCloseButton: true,
                allowOutsideClick: false,
                allowEscapeKey: false,
                width: '680px',
                padding: '1.75rem',
                customClass: {
                    closeButton: 'custom-swal-close-btn'
                }
            }).then(async (result) => {
                if (result.dismiss === Swal.DismissReason.close) {
                    loadingPage(true);

                    try {
                        let response = await renderAPI('POST', '{{ route('post_cancel_login') }}', {});
                        if (response && response.data.new_csrf_token) {
                            $('meta[name="csrf-token"]').attr('content', response.data.new_csrf_token);
                            $('input[name="_token"]').val(response.data.new_csrf_token);
                        }
                    } catch (err) {
                        console.error("Gagal melakukan cancel login:", err);
                    } finally {
                        loadingPage(false);
                        resetFormLogin();
                        notificationAlert('info', 'Info',
                            'Login dibatalkan. Silakan masukkan kembali data login.');
                    }
                }
            });
        };

        // --- 3. FUNCTION SELECT TOKO CARD ---
        window.selectTokoCard = async function(element, redirectUrl) {
            let tokoId = $(element).attr('data-id') || $(element).data('id');
            let currentToken = $('meta[name="csrf-token"]').attr('content');

            if (typeof loadingPage === 'function') loadingPage(true);

            try {
                let response = await $.ajax({
                    url: '{{ route('post_select_toko') }}',
                    type: 'POST',
                    contentType: 'application/json',
                    dataType: 'json',
                    headers: {
                        'X-CSRF-TOKEN': currentToken,
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    xhrFields: {
                        withCredentials: true
                    },
                    data: JSON.stringify({
                        _token: currentToken,
                        toko_id: tokoId
                    })
                });

                if (response.status_code === 200 || response.error === false) {
                    Swal.close();
                    navigateToDashboardWithTransition(response.route_redirect || redirectUrl || '/dashboard');
                } else {
                    if (typeof toastr !== 'undefined') {
                        toastr.error(response.message || 'Gagal memilih toko.', 'Gagal');
                    }
                    Swal.fire('Gagal', response.message || 'Gagal memilih toko.', 'error');
                }
            } catch (xhr) {
                console.error("Error Select Toko:", xhr);
                const errMsg = xhr.responseJSON?.message || 'Terjadi kesalahan CSRF / Session.';
                if (typeof toastr !== 'undefined') {
                    toastr.error(errMsg, 'Error');
                }
                Swal.fire('Error', errMsg, 'error');
            } finally {
                if (typeof loadingPage === 'function') loadingPage(false);
            }
        };
    </script>
    <script>
        document.addEventListener("mousemove", function(e) {
            const bubbles = document.querySelectorAll(".bubbles span");
            const moveX = (e.clientX / window.innerWidth - 0.5) * 20;
            const moveY = (e.clientY / window.innerHeight - 0.5) * 20;

            bubbles.forEach((bubble, index) => {
                let speed = (index + 1) * 0.05;
                bubble.style.transform = `translate(${moveX * speed}px, ${moveY * speed}px)`;
            });
        });
    </script>
</body>

</html>
