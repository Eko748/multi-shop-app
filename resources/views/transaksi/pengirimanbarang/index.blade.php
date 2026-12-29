@extends('layouts.main')

@section('title')
    Pengiriman Barang
@endsection

@section('css')
    <link rel="stylesheet" href="{{ asset('css/button-action.css') }}">
    <link rel="stylesheet" href="{{ asset('css/table.css') }}">
    <link rel="stylesheet" href="{{ asset('css/daterange-picker.css') }}">
    <link rel="stylesheet" href="{{ asset('css/sweetalert2.css') }}">
    <link rel="stylesheet" href="{{ asset('css/flatpickr.min.css') }}">
    <style>
        .pg-page > .pcoded-content {
            padding-top: 10px !important;
        }

        .pg-page .page-header {
            margin-top: 6px !important;
            margin-bottom: 10px !important;
            padding-top: 4px !important;
            padding-bottom: 4px !important;
        }

        .pg-card {
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 1px 4px rgba(15, 23, 42, 0.04);
        }

        .pg-toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.65rem;
            padding: 0.65rem 1rem;
            background: #ffffff;
            border-bottom: 1px solid #e2e8f0;
            flex-wrap: wrap;
        }

        .pg-toolbar-left,
        .pg-toolbar-right {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            flex-wrap: wrap;
        }

        .pg-toolbar .btn {
            height: 38px;
            font-size: 0.82rem;
            border-radius: 7px;
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            padding: 0 0.85rem;
            font-weight: 600;
            margin: 0 !important;
        }

        .pg-limit-select {
            width: 72px !important;
            min-width: 72px;
            height: 38px !important;
            font-weight: 600;
            padding: 0 0.45rem !important;
        }

        .pg-search-wrap {
            position: relative;
            width: 230px;
        }

        .pg-search-wrap i {
            position: absolute;
            left: 0.7rem;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 0.78rem;
            pointer-events: none;
        }

        .pg-search-wrap .form-control {
            padding-left: 2rem !important;
            width: 100%;
        }

        .pg-filter-drawer {
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            padding: 0.65rem 1rem;
        }

        .pg-table {
            margin: 0 !important;
            font-size: 0.82rem;
        }

        .pg-table thead th {
            background: #f1f5f9 !important;
            color: #334155;
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.03em;
            padding: 0.55rem 0.55rem !important;
            border-bottom: 1px solid #cbd5e1 !important;
            white-space: nowrap;
            vertical-align: middle !important;
        }

        .pg-table tbody td {
            padding: 0.45rem 0.55rem !important;
            vertical-align: middle !important;
            border-bottom: 1px solid #e2e8f0;
            font-variant-numeric: tabular-nums;
        }

        .pg-table tbody tr:hover td {
            background-color: #f0fdf4 !important;
        }

        /* Modern Action Buttons */
        .pg-act-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.3rem;
            height: 28px;
            padding: 0 0.55rem;
            border-radius: 6px;
            border: 1px solid transparent;
            font-size: 0.72rem;
            font-weight: 600;
            line-height: 1;
            text-decoration: none !important;
            white-space: nowrap;
            cursor: pointer;
            transition: all 0.15s ease;
        }

        .pg-act-btn i { font-size: 0.74rem; line-height: 1; }

        .pg-act-print { background: #ecfdf5; border-color: #a7f3d0; color: #047857 !important; }
        .pg-act-print:hover { background: #059669; border-color: #059669; color: #ffffff !important; }

        .pg-act-verif { background: #dcfce7; border-color: #86efac; color: #166534 !important; }
        .pg-act-verif:hover { background: #16a34a; border-color: #16a34a; color: #ffffff !important; }

        .pg-act-edit { background: #fffbeb; border-color: #fde68a; color: #b45309 !important; }
        .pg-act-edit:hover { background: #d97706; border-color: #d97706; color: #ffffff !important; }

        .pg-act-detail { background: #f0f9ff; border-color: #bae6fd; color: #0369a1 !important; }
        .pg-act-detail:hover { background: #0284c7; border-color: #0284c7; color: #ffffff !important; }

        .pg-act-dl { background: #f0fdfa; border-color: #99f6e4; color: #0f766e !important; }
        .pg-act-dl:hover { background: #0d9488; border-color: #0d9488; color: #ffffff !important; }

        .pg-act-del { background: #fef2f2; border-color: #fecaca; color: #b91c1c !important; }
        .pg-act-del:hover { background: #dc2626; border-color: #dc2626; color: #ffffff !important; }

        /* Shimmer Skeleton */
        .pg-skel {
            display: inline-block;
            height: 14px;
            border-radius: 5px;
            background: linear-gradient(90deg, #e2e8f0 25%, #f1f5f9 50%, #e2e8f0 75%);
            background-size: 200% 100%;
            animation: pg-shimmer 1.2s ease-in-out infinite;
            vertical-align: middle;
        }

        .pg-skel-btn { height: 26px; width: 54px; border-radius: 6px; }

        @keyframes pg-shimmer {
            0% { background-position: 200% 0; }
            100% { background-position: -200% 0; }
        }

        /* Modal Tambah & Detail Polish */
        .pg-modal-panel {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 0.85rem 1rem 0.25rem;
            margin-bottom: 0.85rem;
        }

        .pg-or-pill {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0.22rem 0.65rem;
            border-radius: 999px;
            background: #e2e8f0;
            color: #475569;
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            margin-top: 1.65rem;
        }

        .pg-table-wrap {
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            overflow: hidden;
            background: #ffffff;
        }

        .pg-detail-head-card {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 0.85rem 1rem;
            margin-bottom: 0.85rem;
        }

        .pgd-meta-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 0.65rem 0.9rem;
        }

        .pgd-meta-item {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 0.5rem 0.7rem;
        }

        .pgd-meta-item.is-main {
            background: #ecfdf5;
            border-color: #a7f3d0;
        }

        .pgd-label {
            font-size: 0.67rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #64748b;
            display: flex;
            align-items: center;
            gap: 0.3rem;
        }

        .pgd-label i { color: #059669; }

        .pgd-value {
            font-size: 0.88rem;
            font-weight: 700;
            color: #0f172a;
            margin-top: 0.15rem;
            font-variant-numeric: tabular-nums;
            word-break: break-word;
        }

        .pgd-meta-item.is-main .pgd-value {
            color: #047857;
            font-size: 0.96rem;
        }

        .pg-footer {
            padding: 0.55rem 1rem;
            border-top: 1px solid #e2e8f0;
            background: #ffffff;
            font-size: 0.8rem;
            color: #475569;
        }

        @media (max-width: 991.98px) {
            .pgd-meta-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }

        @media (max-width: 575.98px) {
            .pgd-meta-grid { grid-template-columns: 1fr; }
            .pg-or-pill { margin-top: 0; margin-bottom: 0.5rem; }
            .pg-search-wrap { width: 100%; }
        }
    </style>
@endsection

@section('content')
    @php
        $activeToko = session('active_toko_id', auth()->user()->toko_id ?? 'ALL');
        $isAllToko = strtoupper($activeToko) === 'ALL';
        $tokoNama =
            auth()->user()->toko?->nama ??
            (session()->has('active_toko_name') ? session('active_toko_name') : 'Toko Pusat / Admin');
        $tokoId = auth()->user()->toko_id ?? session('active_toko_id');
    @endphp

    <div class="pcoded-main-container pg-page">
        <div class="pcoded-content pt-1 mt-1">
            @include('components.breadcrumbs')
            <div class="row">
                <div class="col-xl-12">
                    <div class="card pg-card m-0">
                        <div class="pg-toolbar">
                            <div class="pg-toolbar-left">
                                <button class="btn btn-primary text-white add-data" type="button"
                                    title="Tambah Pengiriman Barang">
                                    <i class="fa fa-plus-circle"></i> Tambah
                                </button>
                                <button class="btn-dynamic btn btn-outline-secondary" type="button"
                                    data-toggle="collapse" data-target="#filter-collapse" aria-expanded="false"
                                    aria-controls="filter-collapse" data-container="body"
                                    data-placement="top" title="Filter Pengiriman Barang">
                                    <i class="fa fa-filter"></i> Filter
                                </button>
                            </div>
                            <div class="pg-toolbar-right">
                                <select name="limitPage" id="limitPage" class="form-control pg-limit-select"
                                    title="Jumlah baris per halaman">
                                    <option value="10">10</option>
                                    <option value="20">20</option>
                                    <option value="30">30</option>
                                </select>
                                <div class="pg-search-wrap">
                                    <i class="fa fa-search"></i>
                                    <input id="tb-search" class="tb-search form-control" type="search"
                                        name="search" placeholder="Cari resi / toko..." aria-label="search">
                                </div>
                            </div>
                        </div>
                        <div class="content">
                            <x-adminlte-alerts />
                            <div class="collapse" id="filter-collapse">
                                <div class="pg-filter-drawer">
                                    <form id="custom-filter" class="d-flex flex-wrap align-items-center" style="gap: 0.5rem;">
                                        <div class="input-group" style="width: 260px;">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fa fa-calendar"></i></span>
                                            </div>
                                            <input class="form-control" type="text" id="daterange" name="daterange"
                                                placeholder="Pilih rentang tanggal">
                                        </div>
                                        <div class="d-flex align-items-center">
                                            <button form="custom-filter" class="btn btn-info" id="tb-filter" type="submit">
                                                <i class="fa fa-magnifying-glass"></i>Cari
                                            </button>
                                            <button type="button" class="btn btn-secondary" id="tb-reset">
                                                <i class="fa fa-rotate"></i>Reset
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                            <div class="card-body p-0">
                                <div class="table-responsive table-scroll-wrapper">
                                    <table class="table table-hover pg-table m-0">
                                        <thead>
                                            <tr class="tb-head">
                                                <th class="text-center text-wrap align-middle">No</th>
                                                <th class="text-wrap align-middle">Status</th>
                                                <th class="text-wrap align-middle">Tgl Kirim</th>
                                                <th class="text-wrap align-middle">Tgl Terima</th>
                                                <th class="text-wrap align-middle">No. Resi</th>
                                                <th class="text-wrap align-middle">Toko Tujuan</th>
                                                <th class="text-wrap align-middle">Toko Asal</th>
                                                <th class="text-wrap align-middle">Pengirim</th>
                                                <th class="text-right text-wrap align-middle">Qty</th>
                                                <th class="text-wrap align-middle text-center">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody id="listData">
                                        </tbody>
                                    </table>
                                </div>
                                <div class="pg-footer d-flex flex-column flex-md-row justify-content-between align-items-center">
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
    </div>

    <div class="modal fade" id="modal-form" tabindex="-1" role="dialog" aria-labelledby="modal-form-label"
        aria-hidden="true">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modal-title">Tambah Pengiriman Barang</h5>
                    <button type="button" class="btn-close reset-all close" data-bs-dismiss="modal"
                        aria-label="Close"><i class="fa fa-xmark"></i></button>
                </div>
                <div class="modal-body">
                    <form id="formTambahData">
                        <div class="pg-modal-panel">
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group mb-2">
                                        <label><i class="fa fa-store text-success mr-1"></i>Toko Asal<sup class="text-danger">*</sup></label>
                                        <input type="text" class="form-control" value="{{ $tokoNama }}" disabled>
                                        <input type="hidden" id="toko_asal_id" value="{{ $tokoId }}">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group mb-2">
                                        <label for="toko_tujuan_id"><i class="fa fa-location-dot text-success mr-1"></i>Toko Tujuan<sup class="text-danger">*</sup></label>
                                        <select id="toko_tujuan_id" class="form-control select2" required>
                                            <option value="">Pilih Toko Tujuan</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mb-2">
                                        <label for="toko_group_id"><i class="fa fa-layer-group text-success mr-1"></i>Group Toko<sup class="text-danger">*</sup></label>
                                        <select id="toko_group_id" class="form-control select2" required>
                                            <option value="">Pilih Group Toko</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-3 mt-1">
                                    <div class="form-group mb-2">
                                        <label for="send_at"><i class="fa fa-calendar-day text-success mr-1"></i>Tanggal Kirim<sup class="text-danger">*</sup></label>
                                        <input type="datetime-local" id="send_at" class="form-control"
                                            placeholder="Masukkan Tanggal Kirim" required>
                                    </div>
                                </div>
                                <div class="col-md-3 mt-1">
                                    <div class="form-group mb-2">
                                        <label for="ekspedisi"><i class="fa fa-truck text-success mr-1"></i>Ekspedisi</label>
                                        <input type="text" id="ekspedisi" class="form-control"
                                            placeholder="Nama ekspedisi" required>
                                    </div>
                                </div>
                                <div class="col-md-6 mt-1">
                                    <div class="form-group mb-2">
                                        <label for="no_resi"><i class="fa fa-barcode text-success mr-1"></i>No Resi<sup class="text-danger">*</sup></label>
                                        <input type="text" id="no_resi" class="form-control"
                                            placeholder="Masukkan no resi" required>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="pg-modal-panel">
                            <div class="row">
                                <div class="col-md-5">
                                    <div class="form-group mb-2">
                                        <label><i class="fa fa-qrcode text-success mr-1"></i>Scan QR Code</label>
                                        <input type="text" id="scan_batch_input" class="form-control"
                                            placeholder="Scan QR / input QR lalu Enter" autofocus>
                                    </div>
                                </div>
                                <div class="col-md-2 d-flex flex-column align-items-center justify-content-start text-center">
                                    <span class="pg-or-pill">Atau</span>
                                    <small id="scan-info" style="display:none;" class="text-muted mt-1"></small>
                                </div>
                                <div class="col-md-5">
                                    <div class="form-group mb-2">
                                        <label><i class="fa fa-box text-success mr-1"></i>Pilih Barang Manual</label>
                                        <select id="select_batch_manual" class="form-control select2"></select>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="pg-table-wrap">
                            <div class="table-responsive">
                                <table class="table table-hover pg-table" id="table-detail">
                                    <thead>
                                        <tr>
                                            <th class="text-center" style="width: 50px;">No</th>
                                            <th>Barang</th>
                                            <th class="text-right" style="width: 130px;">Hpp</th>
                                            <th class="text-center" style="width: 150px;">Qty yang dikirim</th>
                                            <th class="text-center" style="width: 80px;">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" aria-label="Close">
                        <i class="fa fa-circle-xmark mr-1"></i> Tutup
                    </button>

                    <button type="button" class="btn btn-warning text-dark" id="btn-draft">
                        <i class="fa fa-save mr-1"></i> Simpan Draft
                    </button>

                    <button type="button" class="btn btn-primary" id="submit-button">
                        <i class="fa fa-save mr-1"></i> Simpan Final
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modal-verifikasi">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modal-title"><i
                            class="fa fa-circle-check mr-1 text-success"></i>Verifikasi Pengiriman Barang</h5>
                    <button type="button" class="btn-close reset-all close" data-bs-dismiss="modal"
                        aria-label="Close"><i class="fa fa-xmark"></i></button>
                </div>
                <div class="modal-body">
                    <div class="card mb-3">
                        <div class="card-body p-0">
                            <div class="row">
                                <div class="col-12 col-md-4 mb-2">
                                    <div
                                        class="list-group-item d-flex justify-content-between align-items-center border rounded p-3">
                                        <h5 class="mb-0"><i class="fa fa-barcode mr-1"></i> No Resi</h5>
                                        <span id="info-no-resi" class="badge badge-secondary"></span>
                                    </div>
                                </div>
                                <div class="col-12 col-md-4 mb-2">
                                    <div
                                        class="list-group-item d-flex justify-content-between align-items-center border rounded p-3">
                                        <h5 class="mb-0"><i class="fa fa-truck mr-1"></i> Ekspedisi</h5>
                                        <span id="info-ekspedisi" class="badge badge-secondary"></span>
                                    </div>
                                </div>
                                <div class="col-12 col-md-4 mb-2">
                                    <div
                                        class="list-group-item d-flex justify-content-between align-items-center border rounded p-3">
                                        <h5 class="mb-0"><i class="fa fa-circle-info mr-1"></i> Status</h5>
                                        <span id="info-status" class="badge badge-secondary"></span>
                                    </div>
                                </div>
                                <div class="col-12 col-md-4 mb-2">
                                    <div
                                        class="list-group-item d-flex justify-content-between align-items-center border rounded p-3">
                                        <h5 class="mb-0"><i class="fa fa-shop mr-1"></i> Toko Asal</h5>
                                        <span id="info-toko-asal" class="badge badge-secondary"></span>
                                    </div>
                                </div>
                                <div class="col-12 col-md-4 mb-2">
                                    <div
                                        class="list-group-item d-flex justify-content-between align-items-center border rounded p-3">
                                        <h5 class="mb-0"><i class="fa fa-shop mr-1"></i> Toko Tujuan</h5>
                                        <span id="info-toko-tujuan" class="badge badge-secondary"></span>
                                    </div>
                                </div>
                                <div class="col-12 col-md-4 mb-2">
                                    <div
                                        class="list-group-item d-flex justify-content-between align-items-center border rounded p-3">
                                        <h5 class="mb-0"><i class="fa fa-user-tie mr-1"></i> Dikirim Oleh</h5>
                                        <span id="info-send-by" class="badge badge-secondary"></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <table class="table table-bordered" id="table-verifikasi">
                        <thead class="bg-light font-weight-bold">
                            <tr>
                                <td class="text-center">Barang / Batch</td>
                                <td class="text-center">Harga</td>
                                <td class="text-center">Qty Dikirim</td>
                                <td class="text-center">Qty Diterima</td>
                                <td class="text-center">Qty Problem</td>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" aria-label="Close">
                        <i class="fa fa-circle-xmark mr-1"></i> Tutup
                    </button>
                    <button id="submit-verifikasi" class="btn btn-success">
                        <i class="fa fa-circle-check mr-1"></i> Simpan Verifikasi
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modal-detail" tabindex="-1" role="dialog" aria-labelledby="modal-form-label"
        aria-hidden="true">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalDetail">Detail Pengiriman Barang</h5>
                    <button type="button" class="btn-close reset-all close" data-bs-dismiss="modal"
                        aria-label="Close"><i class="fa fa-xmark"></i></button>
                </div>
                <div class="modal-body card-body" id="modal-data">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" aria-label="Close"><i
                            class="fa fa-times mr-1"></i>Tutup</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('asset_js')
    <script src="{{ asset('js/moment.js') }}"></script>
    <script src="{{ asset('js/daterange-picker.js') }}"></script>
    <script src="{{ asset('js/daterange-custom.js') }}"></script>
    <script src="{{ asset('js/pagination-multi.js') }}"></script>
    <script src="{{ asset('js/flatpickr.js') }}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.29/jspdf.plugin.autotable.min.js"></script>
@endsection

@section('js')
    <script>
        let title = 'Pengiriman Barang';
        let defaultLimitPage = 30;
        let currentPage = 1;
        let totalPage = 1;
        let defaultAscending = 0;
        let defaultSearch = '';
        let customFilter = {};

        let defaultLimitPage2 = 10;
        let currentPage2 = 1;
        let totalPage2 = 1;
        let defaultAscending2 = 0;
        let defaultSearch2 = '';
        let customFilter2 = {};

        const fetchConfigMap = {
            getListData: {
                fn: getListData,
                getConfig: () => ({
                    limit: defaultLimitPage,
                    page: currentPage,
                    asc: defaultAscending,
                    search: defaultSearch,
                    filter: customFilter
                }),
                setPage: (val) => currentPage = val,
                getTotalPage: () => totalPage,
                setSearch: (val) => defaultSearch = val,
                setLimit: (val) => {
                    defaultLimitPage = val;
                }
            },
        };

        let selectOptions = [{
                id: '#toko_tujuan_id',
                isUrl: '{{ route('master.toko') }}',
                placeholder: 'Pilih Toko',
                isModal: '#modal-form',
                isFilter: {
                    not_self: {{ auth()->user()->toko_id }},
                },
            },
            {
                id: '#select_batch_manual',
                isFilter: {
                    toko_id: {{ auth()->user()->toko_id }},
                },
                isUrl: '{{ route('sb.batch.get') }}',
                placeholder: 'Pilih Barang',
                isModal: '#modal-form',
                isForm: true,
                isImage: true
            },
        ];

        let detailID = null;

        async function downloadPDF(encodedHeaderData) {
            const headerData = JSON.parse(decodeURIComponent(encodedHeaderData));

            try {
                let response = await renderAPI(
                    'GET',
                    '{{ route('distribusi.pengiriman.detail') }}', {
                        id: headerData.id,
                        all: true
                    }
                ).then(function(res) {
                    return res;
                }).catch(function(err) {
                    return err.response;
                });

                if (!response || response.status !== 200) {
                    notificationAlert('error', 'Gagal', 'Gagal mengambil data detail pengiriman atau data kosong.');
                    return;
                }

                const detailItems = response.data.data.item;

                const {
                    jsPDF
                } = window.jspdf;
                const doc = new jsPDF({
                    orientation: 'p',
                    unit: 'mm',
                    format: 'a4'
                });

                // --- HEADER NOTA ---
                doc.setFont("helvetica", "bold");
                doc.setFontSize(16);
                doc.text("NOTA DETAIL PENGIRIMAN", 14, 20);

                doc.setLineWidth(0.5);
                doc.line(14, 23, 196, 23);

                doc.setFontSize(10);
                doc.setFont("helvetica", "normal");

                // Informasi Pengiriman (Kiri)
                doc.text(`No. Resi       : ${headerData.no_resi ?? '-'}`, 14, 30);
                doc.text(`Ekspedisi     : ${headerData.ekspedisi ?? '-'}`, 14, 36);
                doc.text(`Toko Asal     : ${headerData.toko_asal ?? '-'}`, 14, 42);
                doc.text(`Pengirim      : ${headerData.nama_pengirim ?? '-'}`, 14, 48);

                // Informasi Pengiriman (Kanan)
                doc.text(`Toko Tujuan   : ${headerData.toko_tujuan ?? '-'}`, 110, 30);
                doc.text(`Tgl Kirim     : ${headerData.tgl_kirim ?? '-'}`, 110, 36);
                doc.text(
                    `Tgl Terima    : ${headerData.tgl_terima ? headerData.tgl_terima.replace(/<\/?[^>]+(>|$)/g, "") : '-'}`,
                    110, 42);
                doc.text(`Status        : ${headerData.status ?? '-'}`, 110, 48);

                // --- HITUNG MANUAL TOTAL QTY & MAPPING DATA TABEL ---
                let totalQtySend = 0;
                let totalQtyVerified = 0;

                const tableBody = detailItems.map((row, index) => {
                    // Ambil angka qty dan bersihkan jika tipenya string agar bisa dijumlahkan
                    const qtySend = parseInt(row.qty_send) || 0;
                    const qtyVerified = parseInt(row.qty_verified) || 0;

                    totalQtySend += qtySend;
                    totalQtyVerified += qtyVerified;

                    return [
                        index + 1,
                        row.barang,
                        row.suplier,
                        qtySend.toLocaleString('id-ID'),
                        qtyVerified.toLocaleString('id-ID')
                    ];
                });

                // --- STRUKTUR BARIS TOTAL MANDIRI (5 KOLOM PAS) ---
                tableBody.push([{
                        content: '',
                        colSpan: 1
                    }, // Kolom 1: No
                    {
                        content: '',
                        colSpan: 1
                    }, // Kolom 2: Nama Barang
                    {
                        content: 'Total',
                        styles: {
                            halign: 'right',
                            fontStyle: 'bold'
                        }
                    }, // Kolom 3: Supplier (Teks "Total")
                    {
                        content: totalQtySend.toLocaleString('id-ID'),
                        styles: {
                            halign: 'center',
                            fontStyle: 'bold'
                        }
                    }, // Kolom 4: Total Qty Kirim
                    {
                        content: totalQtyVerified.toLocaleString('id-ID'),
                        styles: {
                            halign: 'center',
                            fontStyle: 'bold'
                        }
                    } // Kolom 5: Total Qty Verif
                ]);

                // --- GENERATE TABEL ---
                doc.autoTable({
                    startY: 55,
                    head: [
                        ['No', 'Nama Barang', 'Supplier', 'Qty Kirim', 'Qty Verif']
                    ],
                    body: tableBody,
                    theme: 'striped',
                    headStyles: {
                        fillColor: [52, 73, 94],
                        textColor: [255, 255, 255],
                        fontStyle: 'bold'
                    },
                    styles: {
                        fontSize: 9,
                        cellPadding: 2.5
                    },
                    columnStyles: {
                        0: {
                            cellWidth: 15,
                            halign: 'center'
                        },
                        2: {
                            cellWidth: 35
                        },
                        3: {
                            cellWidth: 30,
                            halign: 'center'
                        },
                        4: {
                            cellWidth: 30,
                            halign: 'center'
                        }
                    },
                    didDrawPage: function(data) {
                        // Footer Dinamis
                        doc.setFont("helvetica", "normal");
                        doc.setFontSize(8);
                        doc.setTextColor(120, 120, 120);

                        const pageHeight = doc.internal.pageSize.height;
                        const pageWidth = doc.internal.pageSize.width;

                        // Footer Kiri: Nomor Halaman
                        const pageNumber = doc.internal.getCurrentPageInfo().pageNumber;
                        doc.text(`Halaman ${pageNumber}`, 14, pageHeight - 10);

                        // Footer Kanan: Tanggal Cetak Waktu Lokal
                        const options = {
                            year: 'numeric',
                            month: 'long',
                            day: 'numeric',
                            hour: '2-digit',
                            minute: '2-digit'
                        };
                        const todayStr = new Date().toLocaleDateString('id-ID', options);

                        doc.text(`Dicetak pada: ${todayStr}`, pageWidth - 14, pageHeight - 10, {
                            align: 'right'
                        });
                    }
                });

                doc.save(`Detail_Pengiriman_${headerData.no_resi}.pdf`);

            } catch (error) {
                notificationAlert('error', 'Gagal', 'Terjadi kesalahan sistem saat mengunduh PDF.');
            }
        }

        function renderSkeletonRows(rowCount = 10) {
            const count = Math.min(Math.max(parseInt(rowCount, 10) || 10, 5), 15);
            let rows = '';
            for (let i = 0; i < count; i++) {
                rows += `
                    <tr>
                        <td class="text-center"><span class="pg-skel" style="width:18px;"></span></td>
                        <td><span class="pg-skel" style="width:68px;height:20px;border-radius:999px;"></span></td>
                        <td><span class="pg-skel" style="width:115px;"></span></td>
                        <td><span class="pg-skel" style="width:92px;"></span></td>
                        <td><span class="pg-skel" style="width:52px;"></span></td>
                        <td><span class="pg-skel" style="width:88px;"></span></td>
                        <td><span class="pg-skel" style="width:48px;"></span></td>
                        <td><span class="pg-skel" style="width:60px;"></span></td>
                        <td class="text-right"><span class="pg-skel" style="width:32px;"></span></td>
                        <td class="text-center">
                            <div class="d-flex justify-content-center" style="gap:0.3rem;">
                                <span class="pg-skel pg-skel-btn"></span>
                                <span class="pg-skel pg-skel-btn"></span>
                                <span class="pg-skel pg-skel-btn"></span>
                                <span class="pg-skel pg-skel-btn"></span>
                            </div>
                        </td>
                    </tr>`;
            }
            return rows;
        }

        async function getListData(limit = 10, page = 1, ascending = 0, search = '', customFilter = {}) {
            $('#listData').html(renderSkeletonRows(limit));

            let filterParams = {};

            if (customFilter['startDate'] && customFilter['endDate']) {
                filterParams.startDate = customFilter['startDate'];
                filterParams.endDate = customFilter['endDate'];
            }

            let getDataRest = await renderAPI(
                'GET',
                '{{ route('distribusi.pengiriman.get') }}', {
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
            let id_toko = {{ auth()->user()->toko_id }};
            let status = '';
            if (data?.status === 'Sukses') {
                status =
                    `<span class="badge badge-success custom-badge"><i class="mx-1 fa fa-circle-check"></i>Sukses</span>`;
            } else if (data?.status === 'Pending') {
                status =
                    `<span class="badge badge-info custom-badge"><i class="mx-1 fa fa-circle-half-stroke "></i>Pending</span>`;
            } else if (data?.status === 'Progress') {
                status =
                    `<span class="badge badge-warning custom-badge"><i class="mx-1 fa fa-spinner fa-spin"></i>Progress</span>`;
            } else if (data?.status === 'Gagal') {
                status =
                    `<span class="badge badge-danger custom-badge"><i class="mx-1 fa fa-circle-xmark"></i>Gagal</span>`;
            } else {
                status = `<span class="badge badge-secondary custom-badge">Tidak Diketahui</span>`;
            }

            let delete_button = '';
            let detail_button = '';
            let edit_button = '';
            let download_button = '';
            let cetak_button = '';

            // Button Hapus
            if (id_toko == data?.toko_asal_id) {
                delete_button = (data?.status === 'Progress' || data?.status === 'Pending') ? `
        <button class="pg-act-btn pg-act-del hapus-data"
            data-container="body" data-toggle="tooltip" data-placement="top"
            title="Hapus Data Nomor Resi: ${data.no_resi}"
            data-id='${data.id}' data-name='${data.no_resi}'>
            <i class="fa fa-trash-alt"></i>
            <span>Hapus</span>
        </button>` : '';
            }

            // Button Verif / Edit
            if (id_toko == data?.toko_tujuan_id && data?.status == 'Progress') {
                edit_button = `
        <button class="pg-act-btn pg-act-verif verify-data"
            data-id="${data.id}"
            title="Verifikasi Nomor Resi: ${data.no_resi}">
            <i class="fa fa-circle-check"></i>
            <span>Verif</span>
        </button>`;
            } else if (id_toko == data?.toko_asal_id && data?.status == 'Pending') {
                edit_button = `
        <button class="pg-act-btn pg-act-edit" onClick="openEditModal('${encodeURIComponent(JSON.stringify(data))}')"
            data-id="${data.id}"
            title="Edit Nomor Resi: ${data.no_resi}">
            <i class="fa fa-edit"></i>
            <span>Edit</span>
        </button>`;
            }

            // Button Detail & Download PDF
            if ((id_toko == data?.toko_tujuan_id || id_toko == data?.toko_asal_id) && (data?.status == 'Progress' ||
                    data?.status == 'Sukses')) {
                detail_button = `
        <button class="pg-act-btn pg-act-detail detail-data" onClick="openDetailModal('${encodeURIComponent(JSON.stringify(data))}')"
            title="Detail ${title}: ${data.no_resi}">
            <i class="fa fa-folder"></i>
            <span>Detail</span>
        </button>`;

                // Encode data header (row pengiriman) untuk dikirim ke fungsi download
                let encodedHeaderData = encodeURIComponent(JSON.stringify(data));
                download_button = `
                <button class="pg-act-btn pg-act-dl" onClick="downloadPDF('${encodedHeaderData}')"
                    title="Download PDF: ${data.no_resi}">
                    <i class="fa fa-download"></i>
                    <span>Unduh</span>
                </button>`;

                cetak_button = `
                <button class="pg-act-btn pg-act-print" onClick="cetakStruk('${encodedHeaderData}')"
                    title="Cetak Struk: ${data.no_resi ?? ''}">
                    <i class="fa fa-print"></i>
                    <span>Cetak</span>
                </button>`;
            }


            let action_buttons = '';
            if (edit_button || detail_button || download_button || cetak_button || delete_button) {
                action_buttons = `
        <div class="d-flex justify-content-center align-items-center" style="gap: 0.3rem;">
            ${cetak_button || ''}
            ${edit_button || ''}
            ${detail_button || ''}
            ${download_button || ''}
            ${delete_button || ''}
        </div>`;
            } else {
                action_buttons = `<span class="badge badge-secondary">Tidak Ada Aksi</span>`;
            }

            return {
                id: data?.id ?? '-',
                status,
                no_resi: data?.no_resi ?? '-',
                ekspedisi: data?.ekspedisi ?? '-',
                toko_asal: data?.toko_asal ?? '-',
                nama_pengirim: data?.nama_pengirim ?? '-',
                tgl_kirim: data?.tgl_kirim ?? '-',
                tgl_terima: data?.tgl_terima ?? '<span class="badge badge-secondary"><i>Belum diterima</i></span>',
                total_item: data?.total_item ?? '-',
                toko_tujuan: data?.toko_tujuan ?? '-',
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
                getDataTable += `
                <tr class="text-dark clickable-row" data-id="${element.id}">
                    <td class="${classCol} text-center">${display_from + index}.</td>
                    <td class="${classCol}">${element.status}</td>
                    <td class="${classCol}">${element.tgl_kirim}</td>
                    <td class="${classCol}">${element.tgl_terima}</td>
                    <td class="${classCol}">${element.no_resi}</td>
                    <td class="${classCol}">${element.toko_tujuan}</td>
                    <td class="${classCol}">${element.toko_asal}</td>
                    <td class="${classCol}">${element.nama_pengirim}</td>
                    <td class="${classCol}">${element.total_item}</td>
                    <td class="${classCol} text-right">${element.action_buttons}</td>
                </tr>`;
            });

            $('#listData').html(getDataTable);
            $('#totalPage').text(pagination.total);
            $('#countPage').text(`${display_from} - ${display_to}`);
            $('[data-toggle="tooltip"]').tooltip();
            renderPagination();
        }

        async function cetakStruk(encodedHeaderData) {
            const headerData = JSON.parse(decodeURIComponent(encodedHeaderData));

            try {
                let response = await renderAPI(
                    'GET',
                    '{{ route('distribusi.pengiriman.detail') }}', {
                        id: headerData.id,
                        all: true
                    }
                ).then(function(res) {
                    return res;
                }).catch(function(err) {
                    return err.response;
                });

                if (!response || response.status !== 200) {
                    notificationAlert('error', 'Gagal', 'Gagal mengambil data detail pengiriman atau data kosong.');
                    return;
                }

                const detailItems = response.data.data.item;

                // --- HITUNG MANUAL TOTAL QTY & MAPPING DATA TABEL ---
                let totalQtySend = 0;

                const detailRows = detailItems.map((row, index) => {
                    const qtySend = parseInt(row.qty_send) || 0;
                    totalQtySend += qtySend;

                    return `
        <tr style="font-size: 12px; font-weight: bold;">
            <td class="text-center" style="vertical-align: top; padding: 4px 0;">${index + 1}</td>
            <td style="vertical-align: top; padding: 4px 0;">${row.barang ?? '-'}</td>
            <td class="text-center" style="vertical-align: top; padding: 4px 0;">${qtySend.toLocaleString('id-ID')}</td>
        </tr>
    `;
                }).join("");

                const hr = `<hr style="border:none;border-top:1px dashed #000;margin:6px 0;">`;
                const doubleHr = `<hr style="border:none;border-top:2px solid #000;margin:4px 0 8px 0;">`;

                const formatHanyaTanggal = (dateStr) => {
                    if (!dateStr || dateStr === '-') return '-';
                    return dateStr.trim().split(' ')[0];
                };

                const tglKirimSaja = formatHanyaTanggal(headerData.tgl_kirim);

                let tglTerimaRaw = headerData.tgl_terima ? headerData.tgl_terima.replace(/<\/?[^>]+(>|$)/g, "") : '-';
                const tglTerimaSaja = formatHanyaTanggal(tglTerimaRaw);

                // --- PENGATURAN TANGGAL & WAKTU CETAK ---
                const options = {
                    year: 'numeric',
                    month: 'long',
                    day: 'numeric',
                    hour: '2-digit',
                    minute: '2-digit'
                };
                // Menghilangkan kata 'pukul' jika bawaan lokal Indonesia memunculkannya
                const todayStr = new Date().toLocaleDateString('id-ID', options).replace('pukul', '');

                // --- STRUKTUR PRINT ---
                const printContent = `
<div style="font-family: monospace; width: 290px; font-size: 12px; line-height: 1.2;">
    <div style="text-align:center; font-size:12px; font-weight:bold;">
        NOTA DETAIL PENGIRIMAN
    </div>
    ${doubleHr}

    <table style="width:100%; font-size: 10px; border-collapse: collapse; margin-bottom: 6px;">
        <tr>
            <td style="width: 22%; white-space: nowrap; padding: 1px 0;"><strong>No. Resi</strong></td>
            <td style="width: 3%; padding: 1px 0;">:</td>
            <td style="width: 25%; padding: 1px 0;">${headerData.no_resi ?? '-'}</td>

            <td style="width: 22%; white-space: nowrap; padding: 1px 0;"><strong>Toko Tujuan</strong></td>
            <td style="width: 3%; padding: 1px 0;">:</td>
            <td style="width: 25%; padding: 1px 0;">${headerData.toko_tujuan ?? '-'}</td>
        </tr>
        <tr>
            <td style="white-space: nowrap; padding: 1px 0;"><strong>Ekspedisi</strong></td>
            <td style="padding: 1px 0;">:</td>
            <td style="padding: 1px 0;">${headerData.ekspedisi ?? '-'}</td>

            <td style="white-space: nowrap; padding: 1px 0;"><strong>Tgl Kirim</strong></td>
            <td style="padding: 1px 0;">:</td>
            <td style="padding: 1px 0;">${tglKirimSaja}</td>
        </tr>
        <tr>
            <td style="white-space: nowrap; padding: 1px 0;"><strong>Toko Asal</strong></td>
            <td style="padding: 1px 0;">:</td>
            <td style="padding: 1px 0;">${headerData.toko_asal ?? '-'}</td>

            <td style="white-space: nowrap; padding: 1px 0;"><strong>Tgl Terima</strong></td>
            <td style="padding: 1px 0;">:</td>
            <td style="padding: 1px 0;">${tglTerimaSaja}</td>
        </tr>
        <tr>
            <td style="white-space: nowrap; padding: 1px 0;"><strong>Pengirim</strong></td>
            <td style="padding: 1px 0;">:</td>
            <td style="padding: 1px 0;">${headerData.nama_pengirim ?? '-'}</td>

            <td style="white-space: nowrap; padding: 1px 0;"><strong>Status</strong></td>
            <td style="padding: 1px 0;">:</td>
            <td style="padding: 1px 0;">${headerData.status ?? '-'}</td>
        </tr>
    </table>

    <table class="table-items" style="width:100%; border-collapse: collapse;">
        <thead>
            <tr style="border-bottom: 1px solid #000; font-weight: bold; font-size: 12px;">
                <th style="width:10%; text-align:center; padding: 3px 0;">No</th>
                <th style="text-align:left; padding: 3px 0;">Nama Barang</th>
                <th style="width:18%; text-align:center; padding: 3px 0;">Qty</th>
            </tr>
        </thead>
        <tbody>
            ${detailRows}
            <tr style="font-weight:bold; border-top: 1px solid #000; font-size: 13px;">
                <td></td>
                <td style="text-align:right; padding-top: 6px;">Total:</td>
                <td class="text-center" style="padding-top: 6px;">${totalQtySend.toLocaleString('id-ID')}</td>
            </tr>
        </tbody>
    </table>

    ${hr}
    <div style="text-align: right; font-size: 10px; color: #000;">
        Dicetak pada: ${todayStr}
    </div>
</div>
`;

                const wWidth = 850;
                const wHeight = 650;
                const xLeft = window.screen.width / 2 - wWidth / 2;
                const yTop = window.screen.height / 2 - wHeight / 2;

                const w = window.open("", "_blank",
                    `width=${wWidth},height=${wHeight},left=${xLeft},top=${yTop},scrollbars=yes`);

                w.document.write(`
    <html>
    <head>
        <title>Print Nota Detail Pengiriman</title>
        <style>
            body { font-family: monospace; padding: 5px; margin: 0; }
            table { width: 100%; border-collapse: collapse; }
            td, th { padding: 2px 1px; word-break: break-word; }
            .text-right { text-align: right; }
            .text-center { text-align: center; }
            .text-left { text-align: left; }
            @media print {
                body { padding: 0; margin: 0; }
                @page { margin: 0; }
            }
        </style>
    </head>
    <body>
        ${printContent}
    </body>
    </html>
`);

                w.document.close();

                setTimeout(() => {
                    // Jalankan cetak pada window baru
                    w.print();

                    // Dengarkan event setelah selesai cetak/batal, lalu tutup window-nya
                    w.addEventListener('afterprint', () => {
                        w.close();
                    });
                }, 500);

            } catch (error) {
                console.error(error);
                notificationAlert('error', 'Gagal', 'Terjadi kesalahan sistem saat mencetak struk.');
            }
        }

        async function filterList() {
            let dateRangePickerList = initializeDateRangePicker();

            document.getElementById('custom-filter').addEventListener('submit', async function(e) {
                e.preventDefault();
                let startDate = dateRangePickerList.data('daterangepicker').startDate;
                let endDate = dateRangePickerList.data('daterangepicker').endDate;

                if (!startDate || !endDate) {
                    startDate = null;
                    endDate = null;
                } else {
                    startDate = startDate.startOf('day').toISOString();
                    endDate = endDate.endOf('day').toISOString();
                }

                customFilter = {
                    'startDate': $("#daterange").val() != '' ? startDate : '',
                    'endDate': $("#daterange").val() != '' ? endDate : ''
                };

                defaultSearch = $('.tb-search').val();
                defaultLimitPage = $("#limitPage").val();
                currentPage = 1;

                await getListData(defaultLimitPage, currentPage, defaultAscending, defaultSearch,
                    customFilter);
            });

            document.getElementById('tb-reset').addEventListener('click', async function() {
                $('#daterange').val('');
                customFilter = {};
                defaultSearch = $('.tb-search').val();
                defaultLimitPage = $("#limitPage").val();
                currentPage = 1;
                await getListData(defaultLimitPage, currentPage, defaultAscending, defaultSearch,
                    customFilter);
            });
        }

        async function deleteData() {
            $(document).on("click", ".hapus-data", async function() {
                let id = $(this).attr("data-id");
                let name = $(this).attr("data-name");

                swal({
                    title: `Hapus Pengiriman No Resi: ${name}`,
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
                        '{{ route('distribusi.pengiriman.delete') }}', {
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

        async function addData() {
            $(document).on("click", ".add-data", function() {

                $("#formTambahData")[0].reset();
                $("#toko_tujuan_id").val("").trigger("change");
                $("#select_batch_manual").val("").trigger("change");
                $("#table-detail tbody").html("");

                if ($("#table-detail tbody tr").length === 0) {
                    showEmptyMessage();
                }

                $("#scan_batch_input").val("");
                $("#scan-info").hide().text("");

                $("#modal-title").html(
                    `<i class="fa fa-circle-plus mr-1"></i>Form Tambah Pengiriman Barang`
                );

                $("#formTambahData").data(
                    "action-url",
                    '{{ route('distribusi.pengiriman.post') }}'
                );

                $("#modal-form").modal("show");

                draftForm();
                setDatePicker('send_at');

                // 🔴 default disabled saat modal dibuka
                $("#toko_group_id").prop("disabled", true);

                // 🟢 event ketika toko tujuan berubah
                $("#toko_tujuan_id").off("change").on("change", async function() {

                    let tokoTujuan = $(this).val();

                    if (tokoTujuan) {

                        // aktifkan select
                        $("#toko_group_id").prop("disabled", false);

                        let selectOptions = [{
                            id: `#toko_group_id`,
                            isUrl: `{{ route('dm.toko.group.select') }}`,
                            isFilter: {
                                toko_id: tokoTujuan
                            },
                            placeholder: 'Pilih Group Toko',
                            isModal: '#modal-form',
                        }];

                        await selectData(selectOptions);

                    } else {

                        // jika dikosongkan → reset & disable lagi
                        $("#toko_group_id")
                            .val(null)
                            .trigger("change")
                            .prop("disabled", true);
                    }
                });
            });
        }

        async function submitForm() {
            $(document).on("click", "#submit-button", async function(e) {
                e.preventDefault();

                const $submitButton = $("#submit-button");
                const originalButtonHTML = $submitButton.html();

                $submitButton.prop("disabled", true).html(
                    `<i class="fas fa-spinner fa-spin"></i> Menyimpan...`);

                loadingPage(true);

                let actionUrl = $("#formTambahData").data("action-url");

                let details = [];

                $("#table-detail tbody tr").each(function() {
                    details.push({
                        barang_id: $(this).find(".barang_id").val(),
                        stock_barang_batch_id: $(this).find(".stock_batch_id").val(),
                        qty_send: $(this).find(".qty_send").val(),
                    });
                });

                let formData = {
                    toko_asal_id: {{ auth()->user()->toko_id }},
                    toko_tujuan_id: $("#toko_tujuan_id").val(),
                    toko_group_id: $("#toko_group_id").val(),
                    no_resi: $("#no_resi").val(),
                    ekspedisi: $("#ekspedisi").val(),
                    send_by: {{ auth()->user()->id }},
                    send_at: $("#send_at").val(),
                    details: details
                };

                if (detailID) {
                    formData.pengiriman_barang_id = detailID;
                }

                try {
                    let postData = await renderAPI("POST", actionUrl, formData);

                    loadingPage(false);
                    if (postData.status >= 200 && postData.status < 300) {
                        notificationAlert("success", "Pemberitahuan", postData.data.message || "Berhasil");
                        detailID = null;
                        setTimeout(async function() {
                            await getListData(defaultLimitPage, currentPage, defaultAscending,
                                defaultSearch, customFilter);
                        }, 500);
                        setTimeout(() => {
                            $("#modal-form").modal("hide");
                        }, 500);
                    } else {
                        notificationAlert("info", "Pemberitahuan", postData.data.message ||
                            "Terjadi kesalahan");
                    }
                } catch (error) {
                    loadingPage(false);
                    let resp = error.response?.data || {};
                    notificationAlert("error", "Kesalahan", resp.message || "Terjadi kesalahan");
                } finally {
                    $submitButton.prop("disabled", false).html(originalButtonHTML);
                }
            });
        }

        async function draftForm(id = null) {
            $(document).off("click", "#btn-draft");
            $(document).on("click", "#btn-draft", async function(e) {
                e.preventDefault();

                const $submitButton = $("#btn-draft");
                const originalButtonHTML = $submitButton.html();

                $submitButton.prop("disabled", true).html(
                    `<i class="fas fa-spinner fa-spin"></i> Menyimpan...`
                );

                loadingPage(true);

                let details = [];

                $("#table-detail tbody tr").each(function() {
                    details.push({
                        barang_id: $(this).find(".barang_id").val(),
                        stock_barang_batch_id: $(this).find(".stock_batch_id").val(),
                        qty_send: $(this).find(".qty_send").val(),
                    });
                });

                let formData = {
                    toko_asal_id: {{ auth()->user()->toko_id }},
                    toko_tujuan_id: $("#toko_tujuan_id").val(),
                    toko_group_id: $("#toko_group_id").val(),
                    no_resi: $("#no_resi").val(),
                    ekspedisi: $("#ekspedisi").val(),
                    send_by: {{ auth()->user()->id }},
                    send_at: $("#send_at").val(),
                    details: details
                };

                if (detailID) {
                    formData.pengiriman_barang_id = detailID;
                }

                try {
                    let postData = await renderAPI("POST", '{{ route('distribusi.pengiriman.draft') }}',
                        formData);

                    loadingPage(false);
                    if (postData.status >= 200 && postData.status < 300) {
                        notificationAlert("success", "Pemberitahuan", postData.data.message || "Berhasil");
                        detailID = null;

                        setTimeout(async function() {
                            await getListData(defaultLimitPage, currentPage, defaultAscending,
                                defaultSearch, customFilter);
                        }, 500);

                        setTimeout(() => {
                            $("#modal-form").modal("hide");
                        }, 500);

                    } else {
                        notificationAlert("info", "Pemberitahuan",
                            postData.data.message || "Terjadi kesalahan");
                    }
                } catch (error) {
                    loadingPage(false);
                    let resp = error.response?.data || {};
                    notificationAlert("error", "Kesalahan", resp.message || "Terjadi kesalahan");
                } finally {
                    $submitButton.prop("disabled", false).html(originalButtonHTML);
                }
            });
        }

        function addRowItem() {
            $(document).off("keydown", "#scan_batch_input");
            $(document).off("change", "#select_batch_manual");
            $(document).off("click", ".remove-item");

            let allowSubmit = false;

            $('#submit-button').on('click', function() {
                allowSubmit = true;
            });

            $('#formTambahData').on('submit', function(e) {
                if (!allowSubmit) {
                    e.preventDefault();
                    return false;
                }
                allowSubmit = false;
            });

            $(document).on("keydown", "#scan_batch_input", async function(e) {
                if (e.key === "Enter") {
                    e.preventDefault();

                    let qrcode = $(this).val().trim();
                    if (!qrcode) return;

                    showScanInfo("Mencari batch...", "text-info");

                    await handleRow(qrcode);
                    $(this).val("");
                }
            });

            $(document).on("change", "#select_batch_manual", async function() {
                let batchId = $(this).val();
                if (!batchId) return;

                await handleRow(batchId);

                $(this).val("").trigger("change.select2");
            });

            $(document).on("click", ".remove-item", async function() {

                let row = $(this).closest("tr");
                let detailId = row.find(".detail_id").val();

                if (detailId) {

                    let postDataRest = await renderAPI(
                        'DELETE',
                        '{{ route('distribusi.pengiriman.deleteTemporary') }}', {
                            id: detailId,
                            user_id: {{ auth()->user()->id }}
                        }
                    ).then(function(response) {
                        return response;
                    }).catch(function(error) {
                        return error.response;
                    });

                    if (!postDataRest || postDataRest.status !== 200) {
                        notificationAlert('error', 'Pemberitahuan', "Gagal menghapus data dari server");
                        return;
                    }
                }

                row.remove();

                if ($("#table-detail tbody tr").length === 0) {
                    showEmptyMessage();
                }
            });

            $(document).on("keydown", "#formTambahData", function(e) {
                if (e.key === "Enter" && e.target.id !== "scan_batch_input") {
                    e.preventDefault();
                }
            });
        }

        async function handleRow(search) {
            try {
                let res = await renderAPI("GET", '{{ route('sb.batch.getByQR') }}', {
                    search: search,
                    toko_id: {{ auth()->user()->toko_id }}
                });

                // Backend sekarang mengembalikan array di dalam res.data (atau res.data.data)
                // Sesuaikan dengan format response wrapper API Anda.
                let batchList = res.data;

                // Jika response dibungkus lagi oleh object data (misal: res.data.data)
                if (res.data && res.data.data) {
                    batchList = res.data.data;
                }

                // Validasi jika array kosong atau tidak ditemukan
                if (!batchList || !Array.isArray(batchList) || batchList.length === 0) {
                    showScanInfo("❌ Batch tidak ditemukan", "text-danger");
                    return;
                }

                let totalDitambahkan = 0;
                let totalDiupdate = 0;

                // Loop setiap batch yang dikirim oleh backend
                batchList.forEach(function(data) {
                    let maxQty = parseInt(data.qty_sisa);
                    if (maxQty <= 0) return; // Skip jika batch ini ternyata kosong

                    // Cari apakah batch ID ini sudah ada di tabel detail
                    let existingRow = $(`#table-detail tbody tr`).filter(function() {
                        return $(this).find(".stock_batch_id").val() == data.id;
                    });

                    if (existingRow.length) {
                        let qtyInput = existingRow.find(".qty_send");
                        let currentQty = parseInt(qtyInput.val());

                        if (currentQty < maxQty) {
                            qtyInput.val(currentQty + 1);
                            totalDiupdate++;
                            // Pindahkan ke paling atas agar kasir tahu data ini baru di-update
                            $("#table-detail tbody").prepend(existingRow);
                        }
                    } else {
                        // Jika belum ada di tabel, tambahkan baris baru dengan Qty awal = 1
                        addRow(data, maxQty);
                        totalDitambahkan++;
                    }
                });

                // Berikan info feedback scan yang informatif ke user
                if (totalDitambahkan > 0 || totalDiupdate > 0) {
                    showScanInfo(`✅ Berhasil memproses ${batchList.length} batch barang`, "text-success");
                } else {
                    showScanInfo("⚠️ Semua batch di tabel sudah mencapai batas maksimal stok", "text-warning");
                }

            } catch (error) {
                console.error(error);
                showScanInfo("⚠️ Error mencari batch", "text-warning");
            }
        }

        function showEmptyMessage() {
            $("#table-detail tbody").html(`
                <tr class="empty-row">
                    <td colspan="4" class="text-center">
                        <small class="text-muted">
                            <i class="fa fa-circle-info mr-1"></i>
                            Silahkan Scan / Input QR terlebih dahulu
                        </small>
                    </td>
                </tr>
            `);
        }

        function addRow(data, maxQty) {
            const tbody = $("#table-detail tbody");

            // Hapus row kosong jika ada
            tbody.find(".empty-row").remove();

            // Buat element string HTML
            let row = `
        <tr>
            <td class="row-number text-center"></td>
            <td>${data.text}</td>
            <td class="text-right">${data.format_harga_beli}</td>
            <td>
                <input type="number" class="form-control qty_send"
                    min="1" max="${maxQty}" value="1" required>
            </td>
            <td class="text-center">
                <button type="button" class="btn btn-danger btn-sm remove-item">
                    <i class="fa fa-trash"></i>
                </button>
            </td>
            <input type="hidden" class="barang_id" value="${data.barang_id}">
            <input type="hidden" class="stock_batch_id" value="${data.id}">
        </tr>
    `;

            // Pastikan prepend selesai dilakukan ke DOM
            tbody.prepend(row);

            // Jalankan kalkulasi ulang nomor baris
            updateRowNumbers();
        }

        function updateRowNumbers() {
            // Gunakan setTimeOut opsional untuk memastikan DOM sudah benar-benar render sempurna
            setTimeout(function() {
                $("#table-detail tbody tr").each(function(index) {
                    $(this).find(".row-number").text(index + 1);
                });
            }, 50);
        }

        function verifyData() {
            $(document).on("click", ".verify-data", async function() {
                let id = $(this).data("id");

                let res = await renderAPI("GET", '{{ route('distribusi.pengiriman.progress') }}', {
                    id
                });

                let data = res.data.data;

                $("#info-no-resi").text(data.no_resi);
                $("#info-ekspedisi").text(data.ekspedisi);
                $("#info-toko-asal").text(data.toko_asal?.nama);
                $("#info-toko-tujuan").text(data.toko_tujuan?.nama);
                $("#info-send-by").text(data.sender?.nama);
                $("#info-status").text(data.status.toUpperCase());

                let statusColor = {
                    pending: "badge-secondary",
                    progress: "badge-warning",
                    success: "badge-success",
                    canceled: "badge-danger"
                };
                $("#info-status").removeClass().addClass("badge " + statusColor[data.status]);

                let rows = "";

                data.details.forEach(item => {
                    let barangNama = item.barang?.nama ?? "-";
                    let qrcode = item.batch?.qrcode ?? "-";
                    let path = item.batch?.path ?? "-";

                    rows += `
                    <tr data-id="${item.id}">
                        <td>
                            ${item.text}
                        </td>
                        <td class="text-right">
                            ${item.format_harga_beli}
                        </td>
                        <td class="qty-send text-center font-weight-bold">${item.qty_send}</td>
                        <td>
                            <input type="number" class="form-control qty-verified"
                                min="0" max="${item.qty_send}" value="${item.qty_send}">
                        </td>
                        <td class="qty-problem text-center">0</td>
                    </tr>`;
                });

                $("#table-verifikasi tbody").html(rows);
                $("#modal-verifikasi").modal("show");
            });

            $(document).on("input", ".qty-verified", function() {
                let row = $(this).closest("tr");
                let qtySend = parseInt(row.find(".qty-send").text());
                let qtyVerif = parseInt($(this).val());
                if (isNaN(qtyVerif)) qtyVerif = 0;

                let qtyProblem = qtySend - qtyVerif;

                row.find(".qty-problem").text(qtyProblem);
            });

            submitVerifyForm();
        }

        async function submitVerifyForm() {
            $(document).on("click", "#submit-verifikasi", async function(e) {
                e.preventDefault();

                const $btn = $("#submit-verifikasi");
                const originalBtnHTML = $btn.html();

                $btn.prop("disabled", true).html(`<i class="fas fa-spinner fa-spin"></i> Memproses...`);

                let payload = [];

                $("#table-verifikasi tbody tr").each(function() {
                    payload.push({
                        id: $(this).data("id"),
                        qty_verified: $(this).find(".qty-verified").val(),
                        qty_problem: $(this).find(".qty-problem").text(),
                    });
                });

                let pengirimanId = $(".verify-data").data("id");

                try {
                    let postDataRest = await renderAPI("POST",
                        '{{ route('distribusi.pengiriman.verify') }}', {
                            id: pengirimanId,
                            verified_by: {{ auth()->user()->id }},
                            details: payload
                        });

                    if (postDataRest.status == 201) {

                        $("#modal-verifikasi").modal("hide");

                        setTimeout(function() {
                            getListData(
                                defaultLimitPage,
                                currentPage,
                                defaultAscending,
                                defaultSearch,
                                customFilter
                            );
                        }, 500);

                        notificationAlert('success', 'Pemberitahuan', postDataRest.data.message);
                    }

                } catch (err) {
                    notificationAlert(
                        'error',
                        'Terjadi Kesalahan',
                        err?.response?.data?.message || 'Gagal memproses verifikasi'
                    );

                } finally {
                    $btn.prop("disabled", false).html(originalBtnHTML);
                }
            });

        }

        async function openDetailModal(encodedData) {
            let data = JSON.parse(decodeURIComponent(encodedData));
            await renderModalDetail();

            await $('#save-btn')
                .removeClass('btn-success')
                .addClass('btn-primary d-none')
                .prop('disabled', true)
                .html('<i class="fa fa-edit mr-1"></i>Update');

            await $('#modal-detail').modal('show');

            fetchConfigMap.getListData2 = {
                fn: getListData2,
                getConfig: () => ({
                    limit: defaultLimitPage2,
                    page: currentPage2,
                    asc: defaultAscending2,
                    search: defaultSearch2,
                    filter: customFilter2,
                    id: data.id
                }),
                setPage: (val) => currentPage2 = val,
                getTotalPage: () => totalPage3,
                setSearch: (val) => defaultSearch2 = val,
                setLimit: (val) => {
                    defaultLimitPage2 = val;
                }
            };
            await setDetailData2(encodedData);

            await Promise.all([
                getListData2(
                    defaultLimitPage2,
                    currentPage2,
                    defaultAscending2,
                    defaultSearch2,
                    customFilter2 = {
                        id: data.id
                    }
                ),
                searchList('getListData2', '#limitPage3', '.tb-search3'),
            ]);
        }

        async function openEditModal(encodedData) {
            try {

                let data = JSON.parse(decodeURIComponent(encodedData));
                detailID = data.id;
                draftForm();
                setDatePicker('send_at');

                // Reset form
                $("#formTambahData")[0].reset();
                $("#table-detail tbody").html("");
                $("#scan_batch_input").val("");
                $("#scan-info").hide().text("");

                $("#modal-title").html(
                    `<i class="fa fa-pen-to-square mr-1"></i>Form Edit Pengiriman Barang`
                );

                // 🔥 Set action update
                $("#formTambahData").data(
                    "action-url",
                    '{{ route('distribusi.pengiriman.post') }}'
                );

                // ===============================
                // 🟢 HEADER (dari encodedData)
                // ===============================

                $("#id").val(data.id);
                $("#no_resi").val(data.no_resi);
                $("#ekspedisi").val(data.ekspedisi);

                setSelect2Value(
                    "#toko_tujuan_id",
                    data.toko_tujuan_id,
                    data.toko_tujuan_nama
                );

                // Format tgl_kirim → datetime-local
                if (data.tgl_kirim) {
                    $("#send_at").val(data.tgl_kirim);
                }

                // ===============================
                // 🟢 LOAD GROUP TOKO
                // ===============================

                $("#toko_group_id").prop("disabled", false);

                let selectOptions = [{
                    id: `#toko_group_id`,
                    isUrl: `{{ route('dm.toko.group.select') }}`,
                    isFilter: {
                        toko_id: data.toko_tujuan_id
                    },
                    placeholder: 'Pilih Group Toko',
                    isModal: '#modal-form',
                }];

                await selectData(selectOptions);

                setSelect2Value(
                    "#toko_group_id",
                    data.toko_group_id,
                    data.toko_group_nama
                );

                // ===============================
                // 🟢 DETAIL (dari API)
                // ===============================

                let getDataRest = await renderAPI(
                    'GET',
                    '{{ route('distribusi.pengiriman.temporary') }}', {
                        toko_id: {{ auth()->user()->toko_id }},
                        id: data.id
                    }
                );

                if (
                    getDataRest &&
                    getDataRest.data &&
                    getDataRest.data.data &&
                    getDataRest.data.data.item &&
                    getDataRest.data.data.item.length > 0
                ) {

                    $("#table-detail tbody").html("");

                    getDataRest.data.data.item.reverse().forEach(function(item) {

                        let maxQty = item.qty_sisa + item.qty_send;

                        addRowEdit(item, maxQty);
                    });

                } else {
                    showEmptyMessage();
                }

                $("#modal-form").modal("show");

            } catch (error) {
                console.error(error);
            }
        }

        function addRowEdit(data, maxQty) {
            const tbody = $("#table-detail tbody");

            tbody.find(".empty-row").remove();

            let row = `
                <tr>
                    <td class="row-number text-center"></td>
                    <td>${data.text}</td>
                    <td class="text-right">${data.harga_beli}</td>
                    <td>
                        <input type="number"
                            class="form-control qty_send"
                            min="1"
                            max="${maxQty}"
                            value="${data.qty_send}"
                            required>
                    </td>
                    <td class="text-center">
                        <button type="button" class="btn btn-danger btn-sm remove-item">
                            <i class="fa fa-trash"></i>
                        </button>
                    </td>

                    <input type="hidden" class="barang_id" value="${data.barang_id}">
                    <input type="hidden" class="stock_batch_id" value="${data.stock_barang_batch_id}">
                    <input type="hidden" class="detail_id" value="${data.id}">
                </tr>
            `;

            tbody.prepend(row);

            updateRowNumbers();
        }

        async function initPageLoad() {
            await Promise.all([
                setDynamicButton(),
                getListData(defaultLimitPage, currentPage, defaultAscending, defaultSearch, customFilter),
                searchList(),
                filterList(),
                deleteData(),
                addData(),
                addRowItem(),
                submitForm(),
                setDatePicker(),
                selectData(selectOptions),
                showEmptyMessage(),
                verifyData()
            ]);
        }
    </script>
    @include('transaksi.pengirimanbarang.itemDetail')
@endsection
