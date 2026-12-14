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
            --futuristic-bg-1: #04151f;
            --futuristic-bg-2: #072822;
            --futuristic-bg-3: #0a1930;
            --futuristic-accent: #2ecd7b;
            --futuristic-cyan: #06b6d4;
            --futuristic-blue: #3b82f6;
            --futuristic-border: rgba(56, 189, 248, 0.22);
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
            background: radial-gradient(circle at 15% 20%, rgba(16, 185, 129, 0.16) 0%, transparent 45%),
                radial-gradient(circle at 85% 15%, rgba(59, 130, 246, 0.22) 0%, transparent 48%),
                radial-gradient(circle at 75% 85%, rgba(6, 182, 212, 0.16) 0%, transparent 45%),
                linear-gradient(135deg, var(--futuristic-bg-1) 0%, var(--futuristic-bg-2) 50%, var(--futuristic-bg-3) 100%);
            color: #e2e8f0;
            overflow-x: hidden;
        }

        /* Cyber grid background */
        .cyber-grid {
            position: fixed;
            inset: 0;
            background-image:
                linear-gradient(to right, rgba(46, 205, 123, 0.06) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(56, 189, 248, 0.06) 1px, transparent 1px);
            background-size: 44px 44px;
            mask-image: radial-gradient(ellipse at center, rgba(0, 0, 0, 0.9) 25%, transparent 80%);
            -webkit-mask-image: radial-gradient(ellipse at center, rgba(0, 0, 0, 0.9) 25%, transparent 80%);
            pointer-events: none;
            z-index: 0;
        }

        /* Ambient glowing orbs */
        .ambient-orb {
            position: fixed;
            border-radius: 50%;
            filter: blur(75px);
            opacity: 0.45;
            pointer-events: none;
            z-index: 0;
            animation: orbFloat 12s ease-in-out infinite alternate;
        }

        .ambient-orb.orb-1 {
            width: 340px;
            height: 340px;
            background: rgba(46, 205, 123, 0.35);
            top: -80px;
            left: -80px;
        }

        .ambient-orb.orb-2 {
            width: 380px;
            height: 380px;
            background: rgba(59, 130, 246, 0.32);
            bottom: -100px;
            right: -80px;
            animation-delay: -5s;
        }

        @keyframes orbFloat {
            0% {
                transform: translate(0, 0) scale(1);
            }
            100% {
                transform: translate(30px, -25px) scale(1.1);
            }
        }

        /* Floating particles */
        .bubbles {
            position: fixed;
            inset: 0;
            overflow: hidden;
            z-index: 0;
            pointer-events: none;
        }

        .bubbles span {
            position: absolute;
            bottom: -120px;
            display: block;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(56, 189, 248, 0.35) 0%, rgba(46, 205, 123, 0.08) 70%);
            box-shadow: 0 0 18px rgba(56, 189, 248, 0.25);
            animation: rise 20s infinite ease-in;
        }

        .bubbles span:nth-child(1) { left: 8%; width: 42px; height: 42px; animation-duration: 22s; }
        .bubbles span:nth-child(2) { left: 18%; width: 26px; height: 26px; animation-duration: 16s; animation-delay: 2s; }
        .bubbles span:nth-child(3) { left: 32%; width: 16px; height: 16px; animation-duration: 13s; animation-delay: 4s; }
        .bubbles span:nth-child(4) { left: 48%; width: 54px; height: 54px; animation-duration: 26s; animation-delay: 1s; }
        .bubbles span:nth-child(5) { left: 64%; width: 32px; height: 32px; animation-duration: 19s; animation-delay: 3s; }
        .bubbles span:nth-child(6) { left: 76%; width: 20px; height: 20px; animation-duration: 14s; animation-delay: 5s; }
        .bubbles span:nth-child(7) { left: 88%; width: 38px; height: 38px; animation-duration: 24s; animation-delay: 2s; }
        .bubbles span:nth-child(8) { left: 93%; width: 24px; height: 24px; animation-duration: 17s; animation-delay: 6s; }

        @keyframes rise {
            0% {
                transform: translateY(0) scale(1);
                opacity: 0.55;
            }
            50% {
                opacity: 0.85;
            }
            100% {
                transform: translateY(-120vh) scale(1.25);
                opacity: 0;
            }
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

        /* Glassmorphic login card */
        .login-glass-card {
            position: relative;
            background: rgba(10, 22, 38, 0.72);
            backdrop-filter: blur(22px);
            -webkit-backdrop-filter: blur(22px);
            border: 1px solid rgba(56, 189, 248, 0.24);
            border-radius: 24px;
            padding: 2.25rem 2rem;
            box-shadow:
                0 25px 50px -12px rgba(0, 0, 0, 0.6),
                0 0 40px rgba(46, 205, 123, 0.08),
                inset 0 1px 0 rgba(255, 255, 255, 0.12);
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
            background: linear-gradient(90deg, transparent, var(--futuristic-accent), var(--futuristic-cyan), transparent);
            animation: topBorderScan 4.5s linear infinite;
        }

        @keyframes topBorderScan {
            0% { left: -60%; }
            100% { left: 120%; }
        }

        @keyframes cardEntrance {
            from {
                opacity: 0;
                transform: translateY(22px) scale(0.98);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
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
            border: 1px solid rgba(46, 205, 123, 0.35);
            color: #6ee7b7;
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
            background: #2ecd7b;
            box-shadow: 0 0 10px #2ecd7b;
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
            color: #ffffff;
            margin: 0;
            line-height: 1.25;
        }

        .login-subtitle {
            margin-top: 0.45rem;
            font-size: 0.875rem;
            color: #94a3b8;
        }

        /* Futuristic inputs */
        .futuristic-field {
            position: relative;
            margin-bottom: 1.15rem;
        }

        .futuristic-label {
            display: block;
            font-size: 0.78rem;
            font-weight: 600;
            letter-spacing: 0.04em;
            color: #cbd5e1;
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
            color: #64748b;
            font-size: 0.95rem;
            pointer-events: none;
            transition: color 0.25s ease;
        }

        .futuristic-input {
            width: 100%;
            height: 52px;
            padding: 0.75rem 2.9rem 0.75rem 2.8rem;
            border-radius: 14px;
            border: 1px solid rgba(148, 163, 184, 0.25);
            background: rgba(15, 23, 42, 0.78);
            color: #f8fafc;
            font-size: 0.95rem;
            outline: none;
            transition: border-color 0.25s ease, box-shadow 0.25s ease, background 0.25s ease;
        }

        .futuristic-input::placeholder {
            color: #64748b;
        }

        .futuristic-input:focus {
            border-color: #2ecd7b;
            background: rgba(15, 23, 42, 0.95);
            box-shadow: 0 0 0 3px rgba(46, 205, 123, 0.18), 0 0 18px rgba(6, 182, 212, 0.15);
        }

        .futuristic-input-wrap:focus-within .futuristic-input-icon {
            color: #2ecd7b;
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
            color: #94a3b8;
            transition: color 0.2s ease;
        }

        .toggle-password-btn:hover {
            color: #2ecd7b;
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
            font-weight: 700;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            color: #ffffff;
            background: linear-gradient(120deg, #0ea5e9, #2ecd7b, #2563eb, #06b6d4);
            background-size: 300% 300%;
            animation: btnGradientFlow 5s ease infinite;
            box-shadow:
                0 10px 25px -5px rgba(46, 205, 123, 0.4),
                0 0 20px rgba(14, 165, 233, 0.25),
                inset 0 1px 1px rgba(255, 255, 255, 0.35);
            transition: transform 0.28s cubic-bezier(0.22, 1, 0.36, 1),
                box-shadow 0.28s ease,
                opacity 0.25s ease,
                filter 0.25s ease;
            user-select: none;
        }

        /* Continuous moving light sheen */
        .btn-futuristic-login::before {
            content: '';
            position: absolute;
            top: 0;
            left: -75%;
            width: 50%;
            height: 100%;
            background: linear-gradient(120deg, transparent, rgba(255, 255, 255, 0.38), transparent);
            transform: skewX(-22deg);
            animation: btnSheenSweep 3.2s ease-in-out infinite;
            pointer-events: none;
        }

        /* Glowing outer aura on hover */
        .btn-futuristic-login::after {
            content: '';
            position: absolute;
            inset: 2px;
            border-radius: 12px;
            border: 1px solid rgba(255, 255, 255, 0.22);
            pointer-events: none;
            transition: border-color 0.25s ease;
        }

        .btn-futuristic-login:hover:not(:disabled) {
            transform: translateY(-3px) scale(1.012);
            box-shadow:
                0 16px 32px -6px rgba(46, 205, 123, 0.55),
                0 0 28px rgba(6, 182, 212, 0.45),
                inset 0 1px 1px rgba(255, 255, 255, 0.45);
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
            border: 2.5px solid rgba(255, 255, 255, 0.3);
            border-top-color: #ffffff;
            border-right-color: #6ee7b7;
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
            from {
                opacity: 0;
                transform: translateX(24px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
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
            background: radial-gradient(circle, rgba(46, 205, 123, 0.25), rgba(59, 130, 246, 0.08), transparent 70%);
            filter: blur(22px);
            z-index: 0;
        }

        .showcase-visual img {
            position: relative;
            z-index: 1;
            width: 100%;
            height: auto;
            filter: drop-shadow(0 20px 30px rgba(0, 0, 0, 0.4));
            animation: floatIllust 5.5s ease-in-out infinite;
        }

        @keyframes floatIllust {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }

        .showcase-title {
            font-size: 1.95rem;
            font-weight: 800;
            color: #ffffff;
            line-height: 1.25;
            margin-bottom: 0.75rem;
            background: linear-gradient(135deg, #ffffff 0%, #a7f3d0 60%, #7dd3fc 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .showcase-desc {
            font-size: 0.95rem;
            color: #94a3b8;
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
            background: rgba(15, 23, 42, 0.65);
            border: 1px solid rgba(56, 189, 248, 0.22);
            color: #cbd5e1;
            font-size: 0.78rem;
            font-weight: 600;
            backdrop-filter: blur(10px);
        }

        .showcase-pill i {
            color: #2ecd7b;
        }

        /* Dashboard Transition Overlay */
        .login-transition-overlay {
            position: fixed;
            inset: 0;
            z-index: 99999;
            display: flex;
            align-items: center;
            justify-content: center;
            background: radial-gradient(circle at center, rgba(11, 61, 46, 0.95) 0%, rgba(4, 15, 28, 0.98) 100%);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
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

        .transition-box {
            text-align: center;
            padding: 2rem;
            transform: scale(0.92);
            transition: transform 0.5s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .login-transition-overlay.active .transition-box {
            transform: scale(1);
        }

        .transition-ring {
            width: 76px;
            height: 76px;
            margin: 0 auto 1.25rem;
            border-radius: 50%;
            border: 3px solid rgba(46, 205, 123, 0.2);
            border-top-color: #2ecd7b;
            border-right-color: #06b6d4;
            display: flex;
            align-items: center;
            justify-content: center;
            animation: spinCyber 0.9s linear infinite;
            box-shadow: 0 0 30px rgba(46, 205, 123, 0.35);
        }

        .transition-check {
            width: 58px;
            height: 58px;
            margin: 0 auto 1rem;
            border-radius: 50%;
            background: linear-gradient(135deg, #2ecd7b, #06b6d4);
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            box-shadow: 0 0 32px rgba(46, 205, 123, 0.55);
            animation: popIn 0.4s cubic-bezier(0.22, 1, 0.36, 1) both;
        }

        @keyframes popIn {
            from { transform: scale(0.5); opacity: 0; }
            to { transform: scale(1); opacity: 1; }
        }

        .transition-title {
            font-size: 1.25rem;
            font-weight: 800;
            color: #ffffff;
            letter-spacing: 0.02em;
            margin-bottom: 0.35rem;
        }

        .transition-subtitle {
            font-size: 0.875rem;
            color: #94a3b8;
        }

        .transition-bar-track {
            width: 220px;
            height: 4px;
            border-radius: 9999px;
            background: rgba(255, 255, 255, 0.12);
            margin: 1.1rem auto 0;
            overflow: hidden;
        }

        .transition-bar-fill {
            width: 0%;
            height: 100%;
            background: linear-gradient(90deg, #2ecd7b, #06b6d4, #3b82f6);
            border-radius: 9999px;
            transition: width 0.65s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .login-transition-overlay.active .transition-bar-fill {
            width: 100%;
        }

        /* Toastr custom futuristic styling */
        #toast-container > div {
            border-radius: 12px !important;
            box-shadow: 0 12px 28px rgba(0, 0, 0, 0.45) !important;
            opacity: 0.96 !important;
            backdrop-filter: blur(8px);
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
    <div class="cyber-grid"></div>
    <div class="ambient-orb orb-1"></div>
    <div class="ambient-orb orb-2"></div>

    <div class="bubbles">
        <span></span><span></span><span></span><span></span>
        <span></span><span></span><span></span><span></span>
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

    <!-- Overlay Animasi Perpindahan ke Dashboard -->
    <div id="login-transition-overlay" class="login-transition-overlay" aria-hidden="true">
        <div class="transition-box">
            <div class="transition-check">
                <i class="fa fa-check"></i>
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
                        style="background: rgba(239, 68, 68, 0.14); border: 1px solid rgba(239, 68, 68, 0.45); color: #fecaca;">
                    </div>

                    @if ($errors->any())
                        <div class="mt-4 p-3 rounded-lg text-sm font-medium text-left"
                            style="background: rgba(239, 68, 68, 0.14); border: 1px solid rgba(239, 68, 68, 0.45); color: #fecaca;">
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
                            <i class="fa fa-user futuristic-input-icon"></i>
                            <input type="text" id="username" name="username" autocomplete="username"
                                class="futuristic-input" placeholder="Masukkan username" />
                        </div>
                    </div>

                    <div class="futuristic-field">
                        <label for="password" class="futuristic-label">Kata Sandi</label>
                        <div class="futuristic-input-wrap">
                            <i class="fa fa-lock futuristic-input-icon"></i>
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
                        <span class="btn-arrow-icon"><i class="fa fa-arrow-right"></i></span>
                    </button>
                </form>

                <p class="text-center text-xs mt-6" style="color: #64748b;">
                    &copy; {{ now()->year }} &bull; All Rights Reserved
                </p>
            </div>

            <!-- Right: Futuristic Feature Showcase (visible on desktop) -->
            <div class="showcase-panel">
                <div class="showcase-visual">
                    <img src="{{ asset('images/shapes/login.svg') }}" alt="Ilustrasi Aplikasi" />
                </div>
                <h2 class="showcase-title">
                    Transaksi, Pengiriman &amp; Penjualan
                </h2>
                <p class="showcase-desc">
                    Platform terintegrasi untuk mencatat transaksi, memantau pengiriman dan penjualan secara real-time,
                    serta menyajikan laporan pendapatan yang akurat.
                </p>
                <div class="showcase-pills">
                    <span class="showcase-pill"><i class="fa fa-bolt"></i> Cepat &amp; Real-time</span>
                    <span class="showcase-pill"><i class="fa fa-shield-alt"></i> Akses Aman</span>
                    <span class="showcase-pill"><i class="fa fa-chart-line"></i> Laporan Terperinci</span>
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
                    .html('<span class="btn-label">Masuk</span><span class="btn-arrow-icon"><i class="fa fa-arrow-right"></i></span>');
            }
        }

        function showLoginError(msg) {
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
            }, 650);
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
