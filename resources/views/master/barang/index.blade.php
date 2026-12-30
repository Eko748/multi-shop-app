@extends('layouts.main')

@section('title')
    Data Barang
@endsection

@section('css')
    <link rel="stylesheet" href="{{ asset('css/table.css') }}">
    <link rel="stylesheet" href="{{ asset('css/sweetalert2.css') }}">
    <style>
        .brg-card {
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 1px 4px rgba(15, 23, 42, 0.04);
        }

        .brg-toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.65rem;
            padding: 0.65rem 1rem;
            background: #ffffff;
            border-bottom: 1px solid #e2e8f0;
            flex-wrap: wrap;
        }

        .brg-toolbar-left,
        .brg-toolbar-right {
            display: flex;
            align-items: center;
            gap: 0.45rem;
            flex-wrap: wrap;
        }

        .brg-toolbar .btn,
        .brg-toolbar .form-control {
            height: 36px !important;
            min-height: 36px !important;
            font-size: 0.82rem !important;
            border-radius: 7px !important;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0 0.78rem;
            font-weight: 600;
        }

        .brg-limit-select {
            width: 74px !important;
            min-width: 74px;
            padding: 0 0.45rem !important;
            border-color: #cbd5e1 !important;
            color: #1e293b;
        }

        .brg-search-wrap {
            position: relative;
            width: 230px;
        }

        .brg-search-wrap i {
            position: absolute;
            left: 0.7rem;
            top: 50%;
            transform: translateY(-50%);
            font-size: 0.78rem;
            color: #94a3b8;
            pointer-events: none;
        }

        .brg-search-wrap .form-control {
            width: 100%;
            padding-left: 2rem !important;
            border-color: #cbd5e1 !important;
            font-weight: 400;
        }

        .brg-search-wrap .form-control:focus,
        .brg-limit-select:focus {
            border-color: #059669 !important;
            box-shadow: 0 0 0 3px rgba(5, 150, 105, 0.12) !important;
        }

        .brg-filter-drawer {
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            padding: 0.65rem 1rem;
        }

        .brg-table {
            font-size: 0.83rem;
            border-collapse: separate;
            border-spacing: 0;
        }

        .brg-table thead tr.tb-head th {
            background-color: #f1f5f9;
            color: #334155;
            font-size: 0.74rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.03em;
            border-top: 0;
            border-bottom: 1px solid #cbd5e1;
            padding: 0.55rem 0.55rem !important;
            white-space: nowrap;
            vertical-align: middle !important;
        }

        .brg-table tbody td {
            padding: 0.45rem 0.55rem !important;
            vertical-align: middle !important;
            border-bottom: 1px solid #eef2f7;
            font-variant-numeric: tabular-nums;
        }

        .brg-table tbody tr:hover td {
            background-color: #f0fdf4 !important;
        }

        .brg-col-fit {
            width: 1% !important;
            white-space: nowrap !important;
        }

        .brg-nama-col {
            min-width: 220px;
            max-width: 420px;
            width: 100%;
        }

        .brg-nama-wrap {
            display: flex;
            align-items: center;
            gap: 0.35rem;
            width: 100%;
            min-width: 0;
        }

        .brg-nama-text {
            flex: 1 1 auto;
            min-width: 0;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            line-height: 1.35;
        }

        .brg-nama-wrap.is-expanded {
            align-items: flex-start;
        }

        .brg-nama-wrap.is-expanded .brg-nama-text {
            white-space: normal;
            overflow-wrap: anywhere;
            word-break: break-word;
            text-overflow: clip;
        }

        .brg-nama-toggle {
            display: none;
            flex: 0 0 auto;
            width: 20px;
            height: 20px;
            padding: 0;
            border: 1px solid #cbd5e1;
            border-radius: 5px;
            background: #f1f5f9;
            color: #475569;
            align-items: center;
            justify-content: center;
            font-size: 0.62rem;
            line-height: 1;
            cursor: pointer;
            transition: background-color 0.15s ease, color 0.15s ease, border-color 0.15s ease;
        }

        .brg-nama-toggle.is-visible {
            display: inline-flex;
        }

        .brg-nama-toggle:hover {
            background: #059669;
            border-color: #059669;
            color: #ffffff;
        }

        .brg-nama-wrap.is-expanded .brg-nama-toggle {
            background: #d1fae5;
            border-color: #10b981;
            color: #065f46;
            margin-top: 1px;
        }

        .brg-code-cell {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            gap: 2px;
        }

        .brg-code-cell img {
            border-radius: 3px;
            background: #ffffff;
            padding: 1px;
        }

        .brg-code-cell .view-barcode,
        .brg-qr-code {
            font-family: 'Consolas', 'Courier New', monospace;
            font-size: 0.74rem;
            font-weight: 600;
        }

        .brg-badge-garansi {
            display: inline-flex;
            align-items: center;
            gap: 0.28rem;
            padding: 0.2rem 0.5rem;
            border-radius: 999px;
            font-size: 0.72rem;
            font-weight: 700;
            white-space: nowrap;
        }

        .brg-badge-garansi.is-yes {
            background: #dcfce7;
            color: #166534;
            border: 1px solid #bbf7d0;
        }

        .brg-badge-garansi.is-no {
            background: #f1f5f9;
            color: #64748b;
            border: 1px solid #e2e8f0;
        }

        /* Modern Action Buttons */
        .brg-act-group {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.3rem;
            flex-wrap: nowrap;
        }

        .brg-act-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.28rem;
            height: 29px;
            padding: 0 0.55rem;
            font-size: 0.74rem;
            font-weight: 600;
            border-radius: 6px;
            border: 1px solid transparent;
            background: #f8fafc;
            cursor: pointer;
            transition: all 0.15s ease;
            white-space: nowrap;
            text-decoration: none !important;
        }

        .brg-act-btn i {
            font-size: 0.72rem;
        }

        .brg-act-detail {
            background: #eff6ff;
            border-color: #bfdbfe;
            color: #1d4ed8;
        }

        .brg-act-detail:hover {
            background: #2563eb;
            border-color: #2563eb;
            color: #ffffff;
        }

        .brg-act-edit {
            background: #fffbeb;
            border-color: #fde68a;
            color: #b45309;
        }

        .brg-act-edit:hover {
            background: #d97706;
            border-color: #d97706;
            color: #ffffff;
        }

        .brg-act-del {
            background: #fef2f2;
            border-color: #fecaca;
            color: #dc2626;
        }

        .brg-act-del:hover {
            background: #dc2626;
            border-color: #dc2626;
            color: #ffffff;
        }

        .brg-act-print {
            background: #ecfdf5;
            border-color: #a7f3d0;
            color: #047857;
            height: 30px;
            padding: 0 0.75rem;
        }

        .brg-act-print:hover {
            background: #059669;
            border-color: #059669;
            color: #ffffff;
        }

        .brg-footer {
            padding: 0.6rem 1rem !important;
            border-top: 1px solid #e2e8f0;
            background: #ffffff;
            font-size: 0.8rem;
            color: #475569;
        }

        /* Skeleton loading */
        .brg-skel {
            display: inline-block;
            height: 13px;
            border-radius: 5px;
            background: linear-gradient(90deg, #e2e8f0 25%, #f1f5f9 50%, #e2e8f0 75%);
            background-size: 200% 100%;
            animation: brg-shimmer 1.2s ease-in-out infinite;
            vertical-align: middle;
        }

        .brg-skel-btn {
            width: 58px;
            height: 28px;
            border-radius: 6px;
        }

        @keyframes brg-shimmer {
            0% { background-position: 200% 0; }
            100% { background-position: -200% 0; }
        }

        /* Modal polish */
        .brg-modal .modal-content {
            border: 0;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 20px 50px rgba(15, 23, 42, 0.22);
        }

        .brg-modal .modal-header {
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            padding: 0.85rem 1.2rem;
            align-items: center;
        }

        .brg-modal .modal-title {
            font-size: 0.96rem;
            font-weight: 700;
            color: #0f172a;
            display: flex;
            align-items: center;
            gap: 0.45rem;
        }

        .brg-modal .modal-body {
            padding: 1.15rem 1.25rem;
        }

        .brg-modal .modal-footer {
            background: #f8fafc;
            border-top: 1px solid #e2e8f0;
            padding: 0.7rem 1.2rem;
        }

        .brg-modal-section {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 9px;
            padding: 0.95rem 1rem 0.45rem;
        }

        .brg-form-switch-box {
            height: 38px;
            display: flex;
            align-items: center;
            gap: 0.65rem;
            padding: 0 0.75rem;
            border: 1px solid #cbd5e1;
            border-radius: 7px;
            background: #ffffff;
        }

        .brg-detail-table {
            font-size: 0.83rem;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            overflow: hidden;
            margin-bottom: 0;
        }

        .brg-detail-table thead tr.tb-head th {
            background: #f1f5f9;
            color: #334155;
            font-size: 0.74rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.03em;
            border-bottom: 1px solid #cbd5e1;
            padding: 0.55rem 0.7rem !important;
        }

        .brg-detail-table tbody td {
            padding: 0.55rem 0.7rem !important;
            vertical-align: middle !important;
            font-variant-numeric: tabular-nums;
        }

        .brg-stok-pill {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 34px;
            padding: 0.16rem 0.5rem;
            border-radius: 999px;
            font-weight: 700;
            font-size: 0.76rem;
            background: #dcfce7;
            color: #166534;
        }

        .brg-print-info {
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            border-radius: 8px;
            padding: 0.65rem 0.8rem;
            margin-bottom: 0.9rem;
            font-size: 0.8rem;
            color: #14532d;
        }

        .brg-print-info-name {
            font-weight: 700;
            margin-bottom: 0.2rem;
            word-break: break-word;
        }

        @media (max-width: 767.98px) {
            .brg-toolbar {
                flex-direction: column;
                align-items: stretch;
            }

            .brg-toolbar-left,
            .brg-toolbar-right {
                width: 100%;
            }

            .brg-search-wrap {
                flex: 1 1 auto;
                width: auto;
            }
        }
    </style>
@endsection

@section('content')
    <div class="pcoded-main-container brg-page">
        <div class="pcoded-content pt-1 mt-1">
            @include('components.breadcrumbs')
            <div class="row">
                <div class="col-xl-12">
                    <div class="card brg-card m-0">
                        <div class="brg-toolbar">
                            <div class="brg-toolbar-left">
                                @if (hasAnyPermission(['POST /barang/post']))
                                    <button type="button" class="btn btn-primary" id="btn-add-data"
                                        onclick="openAddModal()">
                                        <i class="fa fa-circle-plus mr-1"></i> Tambah Data
                                    </button>
                                @endif
                                <button class="btn-dynamic btn btn-outline-primary" type="button"
                                    data-toggle="collapse" data-target="#filter-collapse" aria-expanded="false"
                                    aria-controls="filter-collapse">
                                    <i class="fa fa-filter mr-1"></i> Filter
                                </button>
                                <button class="btn btn-danger" type="button" id="btn-cetak-pdf"
                                    onclick="cetakPdfAllBarang()">
                                    <i class="fa fa-file-pdf mr-1"></i> Cetak PDF
                                </button>
                            </div>

                            <div class="brg-toolbar-right">
                                <select name="limitPage" id="limitPage" class="form-control brg-limit-select"
                                    title="Jumlah baris per halaman">
                                    <option value="30">30</option>
                                    <option value="40">40</option>
                                    <option value="50">50</option>
                                    <option value="60">60</option>
                                    <option value="70">70</option>
                                    <option value="80">80</option>
                                    <option value="90">90</option>
                                    <option value="100">100</option>
                                    <option value="150">150</option>
                                    <option value="200">200</option>
                                </select>
                                <div class="brg-search-wrap">
                                    <i class="fa fa-search"></i>
                                    <input id="tb-search" class="tb-search form-control" type="search" name="search"
                                        placeholder="Cari nama barang..." aria-label="search">
                                </div>
                            </div>
                        </div>

                        <div class="content">
                            <div class="collapse" id="filter-collapse">
                                <div class="brg-filter-drawer">
                                    <form id="custom-filter" class="row g-2 align-items-end m-0">
                                        <div class="col-md-4 px-1 mb-2 mb-md-0">
                                            <select class="form-control select2" id="jenis_barang" name="jenis_barang"
                                                style="width: 100%;"></select>
                                        </div>
                                        <div class="col-auto px-1">
                                            <button class="btn btn-info" id="tb-filter" type="submit">
                                                <i class="fa fa-magnifying-glass mr-1"></i> Cari
                                            </button>
                                        </div>
                                        <div class="col-auto px-1">
                                            <button type="button" class="btn btn-secondary" id="tb-reset">
                                                <i class="fa fa-rotate mr-1"></i> Reset
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                            <div class="card-body p-0">
                                <div class="table-responsive table-scroll-wrapper">
                                    <table class="table brg-table m-0">
                                        <thead>
                                            <tr class="tb-head">
                                                <th class="text-center brg-col-fit">No</th>
                                                <th class="brg-col-fit">ID</th>
                                                <th class="brg-col-fit">Barcode</th>
                                                <th class="brg-col-fit">QR Code</th>
                                                <th class="brg-nama-col">Barang</th>
                                                <th class="brg-col-fit">Jenis</th>
                                                <th class="brg-col-fit">Brand</th>
                                                <th class="text-center brg-col-fit">Garansi</th>
                                                <th class="text-center brg-col-fit">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody id="listData">
                                        </tbody>
                                    </table>
                                </div>
                                <div class="brg-footer d-flex flex-column flex-md-row justify-content-between align-items-center">
                                    <div class="text-center text-md-start mb-2 mb-md-0">
                                        Menampilkan <strong class="text-dark" id="countPage">0</strong> dari <strong
                                            class="text-dark" id="totalPage">0</strong> data
                                    </div>
                                    <nav class="text-center text-md-end">
                                        <ul class="pagination justify-content-center justify-content-md-end m-0"
                                            id="pagination-js">
                                        </ul>
                                    </nav>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal fade brg-modal" id="modal-form" tabindex="-1" role="dialog" aria-labelledby="modal-form-label"
            aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalLabel">Tambah Data Barang</h5>
                        <button type="button" class="btn-close reset-all close" data-bs-dismiss="modal"
                            aria-label="Close"><i class="fa fa-xmark"></i></button>
                    </div>
                    <div class="modal-body">
                        <form id="form-data">
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" aria-label="Close"><i
                                class="fa fa-times mr-1"></i>Tutup</button>
                        <button type="submit" form="form-data" class="btn btn-success" id="save-btn">Simpan</button>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal fade brg-modal" id="modal-detail" tabindex="-1" role="dialog" aria-labelledby="modal-form-label"
            aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalDetail">Detail Data Barang</h5>
                        <button type="button" class="btn-close reset-all close" data-bs-dismiss="modal"
                            aria-label="Close"><i class="fa fa-xmark"></i></button>
                    </div>
                    <div class="modal-body">
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped brg-detail-table">
                                <thead class="thead-light">
                                    <tr class="tb-head">
                                        <th class="text-center brg-col-fit">No</th>
                                        <th>Tanggal Masuk</th>
                                        <th class="text-center brg-col-fit">Stok</th>
                                        <th class="text-right brg-col-fit">Harga Beli</th>
                                        <th class="text-right brg-col-fit">Riwayat HPP</th>
                                        <th class="text-center brg-col-fit">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody id="detail-data"></tbody>
                            </table>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" aria-label="Close"><i
                                class="fa fa-times mr-1"></i>Tutup</button>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal fade brg-modal" id="modal-print-form" tabindex="-1" role="dialog" aria-labelledby="modal-form-label"
            aria-hidden="true">
            <div class="modal-dialog modal-sm modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modal-print-title"><i class="fa fa-print text-success"></i> Print QR Code</h5>
                        <button type="button" class="btn-close reset-all close" data-bs-dismiss="modal"
                            aria-label="Close"><i class="fa fa-xmark"></i></button>
                    </div>
                    <div class="modal-body">
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal" aria-label="Close"><i
                                class="fa fa-times mr-1"></i>Tutup</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="barcodePreview"
        style="
    display:none;
    position:fixed;
    inset:0;
    background:rgba(15,23,42,.68);
    z-index:9999;
    align-items:center;
    justify-content:center;
">
        <div class="brg-preview-box"
            style="
        background:#fff;
        padding:20px;
        padding-top:44px;
        border-radius:12px;
        max-width:90vw;
        max-height:90vh;
        box-shadow:0 20px 50px rgba(0,0,0,.35);
        position:relative;
    ">
            <button onclick="closeBarcodePreview()"
                style="
            position:absolute;
            top:10px;
            right:12px;
            border:none;
            background:#f1f5f9;
            color:#334155;
            width:28px;
            height:28px;
            border-radius:50%;
            font-size:14px;
            cursor:pointer;
        ">✕</button>

            <img id="barcodePreviewImg" src=""
                style="
            max-width:100%;
            max-height:76vh;
            display:block;
            margin:auto;
        ">
        </div>
    </div>
@endsection

@section('asset_js')
    <script src="{{ asset('js/pagination.js') }}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
@endsection

@section('js')
    <script>
        let title = 'Barang';
        let defaultLimitPage = 30;
        let currentPage = 1;
        let totalPage = 1;
        let defaultAscending = 0;
        let defaultSearch = '';
        let customFilter = {};
        let selectOptions = [{
                id: '#jenis_barang',
                isUrl: '{{ route('master.jenisBarang') }}',
                placeholder: 'Pilih Jenis Barang',
            },
            {
                id: '#jenis_barang_id',
                isUrl: '{{ route('master.jenisBarang') }}',
                placeholder: 'Pilih Jenis Barang',
                isModal: '#modal-form',
            },
            {
                id: '#brand_id',
                isUrl: '{{ route('master.brand') }}',
                placeholder: 'Pilih Brand',
                isModal: '#modal-form',
            }
        ];

        function escapeHtmlAttr(str) {
            return String(str ?? '')
                .replace(/&/g, '&amp;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#39;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;');
        }

        function syncBrgNamaOverflowButtons() {
            document.querySelectorAll('#listData .brg-nama-wrap').forEach((wrap) => {
                const textEl = wrap.querySelector('.brg-nama-text');
                const btn = wrap.querySelector('.brg-nama-toggle');
                if (!textEl || !btn) return;
                if (wrap.classList.contains('is-expanded')) {
                    btn.classList.add('is-visible');
                    return;
                }
                btn.classList.toggle('is-visible', textEl.scrollWidth > textEl.clientWidth + 1);
            });
        }

        $(document).off('click', '.brg-nama-toggle').on('click', '.brg-nama-toggle', function(e) {
            e.stopPropagation();
            const $btn = $(this);
            const $wrap = $btn.closest('.brg-nama-wrap');
            const expanded = $wrap.toggleClass('is-expanded').hasClass('is-expanded');
            const $icon = $btn.find('i');
            if (expanded) {
                $icon.removeClass('fa-chevron-down').addClass('fa-chevron-up');
                $btn.attr('title', 'Ringkas nama barang').attr('aria-label', 'Ringkas nama barang');
            } else {
                $icon.removeClass('fa-chevron-up').addClass('fa-chevron-down');
                $btn.attr('title', 'Tampilkan nama lengkap').attr('aria-label', 'Tampilkan nama lengkap');
            }
        });

        let brgResizeTimer = null;
        $(window).on('resize', function() {
            clearTimeout(brgResizeTimer);
            brgResizeTimer = setTimeout(syncBrgNamaOverflowButtons, 150);
        });

        function renderBarangSkeleton(rowCount = 10) {
            const count = Math.min(Math.max(parseInt(rowCount, 10) || 10, 6), 15);
            let html = '';
            for (let i = 0; i < count; i++) {
                const nameW = 150 + ((i * 29) % 100);
                html += `
                    <tr>
                        <td class="text-center"><span class="brg-skel" style="width:18px;"></span></td>
                        <td><span class="brg-skel" style="width:36px;"></span></td>
                        <td><span class="brg-skel" style="width:62px;"></span></td>
                        <td><span class="brg-skel" style="width:74px;"></span></td>
                        <td><span class="brg-skel" style="width:${nameW}px;"></span></td>
                        <td><span class="brg-skel" style="width:62px;"></span></td>
                        <td><span class="brg-skel" style="width:48px;"></span></td>
                        <td class="text-center"><span class="brg-skel" style="width:62px;"></span></td>
                        <td class="text-center">
                            <div class="brg-act-group">
                                <span class="brg-skel brg-skel-btn"></span>
                                <span class="brg-skel brg-skel-btn"></span>
                                <span class="brg-skel brg-skel-btn"></span>
                            </div>
                        </td>
                    </tr>`;
            }
            return html;
        }

        async function getListData(limit = 30, page = 1, ascending = 0, search = '', customFilter = {}) {
            $('#listData').html(renderBarangSkeleton(limit));

            let filterParams = {
                ...customFilter
            };

            let getDataRest = await renderAPI(
                'GET',
                '{{ route('master.getbarangs') }}', {
                    page: page,
                    limit: limit,
                    ascending: ascending,
                    search: search,
                    toko_id: {{ auth()->user()->toko_id }},
                    ...filterParams
                }
            ).then(function(response) {
                return response;
            }).catch(function(error) {
                let resp = error.response;
                return resp;
            });

            if (getDataRest && getDataRest.status == 200 && Array.isArray(getDataRest.data.data)) {
                let handleDataArray = await Promise.all(
                    getDataRest.data.data.map(async item => await handleData(item))
                );
                await setListData(handleDataArray, getDataRest.data.pagination);
            } else {
                errorMessage = getDataRest?.data?.message;
                let errorRow = `
                            <tr class="text-dark">
                                <th class="text-center" colspan="${$('.tb-head th').length}"> ${errorMessage} </th>
                            </tr>`;
                $('#listData').html(errorRow);
                $('#countPage').text("0 - 0");
                $('#totalPage').text("0");
            }
        }

        async function handleData(data) {
            let edit_button = '';
            let delete_button = '';

            let view_button = data?.barcode_path && data.barcode_path !== "" ?
                `
                <a href="javascript:void(0)"
                class="view-barcode text-info"
                style="text-decoration: underline;"
                title="Preview Barcode ${title}: ${data.nama_barang}"
                onclick="previewBarcode('${data.barcode_path}')">
                ${data.barcode}
                </a>` : ``;

            let gambar_barcode = data?.barcode_path && data.barcode_path !== "" ?
                `
                <div class="brg-code-cell">
                    <img src="${data.barcode_path}" width="54" class="barcode-img" alt="Barcode">
                    <span>${view_button}</span>
                </div>
                ` :
                `<span class="badge badge-secondary">Tidak Ada</span>`;
            let gambar_qrcode = data?.qrcode_path && data.qrcode_path !== "" ?
                `
                <div class="brg-code-cell">
                    <img src="${data.qrcode_path}" width="26" class="qrcode-img" alt="QRCode">
                    <span class="brg-qr-code text-muted">${escapeHtmlAttr(data.qrcode)}</span>
                </div>
                ` :
                `<span class="badge badge-secondary">Tidak Ada</span>`;

            if (hasPermission(['PUT /barang/put'])) {
                edit_button = `
                    <button type="button" class="brg-act-btn brg-act-edit" title="Edit ${escapeHtmlAttr(title)}: ${escapeHtmlAttr(data.nama_barang)}"
                        onClick="openEditModal('${encodeURIComponent(JSON.stringify(data))}')">
                        <i class="fa fa-edit"></i>
                        <span>Edit</span>
                    </button>`;
            }

            let detail_button = `
                <button type="button" class="brg-act-btn brg-act-detail" title="Detail ${escapeHtmlAttr(title)}: ${escapeHtmlAttr(data.nama_barang)}"
                    onClick="openDetailModal('${encodeURIComponent(JSON.stringify(data))}')">
                    <i class="fa fa-folder-open"></i>
                    <span>Detail</span>
                </button>`;

            let download_button = '';
            if (hasPermission(['DELETE /barang/delete'])) {
                delete_button = `
                    <button type="button" class="brg-act-btn brg-act-del hapus-data"
                        data-container="body" data-toggle="tooltip" data-placement="top"
                        title="Hapus ${escapeHtmlAttr(title)}: ${escapeHtmlAttr(data.nama_barang)}"
                        data-id='${data.id}'
                        data-name='${escapeHtmlAttr(data.nama_barang)}'>
                        <i class="fa fa-trash-alt"></i>
                        <span>Hapus</span>
                    </button>`;
            }

            let action_buttons = `
                <div class="brg-act-group">
                    ${detail_button}
                    ${edit_button}
                    ${delete_button}
                </div>`;

            const garansiVal = data?.garansi ?? '';
            const garansiBadge = garansiVal && garansiVal !== 'Tidak Ada'
                ? `<span class="brg-badge-garansi is-yes"><i class="fa fa-shield-halved"></i>${escapeHtmlAttr(garansiVal)}</span>`
                : `<span class="brg-badge-garansi is-no">${garansiVal ? escapeHtmlAttr(garansiVal) : 'Tidak Ada'}</span>`;

            return {
                id: data?.id ?? '-',
                nama_barang: data?.nama_barang_long && String(data.nama_barang_long).trim() !== ""
                    ? String(data.nama_barang_long).trim().replace(/\s+/g, ' ')
                    : (data?.nama_barang && data.nama_barang !== "" ? data.nama_barang : ''),
                barcode: data?.barcode && data.barcode !== "" ? view_button :
                    '<span class="badge badge-danger">Tidak Ada Data</span>',
                nama_jenis_barang: data?.nama_jenis_barang && data.nama_jenis_barang !== "" ? data
                    .nama_jenis_barang : '<span class="badge badge-danger">Tidak Ada Data</span>',
                nama_brand: data?.nama_brand && data.nama_brand !== "" ? data.nama_brand :
                    '<span class="badge badge-danger">Tidak Ada Data</span>',
                garansi: garansiBadge,
                gambar_barcode,
                gambar_qrcode,
                action_buttons,
            };
        }

        async function setListData(dataList, pagination) {
            totalPage = pagination.total_pages;
            currentPage = pagination.current_page;
            let display_from = ((defaultLimitPage * (currentPage - 1)) + 1);
            let display_to = Math.min(display_from + dataList.length - 1, pagination.total);

            let getDataTable = '';
            let classCol = 'align-center text-dark text-wrap';
            dataList.forEach((element, index) => {
                const namaHtml = element.nama_barang
                    ? `<div class="brg-nama-wrap">
                            <span class="brg-nama-text" title="${escapeHtmlAttr(element.nama_barang)}">${escapeHtmlAttr(element.nama_barang)}</span>
                            <button type="button" class="brg-nama-toggle" title="Tampilkan nama lengkap" aria-label="Tampilkan nama lengkap">
                                <i class="fa fa-chevron-down"></i>
                            </button>
                       </div>`
                    : '<span class="badge badge-danger">Tidak Ada Data</span>';

                getDataTable += `
                    <tr class="text-dark">
                        <td class="text-center brg-col-fit text-muted">${display_from + index}.</td>
                        <td class="brg-col-fit font-weight-bold text-primary">${element.id}</td>
                        <td class="brg-col-fit">${element.gambar_barcode}</td>
                        <td class="brg-col-fit">${element.gambar_qrcode}</td>
                        <td class="brg-nama-col font-weight-medium">${namaHtml}</td>
                        <td class="brg-col-fit">${element.nama_jenis_barang}</td>
                        <td class="brg-col-fit">${element.nama_brand}</td>
                        <td class="text-center brg-col-fit">${element.garansi}</td>
                        <td class="text-center brg-col-fit">${element.action_buttons}</td>
                    </tr>`;
            });

            $('#listData').html(getDataTable);
            $('#totalPage').text(pagination.total);
            $('#countPage').text(`${display_from} - ${display_to}`);
            $('[data-toggle="tooltip"]').tooltip();
            syncBrgNamaOverflowButtons();
            requestAnimationFrame(syncBrgNamaOverflowButtons);
            renderPagination();
        }

        async function deleteData() {
            $(document).on("click", ".hapus-data", async function() {
                isActionForm = "destroy";
                let id = $(this).attr("data-id");
                let name = $(this).attr("data-name");

                swal({
                    title: `Hapus ${title} ${name}`,
                    text: "Apakah anda yakin?",
                    type: "warning",
                    showCancelButton: true,
                    confirmButtonText: "Ya, Hapus!",
                    cancelButtonText: "Tidak, Batal!",
                    confirmButtonColor: '#dc3545',
                    cancelButtonColor: '#6c757d',
                    reverseButtons: true,
                    confirmButtonClass: "btn btn-danger",
                    cancelButtonClass: "btn btn-secondary",
                }).then(async (result) => {
                    let postDataRest = await renderAPI(
                        'DELETE',
                        '{{ route('barang.delete') }}', {
                            id: id,
                            user_id: {{ auth()->user()->id }}
                        }
                    ).then(function(response) {
                        return response;
                    }).catch(function(error) {
                        let resp = error.response;
                        return resp;
                    });

                    if (postDataRest.status == 200) {
                        setTimeout(function() {
                            getListData(defaultLimitPage, currentPage,
                                defaultAscending,
                                defaultSearch, customFilter);
                        }, 500);
                        notificationAlert('success', 'Pemberitahuan', postDataRest.data
                            .message);
                    }
                }).catch(swal.noop);
            })
        }

        async function filterList() {
            document.getElementById('custom-filter').addEventListener('submit', async function(e) {
                e.preventDefault();

                customFilter = {
                    jenis_barang: $("#jenis_barang").val() || '',
                };

                defaultSearch = $('.tb-search').val();
                defaultLimitPage = $("#limitPage").val();
                currentPage = 1;

                await getListData(defaultLimitPage, currentPage, defaultAscending, defaultSearch,
                    customFilter);
            });

            document.getElementById('tb-reset').addEventListener('click', async function() {
                $('#custom-filter select').val(null).trigger('change');
                customFilter = {};
                defaultSearch = $('.tb-search').val();
                defaultLimitPage = $("#limitPage").val();
                currentPage = 1;
                await getListData(defaultLimitPage, currentPage, defaultAscending, defaultSearch,
                    customFilter);
            });
        }

        function previewBarcode(base64) {
            const overlay = document.getElementById('barcodePreview');
            const img = document.getElementById('barcodePreviewImg');

            img.src = base64;
            overlay.style.display = 'flex';
        }

        function closeBarcodePreview() {
            const overlay = document.getElementById('barcodePreview');
            const img = document.getElementById('barcodePreviewImg');

            img.src = '';
            overlay.style.display = 'none';
        }

        document.getElementById('barcodePreview').addEventListener('click', function(e) {
            if (e.target === this) closeBarcodePreview();
        });

        function openAddModal() {
            renderModalForm('add');
            $('#save-btn')
                .removeClass('btn-primary')
                .addClass('btn-success')
                .prop('disabled', false)
                .html('<i class="fa fa-save mr-1"></i>Simpan');

            $('#modal-form').modal('show');
        }

        function openEditModal(data) {
            try {
                let item = JSON.parse(decodeURIComponent(data));

                renderModalForm('edit', item);

                $('#save-btn')
                    .removeClass('btn-success')
                    .addClass('btn-primary')
                    .prop('disabled', false)
                    .html('<i class="fa fa-edit mr-1"></i>Update');

                $('#modal-form').modal('show');
            } catch (e) {
                notificationAlert('info', 'Pemberitahuan', 'Terjadi kesalahan saat memuat data untuk diedit.');
            }
        }

        function fitPrintLabelNames(printWin) {
            const doc = printWin && printWin.document;
            if (!doc) return;

            const labels = doc.querySelectorAll('.label-text');
            labels.forEach((box) => {
                const nameEl = box.querySelector('.label-name');
                if (!nameEl) return;

                if (!nameEl.dataset.fullText) {
                    nameEl.dataset.fullText = nameEl.textContent || '';
                }

                const fullText = nameEl.dataset.fullText.trim().replace(/\s+/g, ' ');
                if (!fullText) return;
                nameEl.textContent = fullText;

                const boxRect = box.getBoundingClientRect();
                const nameRect = nameEl.getBoundingClientRect();
                const dateEl = box.querySelector('.label-date');
                const availableHeight = dateEl
                    ? (dateEl.getBoundingClientRect().top - 1.5 - nameRect.top)
                    : (nameEl.clientHeight || (boxRect.bottom - nameRect.top));

                if (!availableHeight || availableHeight < 12) {
                    return;
                }

                if (nameEl.scrollHeight <= availableHeight + 1) {
                    return;
                }

                let low = 1;
                let high = fullText.length;
                let best = '';

                while (low <= high) {
                    const mid = Math.floor((low + high) / 2);
                    const candidate = fullText.slice(0, mid).trimEnd();
                    nameEl.textContent = candidate + '...';

                    if (nameEl.scrollHeight <= availableHeight + 1) {
                        best = nameEl.textContent;
                        low = mid + 1;
                    } else {
                        high = mid - 1;
                    }
                }

                nameEl.textContent = best || fullText;
            });
        }

        function formatLabelText(namaBarang) {
            return String(namaBarang ?? '').trim().replace(/\s+/g, ' ');
        }

        async function openDetailModal(data) {
            let item = JSON.parse(decodeURIComponent(data));
            const target = '#detail-data';

            $('#modalDetail').html(`<i class="fa fa-folder-open text-primary"></i> <span>Detail Barang</span> <span class="badge badge-light border ml-1" style="font-weight:600; font-size:0.76rem;">${escapeHtmlAttr(item.nama_barang)}</span>`);
            $(target).html(`
                <tr>
                    <td class="text-center"><span class="brg-skel" style="width:18px;"></span></td>
                    <td><span class="brg-skel" style="width:130px;"></span></td>
                    <td class="text-center"><span class="brg-skel" style="width:34px;"></span></td>
                    <td class="text-right"><span class="brg-skel" style="width:74px;"></span></td>
                    <td class="text-right"><span class="brg-skel" style="width:74px;"></span></td>
                    <td class="text-center"><span class="brg-skel brg-skel-btn" style="width:72px;"></span></td>
                </tr>`);
            $('#modal-detail').modal('show');

            const detailResp = await renderAPI('GET', '{{ route('sb.getBarang') }}', {
                barang_id: item.id,
                toko_id: {{ auth()->user()->toko_id }}
            }).then(r => r).catch(e => e.response);

            if (detailResp && detailResp.status === 200 && Array.isArray(detailResp.data.data)) {
                const rows = detailResp.data.data.map((el, idx) => `
                <tr>
                    <td class="text-center brg-col-fit text-muted">${idx + 1}.</td>
                    <td><i class="fa fa-clock text-muted mr-1" style="font-size:0.74rem;"></i>${escapeHtmlAttr(el.created_at)}</td>
                    <td class="text-center brg-col-fit"><span class="brg-stok-pill">${el.qty}</span></td>
                    <td class="text-right brg-col-fit font-weight-medium">${escapeHtmlAttr(el.harga)}</td>
                    <td class="text-right brg-col-fit font-weight-bold text-success">${escapeHtmlAttr(el.hpp_baru)}</td>
                    <td class="text-center brg-col-fit">
                        <button type="button" class="brg-act-btn brg-act-print open-modal-print" data-container="body" data-toggle="tooltip" data-placement="top"
                            title="Atur print QR Code"
                            data-text="${escapeHtmlAttr(el.qrcode)}" data-tanggal="${escapeHtmlAttr(el.tanggal)}" data-qty="${el.qty}" data-barang="${escapeHtmlAttr(el.nama_barang_label || el.nama_barang)}" data-qrcode="${escapeHtmlAttr(el.qrcode_path)}">
                            <i class="fa fa-print"></i>
                            <span>Print</span>
                        </button>
                    </td>
                </tr>`).join('');
                $(target).html(rows);
                $('[data-toggle="tooltip"]').tooltip();
            } else {
                $(target).html(`
                    <tr>
                        <td class="text-center text-muted py-4" colspan="6">
                            <i class="fa fa-box-open mb-2" style="font-size:1.5rem; opacity:0.5;"></i><br>
                            Tidak ada stok barang aktif di toko ini.
                        </td>
                    </tr>`);
            }
        }

        $(document).off("click", ".open-modal-print").on("click", ".open-modal-print", function() {
            const maxQty = $(this).data("qty");
            const qrCodePath = $(this).data("qrcode");
            const namaBarang = $(this).data("barang");
            const tanggal = $(this).data("tanggal");
            const text = $(this).data("text");

            $("#modal-print-title").html(`<i class="fa fa-print text-success"></i> Print QR Code`);
            $("#modal-print-form .modal-body").html(`
                <div class="brg-print-info">
                    <div class="brg-print-info-name">${escapeHtmlAttr(namaBarang)}</div>
                    <div class="d-flex justify-content-between" style="font-size:0.75rem;">
                        <span><i class="fa fa-calendar mr-1"></i>${escapeHtmlAttr(tanggal || '-')}</span>
                        <span><strong>Maks:</strong> ${maxQty} label</span>
                    </div>
                </div>
                <div class="mb-3">
                    <label for="qty_print" class="form-label font-weight-bold" style="font-size:0.82rem;">Jumlah Print</label>
                    <input type="number" id="qty_print" class="form-control" min="1" max="${maxQty}" value="${maxQty}">
                </div>
                <button type="button" class="btn btn-success w-100 font-weight-bold" id="confirm-print"
                    data-text="${escapeHtmlAttr(text)}" data-tanggal="${escapeHtmlAttr(tanggal)}" data-qrcode="${escapeHtmlAttr(qrCodePath)}" data-barang="${escapeHtmlAttr(namaBarang)}" data-max="${maxQty}">
                    <i class="fa fa-print mr-1"></i>Konfirmasi Print
                </button>
            `);
            $("#modal-print-form").modal("show");
        });

        $(document).off("click", "#confirm-print").on("click", "#confirm-print", function() {
            const qty = parseInt($("#qty_print").val());
            const maxQty = parseInt($(this).data("max"));
            const qrCodePath = $(this).data("qrcode");
            const namaBarang = $(this).data("barang");
            const tanggal = $(this).data("tanggal");

            if (isNaN(qty) || qty < 1 || qty > maxQty) {
                notificationAlert('error', 'Error',
                    `Jumlah print tidak valid. Harus antara 1 hingga ${maxQty}`);
                return;
            }

            const width = 1020;
            const height = 620;
            const left = (screen.width / 2) - (width / 2);
            const top = (screen.height / 2) - (height / 2);

            const printWindow = window.open(
                '',
                'printWindow',
                `width=${width},height=${height},top=${top},left=${left},resizable=no,scrollbars=no,toolbar=no,menubar=no,location=no,status=no`
            );

            let imagesHtml = '';
            for (let i = 0; i < qty; i++) {
                if (i % 3 === 0) {
                    if (i !== 0) imagesHtml += `</div></div>`;
                    imagesHtml += `<div class="page"><div class="label-container">`;
                }

                const displayName = formatLabelText(namaBarang);

                imagesHtml += `
                    <div class="label">
                        <div class="label-left">
                            <img src="${qrCodePath}" alt="QR Code">
                            <div class="label-date">${escapeHtmlAttr(tanggal ?? '')}</div>
                        </div>

                        <div class="label-text">
                            <div class="label-name">${escapeHtmlAttr(displayName)}</div>
                        </div>
                    </div>
                `;

                if (i === qty - 1) {
                    imagesHtml += `</div></div>`;
                }
            }

            printWindow.document.write(`
                <html>
                    <head>
                        <title>Print QR Code</title>
                        <style>
                            @media print {
                                @page {
                                    size: 115mm 18.5mm;
                                    margin: 0;
                                }

                                body, html {
                                    margin: 0;
                                    padding: 0;
                                }

                                .page {
                                    page-break-after: always;
                                    width: 115mm;
                                    height: 18.5mm;
                                    margin: 0;
                                    padding: 0;
                                    box-sizing: border-box;
                                }
                            }

                            body {
                                font-family: 'Consolas', 'Courier New', monospace;
                                margin: 0;
                                padding: 0;
                            }

                            .page {
                                width: 115mm;
                                height: 18.5mm;
                                margin: 0;
                                padding: 0;
                                box-sizing: border-box;
                            }

                            .label-container {
                                display: flex;
                                flex-wrap: nowrap;
                                justify-content: flex-start;
                                column-gap: 4.5mm;
                            }

                            .label {
                                width: 32mm;
                                height: 17.5mm;
                                display: flex;
                                align-items: center;
                                padding: 0;
                                box-sizing: border-box;
                                margin-top: 0.5mm;
                                margin-bottom: 0.5mm;
                                margin-left: 2.5mm;
                                flex-shrink: 0;
                                overflow: hidden;
                            }

                            .label-left {
                                display: flex;
                                flex-direction: column;
                                align-items: center;
                                justify-content: center;
                                flex-shrink: 0;
                                margin-right: 0.6mm;
                            }

                            .label img {
                                width: 13.5mm;
                                height: 13.5mm;
                                object-fit: contain;
                                display: block;
                            }

                            .label-text {
                                display: flex;
                                flex-direction: column;
                                justify-content: flex-start;
                                height: 100%;
                                width: 17.2mm;
                                min-width: 0;
                                overflow: hidden;
                                padding-top: 0.2mm;
                                padding-bottom: 0.2mm;
                                box-sizing: border-box;
                                font-family: 'Consolas', 'Courier New', monospace;
                            }

                            .label-name {
                                font-family: 'Consolas', 'Courier New', monospace;
                                font-size: 9.5px;
                                line-height: 1.08;
                                font-weight: bold;
                                word-break: break-word;
                                overflow-wrap: anywhere;
                                overflow: hidden;
                                flex: 1 1 auto;
                                min-height: 0;
                                margin-bottom: 0;
                            }

                            .label-date {
                                font-family: 'Consolas', 'Courier New', monospace;
                                font-size: 7.5px;
                                line-height: 1;
                                max-width: 14mm;
                                white-space: nowrap;
                                overflow: hidden;
                                text-align: center;
                                font-weight: bold;
                                flex-shrink: 0;
                                margin-top: 0.4mm;
                            }
                        </style>
                    </head>
                    <body>${imagesHtml}</body>
                </html>
            `);

            printWindow.document.close();

            printWindow.onload = function() {
                fitPrintLabelNames(printWindow);
                printWindow.focus();
                setTimeout(() => {
                    fitPrintLabelNames(printWindow);
                    printWindow.print();
                }, 50);
            };

            const handleAfterPrint = () => {
                printWindow.close();
                setTimeout(() => {
                    const input = document.getElementById('qty_print');
                    if (input) {
                        input.blur();
                        setTimeout(() => {
                            input.focus();
                            input.select();
                        }, 10);
                    }
                }, 300);
                window.removeEventListener('afterprint', handleAfterPrint);
            };

            window.addEventListener('afterprint', handleAfterPrint);
        });

        async function renderModalForm(mode = 'add', data = {}) {
            const modalTitleHtml = mode === 'edit'
                ? '<i class="fa fa-edit text-warning"></i><span>Edit Data Barang</span>'
                : '<i class="fa fa-circle-plus text-success"></i><span>Tambah Data Barang</span>';

            $('#modalLabel').html(modalTitleHtml);

            const formContent = `
                <div class="brg-modal-section">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="nama" class="form-control-label font-weight-bold" style="font-size:0.82rem;">Nama Barang <span class="text-danger">*</span></label>
                                <input type="text" id="nama" name="nama_barang" value=""
                                    class="form-control" placeholder="Contoh: Barang Baru">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="jenis_barang_id" class="form-control-label font-weight-bold" style="font-size:0.82rem;">Jenis Barang <span class="text-danger">*</span></label>
                                <select name="jenis_barang_id" id="jenis_barang_id" class="form-control select2"></select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="brand_id" class="form-control-label font-weight-bold" style="font-size:0.82rem;">Brand Barang <span class="text-danger">*</span></label>
                                <select name="brand_id" id="brand_id" class="form-control select2">
                                    <option value="1" selected>Umum</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="gambar" class="form-control-label font-weight-bold" style="font-size:0.82rem;">Gambar Barang <small class="text-danger font-weight-normal">(Maks. 1MB)</small></label>
                                <input type="file" id="gambar" name="gambar" class="form-control" style="padding: 5px 8px;">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="barcode" class="form-control-label font-weight-bold" style="font-size:0.82rem;">Barcode</label>
                                <input type="text" id="barcode" name="barcode" value=""
                                    class="form-control" placeholder="Kosongkan jika otomatis">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="form-control-label font-weight-bold" style="font-size:0.82rem;">Garansi</label>
                                <div class="brg-form-switch-box">
                                    <div class="custom-control custom-switch m-0">
                                        <input class="custom-control-input" type="checkbox" id="garansi" name="garansi" value="1">
                                        <label class="custom-control-label font-weight-bold" for="garansi" id="switchStatus" style="cursor:pointer;">Tidak</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            `;

            await $('#form-data').html(formContent);

            const tokoId = mode === 'edit' ? data.toko_id : {{ auth()->user()->toko_id }};

            selectOptions.push({
                id: `#jenis_barang_id`,
                isUrl: `{{ route('master.jenisBarang') }}`,
                isFilter: {
                    'toko_id': {{ auth()->user()->toko_id }}
                },
                placeholder: 'Pilih Jenis Barang',
                isModal: '#modal-form',
            });

            await selectData(selectOptions);
            // default add = Tidak
            $('#garansi').prop('checked', false);
            $('#switchStatus').text('Tidak');

            if (mode === 'edit') {
                $('#nama').val(data.nama_barang_long);
                $('#barcode').val(data.barcode);
                $('#gambar').val(data.gambar);
                const isGaransi = data.status_garansi == 1;

                $('#garansi').prop('checked', isGaransi);
                $('#switchStatus').text(isGaransi ? 'Ya' : 'Tidak');

                const selectorJB = '#jenis_barang_id';

                if ($(selectorJB).length && data.jenis_barang_id) {

                    if ($(selectorJB + ' option[value="' + data.jenis_barang_id + '"]').length === 0) {

                        const newOption = new Option(
                            data.nama_jenis_barang,
                            data.jenis_barang_id,
                            true,
                            true
                        );

                        $(selectorJB).append(newOption).trigger('change');

                    } else {
                        $(selectorJB).val(data.jenis_barang_id).trigger('change');
                    }
                }

                const selectorBrand = '#brand_id';

                if ($(selectorBrand).length && data.brand_id) {

                    if ($(selectorBrand + ' option[value="' + data.brand_id + '"]').length === 0) {

                        const newOption = new Option(
                            data.nama_brand,
                            data.brand_id,
                            true,
                            true
                        );

                        $(selectorBrand).append(newOption).trigger('change');

                    } else {
                        $(selectorBrand).val(data.brand_id).trigger('change');
                    }
                }

                if ($('#form-data input[name="id"]').length === 0) {
                    $('<input>').attr({
                        type: 'hidden',
                        name: 'id',
                        value: data.id
                    }).appendTo('#form-data');
                } else {
                    $('#form-data input[name="id"]').val(data.id);
                }
            }

            $(document).on('change', '#garansi', function() {
                $('#switchStatus').text($(this).is(':checked') ? 'Ya' : 'Tidak');
            });
        }

        async function saveData() {
            $(document).on("click", "#save-btn", async function(e) {
                e.preventDefault();

                const btn = $(this);
                const saveButton = this;
                const form = $('#form-data')[0];
                const formData = new FormData(form);

                const userId = '{{ auth()->user()->id }}';
                formData.append('user_id', userId);

                if (saveButton.disabled) return;

                swal({
                    title: "Konfirmasi",
                    text: `Apakah Anda yakin ingin menyimpan ${title} ini?`,
                    type: "question",
                    showCancelButton: true,
                    confirmButtonColor: '#2ecc71',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Ya, Simpan',
                    cancelButtonText: 'Batal',
                    reverseButtons: true,
                }).then(async (willSave) => {
                    if (!willSave) return;

                    saveButton.disabled = true;
                    const originalContent = btn.data('original-content') || btn.html();
                    btn.data('original-content', originalContent);
                    btn.html(
                        `<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Menyimpan`
                    );

                    loadingPage(true);

                    const isEdit = formData.get('id') !== null && formData.get('id') !==
                        '';
                    const url = isEdit ?
                        `{{ route('barang.update') }}` : `{{ route('barang.post') }}`;

                    let method = 'POST';

                    if (isEdit) {
                        formData.append('_method', 'PUT');
                        formData.append('id', formData.get('id'));
                    }

                    try {
                        const response = await renderAPI(method, url, formData);
                        loadingPage(false);

                        if (response.status >= 200 && response.status < 300) {
                            notificationAlert('success', 'Pemberitahuan', response.data
                                .message || 'Data berhasil disimpan.');
                            isDataSaved = true;

                            setTimeout(async function() {
                                await getListData(defaultLimitPage,
                                    currentPage,
                                    defaultAscending,
                                    defaultSearch, customFilter);
                            }, 500);

                            setTimeout(() => {
                                $('#modal-form').modal('hide');
                            }, 500);

                        } else {
                            notificationAlert('info', 'Pemberitahuan', response.data
                                .message ||
                                'Terjadi kesalahan saat menyimpan.');
                            saveButton.disabled = false;
                            btn.html(btn.data('original-content'));
                        }
                    } catch (error) {
                        loadingPage(false);
                        notificationAlert('error', 'Kesalahan', error?.response?.data
                            ?.message || 'Terjadi kesalahan saat menyimpan data.');
                        saveButton.disabled = false;
                        btn.html(btn.data('original-content'));
                    }
                });
            });
        }

        async function cetakPdfAllBarang() {
            const btnCetak = $('#btn-cetak-pdf');
            const originalContent = btnCetak.html();

            btnCetak.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Memuat Data...');

            try {
                let response = await renderAPI(
                    'GET',
                    '{{ route('barang.export') }}', {
                        toko_id: {{ auth()->user()->toko_id }}
                    }
                ).then(res => res).catch(err => err.response);

                if (!response && !response.status == 200) {
                    notificationAlert('error', 'Info', response?.data?.message ||
                        'Gagal mengambil data barang dari server.');
                    return;
                }

                btnCetak.html('<i class="fa fa-spinner fa-spin"></i> Membuat PDF...');

                const dataBarang = response.data.data;

                if (dataBarang.length === 0) {
                    notificationAlert('error', 'Info', 'Tidak ada data barang untuk dicetak.');
                    return;
                }

                // 1. Hitung jumlah level terbanyak
                let maxLevel = 0;
                dataBarang.forEach(item => {
                    if (Array.isArray(item.level_harga) && item.level_harga.length > maxLevel) {
                        maxLevel = item.level_harga.length;
                    }
                });
                if (maxLevel === 0) maxLevel = 1;

                // 2. Header Baris 1
                const headerRow1 = [{
                        text: 'No',
                        style: 'tableHeader',
                        alignment: 'center',
                        rowSpan: 2
                    },
                    {
                        text: 'Nama Barang',
                        style: 'tableHeader',
                        rowSpan: 2
                    },
                    {
                        text: 'QR Code',
                        style: 'tableHeader',
                        rowSpan: 2
                    },
                    {
                        text: 'Level Harga',
                        style: 'tableHeader',
                        alignment: 'center',
                        colSpan: maxLevel
                    }
                ];

                for (let i = 1; i < maxLevel; i++) {
                    headerRow1.push({});
                }

                // 3. Header Baris 2
                const headerRow2 = [
                    null, null, null // Gunakan null agar pdfmake tidak merender garis sel kosong di baris ke-2
                ];

                for (let i = 1; i <= maxLevel; i++) {
                    headerRow2.push({
                        text: `Lvl ${i}`,
                        style: 'tableHeader',
                        alignment: 'right'
                    });
                }

                const bodyTable = [headerRow1, headerRow2];

                // 4. Lebar Kolom Dinamis
                const columnWidths = [25, '*', 75];
                const widthPerLevel = Math.max(45, Math.floor(320 / maxLevel));
                for (let i = 0; i < maxLevel; i++) {
                    columnWidths.push(widthPerLevel);
                }

                // Helper Format Rupiah (Aman dari null/undefined)
                const formatRupiah = (val) => {
                    if (val === undefined || val === null || val === '' || isNaN(val)) return '-';
                    return 'Rp ' + new Intl.NumberFormat('id-ID').format(val);
                };

                // 5. Isi Baris Data
                dataBarang.forEach((item, index) => {
                    const row = [{
                            text: String(index + 1),
                            alignment: 'center'
                        },
                        String(item.nama || '-'),
                        String(item.qrcode || '-')
                    ];

                    for (let i = 0; i < maxLevel; i++) {
                        const harga = item.level_harga ? item.level_harga[i] : undefined;
                        row.push({
                            text: formatRupiah(harga),
                            alignment: 'right'
                        });
                    }

                    bodyTable.push(row);
                });

                // 6. Definisi Dokumen PDF
                const docDefinition = {
                    pageSize: 'A4',
                    pageOrientation: maxLevel > 4 ? 'landscape' : 'portrait',
                    pageMargins: [20, 25, 20, 25],
                    header: function(currentPage, pageCount) {
                        return {
                            text: `Halaman ${currentPage} dari ${pageCount}`,
                            alignment: 'right',
                            margin: [0, 8, 20, 0],
                            fontSize: 8,
                            color: '#666666'
                        };
                    },
                    content: [{
                            text: 'DAFTAR HARGA BARANG',
                            style: 'docTitle'
                        },
                        {
                            text: `Total Barang: ${dataBarang.length} | Total Level: ${maxLevel} | Tanggal: ${new Date().toLocaleDateString('id-ID')}`,
                            style: 'docSubTitle'
                        },
                        {
                            table: {
                                headerRows: 2,
                                widths: columnWidths,
                                body: bodyTable
                            },
                            layout: 'compact'
                        }
                    ],
                    styles: {
                        docTitle: {
                            fontSize: 13,
                            bold: true,
                            alignment: 'center',
                            margin: [0, 0, 0, 2]
                        },
                        docSubTitle: {
                            fontSize: 8,
                            alignment: 'center',
                            margin: [0, 0, 0, 8],
                            color: '#555555'
                        },
                        tableHeader: {
                            bold: true,
                            fontSize: 8,
                            fillColor: '#e6e6e6',
                            alignment: 'center'
                        }
                    },
                    defaultStyle: {
                        fontSize: maxLevel > 6 ? 7 : 8
                    }
                };

                // 7. AMAN UNTUK BROWSER: Gunakan Blob Download untuk menghindari Popup Blocker
                const pdfDocGenerator = pdfMake.createPdf(docDefinition);
                pdfDocGenerator.getBlob((blob) => {
                    const url = URL.createObjectURL(blob);
                    const a = document.createElement('a');
                    a.href = url;
                    a.download = `Daftar_Harga_Barang_${new Date().toISOString().slice(0,10)}.pdf`;
                    document.body.appendChild(a);
                    a.click();
                    document.body.removeChild(a);
                    URL.revokeObjectURL(url);

                    btnCetak.prop('disabled', false).html(originalContent);
                });

            } catch (error) {
                console.error('Error pdfMake:', error);
                notificationAlert('error', 'Info', 'Gagal me-render PDF: ' + error.message);

                btnCetak.prop('disabled', false).html(originalContent);
            }
        }

        async function initPageLoad() {
            await Promise.all([
                selectData(selectOptions),
                setDynamicButton(),
                getListData(defaultLimitPage, currentPage, defaultAscending, defaultSearch,
                    customFilter),
                searchList(),
                filterList(),
                deleteData(),
                saveData(),
            ]);
        }
    </script>
@endsection
