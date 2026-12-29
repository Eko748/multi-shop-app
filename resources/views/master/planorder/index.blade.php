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

        .table-scroll-wrapper {
            max-height: 70vh;
            overflow-y: auto;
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

        /* Row hover highlight across entire row */
        .planorder-table tbody tr:hover td {
            background-color: #e6fffa !important;
        }

        .planorder-table tbody tr:hover td.col-all-cell {
            background-color: #d1fae5 !important;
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
            min-width: 200px;
            padding-left: 0.65rem !important;
            padding-right: 0.65rem !important;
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
    </style>
@endsection

@section('content')
    <div class="pcoded-main-container">
        <div class="pcoded-content pt-1 mt-1">
            @include('components.breadcrumbs')
            <div class="row">
                <div class="col-xl-12">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center flex-wrap">
                            <div class="d-flex gap-1" style="gap: 0.5rem">
                                <button class="btn-dynamic btn btn-outline-primary" type="button" data-toggle="collapse"
                                    data-target="#filter-collapse" aria-expanded="false" aria-controls="filter-collapse">
                                    <i class="fa fa-filter"></i> Filter
                                </button>
                                <button class="btn-dynamic btn btn-outline-primary mx-2" type="button"
                                    data-toggle="collapse" data-target="#info-collapse" aria-expanded="false"
                                    aria-controls="info-collapse">
                                    <i class="fa fa-circle-info"></i> Informasi
                                </button>
                                <span id="time-report" class="font-weight-bold"></span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center flex-wrap">
                                <select name="limitPage" id="limitPage" class="form-control mr-2 mb-2 mb-lg-0"
                                    style="width: 150px;">
                                    <option value="10">10</option>
                                    <option value="20">20</option>
                                    <option value="30">30</option>
                                </select>
                                <input id="tb-search" class="tb-search form-control mb-2 mb-lg-0" type="search"
                                    name="search" placeholder="Cari Data" aria-label="search" style="width: 250px;">
                            </div>
                        </div>
                        <div class="content">
                            <div class="collapse px-4 pt-3" id="info-collapse">
                                <div class="alert alert-custom alert-dismissible fade show" role="alert">
                                    <h4 class="alert-heading">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30"
                                            fill="currentColor" class="bi bi-info-circle" viewBox="0 0 20 20">
                                            <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14m0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16" />
                                            <path
                                                d="m8.93 6.588-2.29.287-.082.38.45.083c.294.07.352.176.288.469l-.738 3.468c-.194.897.105 1.319.808 1.319.545 0 1.178-.252 1.465-.598l.088-.416c-.2.176-.492.246-.686.246-.275 0-.375-.193-.304-.533zM9 4.5a1 1 0 1 1-2 0 1 1 0 0 1 2 0" />
                                        </svg>
                                        Informasi
                                    </h4>
                                    <div>
                                        <div class="text-bold d-flex align-items-center mb-2">
                                            <em class="fa fa-circle mx-1"></em>
                                            <span>
                                                Untuk Filter Data, silahkan klik tombol
                                                <strong><em class="fa fa-filter mx-1"></em>Filter</strong> lalu isi inputan
                                                dan klik tombol
                                                <strong><em class="fa fa-magnifying-glass mx-1"></em>Cari</strong> untuk
                                                submit
                                            </span>
                                        </div>
                                        <div class="text-bold d-flex align-items-center mb-2">
                                            <em class="fa fa-circle mx-1"></em>
                                            <div
                                                style="display: inline-block; width: 15px; height: 15px; background: linear-gradient(to bottom, #a8e6a1, #66ff66); border-radius: 20%; border: 3px solid #ffffff; margin-right: 5px;">
                                            </div>
                                            <span><strong class="fw-bold"><i class="fa fa-box"></i></strong> Jumlah stock
                                                barang yang
                                                tersisa dan item terjual sesuai periode filter</span>
                                        </div>
                                        <div class="text-bold d-flex align-items-center mb-2">
                                            <em class="fa fa-circle mx-1"></em>
                                            <div
                                                style="display: inline-block; width: 15px; height: 15px; background: linear-gradient(to bottom, #fff9a1, #ffff33); border-radius: 20%; border: 3px solid #ffffff; margin-right: 5px;">
                                            </div>
                                            <span><strong class="fw-bold"><i class="fa fa-truck-fast"></i></strong> Jumlah
                                                barang yang sedang
                                                dikirimkan</span>
                                        </div>
                                        <div class="text-bold d-flex align-items-center">
                                            <em class="fa fa-circle mx-1"></em>
                                            <div
                                                style="display: inline-block; width: 15px; height: 15px; background: linear-gradient(to bottom, #a1e9ff, #00ccff); border-radius: 20%; border: 3px solid #ffffff; margin-right: 5px;">
                                            </div>
                                            <span><strong class="fw-bold"><i class="fa fa-clock"></i></strong> Penjualan
                                                terakhir dari stock
                                                barang yang
                                                tersisa dalam satuan hari</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="collapse mt-2 pl-4" id="filter-collapse">
                                <form id="custom-filter" class="row g-2 align-items-center">
                                    <div class="col-auto" style="min-width: 240px;">
                                        <input class="form-control" type="text" id="daterange" name="daterange"
                                            placeholder="Pilih rentang tanggal">
                                    </div>
                                    <div class="col-auto">
                                        <select name="f_toko" id="f_toko" class="form-select select2"
                                            style="width: 200px;"></select>
                                    </div>
                                    <div class="col-auto">
                                        <button class="btn btn-info px-3" id="tb-filter" type="submit">
                                            <i class="fa fa-magnifying-glass mr-2"></i>Cari
                                        </button>
                                        <button type="button" class="btn btn-secondary px-3 ml-1" id="tb-reset">
                                            <i class="fa fa-rotate mr-2"></i>Reset
                                        </button>
                                    </div>
                                </form>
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
                                <div class="d-flex flex-column flex-md-row justify-content-between align-items-center p-3">
                                    <div class="text-center text-md-start mb-2 mb-md-0">
                                        <div class="pagination">
                                            <div>Menampilkan <span id="countPage">0</span> dari <span
                                                    id="totalPage">0</span> data</div>
                                        </div>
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

        function renderData() {
            let dynamicHeadersCount = $('.tb-head th').length - 2;
            let subHeadersCount = dynamicHeadersCount * 3;
            let totalColumns = 2 + dynamicHeadersCount + subHeadersCount;

            let html = `
            <tr class="text-dark loading-row">
                <td class="text-center" colspan="${totalColumns}">
                    <svg xmlns:svg="http://www.w3.org/2000/svg" xmlns="http://www.w3.org/2000/svg"
                        xmlns:xlink="http://www.w3.org/1999/xlink" version="1.0" width="162px" height="24px"
                        viewBox="0 0 128 19" xml:space="preserve">
                        <rect x="0" y="0" width="100%" height="100%" fill="#FFFFFF" />
                        <path fill="#1abc9c" d="M0.8,2.375H15.2v14.25H0.8V2.375Zm16,0H31.2v14.25H16.8V2.375Zm16,0H47.2v14.25H32.8V2.375Zm16,0H63.2v14.25H48.8V2.375Zm16,0H79.2v14.25H64.8V2.375Zm16,0H95.2v14.25H80.8V2.375Zm16,0h14.4v14.25H96.8V2.375Zm16,0h14.4v14.25H112.8V2.375Z"/>
                        <g>
                            <path fill="#c7efe7" d="M128.8,2.375h14.4v14.25H128.8V2.375Z"/>
                            <path fill="#c7efe7" d="M144.8,2.375h14.4v14.25H144.8V2.375Z"/>
                            <path fill="#9fe3d5" d="M160.8,2.375h14.4v14.25H160.8V2.375Z"/>
                            <path fill="#72d6c2" d="M176.8,2.375h14.4v14.25H176.8V2.375Z"/>
                            <animateTransform attributeName="transform" type="translate" values="0 0;0 0;0 0;0 0;0 0;0 0;0 0;0 0;0 0;0 0;0 0;0 0;-16 0;-32 0;-48 0;-64 0;-80 0;-96 0;-112 0;-128 0;-144 0;-160 0;-176 0" calcMode="discrete" dur="2160ms" repeatCount="indefinite"/>
                        </g>
                        <g>
                            <path fill="#c7efe7" d="M-15.2,2.375H-0.8v14.25H-15.2V2.375Z"/>
                            <path fill="#c7efe7" d="M-31.2,2.375h14.4v14.25H-31.2V2.375Z"/>
                            <path fill="#9fe3d5" d="M-47.2,2.375h14.4v14.25H-47.2V2.375Z"/>
                            <path fill="#72d6c2" d="M-63.2,2.375h14.4v14.25H-63.2V2.375Z"/>
                            <animateTransform attributeName="transform" type="translate" values="16 0;32 0;48 0;64 0;80 0;96 0;112 0;128 0;144 0;160 0;176 0;192 0;0 0;0 0;0 0;0 0;0 0;0 0;0 0;0 0;0 0;0 0;0 0;0 0" calcMode="discrete" dur="2160ms" repeatCount="indefinite"/>
                        </g>
                    </svg>
                </td>
            </tr>`;

            return html;
        }

        // Function getListData: Pastikan customFilter selalu dikirim utuh
        async function getListData(limit = 10, page = 1, ascending = 0, search = '', filter = {}) {
            $('#listData').html(renderData());

            let getDataRest = await renderAPI(
                'GET',
                '{{ route('master.getplanorder') }}', {
                    page: page,
                    limit: limit,
                    search: search,
                    sort_by: currentSortBy,
                    sort_toko: currentSortToko,
                    order: currentOrder,
                    ...customFilter // Mengirim seluruh filter (startDate, endDate, toko_id)
                }
            ).then(response => response).catch(error => error.response || {});

            if (getDataRest && getDataRest.status == 200 && Array.isArray(getDataRest.data.data)) {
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

            let tableHeaders = `
                <tr class="tb-head">
                    <th class="text-center align-middle sticky-col-no" style="width: 40px;">No</th>
                    <th class="align-middle sticky-col-nama" style="min-width: 220px;">Nama Barang</th>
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

                getDataTable += `
                <tr class="text-dark">
                    <td class="${classCol} text-center text-muted sticky-col-no">${display_from + index}.</td>
                    <td class="${classCol} po-nama-barang sticky-col-nama">${element.nama_barang}</td>
                    ${stokColumns}
                </tr>`;
            });

            $('#listData').html(getDataTable);
            $('#totalPage').text(pagination.total);
            $('#countPage').text(`${display_from} - ${display_to}`);
            $('[data-toggle="tooltip"]').tooltip();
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
