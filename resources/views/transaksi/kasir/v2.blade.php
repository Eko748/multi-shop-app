@extends('layouts.main')

@section('title')
    Transaksi Kasir v2
@endsection

@section('css')
    <link rel="stylesheet" href="{{ asset('css/sweetalert2.css') }}">
    <link rel="stylesheet" href="{{ asset('css/flatpickr.min.css') }}">
    <style>
        :root {
            --pos-primary: #166534;
            --pos-primary-dark: #14532d;
            --pos-accent: #10b981;
            --pos-accent-soft: #ecfdf5;
            --pos-border: #d1fae5;
            --pos-gold: #fde047;
        }

        /* MODAL DETAIL & HAPUS */
        #modal-detail .modal-content,
        #modal-hapus .modal-content {
            border: 3px solid var(--pos-primary);
            border-radius: 22px;
            overflow: hidden;
        }

        #modal-hapus .modal-content {
            border-color: #be123c;
        }

        #modal-detail .modal-body {
            max-height: 60vh;
            overflow-y: auto;
        }

        .det-info {
            display: flex;
            gap: 16px;
            padding-bottom: 14px;
            border-bottom: 1px solid #e2e8f0;
            margin-bottom: 14px;
        }

        .det-info>div {
            flex: 1;
            min-width: 0;
        }

        .det-info>div+div {
            border-left: 1px solid #e2e8f0;
            padding-left: 16px;
        }

        .det-total {
            border-radius: 14px;
            overflow: hidden;
            border: 1px solid #e2e8f0;
            margin-bottom: 14px;
        }

        .det-total-top {
            background: var(--pos-primary-dark);
            color: #fff;
            padding: 14px 16px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .det-total-top .amount {
            font-size: 22px;
            font-weight: 800;
            color: var(--pos-gold);
        }

        .det-total-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
        }

        .det-total-grid>div {
            padding: 8px 12px;
            border-left: 1px solid #e2e8f0;
            font-size: 12px;
        }

        .det-total-grid>div:first-child {
            border-left: none;
        }

        .det-total-grid small {
            display: block;
            color: #64748b;
        }

        .det-tabs {
            display: inline-flex;
            gap: 4px;
            background: #f1f5f9;
            border-radius: 12px;
            padding: 4px;
            margin-bottom: 8px;
        }

        .det-tab {
            border: none;
            background: transparent;
            font-weight: 700;
            font-size: 12px;
            padding: 6px 12px;
            border-radius: 9px;
            color: #475569;
            cursor: pointer;
        }

        .det-tab.active {
            background: var(--pos-primary);
            color: #fff;
        }

        .det-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            padding: 10px 4px;
            border-bottom: 1px solid #e2e8f0;
        }

        .hapus-icon {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            background: #ffe4e6;
            color: #be123c;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        @media (max-width: 576px) {
            .det-total-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .det-info {
                flex-direction: column;
            }

            .det-info>div+div {
                border-left: none;
                padding-left: 0;
            }
        }

        .hist-chip {
            border: none;
            background: transparent;
            color: #334155;
            font-weight: 700;
            font-size: 12px;
            padding: 5px 12px;
            border-radius: 8px;
            cursor: pointer;
        }

        .hist-chip.active {
            background: var(--pos-primary);
            color: #fff;
        }

        .hist-chip-wrap {
            background: #f1f5f9;
            border-radius: 10px;
            padding: 4px;
            display: flex;
            gap: 4px;
            flex-wrap: wrap;
        }

        .hist-total-box {
            background: linear-gradient(135deg, var(--pos-primary-dark), var(--pos-primary));
            color: #fff;
            border-radius: 14px;
            padding: 14px 16px;
        }

        .hist-total-box .amount {
            font-size: 26px;
            font-weight: 800;
            color: var(--pos-gold);
        }

        .hist-mini {
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 10px 14px;
            flex: 1;
        }

        .hist-mini .n {
            font-size: 22px;
            font-weight: 800;
            color: #0f172a;
        }

        .hist-table th {
            font-size: 11px;
            letter-spacing: .5px;
            text-transform: uppercase;
            color: #64748b;
            border-top: none;
        }

        .hist-act {
            width: 30px;
            height: 30px;
            padding: 0;
            border-radius: 8px;
            border: 1px solid;
            background: #fff;
        }

        @media (min-width: 992px) {
            .hist-sticky-card {
                position: sticky;
                top: 120px;
                z-index: 10;
            }
        }

        .hist-pagination {
            display: flex;
            align-items: center;
            gap: 4px;
            flex-wrap: wrap;
        }

        .hist-page-btn {
            min-width: 32px;
            height: 32px;
            padding: 0 8px;
            border-radius: 8px;
            border: 1px solid #cbd5e1;
            background: #ffffff;
            color: #0f172a;
            font-size: 12px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.15s ease;
        }

        .hist-page-btn:hover:not(:disabled):not(.active) {
            background: #f1f5f9;
            border-color: #94a3b8;
        }

        .hist-page-btn.active {
            background: var(--pos-primary);
            border-color: var(--pos-primary);
            color: #ffffff;
        }

        .hist-page-btn:disabled {
            opacity: 0.45;
            cursor: not-allowed;
        }

        .hist-page-dots {
            padding: 0 4px;
            color: #64748b;
            font-weight: 700;
            font-size: 12px;
        }

        .pos-success-banner {
            background: var(--pos-accent-soft);
            border: 2px solid var(--pos-accent);
            border-radius: 14px;
            padding: 12px 16px;
            margin-bottom: 14px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
            animation: posSlideDown .25s ease;
        }

        @keyframes posSlideDown {
            from {
                opacity: 0;
                transform: translateY(-8px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .pos-success-icon {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            background: var(--pos-primary);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            flex-shrink: 0;
        }

        /* STRUK */
        .struk-paper {
            background: #fff;
            border: 1px dashed #94a3b8;
            border-radius: 14px;
            padding: 18px 20px;
            font-family: 'Courier New', monospace;
            font-size: 12px;
            color: #0f172a;
            max-width: 380px;
            margin: 0 auto;
        }

        .struk-center {
            text-align: center;
        }

        .struk-title {
            font-size: 16px;
            font-weight: 800;
            letter-spacing: 1px;
        }

        .struk-sub {
            font-size: 10px;
            color: #475569;
            text-transform: uppercase;
        }

        .struk-hr {
            border: none;
            border-top: 1px dashed #94a3b8;
            margin: 10px 0;
        }

        .struk-row {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            margin: 3px 0;
        }

        .struk-row .v {
            text-align: right;
        }

        .struk-item-name {
            font-weight: 700;
            margin-top: 8px;
        }

        .struk-total {
            font-size: 14px;
            font-weight: 800;
        }

        #modal-struk .modal-content {
            border: 3px solid var(--pos-primary);
            border-radius: 22px;
            overflow: hidden;
        }

        #modal-struk .modal-body {
            background: #f1f5f9;
            max-height: 65vh;
            overflow-y: auto;
        }

        .pos-v2-wrap {
            padding-bottom: 24px;
        }

        .pos-tab-switcher {
            display: inline-flex;
            background: #ffffff;
            border: 2px solid var(--pos-primary);
            border-radius: 14px;
            padding: 4px;
            gap: 4px;
            box-shadow: 0 2px 8px rgba(22, 101, 52, 0.08);
        }

        .pos-tab-btn {
            border: none;
            background: transparent;
            color: #334155;
            font-weight: 600;
            font-size: 13px;
            padding: 7px 16px;
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .pos-tab-btn.active {
            background: var(--pos-primary);
            color: #ffffff;
        }

        .pos-tab-badge {
            font-size: 11px;
            font-weight: 700;
            padding: 1px 7px;
            border-radius: 999px;
            background: #e2e8f0;
            color: #0f172a;
        }

        .pos-tab-btn.active .pos-tab-badge {
            background: #facc15;
            color: #0f172a;
        }

        .pos-card {
            background: #ffffff;
            border: 2px solid var(--pos-primary);
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.06);
        }

        .pos-camera-box {
            background: #0b1320;
            border-radius: 12px;
            overflow: hidden;
            min-height: 220px;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }

        #pos-camera-reader {
            width: 100%;
        }

        #pos-camera-reader video {
            border-radius: 10px;
            width: 100% !important;
            max-height: 280px;
            object-fit: cover;
        }

        .pos-camera-placeholder {
            color: #94a3b8;
            text-align: center;
            padding: 28px 16px;
        }

        .pos-label {
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            color: #475569;
            margin-bottom: 5px;
            display: block;
        }

        .pos-cart-header {
            background: linear-gradient(135deg, var(--pos-primary-dark), var(--pos-primary));
            color: #ffffff;
            padding: 14px 18px;
        }

        .pos-total-amount {
            font-size: 28px;
            font-weight: 800;
            color: var(--pos-gold);
            line-height: 1.1;
        }

        .pos-cart-body {
            max-height: 280px;
            overflow-y: auto;
            padding: 12px 16px;
            background: #f8fafc;
        }

        .pos-cart-item {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 12px;
            margin-bottom: 10px;
            transition: border-color 0.15s ease;
        }

        .pos-cart-item:hover {
            border-color: var(--pos-accent);
        }

        .pos-qty-control {
            display: inline-flex;
            align-items: center;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            overflow: hidden;
            background: #ffffff;
        }

        .pos-qty-btn {
            border: none;
            background: #f1f5f9;
            width: 30px;
            height: 30px;
            font-weight: 700;
            color: #0f172a;
            cursor: pointer;
        }

        .pos-qty-btn:hover {
            background: #e2e8f0;
        }

        .pos-qty-input {
            width: 44px;
            height: 30px;
            border: none;
            text-align: center;
            font-weight: 700;
            font-size: 13px;
            outline: none;
        }

        .pos-method-btn {
            flex: 1;
            border: 1px solid #cbd5e1;
            background: #ffffff;
            color: #334155;
            font-weight: 600;
            font-size: 12px;
            padding: 6px 4px;
            border-radius: 10px;
            cursor: pointer;
            white-space: nowrap;
            transition: all 0.15s ease;
        }

        .pos-method-btn.active {
            background: var(--pos-primary);
            border-color: var(--pos-primary);
            color: #ffffff;
        }

        .pos-quick-row {
            display: flex;
            flex-wrap: nowrap;
            gap: 6px;
            overflow-x: auto;
            padding-bottom: 4px;
            -webkit-overflow-scrolling: touch;
        }

        .pos-quick-row .pos-quick-btn {
            flex: 0 0 auto;
            min-width: 58px;
            white-space: nowrap;
        }

        .pos-quick-btn {
            border: 1px solid #cbd5e1;
            background: #ffffff;
            color: #1e293b;
            font-weight: 600;
            font-size: 12px;
            padding: 6px 8px;
            border-radius: 8px;
            cursor: pointer;
        }

        .pos-quick-btn:hover {
            background: var(--pos-accent-soft);
            border-color: var(--pos-accent);
            color: var(--pos-primary);
        }

        .pos-pay-btn {
            background: linear-gradient(135deg, var(--pos-primary), var(--pos-accent));
            border: none;
            color: #ffffff;
            font-weight: 700;
            font-size: 15px;
            padding: 12px 16px;
            border-radius: 12px;
            width: 100%;
            cursor: pointer;
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.25);
        }

        .pos-pay-btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }

        .pos-last-scan-box {
            background: var(--pos-accent-soft);
            border: 1px solid var(--pos-border);
            border-radius: 10px;
            padding: 10px 14px;
            font-size: 12px;
        }

        .pos-focus-btn {
            border: 2px solid var(--pos-primary);
            background: #ffffff;
            color: var(--pos-primary);
            font-weight: 700;
            font-size: 13px;
            padding: 9px 16px;
            border-radius: 12px;
            display: inline-flex;
            align-items: center;
            gap: 7px;
            cursor: pointer;
            box-shadow: 0 2px 8px rgba(22, 101, 52, 0.08);
            transition: all 0.2s ease;
        }

        .pos-focus-btn:hover {
            background: var(--pos-accent-soft);
        }

        .pos-focus-btn.active {
            background: var(--pos-primary);
            color: #ffffff;
        }

        body.pos-focus-mode .lm-header-wrap,
        body.pos-focus-mode .pcoded-navbar,
        body.pos-focus-mode .app-footer,
        body.pos-focus-mode footer,
        body.pos-focus-mode #whatsappButton,
        body.pos-focus-mode .pos-v2-wrap .page-header {
            display: none !important;
        }

        body.pos-focus-mode .pcoded-content {
            padding-top: 0 !important;
            margin-top: 0 !important;
        }

        body.pos-focus-mode .pcoded-main-container {
            margin-top: 0 !important;
            padding-top: 10px !important;
            min-height: 100vh !important;
        }

        body.pos-focus-mode .hist-sticky-card {
            top: 16px !important;
        }
    </style>
