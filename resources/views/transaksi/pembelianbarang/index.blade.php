@extends('layouts.main')

@section('title')
    Pembelian Barang
@endsection

@section('css')
    <link href="https://cdn.jsdelivr.net/npm/tom-select@2.0.0/dist/css/tom-select.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/button-action.css') }}">
    <link rel="stylesheet" href="{{ asset('css/table.css') }}">
    <link rel="stylesheet" href="{{ asset('css/daterange-picker.css') }}">
    <link rel="stylesheet" href="{{ asset('css/sweetalert2.css') }}">
    @include('transaksi.pembelianbarang.css')
    <style>
        .pb-page>.pcoded-content {
            padding-top: 10px !important;
        }

        .pb-page .page-header {
            margin-top: 6px !important;
            margin-bottom: 10px !important;
            padding-top: 4px !important;
            padding-bottom: 4px !important;
        }

        .pb-card {
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 1px 4px rgba(15, 23, 42, 0.04);
        }

        .pb-toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.65rem;
            padding: 0.65rem 1rem;
            background: #ffffff;
            border-bottom: 1px solid #e2e8f0;
            flex-wrap: wrap;
        }

        .pb-toolbar-left,
        .pb-toolbar-right {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            flex-wrap: wrap;
        }

        .pb-toolbar .btn {
            height: 36px;
            font-size: 0.82rem;
            border-radius: 7px;
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            padding: 0 0.8rem;
            font-weight: 600;
            margin: 0 !important;
        }

        .pb-limit-select {
            width: 72px !important;
            min-width: 72px;
            height: 36px !important;
            font-weight: 600;
            padding: 0 0.45rem !important;
        }

        .pb-search-wrap {
            position: relative;
            width: 230px;
        }

        .pb-search-wrap i {
            position: absolute;
            left: 0.7rem;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 0.78rem;
            pointer-events: none;
        }

        .pb-search-wrap .form-control {
            height: 36px !important;
            padding-left: 2rem !important;
            width: 100%;
        }

        .pb-filter-drawer {
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            padding: 0.65rem 1rem;
        }

        .pb-table {
            margin: 0 !important;
            font-size: 0.83rem;
        }

        .pb-table thead th {
            background: #f1f5f9 !important;
            color: #334155;
            font-size: 0.73rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.03em;
            padding: 0.55rem 0.6rem !important;
            border-bottom: 1px solid #cbd5e1 !important;
            white-space: nowrap;
            vertical-align: middle !important;
        }

        .pb-table tbody td {
            padding: 0.45rem 0.6rem !important;
            vertical-align: middle !important;
            border-bottom: 1px solid #e2e8f0;
            font-variant-numeric: tabular-nums;
        }

        .pb-table tbody tr:hover td {
            background-color: #f0fdf4 !important;
        }

        .pb-table tfoot tr td {
            background: #ecfdf5 !important;
            color: #065f46 !important;
            border-top: 2px solid #a7f3d0 !important;
            padding: 0.55rem 0.6rem !important;
            font-variant-numeric: tabular-nums;
        }

        /* Modern Action Buttons */
        .pb-act-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.35rem;
            height: 28px;
            padding: 0 0.6rem;
            border-radius: 6px;
            border: 1px solid transparent;
            font-size: 0.73rem;
            font-weight: 600;
            line-height: 1;
            text-decoration: none !important;
            white-space: nowrap;
            cursor: pointer;
            transition: all 0.15s ease;
        }

        .pb-act-btn i {
            font-size: 0.75rem;
            line-height: 1;
        }

        .pb-act-detail {
            background: #f0f9ff;
            border-color: #bae6fd;
            color: #0369a1 !important;
        }

        .pb-act-detail:hover {
            background: #0284c7;
            border-color: #0284c7;
            color: #ffffff !important;
        }

        .pb-act-pay {
            background: #ecfdf5;
            border-color: #a7f3d0;
            color: #047857 !important;
        }

        .pb-act-pay:hover {
            background: #059669;
            border-color: #059669;
            color: #ffffff !important;
        }

        .pb-act-edit {
            background: #fffbeb;
            border-color: #fde68a;
            color: #b45309 !important;
        }

        .pb-act-edit:hover {
            background: #d97706;
            border-color: #d97706;
            color: #ffffff !important;
        }

        .pb-act-delete {
            background: #fef2f2;
            border-color: #fecaca;
            color: #b91c1c !important;
        }

        .pb-act-delete:hover {
            background: #dc2626;
            border-color: #dc2626;
            color: #ffffff !important;
        }

        /* Shimmer Skeleton */
        .pb-skel {
            display: inline-block;
            height: 14px;
            border-radius: 5px;
            background: linear-gradient(90deg, #e2e8f0 25%, #f1f5f9 50%, #e2e8f0 75%);
            background-size: 200% 100%;
            animation: pb-shimmer 1.2s ease-in-out infinite;
            vertical-align: middle;
        }

        .pb-skel-btn {
            height: 26px;
            width: 60px;
            border-radius: 6px;
        }

        @keyframes pb-shimmer {
            0% {
                background-position: 200% 0;
            }

            100% {
                background-position: -200% 0;
            }
        }

        /* Modal Tambah Polish */
        #modal-form .modal-content {
            border: 1px solid #cbd5e1;
            border-radius: 12px;
            overflow: visible;
        }

        #modal-form .modal-header {
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            padding: 0.85rem 1.2rem;
            border-top-left-radius: 12px;
            border-top-right-radius: 12px;
        }

        #modal-form .nav-tabs {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            background: #f1f5f9;
            border: 1px solid #e2e8f0;
            border-radius: 9px;
            padding: 4px;
            border-bottom: 1px solid #e2e8f0;
        }

        #modal-form .nav-tabs .nav-link {
            font-weight: 600;
            font-size: 0.82rem;
            color: #64748b;
            border: none;
            border-radius: 6px;
            padding: 0.42rem 0.95rem;
            line-height: 1.25;
            transition: all 0.15s ease;
        }

        #modal-form .nav-tabs .nav-link:hover:not(.active):not(.disabled) {
            color: #334155;
            background: rgba(255, 255, 255, 0.55);
        }

        #modal-form .nav-tabs .nav-link.active {
            color: #047857;
            background: #ffffff;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.08), 0 0 0 1px rgba(15, 23, 42, 0.04);
        }

        #modal-form .nav-tabs .nav-link.disabled {
            color: #94a3b8;
            opacity: 0.65;
            cursor: not-allowed;
        }

        .pb-modal-actions {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            gap: 0.55rem;
            margin-top: 1rem;
            padding-top: 0.85rem;
            border-top: 1px solid #e2e8f0;
        }

        .pb-btn-cancel,
        .pb-btn-save {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.4rem;
            height: 38px;
            padding: 0 1.05rem;
            border-radius: 8px;
            font-size: 0.84rem;
            line-height: 1;
            white-space: nowrap;
            cursor: pointer;
            transition: all 0.15s ease;
        }

        .pb-btn-cancel {
            background: #f8fafc;
            border: 1px solid #cbd5e1;
            color: #475569;
            font-weight: 600;
        }

        .pb-btn-cancel:hover {
            background: #f1f5f9;
            border-color: #94a3b8;
            color: #1e293b;
        }

        .pb-btn-save {
            background: #059669;
            border: 1px solid #059669;
            color: #ffffff;
            font-weight: 700;
            box-shadow: 0 1px 2px rgba(5, 150, 105, 0.25);
        }

        .pb-btn-save:hover {
            background: #047857;
            border-color: #047857;
            color: #ffffff;
        }

        .pb-btn-save:disabled {
            opacity: 0.65;
            cursor: not-allowed;
        }

        #modal-form .tab-content {
            padding: 1rem 0.25rem 0.25rem !important;
        }

        #modal-form .list-group-item {
            background: #f8fafc;
            border-color: #e2e8f0 !important;
            padding: 0.6rem 0.85rem !important;
        }

        #modal-form .list-group-item h5 {
            font-size: 0.82rem;
            font-weight: 700;
            color: #334155;
        }

        .pb-footer {
            padding: 0.55rem 1rem;
            border-top: 1px solid #e2e8f0;
            background: #ffffff;
            font-size: 0.8rem;
            color: #475569;
        }

        /* Enhanced Modal Tambah Pembelian (#detail tab) */
        .pb-modal-panel {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 0.85rem 1rem 0.25rem;
            margin-bottom: 0.9rem;
        }

        .pb-stok-card {
            background: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            overflow: hidden;
            flex: 1 1 auto;
            display: flex;
            flex-direction: column;
        }

        .pb-stok-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0.55rem 0.85rem;
            background: #f1f5f9;
            border-bottom: 1px solid #e2e8f0;
            font-size: 0.78rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.03em;
            color: #334155;
        }

        .pb-stok-body {
            padding: 0.75rem 0.9rem;
            flex: 1 1 auto;
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .pb-stok-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0.45rem 0.65rem;
            border-radius: 7px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            font-size: 0.84rem;
            font-variant-numeric: tabular-nums;
        }

        .pb-stok-row.is-highlight {
            background: #ecfdf5;
            border-color: #a7f3d0;
            color: #065f46;
        }

        .pb-level-card {
            background: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            overflow: hidden;
            height: 100%;
            display: flex;
            flex-direction: column;
        }

        .pb-level-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0.55rem 0.85rem;
            background: #f1f5f9;
            border-bottom: 1px solid #e2e8f0;
            font-size: 0.78rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.03em;
            color: #334155;
        }

        .pb-level-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 0.42rem;
            padding: 0.65rem 0.75rem;
        }

        .pb-level-tip {
            padding: 0.28rem 0.75rem;
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            font-size: 0.68rem;
            color: #64748b;
            display: flex;
            align-items: center;
            gap: 0.3rem;
        }

        .pb-level-tip kbd {
            padding: 0.05rem 0.3rem;
            font-size: 0.64rem;
            font-weight: 700;
            background: #e2e8f0;
            color: #334155;
            border-radius: 3px;
            box-shadow: none;
        }

        .pb-header-strip {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 0.45rem 0.75rem;
            padding: 0.5rem 0.85rem;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            margin-bottom: 0.75rem;
            font-size: 0.76rem;
            color: #334155;
        }

        .pb-hs-item {
            display: inline-flex;
            align-items: center;
            gap: 0.32rem;
            min-width: 0;
        }

        .pb-hs-item+.pb-hs-item {
            padding-left: 0.75rem;
            border-left: 1px solid #cbd5e1;
        }

        .pb-hs-label {
            color: #64748b;
            font-weight: 600;
            white-space: nowrap;
        }

        .pb-hs-val {
            font-weight: 700;
            color: #0f172a;
            white-space: normal;
            word-break: break-word;
        }

        .pb-hs-val.is-nota {
            color: #047857;
            font-family: 'Consolas', 'Courier New', monospace;
        }

        @media (max-width: 767.98px) {
            .pb-hs-item+.pb-hs-item {
                padding-left: 0;
                border-left: none;
            }
        }

        .pb-level-group {
            flex-wrap: nowrap !important;
            margin: 0 !important;
        }

        .pb-level-group .pb-level-name {
            min-width: 78px;
            justify-content: flex-start;
            font-size: 0.76rem;
            font-weight: 700;
            padding: 0 0.55rem;
            border-top-right-radius: 0 !important;
            border-bottom-right-radius: 0 !important;
        }

        .pb-level-group .form-control {
            height: 34px !important;
            min-height: 34px !important;
            border-radius: 0 !important;
            text-align: right;
            font-weight: 600;
            font-size: 0.82rem !important;
            padding: 0.25rem 0.55rem !important;
            font-variant-numeric: tabular-nums;
        }

        .pb-level-group .pb-level-pct {
            min-width: 52px;
            justify-content: center;
            font-size: 0.74rem;
            font-weight: 700;
            padding: 0 0.45rem;
            background: #ecfdf5;
            color: #047857;
            border-top-left-radius: 0 !important;
            border-bottom-left-radius: 0 !important;
            font-variant-numeric: tabular-nums;
        }

        .pb-temp-wrap {
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            overflow: hidden;
            margin-top: 0.9rem;
        }

        .pb-temp-table {
            margin: 0 !important;
            font-size: 0.83rem;
        }

        .pb-temp-table thead th {
            background: #f1f5f9 !important;
            color: #334155;
            font-size: 0.73rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.03em;
            padding: 0.5rem 0.6rem !important;
            border-bottom: 1px solid #cbd5e1 !important;
        }

        .pb-temp-table tfoot th {
            background: #ecfdf5 !important;
            color: #065f46 !important;
            border-top: 2px solid #a7f3d0 !important;
            padding: 0.55rem 0.6rem !important;
            font-size: 0.92rem;
            font-variant-numeric: tabular-nums;
        }
    </style>
