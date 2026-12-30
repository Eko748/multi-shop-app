@extends('layouts.main')

@section('title')
    Transaksi Kasir
@endsection

@section('css')
    <link rel="stylesheet" href="{{ asset('css/button-action.css') }}">
    <link rel="stylesheet" href="{{ asset('css/table.css') }}">
    <link rel="stylesheet" href="{{ asset('css/daterange-picker.css') }}">
    <link rel="stylesheet" href="{{ asset('css/sweetalert2.css') }}">
    <link rel="stylesheet" href="{{ asset('css/notyf.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/glossy.css') }}">
    <style>
        .clickable-row {
            cursor: pointer;
        }

        /* ============================================================
         * Compact Clean Layout — 10 baris nyaman + tetap bisa scroll ke footer
         * ============================================================ */
        .kasir-fixed-page > .pcoded-content {
            padding-top: 10px !important;
            padding-bottom: 16px !important;
            margin-top: 0 !important;
        }

        .kasir-fixed-page .page-header {
            margin-top: 6px !important;
            margin-bottom: 10px !important;
            padding-top: 4px !important;
            padding-bottom: 4px !important;
        }

        .kasir-shell-row {
            margin: 0 !important;
        }

        .kasir-shell-col {
            padding: 0 !important;
        }

        .kasir-main-card {
            border-radius: 10px !important;
            overflow: visible;
        }

        #listData {
            overflow-x: auto;
            margin: 0 !important;
            max-height: none !important;
        }

        body.kasir-focus-mode .pcoded-main-container.kasir-fixed-page {
            min-height: 100vh !important;
            margin-top: 0 !important;
            padding-top: 10px !important;
        }

        /* Focus Mode (selaras dengan v2) */
        body.kasir-focus-mode .lm-header-wrap,
        body.kasir-focus-mode .pcoded-navbar,
        body.kasir-focus-mode .app-footer,
        body.kasir-focus-mode footer,
        body.kasir-focus-mode #whatsappButton,
        body.kasir-focus-mode .kasir-fixed-page .page-header {
            display: none !important;
        }

        body.kasir-focus-mode .pcoded-content {
            padding-top: 6px !important;
            margin-top: 0 !important;
        }

        /* Compact Toolbar */
        .kasir-toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.5rem;
            padding: 0.5rem 0.85rem;
            flex-wrap: nowrap;
            flex: 0 0 auto;
            background: #ffffff;
            border-bottom: 1px solid #e5e7eb;
            overflow-x: auto;
        }

        /* Summary QTY & Nominal (menggantikan teks "Data Transaksi") */
        .kasir-summary-hero {
            display: flex;
            align-items: center;
            gap: 0.45rem;
            flex-wrap: nowrap;
            flex-shrink: 0;
        }

        .kasir-stat-pill {
            display: inline-flex;
            align-items: baseline;
            gap: 0.35rem;
            padding: 0.25rem 0.6rem;
            border-radius: 7px;
            border: 1px solid transparent;
            line-height: 1.15;
            font-variant-numeric: tabular-nums;
            white-space: nowrap;
        }

        .kasir-stat-pill.stat-data {
            background: #f1f5f9;
            border-color: #cbd5e1;
            color: #334155;
        }

        .kasir-stat-pill.stat-cancel {
            background: #fef2f2;
            border-color: #fecaca;
            color: #b91c1c;
        }

        /* Soft Red Highlight for Deleted / Cancelled Transactions */
        .kasir-table tbody tr.kasir-row-deleted td {
            background-color: #fef2f2 !important;
            color: #7f1d1d;
            border-bottom-color: #fecaca !important;
        }

        .kasir-table tbody tr.kasir-row-deleted:hover td {
            background-color: #fee2e2 !important;
        }

        .kasir-table tbody tr.kasir-row-deleted td:first-child {
            box-shadow: inset 3px 0 0 #ef4444;
        }

        .kasir-table tbody tr.kasir-row-deleted .nota-copy {
            color: #991b1b;
            text-decoration: line-through;
            text-decoration-color: rgba(185, 28, 28, 0.55);
        }

        /* Custom Non-Bootstrap Red Badge for Cancelled Transaction */
        .kasir-badge-deleted {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.38rem;
            padding: 0.3rem 0.72rem;
            border-radius: 999px;
            background: linear-gradient(135deg, #fff1f2 0%, #ffe4e6 100%);
            border: 1px solid #fda4af;
            color: #be123c;
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.02em;
            line-height: 1.1;
            white-space: nowrap;
            box-shadow: 0 1px 2px rgba(190, 18, 60, 0.08);
        }

        .kasir-badge-deleted i {
            font-size: 0.74rem;
            color: #e11d48;
        }

        .kasir-stat-pill.stat-qty {
            background: #ecfdf5;
            border-color: #a7f3d0;
            color: #065f46;
        }

        .kasir-top-pagination {
            display: inline-flex;
            align-items: center;
            gap: 3px;
            flex-wrap: nowrap;
            margin: 0 !important;
            flex-shrink: 0;
        }

        .kasir-top-pagination .btn {
            height: 30px;
            min-width: 28px;
            padding: 0 0.42rem !important;
            font-size: 0.74rem !important;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 6px;
            margin: 0 !important;
        }

        .kasir-top-pagination .btn i {
            font-size: 0.78rem;
        }

        .kasir-page-indicator {
            display: inline-flex;
            align-items: center;
            height: 30px;
            padding: 0 0.55rem;
            border-radius: 6px;
            background: #f8fafc;
            border: 1px solid #cbd5e1;
            font-size: 0.76rem;
            font-weight: 700;
            color: #0f172a;
            white-space: nowrap;
            font-variant-numeric: tabular-nums;
        }

        .kasir-stat-pill.stat-nominal {
            background: linear-gradient(135deg, #059669 0%, #047857 100%);
            border-color: #047857;
            color: #ffffff;
            box-shadow: 0 2px 6px rgba(5, 150, 105, 0.22);
        }

        .kasir-stat-label {
            font-size: 0.65rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            opacity: 0.85;
        }

        .kasir-stat-value {
            font-size: 1.05rem;
            font-weight: 800;
            letter-spacing: -0.01em;
        }

        /* Controls group in toolbar */
        .kasir-controls {
            display: flex;
            align-items: center;
            gap: 0.4rem;
            flex-wrap: nowrap;
            flex-shrink: 0;
        }

        .kasir-controls .form-control,
        .kasir-controls .btn {
            height: 32px;
            padding-top: 0.2rem;
            padding-bottom: 0.2rem;
            font-size: 0.8rem;
            border-radius: 7px;
        }

        .kasir-limit-select {
            width: 62px !important;
            min-width: 62px;
            padding-left: 0.4rem !important;
            padding-right: 0.25rem !important;
            font-weight: 600;
        }

        .kasir-search-input {
            width: 190px !important;
            min-width: 150px;
        }

        @media (max-width: 1199.98px) {
            .kasir-toolbar {
                flex-wrap: wrap;
            }
        }

        .kasir-focus-btn {
            border: 1.5px solid #059669;
            background: #ffffff;
            color: #059669;
            font-weight: 700;
            padding: 0 0.7rem;
            height: 34px;
            border-radius: 7px;
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            font-size: 0.8rem;
            cursor: pointer;
            transition: all 0.15s ease;
            white-space: nowrap;
        }

        .kasir-focus-btn:hover {
            background: #ecfdf5;
        }

        .kasir-focus-btn.active {
            background: #059669;
            color: #ffffff;
        }

        /* Compact Table Styling (pas 10 baris di 1 layar) */
        .kasir-table {
            margin: 0 !important;
            font-size: 0.83rem;
        }

        .kasir-table thead th {
            position: sticky;
            top: 0;
            z-index: 5;
            background: #f3f4f6 !important;
            color: #374151;
            font-size: 0.74rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.03em;
            padding: 0.48rem 0.55rem !important;
            border-bottom: 1px solid #d1d5db !important;
            white-space: nowrap;
            vertical-align: middle !important;
        }

        .kasir-table tbody td {
            padding: 0.36rem 0.55rem !important;
            vertical-align: middle !important;
            border-bottom: 1px solid #eef2f6;
            font-variant-numeric: tabular-nums;
            line-height: 1.25;
        }

        .kasir-table tbody tr:hover {
            background-color: #f0fdf4 !important;
        }

        /* Shimmer Skeleton Loading for Table */
        .kasir-skel {
            display: inline-block;
            height: 14px;
            border-radius: 5px;
            background: linear-gradient(90deg, #e5e7eb 25%, #f3f4f6 50%, #e5e7eb 75%);
            background-size: 200% 100%;
            animation: kasir-shimmer 1.2s ease-in-out infinite;
            vertical-align: middle;
        }

        .kasir-skel-btn {
            height: 26px;
            width: 58px;
            border-radius: 6px;
        }

        @keyframes kasir-shimmer {
            0% { background-position: 200% 0; }
            100% { background-position: -200% 0; }
        }

        /* Modern Clean Action Buttons (replacing legacy action_button template) */
        .kasir-act-btn {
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
            vertical-align: middle;
        }

        .kasir-act-btn i {
            font-size: 0.76rem;
            line-height: 1;
        }

        .kasir-act-print {
            background: #ecfdf5;
            border-color: #a7f3d0;
            color: #047857 !important;
        }

        .kasir-act-print:hover {
            background: #059669;
            border-color: #059669;
            color: #ffffff !important;
        }

        .kasir-act-detail {
            background: #f0f9ff;
            border-color: #bae6fd;
            color: #0369a1 !important;
        }

        .kasir-act-detail:hover {
            background: #0284c7;
            border-color: #0284c7;
            color: #ffffff !important;
        }

        .kasir-act-delete {
            background: #fef2f2;
            border-color: #fecaca;
            color: #b91c1c !important;
        }

        .kasir-act-delete:hover {
            background: #dc2626;
            border-color: #dc2626;
            color: #ffffff !important;
        }

        /* Sortable Tanggal Column */
        .sortable-th {
            cursor: pointer;
            user-select: none;
            transition: background-color 0.15s ease, color 0.15s ease;
        }

        .sortable-th:hover {
            background: #e5f5ee !important;
            color: #065f46 !important;
        }

        .sort-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.25rem;
            margin-left: 0.35rem;
            padding: 0.1rem 0.38rem;
            border-radius: 999px;
            font-size: 0.65rem;
            font-weight: 700;
            background: #d1fae5;
            color: #065f46;
            text-transform: none;
            letter-spacing: 0;
        }

        /* Click-to-copy Nota */
        .nota-copy {
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 0.3rem;
            font-weight: 600;
            color: #1f2937;
            transition: color 0.12s ease;
        }

        .nota-copy:hover {
            color: #059669;
            text-decoration: underline;
        }

        .nota-copy .copy-hint {
            opacity: 0;
            font-size: 0.72rem;
            color: #059669;
            transition: opacity 0.12s ease;
        }

        .nota-copy:hover .copy-hint {
            opacity: 1;
        }

        /* Detail Transaksi Modal Styling */
        .kd-meta-card {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 0.75rem 0.9rem;
            margin-bottom: 0.75rem;
        }

        .kd-meta-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 0.5rem 0.9rem;
        }

        .kd-meta-item .kd-label {
            font-size: 0.68rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #64748b;
            margin-bottom: 0.1rem;
        }

        .kd-meta-item .kd-value {
            font-size: 0.84rem;
            font-weight: 700;
            color: #0f172a;
            word-break: break-word;
            font-variant-numeric: tabular-nums;
        }

        .kd-kpi-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 0.55rem;
            margin-bottom: 0.85rem;
        }

        .kd-kpi-box {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 0.5rem 0.65rem;
            font-variant-numeric: tabular-nums;
        }

        .kd-kpi-box.is-main {
            background: #ecfdf5;
            border-color: #a7f3d0;
        }

        .kd-kpi-label {
            font-size: 0.66rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #64748b;
        }

        .kd-kpi-val {
            font-size: 0.95rem;
            font-weight: 800;
            color: #0f172a;
            margin-top: 0.1rem;
        }

        .kd-kpi-box.is-main .kd-kpi-val {
            color: #047857;
        }

        .kd-table-wrap {
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            overflow: hidden;
            background: #ffffff;
        }

        .kd-table {
            margin: 0 !important;
            font-size: 0.82rem;
            border-collapse: separate;
            border-spacing: 0;
        }

        .kd-table thead th {
            background: #f1f5f9 !important;
            color: #334155;
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.03em;
            padding: 0.5rem 0.6rem !important;
            border-bottom: 1px solid #cbd5e1 !important;
            border-right: 1px solid #e2e8f0;
            white-space: nowrap;
        }

        .kd-table thead th:last-child,
        .kd-table tbody td:last-child {
            border-right: none;
        }

        .kd-table tbody td {
            padding: 0.5rem 0.6rem !important;
            border-bottom: 1px solid #e2e8f0;
            border-right: 1px solid #f1f5f9;
            vertical-align: middle !important;
            font-variant-numeric: tabular-nums;
        }

        .kd-table tbody tr:hover td {
            background: #f0fdf4;
        }

        .kd-copy-btn {
            height: 26px;
            width: 26px;
            padding: 0;
            border-radius: 6px;
            border: 1px solid #cbd5e1;
            background: #f8fafc;
            color: #475569;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            cursor: pointer;
            transition: all 0.15s ease;
        }

        .kd-copy-btn:hover {
            background: #ecfdf5;
            border-color: #059669;
            color: #059669;
        }

        .kd-del-btn {
            height: 28px;
            width: 28px;
            padding: 0;
            border-radius: 6px;
            border: 1px solid #fecaca;
            background: #fef2f2;
            color: #b91c1c;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.15s ease;
        }

        .kd-del-btn:hover {
            background: #dc2626;
            border-color: #dc2626;
            color: #ffffff;
        }

        /* Receipt Preview (Right Column) */
        .kd-receipt-col {
            background: #f8fafc;
            border-left: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 0.9rem;
        }

        .kd-print-btn {
            height: 36px;
            border-radius: 7px;
            font-size: 0.84rem;
            font-weight: 700;
            background: #059669;
            border-color: #059669;
            color: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.45rem;
            transition: background 0.15s ease;
        }

        .kd-print-btn:hover {
            background: #047857;
            border-color: #047857;
            color: #ffffff;
        }

        .kd-receipt-paper {
            background: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            padding: 0.95rem 1rem;
            font-size: 0.8rem;
            color: #1e293b;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.05);
            font-variant-numeric: tabular-nums;
        }

        .kd-receipt-head {
            text-align: center;
            padding-bottom: 0.65rem;
            border-bottom: 1px dashed #cbd5e1;
            margin-bottom: 0.65rem;
        }

        .kd-receipt-head h6 {
            font-size: 0.98rem;
            font-weight: 800;
            margin: 0 0 0.15rem;
            color: #0f172a;
            letter-spacing: 0.02em;
        }

        .kd-receipt-meta {
            padding-bottom: 0.65rem;
            border-bottom: 1px dashed #cbd5e1;
            margin-bottom: 0.65rem;
        }

        .kd-receipt-kv {
            display: flex;
            justify-content: space-between;
            gap: 0.5rem;
            margin-bottom: 0.22rem;
            font-size: 0.78rem;
        }

        .kd-receipt-kv .k {
            color: #64748b;
            flex-shrink: 0;
        }

        .kd-receipt-kv .v {
            color: #0f172a;
            font-weight: 600;
            text-align: right;
        }

        .kd-receipt-items {
            width: 100%;
            font-size: 0.78rem;
            margin-bottom: 0.5rem;
        }

        .kd-receipt-items thead th {
            font-size: 0.68rem;
            text-transform: uppercase;
            color: #64748b;
            font-weight: 700;
            border-bottom: 1px solid #e2e8f0;
            padding: 0.25rem 0.2rem 0.35rem;
        }

        .kd-receipt-items tbody td {
            padding: 0.22rem 0.2rem;
            vertical-align: top;
        }

        .kd-receipt-totals {
            border-top: 1px dashed #cbd5e1;
            padding-top: 0.55rem;
            margin-top: 0.35rem;
        }

        .kd-total-row {
            display: flex;
            justify-content: space-between;
            font-size: 0.8rem;
            padding: 0.18rem 0.35rem;
            border-radius: 5px;
        }

        .kd-total-row.is-grand {
            font-weight: 800;
            font-size: 0.9rem;
            color: #0f172a;
            background: #f1f5f9;
            margin: 0.25rem 0;
            padding: 0.32rem 0.5rem;
        }

        .kd-total-row.is-paid {
            font-weight: 700;
            color: #047857;
            background: #ecfdf5;
            padding: 0.28rem 0.5rem;
            margin-bottom: 0.2rem;
        }

        .kd-total-row.is-change {
            font-weight: 700;
            color: #0369a1;
            background: #f0f9ff;
            padding: 0.28rem 0.5rem;
        }

        @media (max-width: 767.98px) {
            .kd-meta-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .kd-kpi-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .kd-receipt-col { border-left: none; border-top: 1px solid #e2e8f0; margin-top: 0.75rem; }
        }

        /* ============================================================
         * Unified Dropdown Style for #modal-form Select2 (matches .kasir-select)
         * ============================================================ */
        #modal-form .select2-dropdown {
            border: 1px solid #cbd5e1 !important;
            border-radius: 8px !important;
            box-shadow: 0 10px 25px rgba(15, 23, 42, 0.12) !important;
            overflow: hidden !important;
            background: #ffffff !important;
            margin-top: 4px !important;
        }

        #modal-form .select2-dropdown--above {
            margin-top: 0 !important;
            margin-bottom: 4px !important;
        }

        #modal-form .select2-search--dropdown {
            padding: 0.45rem !important;
            border-bottom: 1px solid #e2e8f0 !important;
            background: #ffffff !important;
        }

        #modal-form .select2-search--dropdown .select2-search__field {
            height: 32px !important;
            padding: 0 0.6rem 0 1.85rem !important;
            border: 1px solid #cbd5e1 !important;
            border-radius: 6px !important;
            font-size: 0.8rem !important;
            color: #0f172a !important;
            outline: none !important;
            background-color: #ffffff !important;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='13' height='13' viewBox='0 0 24 24' fill='none' stroke='%2394a3b8' stroke-width='2.5' stroke-linecap='round' stroke-linejoin='round'%3E%3Ccircle cx='11' cy='11' r='8'/%3E%3Cline x1='21' y1='21' x2='16.65' y2='16.65'/%3E%3C/svg%3E") !important;
            background-repeat: no-repeat !important;
            background-position: 0.6rem center !important;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }

        #modal-form .select2-search--dropdown .select2-search__field:focus {
            border-color: #059669 !important;
            box-shadow: 0 0 0 2px rgba(5, 150, 105, 0.12) !important;
        }

        #modal-form .select2-results__options {
            padding: 0.3rem !important;
            max-height: 240px !important;
        }

        #modal-form .select2-results__option {
            padding: 0.45rem 0.65rem !important;
            border-radius: 6px !important;
            font-size: 0.81rem !important;
            color: #1e293b !important;
            margin-bottom: 1px !important;
            line-height: 1.3 !important;
            transition: background-color 0.12s ease, color 0.12s ease;
        }

        #modal-form .select2-results__option--highlighted[aria-selected],
        #modal-form .select2-results__option--highlighted.select2-results__option--selectable {
            background-color: #f1f5f9 !important;
            color: #0f172a !important;
        }

        #modal-form .select2-results__option[aria-selected="true"],
        #modal-form .select2-results__option--selected {
            background-color: #ecfdf5 !important;
            color: #065f46 !important;
            font-weight: 600 !important;
            position: relative !important;
            padding-right: 1.85rem !important;
        }

        #modal-form .select2-results__option[aria-selected="true"]::after,
        #modal-form .select2-results__option--selected::after {
            content: "✓";
            position: absolute;
            right: 0.65rem;
            top: 50%;
            transform: translateY(-50%);
            color: #059669;
            font-weight: 800;
            font-size: 0.82rem;
        }

        #modal-form .select2-results__option--highlighted[aria-selected="true"],
        #modal-form .select2-results__option--highlighted.select2-results__option--selected {
            background-color: #d1fae5 !important;
            color: #065f46 !important;
        }

        /* Compact Filter Drawer */
        .kasir-filter-drawer {
            background: #f8fafc;
            border-bottom: 1px solid #e5e7eb;
            flex: 0 0 auto;
        }

        .kasir-filter-drawer .form-control,
        .kasir-filter-drawer .input-group-text,
        .kasir-filter-drawer .btn {
            height: 38px !important;
            min-height: 38px !important;
            font-size: 0.82rem !important;
            border-radius: 7px !important;
            display: inline-flex;
            align-items: center;
        }

        .kasir-filter-drawer .input-group > .input-group-prepend > .input-group-text {
            border-top-right-radius: 0 !important;
            border-bottom-right-radius: 0 !important;
            padding: 0 0.7rem;
            background: #f1f5f9;
            border-color: #cbd5e1;
            color: #475569;
        }

        .kasir-filter-drawer .input-group > .form-control {
            border-top-left-radius: 0 !important;
            border-bottom-left-radius: 0 !important;
            border-color: #cbd5e1;
        }

        /* Custom Searchable Select (menggantikan Select2 yang kurang rapi) */
        .kasir-select {
            position: relative;
            width: 220px;
            min-width: 190px;
        }

        .kasir-select-trigger {
            width: 100%;
            height: 38px;
            padding: 0 0.7rem;
            background: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.45rem;
            font-size: 0.82rem;
            color: #1e293b;
            cursor: pointer;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }

        .kasir-select-trigger:hover {
            border-color: #94a3b8;
        }

        .kasir-select.open .kasir-select-trigger {
            border-color: #059669;
            box-shadow: 0 0 0 3px rgba(5, 150, 105, 0.12);
        }

        .kasir-select-left {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            min-width: 0;
            flex: 1;
        }

        .kasir-select-left i {
            color: #64748b;
            font-size: 0.78rem;
            flex-shrink: 0;
        }

        .kasir-select-text {
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            text-align: left;
        }

        .kasir-select-text.is-placeholder {
            color: #64748b;
        }

        .kasir-select-actions {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            flex-shrink: 0;
        }

        .kasir-select-clear {
            display: none;
            width: 16px;
            height: 16px;
            border-radius: 50%;
            background: #e2e8f0;
            color: #475569;
            font-size: 0.65rem;
            align-items: center;
            justify-content: center;
            transition: background 0.12s ease;
        }

        .kasir-select-clear:hover {
            background: #cbd5e1;
            color: #0f172a;
        }

        .kasir-select.has-value .kasir-select-clear {
            display: inline-flex;
        }

        .kasir-select-chevron {
            font-size: 0.7rem;
            color: #64748b;
            transition: transform 0.15s ease;
        }

        .kasir-select.open .kasir-select-chevron {
            transform: rotate(180deg);
        }

        .kasir-select-menu {
            position: absolute;
            top: calc(100% + 4px);
            left: 0;
            right: 0;
            z-index: 1050;
            background: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            box-shadow: 0 10px 25px rgba(15, 23, 42, 0.12);
            overflow: hidden;
            display: none;
        }

        .kasir-select.open .kasir-select-menu {
            display: block;
        }

        .kasir-select-search-wrap {
            padding: 0.45rem;
            border-bottom: 1px solid #e2e8f0;
            position: relative;
        }

        .kasir-select-search-wrap i {
            position: absolute;
            left: 0.9rem;
            top: 50%;
            transform: translateY(-50%);
            font-size: 0.74rem;
            color: #94a3b8;
        }

        .kasir-select-search {
            width: 100%;
            height: 30px;
            padding: 0 0.55rem 0 1.65rem;
            border: 1px solid #cbd5e1;
            border-radius: 5px;
            font-size: 0.8rem;
            outline: none;
            transition: border-color 0.15s ease;
        }

        .kasir-select-search:focus {
            border-color: #059669;
        }

        .kasir-select-list {
            max-height: 220px;
            overflow-y: auto;
            padding: 0.25rem;
        }

        .kasir-select-option {
            padding: 0.42rem 0.6rem;
            border-radius: 5px;
            font-size: 0.8rem;
            color: #1e293b;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: space-between;
            transition: background 0.12s ease;
        }

        .kasir-select-option:hover {
            background: #f1f5f9;
        }

        .kasir-select-option.selected {
            background: #ecfdf5;
            color: #065f46;
            font-weight: 600;
        }

        .kasir-select-empty {
            padding: 0.75rem 0.6rem;
            text-align: center;
            font-size: 0.78rem;
            color: #64748b;
        }

        /* Compact Pagination Footer */
        .kasir-footer-bar {
            padding: 0.4rem 0.9rem !important;
            border-top: 1px solid #e5e7eb;
            background: #ffffff;
            font-size: 0.8rem;
        }

        .kasir-footer-bar .pagination {
            margin: 0 !important;
        }

        .kasir-footer-bar .page-link {
            padding: 0.25rem 0.55rem !important;
            font-size: 0.78rem !important;
        }

        @media (max-width: 768px) {
            .modal-dialog {
                max-width: 100%;
                margin: 0;
            }

            .kasir-controls {
                width: 100%;
                flex-wrap: wrap;
            }

            .kasir-search-input {
                flex: 1 1 100%;
                width: 100% !important;
            }

            #custom-filter {
                flex-direction: column;
            }

            #custom-filter .filter-input,
            #custom-filter button {
                width: 100% !important;
            }
        }

        @media (min-width: 769px) {
            .modal-dialog {
                max-width: 90%;
            }
        }

        #daterange[readonly] {
            background-color: white !important;
            cursor: pointer !important;
            color: inherit !important;
        }
    </style>