@endsection

@section('content')
    <div class="pcoded-main-container pos-v2-wrap">
        <div class="pcoded-content pt-1 mt-1">
            @include('components.breadcrumbs')
            <div id="pos-success-banner" class="pos-success-banner d-none">
                <div class="d-flex align-items-center" style="gap: 12px;">
                    <div class="pos-success-icon"><i class="fa fa-check"></i></div>
                    <div>
                        <div class="font-weight-bold text-dark" id="banner-title">Transaksi Tersimpan</div>
                        <small class="text-dark" id="banner-detail"></small>
                    </div>
                </div>
                <div class="d-flex" style="gap: 8px;">
                    <button type="button" class="btn btn-sm btn-dark font-weight-bold" onclick="openStrukPreview()">
                        <i class="fa fa-print mr-1 text-warning"></i> Cetak Struk
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-success font-weight-bold"
                        onclick="newTransaction()">
                        Transaksi Baru
                    </button>
                </div>
            </div>
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-3" style="gap: 10px;">
                <div class="d-flex flex-wrap align-items-center" style="gap: 8px;">
                    <div class="pos-tab-switcher">
                        <button type="button" class="pos-tab-btn active" id="tab-btn-pos" onclick="switchPosTab('pos')">
                            <i class="fa fa-shopping-cart"></i>
                            <span>Kasir POS</span>
                            <span class="pos-tab-badge" id="pos-cart-count-badge">0</span>
                        </button>
                        <button type="button" class="pos-tab-btn" id="tab-btn-history" onclick="switchPosTab('history')">
                            <i class="fa fa-history"></i>
                            <span>Riwayat</span>
                            <span class="pos-tab-badge" id="pos-history-count-badge">0</span>
                        </button>
                    </div>

                    <button type="button" class="pos-focus-btn" id="btn-pos-focus" onclick="togglePosFocus()"
                        title="Sembunyikan Header, Navbar, dan Footer agar fokus transaksi">
                        <i class="fa fa-expand" id="pos-focus-icon"></i>
                        <span id="pos-focus-text">Fokus</span>
                    </button>

                    <div class="d-flex align-items-center rounded px-2 pt-1" style="min-width: 320px; gap: 6px;">
                        <i class="fa fa-user-tie text-success" title="Pilih Karyawan / Kasir (Wajib)"></i>
                        <select id="pos-karyawan" class="form-control form-control-sm" style="width: 100%;">
                            @if (!empty($defaultKaryawan))
                                <option value="{{ $defaultKaryawan->id }}" selected>{{ $defaultKaryawan->nama }}</option>
                            @endif
                        </select>
                    </div>
                </div>

                <div class="d-flex align-items-center" style="gap: 8px;">
                    <span class="badge badge-light border px-3 py-2" style="font-size: 12px;">
                        <i class="fa fa-store text-success mr-1"></i>
                        {{ session('active_toko_nama', auth()->user()->toko->nama ?? 'Toko Aktif') }}
                    </span>
                    <a href="{{ route('transaksi.kasir.index') }}" class="btn btn-sm btn-outline-secondary">
                        <i class="fa fa-list mr-1"></i> Versi Klasik (v1)
                    </a>
                </div>
            </div>

            <!-- TAB 1: POS KASIR -->
            <div id="pos-tab-panel">
                <div class="row">
                    <!-- PANEL KIRI: SCANNER & INPUT PRODUK -->
                    <div class="col-lg-7 mb-3">
                        <div class="pos-card p-3 h-100 d-flex flex-column justify-content-between">
                            <div>
                                <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap"
                                    style="gap: 8px;">
                                    <div class="d-flex align-items-center" style="gap: 10px;">
                                        <div class="d-flex align-items-center justify-content-center rounded"
                                            style="width:38px;height:38px;background:#166534;color:#fff;">
                                            <i class="fa fa-qrcode fa-lg"></i>
                                        </div>
                                        <div>
                                            <div class="font-weight-bold text-dark" style="font-size: 14px;">
                                                Scan QR / Barcode Produk
                                            </div>
                                            <small class="text-muted">Gunakan scanner USB/Bluetooth atau kamera
                                                perangkat</small>
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-center" style="gap: 6px;">
                                        <button type="button" id="btn-switch-camera"
                                            class="btn btn-sm btn-outline-secondary d-none" onclick="switchCameraDevice()">
                                            <i class="fa fa-sync-alt mr-1"></i> Ganti Kamera
                                        </button>
                                        <button type="button" id="btn-toggle-camera" class="btn btn-sm btn-success"
                                            onclick="toggleCameraScanner()">
                                            <i class="fa fa-camera mr-1"></i> Buka Kamera
                                        </button>
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <!-- KIRI: KAMERA -->
                                    <div class="col-md-6 mb-3 mb-md-0">
                                        <div class="pos-camera-box h-100" id="pos-camera-container">
                                            <div id="pos-camera-reader" class="d-none"></div>
                                            <div class="pos-camera-placeholder" id="pos-camera-placeholder">
                                                <i class="fa fa-camera fa-2x mb-2 d-block"></i>
                                                <div class="font-weight-bold">Kamera Scanner Siap</div>
                                                <small>Klik <strong>Buka Kamera</strong> untuk memindai QR/Barcode, atau
                                                    langsung scan menggunakan scanner USB.</small>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- KANAN: TANGGAL, MEMBER, SCAN -->
                                    <div class="col-md-6">
                                        <div class="mb-2">
                                            <label class="pos-label" for="pos-tanggal">Tanggal Nota</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text bg-white"><i
                                                            class="fa fa-calendar text-success"></i></span>
                                                </div>
                                                <input type="text" id="pos-tanggal" class="form-control" readonly>
                                            </div>
                                        </div>

                                        <div class="mb-2">
                                            <label class="pos-label" for="pos-member">Member (Opsional)</label>
                                            <select id="pos-member" class="form-control" style="width: 100%;">
                                                <option value="guest" selected>Guest</option>
                                            </select>
                                        </div>

                                        <div>
                                            <label class="pos-label" for="pos-scan-input">Scan / Input Kode QR atau
                                                Barcode</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text bg-white"><i
                                                            class="fa fa-search text-muted"></i></span>
                                                </div>
                                                <input type="text" id="pos-scan-input" class="form-control"
                                                    placeholder="Scan / ketik kode lalu Enter..." autofocus>
                                                <div class="input-group-append">
                                                    <button type="button" class="btn btn-success font-weight-bold px-3"
                                                        onclick="handleManualScan()">
                                                        Scan
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- SELECT2 BATCH BARANG -->
                                <div class="mb-3">
                                    <label class="pos-label" for="pos-select-batch">Pilih Dari Daftar Batch Barang</label>
                                    <select id="pos-select-batch" class="form-control" style="width: 100%;"></select>
                                </div>
                            </div>

                            <!-- STATUS SCAN TERAKHIR -->
                            <div class="pos-last-scan-box d-flex justify-content-between align-items-center flex-wrap"
                                style="gap:6px;">
                                <div>
                                    <span class="text-muted">Terakhir:</span>
                                    <strong id="pos-last-name" class="text-dark">Belum ada item</strong>
                                    <div class="text-success font-weight-bold" id="pos-last-stock">Stok Toko: -</div>
                                </div>
                                <span id="pos-scan-feedback" class="font-weight-bold"></span>
                            </div>
                        </div>
                    </div>

                    <!-- PANEL KANAN: KERANJANG & PEMBAYARAN -->
                    <div class="col-lg-5 mb-3">
                        <div class="pos-card h-100 d-flex flex-column justify-content-between">
                            <div>
                                <div class="pos-cart-header">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span class="font-weight-bold" style="font-size: 12px; letter-spacing: 0.5px;">
                                            <i class="fa fa-shopping-basket mr-1 text-warning"></i>
                                            KERANJANG (<span id="pos-cart-summary">0 ITEM • 0 QTY</span>)
                                        </span>
                                        <button type="button" class="btn btn-danger font-weight-bold"
                                            style="font-size: 11px; padding: 2px 8px; line-height: 1.5;"
                                            onclick="clearCart()">
                                            <i class="fa fa-redo mr-1"></i> Kosongkan
                                        </button>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-end">
                                        <span style="font-size: 11px; opacity: 0.85;">TOTAL TAGIHAN</span>
                                        <div class="pos-total-amount" id="pos-total-tagihan">Rp 0</div>
                                    </div>
                                </div>

                                <!-- DAFTAR ITEM -->
                                <div class="pos-cart-body" id="pos-cart-items">
                                    <div class="text-center text-muted py-5" id="pos-cart-empty">
                                        <i class="fa fa-shopping-cart fa-2x mb-2 d-block opacity-50"></i>
                                        Keranjang masih kosong.<br>
                                        <small>Scan QR/Barcode atau pilih barang dari daftar.</small>
                                    </div>
                                </div>
                            </div>

                            <!-- PEMBAYARAN -->
                            <div class="p-3 border-top bg-white">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <label class="pos-label mb-0" for="pos-nominal-bayar">Pembayaran</label>
                                    <a href="javascript:void(0)" onclick="setUangPas()"
                                        class="text-success font-weight-bold" style="font-size: 12px;">
                                        Uang Pas (<span id="pos-uang-pas-label">Rp 0</span>)
                                    </a>
                                </div>

                                <div class="row no-gutters mb-2" style="gap: 8px; flex-wrap: nowrap;">
                                    <div class="d-flex pos-method-group" style="flex: 0 0 44%; gap: 6px;">
                                        <button type="button" class="pos-method-btn active" id="btn-metode-cash"
                                            onclick="setMetode('cash')">
                                            <i class="fa fa-money-bill-wave mr-1"></i> Cash
                                        </button>
                                        <button type="button" class="pos-method-btn" id="btn-metode-cashless"
                                            onclick="setMetode('cashless')">
                                            <i class="fa fa-credit-card mr-1"></i> Cashless
                                        </button>
                                    </div>
                                    <div style="flex: 1; min-width: 0;">
                                        <input type="text" inputmode="numeric" autocomplete="off"
                                            id="pos-nominal-bayar" class="form-control font-weight-bold" value="0"
                                            placeholder="0" oninput="onBayarInput(this)"
                                            style="font-size: 16px; height: 100%;">
                                    </div>
                                </div>

                                <div class="pos-quick-row mb-3">
                                    <button type="button" class="pos-quick-btn"
                                        onclick="setNominalBayar(5000)">5rb</button>
                                    <button type="button" class="pos-quick-btn"
                                        onclick="setNominalBayar(10000)">10rb</button>
                                    <button type="button" class="pos-quick-btn"
                                        onclick="setNominalBayar(15000)">15rb</button>
                                    <button type="button" class="pos-quick-btn"
                                        onclick="setNominalBayar(20000)">20rb</button>
                                    <button type="button" class="pos-quick-btn"
                                        onclick="setNominalBayar(50000)">50rb</button>
                                    <button type="button" class="pos-quick-btn"
                                        onclick="setNominalBayar(100000)">100rb</button>
                                    <button type="button" class="pos-quick-btn"
                                        onclick="setNominalBayar(200000)">200rb</button>
                                    <button type="button" class="pos-quick-btn"
                                        onclick="setNominalBayar(500000)">500rb</button>
                                    <button type="button" class="pos-quick-btn"
                                        onclick="setNominalBayar(1000000)">1jt</button>
                                    <button type="button" class="pos-quick-btn"
                                        onclick="setNominalBayar(2000000)">2jt</button>
                                    <button type="button" class="pos-quick-btn"
                                        onclick="setNominalBayar(3000000)">3jt</button>
                                    <button type="button" class="pos-quick-btn"
                                        onclick="setNominalBayar(5000000)">5jt</button>
                                </div>

                                <div class="d-flex justify-content-between align-items-center mb-3 px-2 py-2 rounded"
                                    style="background: #f1f5f9;">
                                    <span class="font-weight-bold text-dark" style="font-size: 13px;">Kembalian</span>
                                    <strong id="pos-kembalian-label" style="font-size: 16px;" class="text-success">Rp
                                        0</strong>
                                </div>

                                <button type="button" id="pos-submit-btn" class="pos-pay-btn" disabled
                                    onclick="submitPosTransaction()">
                                    <i class="fa fa-check-circle mr-1"></i> Bayar & Simpan Transaksi
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- TAB 2: RIWAYAT TRANSAKSI -->
            <div id="history-tab-panel" class="d-none">
                <div class="row">

                    <!-- KIRI: FILTER + TOTAL -->
                    <div class="col-lg-4 mb-3">
                        <div class="pos-card p-3 hist-sticky-card">
                            <div class="input-group mb-2">
                                <input type="text" id="history-search" class="form-control"
                                    placeholder="Cari nomor nota, member, barang...">
                                <div class="input-group-append">
                                    <button type="button" class="btn btn-dark font-weight-bold"
                                        onclick="loadHistory(1)">Cari</button>
                                </div>
                            </div>

                            <div class="mb-2">
                                <select id="hist-kasir-filter" class="form-control form-control-sm" style="width: 100%;">
                                    <option value="">Semua Kasir</option>
                                </select>
                            </div>

                            <div class="hist-chip-wrap mb-2" id="hist-toko-chips">
                                <button type="button" class="hist-chip active" data-toko-id="">Semua</button>
                            </div>

                            <div class="d-flex flex-wrap align-items-center mb-3" style="gap: 6px;">
                                <button type="button" class="hist-chip active" data-range="today" id="range-today">Hari
                                    Ini</button>
                                <button type="button" class="hist-chip" data-range="month" id="range-month">Bulan
                                    Ini</button>
                                <div class="input-group input-group-sm" style="flex: 1; min-width: 185px;">
                                    <input type="text" id="hist-date-range" class="form-control form-control-sm"
                                        placeholder="Rentang Tanggal..." readonly style="background:#fff;">
                                    <div class="input-group-append d-none" id="hist-date-clear-wrap">
                                        <button type="button" class="btn btn-outline-secondary" id="hist-date-clear"
                                            title="Reset ke Hari Ini">
                                            <i class="fa fa-times"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <div class="hist-total-box mb-3">
                                <div style="font-size: 11px; opacity:.85;">TOTAL NOMINAL</div>
                                <div class="amount" id="hist-total-nominal">Rp 0</div>
                            </div>

                            <div class="d-flex" style="gap: 8px;">
                                <div class="hist-mini">
                                    <div class="pos-label mb-0">Total Nota</div>
                                    <div class="n" id="hist-total-nota">0</div>
                                </div>
                                <div class="hist-mini">
                                    <div class="pos-label mb-0">Total Qty</div>
                                    <div class="n" id="hist-total-qty">0</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- KANAN: TABEL -->
                    <div class="col-lg-8 mb-3">
                        <div class="pos-card p-3">
                            <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap"
                                style="gap: 10px;">
                                <div>
                                    <h5 class="m-0 font-weight-bold text-dark">Riwayat Transaksi Kasir</h5>
                                    <small class="text-muted" id="hist-scope-label">Cakupan: -</small>
                                </div>
                                <div class="d-flex" style="gap: 8px;">
                                    <button type="button" class="btn btn-sm btn-dark font-weight-bold"
                                        onclick="switchPosTab('pos')">
                                        <i class="fa fa-plus mr-1 text-warning"></i> Buka Kasir POS
                                    </button>
                                    <button type="button" class="btn btn-sm btn-outline-dark font-weight-bold"
                                        onclick="loadHistory()">
                                        <i class="fa fa-sync-alt mr-1"></i> Refresh
                                    </button>
                                </div>
                            </div>

                            <div class="table-responsive">
                                <table class="table hist-table mb-0" style="font-size: 13px;">
                                    <thead>
                                        <tr>
                                            <th>Nota &amp; Tanggal</th>
                                            @if ((int) auth()->user()->role_id === 1)
                                                <th>Toko</th>
                                            @endif
                                            <th>Member</th>
                                            <th>Kasir</th>
                                            <th class="text-right">Qty</th>
                                            <th class="text-right">Nominal</th>
                                            <th class="text-right">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody id="history-tbody">
                                        <tr>
                                            <td colspan="{{ (int) auth()->user()->role_id === 1 ? 7 : 6 }}" class="text-center text-muted py-4">Memuat riwayat...</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mt-3 flex-wrap"
                                style="gap: 8px;">
                                <small class="text-muted font-weight-bold" id="hist-page-info">-</small>
                                <div class="hist-pagination" id="hist-pagination"></div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
    <!-- MODAL DETAIL -->
    <div class="modal fade" id="modal-detail" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document" style="max-width: 580px;">
            <div class="modal-content">
                <div class="modal-header bg-white align-items-start">
                    <div>
                        <h5 class="modal-title font-weight-bold" id="det-nota">-</h5>
                        <small class="text-muted font-weight-bold" id="det-tanggal"></small>
                    </div>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Tutup">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body" id="det-body"></div>
                <div class="modal-footer bg-white d-none" id="det-footer" style="justify-content: space-between;">
                    <button type="button" id="det-btn-hapus" class="btn btn-outline-danger font-weight-bold"
                        onclick="openDeleteFromDetail()">
                        <i class="fa fa-trash-alt mr-1"></i> Hapus Transaksi
                    </button>
                    <button type="button" class="btn btn-dark font-weight-bold" onclick="printFromDetail()">
                        <i class="fa fa-print mr-1 text-warning"></i> Cetak Nota
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL HAPUS -->
    <div class="modal fade" id="modal-hapus" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document" style="max-width: 440px;">
            <div class="modal-content">
                <div class="modal-body">
                    <div class="d-flex align-items-center mb-3" style="gap: 12px;">
                        <div class="hapus-icon"><i class="fa fa-lock"></i></div>
                        <div class="flex-grow-1">
                            <h5 class="m-0 font-weight-bold">Hapus Transaksi Kasir</h5>
                            <small class="text-muted font-weight-bold" id="hapus-nota"></small>
                        </div>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Tutup">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="form-group">
                        <label class="pos-label" for="hapus-pin">PIN Otorisasi Toko (Angka)</label>
                        <input type="password" inputmode="numeric" id="hapus-pin" class="form-control"
                            placeholder="Masukkan PIN..." autocomplete="off">
                    </div>
                    <div class="form-group mb-0">
                        <label class="pos-label" for="hapus-pesan">Alasan Penghapusan</label>
                        <textarea id="hapus-pesan" rows="3" class="form-control"
                            placeholder="Contoh: Salah input metode pembayaran / item barang..."></textarea>
                    </div>
                </div>
                <div class="modal-footer bg-white" style="gap: 8px;">
                    <button type="button" class="btn btn-outline-secondary font-weight-bold flex-fill m-0"
                        data-dismiss="modal">Batal</button>
                    <button type="button" id="hapus-submit" class="btn btn-danger font-weight-bold flex-fill m-0"
                        onclick="submitDeleteTransaction()">Hapus Permanen</button>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="modal-struk" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document" style="max-width: 440px;">
            <div class="modal-content">
                <div class="modal-header bg-white">
                    <h6 class="modal-title font-weight-bold">
                        <i class="fa fa-print mr-2"></i> Preview Struk Kasir
                    </h6>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Tutup">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div id="struk-paper" class="struk-paper">
                        <div class="text-center text-muted py-4">Memuat struk...</div>
                    </div>
                </div>
                <div class="modal-footer bg-white d-flex" style="gap: 8px;">
                    <button type="button" class="btn btn-light font-weight-bold flex-fill" onclick="downloadStrukPdf()">
                        <i class="fa fa-download mr-1"></i> Unduh PDF
                    </button>
                    <button type="button" class="btn btn-dark font-weight-bold flex-fill" onclick="printStruk()">
                        <i class="fa fa-print mr-1 text-warning"></i> Cetak
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('asset_js')
    <script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