@endsection

@section('content')
    <div class="pcoded-main-container pb-page">
        <div class="pcoded-content pt-1 mt-1">
            @include('components.breadcrumbs')
            <div class="row">
                <div class="col-xl-12">
                    <div class="card pb-card m-0">
                        <div class="pb-toolbar">
                            <div class="pb-toolbar-left">
                                @if (hasAnyPermission(['PUT /transaksi-barang/pembelian/put']))
                                    <button onclick="openAddModal()" class="btn btn-primary text-white add-data"
                                        data-container="body" data-toggle="tooltip" data-placement="top"
                                        title="Tambah Data Pembelian Barang">
                                        <i class="fa fa-plus-circle"></i> Tambah
                                    </button>
                                @endif
                                <button class="btn-dynamic btn btn-outline-secondary" type="button" data-toggle="collapse"
                                    data-target="#filter-collapse" aria-expanded="false" aria-controls="filter-collapse"
                                    data-container="body" data-placement="top" title="Filter Pembelian Barang">
                                    <i class="fa fa-filter"></i> Filter
                                </button>
                            </div>
                            <div class="pb-toolbar-right">
                                <select name="limitPage" id="limitPage" class="form-control pb-limit-select"
                                    title="Jumlah baris per halaman">
                                    <option value="10">10</option>
                                    <option value="20">20</option>
                                    <option value="30">30</option>
                                </select>
                                <div class="pb-search-wrap">
                                    <i class="fa fa-search"></i>
                                    <input id="tb-search" class="tb-search form-control" type="search" name="search"
                                        placeholder="Cari nota / barang..." aria-label="search">
                                </div>
                            </div>
                        </div>
                        <div class="content">
                            <div class="collapse" id="filter-collapse">
                                <div class="pb-filter-drawer">
                                    <form id="custom-filter" class="d-flex flex-wrap align-items-center"
                                        style="gap: 0.5rem;">
                                        <div class="input-group" style="width: 260px;">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fa fa-calendar"></i></span>
                                            </div>
                                            <input class="form-control" type="text" id="daterange" name="daterange"
                                                placeholder="Pilih rentang tanggal">
                                        </div>
                                        <button class="btn btn-info px-3 font-weight-bold" id="tb-filter" type="submit"
                                            style="height: 38px;">
                                            <i class="fa fa-magnifying-glass mr-1"></i>Cari
                                        </button>
                                        <button type="button" class="btn btn-secondary px-3 font-weight-bold"
                                            id="tb-reset" style="height: 38px;">
                                            <i class="fa fa-rotate mr-1"></i>Reset
                                        </button>
                                    </form>
                                </div>
                            </div>
                            <div class="card-body p-0">
                                <div class="table-responsive table-scroll-wrapper">
                                    <table class="table table-hover pb-table m-0">
                                        <thead>
                                            <tr class="tb-head">
                                                <th class="text-center text-wrap align-middle">No</th>
                                                <th class="text-center text-wrap align-middle">ID</th>
                                                <th class="text-wrap align-middle">Status</th>
                                                <th class="text-wrap align-middle">Nota</th>
                                                <th class="text-wrap align-middle">Tanggal</th>
                                                <th class="text-wrap align-middle">Sumber Dana</th>
                                                <th class="text-wrap align-middle">Suplier</th>
                                                <th class="text-wrap align-middle text-right">Qty</th>
                                                <th class="text-wrap align-middle text-right">Total Harga</th>
                                                <th class="text-wrap align-middle text-center">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody id="listData">
                                        </tbody>
                                        <tfoot></tfoot>
                                    </table>
                                </div>
                                <div
                                    class="pb-footer d-flex flex-column flex-md-row justify-content-between align-items-center">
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

                <div id="modal-form" class="modal fade bd-example-modal-lg" tabindex="-1" role="dialog"
                    aria-labelledby="modal-title" aria-hidden="true">
                    <div class="modal-dialog modal-xl">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="modal-title"></h5>
                                <button type="button" class="btn-close reset-all close" data-bs-dismiss="modal"
                                    aria-label="Close"><i class="fa fa-xmark"></i></button>
                            </div>
                            <div class="modal-body">
                                <div class="custom-tab">
                                    <nav>
                                        <div class="nav nav-tabs" id="nav-tab" role="tablist">
                                            <a class="nav-item nav-link active" id="tambah-tab" data-toggle="tab"
                                                href="#tambah" role="tab" aria-controls="tambah"
                                                aria-selected="true">Tambah Pembelian</a>
                                            <a class="nav-item nav-link disabled" id="detail-tab" data-toggle="tab"
                                                href="#detail" role="tab" aria-controls="detail"
                                                aria-selected="true">Detail Pembelian</a>
                                        </div>
                                    </nav>
                                    <div class="tab-content pl-3 pt-2" id="nav-tabContent">
                                        <div class="tab-pane fade show active" id="tambah" role="tabpanel"
                                            aria-labelledby="tambah-tab">
                                            <form id="form-tambah-pembelian">
                                                <div class="row">
                                                    <div class="col-6">
                                                        <div class="form-group">
                                                            <label for="no_nota" class=" form-control-label">Nomor
                                                                Nota<sup style="color: red">*</sup></label>
                                                            <input type="text" id="no_nota" name="no_nota"
                                                                placeholder="Contoh : 001" class="form-control">
                                                        </div>
                                                    </div>
                                                    <div class="col-6">
                                                        <div class="form-group">
                                                            <label for="id_supplier" class="form-control-label">Nama
                                                                Suplier<sup style="color: red">*</sup></label>
                                                            <select name="id_supplier" id="id_supplier"
                                                                class="form-control select2">
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col-6">
                                                        <div class="form-group">
                                                            <label for="toko_group" class="form-control-label">Grup
                                                                Toko<sup style="color: red">*</sup></label>
                                                            <select name="toko_group" id="toko_group"
                                                                class="form-control select2">
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col-6">
                                                        <div class="form-group">
                                                            <label for="id_supplier" class="form-control-label">Sumber
                                                                Dana<sup style="color: red">*</sup></label>
                                                            <select name="kas" id="kas" data-jenis_id
                                                                data-saldo_kas class="form-control select2">
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col-6">
                                                        <div class="form-group">
                                                            <label for="tgl_nota" class="form-control-label">
                                                                Tanggal Nota<sup style="color: red">*</sup>
                                                            </label>

                                                            <input class="form-control tgl_nota" type="datetime-local"
                                                                name="tgl_nota" id="tgl_nota"
                                                                placeholder="Pilih tanggal & waktu">
                                                        </div>
                                                    </div>
                                                    <div class="col-6">
                                                        <div class="form-group">
                                                            <label for="tipe" class="form-control-label">Tipe
                                                                Transaksi<sup style="color: red">*</sup></label>
                                                            <select name="tipe" id="tipe" class="form-control">
                                                                <option value="cash" selected>Cash</option>
                                                                <option value="hutang">Hutang</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>
                                                <button type="button" style="float: right" id="btn-next-step"
                                                    class="btn btn-primary">
                                                    <i class="fa fa-arrow-right"></i> Lanjut
                                                </button>
                                            </form>
                                        </div>
                                        <div class="tab-pane fade" id="detail" role="tabpanel"
                                            aria-labelledby="detail-tab">
                                            <div class="pb-header-strip">
                                                <span class="pb-hs-item">
                                                    <i class="fa fa-barcode text-success"></i>
                                                    <span class="pb-hs-label">Nota:</span>
                                                    <span class="pb-hs-val is-nota"><span id="no-nota">-</span> <span
                                                            class="text-muted font-weight-normal">/</span> <span
                                                            id="tgl-nota">-</span></span>
                                                </span>
                                                <span class="pb-hs-item">
                                                    <i class="fa fa-user-tie text-success"></i>
                                                    <span class="pb-hs-label">Suplier:</span>
                                                    <span class="pb-hs-val" id="nama-supplier">-</span>
                                                </span>
                                                <span class="pb-hs-item">
                                                    <i class="fa fa-wallet text-success"></i>
                                                    <span class="pb-hs-label">Kas:</span>
                                                    <span class="pb-hs-val" id="sumber-dana">-</span>
                                                </span>
                                                <span class="pb-hs-item">
                                                    <i class="fa fa-layer-group text-success"></i>
                                                    <span class="pb-hs-val"><span id="tipe-transaksi">-</span> / <span
                                                            id="toko-group">-</span></span>
                                                </span>
                                            </div>
                                            <div class="row mb-0">
                                                <div class="col-md-6 d-flex flex-column mb-2 mb-md-0"
                                                    style="gap: 0.75rem;">
                                                    <div id="item-container" class="pb-modal-panel m-0">
                                                        <div class="item-group">
                                                            <div class="row">
                                                                <div class="col-12">
                                                                    <div class="form-group mb-2">
                                                                        <label for="id_barang" class="form-control-label">
                                                                            <i class="fa fa-box text-success mr-1"></i>Nama
                                                                            Barang<sup class="text-danger">*</sup></label>
                                                                        <select name="id_barangs[]" id="id_barang"
                                                                            class="id-barang"
                                                                            data-placeholder="Pilih Barang...">
                                                                        </select>
                                                                    </div>
                                                                </div>
                                                                <div class="col-6">
                                                                    <div class="form-group mb-2">
                                                                        <label for="jml_item" class="form-control-label">
                                                                            <i
                                                                                class="fa fa-cubes text-success mr-1"></i>Jumlah
                                                                            Item<sup class="text-danger">*</sup></label>
                                                                        <input type="number" id="jml_item"
                                                                            min="1" name="qty[]"
                                                                            placeholder="Contoh: 16"
                                                                            class="form-control jumlah-item">
                                                                    </div>
                                                                </div>
                                                                <div class="col-6">
                                                                    <div class="form-group mb-2">
                                                                        <label for="harga_barang"
                                                                            class="form-control-label">
                                                                            <i
                                                                                class="fa fa-tag text-success mr-1"></i>Harga
                                                                            Barang<sup class="text-danger">*</sup></label>
                                                                        <input type="text" id="harga_barang"
                                                                            min="1" name="harga_barang[]"
                                                                            placeholder="Contoh: 16000"
                                                                            class="form-control harga-barang rupiah">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="pb-stok-card">
                                                        <div class="pb-stok-head">
                                                            <span><i class="fa fa-warehouse text-success mr-1"></i>Detail
                                                                Stok</span>
                                                            <button type="button" id="reset"
                                                                class="btn btn-sm btn-outline-secondary"
                                                                style="height: 26px; padding: 0 0.6rem; font-size: 0.72rem; border-radius: 6px; font-weight: 600;">
                                                                <i class="fa fa-rotate mr-1"></i>Reset
                                                            </button>
                                                        </div>
                                                        <div class="pb-stok-body justify-content-center">
                                                            <div class="pb-stok-row">
                                                                <span class="text-muted">Stok Saat Ini</span>
                                                                <strong class="stock">0</strong>
                                                            </div>
                                                            <div class="pb-stok-row">
                                                                <span class="text-muted">HPP Awal</span>
                                                                <strong class="hpp-awal">Rp 0</strong>
                                                            </div>
                                                            <div class="pb-stok-row is-highlight">
                                                                <span class="font-weight-bold">HPP Baru</span>
                                                                <strong class="hpp-baru">Rp 0</strong>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="pb-level-card">
                                                        <div class="pb-level-head">
                                                            <span><i class="fa fa-layer-group text-success mr-1"></i>Level
                                                                Harga Jual</span>
                                                            <button type="button" id="add-item-detail"
                                                                class="btn btn-sm btn-success"
                                                                style="height: 26px; padding: 0 0.75rem; font-size: 0.74rem; border-radius: 6px; font-weight: 700;">
                                                                <i class="fa fa-circle-plus mr-1"></i>Tambah Item
                                                            </button>
                                                        </div>
                                                        <div class="pb-level-tip">
                                                            <i class="fa fa-circle-info text-success"></i>
                                                            <span>Tips: gunakan tombol <kbd>Tab</kbd> untuk berpindah antar
                                                                input dengan lebih stabil.</span>
                                                        </div>
                                                        <div class="pb-level-grid">
                                                            @foreach ($LevelHarga as $index => $level)
                                                                <div class="input-group pb-level-group">
                                                                    <div class="input-group-prepend">
                                                                        <span
                                                                            class="input-group-text pb-level-name">{{ $level->nama_level_harga }}</span>
                                                                    </div>
                                                                    <input type="hidden" name="level_nama[]"
                                                                        value="{{ $level->nama_level_harga }}">
                                                                    <input type="text"
                                                                        class="form-control level-harga rupiah"
                                                                        name="level_harga[]" placeholder="0"
                                                                        id="level_harga_{{ $index }}"
                                                                        data-index="{{ $index }}"
                                                                        data-hpp-baru="0">
                                                                    <div class="input-group-append">
                                                                        <span class="input-group-text pb-level-pct"
                                                                            id="persen_{{ $index }}">0%</span>
                                                                    </div>
                                                                </div>
                                                            @endforeach
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="pb-temp-wrap">
                                                <div class="table-responsive">
                                                    <table class="table table-hover pb-temp-table">
                                                        <thead>
                                                            <tr>
                                                                <th class="text-center" style="width: 70px;">Action</th>
                                                                <th class="text-center" style="width: 50px;"
                                                                    scope="col">No</th>
                                                                <th scope="col">Nama Barang</th>
                                                                <th class="text-right" style="width: 80px;"
                                                                    scope="col">Qty</th>
                                                                <th class="text-right" style="width: 130px;"
                                                                    scope="col">Harga</th>
                                                                <th class="text-right" style="width: 140px;"
                                                                    scope="col">Total Harga</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody id="tempData">
                                                            <tr>
                                                                <td colspan="6" class="text-center text-muted py-3"
                                                                    style="font-size: 0.8rem;">
                                                                    <i class="fa fa-box-open mr-1"></i>Belum ada item
                                                                    barang ditambahkan.
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                        <tfoot>
                                                            <tr>
                                                                <th scope="col" colspan="5" class="text-right">
                                                                    SubTotal</th>
                                                                <th class="text-right" scope="col" id="subtotal">Rp 0
                                                                </th>
                                                            </tr>
                                                        </tfoot>
                                                    </table>
                                                </div>
                                            </div>
                                            <div class="pb-modal-actions">
                                                <button type="button" id="cancel-button" class="pb-btn-cancel"
                                                    data-bs-dismiss="modal" aria-label="Close">
                                                    <i class="fa fa-times"></i><span>Cancel</span>
                                                </button>
                                                <button type="button" id="btn-submit" class="pb-btn-save">
                                                    <i class="fa fa-save"></i><span class="btn-text">Simpan</span>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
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
@endsection