@endsection

@section('content')
    <div class="pcoded-main-container kasir-fixed-page">
        <div class="pcoded-content pt-1 mt-1">
            @include('components.breadcrumbs')
            <div class="row kasir-shell-row">
                <div class="col-12 kasir-shell-col">
                    <div class="card shadow-sm border-0 m-0 rounded glossy-card bg-light kasir-main-card">
                        {{-- Single Compact Toolbar: Pagination + Total Data + QTY + Nominal | Controls --}}
                        <div class="kasir-toolbar">
                            <div class="kasir-summary-hero" title="Navigasi halaman & ringkasan sesuai filter aktif">
                                <ul class="pagination kasir-top-pagination" id="pagination-js-top"></ul>
                                <span class="kasir-stat-pill stat-data" title="Total Transaksi Aktif (Terjual)">
                                    <span class="kasir-stat-label">Trx</span>
                                    <span class="kasir-stat-value" id="summary-total-data">0</span>
                                </span>
                                <span class="kasir-stat-pill stat-cancel" title="Total Transaksi Dihapus / Cancel">
                                    <span class="kasir-stat-label">Cancel</span>
                                    <span class="kasir-stat-value" id="summary-total-cancel">0</span>
                                </span>
                                <span class="kasir-stat-pill stat-qty" title="Total QTY">
                                    <span class="kasir-stat-label">Qty</span>
                                    <span class="kasir-stat-value" id="summary-total-qty">0</span>
                                </span>
                                <span class="kasir-stat-pill stat-nominal" title="Total Nominal">
                                    <span class="kasir-stat-label">Nominal</span>
                                    <span class="kasir-stat-value" id="summary-total-nominal">Rp 0</span>
                                </span>
                            </div>

                            <div class="kasir-controls">
                                <select name="limitPage" id="limitPage" class="form-control kasir-limit-select"
                                    title="Jumlah data per halaman">
                                    <option value="10" selected>10</option>
                                    <option value="15">15</option>
                                    <option value="20">20</option>
                                    <option value="30">30</option>
                                    <option value="50">50</option>
                                    <option value="100">100</option>
                                    <option value="150">150</option>
                                    <option value="200">200</option>
                                </select>
                                <input class="tb-search form-control kasir-search-input" type="search" name="search"
                                    placeholder="Cari Nota / Member / Barang / Kasir" aria-label="search">
                                <button
                                    class="btn-dynamic btn btn-outline-secondary d-inline-flex align-items-center justify-content-center"
                                    type="button" data-toggle="collapse" data-target="#filter-collapse"
                                    aria-expanded="false" aria-controls="filter-collapse"
                                    data-container="body" data-placement="top" title="Filter Tanggal & Kasir"
                                    style="width: 36px; padding: 0;">
                                    <i class="fa fa-filter"></i>
                                </button>
                                <button type="button" class="kasir-focus-btn" id="btn-kasir-focus"
                                    onclick="toggleKasirFocus()"
                                    title="Sembunyikan Header, Navbar, Breadcrumb, dan Footer (Esc untuk keluar)">
                                    <i class="fa fa-expand" id="kasir-focus-icon"></i>
                                    <span id="kasir-focus-text">Fokus</span>
                                </button>
                                @if (hasAnyPermission(['POST /transaksi-barang/kasir/post']))
                                    <button type="button"
                                        class="btn btn-outline-primary d-inline-flex align-items-center justify-content-center font-weight-bold"
                                        id="btn-add-data" onclick="openAddModal()" data-container="body"
                                        data-toggle="tooltip" data-placement="top"
                                        title="Tambah Data {{ $menu[0] }}"
                                        style="white-space: nowrap; gap: 0.35rem; padding: 0 0.75rem;">
                                        <i class="fa fa-circle-plus"></i>
                                        <span class="d-none d-sm-inline">Tambah</span>
                                    </button>
                                @endif
                            </div>
                        </div>

                        {{-- Compact Collapsible Filter Drawer --}}
                        <div class="collapse kasir-filter-drawer" id="filter-collapse">
                            <form id="custom-filter" class="px-3 py-2">
                                <div class="d-flex flex-column flex-md-row justify-content-md-end align-items-md-center"
                                    style="gap: 0.6rem;">
                                    <div class="kasir-select filter-input" id="kasir-user-select">
                                        <input type="hidden" id="filter_created_by" name="created_by" value="">
                                        <button type="button" class="kasir-select-trigger" id="kasir-user-trigger"
                                            aria-haspopup="listbox" aria-expanded="false">
                                            <span class="kasir-select-left">
                                                <i class="fa fa-user"></i>
                                                <span class="kasir-select-text is-placeholder" id="kasir-user-label">Semua Pembuat / Kasir</span>
                                            </span>
                                            <span class="kasir-select-actions">
                                                <span class="kasir-select-clear" id="kasir-user-clear" title="Hapus pilihan">
                                                    <i class="fa fa-times"></i>
                                                </span>
                                                <i class="fa fa-chevron-down kasir-select-chevron"></i>
                                            </span>
                                        </button>
                                        <div class="kasir-select-menu" id="kasir-user-menu">
                                            <div class="kasir-select-search-wrap">
                                                <i class="fa fa-search"></i>
                                                <input type="text" class="kasir-select-search" id="kasir-user-search"
                                                    placeholder="Cari nama kasir..." autocomplete="off">
                                            </div>
                                            <div class="kasir-select-list" id="kasir-user-list" role="listbox"></div>
                                        </div>
                                    </div>
                                    <div class="input-group input-group-sm filter-input" style="max-width: 260px;">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text">
                                                <i class="fa fa-calendar"></i>
                                            </span>
                                        </div>
                                        <input class="form-control" type="text" id="daterange" name="daterange"
                                            placeholder="Pilih rentang tanggal">
                                    </div>
                                    <div class="d-flex justify-content-end" style="gap: 0.45rem;">
                                        <button class="btn btn-sm btn-info" id="tb-filter" type="submit">
                                            <i class="fa fa-magnifying-glass mr-1"></i>Cari
                                        </button>
                                        <button type="button" class="btn btn-sm btn-secondary" id="tb-reset">
                                            <i class="fa fa-rotate mr-1"></i>Reset
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>

                        {{-- Table Body Area --}}
                        <div id="listData" class="w-100"></div>

                        {{-- Compact Pagination Footer --}}
                        <div id="paginateData"
                            class="kasir-footer-bar d-flex flex-column flex-md-row justify-content-between align-items-center">
                            <div class="text-center text-md-start mb-1 mb-md-0 text-muted">
                                Menampilkan <strong class="text-dark" id="countPage">0</strong> dari <strong
                                    class="text-dark" id="totalPage">0</strong> data
                                <span class="d-none d-lg-inline ml-2 text-muted" style="font-size: 0.72rem;">
                                    &bull; Klik kolom <strong>Tanggal</strong> untuk ubah urutan &bull; Klik <strong>Nota</strong> untuk salin
                                </span>
                            </div>
                            <nav class="text-center text-md-end">
                                <ul class="pagination justify-content-center justify-content-md-end"
                                    id="pagination-js">
                                </ul>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modal-form" tabindex="-1" role="dialog" aria-labelledby="modalLabel"
        aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalLabel">Form Data</h5>
                    <button type="button" class="btn-close reset-all close" data-bs-dismiss="modal"
                        aria-label="Close"><i class="fa fa-xmark"></i></button>
                </div>
                <div class="modal-body card-body" id="modal-data">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" aria-label="Close"><i
                            class="fa fa-times mr-1"></i>Tutup</button>
                    <button type="submit" class="btn btn-success" id="submit-button" form="form-data">Simpan</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade kasirDetailModal" id="kasirDetailModal" tabindex="-1" role="dialog"
        aria-labelledby="kasirDetailModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Detail Transaksi</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body" id="kasir-detail-body">
                    <div class="text-center py-5">
                        <div class="spinner-border text-primary" role="status"></div>
                        <p class="mt-3">Memuat data...</p>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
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
@endsection

