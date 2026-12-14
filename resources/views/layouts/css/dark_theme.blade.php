<style id="gss-dark-theme">
    /* ==========================================================================
       GLOBAL DARK THEME (html.gss-dark) - Dimuat setelah semua @yield('css')
       ========================================================================== */
    html.gss-dark,
    html.gss-dark body {
        background-color: #0b131e !important;
        color: #e2e8f0 !important;
    }

    html.gss-dark .pcoded-main-container,
    html.gss-dark .pcoded-content,
    html.gss-dark .main-body,
    html.gss-dark .page-wrapper,
    html.gss-dark .content {
        background-color: #0b131e !important;
        color: #e2e8f0 !important;
    }

    /* Breadcrumbs & Page Header */
    html.gss-dark .page-header,
    html.gss-dark .page-block,
    html.gss-dark .breadcrumb {
        background-color: transparent !important;
        background: transparent !important;
        color: #cbd5e1 !important;
    }

    html.gss-dark .breadcrumb-item,
    html.gss-dark .breadcrumb-item a,
    html.gss-dark .breadcrumb-item.active {
        color: #cbd5e1 !important;
    }

    html.gss-dark .breadcrumb-item + .breadcrumb-item::before {
        color: #64748b !important;
    }

    /* Navbar Horizontal */
    html.gss-dark .pcoded-navbar.theme-horizontal {
        background: #0f1b29 !important;
        border-bottom: 1px solid #1e293b !important;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.4) !important;
    }

    html.gss-dark .pcoded-navbar.theme-horizontal .pcoded-inner-navbar > li > a,
    html.gss-dark .pcoded-navbar.theme-horizontal .pcoded-inner-navbar > li > a .pcoded-mtext {
        color: #cbd5e1 !important;
    }

    html.gss-dark .pcoded-navbar.theme-horizontal .pcoded-inner-navbar > li.active > a,
    html.gss-dark .pcoded-navbar.theme-horizontal .pcoded-inner-navbar > li:hover > a {
        color: #2ecd7b !important;
    }

    html.gss-dark .pcoded-navbar.theme-horizontal .pcoded-submenu {
        background: #111f2e !important;
        border: 1px solid #1e293b !important;
        box-shadow: 0 12px 28px rgba(0, 0, 0, 0.55) !important;
    }

    html.gss-dark .pcoded-navbar.theme-horizontal .pcoded-submenu li > a {
        color: #cbd5e1 !important;
    }

    html.gss-dark .pcoded-navbar.theme-horizontal .pcoded-submenu > li:not(.font-weight-bold) > a:hover {
        background: #172a3e !important;
        color: #2ecd7b !important;
        box-shadow: none !important;
    }

    /* Cards, Containers & Dashboard .glass */
    html.gss-dark .card,
    html.gss-dark .glossy-card {
        background-color: #111b27 !important;
        background: #111b27 !important;
        border-color: #1e293b !important;
        color: #e2e8f0 !important;
    }

    html.gss-dark .glass:not(.bg-primary) {
        background: #162231 !important;
        background-color: #162231 !important;
        border-color: #243244 !important;
        color: #e2e8f0 !important;
    }

    html.gss-dark .glass.bg-primary {
        background: linear-gradient(135deg, #0b3d2e 0%, #0f5a40 100%) !important;
        border-color: #2ecd7b !important;
    }

    html.gss-dark .card-header,
    html.gss-dark .card-footer {
        background-color: #162231 !important;
        border-color: #1e293b !important;
        color: #f1f5f9 !important;
    }

    html.gss-dark .card-body {
        background-color: transparent !important;
        color: #e2e8f0 !important;
    }

    html.gss-dark .bg-white {
        background-color: #111b27 !important;
        color: #e2e8f0 !important;
    }

    html.gss-dark .bg-light {
        background-color: #162231 !important;
        color: #e2e8f0 !important;
    }

    html.gss-dark .border,
    html.gss-dark .border-top,
    html.gss-dark .border-bottom {
        border-color: #243244 !important;
    }

    html.gss-dark .text-dark {
        color: #f1f5f9 !important;
    }

    html.gss-dark .text-muted {
        color: #94a3b8 !important;
    }

    html.gss-dark h1, html.gss-dark h2, html.gss-dark h3,
    html.gss-dark h4, html.gss-dark h5, html.gss-dark h6,
    html.gss-dark label,
    html.gss-dark .page-header-title h5 {
        color: #e2e8f0 !important;
    }

    html.gss-dark .btn-light {
        background-color: #1e293b !important;
        border-color: #334155 !important;
        color: #e2e8f0 !important;
    }

    html.gss-dark .list-group-item {
        background-color: #111b27 !important;
        border-color: #243244 !important;
        color: #e2e8f0 !important;
    }

    /* Tables */
    html.gss-dark .table-scroll-wrapper {
        border-color: #243244 !important;
    }

    html.gss-dark .table {
        color: #e2e8f0 !important;
        background-color: #111b27 !important;
    }

    html.gss-dark .table thead th,
    html.gss-dark .table .thead-light th,
    html.gss-dark .tb-head th {
        background-color: #162231 !important;
        color: #e2e8f0 !important;
        border-color: #243244 !important;
    }

    html.gss-dark .table td,
    html.gss-dark .table th {
        border-color: #243244 !important;
        color: #e2e8f0 !important;
    }

    html.gss-dark .table-striped tbody tr:nth-of-type(odd) {
        background-color: rgba(255, 255, 255, 0.03) !important;
    }

    html.gss-dark .table-hover tbody tr:hover {
        background-color: rgba(46, 205, 123, 0.08) !important;
    }

    html.gss-dark .table tbody tr[style*="background-color: #ffffff"],
    html.gss-dark .table tbody tr[style*="background-color:#ffffff"] {
        background-color: #111b27 !important;
    }

    /* Forms, Inputs, Select2, Choices.js */
    html.gss-dark .form-control,
    html.gss-dark .custom-select,
    html.gss-dark input[type="text"],
    html.gss-dark input[type="password"],
    html.gss-dark input[type="email"],
    html.gss-dark input[type="number"],
    html.gss-dark input[type="search"],
    html.gss-dark input[type="date"],
    html.gss-dark textarea,
    html.gss-dark select:not(#selectTokoHeader) {
        background-color: #0f172a !important;
        border-color: #334155 !important;
        color: #f8fafc !important;
    }

    html.gss-dark .form-control::placeholder {
        color: #64748b !important;
    }

    html.gss-dark .input-group-text {
        background-color: #162231 !important;
        border-color: #334155 !important;
        color: #cbd5e1 !important;
    }

    html.gss-dark .select2-container--default .select2-selection--single,
    html.gss-dark .select2-container--default .select2-selection--multiple,
    html.gss-dark .select2-dropdown,
    html.gss-dark .select2-search--dropdown .select2-search__field {
        background-color: #0f172a !important;
        border-color: #334155 !important;
        color: #f8fafc !important;
    }

    html.gss-dark .select2-container--default .select2-selection--single .select2-selection__rendered {
        color: #f8fafc !important;
    }

    html.gss-dark .select2-results__option {
        color: #e2e8f0 !important;
        background-color: #0f172a !important;
    }

    html.gss-dark .select2-results__option--highlighted {
        background-color: #1e293b !important;
        color: #2ecd7b !important;
    }

    html.gss-dark .choices__inner,
    html.gss-dark .choices__list--dropdown,
    html.gss-dark .choices__input {
        background-color: #0f172a !important;
        border-color: #334155 !important;
        color: #f8fafc !important;
    }

    html.gss-dark .choices__list--dropdown .choices__item--selectable.is-highlighted {
        background-color: #1e293b !important;
        color: #2ecd7b !important;
    }

    /* Dropdowns & Pagination */
    html.gss-dark .dropdown-menu {
        background-color: #162231 !important;
        border-color: #243244 !important;
        color: #e2e8f0 !important;
    }

    html.gss-dark .dropdown-item {
        color: #e2e8f0 !important;
    }

    html.gss-dark .dropdown-item:hover {
        background-color: #1e293b !important;
        color: #2ecd7b !important;
    }

    html.gss-dark .page-link {
        background-color: #162231 !important;
        border-color: #243244 !important;
        color: #cbd5e1 !important;
    }

    html.gss-dark .page-item.active .page-link {
        background-color: #2ecd7b !important;
        border-color: #2ecd7b !important;
        color: #06251c !important;
    }

    html.gss-dark .page-item.disabled .page-link {
        background-color: #0f172a !important;
        color: #475569 !important;
    }

    /* Kasir POS v2 Dark Theme */
    html.gss-dark .pos-card,
    html.gss-dark .pos-tab-switcher,
    html.gss-dark .pos-cart-body,
    html.gss-dark .pos-cart-item,
    html.gss-dark .det-info,
    html.gss-dark .det-item,
    html.gss-dark .hist-total-box,
    html.gss-dark .struk-paper {
        background-color: #111b27 !important;
        border-color: #243244 !important;
        color: #e2e8f0 !important;
    }

    html.gss-dark .pos-tab-btn:not(.active),
    html.gss-dark .pos-method-btn:not(.active),
    html.gss-dark .pos-quick-btn,
    html.gss-dark .pos-focus-btn:not(.active),
    html.gss-dark .pos-qty-btn,
    html.gss-dark .det-tab:not(.active),
    html.gss-dark .hist-page-btn:not(.active) {
        background-color: #162231 !important;
        border-color: #334155 !important;
        color: #e2e8f0 !important;
    }

    html.gss-dark .pos-label {
        color: #94a3b8 !important;
    }

    html.gss-dark .pos-last-scan-box {
        background-color: rgba(46, 205, 123, 0.12) !important;
        border-color: rgba(46, 205, 123, 0.35) !important;
        color: #e2e8f0 !important;
    }

    /* Charts (ApexCharts) */
    html.gss-dark .apexcharts-text,
    html.gss-dark .apexcharts-legend-text {
        fill: #cbd5e1 !important;
        color: #cbd5e1 !important;
    }

    html.gss-dark .apexcharts-gridline {
        stroke: #243244 !important;
    }

    /* Modals */
    html.gss-dark .modal-content {
        background-color: #111b27 !important;
        border: 1px solid #243244 !important;
        color: #e2e8f0 !important;
    }

    html.gss-dark .modal-header,
    html.gss-dark .modal-footer {
        background-color: #162231 !important;
        border-color: #243244 !important;
        color: #f8fafc !important;
    }

    html.gss-dark .modal-header .close,
    html.gss-dark .modal-header .btn-close {
        color: #cbd5e1 !important;
        text-shadow: none !important;
    }

    /* SweetAlert & SweetAlert2 */
    html.gss-dark .swal-modal,
    html.gss-dark .swal2-modal,
    html.gss-dark .swal2-popup {
        background-color: #111b27 !important;
        border: 1px solid #243244 !important;
        color: #e2e8f0 !important;
    }

    html.gss-dark .swal-title,
    html.gss-dark .swal2-title {
        color: #f8fafc !important;
    }

    html.gss-dark .swal-text,
    html.gss-dark .swal2-content,
    html.gss-dark .swal2-html-container {
        color: #cbd5e1 !important;
    }

    html.gss-dark .swal2-icon.swal2-warning {
        border-color: #f59e0b !important;
        color: #f59e0b !important;
    }

    html.gss-dark #global-loading-overlay {
        background-color: rgba(11, 19, 30, 0.88) !important;
    }
</style>
