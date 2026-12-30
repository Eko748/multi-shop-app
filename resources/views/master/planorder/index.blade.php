@extends('layouts.main')

@section('title')
    Lokasi & Riwayat Barang
@endsection

@section('css')
    <link rel="stylesheet" href="{{ asset('css/button-action.css') }}">
    <link rel="stylesheet" href="{{ asset('css/table.css') }}">
    <link rel="stylesheet" href="{{ asset('css/sweetalert2.css') }}">
    <link rel="stylesheet" href="{{ asset('css/daterange-picker.css') }}">
    <style>
        #daterange[readonly] {
            background-color: white !important;
            cursor: pointer !important;
            color: inherit !important;
        }

        .header-wrapper {
            justify-content: center;
            position: relative;
        }

        .header-wrapper span {
            margin: 0 auto;
        }

        .header-wrapper i {
            position: absolute;
            top: 50%;
            right: 2px;
            transform: translateY(-50%);
        }

        @media (max-width: 768px) {
            .header-wrapper {
                justify-content: space-between;
                position: static;
            }

            .header-wrapper i {
                position: static;
                transform: none;
                margin-left: auto;
            }
        }

        .toggle-header {
            transition: background-color 0.3s ease, cursor 0.3s ease;
        }

        .toggle-header:hover {
            background-color: rgba(0, 0, 0, 0.1);
            cursor: pointer;
        }

        th:first-child,
        td:first-child {
            width: 1% !important;
            white-space: nowrap !important;
            text-align: center !important;
            padding-left: 8px !important;
            padding-right: 8px !important;
        }

        th.sortable-col,
        td[class*="header-"] {
            width: 3% !important;
            white-space: nowrap !important;
            padding-left: 4px !important;
            padding-right: 4px !important;
        }

        /* ========================================== */
        /* STICKY HEADER & VERTICAL GRID BORDERS      */
        /* ========================================== */

        .po-page .table-scroll-wrapper {
            max-height: none !important;
            overflow-y: visible !important;
            overflow-x: auto;
            position: relative;
        }

        .table-scroll-wrapper table.planorder-table {
            border-collapse: separate;
            border-spacing: 0;
            width: 100%;
            font-size: 0.84rem;
            border-top: 1px solid #cbd5e1;
        }

        /* Default borders for every cell (vertical + horizontal) */
        .planorder-table th,
        .planorder-table td {
            border-right: 1px solid #e2e8f0;
            border-bottom: 1px solid #e2e8f0;
            vertical-align: middle !important;
            padding: 0.45rem 0.4rem !important;
            font-variant-numeric: tabular-nums;
        }

        .planorder-table th:first-child,
        .planorder-table td:first-child {
            border-left: 1px solid #cbd5e1;
        }

        /* Stronger vertical separator between toko groups */
        .planorder-table .toko-group-start {
            border-left: 2px solid #94a3b8 !important;
        }

        /* Sticky Header Row 1 (.tb-head) */
        .table-scroll-wrapper thead tr.tb-head th {
            position: sticky;
            top: 0;
            z-index: 10;
            background-color: #f1f5f9;
            color: #1e293b;
            font-weight: 700;
            font-size: 0.78rem;
            letter-spacing: 0.02em;
            border-bottom: 1px solid #cbd5e1 !important;
            border-top: 1px solid #cbd5e1 !important;
            padding: 0.5rem 0.4rem !important;
        }

        /* Sticky Header Row 2 (.tb-subhead) */
        .table-scroll-wrapper thead tr.tb-subhead th {
            position: sticky;
            top: 38px;
            z-index: 9;
            background-color: #f8fafc;
            border-bottom: 2px solid #94a3b8 !important;
            padding: 0.32rem 0.35rem !important;
            font-size: 0.75rem;
        }

        /* Highlight ALL total column */
        .planorder-table th.col-all-head {
            background-color: #d1fae5 !important;
            color: #065f46 !important;
        }

        .planorder-table th.col-all-sub {
            background-color: #ecfdf5 !important;
            color: #065f46 !important;
        }

        .planorder-table td.col-all-cell {
            background-color: #f0fdf4 !important;
        }

        /* Alternating store group tint for easier horizontal scanning */
        .planorder-table tr.tb-head th.toko-alt-head {
            background-color: #e2e8f0;
        }

        .planorder-table td.toko-alt-cell {
            background-color: #f8fafc;
        }

        /* Sub-header icon tints (matching legend) */
        .planorder-table th.sub-stock-head {
            color: #15803d;
        }

        .planorder-table th.sub-otw-head {
            color: #b45309;
        }

        .planorder-table th.sub-stock-head:hover {
            background-color: #dcfce7 !important;
        }

        .planorder-table th.sub-otw-head:hover {
            background-color: #fef3c7 !important;
        }

        /* Row hover & active clicked highlight across entire row */
        .planorder-table tbody tr {
            cursor: pointer;
        }

        .planorder-table tbody tr:hover td,
        .planorder-table tbody tr.po-row-active td {
            background-color: #d1fae5 !important;
        }

        .planorder-table tbody tr:hover td.col-all-cell,
        .planorder-table tbody tr.po-row-active td.col-all-cell {
            background-color: #a7f3d0 !important;
        }

        .planorder-table tbody tr.po-row-active td {
            box-shadow: inset 0 1px 0 #10b981, inset 0 -1px 0 #10b981;
        }

        .planorder-table tbody tr.po-row-active td:first-child {
            box-shadow: inset 3px 0 0 #059669, inset 0 1px 0 #10b981, inset 0 -1px 0 #10b981;
        }

        /* HPP column styling (left of ALL) */
        .planorder-table th.col-hpp-head {
            background-color: #fef3c7 !important;
            color: #92400e !important;
            white-space: nowrap !important;
            width: 1%;
            padding-left: 0.65rem !important;
            padding-right: 0.65rem !important;
        }

        .planorder-table td.col-hpp-cell {
            background-color: #fffbeb !important;
            color: #92400e !important;
            font-weight: 700;
            white-space: nowrap !important;
            text-align: right !important;
            width: 1%;
            padding-left: 0.65rem !important;
            padding-right: 0.65rem !important;
        }

        .planorder-table tbody tr:hover td.col-hpp-cell,
        .planorder-table tbody tr.po-row-active td.col-hpp-cell {
            background-color: #a7f3d0 !important;
            color: #065f46 !important;
        }

        /* Compact readable number formatting */
        .po-stock-val {
            font-weight: 700;
            color: #0f172a;
        }

        .po-stock-val.is-zero {
            font-weight: 400;
            color: #94a3b8;
        }

        .po-slash {
            color: #94a3b8;
            font-weight: 400;
            margin: 0 1px;
        }

        .po-sold-val {
            color: #dc2626;
            font-weight: 600;
        }

        .po-sold-val.is-zero {
            color: #cbd5e1;
            font-weight: 400;
        }

        .po-otw-val {
            display: inline-block;
            min-width: 22px;
            padding: 1px 5px;
            border-radius: 999px;
            font-size: 0.78rem;
            font-weight: 700;
            background-color: #fef3c7;
            color: #92400e;
        }

        .po-otw-val.is-zero {
            background: transparent;
            color: #94a3b8;
            font-weight: 400;
            padding: 0;
        }

        .po-nama-barang {
            font-weight: 500;
            color: #1e293b;
            white-space: normal;
            min-width: 240px;
            max-width: 360px;
            width: 100%;
            padding-left: 0.65rem !important;
            padding-right: 0.45rem !important;
        }

        .po-nama-wrap {
            display: flex;
            align-items: center;
            gap: 0.35rem;
            width: 100%;
            min-width: 0;
        }

        .po-nama-text {
            flex: 1 1 auto;
            min-width: 0;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            line-height: 1.35;
        }

        .po-nama-wrap.is-expanded {
            align-items: flex-start;
        }

        .po-nama-wrap.is-expanded .po-nama-text {
            white-space: normal;
            overflow-wrap: anywhere;
            word-break: break-word;
            text-overflow: clip;
        }

        .po-nama-toggle {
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

        .po-nama-toggle.is-visible {
            display: inline-flex;
        }

        .po-nama-toggle:hover {
            background: #059669;
            border-color: #059669;
            color: #ffffff;
        }

        .po-nama-wrap.is-expanded .po-nama-toggle {
            background: #d1fae5;
            border-color: #10b981;
            color: #065f46;
            margin-top: 1px;
        }

        .po-legend-mini {
            font-size: 0.7rem;
            font-weight: 600;
            color: #64748b;
            display: flex;
            align-items: center;
            gap: 0.65rem;
            padding-left: 0.25rem;
        }

        /* Sticky NO & NAMA BARANG columns on horizontal scroll */
        @media (min-width: 992px) {
            .planorder-table thead th.sticky-col-no,
            .planorder-table tbody td.sticky-col-no {
                position: sticky;
                left: 0;
                z-index: 6;
                background-color: #ffffff;
            }

            .planorder-table thead th.sticky-col-no {
                z-index: 12;
                background-color: #f1f5f9;
            }

            .planorder-table thead th.sticky-col-nama,
            .planorder-table tbody td.sticky-col-nama {
                position: sticky;
                left: 40px;
                z-index: 6;
                background-color: #ffffff;
                box-shadow: 2px 0 4px -2px rgba(15, 23, 42, 0.08);
            }

            .planorder-table thead th.sticky-col-nama {
                z-index: 12;
                background-color: #f1f5f9;
            }

            .planorder-table thead tr.tb-subhead th.sticky-col-sub {
                position: sticky;
                left: 0;
                z-index: 11;
                background-color: #f8fafc;
            }
        }

        /* ========================================== */
        /* POLISH TOOLBAR, FILTER, INFO & CONTROLS    */
        /* ========================================== */
        .po-page > .pcoded-content {
            padding-top: 10px !important;
        }

        .po-page .page-header {
            margin-top: 6px !important;
            margin-bottom: 10px !important;
            padding-top: 4px !important;
            padding-bottom: 4px !important;
        }

        .po-card {
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 1px 4px rgba(15, 23, 42, 0.04);
        }

        .po-toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            padding: 0.65rem 1rem;
            background: #ffffff;
            border-bottom: 1px solid #e2e8f0;
            flex-wrap: wrap;
        }

        .po-toolbar-left,
        .po-toolbar-right {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            flex-wrap: wrap;
        }

        .po-toolbar .btn,
        .po-toolbar .form-control {
            height: 36px !important;
            font-size: 0.82rem !important;
            border-radius: 7px !important;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0 0.75rem;
        }

        .po-limit-select {
            width: 74px !important;
            min-width: 74px;
            padding: 0 0.45rem !important;
            font-weight: 600;
            border-color: #cbd5e1 !important;
            color: #1e293b;
        }

        .po-search-wrap {
            position: relative;
            width: 240px;
        }

        .po-search-wrap i {
            position: absolute;
            left: 0.7rem;
            top: 50%;
            transform: translateY(-50%);
            font-size: 0.78rem;
            color: #94a3b8;
            pointer-events: none;
        }

        .po-search-wrap .form-control {
            width: 100%;
            padding-left: 2rem !important;
            border-color: #cbd5e1 !important;
        }

        .po-search-wrap .form-control:focus,
        .po-limit-select:focus,
        .po-filter-drawer .form-control:focus {
            border-color: #059669 !important;
            box-shadow: 0 0 0 3px rgba(5, 150, 105, 0.12) !important;
        }

        .po-time-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            padding: 0.32rem 0.7rem;
            border-radius: 7px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            font-size: 0.78rem;
            color: #334155;
            line-height: 1.25;
        }

        .po-time-badge br {
            display: none;
        }

        .po-time-badge .text-primary {
            color: #059669 !important;
            font-weight: 700;
        }

        /* Info Panel */
        .po-info-drawer {
            background: #f0fdf4;
            border-bottom: 1px solid #bbf7d0;
            padding: 0.75rem 1rem;
        }

        .po-info-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 0.6rem 1.25rem;
            align-items: center;
            font-size: 0.8rem;
            color: #1e293b;
        }

        .po-info-item {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
        }

        .po-info-chip {
            width: 22px;
            height: 22px;
            border-radius: 6px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 0.72rem;
            flex-shrink: 0;
        }

        .po-info-chip.stock {
            background: #dcfce7;
            color: #15803d;
        }

        .po-info-chip.otw {
            background: #fef3c7;
            color: #b45309;
        }

        .po-info-chip.filter {
            background: #e0f2fe;
            color: #0369a1;
        }

        /* Filter Drawer — uniform 36px height across date, Select2 multi & buttons */
        .po-filter-drawer {
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            padding: 0.65rem 1rem;
        }

        .po-filter-form {
            display: flex;
            align-items: center;
            gap: 0.6rem;
            flex-wrap: wrap;
        }

        .po-filter-form .form-control,
        .po-filter-form .input-group-text,
        .po-filter-form .btn {
            height: 38px !important;
            min-height: 38px !important;
            font-size: 0.82rem !important;
            border-radius: 7px !important;
            display: inline-flex;
            align-items: center;
        }

        .po-filter-form .input-group {
            width: 250px;
            flex-wrap: nowrap;
            margin: 0 !important;
            height: 38px !important;
            align-items: stretch;
        }

        .po-filter-form .input-group > .input-group-prepend {
            display: flex;
            margin: 0 !important;
        }

        .po-filter-form .input-group > .input-group-prepend > .input-group-text {
            border-top-right-radius: 0 !important;
            border-bottom-right-radius: 0 !important;
            background: #f1f5f9;
            border-color: #cbd5e1;
            color: #475569;
            padding: 0 0.65rem;
            box-sizing: border-box;
        }

        .po-filter-form .input-group > .form-control {
            border-top-left-radius: 0 !important;
            border-bottom-left-radius: 0 !important;
            border-color: #cbd5e1;
            box-sizing: border-box;
            margin: 0 !important;
        }

        .po-toko-wrap {
            min-width: 220px;
            max-width: 340px;
            flex: 0 1 240px;
            display: flex;
            align-items: center;
            margin: 0 !important;
            line-height: 1 !important;
        }

        .po-toko-wrap .select2-container {
            width: 100% !important;
            display: block !important;
            margin: 0 !important;
            vertical-align: middle !important;
        }

        .po-toko-wrap .select2-container .selection {
            display: block !important;
            margin: 0 !important;
        }

        .po-toko-wrap .select2-container--default .select2-selection--multiple,
        .po-toko-wrap .select2-container--default .select2-selection--single {
            min-height: 36px !important;
            border: 1px solid #cbd5e1 !important;
            border-radius: 7px !important;
            background: #ffffff !important;
            display: flex !important;
            align-items: center !important;
            padding: 2px 6px !important;
            margin: 0 !important;
        }

        .po-toko-wrap .select2-container--default.select2-container--focus .select2-selection--multiple,
        .po-toko-wrap .select2-container--default.select2-container--open .select2-selection--multiple,
        .po-toko-wrap .select2-container--default.select2-container--focus .select2-selection--single {
            border-color: #059669 !important;
            box-shadow: 0 0 0 3px rgba(5, 150, 105, 0.12) !important;
        }

        .po-toko-wrap .select2-container--default .select2-selection--multiple {
            position: relative;
            padding: 3px 28px 3px 6px !important;
        }

        .po-toko-wrap .select2-container--default .select2-selection--multiple .select2-selection__rendered {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 4px;
            padding: 0 !important;
            margin: 0 !important;
            list-style: none;
        }

        .po-toko-wrap .select2-container--default .select2-selection--multiple .select2-search--inline {
            display: inline-flex;
            align-items: center;
            margin: 0 !important;
        }

        .po-toko-wrap .select2-container--default .select2-selection--multiple .select2-search__field {
            margin: 0 !important;
            padding: 0 2px !important;
            height: 24px !important;
            line-height: 24px !important;
            font-size: 0.82rem !important;
            color: #1e293b;
        }

        .po-toko-wrap .select2-container--default .select2-selection--multiple .select2-selection__choice {
            position: relative !important;
            display: inline-flex !important;
            align-items: center !important;
            background: #ecfdf5 !important;
            border: 1px solid #a7f3d0 !important;
            color: #065f46 !important;
            border-radius: 5px !important;
            font-size: 0.75rem !important;
            font-weight: 600 !important;
            line-height: 1.2 !important;
            padding: 3px 7px 3px 22px !important;
            margin: 0 !important;
        }

        .po-toko-wrap .select2-container--default .select2-selection--multiple .select2-selection__choice__display {
            padding: 0 !important;
            margin: 0 !important;
            cursor: default;
        }

        .po-toko-wrap .select2-container--default .select2-selection--multiple .select2-selection__choice__remove {
            position: absolute !important;
            left: 0 !important;
            top: 0 !important;
            bottom: 0 !important;
            width: 18px !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            color: #059669 !important;
            border: none !important;
            border-right: 1px solid #a7f3d0 !important;
            border-top-left-radius: 4px !important;
            border-bottom-left-radius: 4px !important;
            background: transparent !important;
            font-size: 0.85rem !important;
            font-weight: 700 !important;
            padding: 0 !important;
            margin: 0 !important;
            cursor: pointer !important;
        }

        .po-toko-wrap .select2-container--default .select2-selection--multiple .select2-selection__choice__remove:hover {
            background: #d1fae5 !important;
            color: #065f46 !important;
        }

        .po-toko-wrap .select2-container--default .select2-selection--multiple .select2-selection__clear {
            position: absolute !important;
            right: 8px !important;
            top: 50% !important;
            transform: translateY(-50%) !important;
            margin: 0 !important;
            padding: 0 !important;
            width: 18px !important;
            height: 18px !important;
            border-radius: 50% !important;
            background: #e2e8f0 !important;
            color: #475569 !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            font-size: 13px !important;
            line-height: 1 !important;
            cursor: pointer !important;
        }

        .po-toko-wrap .select2-container--default .select2-selection--multiple .select2-selection__clear:hover {
            background: #cbd5e1 !important;
            color: #0f172a !important;
        }

        .po-footer {
            padding: 0.55rem 1rem !important;
            border-top: 1px solid #e2e8f0;
            background: #ffffff;
            font-size: 0.8rem;
            color: #475569;
        }

        /* Shimmer Skeleton Loading for Table */
        .po-skel {
            display: inline-block;
            height: 14px;
            border-radius: 5px;
            background: linear-gradient(90deg, #e2e8f0 25%, #f1f5f9 50%, #e2e8f0 75%);
            background-size: 200% 100%;
            animation: po-shimmer 1.2s ease-in-out infinite;
            vertical-align: middle;
        }

        @keyframes po-shimmer {
            0% { background-position: 200% 0; }
            100% { background-position: -200% 0; }
        }

        @media (max-width: 767.98px) {
            .po-search-wrap,
            .po-filter-form .input-group,
            .po-toko-wrap {
                width: 100%;
                max-width: 100%;
                flex: 1 1 100%;
            }
        }
    </style>
@endsection

@section('content')
    <div class="pcoded-main-container po-page">
        <div class="pcoded-content pt-1 mt-1">
            @include('components.breadcrumbs')
            <div class="row">
                <div class="col-xl-12">
                    <div class="card po-card m-0">
                        <div class="po-toolbar">
                            <div class="po-toolbar-left">
                                <button class="btn-dynamic btn btn-outline-primary font-weight-bold" type="button"
                                    data-toggle="collapse" data-target="#filter-collapse" aria-expanded="false"
                                    aria-controls="filter-collapse">
                                    <i class="fa fa-filter mr-1"></i> Filter
                                </button>
                                <button class="btn-dynamic btn btn-outline-secondary font-weight-bold" type="button"
                                    data-toggle="collapse" data-target="#info-collapse" aria-expanded="false"
                                    aria-controls="info-collapse">
                                    <i class="fa fa-circle-info mr-1"></i> Informasi
                                </button>
                                <span id="time-report" class="po-time-badge"></span>
                            </div>
                            <div class="po-toolbar-right">
                                <select name="limitPage" id="limitPage" class="form-control po-limit-select"
                                    title="Jumlah baris per halaman">
                                    <option value="10">10</option>
                                    <option value="20">20</option>
                                    <option value="30">30</option>
                                    <option value="50">50</option>
                                    <option value="100">100</option>
                                    <option value="200">200</option>
                                    <option value="300">300</option>
                                </select>
                                <div class="po-search-wrap">
                                    <i class="fa fa-search"></i>
                                    <input id="tb-search" class="tb-search form-control" type="search"
                                        name="search" placeholder="Cari nama barang..." aria-label="search">
                                </div>
                            </div>
                        </div>
                        <div class="content">
                            <div class="collapse" id="info-collapse">
                                <div class="po-info-drawer">
                                    <div class="po-info-grid">
                                        <span class="po-info-item">
                                            <span class="po-info-chip filter"><i class="fa fa-filter"></i></span>
                                            <span>Buka <strong>Filter</strong>, pilih tanggal/toko lalu klik <strong>Cari</strong>.</span>
                                        </span>
                                        <span class="po-info-item">
                                            <span class="po-info-chip stock"><i class="fa fa-box"></i></span>
                                            <span><strong>Stok/<span class="text-danger">Terjual</span></strong> sesuai periode filter.</span>
                                        </span>
                                        <span class="po-info-item">
                                            <span class="po-info-chip otw"><i class="fa fa-truck-fast"></i></span>
                                            <span><strong>OTW</strong> barang sedang dikirim.</span>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="collapse" id="filter-collapse">
                                <div class="po-filter-drawer">
                                    <form id="custom-filter" class="po-filter-form">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">
                                                    <i class="fa fa-calendar"></i>
                                                </span>
                                            </div>
                                            <input class="form-control" type="text" id="daterange" name="daterange"
                                                placeholder="Pilih rentang tanggal">
                                        </div>
                                        <div class="po-toko-wrap">
                                            <select name="f_toko" id="f_toko" class="form-control select2"></select>
                                        </div>
                                        <div class="d-flex align-items-center" style="gap: 0.45rem;">
                                            <button class="btn btn-info px-3 font-weight-bold" id="tb-filter" type="submit">
                                                <i class="fa fa-magnifying-glass mr-1"></i>Cari
                                            </button>
                                            <button type="button" class="btn btn-secondary px-3 font-weight-bold" id="tb-reset">
                                                <i class="fa fa-rotate mr-1"></i>Reset
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                            <div class="card-body p-0">
                                <div class="table-responsive table-scroll-wrapper">
                                    <table class="table planorder-table m-0">
                                        <thead id="dynamicHeaders">
                                        </thead>
                                        <tbody id="listData">
                                        </tbody>
                                    </table>
                                </div>
                                <div class="po-footer d-flex flex-column flex-md-row justify-content-between align-items-center">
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
    {{-- <th class="text-wrap align-top text-center sortable-col header-${index}-lo ${activeLo}"
                    data-sort-by="lo" data-sort-toko="${key}" title="Urutkan Last Order ${key}"
                    style="background: linear-gradient(to bottom, #a1e9ff, #00ccff); width: 1px; white-space: nowrap; padding-left: 4px; padding-right: 4px; cursor: pointer;">
                    <div class="d-flex align-items-center justify-content-center">
                        <i class="fa fa-clock"></i>
                        ${getSortIcon('lo')}
                    </div>
                </th> --}}
    {{-- <td class="${classCol} text-center header-${i}-lo" style="background-color: #99CCFF; width: 1px; white-space: nowrap; padding-left: 4px; padding-right: 4px;"><b>${tokoData.lo !== null ? tokoData.lo + ' <sub>hr</sub>' : '-'}</b></td> --}}
@endsection

@section('asset_js')
    <script src="{{ asset('js/moment.js') }}"></script>
    <script src="{{ asset('js/daterange-picker.js') }}"></script>
    <script src="{{ asset('js/daterange-custom.js') }}"></script>
    <script src="{{ asset('js/pagination.js') }}"></script>
@endsection

@section('js')
    <script>
        let title = 'Lokasi & Riwayat Barang';
        let currentPage = 1;
        let totalPage = 1;
        let defaultAscending = 0;
        let selectOptions = [{
            id: '#f_toko',
            isUrl: '{{ route('master.toko') }}',
            placeholder: 'Pilih Toko'
        }];
        let currentSortBy = '';
        let currentSortToko = '';
        let currentOrder = 'desc';
        let defaultLimitPage = 10;
        let defaultSearch = '';
        let customFilter = {};
        let canViewHpp = @json($canViewHpp ?? false);
        let authRoleId = {{ (int) (auth()->user()->role_id ?? 0) }};

        function escapeHtmlPo(str) {
            return String(str ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#39;');
        }

        function syncNamaOverflowButtons() {
            const wraps = document.querySelectorAll('#listData .po-nama-wrap');
            wraps.forEach((wrap) => {
                const textEl = wrap.querySelector('.po-nama-text');
                const btn = wrap.querySelector('.po-nama-toggle');
                if (!textEl || !btn) return;

                if (wrap.classList.contains('is-expanded')) {
                    btn.classList.add('is-visible');
                    return;
                }

                const isOverflowing = textEl.scrollWidth > textEl.clientWidth + 1;
                btn.classList.toggle('is-visible', isOverflowing);
            });
        }

        function formatHppRupiah(value) {
            const num = parseFloat(value);
            if (!isFinite(num)) return 'Rp 0';
            return 'Rp ' + num.toLocaleString('id-ID', {
                minimumFractionDigits: num % 1 !== 0 ? 2 : 0,
                maximumFractionDigits: 2
            });
        }

        function renderData(rowCount = 10) {
            const count = Math.min(Math.max(parseInt(rowCount, 10) || 10, 5), 15);
            const existingTokoCount = $('.tb-head th.toggle-header').length;
            const tokoCount = existingTokoCount > 0 ? existingTokoCount : 8;

            // Render placeholder header on very first load so skeleton grid looks crisp immediately
            if ($('#dynamicHeaders').children().length === 0) {
                let skelHeads = '';
                let skelSubHeads = '';
                for (let t = 0; t < tokoCount; t++) {
                    const isAll = t === 0;
                    const altClass = (!isAll && t % 2 === 0) ? 'toko-alt-head' : '';
                    const allClass = isAll ? 'col-all-head' : '';
                    const allSubClass = isAll ? 'col-all-sub' : '';
                    skelHeads += `<th colspan="2" class="text-center toko-group-start ${allClass} ${altClass}"><span class="po-skel" style="width:36px;"></span></th>`;
                    skelSubHeads += `
                        <th class="text-center toko-group-start ${allSubClass}"><span class="po-skel" style="width:24px;"></span></th>
                        <th class="text-center ${allSubClass}"><span class="po-skel" style="width:24px;"></span></th>`;
                }
                const skelHppHead = canViewHpp
                    ? '<th class="text-center align-middle col-hpp-head toko-group-start" rowspan="2" style="min-width: 96px;">HPP</th>'
                    : '';
                $('#dynamicHeaders').html(`
                    <tr class="tb-head">
                        <th class="text-center sticky-col-no" style="width: 40px;">No</th>
                        <th class="sticky-col-nama" style="min-width: 220px;">Nama Barang</th>
                        ${skelHppHead}
                        ${skelHeads}
                    </tr>
                    <tr class="tb-subhead">
                        <th colspan="2" class="sticky-col-sub">
                            <div class="po-legend-mini">
                                <span><i class="fa fa-box text-success mr-1"></i>Stok/<span class="text-danger">Terjual</span></span>
                                <span><i class="fa fa-truck-fast text-warning mr-1"></i>OTW</span>
                            </div>
                        </th>
                        ${skelSubHeads}
                    </tr>`);
            }

            let html = '';
            for (let i = 0; i < count; i++) {
                const nameWidth = 140 + ((i * 23) % 70);
                const hppSkelCell = canViewHpp
                    ? '<td class="col-hpp-cell toko-group-start"><span class="po-skel" style="width:62px;"></span></td>'
                    : '';
                let stokCells = '';
                for (let t = 0; t < tokoCount; t++) {
                    const isAll = t === 0;
                    const groupBgClass = isAll ? 'col-all-cell' : (t % 2 === 0 ? 'toko-alt-cell' : '');
                    stokCells += `
                        <td class="text-center toko-group-start ${groupBgClass}"><span class="po-skel" style="width:34px;"></span></td>
                        <td class="text-center ${groupBgClass}"><span class="po-skel" style="width:20px;"></span></td>`;
                }
                html += `
                    <tr class="loading-row">
                        <td class="text-center sticky-col-no"><span class="po-skel" style="width:18px;"></span></td>
                        <td class="po-nama-barang sticky-col-nama"><span class="po-skel" style="width:${nameWidth}px;"></span></td>
                        ${hppSkelCell}
                        ${stokCells}
                    </tr>`;
            }

            return html;
        }

        // Function getListData: Pastikan customFilter selalu dikirim utuh
        async function getListData(limit = 10, page = 1, ascending = 0, search = '', filter = {}) {
            $('#listData').html(renderData(limit));

            let getDataRest = await renderAPI(
                'GET',
                '{{ route('master.getplanorder') }}', {
                    page: page,
                    limit: limit,
                    search: search,
                    sort_by: currentSortBy,
                    sort_toko: currentSortToko,
                    order: currentOrder,
                    role_id: authRoleId,
                    ...customFilter // Mengirim seluruh filter (startDate, endDate, toko_id)
                }
            ).then(response => response).catch(error => error.response || {});

            if (getDataRest && getDataRest.status == 200 && Array.isArray(getDataRest.data.data)) {
                if (typeof getDataRest.data.can_view_hpp === 'boolean') {
                    canViewHpp = getDataRest.data.can_view_hpp;
                }
                const tokoKeysFromApi = Array.isArray(getDataRest.data.data_toko) ?
                    getDataRest.data.data_toko.map(toko => String(toko.singkatan)).filter(k => k && k !== 'ALL') : [];

                let extraKeys = new Set();
                getDataRest.data.data.forEach(item => {
                    if (item.stok_per_toko) {
                        Object.keys(item.stok_per_toko).forEach(key => {
                            const strKey = String(key);
                            if (strKey !== 'ALL' && !tokoKeysFromApi.includes(strKey)) {
                                extraKeys.add(strKey);
                            }
                        });
                    }
                });

                const dynamicKeys = ['ALL', ...tokoKeysFromApi, ...Array.from(extraKeys)];
                const tokoMap = {};
                if (getDataRest.data.data_toko) {
                    getDataRest.data.data_toko.forEach(toko => {
                        tokoMap[String(toko.singkatan)] = toko.nama_toko || toko.nama || String(toko.singkatan);
                    });
                }

                await setListData(getDataRest.data.data, getDataRest.data.pagination, dynamicKeys, tokoMap);
            } else {
                let errorMessage = getDataRest?.data?.message || 'Data gagal dimuat';
                let errorRow = `
        <tr class="text-dark">
            <th class="text-center" colspan="100"> ${errorMessage} </th>
        </tr>`;
                $('#listData').html(errorRow);
                $('#countPage').text("0 - 0");
                $('#totalPage').text("0");
            }
        }

        // Function filterList: Perbaikan objek customFilter
        async function filterList() {
            let dateRangePickerList = initializeDateRangePicker();

            document.getElementById('custom-filter').addEventListener('submit', async function(e) {
                e.preventDefault();

                let selectedTokoIds = $('#f_toko').val();

                let startDate = dateRangePickerList.data('daterangepicker').startDate;
                let endDate = dateRangePickerList.data('daterangepicker').endDate;

                let formattedStart = '';
                let formattedEnd = '';

                if ($("#daterange").val() != '' && startDate && endDate) {
                    formattedStart = startDate.startOf('day').format('YYYY-MM-DD HH:mm:ss');
                    formattedEnd = endDate.endOf('day').format('YYYY-MM-DD HH:mm:ss');
                }

                // Susun customFilter secara utuh tanpa ter-override
                customFilter = {
                    startDate: formattedStart,
                    endDate: formattedEnd
                };

                if (selectedTokoIds && selectedTokoIds.length > 0) {
                    customFilter.toko_id = selectedTokoIds;
                }

                defaultSearch = $('.tb-search').val();
                defaultLimitPage = $('#limitPage').val();
                currentPage = 1;

                if (formattedStart && formattedEnd) {
                    $('#time-report').html(
                        `<i class="fa fa-file-text mr-1"></i><b>${title}</b> <br>(<b class="text-primary">${formattedStart}</b> s/d <b class="text-primary">${formattedEnd}</b>)`
                    );
                } else {
                    await setTimeReport();
                }

                await getListData(defaultLimitPage, currentPage, 0, defaultSearch, customFilter);
            });

            document.getElementById('tb-reset').addEventListener('click', async function() {
                $('.select2').val(null).trigger('change');
                $('.tb-search').val('');
                $('#daterange').val('');

                customFilter = {};
                defaultSearch = '';
                defaultLimitPage = 10;
                currentPage = 1;

                currentSortBy = '';
                currentSortToko = '';
                currentOrder = 'desc';

                await setTimeReport();
                await getListData(defaultLimitPage, currentPage, 0, defaultSearch, customFilter);
            });
        }

        async function setListData(dataList, pagination, dynamicKeys = [], tokoMap = {}) {
            totalPage = pagination.total_pages;
            currentPage = pagination.current_page;
            let display_from = ((pagination.per_page * (currentPage - 1)) + 1);
            let display_to = Math.min(display_from + dataList.length - 1, pagination.total);

            // Colspan diset 2 karena ada 2 sub-kolom per toko (Stok & OTW)
            let dynamicHeaders = dynamicKeys.map((key, index) => {
                let title = tokoMap[key] || key;
                let isAll = key === 'ALL';
                let altClass = (!isAll && index % 2 === 0) ? 'toko-alt-head' : '';
                let allClass = isAll ? 'col-all-head' : '';
                return `
                    <th class="text-wrap align-middle text-center toggle-header toko-group-start ${allClass} ${altClass}" colspan="2" data-key="header-${index}" id="header-${index}" title="${title} (klik untuk sembunyikan/tampilkan OTW)" data-toggle="tooltip" data-placement="top">
                        <div class="d-flex align-items-center justify-content-center header-wrapper cursor-pointer">
                            <span class="fw-bold">${key}</span>
                            <i class="fa fa-caret-left ml-1"></i>
                        </div>
                    </th>
                `;
            }).join('');

            let subHeaders = dynamicKeys.map((key, index) => {
                const getSortIcon = (sortBy) => {
                    if (currentSortToko === key && currentSortBy === sortBy) {
                        return currentOrder === 'asc' ?
                            '<i class="fa fa-sort-up text-primary ml-1"></i>' :
                            '<i class="fa fa-sort-down text-primary ml-1"></i>';
                    }
                    return '<i class="fa fa-sort text-muted opacity-50 ml-1"></i>';
                };

                let isAll = key === 'ALL';
                let allSubClass = isAll ? 'col-all-sub' : '';
                let activeStock = (currentSortToko === key && currentSortBy === 'stock') ?
                    'border border-dark shadow-sm' : '';
                let activeOtw = (currentSortToko === key && currentSortBy === 'otw') ?
                    'border border-dark shadow-sm' : '';

                return `
                    <th class="text-wrap align-middle text-center sortable-col toko-group-start sub-stock-head ${allSubClass} header-${index}-stock ${activeStock}"
                        data-sort-by="stock" data-sort-toko="${key}" title="Urutkan Stok ${key}"
                        style="width: 1px; white-space: nowrap; cursor: pointer;">
                        <div class="d-flex align-items-center justify-content-center">
                            <i class="fa fa-box"></i>
                            ${getSortIcon('stock')}
                        </div>
                    </th>
                    <th class="text-wrap align-middle text-center sortable-col sub-otw-head ${allSubClass} header-${index}-otw ${activeOtw}"
                        data-sort-by="otw" data-sort-toko="${key}" title="Urutkan OTW ${key}"
                        style="width: 1px; white-space: nowrap; cursor: pointer;">
                        <div class="d-flex align-items-center justify-content-center">
                            <i class="fa fa-truck-fast"></i>
                            ${getSortIcon('otw')}
                        </div>
                    </th>
                `;
            }).join('');

            const hppHeaderCol = canViewHpp
                ? '<th class="text-center align-middle col-hpp-head toko-group-start" rowspan="2" style="min-width: 96px;">HPP</th>'
                : '';

            let tableHeaders = `
                <tr class="tb-head">
                    <th class="text-center align-middle sticky-col-no" style="width: 40px;">No</th>
                    <th class="align-middle sticky-col-nama" style="min-width: 240px; max-width: 360px;">Nama Barang</th>
                    ${hppHeaderCol}
                    ${dynamicHeaders}
                </tr>
                <tr class="tb-subhead">
                    <th colspan="2" class="sticky-col-sub">
                        <div class="po-legend-mini">
                            <span><i class="fa fa-box text-success mr-1"></i>Stok/<span class="text-danger">Terjual</span></span>
                            <span><i class="fa fa-truck-fast text-warning mr-1"></i>OTW</span>
                        </div>
                    </th>
                    ${subHeaders}
                </tr>`;

            $('#dynamicHeaders').html(tableHeaders);

            let getDataTable = '';
            let classCol = 'align-middle text-dark';
            dataList.forEach((element, index) => {
                let stokColumns = dynamicKeys.map((key, i) => {
                    let tokoData = element.stok_per_toko[key] || {};
                    let isAll = key === 'ALL';
                    let groupBgClass = isAll ? 'col-all-cell' : (i % 2 === 0 ? 'toko-alt-cell' : '');

                    let stockNum = Number(tokoData.stock ?? 0);
                    let soldNum = Number(tokoData.terjual ?? 0);
                    let otwRaw = tokoData.otw;
                    let otwNum = Number(otwRaw ?? 0);
                    let otwDisplay = (otwRaw === null || otwRaw === undefined || otwRaw === '' || otwRaw === '-') ? '-' : otwNum;
                    let isOtwActive = otwDisplay !== '-' && otwNum > 0;

                    return `
                        <td class="${classCol} text-center toko-group-start ${groupBgClass} header-${i}-stock" style="white-space: nowrap;">
                            <span class="po-stock-val ${stockNum === 0 ? 'is-zero' : ''}">${stockNum}</span><span class="po-slash">/</span><sub class="po-sold-val ${soldNum === 0 ? 'is-zero' : ''}">${soldNum}</sub>
                        </td>
                        <td class="${classCol} text-center ${groupBgClass} header-${i}-otw" style="white-space: nowrap;">
                            <span class="po-otw-val ${isOtwActive ? '' : 'is-zero'}">${otwDisplay}</span>
                        </td>
                    `;
                }).join('');

                const hppCell = canViewHpp
                    ? `<td class="${classCol} col-hpp-cell toko-group-start">${formatHppRupiah(element.hpp ?? 0)}</td>`
                    : '';

                getDataTable += `
                <tr class="text-dark">
                    <td class="${classCol} text-center text-muted sticky-col-no">${display_from + index}.</td>
                    <td class="${classCol} po-nama-barang sticky-col-nama">
                        <div class="po-nama-wrap">
                            <span class="po-nama-text" title="${escapeHtmlPo(element.nama_barang)}">${escapeHtmlPo(element.nama_barang)}</span>
                            <button type="button" class="po-nama-toggle" title="Tampilkan nama lengkap" aria-label="Tampilkan nama lengkap">
                                <i class="fa fa-chevron-down"></i>
                            </button>
                        </div>
                    </td>
                    ${hppCell}
                    ${stokColumns}
                </tr>`;
            });

            $('#listData').html(getDataTable);
            $('#totalPage').text(pagination.total);
            $('#countPage').text(`${display_from} - ${display_to}`);
            $('[data-toggle="tooltip"]').tooltip();
            syncNamaOverflowButtons();
            requestAnimationFrame(syncNamaOverflowButtons);
            renderPagination();
        }

        // HANDLER KLIK HEADER UNTUK SORTING
        $(document).off('click', '.sortable-col').on('click', '.sortable-col', async function() {
            let sortBy = $(this).data('sort-by');
            let sortToko = $(this).data('sort-toko');

            if (currentSortBy === sortBy && currentSortToko === sortToko) {
                currentOrder = (currentOrder === 'asc') ? 'desc' : 'asc';
            } else {
                currentSortBy = sortBy;
                currentSortToko = sortToko;
                currentOrder = 'desc';
            }

            currentPage = 1; // Kembali ke halaman 1 saat ganti kolom sorting
            await getListData(defaultLimitPage, currentPage, 0, defaultSearch, customFilter);
        });

        function setViewData() {
            $(document).on('click', '.toggle-header', function() {
                let targetKey = $(this).data('key');
                let targetColumnClassStock = `.header-${targetKey.split('-')[1]}-stock`;
                let targetColumnClassOtw = `.header-${targetKey.split('-')[1]}-otw`;
                let header = $(`#${targetKey}`);
                let headerColumn = header.attr('colspan');

                $(targetColumnClassStock).css('transition', 'opacity 0.5s ease, transform 0.5s ease');
                $(targetColumnClassOtw).css('transition', 'opacity 0.5s ease, transform 0.5s ease');

                if (headerColumn === '2') {
                    header.attr('colspan', '1');

                    $(targetColumnClassStock).css('opacity', '1').css('visibility', 'visible').css('transform',
                        'translateX(0)').show();
                    $(targetColumnClassOtw).css('opacity', '0').css('visibility', 'hidden').css('transform',
                        'translateX(100%)').hide();

                    $(this).find('i').removeClass('fa-caret-left').addClass('fa-caret-right');
                    $(this).addClass('bg-secondary text-white');
                } else {
                    header.attr('colspan', '2');

                    $(targetColumnClassStock).css('opacity', '1').css('visibility', 'visible').css('transform',
                        'translateX(0)').show();
                    $(targetColumnClassOtw).css('opacity', '1').css('visibility', 'visible').css('transform',
                        'translateX(0)').show();

                    $(this).find('i').removeClass('fa-caret-right').addClass('fa-caret-left');
                    $(this).removeClass('bg-secondary text-white');
                }
            });
        }

        // HANDLER EVENT KLIK SUBHEADER UNTUK SORTING
        $(document).off('click', '.sortable-col').on('click', '.sortable-col', async function() {
            let sortBy = $(this).data('sort-by');
            let sortToko = $(this).data('sort-toko');

            if (currentSortBy === sortBy && currentSortToko === sortToko) {
                currentOrder = currentOrder === 'asc' ? 'desc' : 'asc';
            } else {
                currentSortBy = sortBy;
                currentSortToko = sortToko;
                currentOrder = 'desc';
            }

            currentPage = 1;
            await getListData(defaultLimitPage, currentPage, defaultAscending, defaultSearch, customFilter);
        });

        function setTimeReport() {
            const now = new Date();
            const formattedNow =
                `${now.getFullYear()}-${String(now.getMonth() + 1).padStart(2, '0')}-${String(now.getDate()).padStart(2, '0')} ${String(now.getHours()).padStart(2, '0')}:${String(now.getMinutes()).padStart(2, '0')}:${String(now.getSeconds()).padStart(2, '0')}`;

            $('#time-report').html(
                `<i class="fa fa-file-text mr-1"></i><b>${title}</b> saat ini <br>(<b class="text-primary">${formattedNow}</b>)`
            );
        }

        // Toggle expand/collapse nama barang yang panjang (turun ke bawah, tidak melebar ke kanan)
        $(document).off('click', '.po-nama-toggle').on('click', '.po-nama-toggle', function(e) {
            e.stopPropagation();
            const $btn = $(this);
            const $wrap = $btn.closest('.po-nama-wrap');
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

        let poResizeTimer = null;
        $(window).on('resize', function() {
            clearTimeout(poResizeTimer);
            poResizeTimer = setTimeout(syncNamaOverflowButtons, 150);
        });

        // Klik row untuk mengaktifkan highlight hijau (hanya 1 row aktif sebagai penanda baca)
        $(document).off('click', '#listData tr:not(.loading-row)').on('click', '#listData tr:not(.loading-row)', function() {
            const $row = $(this);
            const wasActive = $row.hasClass('po-row-active');
            $('#listData tr.po-row-active').removeClass('po-row-active');
            if (!wasActive) {
                $row.addClass('po-row-active');
            }
        });

        // Auto-focus langsung ke input search setiap Select2 dibuka
        $(document).on('select2:open', function() {
            setTimeout(() => {
                const searchField = document.querySelector('.select2-container--open .select2-search__field');
                if (searchField) {
                    searchField.focus();
                }
            }, 0);
        });

        async function initPageLoad() {
            await Promise.all([
                setDynamicButton(),
                setTimeReport(),
                selectMulti(selectOptions),
                getListData(defaultLimitPage, currentPage, defaultAscending, defaultSearch, customFilter),
                searchList(),
                setViewData(),
                filterList(),
            ]);
        }
    </script>
@endsection