@section('js')
    <script>
        let title = 'Transaksi Kasir';
        let scannedBarang = null;
        let defaultLimitPage = 10;
        let currentPage = 1;
        let totalPage = 1;
        let defaultAscending = 1;
        let defaultSearch = '';
        let customFilter = {};
        let selectOptions = [{
                id: '#member_id',
                isFilter: {
                    toko_id: {{ auth()->user()->toko_id }},
                },
                isUrl: '{{ route('master.member') }}',
                placeholder: 'Pilih Member',
                isModal: '#modal-form',
            },
            {
                id: '#karyawan_id',
                isFilter: {
                    toko_id: {{ auth()->user()->toko_id }},
                },
                isUrl: '{{ route('master.karyawan') }}',
                placeholder: 'Pilih Karyawan (Wajib)',
                isModal: '#modal-form',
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
        const notyf = new Notyf({
            duration: 3000,
            position: {
                x: 'center',
                y: 'top',
            }
        });
        const user_id_toko = '{{ auth()->user()->toko_id }}';

        let initialModalFormHTML;

        let kasirSelectSearchTimer = null;
        let kasirSelectLoadedOnce = false;

        function resetKasirUserSelect() {
            $('#filter_created_by').val('');
            $('#kasir-user-label').text('Semua Pembuat / Kasir').addClass('is-placeholder');
            $('#kasir-user-select').removeClass('has-value open');
            $('#kasir-user-trigger').attr('aria-expanded', 'false');
            $('#kasir-user-search').val('');
            $('#kasir-user-list .kasir-select-option').removeClass('selected');
        }

        async function fetchKasirUsers(search = '') {
            const listEl = $('#kasir-user-list');
            listEl.html('<div class="kasir-select-empty"><i class="fa fa-spinner fa-spin mr-1"></i>Memuat...</div>');

            try {
                const resp = await renderAPI('GET', '{{ route('tb.kasir.users') }}', {
                    toko_id: {{ auth()->user()->toko_id }},
                    search: search,
                    limit: 50,
                    page: 1,
                });

                const items = Array.isArray(resp?.data?.data) ? resp.data.data : [];
                const currentVal = $('#filter_created_by').val();

                if (items.length === 0) {
                    listEl.html('<div class="kasir-select-empty">Kasir tidak ditemukan</div>');
                    return;
                }

                let html = `
                    <div class="kasir-select-option ${currentVal === '' ? 'selected' : ''}" data-value="" data-label="Semua Pembuat / Kasir">
                        <span>Semua Pembuat / Kasir</span>
                        ${currentVal === '' ? '<i class="fa fa-check"></i>' : ''}
                    </div>`;

                items.forEach(item => {
                    const isSelected = String(currentVal) === String(item.id);
                    const safeVal = $('<div>').text(item.id).html();
                    const safeLabel = $('<div>').text(item.text).html();
                    html += `
                        <div class="kasir-select-option ${isSelected ? 'selected' : ''}" data-value="${safeVal}" data-label="${safeLabel}">
                            <span>${safeLabel}</span>
                            ${isSelected ? '<i class="fa fa-check"></i>' : ''}
                        </div>`;
                });

                listEl.html(html);
                kasirSelectLoadedOnce = true;
            } catch (e) {
                listEl.html('<div class="kasir-select-empty text-danger">Gagal memuat data</div>');
            }
        }

        function initKasirUserSelect() {
            const root = $('#kasir-user-select');
            const trigger = $('#kasir-user-trigger');
            const searchInput = $('#kasir-user-search');
            const listEl = $('#kasir-user-list');

            trigger.on('click', function(e) {
                if ($(e.target).closest('#kasir-user-clear').length) return;
                const willOpen = !root.hasClass('open');
                root.toggleClass('open', willOpen);
                trigger.attr('aria-expanded', willOpen ? 'true' : 'false');
                if (willOpen) {
                    if (!kasirSelectLoadedOnce) {
                        fetchKasirUsers('');
                    }
                    setTimeout(() => searchInput.trigger('focus'), 30);
                }
            });

            $('#kasir-user-clear').on('click', function(e) {
                e.stopPropagation();
                resetKasirUserSelect();
            });

            searchInput.on('input', function() {
                const q = $(this).val().trim();
                clearTimeout(kasirSelectSearchTimer);
                kasirSelectSearchTimer = setTimeout(() => fetchKasirUsers(q), 250);
            });

            listEl.on('click', '.kasir-select-option', function() {
                const val = $(this).attr('data-value') || '';
                const label = $(this).attr('data-label') || 'Semua Pembuat / Kasir';
                $('#filter_created_by').val(val);
                const labelEl = $('#kasir-user-label').text(label);
                if (val) {
                    labelEl.removeClass('is-placeholder');
                    root.addClass('has-value');
                } else {
                    labelEl.addClass('is-placeholder');
                    root.removeClass('has-value');
                }
                root.removeClass('open');
                trigger.attr('aria-expanded', 'false');
                listEl.find('.kasir-select-option').removeClass('selected').find('i.fa-check').remove();
                $(this).addClass('selected').append('<i class="fa fa-check"></i>');
            });

            $(document).on('click', function(e) {
                if (!$(e.target).closest('#kasir-user-select').length && root.hasClass('open')) {
                    root.removeClass('open');
                    trigger.attr('aria-expanded', 'false');
                }
            });

            $(document).on('keydown', function(e) {
                if (e.key === 'Escape' && root.hasClass('open')) {
                    root.removeClass('open');
                    trigger.attr('aria-expanded', 'false');
                }
            });
        }

        $(document).ready(function() {
            initialModalFormHTML = $('#modal-form').html();
            initKasirUserSelect();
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

        function toggleKasirFocus() {
            const isActive = document.body.classList.toggle('kasir-focus-mode');
            const btn = $('#btn-kasir-focus');
            const icon = $('#kasir-focus-icon');
            const text = $('#kasir-focus-text');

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

        function toggleTanggalSort() {
            defaultAscending = defaultAscending === 1 ? 0 : 1;
            currentPage = 1;
            getListData(defaultLimitPage, currentPage, defaultAscending, defaultSearch, customFilter);
        }

        function copyNota(nota) {
            if (!nota || nota === '-') return;
            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(nota).then(() => {
                    notyf.success(`Nota disalin: ${nota}`);
                }).catch(() => {
                    fallbackCopyNota(nota);
                });
            } else {
                fallbackCopyNota(nota);
            }
        }

        function fallbackCopyNota(nota) {
            const el = document.createElement('textarea');
            el.value = nota;
            document.body.appendChild(el);
            el.select();
            document.execCommand('copy');
            document.body.removeChild(el);
            notyf.success(`Nota disalin: ${nota}`);
        }

        $(document).on('keydown', function(e) {
            if (e.key === 'Escape' && document.body.classList.contains('kasir-focus-mode') && !$('.modal.show').length && !$('#kasir-user-select').hasClass('open')) {
                toggleKasirFocus();
            }
        });

        function selectFormat(isParameter, isPlaceholder, isDisabled = true) {
            if (!$(isParameter).find('option[value=""]').length) {
                $(isParameter).prepend('<option value=""></option>');
            }

            $(isParameter).select2({
                dropdownParent: $('#modal-form'),
                disabled: isDisabled,
                dropdownAutoWidth: true,
                width: '100%',
                placeholder: isPlaceholder,
                allowClear: true,
            });
        }

        function renderSkeletonTable(rowCount = 10) {
            const count = Math.min(Math.max(parseInt(rowCount, 10) || 10, 5), 15);
            const isRoleAdmin = {{ auth()->user()->role_id }} == 1;
            const tokoTh = isRoleAdmin ? `<th scope="col" style="width:7%">Toko</th>` : '';
            const tokoTd = isRoleAdmin ? `<td><span class="kasir-skel" style="width:38px;"></span></td>` : '';

            let rows = '';
            for (let i = 0; i < count; i++) {
                rows += `
                    <tr>
                        <td class="text-center"><span class="kasir-skel" style="width:18px;"></span></td>
                        ${tokoTd}
                        <td><span class="kasir-skel" style="width:120px;"></span></td>
                        <td><span class="kasir-skel" style="width:90px;"></span></td>
                        <td><span class="kasir-skel" style="width:145px;"></span></td>
                        <td><span class="kasir-skel" style="width:85px;"></span></td>
                        <td class="text-center"><span class="kasir-skel" style="width:26px;"></span></td>
                        <td class="text-right"><span class="kasir-skel" style="width:76px;"></span></td>
                        <td class="text-center">
                            <div class="d-flex justify-content-center align-items-center" style="gap: 0.35rem;">
                                <span class="kasir-skel kasir-skel-btn"></span>
                                <span class="kasir-skel kasir-skel-btn"></span>
                                <span class="kasir-skel kasir-skel-btn"></span>
                            </div>
                        </td>
                    </tr>`;
            }

            return `
                <table class="table kasir-table w-100">
                    <thead>
                        <tr>
                            <th scope="col" class="text-center" style="width:4%">No</th>
                            ${tokoTh}
                            <th scope="col" style="width:16%">Tanggal</th>
                            <th scope="col" style="width:13%">Informasi</th>
                            <th scope="col" style="width:18%">Nota</th>
                            <th scope="col" style="width:12%">Member</th>
                            <th scope="col" class="text-center" style="width:5%">Qty</th>
                            <th scope="col" class="text-right" style="width:10%">Nominal</th>
                            <th scope="col" class="text-center" style="width:20%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>${rows}</tbody>
                </table>`;
        }

        async function getListData(limit = 10, page = 1, ascending = 1, search = '', customFilter = {}) {
            $('#listData').html(renderSkeletonTable(limit));

            let filterParams = {
                ...customFilter
            };
            let getDataRest = await renderAPI(
                'GET',
                '{{ route('tb.kasir.get') }}', {
                    page: page,
                    limit: limit,
                    ascending: ascending,
                    search: search,
                    toko_id: {{ auth()->user()->toko_id }},
                    role_id: {{ auth()->user()->role_id }},
                    ...filterParams
                }
            ).then(function(response) {
                return response;
            }).catch(function(error) {
                let resp = error.response;
                return resp;
            });

            if (getDataRest && getDataRest.status == 200 && Array.isArray(getDataRest.data.data.item)) {
                let handleDataArray = await Promise.all(
                    getDataRest.data.data.item.map(async item => await handleData(item))
                );
                await setListData(handleDataArray, getDataRest.data.pagination, getDataRest.data.data.total);
                if (getDataRest.data.data.item.length == 0) {
                    $('#summary-total-data').text('0');
                    $('#summary-total-cancel').text('0');
                    $('#summary-total-qty').text('0');
                    $('#summary-total-nominal').text('Rp 0');
                    $('#pagination-js-top').empty();
                    $('#listData').html(`
                        <div class="text-center py-5 text-muted" role="alert">
                            <i class="fa fa-inbox fa-2x mb-2 d-block opacity-50"></i>
                            Tidak ada Transaksi.
                        </div>
                    `);
                }
            } else {
                $('#summary-total-data').text('0');
                $('#summary-total-cancel').text('0');
                $('#summary-total-qty').text('0');
                $('#summary-total-nominal').text('Rp 0');
                $('#pagination-js-top').empty();
                $('#listData').html(`
                    <div class="text-center py-5 text-muted" role="alert">
                        <i class="fa fa-inbox fa-2x mb-2 d-block opacity-50"></i>
                        Data tidak tersedia untuk ditampilkan.
                    </div>
                `);
                $('#countPage').text("0 - 0");
                $('#totalPage').text("0");
                $('#totalData').text(getDataRest?.data?.total ?? 0);
            }
        }

        async function handleData(data) {
            let detail_button = `
        <button type="button" class="kasir-act-btn kasir-act-detail" data-toggle="modal" data-target=".kasirDetailModal"
            onclick="openDetailKasir('${data.id}')" title="Lihat Detail ${data.nota}">
            <i class="fa fa-book"></i>
            <span>Detail</span>
        </button>`;

            let print_button = `
        <button type="button" class="kasir-act-btn kasir-act-print"
            onclick="cetakStruk('${data.id}')" title="Cetak Struk ${data.nota}">
            <i class="fa fa-print"></i>
            <span>Cetak</span>
        </button>`;

            let delete_button = '';
            if (hasPermission('DELETE /transaksi-barang/kasir/delete')) {
                delete_button = `
        <button type="button" class="kasir-act-btn kasir-act-delete"
            data-container="body" data-toggle="tooltip" data-placement="top"
            onclick="deleteData('${encodeURIComponent(JSON.stringify(data))}')"
            title="Hapus ${title}: ${data.nota}"
            data-id='${data.id}'
            data-name='${data.nota}'>
            <i class="fa fa-trash"></i>
            <span>Hapus</span>
        </button>`;
            }
            let infoText = 'Kasir:';
            let infoUser = `${data.kasir || data.created_by || '-'}`;
            let infoTime = `${data.created_at || '-'}`;

            const info = `
    <div>
        <small class="text-muted">${infoText}</small>
        <small class="text-bold">${infoUser}</small>
    </div>`;

            let tokoBody = '';
            if ({{ auth()->user()->role_id }} == 1) {
                tokoBody = `<td class="text-wrap align-top">${data?.toko ?? '-'}</td>`;
            }

            return {
                id: data?.id ?? '-',
                nota: data?.nota ?? '-',
                member: data?.member ?? '-',
                tanggal: data?.tanggal ?? '-',
                qty: data?.qty ?? '-',
                nominal: data?.nominal ?? '-',
                created_by: data?.kasir ?? data?.created_by ?? '-',
                is_deleted: Boolean(data?.is_deleted),
                deleted_at: data?.deleted_at ?? null,
                detail_button,
                delete_button,
                print_button,
                tokoBody,
                info
            };
        }

        async function setListData(dataList, pagination, total) {
            totalPage = pagination.total_pages;
            currentPage = pagination.current_page;
            let display_from = ((defaultLimitPage * (currentPage - 1)) + 1);
            let display_to = Math.min(display_from + dataList.length - 1, pagination.total);

            // Update prominent Trx (aktif), Cancel (terhapus), QTY & Nominal di toolbar atas
            $('#summary-total-data').text(total?.trx ?? 0);
            $('#summary-total-cancel').text(total?.cancel ?? 0);
            $('#summary-total-qty').text(total?.qty ?? 0);
            $('#summary-total-nominal').text(total?.nominal ?? 'Rp 0');

            let isRoleAdmin = {{ auth()->user()->role_id }} == 1;
            let tokoHeader = isRoleAdmin
                ? `<th scope="col" style="width:7%">Toko</th>`
                : '';

            let isAsc = defaultAscending === 1;
            let sortIcon = isAsc ? 'fa-arrow-up' : 'fa-arrow-down';
            let sortLabel = isAsc ? 'Terlama' : 'Terbaru';

            let getDataTable = `
                <table class="table table-hover kasir-table w-100">
                    <thead>
                        <tr>
                            <th scope="col" class="text-center" style="width:4%">No</th>
                            ${tokoHeader}
                            <th scope="col" class="sortable-th" style="width:16%"
                                onclick="toggleTanggalSort()"
                                title="Klik untuk urutkan ${isAsc ? 'Terbaru (DESC)' : 'Terlama (ASC)'}">
                                Tanggal
                                <span class="sort-badge">
                                    <i class="fa ${sortIcon}"></i> ${sortLabel}
                                </span>
                            </th>
                            <th scope="col" style="width:13%">Informasi</th>
                            <th scope="col" style="width:18%">Nota</th>
                            <th scope="col" style="width:12%">Member</th>
                            <th scope="col" class="text-center" style="width:5%">Qty</th>
                            <th scope="col" class="text-right" style="width:10%">Nominal</th>
                            <th scope="col" class="text-center" style="width:20%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>`;

            dataList.forEach((element, index) => {
                const number = display_from + index;
                const hasButtons = element.detail_button || element.print_button || element.delete_button;
                const safeNota = String(element.nota || '').replace(/'/g, "\\'");
                const rowClass = element.is_deleted ? 'kasir-row-deleted' : '';
                const deletedTooltip = element.deleted_at ? `Dihapus pada ${element.deleted_at}` : 'Transaksi sudah dihapus';
                const actionHTML = element.is_deleted
                    ? `<span class="kasir-badge-deleted" data-toggle="tooltip" data-placement="top" title="${deletedTooltip}">
                            <i class="fa fa-ban"></i>
                            <span>Transaksi Dihapus</span>
                       </span>`
                    : `<div class="d-flex justify-content-center align-items-center flex-nowrap" style="gap: 0.35rem;">
                        ${hasButtons
                            ? `${element.print_button || ''}${element.detail_button || ''}${element.delete_button || ''}`
                            : `<i class="text-muted">Tidak ada aksi</i>`
                        }
                       </div>`;

                getDataTable += `
                    <tr class="${rowClass}">
                        <td class="text-center text-muted">${number}</td>
                        ${element.tokoBody}
                        <td class="text-nowrap">${element.tanggal}</td>
                        <td class="text-truncate" style="max-width: 140px;" title="${element.created_by}">${element.info}</td>
                        <td class="text-nowrap">
                            <span class="nota-copy" onclick="copyNota('${safeNota}')" title="Klik untuk salin nota">
                                ${element.nota}
                                <i class="fa fa-copy copy-hint"></i>
                            </span>
                        </td>
                        <td class="text-truncate" style="max-width: 150px;" title="${element.member}">${element.member}</td>
                        <td class="text-center font-weight-bold">${element.qty}</td>
                        <td class="text-right font-weight-bold text-nowrap">${element.nominal}</td>
                        <td class="text-center">${actionHTML}</td>
                    </tr>
                `;
            });

            getDataTable += `
                    </tbody>
                </table>`;

            $('#listData').html(getDataTable);
            $('#totalPage').text(pagination.total);
            $('#countPage').text(`${display_from} - ${display_to}`);
            $('[data-toggle="tooltip"]').tooltip();
            renderPagination();
            syncTopPagination();
        }

        function syncTopPagination() {
            const topEl = $('#pagination-js-top');
            if (!totalPage || totalPage <= 1) {
                topEl.html(`<span class="kasir-page-indicator">${currentPage || 1} / ${totalPage || 1}</span>`);
                return;
            }

            const prevDisabled = currentPage <= 1 ? 'disabled style="opacity:.45;pointer-events:none;"' : '';
            const nextDisabled = currentPage >= totalPage ? 'disabled style="opacity:.45;pointer-events:none;"' : '';

            topEl.html(`
                <button type="button" class="paginate-btn btn btn-sm btn-outline-primary" data-page="${currentPage - 1}" title="Halaman Sebelumnya" ${prevDisabled}>
                    <i class="fa fa-chevron-left"></i>
                </button>
                <span class="kasir-page-indicator" title="Halaman ${currentPage} dari ${totalPage}">${currentPage} / ${totalPage}</span>
                <button type="button" class="paginate-btn btn btn-sm btn-outline-primary" data-page="${currentPage + 1}" title="Halaman Berikutnya" ${nextDisabled}>
                    <i class="fa fa-chevron-right"></i>
                </button>
            `);

            topEl.off('click', '.paginate-btn').on('click', '.paginate-btn', async function() {
                const newPage = parseInt($(this).data('page'), 10);
                if (!isNaN(newPage) && newPage >= 1 && newPage <= totalPage && newPage !== currentPage) {
                    currentPage = newPage;
                    await getListData(defaultLimitPage, currentPage, defaultAscending, defaultSearch, customFilter);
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
                        '{{ route('tb.kasir.delete') }}', {
                            public_id: data.id,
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

        async function deleteDetailData(encodedData) {
            let data = JSON.parse(decodeURIComponent(encodedData));

            // Proteksi agar input PIN/Alasan di dalam SweetAlert tidak bentrok dengan modal Bootstrap
            if ($.fn.modal) {
                $.fn.modal.Constructor.prototype._enforceFocus = function() {};
            }
            $(document).off('focusin.modal');

            swal({
                title: `Hapus Item Transaksi`,
                focusConfirm: false,
                closeOnClickOutside: false, // Menghindari modal tertutup mendadak saat kursor bergerak
                allowOutsideClick: false,
                html: `
            <p class="font-weight-bold">Produk <span class="text-danger">${data.nama_barang}</span> pada nota ${data.nota} akan dihapus!</p>
            <p><small class="text-muted">Seluruh stok pecahan batch produk ini pada nota tersebut akan di-rollback.</small></p>
        `,
                type: "warning",
                showCancelButton: true,
                confirmButtonText: "Ya, Hapus Item",
                cancelButtonText: "Batal",
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                reverseButtons: true,
                confirmButtonClass: "btn btn-danger",
                cancelButtonClass: "btn btn-secondary",
                onOpen: function() {
                    setTimeout(() => {
                        const pinInput = document.getElementById('input-pin');
                        if (pinInput) pinInput.focus();
                    }, 200);
                }
            }).then(async (result) => {
                if (result === false || (result && result.dismiss === 'cancel')) {
                    return;
                }

                // 1. Hit API Backend untuk hapus detail item
                let postDataRest = await renderAPI(
                    'DELETE',
                    '{{ route('tb.kasir.deleteDetail') }}', {
                        transaksi_kasir_detail_id: data.id,
                        deleted_by: {{ auth()->user()->id }},
                        toko_id: {{ auth()->user()->toko_id }},
                    }
                ).then(response => response).catch(error => error.response);

                swal.close();

                if (postDataRest.status == 200) {
                    // Tampilkan notifikasi sukses
                    notificationAlert('success', 'Pemberitahuan', postDataRest.data.message);

                    // 2. Refresh list data tabel utama (layer paling belakang)
                    getListData(defaultLimitPage, currentPage, defaultAscending, defaultSearch,
                        customFilter);

                    try {
                        // 3. AMBIL DATA TERBARU via fungsi reusable API tanpa memicu spinner utama openDetailKasir
                        const updatedResult = await fetchDetailKasir(data.parent_id);

                        if (updatedResult && updatedResult.kasir) {
                            const ksr = updatedResult.kasir;
                            const detail = updatedResult.detail_kasir;
                            const grouped = updatedResult.grouped_details;

                            // 4. LANGSUNG RENDER ULANG isian body modal dengan data yang baru
                            $('#kasir-detail-body').html(generateKasirDetailHTML(ksr, detail, grouped));

                            // 5. Pasang ulang listener tombol QR Code
                            initCopyQrButtons();
                        } else {
                            // Jika setelah dihapus data kasir/nota ikut hilang (karena item terakhir)
                            $('#kasir-detail-body').html(
                                `<p class="text-danger text-center">Data tidak ditemukan atau nota telah dihapus.</p>`
                            );
                        }
                    } catch (err) {
                        $('#kasir-detail-body').html(
                            `<p class="text-danger text-center">Gagal memperbarui data modal.</p>`);
                    }

                } else {
                    notificationAlert('error', 'Gagal', postDataRest.data?.message ||
                        'Terjadi kesalahan sistem.');
                }
            }).catch(swal.noop);
        }

        function initCopyQrButtons() {
            document.querySelectorAll('.copy-btn').forEach(function(button) {
                button.addEventListener('click', function() {
                    const targetId = this.getAttribute('data-target');
                    const textToCopy = document.getElementById(targetId)?.innerText;

                    if (!textToCopy) return;

                    navigator.clipboard.writeText(textToCopy).then(function() {
                        notyf.success('QR Code berhasil disalin');
                    }).catch(function(err) {
                        notyf.error('Gagal menyalin QR Code');
                    });
                });
            });
        }

        async function openDetailKasir(id) {
            // Tampilkan loading spinner terlebih dahulu
            $('#kasir-detail-body').html(`
        <div class="text-center py-5">
            <div class="spinner-border text-primary" role="status"></div>
            <p class="mt-3">Memuat data...</p>
        </div>
    `);

            try {
                // REUSABLE CALL: Memanggil fungsi pemisah data API
                const result = await fetchDetailKasir(id);

                if (result && result.kasir) {
                    const ksr = result.kasir;
                    const detail = result.detail_kasir;
                    const grouped = result.grouped_details;

                    // Render HTML utama modal detail
                    $('#kasir-detail-body').html(generateKasirDetailHTML(ksr, detail, grouped));

                    // Re-bind event listener untuk tombol salin QR Code
                    initCopyQrButtons();
                } else {
                    $('#kasir-detail-body').html(`<p class="text-danger text-center">Data tidak ditemukan.</p>`);
                }
            } catch (err) {
                $('#kasir-detail-body').html(`<p class="text-danger text-center">Gagal mengambil data.</p>`);
            }
        }

        async function fetchDetailKasir(id) {
            try {
                let res = await renderAPI(
                    'GET',
                    '{{ route('tb.kasir.detail') }}', {
                        id: id
                    }
                );
                return res?.data?.data ?? null;
            } catch (err) {
                console.error("Error fetching detail kasir:", err);
                throw err; // Lempar error agar bisa ditangkap oleh fungsi yang memanggilnya
            }
        }

        function generateKasirDetailHTML(ksr, detail_kasir, grouped_details) {
            return `
        <div class="row">
            ${generateKasirLeftColumn(ksr, detail_kasir)}
            ${generateKasirRightColumn(ksr, grouped_details)}
        </div>
    `;
        }

        function generateKasirLeftColumn(ksr, detail_kasir) {
            const noNota = ksr.nota ?? '-';
            const tanggal = ksr.tanggal ?? '-';
            const kasirNama = ksr.kasir_nama ?? ksr.karyawan?.nama ?? ksr.users?.nama ?? '-';
            const totalItem = ksr.total_qty ?? 0;
            const totalNilai = ksr.total_nominal ?? 0;
            const totalDiskon = ksr.total_diskon ?? 0;
            const jmlBayar = ksr.total_bayar ?? 0;
            const kembalian = ksr.total_kembalian ?? 0;

            let html = `
    <div class="col-md-7 mb-3 mb-md-0 pr-md-3">
        <div class="kd-meta-card">
            <div class="kd-meta-grid">
                <div class="kd-meta-item">
                    <div class="kd-label">No Nota</div>
                    <div class="kd-value">${noNota}</div>
                </div>
                <div class="kd-meta-item">
                    <div class="kd-label">Tanggal Transaksi</div>
                    <div class="kd-value">${tanggal}</div>
                </div>
                <div class="kd-meta-item">
                    <div class="kd-label">Kasir</div>
                    <div class="kd-value">${kasirNama}</div>
                </div>
            </div>
        </div>

        <div class="kd-kpi-grid">
            <div class="kd-kpi-box">
                <div class="kd-kpi-label">Total Qty</div>
                <div class="kd-kpi-val">${totalItem} pcs</div>
            </div>
            <div class="kd-kpi-box is-main">
                <div class="kd-kpi-label">Nominal</div>
                <div class="kd-kpi-val">${totalNilai}</div>
            </div>
            <div class="kd-kpi-box">
                <div class="kd-kpi-label">Potongan</div>
                <div class="kd-kpi-val">${totalDiskon}</div>
            </div>
            <div class="kd-kpi-box">
                <div class="kd-kpi-label">Bayar / Kembali</div>
                <div class="kd-kpi-val" style="font-size: 0.84rem;">${jmlBayar}<div class="text-muted font-weight-normal" style="font-size: 0.72rem;">Kembali: ${kembalian}</div></div>
            </div>
        </div>

        <div class="kd-table-wrap">
            <div class="table-responsive table-scroll-wrapper m-0">
                <table class="table table-hover kd-table w-100">
                    <thead>
                        <tr>
                            <th class="text-center" style="width: 44px;">No</th>
                            <th>Nama Barang</th>
                            <th class="text-center" style="width: 60px;">Qty</th>
                            <th class="text-right" style="width: 110px;">Harga</th>
                            <th class="text-right" style="width: 115px;">Total</th>
                            <th class="text-center" style="width: 56px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
    `;

            detail_kasir.forEach((dtks, idx) => {
                const namaBarang = dtks.barang?.nama_barang ?? 'Produk';
                const params = encodeURIComponent(JSON.stringify({
                    parent_id: ksr.public_id,
                    id: dtks.id,
                    nama_barang: namaBarang,
                    nota: noNota
                }));

                html += `
            <tr>
                <td class="text-center text-muted">${idx + 1}</td>
                <td style="max-width: 280px;">
                    <div class="d-flex justify-content-between align-items-center" style="gap: 0.45rem;">
                        <div style="min-width: 0; overflow: hidden; text-overflow: ellipsis; white-space: normal; line-height: 1.3;" title="${dtks.text ?? '-'}">
                            ${dtks.text ?? '-'}
                        </div>
                        <span id="qr-text-${dtks.id}" class="d-none">${dtks.text ?? '-'}</span>
                        <button type="button"
                                class="kd-copy-btn copy-btn"
                                data-target="copy-qrcode-${dtks.id}"
                                title="Salin QR Code">
                            <i class="fa fa-copy" style="font-size: 0.72rem;"></i>
                        </button>
                    </div>
                </td>
                <td class="text-center font-weight-bold">${dtks.qty ?? 0}</td>
                <td class="text-right text-nowrap">${dtks.harga ?? 0}</td>
                <td class="text-right font-weight-bold text-nowrap">${dtks.subtotal ?? 0}</td>
                <td class="text-center">
                    <button type="button" class="kd-del-btn"
                            onclick="deleteDetailData('${params}')"
                            title="Hapus Produk Ini">
                        <i class="fa fa-trash" style="font-size: 0.74rem;"></i>
                    </button>
                </td>
            </tr>
        `;
            });

            html += `
                    </tbody>
                </table>
            </div>
        </div>
    </div>`;

            return html;
        }

        function generateKasirRightColumn(ksr, grouped_details) {
            const noNota = ksr.nota ?? '-';
            const tanggal = ksr.tanggal ?? '-';
            const kasirNama = ksr.kasir_nama ?? ksr.karyawan?.nama ?? ksr.users?.nama ?? '-';
            const memberNama = ksr.member ?? '-';
            const memberAlamat = ksr.alamat_member;
            const tokoNama = ksr.toko?.nama ?? '-';
            const tokoAlamat = ksr.toko?.alamat ?? '-';

            const totalNilai = ksr.total_nominal ?? 0;
            const totalDiskon = ksr.total_diskon ?? 0;
            const total = ksr.total ?? 0;
            const jmlBayar = ksr.total_bayar ?? 0;
            const kembalian = ksr.total_kembalian ?? 0;

            let html = `
    <div class="col-md-5 kd-receipt-col">
        <button class="btn kd-print-btn mb-3 w-100" onclick="cetakStruk('${ksr.public_id}')">
            <i class="fa fa-print"></i>Cetak Struk
        </button>

        <div class="kd-receipt-paper">
            <div class="kd-receipt-head">
                <h6>${tokoNama}</h6>
                <div class="text-muted" style="font-size: 0.75rem;">${tokoAlamat}</div>
            </div>

            <div class="kd-receipt-meta">
                <div class="kd-receipt-kv"><span class="k">No Nota</span><span class="v">${noNota}</span></div>
                <div class="kd-receipt-kv"><span class="k">Tanggal</span><span class="v">${tanggal}</span></div>
                <div class="kd-receipt-kv"><span class="k">Member</span><span class="v">${memberNama}</span></div>
                ${(memberAlamat && memberAlamat !== '-') ? `<div class="kd-receipt-kv"><span class="k">Alamat</span><span class="v">${memberAlamat}</span></div>` : ''}
                <div class="kd-receipt-kv"><span class="k">Kasir</span><span class="v">${kasirNama}</span></div>
            </div>

            <table class="kd-receipt-items">
                <thead>
                    <tr>
                        <th style="width: 24px;">No</th>
                        <th>Barang</th>
                        <th class="text-right" style="width: 72px;">Diskon</th>
                        <th class="text-right" style="width: 86px;">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
    `;

            grouped_details.forEach((item, idx) => {
                html += `
                    <tr>
                        <td class="text-muted">${idx + 1}.</td>
                        <td colspan="3" class="font-weight-bold text-dark pt-2">${item.nama_barang}</td>
                    </tr>
                    <tr>
                        <td></td>
                        <td class="text-muted">${item.qty} pcs @ ${item.harga}</td>
                        <td class="text-right text-muted">${item.diskon}</td>
                        <td class="text-right font-weight-bold">${item.total_harga}</td>
                    </tr>
                `;
            });

            html += `
                </tbody>
            </table>

            <div class="kd-receipt-totals">
                <div class="kd-total-row"><span>Total Harga</span><span>${totalNilai}</span></div>
                <div class="kd-total-row text-muted"><span>Total Diskon</span><span>${totalDiskon}</span></div>
                <div class="kd-total-row is-grand"><span>Total</span><span>${total}</span></div>
                <div class="kd-total-row is-paid"><span>Dibayar</span><span>${jmlBayar}</span></div>
                <div class="kd-total-row is-change"><span>Kembalian</span><span>${kembalian}</span></div>
            </div>

            <div class="text-center text-muted mt-3 pt-2" style="border-top: 1px dashed #cbd5e1; font-size: 0.74rem;">
                Terima Kasih
            </div>
        </div>
    </div>`;

            return html;
        }

        async function pengembalianData(id, encodedBarang, jumlahItem, idKasir) {
            const barang = decodeURIComponent(encodedBarang);

            swal({
                title: `Pengembalian Barang`,
                text: `${barang}`,
                type: "warning",
                showCancelButton: true,
                confirmButtonText: "Ya, Konfirmasi!",
                cancelButtonText: "Tidak, Batal!",
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                reverseButtons: true,
                confirmButtonClass: "btn btn-danger",
                cancelButtonClass: "btn btn-secondary",
            }).then(async (result) => {
                let postDataRest = await renderAPI(
                    'DELETE',
                    `/s}`, {
                        id: id,
                        id_toko: {{ auth()->user()->toko_id }}
                    }
                ).then(function(response) {
                    return response;
                }).catch(function(error) {
                    return error.response;
                });

                if (postDataRest.status == 200) {
                    notificationAlert('success', 'Pemberitahuan', postDataRest.data.message);

                    if (jumlahItem <= 1) {
                        setTimeout(() => window.location.reload(), 1000);
                    } else {
                        setTimeout(() => openDetailKasir(idKasir), 1000);
                    }
                }

            }).catch(swal.noop);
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
                    startDate = startDate.startOf('day').format('YYYY-MM-DD HH:mm:ss');
                    endDate = endDate.endOf('day').format('YYYY-MM-DD HH:mm:ss');
                }

                customFilter = {
                    'start_date': $("#daterange").val() != '' ? startDate : '',
                    'end_date': $("#daterange").val() != '' ? endDate : '',
                    'created_by': $("#filter_created_by").val() || ''
                };

                defaultSearch = $('.tb-search').val();
                defaultLimitPage = $("#limitPage").val();
                currentPage = 1;

                await getListData(defaultLimitPage, currentPage, defaultAscending, defaultSearch,
                    customFilter);
            });

            document.getElementById('tb-reset').addEventListener('click', async function() {
                $('#daterange').val('');
                resetKasirUserSelect();
                customFilter = {};
                defaultSearch = $('.tb-search').val();
                defaultLimitPage = $("#limitPage").val();
                currentPage = 1;
                await getListData(defaultLimitPage, currentPage, defaultAscending, defaultSearch,
                    customFilter);
            });
        }

        async function cetakStruk(kasir_id) {
            try {
                const url = `{{ route('tb.kasir.print') }}`;

                const res = await renderAPI('GET', url, {
                    id: kasir_id
                });

                const data = res?.data?.data;
                if (!data || !data.detail) {
                    notificationAlert('warning', 'Info', 'Data tidak ditemukan untuk dicetak.');
                    return;
                }

                /* ===============================
                 * DETAIL BARANG
                 * =============================== */
                const detailRows = data.detail.map(d => `
            <tr>
                <td colspan="4" class="align-top text-left">${d.nama_barang}</td>
            </tr>
            <tr>
                <td colspan="2" class="align-top text-left">
                    ${d.qty} x ${d.harga}
                </td>
                <td colspan="2" class="align-top text-right">
                    ${d.total_harga}
                </td>
            </tr>
        `).join("");

                const hr = `<hr style="border:none;border-top:1px dashed #000;margin:6px 0;">`;

                const svg = `
        <svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" fill="black" viewBox="0 0 24 24">
            <path d="M2 1h1.219l3.564 14.257A3 3 0 1 0 11 20h4a3 3 0 1 0 3-3H8.78l-.5-2H18c2 0 3-3 3-6s-2-4-4-4H5.78L5.16 2.515A2 2 0 0 0 3.22 1H2z"/>
        </svg>`;

                // Cek alamat member dari data API
                const alamatMember = data.nota.alamat_member;
                const showAlamat = alamatMember && alamatMember !== '-' && alamatMember !== null;

                const printContent = `
        <div style="font-family: monospace; width:300px;">
            <div style="display:flex;justify-content:center;align-items:center;gap:6px;">
                ${svg}
                <div style="text-align:center;">
                    <div style="font-size:16px;font-weight:bold;">${data.toko.nama}</div>
                    <div style="font-size:12px;">${data.toko.alamat}</div>
                </div>
                ${svg}
            </div>

            ${hr}

            <table style="width:100%;font-size:12px;">
                <tr><td>No Nota</td><td>:</td><td class="text-right">${data.nota.no_nota}</td></tr>
                <tr><td>Tanggal</td><td>:</td><td class="text-right">${data.nota.tanggal}</td></tr>
                <tr><td>Member</td><td>:</td><td class="text-right">${data.nota.member}</td></tr>

                ${showAlamat ? `
                        <tr><td>Alamat</td><td>:</td><td class="text-right">${alamatMember}</td></tr>
                        ` : ''}

                <tr><td>Kasir</td><td>:</td><td class="text-right">${data.nota.kasir}</td></tr>
            </table>

            ${hr}

            <table style="width:100%;font-size:13px;">
                ${detailRows}
            </table>

            ${hr}

            <table style="width:100%;font-size:13px;">
                <tr><td>Total</td><td>:</td><td class="text-right">${data.total.total_harga}</td></tr>
                <tr><td>Potongan</td><td>:</td><td class="text-right">${data.total.total_potongan}</td></tr>
                <tr style="font-weight:bold;">
                    <td>Total Bayar</td><td>:</td>
                    <td class="text-right">${data.total.total_bayar}</td>
                </tr>
                <tr><td>Dibayar</td><td>:</td><td class="text-right">${data.total.dibayar}</td></tr>
                <tr><td>Kembali</td><td>:</td><td class="text-right">${data.total.kembalian}</td></tr>

                ${
                    data.total.sisa_pembayaran !== 'Rp 0'
                        ? `<tr><td>Sisa</td><td>:</td><td class="text-right">${data.total.sisa_pembayaran}</td></tr>`
                        : ''
                }
            </table>

            ${hr}
            <p style="text-align:center;">${data.footer}</p>
        </div>
        `;

                const w = window.open("", "_blank", "width=400,height=600");

                if (!w) {
                    notificationAlert('warning', 'Info', 'Pop-up diblokir oleh browser. Harap izinkan pop-up.');
                    return;
                }

                w.document.write(`
            <html>
            <head>
                <title>Print Struk</title>
                <style>
                    body { font-family: monospace; padding:10px; }
                    table { width:100%; border-collapse:collapse; }
                    td { padding:3px 0; }
                    .text-right { text-align:right; }
                </style>
            </head>
            <body>
                ${printContent}
            </body>
            </html>
        `);

                w.document.close();

                // Delay dilakukan di sini (luar dokumen popup)
                setTimeout(() => {
                    w.focus();
                    w.print();
                    w.close();
                }, 500); // Jeda 500ms agar window sempat selesai merender HTML sebelum print dipanggil

            } catch (err) {
                console.error(err);
                notificationAlert('error', 'Error', 'Gagal mencetak struk.');
            }
        }

        function openAddModal() {
            renderModalForm('add');

            $('#submit-button')
                .removeClass('btn-primary btn-info d-none')
                .addClass('btn-success')
                .attr("type", "submit")
                .attr("form", "form-data")
                .prop('disabled', false)
                .html('<i class="fa fa-save mr-1"></i>Simpan')
                .off("click");

            addRowItem();

            $('#modal-form').modal('show');
            setTimeout(() => {
                $('#member_id').val('guest').trigger('change');
            }, 100);
            toggleMemberSelect();
        }

        function addRowItem() {
            $(document).off("keydown", "#scan_batch_input");
            $(document).off("change", "#select_batch_manual");
            $(document).off("click", ".remove-item");
            const debouncedQtyValidation = debounce(function() {
                validateQtyInput(this);
            }, 600);

            let allowSubmit = false;

            $('#submit-button').on('click', function() {
                allowSubmit = true;
            });

            $('#form-data').on('submit', function(e) {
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
                toggleMemberSelect();
            });

            $(document).on("change", "#select_batch_manual", async function() {
                let batchId = $(this).val();
                if (!batchId) return;

                await handleRow(batchId);

                $(this).val("").trigger("change.select2");
                toggleMemberSelect();
            });

            $(document).on("keydown", "#form-data", function(e) {
                if (e.key === "Enter" && e.target.id !== "scan_batch_input") {
                    e.preventDefault();
                }
            });

            $(document).on('input', '.qty_send', function() {
                debouncedQtyValidation.call(this);
                hitungSubtotal();
            });

            $(document).on('blur', '.qty_send', function() {
                validateQtyInput(this);
                hitungSubtotal();
            });

            $(document).on('change', '.qty_send', function() {
                validateQtyInput(this);
                hitungSubtotal();
            });

            $(document).on('change', '.harga_select', function() {
                hitungTotalRow($(this).closest('tr'));
            });

            $(document).on('click', '.remove-item', function() {
                $(this).closest('tr').remove();
                updateNomorUrut();

                if ($("#tableItems tbody tr").length === 0) {
                    showEmptyMessage();
                }
                toggleMemberSelect();
                hitungSubtotal();
            });

            $(document).on('input', '#total_bayar', function() {
                hitungKembalian();
            });
        }

        function debounce(fn, delay = 500) {
            let timer;
            return function(...args) {
                clearTimeout(timer);
                timer = setTimeout(() => fn.apply(this, args), delay);
            };
        }

        function validateQtyInput(input) {
            const $input = $(input);

            let max = parseInt(
                $input.data("max") ?? $input.attr("max"),
                10
            );

            let val = parseInt($input.val(), 10);

            if (isNaN(max)) {
                console.warn("MAX QTY TIDAK VALID", input);
                return;
            }

            if (isNaN(val) || val < 1) {
                $input.val(1);
            } else if (val > max) {
                $input.val(max);
                showScanInfo(`⚠️ Maksimal qty ${max}`, "text-warning");
            }

            hitungTotalRow($input.closest('tr'));
        }

        async function handleRow(search) {
            if ($('#member_id').val() == null) {
                showScanInfo("❌ Silahkan Pilih Member", "text-danger");
                return;
            }
            try {
                let res = await renderAPI("GET", '{{ route('sb.batch.getHargaJual') }}', {
                    search: search,
                    toko_id: {{ auth()->user()->toko_id }},
                    member_id: $('#member_id').val()
                });

                if (!res.data || !res.data.data) {
                    showScanInfo("❌ Batch tidak ditemukan", "text-danger");
                    return;
                }

                let data = res.data.data;
                let maxQty = parseInt(data.qty);

                let existingRow = $(`#tableItems tbody tr`)
                    .filter(function() {
                        return $(this).find(".stock_batch_id").val() == data.id;
                    });

                if (existingRow.length) {
                    let qtyInput = existingRow.find(".qty_send");
                    let currentQty = parseInt(qtyInput.val());

                    if (currentQty >= maxQty) {
                        showScanInfo(`⚠️ Qty sudah maksimal (${maxQty})`, "text-warning");
                        return;
                    }

                    qtyInput.val(currentQty + 1);

                    // 🔥 INI YANG KEMARIN KURANG
                    hitungTotalRow(existingRow);

                    showScanInfo(`✅ Qty ditambah (${currentQty + 1}/${maxQty})`, "text-success");
                    return;
                }

                if (maxQty <= 0) {
                    showScanInfo("⚠️ Stok sudah habis", "text-warning");
                    return;
                }

                addRow(data, maxQty);
            } catch {
                showScanInfo("⚠️ Error mencari batch", "text-warning");
            }
        }

        function addRow(data, maxQty) {
            const tbody = $("#tableItems tbody");

            let existingRow = tbody.find("tr").filter(function() {
                return $(this).find(".stock_batch_id").val() == data.id;
            });

            if (existingRow.length) {
                const qtyInput = existingRow.find(".qty_send");
                let currentQty = parseInt(qtyInput.val(), 10) || 0;

                if (currentQty >= maxQty) {
                    showScanInfo(`⚠️ Qty sudah maksimal (${maxQty})`, "text-warning");
                    qtyInput.val(maxQty);
                    return;
                }

                qtyInput.val(currentQty + 1);
                hitungTotalRow(existingRow);
                showScanInfo(
                    `✅ Qty ditambah (${currentQty + 1}/${maxQty})`,
                    "text-success"
                );
                return;
            }

            if (maxQty <= 0) {
                showScanInfo("⚠️ Stok sudah habis", "text-warning");
                return;
            }

            tbody.find(".empty-row").remove();

            let hargaOptions = data.is_member_price.map(h =>
                `<option value="${h.id}">${h.text}</option>`
            ).join('');

            let row = `
                <tr class="glossy-tr" data-id="${data.id}">
                    <input type="hidden" class="stock_batch_id" value="${data.id}">
                    <td class="text-center no-urut"></td>
                    <td>${data.text}</td>
                    <td class="text-center">
                        <button type="button" class="btn btn-danger btn-sm remove-item">
                            <i class="fa fa-trash-alt"></i>
                        </button>
                    </td>
                    <td width="90">
                        <input
                            type="number"
                            class="form-control qty_send"
                            min="1"
                            max="${maxQty}"
                            data-max="${maxQty}"
                            value="1"
                        >
                    </td>
                    <td width="160">
                        <select class="form-control harga_select">
                            ${hargaOptions}
                        </select>
                    </td>
                    <td class="text-right total_harga">
                        ${data.format_harga}
                    </td>
                </tr>
            `;

            tbody.append(row);

            const newRow = tbody.find("tr").last();
            hitungTotalRow(newRow);
            updateNomorUrut();

            showScanInfo("✅ Item ditambahkan", "text-success");
        }

        function hitungTotalRow(row) {
            const qty = parseInt(row.find('.qty_send').val(), 10) || 0;
            const harga = parseInt(
                row.find('.harga_select option:selected').val(),
                10
            ) || 0;

            const total = qty * harga;

            row.find('.total_harga').text(formatRupiah(total));
            hitungSubtotal();
        }

        function updateNomorUrut() {
            $("#tableItems tbody tr").each(function(i) {
                $(this).find('.no-urut').text(i + 1);
            });
        }

        async function renderModalForm(mode = 'add', encodedData = '') {
            let data = {};

            if (encodedData && typeof encodedData === 'string' && encodedData.trim() !== '') {
                try {
                    data = JSON.parse(decodeURIComponent(encodedData));
                } catch (err) {
                    notificationAlert('error', 'Error', 'Terjadi kesalahan saat membaca data enkripsi.');
                }
            }

            const modalTitle = mode === 'edit' ?
                `<i class="fa fa-edit mr-1"></i>Edit ${title}` :
                `<i class="fa fa-circle-plus mr-1"></i>Form ${title}`;

            $('#modalLabel').html(modalTitle);

            const tdClass = 'text-wrap align-middle';
            const formContent = `
            <form id="form-data">
                <style>
                    #form-data .kf-panel {
                        background: #f8fafc;
                        border: 1px solid #e2e8f0;
                        border-radius: 10px;
                        padding: 0.9rem 1rem 0.25rem;
                        margin-bottom: 0.9rem;
                    }
                    #form-data label {
                        font-size: 0.76rem;
                        font-weight: 700;
                        color: #334155;
                        margin-bottom: 0.3rem;
                        display: inline-flex;
                        align-items: center;
                        gap: 0.3rem;
                    }
                    #form-data label i {
                        color: #059669;
                        font-size: 0.76rem;
                    }
                    #form-data .form-control {
                        height: 38px !important;
                        border: 1px solid #cbd5e1 !important;
                        border-radius: 7px !important;
                        font-size: 0.85rem !important;
                        color: #0f172a;
                        background-color: #ffffff;
                        transition: border-color 0.15s ease, box-shadow 0.15s ease;
                    }
                    #form-data .form-control:focus {
                        border-color: #059669 !important;
                        box-shadow: 0 0 0 3px rgba(5, 150, 105, 0.12) !important;
                    }
                    /* Polish Select2 inside modal so height, border, arrow & clear button align perfectly */
                    #form-data .select2-container {
                        width: 100% !important;
                        max-width: 100%;
                    }
                    #form-data .select2-container--default .select2-selection--single {
                        height: 38px !important;
                        border: 1px solid #cbd5e1 !important;
                        border-radius: 7px !important;
                        background-color: #ffffff !important;
                        display: flex !important;
                        align-items: center !important;
                        transition: border-color 0.15s ease, box-shadow 0.15s ease;
                    }
                    #form-data .select2-container--default.select2-container--open .select2-selection--single,
                    #form-data .select2-container--default.select2-container--focus .select2-selection--single {
                        border-color: #059669 !important;
                        box-shadow: 0 0 0 3px rgba(5, 150, 105, 0.12) !important;
                    }
                    #form-data .select2-container--default .select2-selection--single .select2-selection__rendered {
                        line-height: 36px !important;
                        padding-left: 0.7rem !important;
                        padding-right: 2.6rem !important;
                        font-size: 0.85rem !important;
                        color: #0f172a !important;
                        width: 100%;
                    }
                    #form-data .select2-container--default .select2-selection--single .select2-selection__placeholder {
                        color: #64748b !important;
                    }
                    #form-data .select2-container--default .select2-selection--single .select2-selection__arrow {
                        height: 36px !important;
                        top: 1px !important;
                        right: 6px !important;
                    }
                    #form-data .select2-container--default .select2-selection--single .select2-selection__clear {
                        position: absolute;
                        right: 26px;
                        top: 50%;
                        transform: translateY(-50%);
                        height: 18px;
                        width: 18px;
                        border-radius: 50%;
                        background: #e2e8f0;
                        color: #475569;
                        font-size: 13px;
                        line-height: 16px;
                        text-align: center;
                        margin: 0 !important;
                        float: none !important;
                    }
                    #form-data .select2-container--default .select2-selection--single .select2-selection__clear:hover {
                        background: #cbd5e1;
                        color: #0f172a;
                    }
                    #form-data .kf-or-pill {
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
                        margin-top: 1.5rem;
                    }
                    #form-data .kf-table-card {
                        border: 1px solid #cbd5e1;
                        border-radius: 10px;
                        overflow: hidden;
                        background: #ffffff;
                    }
                    #tableItems {
                        min-width: 820px;
                        margin: 0 !important;
                        font-size: 0.84rem;
                        border-collapse: separate;
                        border-spacing: 0;
                    }
                    #tableItems thead th {
                        background: #f1f5f9 !important;
                        color: #334155;
                        font-size: 0.73rem;
                        font-weight: 700;
                        text-transform: uppercase;
                        letter-spacing: 0.03em;
                        padding: 0.55rem 0.65rem !important;
                        border-bottom: 1px solid #cbd5e1 !important;
                        border-right: 1px solid #e2e8f0;
                        white-space: nowrap;
                    }
                    #tableItems thead th:last-child,
                    #tableItems tbody td:last-child {
                        border-right: none;
                    }
                    #tableItems tbody td {
                        padding: 0.5rem 0.65rem !important;
                        border-bottom: 1px solid #e2e8f0;
                        border-right: 1px solid #f1f5f9;
                        vertical-align: middle !important;
                        font-variant-numeric: tabular-nums;
                    }
                    #tableItems tfoot td {
                        padding: 0.5rem 0.75rem !important;
                        background: #f8fafc;
                        border-top: 1px solid #e2e8f0;
                        vertical-align: middle !important;
                        font-variant-numeric: tabular-nums;
                    }
                    #tableItems #total_harga {
                        font-size: 1.05rem;
                        color: #059669;
                    }
                    #tableItems #kembalian {
                        font-size: 0.98rem;
                        color: #0f172a;
                    }
                    #tableItems .kf-bayar-group .input-group-text {
                        height: 36px;
                        background: #ecfdf5;
                        border: 1px solid #cbd5e1;
                        border-right: none;
                        color: #047857;
                        font-weight: 700;
                        font-size: 0.82rem;
                        border-top-left-radius: 7px;
                        border-bottom-left-radius: 7px;
                    }
                    #tableItems #total_bayar {
                        height: 36px !important;
                        text-align: right;
                        font-weight: 700;
                        font-size: 0.95rem !important;
                        border-top-left-radius: 0 !important;
                        border-bottom-left-radius: 0 !important;
                    }
                    #btnAddItem { white-space: nowrap; height: 38px; line-height: 1; }
                    @media (max-width: 576px) {
                        #tableItems { min-width: 720px; }
                        #form-data .kf-or-pill { margin-top: 0; margin-bottom: 0.5rem; }
                    }
                </style>

                <div class="kf-panel">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group mb-2">
                                <label for="member_id"><i class="fa fa-user"></i>Member <sup class="text-danger">*</sup></label>
                                <select class="form-control" id="member_id" name="member_id">
                                    <option value="guest">Guest</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group mb-2">
                                <label for="karyawan_id"><i class="fa fa-user-tie"></i>Karyawan / Kasir <sup class="text-danger">*</sup></label>
                                <select class="form-control" id="karyawan_id" name="karyawan_id">
                                    @if (!empty($defaultKaryawan))
                                        <option value="{{ $defaultKaryawan->id }}" selected>{{ $defaultKaryawan->nama }}</option>
                                    @endif
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group mb-2">
                                <label for="metode"><i class="fa fa-layer-group"></i>Metode <sup class="text-danger">*</sup></label>
                                <select class="form-control" id="metode" name="metode">
                                    <option value="cash">Tunai</option>
                                    <option value="cashless">Non Tunai</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-5 mt-1">
                            <div class="form-group mb-2">
                                <label for="scan_batch_input"><i class="fa fa-qrcode"></i>QR Code Barang <sup class="text-danger">*</sup></label>
                                <input type="search" class="form-control" id="scan_batch_input" name="scan_batch_input"
                                    placeholder="Scan QR / ketik kode lalu Enter" value="">
                            </div>
                        </div>
                        <div class="col-md-2 d-flex flex-column align-items-center justify-content-start text-center mt-1">
                            <span class="kf-or-pill">Atau</span>
                            <small id="scan-info" class="text-muted mt-1 invisible">placeholder</small>
                        </div>
                        <div class="col-md-5 mt-1">
                            <div class="form-group mb-2">
                                <label for="select_batch_manual"><i class="fa fa-box"></i>Nama Barang</label>
                                <select class="form-control select2 flex-grow-1" id="select_batch_manual" name="select_batch_manual"></select>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="kf-table-card">
                    <div class="table-responsive">
                        <table class="table table-hover m-0" id="tableItems">
                            <thead>
                                <tr>
                                    <th class="${tdClass} text-center" style="width:5%">No</th>
                                    <th class="${tdClass}" style="width:39%">Item</th>
                                    <th class="${tdClass} text-center" style="width:8%">Aksi</th>
                                    <th class="${tdClass} text-center" style="width:12%">Qty</th>
                                    <th class="${tdClass} text-right" style="width:16%">Harga</th>
                                    <th class="${tdClass} text-right" style="width:20%">Total Harga</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="empty-row">
                                    <td class="${tdClass} text-center py-4 text-muted" colspan="6">
                                        <i class="fa fa-basket-shopping fa-lg d-block mb-1 text-secondary"></i>
                                        Silahkan tambahkan item melalui scan QR atau pilih nama barang.
                                    </td>
                                </tr>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="5" class="text-right font-weight-bold text-secondary">SubTotal</td>
                                    <td id="total_harga" class="text-right font-weight-bold">Rp 0</td>
                                </tr>
                                <tr>
                                    <td colspan="4" class="text-left text-muted" style="font-size: 0.78rem;">
                                        <sup class="text-danger mr-1">**</sup>Pastikan kembali data yang akan disimpan dengan benar.
                                    </td>
                                    <td class="text-right font-weight-bold text-secondary">Total Bayar</td>
                                    <td>
                                        <div class="input-group input-group-sm kf-bayar-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">Rp</span>
                                            </div>
                                            <input type="number" id="total_bayar" class="form-control" inputmode="numeric" value="0" placeholder="0">
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td colspan="5" class="text-right font-weight-bold text-secondary">Kembalian</td>
                                    <td id="kembalian" class="text-right font-weight-bold">Rp 0</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </form>`;

            $('#modal-data').html(formContent);

            await selectData(selectOptions);

            @if (!empty($defaultKaryawan))
                if ($('#karyawan_id option[value="{{ $defaultKaryawan->id }}"]').length === 0) {
                    const defOpt = new Option(@json($defaultKaryawan->nama), {{ $defaultKaryawan->id }}, true, true);
                    $('#karyawan_id').append(defOpt).trigger('change');
                } else {
                    $('#karyawan_id').val({{ $defaultKaryawan->id }}).trigger('change');
                }
            @endif
        }

        function showEmptyMessage() {
            $("#tableItems tbody").html(`
            <tr class="empty-row">
                <td colspan="6" class="text-center py-4 text-muted">
                    <i class="fa fa-basket-shopping fa-lg d-block mb-1 text-secondary"></i>
                    Silahkan tambahkan item melalui scan QR atau pilih nama barang.
                </td>
            </tr>
            `);
        }

        function hitungSubtotal() {
            let subtotal = 0;

            $('#tableItems tbody tr').each(function() {
                if ($(this).hasClass('empty-row')) return;

                const totalText = $(this).find('.total_harga').text();
                const total = parseInt(totalText.replace(/\D/g, ''), 10) || 0;
                subtotal += total;
            });

            $('#total_harga').text(formatRupiah(subtotal));

            setDefaultTotalBayar(subtotal);
            hitungKembalian();
        }

        function setDefaultTotalBayar(subtotal) {
            const inputBayar = $('#total_bayar');

            inputBayar.val(subtotal);
        }

        function hitungKembalian() {
            const subtotal = parseInt($('#total_harga').text().replace(/\D/g, ''), 10) || 0;
            const bayar = parseInt($('#total_bayar').val(), 10) || 0;

            const kembalian = bayar - subtotal;

            $('#kembalian').text(
                formatRupiah(kembalian > 0 ? kembalian : 0)
            );
        }

        function toggleMemberSelect() {
            const hasItem =
                $("#tableItems tbody tr")
                .not(".empty-row")
                .length > 0;

            $("#member_id").prop("disabled", hasItem);
        }

        function submitForm() {
            $(document).off("click", "#submit-button").on("click", "#submit-button", async function(e) {
                e.preventDefault();

                const $submitButton = $("#submit-button");
                const originalHTML = $submitButton.html();
                let isSuccess = false;

                $submitButton.prop("disabled", true)
                    .html(`<i class="fas fa-spinner fa-spin"></i> Menyimpan...`);

                loadingPage(true);

                try {
                    let totalQty = 0;
                    let totalNominal = 0;

                    let details = [];

                    $("#tableItems tbody tr").each(function() {
                        const row = $(this);

                        if (row.hasClass("empty-row")) return;

                        const qty = parseInt(row.find(".qty_send").val()) || 0;
                        const harga = parseFloat(
                            row.find(".harga_select option:selected").val()
                        ) || 0;

                        const nominal = qty * harga;

                        totalQty += qty;
                        totalNominal += nominal;

                        details.push({
                            barang_id: row.data("id"),
                            qty: qty,
                            nominal: harga,
                        });
                    });

                    if (details.length === 0) {
                        notificationAlert("warning", "Peringatan", "Item belum ditambahkan");
                        return;
                    }

                    const karyawanId = $("#karyawan_id").val();
                    if (!karyawanId) {
                        notificationAlert("warning", "Peringatan", "Karyawan / Kasir wajib dipilih");
                        return;
                    }

                    const totalBayar = parseFloat($("#total_bayar").val()) || 0;

                    const formData = {
                        toko_id: {{ auth()->user()->toko_id }},
                        created_by: {{ auth()->user()->id }},
                        karyawan_id: karyawanId,
                        member_id: $("#member_id").val(),
                        metode: $("#metode").val(),
                        total_qty: totalQty,
                        total_nominal: totalNominal,
                        total_bayar: totalBayar,
                        details: details
                    };

                    const postData = await renderAPI("POST", '{{ route('tb.kasir.post') }}', formData);

                    loadingPage(false);

                    if (postData.status >= 200 && postData.status < 300) {
                        isSuccess = true;

                        const kasirPublicId = postData.data?.data?.public_id;

                        notificationAlert(
                            "success",
                            "Berhasil",
                            postData.data.message || "Transaksi berhasil"
                        );

                        if (kasirPublicId) {
                            $submitButton
                                .removeClass("btn-success")
                                .addClass("btn-info")
                                .prop("disabled", false)
                                .attr("type", "button") // 🔥 INI PENTING
                                .removeAttr("form") // 🔥 ini juga
                                .html('<i class="fa fa-print mr-1"></i> Cetak Struk')
                                .off("click")
                                .on("click", function(e) {
                                    e.preventDefault();
                                    e.stopImmediatePropagation();
                                    cetakStruk(`${kasirPublicId}`);
                                });
                        }

                        setTimeout(async () => {
                            await getListData(
                                defaultLimitPage,
                                currentPage,
                                defaultAscending,
                                defaultSearch,
                                customFilter
                            );
                        }, 500);
                    } else {
                        notificationAlert("info", "Pemberitahuan", postData.data.message ||
                            "Terjadi kesalahan");
                    }

                } catch (error) {
                    loadingPage(false);
                    const resp = error.response?.data || {};
                    notificationAlert("error", "Kesalahan", resp.message || "Terjadi kesalahan");
                } finally {
                    if (!isSuccess) {
                        $submitButton
                            .prop("disabled", false)
                            .html(originalHTML);
                    }
                }
            });
        }

        async function initPageLoad() {
            await Promise.all([
                getListData(defaultLimitPage, currentPage, defaultAscending, defaultSearch, customFilter),
                searchList(),
                filterList(),
                selectData(selectOptions),
                submitForm()
            ]);
        }
    </script>
@endsection
