@extends('layouts.main')

@section('title')
    {{ $menu[0] }}
@endsection

@section('css')
    <link rel="stylesheet" href="{{ asset('css/table.css') }}">
    <link rel="stylesheet" href="{{ asset('css/daterange-picker.css') }}">
    <link rel="stylesheet" href="{{ asset('css/sweetalert2.css') }}">
    <link rel="stylesheet" href="{{ asset('css/notyf.min.css') }}">
    <style>
        .pol-page > .pcoded-content { padding-top: 10px !important; }
        .pol-page .page-header { margin-top: 6px !important; margin-bottom: 10px !important; padding: 4px 0 !important; }

        .pol-card {
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 1px 4px rgba(15, 23, 42, 0.04);
            background: #ffffff;
        }

        /* Toolbar */
        .pol-toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            padding: 0.7rem 1rem;
            background: #ffffff;
            border-bottom: 1px solid #e2e8f0;
            flex-wrap: wrap;
        }

        .pol-toolbar-left,
        .pol-toolbar-right {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            flex-wrap: wrap;
        }

        .pol-summary-pills {
            display: flex;
            align-items: center;
            gap: 0.45rem;
            flex-wrap: wrap;
        }

        .pol-pill {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            height: 36px;
            padding: 0 0.75rem;
            border-radius: 8px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            font-size: 0.76rem;
            color: #475569;
            font-variant-numeric: tabular-nums;
            white-space: nowrap;
        }

        .pol-pill .pol-pill-label {
            text-transform: uppercase;
            font-weight: 700;
            font-size: 0.65rem;
            letter-spacing: 0.04em;
            color: #64748b;
        }

        .pol-pill strong {
            font-size: 0.86rem;
            font-weight: 800;
            color: #0f172a;
        }

        .pol-pill.is-total {
            background: #059669;
            border-color: #059669;
            color: #ecfdf5;
        }

        .pol-pill.is-total .pol-pill-label {
            color: #d1fae5;
        }

        .pol-pill.is-total strong {
            color: #ffffff;
        }

        .pol-toolbar .btn,
        .pol-toolbar .form-control {
            height: 36px !important;
            min-height: 36px !important;
            font-size: 0.82rem !important;
            border-radius: 7px !important;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .pol-limit-select {
            width: 74px !important;
            min-width: 74px;
            padding: 0 0.45rem !important;
            font-weight: 600;
            border-color: #cbd5e1 !important;
        }

        .pol-search-wrap {
            position: relative;
            width: 230px;
        }

        .pol-search-wrap i {
            position: absolute;
            left: 0.7rem;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 0.78rem;
            pointer-events: none;
        }

        .pol-search-wrap .form-control {
            width: 100%;
            padding-left: 2rem !important;
            border-color: #cbd5e1 !important;
        }

        /* Filter Drawer */
        .pol-filter-drawer {
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            padding: 0.65rem 1rem;
        }

        .pol-filter-form {
            display: flex;
            align-items: center;
            gap: 0.55rem;
            flex-wrap: wrap;
        }

        .pol-filter-form .input-group {
            width: 260px;
            flex-wrap: nowrap;
        }

        #daterange[readonly] {
            background-color: #ffffff !important;
            cursor: pointer !important;
        }

        /* Grid Content */
        .pol-body {
            padding: 1rem;
            background: #f8fafc;
            min-height: 220px;
        }

        .pol-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 0.9rem;
        }

        /* Individual Plan Order Card */
        .pol-item-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-top: 3px solid #059669;
            border-radius: 10px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 0.9rem 1rem;
            transition: transform 0.16s ease, box-shadow 0.16s ease, border-color 0.16s ease;
        }

        .pol-item-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 22px rgba(15, 23, 42, 0.08);
            border-color: #a7f3d0;
            border-top-color: #059669;
        }

        .pol-item-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.5rem;
            margin-bottom: 0.55rem;
            flex-wrap: wrap;
        }

        .pol-kode-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.3rem;
            padding: 0.2rem 0.55rem;
            border-radius: 6px;
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
            color: #047857;
            font-family: 'Consolas', 'Courier New', monospace;
            font-size: 0.72rem;
            font-weight: 700;
            cursor: pointer;
            transition: background-color 0.15s ease;
        }

        .pol-kode-badge:hover {
            background: #d1fae5;
        }

        .pol-date-meta {
            font-size: 0.72rem;
            color: #64748b;
            white-space: nowrap;
        }

        .pol-store-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.5rem;
            margin-bottom: 0.65rem;
        }

        .pol-store-name {
            font-size: 0.92rem;
            font-weight: 700;
            color: #0f172a;
            display: flex;
            align-items: center;
            gap: 0.35rem;
            min-width: 0;
        }

        .pol-store-name span {
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .pol-meta-chips {
            display: inline-flex;
            align-items: center;
            gap: 0.3rem;
            flex-shrink: 0;
        }

        .pol-meta-chip {
            display: inline-flex;
            align-items: center;
            gap: 0.24rem;
            padding: 0.14rem 0.48rem;
            border-radius: 999px;
            background: #f1f5f9;
            color: #334155;
            font-size: 0.7rem;
            font-weight: 700;
            font-variant-numeric: tabular-nums;
            white-space: nowrap;
        }

        /* Item Preview List */
        .pol-preview-box {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 0.45rem 0.65rem;
            margin-bottom: 0.75rem;
            min-height: 88px;
        }

        .pol-preview-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 0.5rem;
            padding: 0.26rem 0;
            font-size: 0.75rem;
            color: #334155;
            border-bottom: 1px dashed #e2e8f0;
        }

        .pol-preview-row:last-child {
            border-bottom: none;
        }

        .pol-preview-name {
            flex: 1 1 auto;
            min-width: 0;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .pol-preview-val {
            flex: 0 0 auto;
            white-space: nowrap;
            font-weight: 700;
            color: #0f172a;
            font-variant-numeric: tabular-nums;
        }

        .pol-preview-more {
            font-size: 0.71rem;
            font-weight: 700;
            color: #059669;
            padding-top: 0.25rem;
        }

        /* Card Footer */
        .pol-item-foot {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 0.6rem;
            padding-top: 0.65rem;
            border-top: 1px solid #e2e8f0;
        }

        .pol-grand-label {
            display: block;
            font-size: 0.65rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #64748b;
            line-height: 1.1;
        }

        .pol-grand-val {
            font-size: 0.98rem;
            font-weight: 800;
            color: #059669;
            font-variant-numeric: tabular-nums;
        }

        /* Modern Action Buttons */
        .pol-act-group {
            display: flex;
            align-items: center;
            gap: 0.3rem;
        }

        .pol-act-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.25rem;
            height: 30px;
            min-width: 30px;
            padding: 0 0.5rem;
            border-radius: 6px;
            border: 1px solid transparent;
            font-size: 0.74rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.15s ease;
        }

        .pol-act-detail { background: #eff6ff; border-color: #bfdbfe; color: #1d4ed8; }
        .pol-act-detail:hover { background: #2563eb; border-color: #2563eb; color: #ffffff; }

        .pol-act-print { background: #ecfdf5; border-color: #a7f3d0; color: #047857; }
        .pol-act-print:hover { background: #059669; border-color: #059669; color: #ffffff; }

        .pol-act-pdf { background: #fffbeb; border-color: #fde68a; color: #b45309; }
        .pol-act-pdf:hover { background: #d97706; border-color: #d97706; color: #ffffff; }

        .pol-act-del { background: #fef2f2; border-color: #fecaca; color: #dc2626; }
        .pol-act-del:hover { background: #dc2626; border-color: #dc2626; color: #ffffff; }

        /* Footer Pagination */
        .pol-footer {
            padding: 0.65rem 1rem !important;
            border-top: 1px solid #e2e8f0;
            background: #ffffff;
            font-size: 0.8rem;
            color: #475569;
        }

        /* Empty state */
        .pol-empty {
            text-align: center;
            padding: 3rem 1rem;
            color: #64748b;
        }

        .pol-empty i {
            font-size: 2.2rem;
            opacity: 0.4;
            margin-bottom: 0.6rem;
            display: block;
        }

        /* Skeleton Loading */
        .pol-skel {
            display: inline-block;
            height: 13px;
            border-radius: 5px;
            background: linear-gradient(90deg, #e2e8f0 25%, #f1f5f9 50%, #e2e8f0 75%);
            background-size: 200% 100%;
            animation: pol-shimmer 1.2s ease-in-out infinite;
        }

        @keyframes pol-shimmer {
            0% { background-position: 200% 0; }
            100% { background-position: -200% 0; }
        }

        /* Detail Modal Polish */
        .pol-modal .modal-content {
            border: 0;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 20px 50px rgba(15, 23, 42, 0.25);
        }

        .pol-modal .modal-header {
            background: #059669;
            color: #ffffff;
            border-bottom: 0;
            padding: 0.9rem 1.25rem;
            align-items: center;
        }

        .pol-modal .modal-title {
            font-size: 0.96rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 0.45rem;
        }

        .pol-modal-summary {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 0.65rem;
            margin-bottom: 1rem;
        }

        .pol-modal-kpi {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 0.55rem 0.75rem;
        }

        .pol-modal-kpi small {
            display: block;
            font-size: 0.66rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #64748b;
        }

        .pol-modal-kpi strong {
            font-size: 0.9rem;
            color: #0f172a;
            font-variant-numeric: tabular-nums;
        }

        .pol-modal-kpi.is-grand {
            background: #ecfdf5;
            border-color: #a7f3d0;
        }

        .pol-modal-kpi.is-grand strong {
            color: #047857;
            font-size: 0.98rem;
        }

        .pol-detail-table {
            font-size: 0.82rem;
            margin-bottom: 0;
            border: 1px solid #e2e8f0;
        }

        .pol-detail-table thead th {
            background: #f1f5f9;
            color: #334155;
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.03em;
            padding: 0.55rem 0.65rem !important;
            border-bottom: 1px solid #cbd5e1 !important;
            white-space: nowrap;
        }

        .pol-detail-table tbody td {
            padding: 0.5rem 0.65rem !important;
            vertical-align: middle !important;
            font-variant-numeric: tabular-nums;
        }

        .pol-detail-table tfoot th {
            background: #ecfdf5;
            color: #065f46;
            padding: 0.55rem 0.65rem !important;
            font-variant-numeric: tabular-nums;
        }

        @media (max-width: 767.98px) {
            .pol-toolbar {
                flex-direction: column;
                align-items: stretch;
            }
            .pol-toolbar-left,
            .pol-toolbar-right,
            .pol-search-wrap,
            .pol-filter-form .input-group {
                width: 100%;
            }
            .pol-grid {
                grid-template-columns: 1fr;
            }
            .pol-modal-summary {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }
    </style>
@endsection

@section('content')
    <div class="pcoded-main-container pol-page">
        <div class="pcoded-content pt-1 mt-1">
            @include('components.breadcrumbs')
            <div class="row">
                <div class="col-12">
                    <div class="pol-card">
                        <!-- Toolbar -->
                        <div class="pol-toolbar">
                            <div class="pol-toolbar-left">
                                <button class="btn-dynamic btn btn-outline-primary font-weight-bold px-3" type="button"
                                    data-toggle="collapse" data-target="#filter-collapse" aria-expanded="false"
                                    aria-controls="filter-collapse">
                                    <i class="fa fa-filter mr-1"></i> Filter
                                </button>
                                <div class="pol-summary-pills">
                                    <span class="pol-pill">
                                        <span class="pol-pill-label">Plan</span>
                                        <strong id="totalPlanSummary">0</strong>
                                    </span>
                                    <span class="pol-pill">
                                        <span class="pol-pill-label">Qty</span>
                                        <strong id="totalQtySummary">0 Pcs</strong>
                                    </span>
                                    <span class="pol-pill is-total">
                                        <span class="pol-pill-label">Grand Total</span>
                                        <strong id="totalGrandSummary">Rp 0</strong>
                                    </span>
                                </div>
                            </div>

                            <div class="pol-toolbar-right">
                                <select name="limitPage" id="limitPage" class="form-control pol-limit-select"
                                    title="Jumlah kartu per halaman">
                                    <option value="12">12</option>
                                    <option value="24">24</option>
                                    <option value="30" selected>30</option>
                                    <option value="60">60</option>
                                    <option value="100">100</option>
                                </select>
                                <div class="pol-search-wrap">
                                    <i class="fa fa-search"></i>
                                    <input class="tb-search form-control" type="search" name="search"
                                        placeholder="Cari kode plan / toko..." aria-label="search">
                                </div>
                            </div>
                        </div>

                        <!-- Filter Drawer -->
                        <div class="collapse" id="filter-collapse">
                            <div class="pol-filter-drawer">
                                <form id="custom-filter" class="pol-filter-form">
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text">
                                                <i class="fa fa-calendar"></i>
                                            </span>
                                        </div>
                                        <input class="form-control" type="text" id="daterange" name="daterange"
                                            placeholder="Pilih rentang tanggal">
                                    </div>
                                    <button class="btn btn-info px-3 font-weight-bold" id="tb-filter" type="submit">
                                        <i class="fa fa-magnifying-glass mr-1"></i>Cari
                                    </button>
                                    <button type="button" class="btn btn-secondary px-3 font-weight-bold" id="tb-reset">
                                        <i class="fa fa-rotate mr-1"></i>Reset
                                    </button>
                                </form>
                            </div>
                        </div>

                        <!-- Card Grid Body -->
                        <div class="pol-body" id="listData"></div>

                        <!-- Pagination Footer -->
                        <div class="pol-footer d-flex flex-column flex-md-row justify-content-between align-items-center" id="paginateData">
                            <div class="text-center text-md-start mb-2 mb-md-0">
                                Menampilkan <strong class="text-dark" id="countPage">0</strong> dari <strong class="text-dark" id="totalPage">0</strong> plan order
                            </div>
                            <nav class="text-center text-md-end">
                                <ul class="pagination justify-content-center justify-content-md-end m-0" id="pagination-js"></ul>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Detail Plan Order -->
    <div id="modal-form" class="modal fade pol-modal" tabindex="-1" role="dialog" aria-labelledby="modalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalLabel">
                        <i class="fa fa-clipboard-list"></i>
                        <span>Plan Order</span>
                        <span class="badge badge-light text-success font-weight-bold ml-1" id="detailKodePlan" style="font-family: 'Consolas', monospace; font-size: 0.76rem;">-</span>
                    </h5>
                    <button type="button" class="btn-close reset-all close text-white" data-bs-dismiss="modal" aria-label="Close">
                        <i class="fa fa-xmark"></i>
                    </button>
                </div>
                <div class="modal-body p-3 p-md-4">
                    <div class="pol-modal-summary">
                        <div class="pol-modal-kpi">
                            <small>Toko</small>
                            <strong id="detailNamaToko">-</strong>
                        </div>
                        <div class="pol-modal-kpi">
                            <small>Tanggal</small>
                            <strong id="detailTanggal">-</strong>
                        </div>
                        <div class="pol-modal-kpi">
                            <small>Total Qty</small>
                            <strong id="detailTotalQty">0 Pcs</strong>
                        </div>
                        <div class="pol-modal-kpi is-grand">
                            <small>Grand Total</small>
                            <strong id="detailGrandTotal">Rp 0</strong>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered table-striped pol-detail-table">
                            <thead>
                                <tr>
                                    <th style="width: 42px;" class="text-center">No</th>
                                    <th>Nama Barang</th>
                                    <th style="width: 68px;" class="text-center">Qty</th>
                                    <th style="width: 115px;" class="text-right">HPP</th>
                                    <th style="width: 125px;" class="text-right">Total HPP</th>
                                </tr>
                            </thead>
                            <tbody id="detailItemList"></tbody>
                            <tfoot>
                                <tr>
                                    <th colspan="2" class="text-right">TOTAL</th>
                                    <th class="text-center" id="detailFootQty">0</th>
                                    <th></th>
                                    <th class="text-right" id="detailFootTotal">Rp 0</th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
                <div class="modal-footer justify-content-between">
                    <div class="d-flex align-items-center" style="gap: 0.4rem;">
                        <button type="button" class="btn btn-success btn-sm font-weight-bold btn-print-card" id="modal-btn-print" data-id="">
                            <i class="fa fa-print mr-1"></i>Print Nota
                        </button>
                        <button type="button" class="btn btn-warning btn-sm font-weight-bold text-white btn-download-card" id="modal-btn-pdf" data-id="">
                            <i class="fa fa-file-pdf mr-1"></i>Download PDF
                        </button>
                    </div>
                    <button type="button" class="btn btn-secondary btn-sm font-weight-bold" data-bs-dismiss="modal" aria-label="Close">
                        <i class="fa fa-times mr-1"></i>Tutup
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('asset_js')
    <script src="{{ asset('js/moment.js') }}"></script>
    <script src="{{ asset('js/daterange-picker.js') }}"></script>
    <script src="{{ asset('js/daterange-custom.js') }}"></script>
    <script src="{{ asset('js/pagination.js') }}"></script>
    <script src="{{ asset('js/notyf.min.js') }}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.6.0/jspdf.plugin.autotable.min.js"></script>
@endsection

@section('js')
    <script>
        let title = '{{ $menu[0] }}';
        let defaultLimitPage = 30;
        let currentPage = 1;
        let totalPage = 1;
        let defaultAscending = 0;
        let defaultSearch = '';
        let customFilter = {};
        const notyf = new Notyf({
            duration: 2500,
            position: { x: 'center', y: 'top' }
        });
        const userId = {{ auth()->user()->id }};
        const tokoId = @json(session('active_toko_id', auth()->user()->toko_id));
        let currentPlanData = [];

        function escapeHtmlPol(str) {
            return String(str ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#39;');
        }

        function getCurrentDateTime() {
            const now = new Date();
            const pad = (num) => String(num).padStart(2, '0');
            return `${pad(now.getDate())}-${pad(now.getMonth() + 1)}-${now.getFullYear()} ${pad(now.getHours())}:${pad(now.getMinutes())}:${pad(now.getSeconds())}`;
        }

        function renderPlanSkeleton(count = 6) {
            let cards = '';
            for (let i = 0; i < Math.min(count, 6); i++) {
                cards += `
                    <div class="pol-item-card">
                        <div>
                            <div class="pol-item-head">
                                <span class="pol-skel" style="width: 145px; height: 22px;"></span>
                                <span class="pol-skel" style="width: 105px;"></span>
                            </div>
                            <div class="pol-store-row">
                                <span class="pol-skel" style="width: 90px; height: 18px;"></span>
                                <span class="pol-skel" style="width: 75px; height: 20px; border-radius: 999px;"></span>
                            </div>
                            <div class="pol-preview-box">
                                <div class="mb-2"><span class="pol-skel w-100"></span></div>
                                <div class="mb-2"><span class="pol-skel" style="width: 85%;"></span></div>
                                <div><span class="pol-skel" style="width: 65%;"></span></div>
                            </div>
                        </div>
                        <div class="pol-item-foot">
                            <div>
                                <span class="pol-skel" style="width: 55px; height: 10px; display:block; margin-bottom:5px;"></span>
                                <span class="pol-skel" style="width: 95px; height: 18px;"></span>
                            </div>
                            <div class="pol-act-group">
                                <span class="pol-skel" style="width: 30px; height: 30px;"></span>
                                <span class="pol-skel" style="width: 30px; height: 30px;"></span>
                                <span class="pol-skel" style="width: 30px; height: 30px;"></span>
                                <span class="pol-skel" style="width: 30px; height: 30px;"></span>
                            </div>
                        </div>
                    </div>`;
            }
            return `<div class="pol-grid">${cards}</div>`;
        }

        async function getListData(limit = 30, page = 1, ascending = 0, search = '', filter = {}) {
            $('#listData').html(renderPlanSkeleton(6));

            let getDataRest = await renderAPI(
                'GET',
                '{{ route('planorder.get') }}', {
                    page: page,
                    limit: limit,
                    ascending: ascending,
                    search: search,
                    toko_id: typeof tokoId !== 'undefined' ? tokoId : '',
                    ...filter
                }
            ).then(response => response).catch(error => error.response);

            if (getDataRest && getDataRest.status == 200 && Array.isArray(getDataRest.data?.data?.data)) {
                const rawList = getDataRest.data.data.data;
                const pagination = getDataRest.data.pagination;

                if (rawList.length === 0) {
                    $('#listData').html(`
                        <div class="pol-empty">
                            <i class="fa fa-clipboard-list"></i>
                            <div class="font-weight-bold mb-1">Belum ada data Plan Order</div>
                            <small>Buat rencana order dari halaman Rating Barang untuk melihatnya di sini.</small>
                        </div>
                    `);
                    $('#countPage').text('0 - 0');
                    $('#totalPage').text('0');
                    $('#totalPlanSummary').text('0');
                    $('#totalQtySummary').text('0 Pcs');
                    $('#totalGrandSummary').text('Rp 0');
                    return;
                }

                $('#totalPlanSummary').text(pagination?.total ?? rawList.length);
                $('#totalQtySummary').text(`${getDataRest.data.data.total_item_keseluruhan ?? 0} Pcs`);
                $('#totalGrandSummary').text(getDataRest.data.data.total_grand_total || 'Rp 0');

                await setListData(rawList, pagination);
            } else {
                $('#listData').html(`
                    <div class="pol-empty">
                        <i class="fa fa-folder-open"></i>
                        <div class="font-weight-bold mb-1">Data tidak tersedia</div>
                        <small>${escapeHtmlPol(getDataRest?.data?.message || 'Tidak ada Plan Order yang cocok dengan filter.')}</small>
                    </div>
                `);
                $('#countPage').text('0 - 0');
                $('#totalPage').text('0');
                $('#totalPlanSummary').text('0');
                $('#totalQtySummary').text('0 Pcs');
                $('#totalGrandSummary').text('Rp 0');
            }
        }

        async function setListData(dataList, pagination) {
            currentPlanData = dataList;
            let cardsHtml = '';

            dataList.forEach((item) => {
                const items = Array.isArray(item.items) ? item.items : [];
                let itemPreviewHtml = '';

                if (items.length > 0) {
                    const previewItems = items.slice(0, 3);
                    itemPreviewHtml = previewItems.map(i => `
                        <div class="pol-preview-row">
                            <span class="pol-preview-name" title="${escapeHtmlPol(i.nama_barang)}">• ${escapeHtmlPol(i.nama_barang)}</span>
                            <span class="pol-preview-val">${i.qty} × ${escapeHtmlPol(i.total_hpp_rp)}</span>
                        </div>
                    `).join('');

                    if (items.length > 3) {
                        itemPreviewHtml += `
                            <div class="pol-preview-more">
                                <i class="fa fa-plus-circle mr-1"></i>${items.length - 3} barang lainnya...
                            </div>`;
                    }
                } else {
                    itemPreviewHtml = `<div class="text-muted small py-3 text-center">Tidak ada item</div>`;
                }

                cardsHtml += `
                    <div class="pol-item-card">
                        <div>
                            <div class="pol-item-head">
                                <span class="pol-kode-badge btn-copy-kode" data-kode="${escapeHtmlPol(item.kode_plan)}" title="Klik untuk salin kode">
                                    <i class="fa fa-hashtag"></i>${escapeHtmlPol(item.kode_plan)}
                                </span>
                                <span class="pol-date-meta">
                                    <i class="fa fa-calendar-alt mr-1"></i>${escapeHtmlPol(item.tanggal)}
                                </span>
                            </div>

                            <div class="pol-store-row">
                                <div class="pol-store-name" title="${escapeHtmlPol(item.nama_toko)}">
                                    <i class="fa fa-store text-success" style="font-size: 0.78rem;"></i>
                                    <span>${escapeHtmlPol(item.nama_toko)}</span>
                                </div>
                                <div class="pol-meta-chips">
                                    <span class="pol-meta-chip" title="Jumlah jenis barang">
                                        <i class="fa fa-layer-group text-primary"></i>${items.length} Item
                                    </span>
                                    <span class="pol-meta-chip" title="Total qty">
                                        <i class="fa fa-box text-success"></i>${item.total_item} Pcs
                                    </span>
                                </div>
                            </div>

                            <div class="pol-preview-box">
                                ${itemPreviewHtml}
                            </div>
                        </div>

                        <div class="pol-item-foot">
                            <div>
                                <span class="pol-grand-label">Grand Total</span>
                                <span class="pol-grand-val">${escapeHtmlPol(item.grand_total_rp)}</span>
                            </div>
                            <div class="pol-act-group">
                                <button type="button" class="pol-act-btn pol-act-detail btn-detail-plan" data-id="${item.id}" title="Lihat Detail">
                                    <i class="fa fa-eye"></i>
                                </button>
                                <button type="button" class="pol-act-btn pol-act-print btn-print-card" data-id="${item.id}" title="Print Nota Thermal">
                                    <i class="fa fa-print"></i>
                                </button>
                                <button type="button" class="pol-act-btn pol-act-pdf btn-download-card" data-id="${item.id}" title="Download PDF">
                                    <i class="fa fa-file-pdf"></i>
                                </button>
                                <button type="button" class="pol-act-btn pol-act-del btn-delete-plan" data-id="${item.id}" data-kode="${escapeHtmlPol(item.kode_plan)}" title="Hapus Plan Order">
                                    <i class="fa fa-trash-alt"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                `;
            });

            $('#listData').html(`<div class="pol-grid">${cardsHtml}</div>`);

            if (pagination) {
                totalPage = pagination.total_pages;
                currentPage = pagination.current_page;
                let display_from = ((pagination.per_page * (currentPage - 1)) + 1);
                let display_to = Math.min(display_from + dataList.length - 1, pagination.total);

                $('#countPage').text(`${display_from} - ${display_to}`);
                $('#totalPage').text(pagination.total);

                if (typeof renderPagination === 'function') {
                    renderPagination(pagination);
                }
            }
        }

        // Salin kode plan saat badge diklik
        $(document).off('click', '.btn-copy-kode').on('click', '.btn-copy-kode', function() {
            const kode = $(this).data('kode');
            if (!kode) return;
            navigator.clipboard.writeText(kode).then(() => {
                notyf.success(`Kode ${kode} disalin`);
            }).catch(() => {
                notyf.error('Gagal menyalin kode');
            });
        });

        // Filter tanggal (sebelumnya belum di-bind)
        async function filterList() {
            let dateRangePickerList = initializeDateRangePicker();

            $('#custom-filter').off('submit').on('submit', async function(e) {
                e.preventDefault();
                let startDate = dateRangePickerList.data('daterangepicker')?.startDate;
                let endDate = dateRangePickerList.data('daterangepicker')?.endDate;

                customFilter = {};
                if ($('#daterange').val() !== '' && startDate && endDate) {
                    customFilter.startDate = startDate.startOf('day').format('YYYY-MM-DD HH:mm:ss');
                    customFilter.endDate = endDate.endOf('day').format('YYYY-MM-DD HH:mm:ss');
                }

                defaultSearch = $('.tb-search').val();
                defaultLimitPage = $('#limitPage').val();
                currentPage = 1;
                await getListData(defaultLimitPage, currentPage, defaultAscending, defaultSearch, customFilter);
            });

            $('#tb-reset').off('click').on('click', async function() {
                $('#daterange').val('');
                $('.tb-search').val('');
                customFilter = {};
                defaultSearch = '';
                currentPage = 1;
                await getListData(defaultLimitPage, currentPage, defaultAscending, defaultSearch, customFilter);
            });
        }

        // Buka modal detail
        $(document).off('click', '.btn-detail-plan').on('click', '.btn-detail-plan', function() {
            const id = $(this).data('id');
            const selectedPlan = currentPlanData.find(item => item.id == id);

            if (!selectedPlan) {
                notyf.error('Data detail tidak ditemukan!');
                return;
            }

            $('#detailKodePlan').text(selectedPlan.kode_plan);
            $('#detailNamaToko').text(selectedPlan.nama_toko);
            $('#detailTanggal').text(selectedPlan.tanggal);
            $('#detailTotalQty').text(`${selectedPlan.total_item} Pcs`);
            $('#detailGrandTotal').text(selectedPlan.grand_total_rp);
            $('#detailFootQty').text(`${selectedPlan.total_item} Pcs`);
            $('#detailFootTotal').text(selectedPlan.grand_total_rp);
            $('#modal-btn-print').attr('data-id', selectedPlan.id).data('id', selectedPlan.id);
            $('#modal-btn-pdf').attr('data-id', selectedPlan.id).data('id', selectedPlan.id);

            let tbodyHtml = '';
            if (selectedPlan.items && selectedPlan.items.length > 0) {
                selectedPlan.items.forEach((item, index) => {
                    tbodyHtml += `
                        <tr>
                            <td class="text-center text-muted">${index + 1}</td>
                            <td style="word-break: break-word; overflow-wrap: anywhere; white-space: normal; font-weight: 500;">
                                ${escapeHtmlPol(item.nama_barang)}
                            </td>
                            <td class="text-center font-weight-bold">${item.qty}</td>
                            <td class="text-right text-nowrap">${formatRupiah(item.hpp)}</td>
                            <td class="text-right text-nowrap font-weight-bold text-success">${escapeHtmlPol(item.total_hpp_rp)}</td>
                        </tr>
                    `;
                });
            } else {
                tbodyHtml = `<tr><td colspan="5" class="text-center text-muted py-4">Tidak ada detail barang</td></tr>`;
            }

            $('#detailItemList').html(tbodyHtml);
            $('#modal-form').modal('show');
        });

        async function deleteData() {
            $(document).off('click', '.btn-delete-plan').on('click', '.btn-delete-plan', async function(e) {
                e.preventDefault();
                let id = $(this).attr('data-id');
                let kodePlan = $(this).attr('data-kode') || 'item ini';

                swal({
                    title: 'Hapus Plan Order',
                    text: `Apakah Anda yakin ingin menghapus ${kodePlan}?`,
                    type: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, Hapus!',
                    cancelButtonText: 'Tidak, Batal!',
                    confirmButtonColor: '#dc3545',
                    cancelButtonColor: '#6c757d',
                    reverseButtons: true,
                    confirmButtonClass: 'btn btn-danger',
                    cancelButtonClass: 'btn btn-secondary',
                }).then(async (result) => {
                    if (result === true || result.value || result.isConfirmed) {
                        let postDataRest = await renderAPI(
                            'DELETE',
                            '{{ route('planorder.delete') }}', {
                                id: id,
                                toko_id: typeof tokoId !== 'undefined' ? tokoId : ''
                            }
                        ).then(response => response).catch(error => error.response);

                        if (postDataRest && postDataRest.status == 200) {
                            setTimeout(() => {
                                getListData(defaultLimitPage, currentPage, defaultAscending, defaultSearch, customFilter);
                            }, 350);
                            notificationAlert('success', 'Pemberitahuan', postDataRest.data.message || 'Plan Order berhasil dihapus');
                        } else {
                            notificationAlert('error', 'Gagal', postDataRest?.data?.message || 'Gagal menghapus Plan Order');
                        }
                    }
                }).catch(swal.noop);
            });
        }

        // Handler Print Thermal Nota 80mm (Rapi & Terstruktur)
        $(document).off('click', '.btn-print-card').on('click', '.btn-print-card', function(e) {
            e.preventDefault();
            const id = $(this).data('id');
            const selectedPlan = currentPlanData.find(item => item.id == id);

            if (!selectedPlan || !selectedPlan.items) {
                notyf.error('Data plan tidak ditemukan!');
                return;
            }

            let tableRows = '';
            selectedPlan.items.forEach((p, i) => {
                tableRows += `
                    <tr class="item-name-row">
                        <td colspan="2">
                            <strong>${i + 1}.</strong> ${escapeHtmlPol(p.nama_barang)}
                        </td>
                    </tr>
                    <tr class="item-val-row">
                        <td class="qty-col">${p.qty} pcs × ${escapeHtmlPol(formatRupiah(p.hpp))}</td>
                        <td class="sub-col">${escapeHtmlPol(p.total_hpp_rp)}</td>
                    </tr>
                `;
            });

            const htmlContent = `
                <!DOCTYPE html>
                <html>
                <head>
                    <title>Nota_${escapeHtmlPol(selectedPlan.kode_plan)}</title>
                    <style>
                        @page { size: 80mm auto; margin: 0; }
                        * { box-sizing: border-box; }
                        body {
                            font-family: 'Consolas', 'Courier New', monospace;
                            width: 72mm;
                            margin: 0 auto;
                            padding: 10px 4px 14px;
                            font-size: 10.5px;
                            color: #000;
                            line-height: 1.28;
                        }
                        .hdr { text-align: center; padding-bottom: 6px; border-bottom: 2px solid #000; }
                        .hdr-title { font-size: 14px; font-weight: bold; letter-spacing: 1px; }
                        .hdr-store { font-size: 12px; font-weight: bold; margin-top: 2px; }
                        .hdr-sub { font-size: 9.5px; color: #333; margin-top: 2px; }
                        .meta { width: 100%; border-collapse: collapse; margin: 6px 0; font-size: 10px; }
                        .meta td { padding: 1px 0; vertical-align: top; }
                        .meta .k { width: 22mm; font-weight: bold; }
                        .dash { border-top: 1px dashed #000; margin: 6px 0; }
                        .items { width: 100%; border-collapse: collapse; table-layout: fixed; }
                        .item-name-row td {
                            padding-top: 4px;
                            word-break: break-word;
                            overflow-wrap: anywhere;
                            font-size: 10px;
                        }
                        .item-val-row td {
                            padding-bottom: 4px;
                            border-bottom: 1px dotted #999;
                            font-size: 10px;
                        }
                        .item-val-row .qty-col { width: 58%; padding-left: 10px; color: #222; }
                        .item-val-row .sub-col { width: 42%; text-align: right; font-weight: bold; }
                        .totals { width: 100%; border-collapse: collapse; margin-top: 4px; }
                        .totals td { padding: 2px 0; }
                        .totals .lbl { font-weight: bold; font-size: 11px; }
                        .totals .val { text-align: right; font-weight: bold; font-size: 13px; }
                        .ftr { text-align: center; margin-top: 10px; font-size: 9.5px; border-top: 1px dashed #000; padding-top: 6px; }
                    </style>
                </head>
                <body>
                    <div class="hdr">
                        <div class="hdr-title">PLAN ORDER</div>
                        <div class="hdr-store">${escapeHtmlPol(selectedPlan.nama_toko)}</div>
                        <div class="hdr-sub">Dicetak: ${getCurrentDateTime()}</div>
                    </div>

                    <table class="meta">
                        <tr><td class="k">Kode Plan</td><td>: ${escapeHtmlPol(selectedPlan.kode_plan)}</td></tr>
                        <tr><td class="k">Tanggal</td><td>: ${escapeHtmlPol(selectedPlan.tanggal)}</td></tr>
                        <tr><td class="k">Total Item</td><td>: ${selectedPlan.items.length} jenis / ${selectedPlan.total_item} Pcs</td></tr>
                    </table>

                    <div class="dash"></div>

                    <table class="items">
                        <tbody>${tableRows}</tbody>
                    </table>

                    <div class="dash"></div>

                    <table class="totals">
                        <tr>
                            <td class="lbl">TOTAL QTY</td>
                            <td style="text-align: right; font-weight: bold;">${selectedPlan.total_item} Pcs</td>
                        </tr>
                        <tr>
                            <td class="lbl">GRAND TOTAL</td>
                            <td class="val">${escapeHtmlPol(selectedPlan.grand_total_rp)}</td>
                        </tr>
                    </table>

                    <div class="ftr">
                        Catatan: Periksa stok fisik sebelum order.<br>
                        *** TERIMA KASIH ***
                    </div>

                    <script>
                        window.onload = function() {
                            window.print();
                            setTimeout(function() { window.close(); }, 500);
                        };
                    <\/script>
                </body>
                </html>
            `;

            const printWindow = window.open('', '_blank');
            if (printWindow) {
                printWindow.document.open();
                printWindow.document.write(htmlContent);
                printWindow.document.close();
            } else {
                notyf.error('Pop-up diblokir oleh browser. Izinkan pop-up untuk mencetak.');
            }
        });

        // Handler Download PDF Profesional per Card (Tema Emerald)
        $(document).off('click', '.btn-download-card').on('click', '.btn-download-card', function(e) {
            e.preventDefault();
            const id = $(this).data('id');
            const selectedPlan = currentPlanData.find(item => item.id == id);

            if (!selectedPlan || !selectedPlan.items) {
                notyf.error('Data plan tidak ditemukan!');
                return;
            }

            const { jsPDF } = window.jspdf || {};
            if (!jsPDF) {
                notyf.error('Library jsPDF tidak ditemukan!');
                return;
            }

            const doc = new jsPDF({ orientation: 'portrait', unit: 'mm', format: 'a4' });
            const pageW = doc.internal.pageSize.getWidth();
            const pageH = doc.internal.pageSize.getHeight();
            const marginX = 14;

            // Header Banner Emerald
            doc.setFillColor(5, 150, 105);
            doc.rect(0, 0, pageW, 28, 'F');

            doc.setTextColor(255, 255, 255);
            doc.setFont('helvetica', 'bold');
            doc.setFontSize(17);
            doc.text('PLAN ORDER', marginX, 13);

            doc.setFont('helvetica', 'normal');
            doc.setFontSize(9.5);
            doc.text(`Kode Plan: ${selectedPlan.kode_plan}`, marginX, 20);

            doc.setFont('helvetica', 'bold');
            doc.setFontSize(11);
            doc.text(String(selectedPlan.nama_toko || '-'), pageW - marginX, 13, { align: 'right' });

            doc.setFont('helvetica', 'normal');
            doc.setFontSize(8.5);
            doc.text(`Tanggal Plan: ${selectedPlan.tanggal}`, pageW - marginX, 20, { align: 'right' });

            // Summary KPI Strip
            const kpiY = 34;
            const kpiH = 16;
            const kpiW = (pageW - marginX * 2 - 6) / 3;
            const kpis = [
                { label: 'JUMLAH JENIS', value: `${selectedPlan.items.length} Barang`, bg: [248, 250, 252], border: [226, 232, 240], txt: [15, 23, 42] },
                { label: 'TOTAL QTY', value: `${selectedPlan.total_item} Pcs`, bg: [248, 250, 252], border: [226, 232, 240], txt: [15, 23, 42] },
                { label: 'GRAND TOTAL (HPP)', value: String(selectedPlan.grand_total_rp || 'Rp 0'), bg: [236, 253, 245], border: [167, 243, 208], txt: [4, 120, 87] },
            ];

            kpis.forEach((k, idx) => {
                const x = marginX + idx * (kpiW + 3);
                doc.setFillColor(...k.bg);
                doc.setDrawColor(...k.border);
                doc.roundedRect(x, kpiY, kpiW, kpiH, 2, 2, 'FD');

                doc.setFont('helvetica', 'bold');
                doc.setFontSize(7);
                doc.setTextColor(100, 116, 139);
                doc.text(k.label, x + 4, kpiY + 5.5);

                doc.setFontSize(10.5);
                doc.setTextColor(...k.txt);
                doc.text(k.value, x + 4, kpiY + 12.2);
            });

            // Data Table
            const tableData = selectedPlan.items.map((p, i) => [
                i + 1,
                String(p.nama_barang || '-'),
                `${p.qty}`,
                formatRupiah(p.hpp),
                String(p.total_hpp_rp || 'Rp 0')
            ]);

            doc.autoTable({
                startY: kpiY + kpiH + 7,
                margin: { left: marginX, right: marginX, bottom: 22 },
                head: [['NO', 'NAMA BARANG', 'QTY', 'HPP', 'TOTAL HPP']],
                body: tableData,
                foot: [['', 'TOTAL KESELURUHAN', `${selectedPlan.total_item} Pcs`, '', String(selectedPlan.grand_total_rp || 'Rp 0')]],
                theme: 'grid',
                styles: {
                    fontSize: 8.5,
                    cellPadding: 3,
                    overflow: 'linebreak',
                    textColor: [30, 41, 59],
                    lineColor: [226, 232, 240],
                    lineWidth: 0.25,
                    valign: 'middle'
                },
                headStyles: {
                    fillColor: [15, 23, 42],
                    textColor: [255, 255, 255],
                    fontSize: 8,
                    fontStyle: 'bold',
                    halign: 'center'
                },
                alternateRowStyles: {
                    fillColor: [248, 250, 252]
                },
                columnStyles: {
                    0: { halign: 'center', cellWidth: 11 },
                    1: { halign: 'left' },
                    2: { halign: 'center', cellWidth: 18, fontStyle: 'bold' },
                    3: { halign: 'right', cellWidth: 32 },
                    4: { halign: 'right', cellWidth: 36, fontStyle: 'bold' }
                },
                footStyles: {
                    fillColor: [236, 253, 245],
                    textColor: [6, 95, 70],
                    fontSize: 8.5,
                    fontStyle: 'bold',
                    halign: 'right'
                },
                didParseCell: (data) => {
                    if (data.section === 'foot' && data.column.index === 2) {
                        data.cell.styles.halign = 'center';
                    }
                    if (data.section === 'head' && data.column.index === 1) {
                        data.cell.styles.halign = 'left';
                    }
                },
                didDrawPage: (data) => {
                    // Footer setiap halaman
                    doc.setFontSize(7.5);
                    doc.setTextColor(148, 163, 184);
                    doc.setFont('helvetica', 'normal');
                    doc.text(`Dicetak pada: ${getCurrentDateTime()}  •  ${selectedPlan.kode_plan}`, marginX, pageH - 8);
                    doc.text(`Halaman ${data.pageNumber}`, pageW - marginX, pageH - 8, { align: 'right' });
                }
            });

            // Area Tanda Tangan jika cukup ruang di halaman terakhir
            let finalY = (doc.lastAutoTable && doc.lastAutoTable.finalY) ? doc.lastAutoTable.finalY + 14 : 240;
            if (finalY + 28 < pageH - 14) {
                const sigLeft = marginX + 18;
                const sigRight = pageW - marginX - 42;
                doc.setFontSize(8.5);
                doc.setTextColor(71, 85, 105);
                doc.setFont('helvetica', 'normal');
                doc.text('Dibuat Oleh,', sigLeft, finalY, { align: 'center' });
                doc.text('Disetujui Oleh,', sigRight, finalY, { align: 'center' });

                doc.setDrawColor(148, 163, 184);
                doc.line(sigLeft - 22, finalY + 18, sigLeft + 22, finalY + 18);
                doc.line(sigRight - 22, finalY + 18, sigRight + 22, finalY + 18);

                doc.setFontSize(7.5);
                doc.text('( ........................ )', sigLeft, finalY + 22.5, { align: 'center' });
                doc.text('( ........................ )', sigRight, finalY + 22.5, { align: 'center' });
            }

            doc.save(`${selectedPlan.kode_plan}.pdf`);
        });

        async function initPageLoad() {
            await Promise.all([
                filterList(),
                getListData(defaultLimitPage, currentPage, defaultAscending, defaultSearch, customFilter),
                searchList(),
                deleteData()
            ]);
        }
    </script>
@endsection