@section('js')
    <script>
        let title = 'Pembeliang Barang';
        let defaultLimitPage = 10;
        let currentPage = 1;
        let totalPage = 1;
        let defaultAscending = 0;
        let defaultSearch = '';
        let customFilter = {};
        let id_pembelian_post = null;
        let tokoGroupID = null;
        let idPembelianEdit = null;
        let rowGlobal = [];
        let selectedSupplier = null;
        let selectedTokoGroup = null;
        let pembelianBarangId = null;
        let selectedKas = {
            id: null,
            jenis_id: null,
            saldo_kas: null
        };
        let addedItems = new Set();
        let selectOptions = [{
                id: '#kas',
                isUrl: '{{ route('total.kas') }}',
                placeholder: 'Pilih Kas',
                isModal: '#modal-form',
                isFilter: {
                    toko_id: {{ auth()->user()->toko_id }},
                    tipe: 'kecil',
                    dompet: false
                },
                extraFields: {
                    jenis_id: 'jenis_id',
                    tipe_kas: 'tipe_kas',
                    saldo_kas: 'saldo_kas',
                },
                isForm: true
            },
            {
                id: '#id_supplier',
                isFilter: {
                    id_toko: {{ auth()->user()->toko_id }},
                },
                isUrl: '{{ route('master.suplier') }}',
                placeholder: 'Pilih Suplier',
                isModal: '#modal-form',
                isForm: true
            },
            {
                id: '#toko_group',
                isFilter: {
                    toko_id: {{ auth()->user()->toko_id }},
                },
                isUrl: '{{ route('dm.toko.group.select') }}',
                placeholder: 'Pilih Grup Toko',
                isModal: '#modal-form',
                isForm: true
            },
        ];

        function renderSkeletonRows(rowCount = 10) {
            const count = Math.min(Math.max(parseInt(rowCount, 10) || 10, 5), 15);
            let rows = '';
            for (let i = 0; i < count; i++) {
                rows += `
                    <tr>
                        <td class="text-center"><span class="pb-skel" style="width:18px;"></span></td>
                        <td class="text-center"><span class="pb-skel" style="width:36px;"></span></td>
                        <td><span class="pb-skel" style="width:68px;height:20px;border-radius:999px;"></span></td>
                        <td><span class="pb-skel" style="width:72px;"></span></td>
                        <td><span class="pb-skel" style="width:118px;"></span></td>
                        <td><span class="pb-skel" style="width:112px;"></span></td>
                        <td><span class="pb-skel" style="width:64px;"></span></td>
                        <td class="text-right"><span class="pb-skel" style="width:28px;"></span></td>
                        <td class="text-right"><span class="pb-skel" style="width:78px;"></span></td>
                        <td class="text-center">
                            <div class="d-flex justify-content-center align-items-center" style="gap: 0.35rem;">
                                <span class="pb-skel pb-skel-btn"></span>
                                <span class="pb-skel pb-skel-btn"></span>
                            </div>
                        </td>
                    </tr>`;
            }
            return rows;
        }

        async function getListData(limit = 10, page = 1, ascending = 0, search = '', customFilter = {}) {
            $('#listData').html(renderSkeletonRows(limit));

            let filterParams = {};

            if (customFilter['start_date'] && customFilter['end_date']) {
                filterParams.start_date = customFilter['start_date'];
                filterParams.end_date = customFilter['end_date'];
            }

            let getDataRest = await renderAPI(
                'GET',
                '{{ route('tb.pb.get') }}', {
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

            if (getDataRest && getDataRest.status == 200 && Array.isArray(getDataRest.data.data.item) && getDataRest
                .data
                .data.item.length > 0) {
                let handleDataArray = await Promise.all(
                    getDataRest.data.data.item.map(async item => await handleData(item))
                );
                await setListData(handleDataArray, getDataRest.data.pagination, getDataRest.data.data.total);
            } else {
                errorMessage = 'Tidak ada data';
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
            let elementData = encodeURIComponent(JSON.stringify(data));
            let status = '';
            let edit_button = '';
            let delete_button = '';
            let detail_button = '';

            if (data?.status === 'Sukses') {
                status =
                    `<span class="badge badge-success custom-badge"><i class="mx-1 fa fa-circle-check"></i>${data.status}</span>`;
                detail_button = `
                    <a href="{{ route('transaksi.pembelianbarang.detail') }}?r=${data.id}" class="pb-act-btn pb-act-detail detail-data"
                        data-container="body" data-toggle="tooltip" data-placement="top"
                        title="Detail Data Nomor Nota: ${data.nota}"
                        data-id='${data.id}'>
                        <i class="fa fa-eye"></i>
                        <span>Detail</span>
                    </a>`;
                delete_button = `
                <button type="button" class="pb-act-btn pb-act-delete hapus-data"
                    data-container="body" data-toggle="tooltip" data-placement="top"
                    onclick="deleteData('${encodeURIComponent(JSON.stringify(data))}')"
                    title="Hapus ${title}: ${data.nota}"
                    data-id='${data.id}'
                    data-name='${data.nota}'>
                    <i class="fa fa-trash"></i>
                    <span>Hapus</span>
                </button>`;
            } else if (data?.status === 'Sukses - Hutang') {
                status =
                    `<span class="badge badge-warning custom-badge"><i class="mx-1 fa fa-circle-info"></i>${data.status}</span>`;
                detail_button = `
                    <a href="{{ route('transaksi.pembelianbarang.detail') }}?r=${data.id}" class="pb-act-btn pb-act-detail detail-data"
                        data-container="body" data-toggle="tooltip" data-placement="top"
                        title="Detail Data Nomor Nota: ${data.nota}"
                        data-id='${data.id}'>
                        <i class="fa fa-eye"></i>
                        <span>Detail</span>
                    </a>`;
                edit_button = `
                <a href="{{ route('keuangan.hutang.index') }}" class="pb-act-btn pb-act-pay"
                    data-container="body" data-toggle="tooltip" data-placement="top"
                    title="Bayar Nota ${data.nota} ke Halaman Hutang"
                    data-id='${data.id}' data-name='${data.nama_supplier}' data-nota='${data.nota}' data-tanggal='${data.tgl_nota}' data-tipe='${data.tipe}'>
                    <i class="fa fa-coins"></i>
                    <span>Bayar</span>
                </a>`;
                delete_button = `
                <button type="button" class="pb-act-btn pb-act-delete hapus-data"
                    data-container="body" data-toggle="tooltip" data-placement="top"
                    onclick="deleteData('${encodeURIComponent(JSON.stringify(data))}')"
                    title="Hapus ${title}: ${data.nota}"
                    data-id='${data.id}'
                    data-name='${data.nota}'>
                    <i class="fa fa-trash"></i>
                    <span>Hapus</span>
                </button>`;
            } else {
                status =
                    `<span class="badge badge-info custom-badge"><i class="mx-1 fa fa-spinner"></i>${data.status}</span>`;
                edit_button = `
                <button type="button" class="pb-act-btn pb-act-edit edit-data" onclick="openEditModal(${data.id})"
                    data-container="body" data-toggle="tooltip" data-placement="top"
                    title="Edit Data Nomor Nota: ${data.nota}"
                    data-id='${data.id}' data-name='${data.nama_supplier}' data-nota='${data.nota}' data-tanggal='${data.tgl_nota}' data-tipe='${data.tipe}'>
                    <i class="fa fa-edit"></i>
                    <span>Edit</span>
                </button>`;
                delete_button = `
                <button type="button" class="pb-act-btn pb-act-delete hapus-data"
                    data-container="body" data-toggle="tooltip" data-placement="top"
                    onclick="deleteData('${encodeURIComponent(JSON.stringify(data))}')"
                    title="Hapus ${title}: ${data.nota}"
                    data-id='${data.id}'
                    data-name='${data.nota}'>
                    <i class="fa fa-trash"></i>
                    <span>Hapus</span>
                </button>`;
            }

            let action_buttons = '';
            if (edit_button || detail_button || delete_button) {
                action_buttons = `
                <div class="d-flex justify-content-center align-items-center" style="gap: 0.35rem;">
                    ${detail_button || ''}
                    ${edit_button || ''}
                    ${delete_button || ''}
                </div>`;
            } else {
                action_buttons = `
                <span class="badge badge-secondary">Tidak Ada Aksi</span>`;
            }

            return {
                id: data?.id ?? '-',
                is_status: data?.status ?? '-',
                status,
                suplier: data?.suplier ?? '-',
                kas: data?.kas ?? '-',
                tanggal: data?.tanggal ?? '-',
                nota: data?.nota ?? '-',
                qty: data?.qty ?? '-',
                total: data?.total ?? '-',
                action_buttons,
            };
        }

        async function setListData(dataList, pagination, total) {
            totalPage = pagination.total_pages;
            currentPage = pagination.current_page;
            let display_from = ((defaultLimitPage * (currentPage - 1)) + 1);
            let display_to = Math.min(display_from + dataList.length - 1, pagination.total);

            let getDataTable = '';
            let classCol = 'align-center text-dark text-wrap';

            dataList.forEach((element, index) => {
                let classStatus = element.is_status === 'Sukses' ? 'clickable-row' : '';
                getDataTable += `
                        <tr class="text-dark ${classStatus}" data-id="${element.id}">
                            <td class="${classCol} text-center">${display_from + index}.</td>
                            <td class="${classCol} text-primary text-center">${element.id}</td>
                            <td class="${classCol}">${element.status}</td>
                            <td class="${classCol}">${element.nota}</td>
                            <td class="${classCol}">${element.tanggal}</td>
                            <td class="${classCol}">${element.kas}</td>
                            <td class="${classCol}">${element.suplier}</td>
                            <td class="${classCol} text-right">${element.qty}</td>
                            <td class="${classCol} text-right">${element.total}</td>
                            <td class="${classCol}">${element.action_buttons}</td>
                        </tr>`;
            });

            let totalRow = `
            <tr>
                <td colspan="6"></td>
                <td class="text-right font-weight-bold" style="font-size: 0.85rem;">Total Sukses</td>
                <td class="text-right font-weight-bold" style="font-size: 0.9rem;"><span id="totalQty">${total.qty}</span></td>
                <td class="text-right font-weight-bold" style="font-size: 0.95rem;"><span id="totalNominal">${total.nominal}</span></td>
                <td></td>
            </tr>`;

            $('#listData').html(getDataTable);
            $('#listData').closest('table').find('tfoot').html(totalRow);

            $('#totalPage').text(pagination.total);
            $('#countPage').text(`${display_from} - ${display_to}`);
            $('[data-toggle="tooltip"]').tooltip();
            renderPagination();

            $('.clickable-row').on('click', function(e) {
                if ($(e.target).closest('.edit-data, .detail-data, .hapus-data').length) {
                    return;
                }

                let id = $(this).data('id');
                if (id) {
                    window.location.href = `{{ route('transaksi.pembelianbarang.detail') }}?r=${id}`;
                }
            });
        }

        async function deleteData(encodedData) {
            let data = JSON.parse(decodeURIComponent(encodedData));

            swal({
                title: `Hapus ${title}`,
                html: `
                    <p class="font-weight-bold">Transaksi ${data.nota} akan dihapus!</p>
                    <hr>
                    <div class="px-4" style="gap: 0.5rem;">
                        <div class="form-group">
                            <label for="input-pin" class="form-control-label d-flex justify-content-start">PIN<span class="text-danger ml-1">*</span></label>
                            <input type="text" id="input-pin" class="swal-content__input form-control mb-2" placeholder="Masukkan PIN Toko">
                        </div>
                        <div class="form-group">
                            <label for="input-message" class="form-control-label d-flex justify-content-start">Pesan<span class="text-danger ml-1">*</span></label>
                            <textarea id="input-message" class="swal-content__input form-control mb-2" placeholder="Masukkan Pesan" rows="4"></textarea>
                        </div>
                    </div>
                `,
                type: "question",
                showCancelButton: true,
                confirmButtonText: "Konfirmasi",
                cancelButtonText: "Batal",
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                reverseButtons: true,
                confirmButtonClass: "btn btn-danger",
                cancelButtonClass: "btn btn-secondary"
            }).then(async (result) => {
                const pin = document.getElementById('input-pin')?.value;
                const message = document.getElementById('input-message')?.value;

                if (!pin) {
                    notificationAlert("error", "Gagal", "PIN tidak boleh kosong!");
                    return;
                }
                if (!message) {
                    notificationAlert("error", "Gagal", "Pesan tidak boleh kosong!");
                    return;
                }

                let postDataRest = await renderAPI(
                        'DELETE',
                        '{{ route('tb.pb.delete') }}', {
                            id: data.id,
                            deleted_by: {{ auth()->user()->id }},
                            toko_id: {{ auth()->user()->toko_id }},
                            message: message,
                            pin: pin
                        }
                    ).then(response => response)
                    .catch(error => error.response);

                swal.close();

                if (postDataRest.status == 200) {
                    setTimeout(() => {
                        getListData(defaultLimitPage, currentPage, defaultAscending, defaultSearch,
                            customFilter);
                    }, 500);
                    notificationAlert('success', 'Pemberitahuan', postDataRest.data.message);
                } else {
                    notificationAlert('error', 'Gagal', postDataRest.data?.message ||
                        'Terjadi kesalahan.');
                }
            }).catch(swal.noop);
        }

        const PBState = {
            mode: 'add',
            pembelianId: null,
            header: {},
            items: [],
            addedItems: new Set(),
        };

        function selectBarang() {

            if (!PBState.header.jenis_barang_id) {
                console.error('Jenis barang belum ada');
                return;
            }

            const $barang = $('#id_barang');
            if ($barang.hasClass('select2-hidden-accessible')) {
                $barang.select2('destroy');
            }
            $barang.empty();

            let data = [{
                id: '#id_barang',
                isFilter: {
                    id_toko: '{{ auth()->user()->toko_id }}',
                    jenis_barang_id: PBState.header.jenis_barang_id,
                    with: 'barcode',
                },
                isUrl: '{{ route('master.barang') }}',
                placeholder: 'Pilih Barang',
                isModal: '#modal-form',
                isForm: true
            }];

            selectData(data);
        }

        async function refreshKas() {

            const $kas = $('#kas');

            if ($kas.hasClass("select2-hidden-accessible")) {
                $kas.select2('destroy');
            }

            $kas.empty();

            await selectData(selectOptions);

            $kas.val(null).trigger('change');
        }

        function setTabMode(mode) {

            if (mode === 'add') {
                // Tambah aktif
                $('#tambah-tab').removeClass('d-none disabled').addClass('active show');
                $('#tambah').addClass('active show');

                // Detail disabled
                $('#detail-tab').addClass('disabled').removeClass('active');
                $('#detail').removeClass('active show');

            } else if (mode === 'edit') {
                // Tambah hidden
                $('#tambah-tab').addClass('d-none');
                $('#tambah').removeClass('active show');

                // Detail langsung aktif
                $('#detail-tab').removeClass('disabled').addClass('active show');
                $('#detail').addClass('active show');
            }
        }

        async function openAddModal() {
            PBState.mode = 'add';
            PBState.pembelianId = null;
            PBState.items = [];
            PBState.addedItems.clear();
            PBState.header = {};

            resetForm();
            setTabMode('add');

            $('#modal-title').html('<i class="fa fa-circle-plus"></i> Form Pembelian Barang');
            await refreshKas();

            $('#modal-form').modal('show');
            setDatePicker('tgl_nota');

            $('#btn-next-step').off().on('click', async function() {
                let supplier = $('#id_supplier').val();
                let nota = $('#no_nota').val();
                let tgl = $('#tgl_nota').val();
                let tokoGroup = $('#toko_group').val();
                let kas = $('#kas').val();

                if (!supplier || !nota || !tgl || !tokoGroup || !kas) {
                    return notificationAlert('warning', 'Error', 'Lengkapi data header dulu');
                }

                // ambil kas data
                let kasData = $('#kas').select2('data')[0];
                let jenisBarang = kasData?.jenis_id;

                if (!jenisBarang) {
                    return notificationAlert('warning', 'Error', 'Jenis barang tidak ditemukan');
                }

                // simpan ke state (JANGAN overwrite)
                Object.assign(PBState.header, {
                    supplier,
                    nota,
                    tgl,
                    tokoGroup,
                    kas,
                    jenis_barang_id: jenisBarang
                });

                // preview
                $('#no-nota').text(nota);
                $('#tgl-nota').text(tgl);
                $('#nama-supplier').text($('#id_supplier option:selected').text());
                $('#toko-group').text($('#toko_group option:selected').text());
                $('#sumber-dana').text(kasData.text);
                $('#tipe-transaksi').text($('#tipe option:selected').text());

                $('#form-tambah-pembelian :input').prop('disabled', true);
                $('#detail-tab').removeClass('disabled').tab('show');

                await Promise.all([
                    selectBarang(),
                    setHpp()
                ]);
            });
        }

        function safeParseLevelHarga(raw) {
            if (Array.isArray(raw)) return raw;
            if (typeof raw === 'string' && raw.trim() !== '') {
                try {
                    const parsed = JSON.parse(raw);
                    return Array.isArray(parsed) ? parsed : [];
                } catch (e) {
                    return [];
                }
            }
            return [];
        }

        function clearHeaderPreview(placeholder = '-') {
            $('#no-nota').text(placeholder);
            $('#tgl-nota').text(placeholder);
            $('#nama-supplier').text(placeholder);
            $('#toko-group').text(placeholder);
            $('#tipe-transaksi').text(placeholder);
            $('#sumber-dana').text(placeholder);
        }

        async function openEditModal(id) {
            PBState.mode = 'edit';
            PBState.pembelianId = id;
            PBState.header = {};
            PBState.items = [];
            PBState.addedItems.clear();
            PBState.hppBaru = 0;

            resetForm();
            resetItemInput();
            resetBarangDetail();
            clearHeaderPreview('Memuat...');
            setTabMode('edit');

            $('#tempData').html(
                '<tr><td colspan="6" class="text-center text-muted py-3"><i class="fa fa-spinner fa-spin mr-1"></i>Memuat item pembelian...</td></tr>'
                );
            $('#modal-title').html('<i class="fa fa-edit text-warning mr-1"></i> Edit Pembelian Barang');
            $('#modal-form').modal('show');

            await loadEditData(id);
        }

        async function loadEditData(id) {
            try {
                const res = await renderAPI('GET', '{{ route('tb.pb.temp.get') }}', {
                    pembelian_barang_id: id,
                    toko_id: {{ auth()->user()->toko_id }}
                });

                const data = res?.data?.data;
                if (!data) {
                    clearHeaderPreview('-');
                    renderTable();
                    return notificationAlert('warning', 'Pemberitahuan', 'Data pembelian tidak ditemukan.');
                }

                Object.assign(PBState.header, {
                    supplier: data.suplier_id,
                    nota: data.nota,
                    tgl: data.tanggal,
                    tokoGroup: data.toko_group_id,
                    kas: data.kas_id,
                    jenis_barang_id: data.jenis_barang_id,
                    tipe: data.tipe
                });

                const detailList = Array.isArray(data.detail) ? data.detail : [];
                PBState.items = detailList.map(d => {
                    const qty = Number(d.qty || 0);
                    const harga = Number(d.harga_beli || 0);
                    return {
                        id_barang: String(d.barang_id),
                        qty,
                        harga_barang: harga,
                        subtotal: Number(d.subtotal ?? (qty * harga)),
                        barang_label: d.barang_label || d.barang?.nama || '-',
                        level_harga: safeParseLevelHarga(d.level_harga),
                    };
                });

                PBState.items.forEach(i => PBState.addedItems.add(i.id_barang));

                // preview header
                $('#no-nota').text(data.nota || '-');
                $('#tgl-nota').text(data.tanggal || '-');
                $('#nama-supplier').text(data.suplier || '-');
                $('#toko-group').text(data.toko_group || '-');
                $('#tipe-transaksi').text(data.tipe ? String(data.tipe).toUpperCase() : '-');
                $('#sumber-dana').text(data.kas || '-');

                renderTable();
                updateSubtotal();

                if (data.jenis_barang_id) {
                    await Promise.all([
                        selectBarang(),
                        setHpp()
                    ]);
                } else {
                    setHpp();
                }
            } catch (e) {
                console.error('LOAD EDIT ERROR', e);
                clearHeaderPreview('-');
                renderTable();
                notificationAlert('error', 'Error', e?.response?.data?.message || 'Gagal memuat data edit pembelian.');
            }
        }

        async function removeItem(idBarang) {
            idBarang = String(idBarang);

            await renderAPI('DELETE', '{{ route('tb.pb.temp.delete') }}', {
                id_pembelian: PBState.pembelianId,
                id_barang: idBarang,
                toko_group_id: PBState.header.tokoGroup,
                toko_id: {{ auth()->user()->toko_id }},
            });

            PBState.items = PBState.items.filter(i => i.id_barang !== idBarang);
            PBState.addedItems.delete(idBarang);

            renderTable();
            updateSubtotal();
        }

        function renderTable() {
            const tbody = $('#tempData');
            tbody.html('');

            if (!PBState.items.length) {
                tbody.html(`
                    <tr>
                        <td colspan="6" class="text-center text-muted py-3" style="font-size: 0.8rem;">
                            <i class="fa fa-box-open mr-1"></i>Belum ada item barang ditambahkan.
                        </td>
                    </tr>
                `);
                return;
            }

            PBState.items.forEach((item, i) => {
                tbody.append(`
                    <tr>
                        <td class="text-center">
                            <button type="button" class="pb-act-btn pb-act-delete" style="height:26px;padding:0 0.45rem;" onclick="removeItem('${item.id_barang}')" title="Hapus item">
                                <i class="fa fa-trash-alt"></i>
                            </button>
                        </td>
                        <td class="text-center text-muted">${i + 1}</td>
                        <td style="font-weight: 500; word-break: break-word;">${item.barang_label}</td>
                        <td class="text-right"><span class="badge badge-light border font-weight-bold">${item.qty}</span></td>
                        <td class="text-right text-nowrap">${formatRupiah(item.harga_barang)}</td>
                        <td class="text-right text-nowrap font-weight-bold text-success">${formatRupiah(item.subtotal)}</td>
                    </tr>
                `);
            });
        }

        function updateSubtotal() {
            const subtotal = PBState.items.reduce((s, i) => s + i.subtotal, 0);
            $('#subtotal').text(formatRupiah(subtotal));
        }

        async function savePembelian() {
            const url = "{{ route('tb.pb.put') }}";

            const payload = {
                id: PBState.pembelianId,
                toko_id: {{ auth()->user()->toko_id }},
                ...PBState.header,
                items: PBState.items.map(item => ({
                    ...item,
                    level_harga: Array.isArray(item.level_harga) ?
                        JSON.stringify(item.level_harga) : item.level_harga
                }))
            };

            await renderAPI(
                PBState.mode === 'add' ? 'POST' : 'PUT',
                url,
                payload
            );
        }

        function resetForm() {
            const form = $('#form-tambah-pembelian')[0] || $('form')[0];
            if (form) form.reset();
            $('#form-tambah-pembelian :input').prop('disabled', false);
            renderTable();
            $('#subtotal').text('Rp 0');
            clearHeaderPreview('-');
        }

        $('#modal-form').on('hidden.bs.modal', function() {
            PBState.mode = 'add';
            PBState.pembelianId = null;
            PBState.header = {};
            PBState.items = [];
            PBState.addedItems.clear();
            PBState.hppBaru = 0;
            clearHeaderPreview('-');
        });

        $('#detail-tab').on('shown.bs.tab', function() {
            $('#form-tambah-pembelian input, #form-tambah-pembelian select').prop('disabled', true);
        });

        $('#add-item-detail').off().on('click', addItemDetail);

        function setHpp() {
            $('#id_barang').off('change').on('change', async function() {
                let barangId = $(this).val();
                if (!barangId) return;
                await getDetailBarang(barangId);
                getHppInfo();
            });
            $('#jml_item')
                .off('input')
                .on('input', debounce(getHppInfo, 1000));

            $('#harga_barang')
                .off('input')
                .on('input', debounce(getHppInfo, 1000));
        }

        async function getHppInfo() {
            const idBarang = $('#id_barang').val();
            const tokoGroupID = PBState.header.tokoGroup;
            const qty = parseInt($('#jml_item').val()) || 0;
            const harga = parseInt($('#harga_barang').val().replace(/\./g, '')) || 0;

            if (!idBarang || qty <= 0 || harga <= 0) return;

            try {
                const res = await renderAPI('GET', "{{ route('sb.getHpp') }}", {
                    barang_id: idBarang,
                    qty: qty,
                    harga: harga,
                    toko_group_id: tokoGroupID
                });

                if (res && res.status === 200) {
                    const data = res.data;

                    const hppAwal = Math.floor(parseFloat(data.hpp_lama || 0));
                    const hppBaru = Math.floor(parseFloat(data.hpp_baru || 0));

                    PBState.hppBaru = hppBaru;

                    $('.hpp-awal').text(formatRupiah(hppAwal));
                    $('.hpp-baru').text(formatRupiah(hppBaru));
                    $('.stock').text(data.stok_baru);

                    updateLevelHarga(hppBaru); // ⬅️ kirim angka, bukan string
                }

            } catch (e) {
                console.error('HPP API ERROR', e);
            }
        }

        function updateLevelHarga(hppBaru) {
            document.querySelectorAll('.level-harga').forEach((input, index) => {
                const val = parseInt(input.value.replace(/\./g, '')) || 0;

                const persen = hppBaru > 0 ?
                    ((val - hppBaru) / hppBaru * 100).toFixed(2) :
                    0;

                document.getElementById('persen_' + index).innerText = persen + '%';
            });
        }

        function debounce(func, delay) {
            let timer;
            return function() {
                clearTimeout(timer);
                timer = setTimeout(func, delay);
            };
        }

        async function addItemDetail() {
            const $btn = $('#add-item-detail');

            // ⏳ SET LOADING
            $btn.prop('disabled', true)
                .html('<i class="fa fa-spinner fa-spin mr-1"></i>Menyimpan Item ke List...');

            try {
                const idBarang = String($('#id_barang').val());
                const qty = Number($('#jml_item').val());
                const harga = Number($('#harga_barang').val().replace(/\./g, ''));

                if (!idBarang || qty <= 0 || harga <= 0) {
                    return notificationAlert('warning', 'Error', 'Barang, qty dan harga wajib diisi');
                }

                if (PBState.addedItems.has(idBarang)) {
                    return notificationAlert('warning', 'Error', 'Barang sudah ada di list');
                }

                // ✅ AMBIL LEVEL HARGA
                let levelHarga = [];
                let isLevelHargaValid = true;

                $('.level-harga').each(function() {
                    const val = $(this).val();

                    if (!val || Number(val.replace(/\./g, '')) <= 0) {
                        isLevelHargaValid = false;
                        $(this).addClass('is-invalid');
                    } else {
                        $(this).removeClass('is-invalid');
                    }

                    levelHarga.push(Number(val.replace(/\./g, '')) || 0);
                });

                if (!isLevelHargaValid) {
                    return notificationAlert('warning', 'Error', 'Semua level harga wajib diisi dan tidak boleh 0');
                }

                // HPP
                const hppAwal = parseRupiah($('.hpp-awal').text());
                const hppBaru = parseRupiah($('.hpp-baru').text());

                const payload = {
                    id_pembelian: PBState.pembelianId,
                    id_barang: idBarang,
                    qty,
                    harga_barang: harga,
                    level_harga: levelHarga,
                    hpp_awal: hppAwal,
                    hpp_baru: hppBaru,
                    toko_group_id: PBState.header.tokoGroup,
                    supplier_id: PBState.header.supplier,
                    kas_id: PBState.header.kas,
                    nota: PBState.header.nota,
                    tanggal: PBState.header.tgl,
                    tipe: PBState.header.tipe || $('#tipe').val(),
                    created_by: {{ auth()->id() }},
                    toko_id: {{ auth()->user()->toko_id }},
                };

                const res = await renderAPI('POST', "{{ route('tb.pb.temp.post') }}", payload);
                const temp = res.data.data;

                PBState.pembelianId = temp.pembelian_barang_id ?? PBState.pembelianId;

                const barangLabel = $('#id_barang option:selected').text();
                const subtotal = qty * harga;

                PBState.items.push({
                    id_barang: idBarang,
                    qty,
                    harga_barang: harga,
                    subtotal,
                    barang_label: barangLabel,
                    level_harga: levelHarga,
                    hpp_awal: hppAwal,
                    hpp_baru: hppBaru
                });

                PBState.addedItems.add(idBarang);

                renderTable();
                updateSubtotal();
                resetItemInput();

                setTimeout(async () => {
                    await getListData(defaultLimitPage, currentPage, defaultAscending,
                        defaultSearch, customFilter);
                }, 500);

            } catch (error) {
                notificationAlert('error', 'Error', 'Terjadi kesalahan saat menyimpan');
            } finally {
                // 🔄 BALIKIN BUTTON
                $btn.prop('disabled', false)
                    .html('<i class="fa fa-circle-plus mr-1"></i>Tambah Item');
            }
        }

        function resetLevelHargaPersen() {
            document.querySelectorAll('[id^="persen_"]').forEach(el => {
                el.innerText = '0%';
            });
        }

        function resetItemInput() {
            $('#id_barang').val(null).trigger('change');
            $('#jml_item').val('');
            $('#harga_barang').val('');
            $('.level-harga').val('');
            $('.stock').text('0');
            $('.hpp-awal').text('Rp 0');
            $('.hpp-baru').text('Rp 0');
        }

        async function getDetailBarang(barangId) {

            let tokoId = $('#toko_group').val();

            // 🔥 RESET DULU sebelum ambil data baru
            resetBarangDetail();

            try {
                let res = await renderAPI('GET', '{{ route('sb.getLevelHarga') }}', {
                    barang_id: barangId,
                    toko_id: {{ auth()->user()->toko_id }}
                });

                let data = res.data.data;

                // ================= KALAU DATA KOSONG =================
                if (!data || !data.level_harga || data.level_harga.length === 0) {
                    // cukup stop, karena sudah di-reset di atas
                    return;
                }

                // ================= STOCK INFO =================
                const hppAwal = Math.floor(parseFloat(data.hpp_awal || 0));

                $('.hpp-awal').text(formatRupiah(hppAwal));
                $('.stock').text(data.stock);

                // ================= LEVEL HARGA =================
                setLevelHarga(data.level_harga);

            } catch (e) {
                console.error('Gagal get detail barang', e);
                notificationAlert('error', 'Error', 'Gagal mengambil detail barang');
            }
        }

        function resetBarangDetail() {
            // HPP & stock
            $('.hpp-awal').text('Rp 0');
            $('.hpp-baru').text('Rp 0');
            $('.stock').text('0');

            // reset state
            PBState.hppBaru = 0;

            // reset input level harga
            $('.level-harga').each(function(index) {
                $(this).val('');
                $('#persen_' + index).text('0%');
            });
        }

        function setLevelHarga(levelHargaArray) {

            levelHargaArray.forEach((harga, index) => {
                let input = $(`#level_harga_${index}`);

                if (input.length) {
                    input.val(harga).trigger('input'); // trigger rupiah formatter
                }
            });
        }

        $('#btn-submit').on('click', async function() {
            await submitFinalPembelian();
        });

        async function submitFinalPembelian() {

            const btn = $('#btn-submit');
            const btnText = btn.find('.btn-text');
            const btnIcon = btn.find('i');

            // prevent double click
            if (btn.prop('disabled')) return;

            if (!PBState.pembelianId) {
                return notificationAlert('warning', 'Error', 'Pembelian belum dibuat');
            }

            if (PBState.items.length === 0) {
                return notificationAlert('warning', 'Error', 'Belum ada item pembelian');
            }

            const items = PBState.items.map(i => ({
                id_barang: Number(i.id_barang),
                qty: Number(i.qty),
                harga_barang: Number(i.harga_barang),
                level_harga: i.level_harga || []
            }));

            const payload = {
                id: PBState.pembelianId,
                toko_group_id: PBState.header.tokoGroup,
                toko_id: "{{ auth()->user()->toko_id }}",
                created_by: "{{ auth()->id() }}",
                nota: PBState.header.nota,
                tipe: PBState.header.tipe || $('#tipe').val(),
                supplier_id: PBState.header.supplier,
                tanggal: PBState.header.tgl,
                items
            };

            console.log("FINAL PAYLOAD:", payload);

            // 🔥 LOADING STATE
            btn.prop('disabled', true);
            btnIcon.removeClass('fa-save').addClass('fa-spinner fa-spin');
            btnText.text('Menyimpan...');

            try {
                const res = await renderAPI('PUT', "{{ route('tb.pb.put') }}", payload);

                notificationAlert('success', 'Success', res.message || 'Pembelian berhasil disimpan');

                $('#modal-form').modal('hide');

                setTimeout(async () => {
                    await getListData(defaultLimitPage, currentPage, defaultAscending,
                        defaultSearch, customFilter);
                }, 500);
            } catch (e) {
                console.error('FINAL SAVE ERROR', e);

                if (e.responseJSON?.errors) {
                    console.log("VALIDATION ERRORS:", e.responseJSON.errors);
                }

                notificationAlert('error', 'Error', 'Gagal simpan pembelian final');

            } finally {
                // 🔄 RESTORE BUTTON
                btn.prop('disabled', false);
                btnIcon.removeClass('fa-spinner fa-spin').addClass('fa-save');
                btnText.text('Simpan');
            }
        }

        $(document).on('input', '.level-harga', function() {
            const hppBaru = PBState.hppBaru;

            if (!hppBaru) return; // ⬅️ penting

            const index = $(this).data('index');
            const raw = $(this).val().replace(/\./g, '');
            const val = parseInt(raw) || 0;

            if (!val) {
                $('#persen_' + index).text('0%');
                return;
            }

            const persen = ((val - hppBaru) / hppBaru * 100).toFixed(2);

            $('#persen_' + index).text(persen + '%');
        });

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
                    startDate = startDate.startOf('day').format('YYYY-MM-DD HH:mm:ss');
                    endDate = endDate.endOf('day').format('YYYY-MM-DD HH:mm:ss');
                }

                customFilter = {
                    'start_date': $("#daterange").val() != '' ? startDate : '',
                    'end_date': $("#daterange").val() != '' ? endDate : ''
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

        $('#modal-form').on('hidden.bs.modal', function() {
            // reset form tambah
            $('#form-tambah-pembelian')[0].reset();
            $('#id_supplier, #toko_group, #kas').val(null).trigger('change');
            $('#id_supplier, #no_nota, #tgl_nota, #toko_group, #kas, #tipe, #btn-next-step').prop('disabled',
                false);

            // reset input detail
            $('#id_barang').val(null).trigger('change');
            $('#jml_item').val('');
            $('#harga_barang').val('');

            // reset level harga
            $('.level-harga').val('');
            $('[id^=persen_]').text('0%');

            // reset info stok
            $('.stock').text('0');
            $('.hpp-awal').text('Rp 0');
            $('.hpp-baru').text('Rp 0');

            // reset table
            $('#tempData').html('');
            $('#subtotal').text('Rp 0');

            // reset tab ke awal
            $('#tambah-tab').tab('show');

            resetPBState();
        });

        function resetPBState() {
            PBState.mode = 'add';
            PBState.pembelianId = null;
            PBState.header = {};
            PBState.items.length = 0;
            PBState.addedItems.clear();
        }

        async function initPageLoad() {
            await Promise.all([
                setDynamicButton(),
                getListData(defaultLimitPage, currentPage, defaultAscending, defaultSearch, customFilter),
                searchList(),
                filterList(),
            ]);
        }
    </script>
@endsection