@endsection

@section('js')
    <script>
        const ACTIVE_TOKO_RAW = @json((string) session('active_toko_id', auth()->user()->toko_id ?? ''));
        const IS_TOKO_ALL = ACTIVE_TOKO_RAW.toUpperCase() === 'ALL' || ACTIVE_TOKO_RAW === '';
        const POS_TOKO_ID = IS_TOKO_ALL ? 0 : (parseInt(ACTIVE_TOKO_RAW, 10) || 0);
        const POS_USER_ID = {{ (int) auth()->user()->id }};
        const USER_TOKO_ID = {{ (int) auth()->user()->toko_id }};
        const IS_SUPER_ADMIN = {{ (int) auth()->user()->role_id === 1 ? 'true' : 'false' }};
        const ALL_TOKOS = @json($tokos ?? []);

        function parseRp(str) {
            return parseInt(String(str ?? '').replace(/\D/g, ''), 10) || 0;
        }

        function canDeleteKasir() {
            return typeof hasPermission === 'function' ?
                hasPermission('DELETE /transaksi-barang/kasir/delete') : true;
        }

        // toko_id untuk aksi hapus: pakai toko milik nota, fallback toko aktif / toko user
        function getActionTokoId(k) {
            return k?.toko_id ?? k?.toko?.id ?? (POS_TOKO_ID > 0 ? POS_TOKO_ID : USER_TOKO_ID);
        }

        // Modal bertumpuk (detail -> struk / hapus)
        if ($.fn.modal && $.fn.modal.Constructor) {
            $.fn.modal.Constructor.prototype._enforceFocus = function() {};
        }
        $(document).on('show.bs.modal', '.modal', function() {
            const z = 1050 + 10 * $('.modal:visible').length;
            $(this).css('z-index', z);
            setTimeout(() => $('.modal-backdrop').not('.modal-stack').css('z-index', z - 1).addClass('modal-stack'),
                0);
        });
        $(document).on('hidden.bs.modal', '.modal', function() {
            if ($('.modal:visible').length) $('body').addClass('modal-open');
        });

        let cartItems = [];
        let selectedMetode = 'cash';
        let html5QrScanner = null;
        let isCameraActive = false;
        let availableCameras = [];
        let currentCameraIndex = 0;
        let lastScannedCode = '';
        let lastScannedAt = 0;

        function formatRupiah(num) {
            return 'Rp ' + (parseInt(num, 10) || 0).toLocaleString('id-ID');
        }

        function escapeHtml(str) {
            return String(str ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }

        // Ubah text HTML dari API menjadi { nama, qr, plain }
        function parseProductText(raw) {
            const doc = new DOMParser().parseFromString(raw || '', 'text/html');
            const plain = (doc.body.textContent || '').replace(/\s+/g, ' ').trim();

            // Nama barang = span pertama (yang font-weight 550)
            const nameEl = doc.body.querySelector('span');
            let nama = nameEl ? nameEl.textContent.replace(/\s+/g, ' ').trim() : plain;

            // Fallback: buang bagian " QR-xxxx — Stok: n" kalau span tidak ada
            if (!nameEl) {
                nama = plain.replace(/\s*QR-\S+.*$/i, '').trim();
            }

            const qrMatch = plain.match(/QR-[A-Za-z0-9-]+/i);
            return {
                nama: nama || plain || 'Barang',
                qr: qrMatch ? qrMatch[0] : '',
                plain: plain
            };
        }

        function togglePosFocus() {
            const isActive = document.body.classList.toggle('pos-focus-mode');
            const btn = $('#btn-pos-focus');
            const icon = $('#pos-focus-icon');
            const text = $('#pos-focus-text');

            if (isActive) {
                btn.addClass('active');
                icon.removeClass('fa-expand').addClass('fa-compress');
                text.text('Keluar Fokus');
            } else {
                btn.removeClass('active');
                icon.removeClass('fa-compress').addClass('fa-expand');
                text.text('Fokus');
            }
        }

        function showTokoAllAlert() {
            const msg =
                'Anda sedang menggunakan mode Semua Toko (ALL). Silakan pilih salah satu toko terlebih dahulu pada dropdown toko di header sebelum melakukan transaksi Kasir POS.';
            if (typeof swal === 'function') {
                swal({
                    title: 'Pilih Toko Terlebih Dahulu',
                    text: msg,
                    type: 'warning',
                    confirmButtonText: 'Mengerti',
                    confirmButtonColor: '#166534'
                });
            } else {
                notificationAlert('warning', 'Pilih Toko Terlebih Dahulu', msg);
            }
        }

        function switchPosTab(tab) {
            if (tab === 'pos') {
                if (IS_TOKO_ALL || !POS_TOKO_ID || POS_TOKO_ID <= 0) {
                    showTokoAllAlert();
                    return;
                }
                $('#pos-tab-panel').removeClass('d-none');
                $('#history-tab-panel').addClass('d-none');
                $('#tab-btn-pos').addClass('active');
                $('#tab-btn-history').removeClass('active');
                setTimeout(() => $('#pos-scan-input').focus(), 100);
            } else {
                $('#pos-tab-panel').addClass('d-none');
                $('#history-tab-panel').removeClass('d-none');
                $('#tab-btn-pos').removeClass('active');
                $('#tab-btn-history').addClass('active');
                loadHistory(1);
            }
        }

        $(document).ready(function() {
            flatpickr('#pos-tanggal', {
                enableTime: true,
                dateFormat: 'Y-m-d H:i',
                defaultDate: new Date(),
                time_24hr: true,
                locale: 'id'
            });

            // Select2 Member
            $('#pos-member').select2({
                ajax: {
                    url: '{{ route('master.member') }}',
                    dataType: 'json',
                    delay: 250,
                    data: function(params) {
                        return {
                            search: params.term || '',
                            toko_id: POS_TOKO_ID,
                            limit: 20
                        };
                    },
                    processResults: function(res) {
                        const list = res?.data?.item || res?.data || [];
                        const mapped = list.map(m => ({
                            id: m.id,
                            text: m.nama || m.text || ('Member #' + m.id)
                        }));
                        return {
                            results: [{
                                id: 'guest',
                                text: 'Guest'
                            }, ...mapped]
                        };
                    }
                }
            });

            $('#pos-member').on('change', function() {
                refreshCartPrices();
            });

            // Select2 Karyawan (Kasir Nota) - tidak di-reset saat transaksi selesai
            $('#pos-karyawan').select2({
                placeholder: 'Pilih Karyawan (Wajib)...',
                allowClear: false,
                ajax: {
                    url: '{{ route('master.karyawan') }}',
                    dataType: 'json',
                    delay: 250,
                    data: function(params) {
                        return {
                            search: params.term || '',
                            toko_id: POS_TOKO_ID > 0 ? POS_TOKO_ID : USER_TOKO_ID,
                            limit: 30,
                            page: params.page || 1
                        };
                    },
                    processResults: function(res) {
                        return {
                            results: res?.data || [],
                            pagination: {
                                more: res?.pagination && res.pagination.more
                            }
                        };
                    }
                }
            });

            // Select2 Batch Barang
            $('#pos-select-batch').select2({
                placeholder: 'Pilih Batch Barang (Cari Nama / QR)...',
                allowClear: true,
                ajax: {
                    url: '{{ route('sb.batch.get') }}',
                    dataType: 'json',
                    delay: 250,
                    data: function(params) {
                        return {
                            search: params.term || '',
                            toko_id: POS_TOKO_ID,
                            limit: 20
                        };
                    },
                    processResults: function(res) {
                        const list = res?.data || [];
                        return {
                            results: list.map(item => ({
                                id: item.id,
                                text: item.text
                            }))
                        };
                    }
                },
                templateResult: function(data) {
                    return data.loading ? data.text : $('<span>' + data.text + '</span>');
                },
                templateSelection: function(data) {
                    return data.id ? data.id : data.text;
                },
                escapeMarkup: function(m) {
                    return m;
                }
            }).on('select2:select', function(e) {
                const code = e.params.data.id;
                if (code) {
                    lookupAndAddProduct(code);
                    $(this).val(null).trigger('change');
                }
            });

            // Enter pada input scan USB / manual
            $('#pos-scan-input').on('keydown', function(e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    handleManualScan();
                }
            });

            $('#history-search').on('keydown', function(e) {
                if (e.key === 'Enter') {
                    loadHistory(1);
                }
            });

            initHistoryFilters();
            if (IS_TOKO_ALL || !POS_TOKO_ID || POS_TOKO_ID <= 0) {
                switchPosTab('history');
            } else {
                loadHistory(1);
            }
        });

        function handleManualScan() {
            const code = $('#pos-scan-input').val().trim();
            if (!code) return;
            lookupAndAddProduct(code);
            $('#pos-scan-input').val('').focus();
        }

        async function toggleCameraScanner() {
            if (isCameraActive) {
                await stopCameraScanner();
                return;
            }

            if (typeof Html5Qrcode === 'undefined') {
                notificationAlert('error', 'Gagal', 'Library kamera belum dimuat.');
                return;
            }

            try {
                availableCameras = await Html5Qrcode.getCameras();
                if (!availableCameras || availableCameras.length === 0) {
                    notificationAlert('warning', 'Kamera Tidak Ditemukan',
                        'Pastikan izin kamera diberikan pada browser.');
                    return;
                }

                // Utamakan kamera belakang jika ada
                const backIdx = availableCameras.findIndex(c => /back|rear|environment/i.test(c.label));
                currentCameraIndex = backIdx >= 0 ? backIdx : 0;

                await startCameraWithDevice(availableCameras[currentCameraIndex].id);
            } catch (err) {
                notificationAlert('error', 'Kamera Gagal Dibuka', err?.message || 'Izinkan akses kamera pada browser.');
            }
        }

        async function startCameraWithDevice(cameraId) {
            if (!html5QrScanner) {
                html5QrScanner = new Html5Qrcode('pos-camera-reader');
            }

            $('#pos-camera-placeholder').addClass('d-none');
            $('#pos-camera-reader').removeClass('d-none');

            await html5QrScanner.start(
                cameraId, {
                    fps: 10,
                    qrbox: {
                        width: 220,
                        height: 140
                    }
                },
                onCameraScanSuccess
            );

            isCameraActive = true;
            $('#btn-toggle-camera')
                .removeClass('btn-success')
                .addClass('btn-danger')
                .html('<i class="fa fa-times-circle mr-1"></i> Tutup');

            if (availableCameras.length > 1) {
                $('#btn-switch-camera').removeClass('d-none');
            }
        }

        async function stopCameraScanner() {
            if (html5QrScanner && isCameraActive) {
                try {
                    await html5QrScanner.stop();
                } catch (e) {}
            }
            isCameraActive = false;
            $('#pos-camera-reader').addClass('d-none');
            $('#pos-camera-placeholder').removeClass('d-none');
            $('#btn-switch-camera').addClass('d-none');
            $('#btn-toggle-camera')
                .removeClass('btn-danger')
                .addClass('btn-success')
                .html('<i class="fa fa-camera mr-1"></i> Buka Kamera');
        }

        async function switchCameraDevice() {
            if (availableCameras.length < 2) return;
            await stopCameraScanner();
            currentCameraIndex = (currentCameraIndex + 1) % availableCameras.length;
            await startCameraWithDevice(availableCameras[currentCameraIndex].id);
        }

        function onCameraScanSuccess(decodedText) {
            const now = Date.now();
            if (decodedText === lastScannedCode && (now - lastScannedAt) < 1600) {
                return;
            }
            lastScannedCode = decodedText;
            lastScannedAt = now;
            lookupAndAddProduct(decodedText);
        }

        async function lookupAndAddProduct(code) {
            if (IS_TOKO_ALL || !POS_TOKO_ID || POS_TOKO_ID <= 0) {
                showTokoAllAlert();
                return;
            }

            try {
                const res = await renderAPI('GET', '{{ route('sb.batch.getHargaJual') }}', {
                    search: code,
                    toko_id: POS_TOKO_ID,
                    member_id: $('#pos-member').val() || 'guest'
                });

                const data = res?.data?.data;
                if (!data || !data.id) {
                    setScanFeedback('❌ Produk/Batch tidak ditemukan', 'text-danger');
                    if (typeof window.playErrorSound === 'function') window.playErrorSound();
                    return;
                }

                const parsed = parseProductText(data.text);
                const namaBersih = parsed.nama;

                const maxQty = parseInt(data.qty, 10) || 0;
                if (maxQty <= 0) {
                    setScanFeedback('⚠️ Stok habis untuk ' + namaBersih, 'text-warning');
                    if (typeof window.playErrorSound === 'function') window.playErrorSound();
                    return;
                }

                const existingIdx = cartItems.findIndex(i => i.barang_id == data.id);
                if (existingIdx >= 0) {
                    const existing = cartItems[existingIdx];
                    if (existing.qty >= maxQty) {
                        setScanFeedback(`⚠️ Qty maksimal (${maxQty})`, 'text-warning');
                        return;
                    }
                    existing.qty += 1;
                    // pindahkan ke paling atas
                    cartItems.splice(existingIdx, 1);
                    cartItems.unshift(existing);
                } else {
                    const priceOptions = Array.isArray(data.is_member_price) && data.is_member_price.length ?
                        data.is_member_price : [{
                            id: 0,
                            text: 'Rp 0'
                        }];

                    cartItems.unshift({
                        barang_id: data.id,
                        lookup_code: code,
                        nama: namaBersih,
                        qr: parsed.qr,
                        qty: 1,
                        max_qty: maxQty,
                        harga: parseFloat(priceOptions[0].id) || 0,
                        price_options: priceOptions
                    });
                }

                if (typeof window.playScanBeep === 'function') window.playScanBeep();
                $('#pos-last-name').text(namaBersih); // .text() => aman, tidak render HTML
                $('#pos-last-stock').text(`Stok Toko: ${maxQty}`);
                setScanFeedback('✅ Ditambahkan ke keranjang', 'text-success');

                renderCart();
                $('#pos-cart-items').scrollTop(0);
            } catch (err) {
                setScanFeedback('⚠️ Gagal mencari produk', 'text-danger');
                if (typeof window.playErrorSound === 'function') window.playErrorSound();
            }
        }

        function setScanFeedback(text, cls) {
            $('#pos-scan-feedback').attr('class', 'font-weight-bold ' + cls).text(text);
        }

        function renderCart() {
            const container = $('#pos-cart-items');
            if (cartItems.length === 0) {
                container.html(`
                    <div class="text-center text-muted py-5" id="pos-cart-empty">
                        <i class="fa fa-shopping-cart fa-2x mb-2 d-block opacity-50"></i>
                        Keranjang masih kosong.<br>
                        <small>Scan QR/Barcode atau pilih barang dari daftar.</small>
                    </div>
                `);
            } else {
                container.html(cartItems.map((item, idx) => {
                    const optionsHtml = item.price_options.map(opt =>
                        `<option value="${opt.id}" ${parseFloat(opt.id) === item.harga ? 'selected' : ''}>${escapeHtml(opt.text)}</option>`
                    ).join('');

                    return `
                        <div class="pos-cart-item">
                            <div class="font-weight-bold text-dark mb-1" style="font-size: 13px;">${escapeHtml(item.nama)}</div>
                            <div class="d-flex justify-content-between align-items-center mb-2" style="gap: 8px;">
                                <small class="text-muted">${item.qr ? escapeHtml(item.qr) : ''}</small>
                                <div class="d-flex align-items-center text-nowrap" style="gap: 6px;">
                                    <small class="text-muted">@ ${formatRupiah(item.harga)}</small>
                                    <span class="badge" style="background:#dcfce7;color:#166534;">Stok: ${item.max_qty}</span>
                                </div>
                            </div>
                            <div class="d-flex align-items-center" style="gap: 8px;">
                                <div class="pos-qty-control">
                                    <button type="button" class="pos-qty-btn" onclick="changeCartQty(${idx}, -1)">−</button>
                                    <input type="number" class="pos-qty-input" value="${item.qty}" min="1" max="${item.max_qty}"
                                        onchange="setCartQty(${idx}, this.value)">
                                    <button type="button" class="pos-qty-btn" onclick="changeCartQty(${idx}, 1)">+</button>
                                </div>
                                <select class="form-control form-control-sm flex-grow-1"
                                    onchange="changeCartPrice(${idx}, this.value)">
                                    ${optionsHtml}
                                </select>
                                <button type="button" class="btn btn-sm btn-outline-danger" onclick="removeCartItem(${idx})" title="Hapus">
                                    <i class="fa fa-trash-alt"></i>
                                </button>
                            </div>
                        </div>
                    `;
                }).join(''));
            }

            updatePaymentSummary();
        }

        function changeCartQty(idx, delta) {
            const item = cartItems[idx];
            if (!item) return;
            const next = item.qty + delta;
            if (next < 1) {
                removeCartItem(idx);
                return;
            }
            if (next > item.max_qty) {
                notificationAlert('warning', 'Stok Terbatas', `Maksimal stok tersedia adalah ${item.max_qty}.`);
                return;
            }
            item.qty = next;
            renderCart();
        }

        function setCartQty(idx, val) {
            const item = cartItems[idx];
            if (!item) return;
            let parsed = parseInt(val, 10) || 1;
            if (parsed < 1) parsed = 1;
            if (parsed > item.max_qty) {
                parsed = item.max_qty;
                notificationAlert('warning', 'Stok Terbatas', `Maksimal stok tersedia adalah ${item.max_qty}.`);
            }
            item.qty = parsed;
            renderCart();
        }

        function changeCartPrice(idx, val) {
            if (!cartItems[idx]) return;
            cartItems[idx].harga = parseFloat(val) || 0;
            renderCart();
        }
        let priceRefreshToken = 0;

        async function refreshCartPrices() {
            if (cartItems.length === 0) return;

            const token = ++priceRefreshToken;
            const memberId = $('#pos-member').val() || 'guest';
            const memberName = $('#pos-member option:selected').text() || 'Guest';
            const snapshot = [...cartItems];

            $('#pos-submit-btn').prop('disabled', true);
            $('#pos-cart-items').css({
                opacity: 0.5,
                'pointer-events': 'none'
            });
            setScanFeedback('🔄 Memperbarui harga...', 'text-muted');

            try {
                const results = await Promise.all(snapshot.map(async item => {
                    try {
                        const res = await renderAPI('GET', '{{ route('sb.batch.getHargaJual') }}', {
                            search: item.lookup_code || item.qr || item.nama,
                            toko_id: POS_TOKO_ID,
                            member_id: memberId
                        });
                        const data = res?.data?.data;
                        // pastikan yang kembali memang barang yang sama
                        if (!data || String(data.id) !== String(item.barang_id)) return null;
                        if (!Array.isArray(data.is_member_price) || !data.is_member_price.length)
                            return null;
                        return data;
                    } catch (e) {
                        return null;
                    }
                }));

                // Member diganti lagi saat proses berjalan -> abaikan hasil lama
                if (token !== priceRefreshToken) return;

                let failed = 0;
                results.forEach((data, i) => {
                    const item = snapshot[i];
                    if (!data) {
                        failed++;
                        return;
                    }
                    item.price_options = data.is_member_price;
                    item.harga = parseFloat(data.is_member_price[0].id) || 0;
                });

                renderCart();

                if (selectedMetode === 'cashless') setUangPas();

                if (failed > 0) {
                    setScanFeedback(`⚠️ ${failed} barang gagal diperbarui`, 'text-warning');
                    notificationAlert('warning', 'Sebagian Harga Gagal',
                        `${failed} barang gagal diperbarui harganya. Periksa kembali harga di keranjang.`);
                } else {
                    setScanFeedback(`✅ Harga diperbarui untuk ${memberName}`, 'text-success');
                }
            } finally {
                if (token === priceRefreshToken) {
                    $('#pos-submit-btn').prop('disabled', false);
                    $('#pos-cart-items').css({
                        opacity: '',
                        'pointer-events': ''
                    });
                }
            }
        }

        function removeCartItem(idx) {
            cartItems.splice(idx, 1);
            renderCart();
        }

        function clearCart() {
            cartItems = [];
            bayarManual = false;
            renderCart();
        }

        function getTotals() {
            let totalQty = 0;
            let totalNominal = 0;
            cartItems.forEach(item => {
                totalQty += item.qty;
                totalNominal += item.qty * item.harga;
            });
            return {
                totalQty,
                totalNominal
            };
        }

        function setMetode(metode) {
            selectedMetode = metode;
            $('#btn-metode-cash').toggleClass('active', metode === 'cash');
            $('#btn-metode-cashless').toggleClass('active', metode === 'cashless');
            if (metode === 'cashless') {
                setUangPas();
            }
        }

        let bayarManual = false; // false = nominal bayar otomatis mengikuti total

        function getBayar() {
            return parseInt(String($('#pos-nominal-bayar').val()).replace(/\D/g, ''), 10) || 0;
        }

        function setBayarInput(n) {
            $('#pos-nominal-bayar').val(n ? Number(n).toLocaleString('id-ID') : '0');
        }

        function onBayarInput(el) {
            const pos = el.selectionStart;
            const digitsBefore = el.value.slice(0, pos).replace(/\D/g, '').length;
            const digits = el.value.replace(/\D/g, '').replace(/^0+(?=\d)/, '');

            el.value = digits ? Number(digits).toLocaleString('id-ID') : '';

            let c = 0,
                i = 0;
            for (; i < el.value.length && c < digitsBefore; i++) {
                if (/\d/.test(el.value[i])) c++;
            }
            el.setSelectionRange(i, i);

            bayarManual = true;
            updatePaymentSummary();
        }

        function setUangPas() {
            bayarManual = false;
            updatePaymentSummary();
        }

        function setNominalBayar(amount) {
            bayarManual = true;
            setBayarInput(amount);
            updatePaymentSummary();
        }

        function updatePaymentSummary() {
            const {
                totalQty,
                totalNominal
            } = getTotals();
            if (!bayarManual) setBayarInput(totalNominal);

            const bayar = getBayar();
            const kembalian = bayar - totalNominal;

            $('#pos-cart-count-badge').text(cartItems.length);
            $('#pos-cart-summary').text(`${cartItems.length} ITEM • ${totalQty} QTY`);
            $('#pos-total-tagihan').text(formatRupiah(totalNominal));
            $('#pos-uang-pas-label').text(formatRupiah(totalNominal));

            const $kembalian = $('#pos-kembalian-label');
            if (kembalian < 0) {
                $kembalian.removeClass('text-success').addClass('text-danger')
                    .text('Kurang ' + formatRupiah(Math.abs(kembalian)));
            } else {
                $kembalian.removeClass('text-danger').addClass('text-success')
                    .text(formatRupiah(kembalian));
            }

            $('#pos-submit-btn').prop('disabled', cartItems.length === 0);
        }

        async function submitPosTransaction() {
            if (IS_TOKO_ALL || !POS_TOKO_ID || POS_TOKO_ID <= 0) {
                showTokoAllAlert();
                return;
            }
            if (cartItems.length === 0) {
                notificationAlert('warning', 'Keranjang Kosong', 'Tambahkan minimal 1 barang terlebih dahulu.');
                return;
            }

            const karyawanId = $('#pos-karyawan').val();
            if (!karyawanId) {
                notificationAlert('warning', 'Karyawan Belum Dipilih', 'Silakan pilih Karyawan / Kasir terlebih dahulu.');
                $('#pos-karyawan').select2('open');
                return;
            }

            const {
                totalQty,
                totalNominal
            } = getTotals();
            const totalBayar = getBayar();

            if (totalBayar < totalNominal) {
                notificationAlert('warning', 'Nominal Kurang', 'Nominal bayar tidak boleh kurang dari total tagihan.');
                return;
            }

            const payload = {
                toko_id: POS_TOKO_ID,
                created_by: POS_USER_ID,
                karyawan_id: karyawanId,
                member_id: $('#pos-member').val() || 'guest',
                metode: selectedMetode,
                tanggal: getTanggalPayload(),
                total_qty: totalQty,
                total_nominal: totalNominal,
                total_bayar: totalBayar,
                details: cartItems.map(i => ({
                    barang_id: i.barang_id,
                    qty: i.qty,
                    nominal: i.harga
                }))
            };

            const $btn = $('#pos-submit-btn');
            $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin mr-1"></i> Memproses...');

            try {
                const res = await renderAPI('POST', '{{ route('tb.kasir.post') }}', payload);
                const kasirPublicId = res?.data?.data?.public_id;
                lastKasirPublicId = kasirPublicId || null;

                clearCart();
                loadHistory();

                showSuccessBanner({
                    nota: res?.data?.data?.nota || '',
                    totalQty: totalQty,
                    total: totalNominal,
                    bayar: totalBayar
                });

                // Kalau response POST tidak membawa nomor nota, ambil dari data struk
                if (kasirPublicId && !res?.data?.data?.nota) {
                    fetchStrukData(kasirPublicId).then(d => {
                        if (d?.nota?.no_nota) {
                            $('#banner-title').text('Transaksi Tersimpan · ' + d.nota.no_nota);
                        }
                    }).catch(() => {});
                }

                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            } catch (err) {
                const msg = err?.response?.data?.message || 'Terjadi kesalahan saat menyimpan transaksi.';
                notificationAlert('error', 'Gagal', msg);
            } finally {
                $btn.prop('disabled', cartItems.length === 0).html('<i class="fa fa-check-circle mr-1"></i> Bayar & Simpan Transaksi');
            }
        }

        let histRange = 'today'; // today | month | custom
        let histCustom = {
            start: '',
            end: ''
        };
        let histTokoFilter = 'all';
        let histRows = [];

        function ymd(d) {
            return `${d.getFullYear()}-${pad2(d.getMonth() + 1)}-${pad2(d.getDate())}`;
        }

        function getHistRange() {
            const now = new Date();
            if (histRange === 'today') return {
                start: ymd(now),
                end: ymd(now)
            };
            if (histRange === 'month') {
                return {
                    start: ymd(new Date(now.getFullYear(), now.getMonth(), 1)),
                    end: ymd(new Date(now.getFullYear(), now.getMonth() + 1, 0))
                };
            }
            return {
                start: histCustom.start,
                end: histCustom.end || histCustom.start
            };
        }

        let histTokoId = IS_TOKO_ALL ? '' : String(POS_TOKO_ID || '');
        let histTokoLabel = IS_TOKO_ALL ? 'Semua Toko' : '';

        function renderTokoChips() {
            if (!IS_TOKO_ALL) {
                $('#hist-toko-chips').addClass('d-none');
                return;
            }
            $('#hist-toko-chips').removeClass('d-none').html(
                `<button type="button" class="hist-chip ${histTokoId === '' ? 'active' : ''}" data-toko-id="" data-toko-name="Semua Toko">Semua</button>` +
                ALL_TOKOS.map(t =>
                    `<button type="button" class="hist-chip ${String(histTokoId) === String(t.id) ? 'active' : ''}" data-toko-id="${t.id}" data-toko-name="${escapeHtml(t.singkatan || t.nama)}">${escapeHtml(t.singkatan || t.nama)}</button>`
                ).join('')
            );
        }

        function initHistoryFilters() {
            renderTokoChips();

            $('#hist-kasir-filter').select2({
                placeholder: 'Semua Kasir',
                allowClear: true,
                ajax: {
                    url: '{{ route('tb.kasir.users') }}',
                    dataType: 'json',
                    delay: 250,
                    data: function(params) {
                        return {
                            search: params.term || '',
                            page: params.page || 1,
                            limit: 30,
                            toko_id: IS_TOKO_ALL ? 'ALL' : POS_TOKO_ID,
                            filter_toko_id: IS_TOKO_ALL ? histTokoId : POS_TOKO_ID
                        };
                    },
                    processResults: function(res) {
                        return {
                            results: res.data || [],
                            pagination: {
                                more: res.pagination && res.pagination.more
                            }
                        };
                    }
                }
            }).on('change', function() {
                loadHistory(1);
            });

            const fpRange = flatpickr('#hist-date-range', {
                mode: 'range',
                dateFormat: 'Y-m-d',
                locale: 'id',
                onClose: function(selected) {
                    if (selected.length === 0) return;
                    histRange = 'custom';
                    histCustom.start = ymd(selected[0]);
                    histCustom.end = ymd(selected[1] || selected[0]);
                    $('[data-range]').removeClass('active');
                    $('#hist-date-clear-wrap').removeClass('d-none');
                    loadHistory(1);
                }
            });

            $('#hist-date-clear').on('click', function() {
                fpRange.clear();
                $('#hist-date-clear-wrap').addClass('d-none');
                histRange = 'today';
                $('[data-range]').removeClass('active');
                $('#range-today').addClass('active');
                loadHistory(1);
            });

            $(document).on('click', '[data-range]', function() {
                histRange = $(this).data('range');
                $('[data-range]').removeClass('active');
                $(this).addClass('active');
                fpRange.clear();
                $('#hist-date-clear-wrap').addClass('d-none');
                loadHistory(1);
            });

            $(document).on('click', '#hist-toko-chips .hist-chip', function() {
                histTokoId = String($(this).data('toko-id') ?? '');
                histTokoLabel = String($(this).data('toko-name') || 'Semua Toko');
                $('#hist-toko-chips .hist-chip').removeClass('active');
                $(this).addClass('active');
                $('#hist-kasir-filter').val(null).trigger('change.select2');
                loadHistory(1);
            });
        }

        const HIST_LIMIT = 50;
        let histPage = 1;
        let histTotals = {
            qty: 0,
            nominal: 'Rp 0'
        };
        let histPagination = {
            total: 0,
            total_pages: 1,
            current_page: 1
        };

        async function loadHistory(page = 1) {
            if (page < 1) return;
            histPage = page;
            const r = getHistRange();
            try {
                const res = await renderAPI('GET', '{{ route('tb.kasir.get') }}', {
                    page: histPage,
                    limit: HIST_LIMIT,
                    ascending: 0,
                    toko_id: IS_TOKO_ALL ? 'ALL' : POS_TOKO_ID,
                    filter_toko_id: IS_TOKO_ALL ? histTokoId : POS_TOKO_ID,
                    created_by: $('#hist-kasir-filter').val() || '',
                    role_id: {{ (int) auth()->user()->role_id }},
                    search: $('#history-search').val() || '',
                    start_date: r.start ? r.start + ' 00:00:00' : '',
                    end_date: r.end ? r.end + ' 23:59:59' : ''
                });

                const payload = res?.data?.data;
                histRows = payload?.item || [];
                histTotals = payload?.total || {
                    qty: 0,
                    nominal: 'Rp 0'
                };
                histPagination = res?.data?.pagination || {
                    total: histRows.length,
                    total_pages: 1,
                    current_page: 1
                };
                $('#pos-history-count-badge').text(histPagination.total ?? histRows.length);

                renderHistory();
            } catch (e) {
                $('#history-tbody').html(
                    `<tr><td colspan="${IS_SUPER_ADMIN ? 7 : 6}" class="text-center text-danger py-4">Gagal memuat riwayat.</td></tr>`);
            }
        }

        function renderHistPagination(cur, pages) {
            const container = $('#hist-pagination');
            if (pages <= 1) {
                container.html(
                    `<button type="button" class="hist-page-btn active" disabled>1</button>`
                );
                return;
            }

            let html =
                `<button type="button" class="hist-page-btn" ${cur <= 1 ? 'disabled' : ''} onclick="loadHistory(${cur - 1})" title="Sebelumnya"><i class="fa fa-chevron-left"></i></button>`;

            const pageSet = new Set([1, pages]);
            for (let p = Math.max(1, cur - 2); p <= Math.min(pages, cur + 2); p++) {
                pageSet.add(p);
            }
            const sorted = Array.from(pageSet).sort((a, b) => a - b);

            let prev = 0;
            sorted.forEach(p => {
                if (prev && p - prev > 1) {
                    html += `<span class="hist-page-dots">...</span>`;
                }
                html +=
                    `<button type="button" class="hist-page-btn ${p === cur ? 'active' : ''}" onclick="loadHistory(${p})">${p}</button>`;
                prev = p;
            });

            html +=
                `<button type="button" class="hist-page-btn" ${cur >= pages ? 'disabled' : ''} onclick="loadHistory(${cur + 1})" title="Berikutnya"><i class="fa fa-chevron-right"></i></button>`;
            container.html(html);
        }

        function renderHistory() {
            const rows = histRows;

            $('#hist-total-nominal').text(histTotals.nominal || 'Rp 0');
            $('#hist-total-qty').text(histTotals.qty || 0);
            $('#hist-total-nota').text(histPagination.total ?? rows.length);

            const r = getHistRange();
            const scopeName = IS_TOKO_ALL ? (histTokoLabel || 'Semua Toko') : (rows[0]?.toko || 'Toko Aktif');
            $('#hist-scope-label').text(
                'Cakupan: ' + scopeName +
                (r.start ? ` · ${r.start}${r.end !== r.start ? ' s/d ' + r.end : ''}` : '')
            );

            const cur = histPagination.current_page || 1;
            const pages = histPagination.total_pages || 1;
            $('#hist-page-info').text(`Halaman ${cur} dari ${pages} · ${histPagination.total ?? rows.length} data`);
            renderHistPagination(cur, pages);

            if (rows.length === 0) {
                $('#history-tbody').html(
                    `<tr><td colspan="${IS_SUPER_ADMIN ? 7 : 6}" class="text-center text-muted py-4">Belum ada data transaksi.</td></tr>`);
                return;
            }

            const canDelete = canDeleteKasir();
            $('#history-tbody').html(rows.map(row => `
        <tr>
            <td>
                <div class="font-weight-bold text-dark">${escapeHtml(row.nota || '-')}</div>
                <small class="text-muted">${escapeHtml(row.tanggal || '-')}</small>
            </td>
            ${IS_SUPER_ADMIN ? `<td class="font-weight-bold">${escapeHtml(row.toko || '-')}</td>` : ''}
            <td>${escapeHtml(row.member || 'Guest')}</td>
            <td>${escapeHtml(row.kasir || row.created_by || '-')}</td>
            <td class="text-right">${escapeHtml(row.qty ?? 0)}</td>
            <td class="text-right font-weight-bold">${escapeHtml(row.nominal || 'Rp 0')}</td>
            <td class="text-right text-nowrap">
                <button type="button" class="hist-act text-primary border-primary" title="Detail"
                    onclick="openDetailKasir('${row.id}')"><i class="fa fa-eye"></i></button>
                <button type="button" class="hist-act text-success border-success" title="Cetak"
                    onclick="openStrukPreview('${row.id}')"><i class="fa fa-print"></i></button>
                ${canDelete ? `<button type="button" class="hist-act text-danger border-danger" title="Hapus"
                                                                                            onclick="openDeleteModal('${row.id}', '${escapeHtml(row.nota || '')}')"><i class="fa fa-trash-alt"></i></button>` : ''}
            </td>
        </tr>
    `).join(''));
        }

        let lastKasirPublicId = null;
        let lastStrukData = null;

        function pad2(n) {
            return String(n).padStart(2, '0');
        }

        function formatTanggalStruk(raw) {
            if (!raw) return '-';
            const d = new Date(String(raw).replace(' ', 'T'));
            if (isNaN(d.getTime())) return raw;
            return `${pad2(d.getDate())}-${pad2(d.getMonth() + 1)}-${d.getFullYear()} ` +
                `${pad2(d.getHours())}:${pad2(d.getMinutes())}:${pad2(d.getSeconds())}`;
        }

        async function fetchStrukData(publicId) {
            const res = await renderAPI('GET', '{{ route('tb.kasir.print') }}', {
                id: publicId
            });
            const d = res?.data?.data;
            return d && d.detail ? d : null;
        }

        function buildStrukHtml(d) {
            const nota = d.nota || {};
            const tot = d.total || {};
            const items = d.detail || [];
            const totalQty = items.reduce((s, i) => s + (parseInt(i.qty, 10) || 0), 0);
            const alamatMember = nota.alamat_member;
            const showAlamat = alamatMember && alamatMember !== '-';
            const showSisa = tot.sisa_pembayaran && tot.sisa_pembayaran !== 'Rp 0';

            const rows = items.map(i => `
        <div class="struk-item-name">${escapeHtml(i.nama_barang)}</div>
        <div class="struk-row">
            <span>${escapeHtml(i.qty)} x ${escapeHtml(i.harga)}</span>
            <span class="v">${escapeHtml(i.total_harga)}</span>
        </div>`).join('');

            return `
        <div class="struk-center">
            <div class="struk-title">${escapeHtml(d.toko?.nama || 'STRUK KASIR')}</div>
            <div class="struk-sub">${escapeHtml(d.toko?.alamat || '')}</div>
        </div>
        <hr class="struk-hr">
        <div class="struk-row"><span>Nota</span><strong class="v">${escapeHtml(nota.no_nota || '-')}</strong></div>
        <div class="struk-row"><span>Tanggal</span><span class="v">${escapeHtml(nota.tanggal || '-')}</span></div>
        <div class="struk-row"><span>Kasir</span><span class="v">${escapeHtml(nota.kasir || '-')}</span></div>
        <div class="struk-row"><span>Member</span><strong class="v">${escapeHtml(nota.member || 'Guest')}</strong></div>
        ${showAlamat ? `<div class="struk-row"><span>Alamat</span><span class="v">${escapeHtml(alamatMember)}</span></div>` : ''}
        <hr class="struk-hr">
        ${rows}
        <hr class="struk-hr">
        <div class="struk-row"><span>Subtotal (${totalQty} qty)</span><span class="v">${escapeHtml(tot.total_harga || 'Rp 0')}</span></div>
        <div class="struk-row"><span>Diskon</span><span class="v">${escapeHtml(tot.total_potongan || 'Rp 0')}</span></div>
        <hr class="struk-hr">
        <div class="struk-row struk-total"><span>TOTAL</span><span class="v">${escapeHtml(tot.total_bayar || 'Rp 0')}</span></div>
        <div class="struk-row"><span>Bayar</span><span class="v">${escapeHtml(tot.dibayar || 'Rp 0')}</span></div>
        <div class="struk-row"><span>Kembalian</span><span class="v">${escapeHtml(tot.kembalian || 'Rp 0')}</span></div>
        ${showSisa ? `<div class="struk-row"><span>Sisa</span><span class="v">${escapeHtml(tot.sisa_pembayaran)}</span></div>` : ''}
        <hr class="struk-hr">
        <div class="struk-center" style="font-size:11px;color:#475569;">${escapeHtml(d.footer || 'Terima kasih telah berbelanja')}</div>
    `;
        }

        // Dipanggil dari tombol di banner (tanpa argumen) atau dari tabel riwayat (dengan id)
        async function openStrukPreview(publicId) {
            const id = publicId || lastKasirPublicId;
            if (!id) return;

            $('#struk-paper').html('<div class="text-center text-muted py-4">Memuat struk...</div>');
            $('#modal-struk').modal('show');

            try {
                const d = await fetchStrukData(id);
                if (!d) throw new Error('empty');
                lastStrukData = d;
                $('#struk-paper').html(buildStrukHtml(d));
            } catch (e) {
                $('#struk-paper').html('<div class="text-center text-danger py-4">Gagal memuat data struk.</div>');
            }
        }

        // Tombol di tabel riwayat tetap memanggil printStrukV2('${row.id}')
        function printStrukV2(publicId) {
            openStrukPreview(publicId);
        }

        function printStruk() {
            const html = $('#struk-paper').html();
            if (!html) return;

            const w = window.open('', '_blank', 'width=420,height=640');
            if (!w) {
                notificationAlert('warning', 'Popup Diblokir', 'Izinkan popup untuk mencetak struk.');
                return;
            }
            w.document.write(`
        <html><head><title>Struk ${escapeHtml(lastStrukData?.nota?.no_nota || '')}</title>
        <style>
            body{font-family:'Courier New',monospace;font-size:12px;padding:12px;max-width:300px;margin:auto;color:#000;}
            .struk-center{text-align:center;} .struk-title{font-size:15px;font-weight:800;}
            .struk-sub{font-size:10px;text-transform:uppercase;}
            .struk-hr{border:none;border-top:1px dashed #333;margin:8px 0;}
            .struk-row{display:flex;justify-content:space-between;gap:8px;margin:3px 0;}
            .struk-row .v{text-align:right;} .struk-item-name{font-weight:700;margin-top:6px;}
            .struk-total{font-size:14px;font-weight:800;}
        </style></head>
        <body>${html}
        <script>window.onload=function(){window.print();}<\/script>
        </body></html>
    `);
            w.document.close();
        }

        function downloadStrukPdf() {
            if (typeof html2pdf === 'undefined') {
                notificationAlert('error', 'Gagal', 'Library PDF belum dimuat.');
                return;
            }
            const el = document.getElementById('struk-paper');
            html2pdf().set({
                margin: 6,
                filename: `Struk-${lastStrukData?.nota?.no_nota || 'kasir'}.pdf`,
                image: {
                    type: 'jpeg',
                    quality: 0.98
                },
                html2canvas: {
                    scale: 2
                },
                jsPDF: {
                    unit: 'mm',
                    format: [80, 200],
                    orientation: 'portrait'
                }
            }).from(el).save();
        }

        function showSuccessBanner(info) {
            $('#banner-title').text('Transaksi Tersimpan' + (info.nota ? ' · ' + info.nota : ''));
            $('#banner-detail').text(
                `${info.totalQty} qty · Total ${formatRupiah(info.total)} · ` +
                `Bayar ${formatRupiah(info.bayar)} · Kembalian ${formatRupiah(Math.max(info.bayar - info.total, 0))}`
            );
            $('#pos-success-banner').removeClass('d-none');
        }

        function newTransaction() {
            $('#pos-success-banner').addClass('d-none');
            lastKasirPublicId = null;
            $('#pos-last-name').text('Belum ada item');
            $('#pos-last-stock').text('Stok Toko: -');
            $('#pos-scan-feedback').text('');
            setTimeout(() => $('#pos-scan-input').focus(), 100);
        }
        let currentDetail = null;
        let detTab = 'ringkasan';

        async function fetchDetailKasir(id) {
            const res = await renderAPI('GET', '{{ route('tb.kasir.detail') }}', {
                id: id
            });
            return res?.data?.data ?? null;
        }

        async function openDetailKasir(publicId) {
            detTab = 'ringkasan';
            currentDetail = null;
            $('#det-nota').text('Memuat...');
            $('#det-tanggal').text('');
            $('#det-footer').addClass('d-none');
            $('#det-body').html(
                '<div class="text-center py-5"><div class="spinner-border text-success" role="status"></div><p class="mt-3 mb-0">Memuat data...</p></div>'
            );
            $('#modal-detail').modal('show');

            try {
                const result = await fetchDetailKasir(publicId);
                if (!result || !result.kasir) throw new Error('empty');
                renderDetail(result);
            } catch (e) {
                $('#det-body').html(
                    '<p class="text-danger text-center my-4">Data tidak ditemukan atau gagal dimuat.</p>');
            }
        }

        function renderDetail(result) {
            currentDetail = result;
            const k = result.kasir;
            const grouped = result.grouped_details || [];
            const rincian = result.detail_kasir || [];
            const isGuest = !k.member || /^guest$/i.test(k.member);
            const alamatMember = k.alamat_member && k.alamat_member !== '-' ? k.alamat_member : '';

            $('#det-nota').text(k.nota || '-');
            $('#det-tanggal').text(k.tanggal || '-');

            const ringkasanHtml = grouped.length ? grouped.map(g => `
        <div class="det-item">
            <div>
                <div class="font-weight-bold text-dark">${escapeHtml(g.nama_barang)}</div>
                <small class="text-muted">${escapeHtml(g.qty)} x ${escapeHtml(g.harga)} · Diskon ${escapeHtml(g.diskon)}</small>
            </div>
            <div class="font-weight-bold text-dark text-nowrap">${escapeHtml(g.total_harga)}</div>
        </div>`).join('') : '<p class="text-muted text-center my-3">Tidak ada item.</p>';

            const rincianHtml = rincian.length ? rincian.map(d => {
                const p = parseProductText(d.text);
                const nama = d.barang?.nama_barang || p.nama;
                const qrCode = d.qrcode || p.qr || p.plain; // utamakan field qrcode dari API
                return `
        <div class="det-item">
            <div style="min-width:0; flex:1;">
                <div class="font-weight-bold text-dark text-truncate" title="${escapeHtml(nama)}">${escapeHtml(nama)}</div>
                <small class="text-muted d-block">${escapeHtml(qrCode)}</small>
                <small class="text-muted">${escapeHtml(d.qty ?? 0)} x ${escapeHtml(d.harga ?? 0)} = ${escapeHtml(d.subtotal ?? 0)}</small>
            </div>
            <div class="d-flex" style="gap:6px;">
                <button type="button" class="btn btn-sm btn-outline-secondary" title="Salin QR Code"
                    onclick="copyQr('${encodeURIComponent(qrCode)}')"><i class="fa fa-copy"></i></button>
                ${canDeleteKasir() ? `<button type="button" class="btn btn-sm btn-outline-danger" title="Hapus item ini"
                                                                                        onclick="deleteDetailItem('${d.id}')"><i class="fa fa-trash"></i></button>` : ''}
            </div>
        </div>`;
            }).join('') : '<p class="text-muted text-center my-3">Tidak ada rincian.</p>';

            $('#det-body').html(`
        <div class="det-info">
            <div>
                <div class="font-weight-bold text-dark"><i class="fa fa-building text-primary mr-1"></i>${escapeHtml(k.toko?.nama || '-')}</div>
                <div class="text-muted small">${escapeHtml(k.toko?.alamat || '-')}</div>
                <div class="font-weight-bold small mt-1">Kasir: ${escapeHtml(k.kasir_nama || k.karyawan?.nama || k.users?.nama || '-')}</div>
            </div>
            <div>
                <div class="font-weight-bold text-dark"><i class="fa fa-user text-primary mr-1"></i>${escapeHtml(k.member || 'Guest')}</div>
                <div class="text-muted small">${escapeHtml(isGuest ? 'Non-member / Umum' : (alamatMember || 'Member'))}</div>
            </div>
        </div>

        <div class="det-total">
            <div class="det-total-top">
                <div><b>TOTAL TRANSAKSI</b> <small style="opacity:.8;">· ${escapeHtml(k.total_qty ?? 0)} qty</small></div>
                <div class="amount">${escapeHtml(k.total ?? 0)}</div>
            </div>
            <div class="det-total-grid">
                <div><small>Subtotal</small><b>${escapeHtml(k.total_nominal ?? 0)}</b></div>
                <div><small>Diskon</small><b class="text-danger">${escapeHtml(k.total_diskon ?? 0)}</b></div>
                <div><small>Bayar</small><b class="text-success">${escapeHtml(k.total_bayar ?? 0)}</b></div>
                <div><small>Kembali</small><b>${escapeHtml(k.total_kembalian ?? 0)}</b></div>
            </div>
        </div>

        <div class="det-tabs">
            <button type="button" class="det-tab" data-tab="ringkasan"><i class="fa fa-layer-group mr-1"></i>Ringkasan (${grouped.length})</button>
            <button type="button" class="det-tab" data-tab="qr"><i class="fa fa-list-check mr-1"></i>Rincian QR (${rincian.length})</button>
        </div>
        <div id="det-pane-ringkasan">${ringkasanHtml}</div>
        <div id="det-pane-qr" class="d-none">${rincianHtml}</div>
    `);

            $('#det-btn-hapus').toggleClass('d-none', !canDeleteKasir());
            $('#det-footer').removeClass('d-none');
            applyDetTab();
        }

        function applyDetTab() {
            $('.det-tab').removeClass('active').filter(`[data-tab="${detTab}"]`).addClass('active');
            $('#det-pane-ringkasan').toggleClass('d-none', detTab !== 'ringkasan');
            $('#det-pane-qr').toggleClass('d-none', detTab !== 'qr');
        }

        $(document).on('click', '.det-tab', function() {
            detTab = $(this).data('tab');
            applyDetTab();
        });

        function copyQr(encoded) {
            const text = decodeURIComponent(encoded);
            navigator.clipboard.writeText(text)
                .then(() => notificationAlert('success', 'Berhasil', 'QR Code berhasil disalin'))
                .catch(() => notificationAlert('error', 'Gagal', 'Gagal menyalin QR Code'));
        }

        function printFromDetail() {
            const id = currentDetail?.kasir?.public_id;
            if (id) openStrukPreview(id);
        }

        function openDeleteFromDetail() {
            const k = currentDetail?.kasir;
            if (k) openDeleteModal(k.public_id, k.nota, getActionTokoId(k));
        }

        // Hapus 1 item (sama seperti V1: stok batch di-rollback)
        function deleteDetailItem(detailId) {
            const k = currentDetail?.kasir;
            if (!k) return;
            const list = currentDetail.detail_kasir || [];
            const item = list.find(x => String(x.id) === String(detailId));
            const nama = item?.barang?.nama_barang || 'Produk';

            swal({
                title: 'Hapus Item Transaksi',
                html: `<p class="font-weight-bold">Produk <span class="text-danger">${escapeHtml(nama)}</span> pada nota ${escapeHtml(k.nota)} akan dihapus!</p>
               <p><small class="text-muted">Stok batch item ini akan dikembalikan (rollback).${list.length <= 1 ? ' Ini item terakhir, jadi nota bisa ikut hilang.' : ''}</small></p>`,
                type: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, Hapus Item',
                cancelButtonText: 'Batal',
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                reverseButtons: true
            }).then(async () => {
                const res = await renderAPI('DELETE', '{{ route('tb.kasir.deleteDetail') }}', {
                    transaksi_kasir_detail_id: detailId,
                    deleted_by: POS_USER_ID,
                    toko_id: getActionTokoId(k)
                }).then(r => r).catch(e => e.response);

                swal.close();

                if (res?.status == 200) {
                    notificationAlert('success', 'Pemberitahuan', res.data.message);
                    loadHistory(histPage);
                    const fresh = await fetchDetailKasir(k.public_id).catch(() => null);
                    if (fresh && fresh.kasir && (fresh.detail_kasir || []).length) {
                        renderDetail(fresh);
                    } else {
                        $('#modal-detail').modal('hide');
                    }
                } else {
                    notificationAlert('error', 'Gagal', res?.data?.message || 'Terjadi kesalahan sistem.');
                }
            }).catch(swal.noop);
        }

        let hapusTarget = null;

        function openDeleteModal(publicId, nota, tokoId) {
            hapusTarget = {
                id: publicId,
                nota: nota,
                tokoId: tokoId || (POS_TOKO_ID > 0 ? POS_TOKO_ID : USER_TOKO_ID)
            };
            $('#hapus-nota').text(nota || '');
            $('#hapus-pin').val('');
            $('#hapus-pesan').val('');
            $('#hapus-submit').prop('disabled', false).text('Hapus Permanen');
            $('#modal-hapus').modal('show');
            setTimeout(() => $('#hapus-pin').trigger('focus'), 400);
        }

        async function submitDeleteTransaction() {
            if (!hapusTarget) return;

            const pin = ($('#hapus-pin').val() || '').trim();
            const message = ($('#hapus-pesan').val() || '').trim();

            if (!pin) {
                notificationAlert('error', 'Gagal', 'PIN tidak boleh kosong!');
                return;
            }
            if (!message) {
                notificationAlert('error', 'Gagal', 'Alasan penghapusan tidak boleh kosong!');
                return;
            }

            const $btn = $('#hapus-submit');
            $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin mr-1"></i> Menghapus...');

            const res = await renderAPI('DELETE', '{{ route('tb.kasir.delete') }}', {
                public_id: hapusTarget.id,
                deleted_by: POS_USER_ID,
                toko_id: hapusTarget.tokoId,
                message: message,
                pin: pin
            }).then(r => r).catch(e => e.response);

            if (res?.status == 200) {
                $('#modal-hapus').modal('hide');
                $('#modal-detail').modal('hide');

                if (hapusTarget.id === lastKasirPublicId) {
                    $('#pos-success-banner').addClass('d-none');
                    lastKasirPublicId = null;
                }

                notificationAlert('success', 'Pemberitahuan', res.data.message);
                setTimeout(() => loadHistory(histPage), 400);
            } else {
                notificationAlert('error', 'Gagal', res?.data?.message || 'Terjadi kesalahan.');
                $btn.prop('disabled', false).text('Hapus Permanen');
            }
        }

        $(document).on('keydown', '#hapus-pin', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                submitDeleteTransaction();
            }
        });

        function getTanggalPayload() {
            const now = new Date();
            const jam = `${pad2(now.getHours())}:${pad2(now.getMinutes())}:${pad2(now.getSeconds())}`;
            let t = ($('#pos-tanggal').val() || '').trim() || ymd(now);

            if (/^\d{4}-\d{2}-\d{2}$/.test(t)) return `${t} ${jam}`; // hanya tanggal
            if (/^\d{4}-\d{2}-\d{2} \d{2}:\d{2}$/.test(t)) return `${t}:${pad2(now.getSeconds())}`; // tanpa detik
            return t;
        }
        // Tutup modal untuk Bootstrap 4 (data-dismiss) maupun Bootstrap 5 (data-bs-dismiss)
        $(document).on('click', '[data-dismiss="modal"], [data-bs-dismiss="modal"]', function(e) {
            e.preventDefault();
            const $modal = $(this).closest('.modal');

            if ($.fn.modal) {
                $modal.modal('hide');
            } else {
                // cadangan kalau plugin jQuery modal tidak tersedia
                $modal.removeClass('show').hide();
                $('.modal-backdrop').remove();
                $('body').removeClass('modal-open').css('padding-right', '');
            }
        });
    </script>
@endsection
