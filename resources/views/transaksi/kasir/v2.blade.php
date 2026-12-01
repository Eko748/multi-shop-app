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
            max-height: 260px;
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
            max-height: 320px;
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
            padding: 9px 12px;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.15s ease;
        }

        .pos-method-btn.active {
            background: var(--pos-primary);
            border-color: var(--pos-primary);
            color: #ffffff;
        }

        .pos-quick-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 6px;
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

                                <!-- AREA KAMERA -->
                                <div class="pos-camera-box mb-3" id="pos-camera-container">
                                    <div id="pos-camera-reader" class="d-none"></div>
                                    <div class="pos-camera-placeholder" id="pos-camera-placeholder">
                                        <i class="fa fa-camera fa-2x mb-2 d-block"></i>
                                        <div class="font-weight-bold">Kamera Scanner Siap</div>
                                        <small>Klik <strong>Buka Kamera</strong> untuk memindai QR/Barcode langsung dari
                                            kamera device, atau langsung scan menggunakan scanner USB.</small>
                                    </div>
                                </div>

                                <!-- TANGGAL & MEMBER -->
                                <div class="row mb-3">
                                    <div class="col-md-6 mb-2 mb-md-0">
                                        <label class="pos-label" for="pos-tanggal">Tanggal Nota</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text bg-white"><i
                                                        class="fa fa-calendar text-success"></i></span>
                                            </div>
                                            <input type="text" id="pos-tanggal" class="form-control" readonly>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="pos-label" for="pos-member">Member (Opsional)</label>
                                        <select id="pos-member" class="form-control" style="width: 100%;">
                                            <option value="guest" selected>Guest</option>
                                        </select>
                                    </div>
                                </div>

                                <!-- INPUT QR MANUAL / USB SCANNER -->
                                <div class="mb-3">
                                    <label class="pos-label" for="pos-scan-input">Scan / Input Kode QR atau
                                        Barcode</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text bg-white"><i
                                                    class="fa fa-search text-muted"></i></span>
                                        </div>
                                        <input type="text" id="pos-scan-input" class="form-control"
                                            placeholder="Scan atau ketik kode QR / Barcode lalu Enter..." autofocus>
                                        <div class="input-group-append">
                                            <button type="button" class="btn btn-success font-weight-bold px-3"
                                                onclick="handleManualScan()">
                                                Scan
                                            </button>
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
                                        <button type="button" class="btn btn-xs btn-outline-light"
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
                                <div class="d-flex mb-3" style="gap: 8px;">
                                    <button type="button" class="pos-method-btn active" id="btn-metode-cash"
                                        onclick="setMetode('cash')">
                                        <i class="fa fa-money-bill-wave mr-1"></i> Cash
                                    </button>
                                    <button type="button" class="pos-method-btn" id="btn-metode-cashless"
                                        onclick="setMetode('cashless')">
                                        <i class="fa fa-credit-card mr-1"></i> Cashless
                                    </button>
                                </div>

                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <label class="pos-label mb-0" for="pos-nominal-bayar">Nominal Bayar (Rp)</label>
                                    <a href="javascript:void(0)" onclick="setUangPas()"
                                        class="text-success font-weight-bold" style="font-size: 12px;">
                                        Uang Pas (<span id="pos-uang-pas-label">Rp 0</span>)
                                    </a>
                                </div>
                                <input type="number" min="0" id="pos-nominal-bayar"
                                    class="form-control font-weight-bold mb-2" value="0"
                                    oninput="updatePaymentSummary()" style="font-size: 16px;">

                                <div class="pos-quick-grid mb-3">
                                    <button type="button" class="pos-quick-btn" onclick="setUangPas()">Pas</button>
                                    <button type="button" class="pos-quick-btn"
                                        onclick="addNominalBayar(10000)">10rb</button>
                                    <button type="button" class="pos-quick-btn"
                                        onclick="addNominalBayar(20000)">20rb</button>
                                    <button type="button" class="pos-quick-btn"
                                        onclick="addNominalBayar(50000)">50rb</button>
                                    <button type="button" class="pos-quick-btn"
                                        onclick="addNominalBayar(100000)">100rb</button>
                                    <button type="button" class="pos-quick-btn"
                                        onclick="addNominalBayar(200000)">200rb</button>
                                </div>

                                <div class="d-flex justify-content-between align-items-center mb-3 px-2 py-2 rounded"
                                    style="background: #f1f5f9;">
                                    <span class="font-weight-bold text-dark" style="font-size: 13px;">Kembalian</span>
                                    <strong id="pos-kembalian-label" style="font-size: 16px;" class="text-success">Rp
                                        0</strong>
                                </div>

                                <button type="button" id="pos-submit-btn" class="pos-pay-btn"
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
                <div class="pos-card p-3">
                    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap" style="gap: 10px;">
                        <h5 class="m-0 font-weight-bold text-dark">
                            <i class="fa fa-history text-success mr-1"></i> Riwayat Transaksi Kasir
                        </h5>
                        <div class="d-flex align-items-center" style="gap: 8px;">
                            <input type="text" id="history-search" class="form-control form-control-sm"
                                placeholder="Cari no. nota / member..." style="width: 220px;">
                            <button type="button" class="btn btn-sm btn-success" onclick="loadHistory()">
                                <i class="fa fa-sync-alt"></i> Muat Ulang
                            </button>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover table-bordered mb-0" style="font-size: 13px;">
                            <thead style="background: #ecfdf5; color: #166534;">
                                <tr>
                                    <th>No</th>
                                    <th>Tanggal</th>
                                    <th>Nota</th>
                                    <th>Member</th>
                                    <th>Metode</th>
                                    <th class="text-right">Qty</th>
                                    <th class="text-right">Total</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="history-tbody">
                                <tr>
                                    <td colspan="8" class="text-center text-muted py-4">Memuat riwayat...</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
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
        const POS_TOKO_ID = {{ (int) session('active_toko_id', auth()->user()->toko_id ?? 0) }};
        const POS_USER_ID = {{ (int) auth()->user()->id }};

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

            const qrMatch = plain.match(/QR-[A-Za-z0-9]+/i);
            return {
                nama: nama || plain || 'Barang',
                qr: qrMatch ? qrMatch[0] : '',
                plain: plain
            };
        }

        function switchPosTab(tab) {
            if (tab === 'pos') {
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
                loadHistory();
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
                    loadHistory();
                }
            });

            loadHistory();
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
            if (!POS_TOKO_ID || POS_TOKO_ID <= 0) {
                notificationAlert('warning', 'Pilih Toko', 'Pilih toko spesifik di header sebelum bertransaksi.');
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

                const existing = cartItems.find(i => i.barang_id == data.id);
                if (existing) {
                    if (existing.qty >= maxQty) {
                        setScanFeedback(`⚠️ Qty maksimal (${maxQty})`, 'text-warning');
                        return;
                    }
                    existing.qty += 1;
                } else {
                    const priceOptions = Array.isArray(data.is_member_price) && data.is_member_price.length ?
                        data.is_member_price : [{
                            id: 0,
                            text: 'Rp 0'
                        }];

                    cartItems.push({
                        barang_id: data.id,
                        lookup_code: code, // <- baru: kode yang dipakai untuk mencari ulang harga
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
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <div>
                                    <div class="font-weight-bold text-dark" style="font-size: 13px;">${escapeHtml(item.nama)}</div>
                                        ${item.qr ? `<small class="text-muted">${escapeHtml(item.qr)}</small>` : ''}
                                    <div class="d-flex align-items-center mt-1" style="gap: 8px;">
                                        <small class="text-muted">@ ${formatRupiah(item.harga)}</small>
                                        <span class="badge" style="background:#dcfce7;color:#166534;">Stok: ${item.max_qty}</span>
                                    </div>
                                </div>
                                <button type="button" class="btn btn-sm text-danger p-0" onclick="removeCartItem(${idx})" title="Hapus">
                                    <i class="fa fa-trash-alt"></i>
                                </button>
                            </div>
                            <div class="d-flex justify-content-between align-items-center" style="gap: 8px;">
                                <div class="pos-qty-control">
                                    <button type="button" class="pos-qty-btn" onclick="changeCartQty(${idx}, -1)">−</button>
                                    <input type="number" class="pos-qty-input" value="${item.qty}" min="1" max="${item.max_qty}"
                                        onchange="setCartQty(${idx}, this.value)">
                                    <button type="button" class="pos-qty-btn" onclick="changeCartQty(${idx}, 1)">+</button>
                                </div>
                                <select class="form-control form-control-sm" style="max-width: 170px;"
                                    onchange="changeCartPrice(${idx}, this.value)">
                                    ${optionsHtml}
                                </select>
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
            $('#pos-nominal-bayar').val(0);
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

        function setUangPas() {
            const {
                totalNominal
            } = getTotals();
            $('#pos-nominal-bayar').val(totalNominal);
            updatePaymentSummary();
        }

        function addNominalBayar(amount) {
            const current = parseFloat($('#pos-nominal-bayar').val()) || 0;
            $('#pos-nominal-bayar').val(current + amount);
            updatePaymentSummary();
        }

        function updatePaymentSummary() {
            const {
                totalQty,
                totalNominal
            } = getTotals();
            const bayar = parseFloat($('#pos-nominal-bayar').val()) || 0;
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
        }

        async function submitPosTransaction() {
            if (!POS_TOKO_ID || POS_TOKO_ID <= 0) {
                notificationAlert('warning', 'Pilih Toko',
                    'Pilih toko spesifik di header sebelum menyimpan transaksi.');
                return;
            }
            if (cartItems.length === 0) {
                notificationAlert('warning', 'Keranjang Kosong', 'Tambahkan minimal 1 barang terlebih dahulu.');
                return;
            }

            const {
                totalQty,
                totalNominal
            } = getTotals();
            const totalBayar = parseFloat($('#pos-nominal-bayar').val()) || 0;

            if (totalBayar < totalNominal) {
                notificationAlert('warning', 'Nominal Kurang', 'Nominal bayar tidak boleh kurang dari total tagihan.');
                return;
            }

            const payload = {
                toko_id: POS_TOKO_ID,
                created_by: POS_USER_ID,
                member_id: $('#pos-member').val() || 'guest',
                metode: selectedMetode,
                tanggal: $('#pos-tanggal').val(),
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
                        if (d?.nota) {
                            $('#banner-title').text('Transaksi Tersimpan · ' + d.nota);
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
                $btn.prop('disabled', false).html('<i class="fa fa-check-circle mr-1"></i> Bayar & Simpan Transaksi');
            }
        }

        async function loadHistory() {
            try {
                const res = await renderAPI('GET', '{{ route('tb.kasir.get') }}', {
                    page: 1,
                    limit: 20,
                    ascending: 0,
                    toko_id: POS_TOKO_ID || 'all',
                    role_id: {{ (int) auth()->user()->role_id }},
                    search: $('#history-search').val() || ''
                });

                const items = res?.data?.data?.item || [];
                $('#pos-history-count-badge').text(items.length);

                if (items.length === 0) {
                    $('#history-tbody').html(
                        '<tr><td colspan="8" class="text-center text-muted py-4">Belum ada data transaksi.</td></tr>'
                    );
                    return;
                }

                $('#history-tbody').html(items.map((row, idx) => `
                    <tr>
                        <td>${idx + 1}</td>
                        <td>${row.tanggal || '-'}</td>
                        <td><strong>${row.nota || '-'}</strong></td>
                        <td>${row.nama_member || 'Guest'}</td>
                        <td><span class="badge badge-light border">${row.metode || '-'}</span></td>
                        <td class="text-right">${row.total_qty || 0}</td>
                        <td class="text-right font-weight-bold">${row.format_total_nominal || formatRupiah(row.total_nominal)}</td>
                        <td class="text-center">
                            <button type="button" class="btn btn-xs btn-info" onclick="printStrukV2('${row.id}')" title="Cetak Struk">
                                <i class="fa fa-print"></i>
                            </button>
                        </td>
                    </tr>
                `).join(''));
            } catch (e) {
                $('#history-tbody').html(
                    '<tr><td colspan="8" class="text-center text-danger py-4">Gagal memuat riwayat.</td></tr>');
            }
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
            return res?.data?.data || null;
        }

        function buildStrukHtml(d) {
            const details = d.details || [];

            const subtotal = details.reduce((s, i) =>
                s + (parseFloat(i.subtotal) || ((parseFloat(i.qty) || 0) * (parseFloat(i.nominal) || 0))), 0);
            const totalQty = details.reduce((s, i) => s + (parseInt(i.qty, 10) || 0), 0);
            const diskon = parseFloat(d.diskon ?? d.total_diskon ?? 0) || 0;
            const total = parseFloat(d.total_nominal) || Math.max(subtotal - diskon, 0);
            const bayar = parseFloat(d.total_bayar) || total;
            const kembali = Math.max(bayar - total, 0);

            const rows = details.map(i => {
                const qty = parseInt(i.qty, 10) || 0;
                const harga = parseFloat(i.nominal) || 0;
                const sub = parseFloat(i.subtotal) || qty * harga;
                const nama = parseProductText(i.nama_barang || i.barang || '-').nama;
                return `
            <div class="struk-item-name">${escapeHtml(nama)}</div>
            <div class="struk-row">
                <span>${qty} x ${formatRupiah(harga)}</span>
                <span class="v">${formatRupiah(sub)}</span>
            </div>`;
            }).join('');

            return `
        <div class="struk-center">
            <div class="struk-title">${escapeHtml(d.nama_toko || 'STRUK KASIR')}</div>
            <div class="struk-sub">${escapeHtml(d.alamat_toko || d.alamat || '')}</div>
        </div>
        <hr class="struk-hr">
        <div class="struk-row"><span>Nota</span><strong class="v">${escapeHtml(d.nota || '-')}</strong></div>
        <div class="struk-row"><span>Tanggal</span><span class="v">${escapeHtml(formatTanggalStruk(d.tanggal))}</span></div>
        <div class="struk-row"><span>Kasir</span><span class="v">${escapeHtml(d.kasir || d.nama_kasir || d.created_by_name || '-')}</span></div>
        <div class="struk-row"><span>Member</span><strong class="v">${escapeHtml(d.nama_member || 'Guest')}</strong></div>
        <hr class="struk-hr">
        ${rows}
        <hr class="struk-hr">
        <div class="struk-row"><span>Subtotal (${totalQty} qty)</span><span class="v">${formatRupiah(subtotal)}</span></div>
        <div class="struk-row"><span>Diskon</span><span class="v">${formatRupiah(diskon)}</span></div>
        <hr class="struk-hr">
        <div class="struk-row struk-total"><span>TOTAL</span><span class="v">${formatRupiah(total)}</span></div>
        <div class="struk-row"><span>Bayar</span><span class="v">${formatRupiah(bayar)}</span></div>
        <div class="struk-row"><span>Kembalian</span><span class="v">${formatRupiah(kembali)}</span></div>
        <hr class="struk-hr">
        <div class="struk-center" style="font-size:11px;color:#475569;">Terima kasih telah berbelanja</div>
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
        <html><head><title>Struk ${escapeHtml(lastStrukData?.nota || '')}</title>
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
                filename: `Struk-${lastStrukData?.nota || 'kasir'}.pdf`,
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
    </script>
@endsection
