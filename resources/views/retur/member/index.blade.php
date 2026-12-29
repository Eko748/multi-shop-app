@extends('layouts.main')

@section('title')
    {{ $menu[0] }}
@endsection

@section('css')
    <link rel="stylesheet" href="{{ asset('css/button-action.css') }}">
    <link rel="stylesheet" href="{{ asset('css/table.css') }}">
    <link rel="stylesheet" href="{{ asset('css/daterange-picker.css') }}">
    <link rel="stylesheet" href="{{ asset('css/sweetalert2.css') }}">
    <link rel="stylesheet" href="{{ asset('css/glossy.css') }}">
    <style>
        .rm-page > .pcoded-content {
            padding-top: 10px !important;
        }

        .rm-page .page-header {
            margin-top: 6px !important;
            margin-bottom: 10px !important;
            padding-top: 4px !important;
            padding-bottom: 4px !important;
        }

        .rm-card {
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 1px 4px rgba(15, 23, 42, 0.04);
        }

        .rm-toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.65rem;
            padding: 0.6rem 1rem;
            background: #ffffff;
            border-bottom: 1px solid #e2e8f0;
            flex-wrap: wrap;
        }

        .rm-summary-hero {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            flex-wrap: wrap;
        }

        .rm-stat-pill {
            display: inline-flex;
            align-items: baseline;
            gap: 0.4rem;
            padding: 0.28rem 0.7rem;
            border-radius: 8px;
            border: 1px solid transparent;
            line-height: 1.15;
            font-variant-numeric: tabular-nums;
            white-space: nowrap;
        }

        .rm-stat-pill.stat-hpp {
            background: #f0f9ff;
            border-color: #bae6fd;
            color: #0369a1;
        }

        .rm-stat-pill.stat-refund {
            background: linear-gradient(135deg, #059669 0%, #047857 100%);
            border-color: #047857;
            color: #ffffff;
            box-shadow: 0 2px 6px rgba(5, 150, 105, 0.22);
        }

        .rm-stat-label {
            font-size: 0.66rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            opacity: 0.85;
        }

        .rm-stat-value {
            font-size: 1.05rem;
            font-weight: 800;
            letter-spacing: -0.01em;
        }

        .rm-controls {
            display: flex;
            align-items: center;
            gap: 0.45rem;
            flex-wrap: wrap;
        }

        .rm-limit-select {
            width: 72px !important;
            min-width: 72px;
            font-weight: 600;
            padding: 0 0.45rem !important;
        }

        .rm-search-wrap {
            position: relative;
            width: 220px;
        }

        .rm-search-wrap i {
            position: absolute;
            left: 0.7rem;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 0.78rem;
            pointer-events: none;
        }

        .rm-search-wrap .form-control {
            padding-left: 2rem !important;
            width: 100%;
        }

        .rm-controls .btn {
            height: 38px;
            border-radius: 7px;
            font-size: 0.82rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            padding: 0 0.8rem;
            margin: 0 !important;
        }

        .rm-filter-drawer {
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            padding: 0.65rem 1rem;
        }

        .rm-table {
            margin: 0 !important;
            font-size: 0.82rem;
        }

        .rm-table thead th {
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

        .rm-table tbody td {
            padding: 0.45rem 0.55rem !important;
            vertical-align: middle !important;
            border-bottom: 1px solid #e2e8f0;
            font-variant-numeric: tabular-nums;
        }

        .rm-table tbody tr:hover td {
            background-color: #f0fdf4 !important;
        }

        /* Modern Action Buttons */
        .rm-act-btn {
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

        .rm-act-btn i { font-size: 0.74rem; line-height: 1; }

        .rm-act-detail { background: #f0f9ff; border-color: #bae6fd; color: #0369a1 !important; }
        .rm-act-detail:hover { background: #0284c7; border-color: #0284c7; color: #ffffff !important; }

        .rm-act-print { background: #ecfdf5; border-color: #a7f3d0; color: #047857 !important; }
        .rm-act-print:hover { background: #059669; border-color: #059669; color: #ffffff !important; }

        .rm-act-del { background: #fef2f2; border-color: #fecaca; color: #b91c1c !important; }
        .rm-act-del:hover { background: #dc2626; border-color: #dc2626; color: #ffffff !important; }

        /* Shimmer Skeleton */
        .rm-skel {
            display: inline-block;
            height: 14px;
            border-radius: 5px;
            background: linear-gradient(90deg, #e2e8f0 25%, #f1f5f9 50%, #e2e8f0 75%);
            background-size: 200% 100%;
            animation: rm-shimmer 1.2s ease-in-out infinite;
            vertical-align: middle;
        }

        .rm-skel-btn { height: 26px; width: 54px; border-radius: 6px; }

        @keyframes rm-shimmer {
            0% { background-position: 200% 0; }
            100% { background-position: -200% 0; }
        }

        /* Modal Detail Card & Meta Grid */
        .rmd-head-card {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 0.85rem 1rem;
            margin-bottom: 0.85rem;
        }

        .rmd-meta-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 0.6rem;
        }

        .rmd-meta-item {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 0.5rem 0.7rem;
        }

        .rmd-label {
            font-size: 0.67rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #64748b;
            display: flex;
            align-items: center;
            gap: 0.3rem;
        }

        .rmd-label i { color: #059669; }

        .rmd-value {
            font-size: 0.86rem;
            font-weight: 700;
            color: #0f172a;
            margin-top: 0.15rem;
            font-variant-numeric: tabular-nums;
            word-break: break-word;
        }

        .rm-table-wrap {
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            overflow: hidden;
            background: #ffffff;
        }

        .rm-footer {
            padding: 0.55rem 1rem;
            border-top: 1px solid #e2e8f0;
            background: #ffffff;
            font-size: 0.8rem;
            color: #475569;
        }

        .tooltip { z-index: 1080 !important; }

        @media (max-width: 991.98px) {
            .rmd-meta-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }

        @media (max-width: 575.98px) {
            .rmd-meta-grid { grid-template-columns: 1fr; }
            .rm-search-wrap { width: 100%; }
        }
    </style>
@endsection

@section('content')
    <div class="pcoded-main-container rm-page">
        <div class="pcoded-content pt-1 mt-1">
            @include('components.breadcrumbs')
            <div class="row">
                <div class="col-12">
                    <div class="card rm-card m-0">
                        <div class="rm-toolbar">
                            <div class="rm-summary-hero" title="Ringkasan Total HPP & Refund sesuai filter aktif">
                                <span class="rm-stat-pill stat-hpp">
                                    <span class="rm-stat-label">Total HPP</span>
                                    <span class="rm-stat-value" id="summary-total-hpp">Rp 0</span>
                                </span>
                                <span class="rm-stat-pill stat-refund">
                                    <span class="rm-stat-label">Total Refund</span>
                                    <span class="rm-stat-value" id="summary-total-refund">Rp 0</span>
                                </span>
                            </div>

                            <div class="rm-controls">
                                <select name="limitPage" id="limitPage" class="form-control rm-limit-select"
                                    title="Jumlah baris per halaman">
                                    <option value="10">10</option>
                                    <option value="20">20</option>
                                    <option value="30" selected>30</option>
                                    <option value="50">50</option>
                                    <option value="100">100</option>
                                    <option value="200">200</option>
                                    <option value="300">300</option>
                                </select>
                                <div class="rm-search-wrap">
                                    <i class="fa fa-search"></i>
                                    <input class="tb-search form-control" type="search" name="search"
                                        placeholder="Cari nota / member..." aria-label="search">
                                </div>
                                <button class="btn-dynamic btn btn-outline-secondary" type="button"
                                    data-toggle="collapse" data-target="#filter-collapse"
                                    aria-expanded="false" aria-controls="filter-collapse"
                                    title="Filter Tanggal" style="width: 38px; padding: 0; justify-content: center;">
                                    <i class="fa fa-filter"></i>
                                </button>
                                <button type="button" class="btn btn-primary text-white"
                                    id="btn-add-data" onclick="openAddModal()"
                                    title="Tambah Data {{ $menu[0] }}">
                                    <i class="fa fa-circle-plus"></i>
                                    <span class="d-none d-sm-inline">Tambah</span>
                                </button>
                            </div>
                        </div>

                        <div class="collapse" id="filter-collapse">
                            <div class="rm-filter-drawer">
                                <form id="custom-filter" class="d-flex flex-wrap align-items-center justify-content-md-end" style="gap: 0.5rem;">
                                    <div class="input-group filter-input" style="width: 260px;">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fa fa-calendar"></i></span>
                                        </div>
                                        <input class="form-control" type="text" id="daterange" name="daterange"
                                            placeholder="Pilih rentang tanggal">
                                    </div>
                                    <div class="d-flex align-items-center">
                                        <button class="btn btn-info" id="tb-filter" type="submit">
                                            <i class="fa fa-magnifying-glass"></i>Cari
                                        </button>
                                        <button type="button" class="btn btn-secondary" id="tb-reset">
                                            <i class="fa fa-rotate"></i>Reset
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <div id="listData" class="w-100"></div>

                        <div id="paginateData" class="rm-footer d-flex flex-column flex-md-row justify-content-between align-items-center">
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
                    <button type="submit" class="btn btn-success" id="save-btn" form="form-data">Simpan</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modal-edit-retur-detail" tabindex="-1" role="dialog"
        aria-labelledby="modalEditReturLabel" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header bg-warning">
                    <h5 class="modal-title" id="modalEditReturLabel">
                        <i class="fa fa-edit mr-1"></i>Koreksi Detail Retur: <span id="editRetur-barang"></span>
                    </h5>
                    <button type="button" class="btn-close close" data-bs-dismiss="modal" aria-label="Close"
                        onclick="closeEditDetailRetur()"><i class="fa fa-xmark"></i></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="editRetur-id">
                    <div class="row">
                        <div class="col-md-4 form-group">
                            <label for="editRetur-kompensasi">Kompensasi <sup class="text-danger">*</sup></label>
                            <select id="editRetur-kompensasi" class="form-control">
                                <option value="refund">Refund</option>
                                <option value="barang">Barang Sejenis</option>
                            </select>
                        </div>
                        <div class="col-md-4 form-group">
                            <label for="editRetur-qty">Qty Retur <sup class="text-danger">*</sup></label>
                            <input type="number" id="editRetur-qty" class="form-control" min="1">
                            <div id="editRetur-info" class="mt-1"></div>
                        </div>
                        <div class="col-md-4 form-group">
                            <label for="editRetur-pin">PIN Toko <sup class="text-danger">*</sup></label>
                            <input type="password" id="editRetur-pin" class="form-control"
                                placeholder="Masukkan PIN Toko" autocomplete="new-password">
                        </div>
                    </div>
                    <div class="form-group mb-0">
                        <label for="editRetur-message">Alasan <sup class="text-danger">*</sup></label>
                        <textarea id="editRetur-message" class="form-control" rows="2"
                            placeholder="Contoh: salah input qty"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"
                        onclick="closeEditDetailRetur()">
                        <i class="fa fa-times mr-1"></i>Batal
                    </button>
                    <button type="button" class="btn btn-warning" id="editRetur-submit"
                        onclick="submitEditDetailRetur()">
                        <i class="fa fa-save mr-1"></i>Simpan Koreksi
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('asset_js')
    <script src="{{ asset('js/pagination-multi.js') }}"></script>
    <script src="{{ asset('js/moment.js') }}"></script>
    <script src="{{ asset('js/daterange-picker.js') }}"></script>
    <script src="{{ asset('js/daterange-custom.js') }}"></script>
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

        let defaultLimitPage2 = 10;
        let currentPage2 = 1;
        let totalPage2 = 1;
        let defaultAscending2 = 0;
        let defaultSearch2 = '';
        let customFilter2 = {};
    </script>

    @include('retur.member.item')
    @include('retur.member.itemDetail')

    <script>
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
            getListData2: {
                fn: getListData2,
                getConfig: () => ({
                    limit: defaultLimitPage2,
                    page: currentPage2,
                    asc: defaultAscending2,
                    search: defaultSearch2,
                    filter: customFilter2
                }),
                setPage: (val) => currentPage2 = val,
                getTotalPage: () => totalPage2,
                setSearch: (val) => defaultSearch2 = val,
                setLimit: (val) => {
                    defaultLimitPage2 = val;
                }
            }
        };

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

        async function initPageLoad() {
            await Promise.all([
                setDynamicButton('btn-secondary', 'btn-outline-secondary'),
                getListData(defaultLimitPage, currentPage, defaultAscending, defaultSearch, customFilter),
                searchList(),
                filterList()
            ])
        }
    </script>
@endsection
