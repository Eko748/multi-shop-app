@extends('layouts.main')

@section('title')
    Arus Kas
@endsection

@section('css')
    <link rel="stylesheet" href="{{ asset('css/button-action.css') }}">
    <link rel="stylesheet" href="{{ asset('css/table.css') }}">
    <link rel="stylesheet" href="{{ asset('css/sweetalert2.css') }}">
    <link rel="stylesheet" href="{{ asset('css/flatpickr.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/month-select.css') }}">
    <style>
        .lk-page > .pcoded-content { padding-top: 10px !important; }
        .lk-page .page-header { margin-top: 6px !important; margin-bottom: 10px !important; padding: 4px 0 !important; }

        .lk-card {
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 1px 4px rgba(15, 23, 42, 0.04);
        }

        .lk-toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            padding: 0.7rem 1rem;
            background: #ffffff;
            border-bottom: 1px solid #e2e8f0;
            flex-wrap: wrap;
        }

        .lk-toolbar-left,
        .lk-toolbar-right {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            flex-wrap: wrap;
        }

        .lk-period-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            padding: 0.38rem 0.75rem;
            border-radius: 7px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            font-size: 0.82rem;
            color: #334155;
            line-height: 1.2;
        }

        .lk-period-badge .text-primary { color: #059669 !important; font-weight: 700; }

        .lk-search-wrap {
            position: relative;
            width: 230px;
        }

        .lk-search-wrap i {
            position: absolute;
            left: 0.7rem;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 0.78rem;
            pointer-events: none;
        }

        .lk-search-wrap .form-control { padding-left: 2rem !important; width: 100%; }

        .lk-filter-drawer {
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            padding: 0.65rem 1rem;
        }

        .th-data { min-width: 128px; }
        .td-data { width: 100px; }
        .data-total { min-width: 128px; }

        .table-responsive {
            max-height: none !important;
            overflow-y: visible !important;
            overflow-x: auto;
        }

        .ak-table {
            font-size: 0.8rem;
            font-variant-numeric: tabular-nums;
            margin: 0 !important;
        }

        .ak-table thead th {
            padding: 0.42rem 0.55rem !important;
            font-size: 0.72rem;
            letter-spacing: 0.02em;
            vertical-align: middle !important;
        }

        .ak-table tbody td {
            padding: 0.42rem 0.55rem !important;
            vertical-align: middle !important;
            border-color: #e2e8f0;
        }

        .ak-table tbody tr:hover td {
            background-color: #f0fdf4 !important;
        }

        /* Softer, easier-to-read semantic header tones */
        .ak-table thead th.bg-info { background-color: #0284c7 !important; border-color: #0369a1 !important; }
        .ak-table thead th.bg-success { background-color: #059669 !important; border-color: #047857 !important; }
        .ak-table thead th.bg-warning { background-color: #d97706 !important; border-color: #b45309 !important; color: #ffffff !important; }
        .ak-table thead th.bg-danger { background-color: #dc2626 !important; border-color: #b91c1c !important; }

        #bulan_tahun[readonly] {
            background-color: #ffffff;
            cursor: pointer;
            color: inherit;
        }

        .lk-skel {
            display: inline-block;
            height: 14px;
            border-radius: 5px;
            background: linear-gradient(90deg, #e2e8f0 25%, #f1f5f9 50%, #e2e8f0 75%);
            background-size: 200% 100%;
            animation: lk-shimmer 1.2s ease-in-out infinite;
            vertical-align: middle;
        }

        @keyframes lk-shimmer {
            0% { background-position: 200% 0; }
            100% { background-position: -200% 0; }
        }
    </style>
@endsection

@section('content')
    <div class="pcoded-main-container lk-page">
        <div class="pcoded-content pt-1 mt-1">
            @include('components.breadcrumbs')
            <div class="row">
                <div class="col-xl-12">
                    <div class="card lk-card m-0">
                        <div class="lk-toolbar">
                            <div class="lk-toolbar-left">
                                <button class="btn-dynamic btn btn-outline-primary font-weight-bold" type="button"
                                    data-toggle="collapse" data-target="#filter-collapse" aria-expanded="false"
                                    aria-controls="filter-collapse" style="height: 38px; border-radius: 7px; display: inline-flex; align-items: center; gap: 0.35rem;">
                                    <i class="fa fa-filter"></i> Filter
                                </button>
                                <span id="time-report" class="lk-period-badge font-weight-bold"></span>
                            </div>
                            <div class="lk-toolbar-right">
                                <div class="lk-search-wrap">
                                    <i class="fa fa-search"></i>
                                    <input id="tb-search" class="tb-search form-control" type="search"
                                        name="search" placeholder="Cari kategori / item..." aria-label="search">
                                </div>
                            </div>
                        </div>
                        <div class="content">
                            <div class="card-body p-0">
                                <div class="collapse" id="filter-collapse">
                                    <div class="lk-filter-drawer">
                                        <form id="custom-filter" class="d-flex flex-wrap align-items-center" style="gap: 0.5rem;">
                                            <div style="width: 210px;">
                                                <input type="text" id="bulan_tahun" class="form-control"
                                                    placeholder="Pilih Bulan & Tahun" readonly>
                                            </div>
                                            <div style="width: 210px;">
                                                <select name="f_toko" id="f_toko" class="form-control"
                                                    data-placeholder="Pilih Toko"></select>
                                            </div>
                                            <div style="width: 210px;">
                                                <select name="f_kategori" id="f_kategori" class="form-control"
                                                    data-placeholder="Pilih Kategori"></select>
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
                                <div class="table-responsive">
                                    <table class="table table-bordered table-striped ak-table m-0">
                                        <thead>
                                            <tr class="tb-head" id="head-table">
                                                <th class="text-center text-nowrap align-middle" rowspan="5">No</th>

                                                <!-- HEADER SORTABLE: TANGGAL -->
                                                <th class="text-nowrap align-middle sortable cursor-pointer" rowspan="5"
                                                    data-sort-field="tanggal">
                                                    Tanggal <i class="fa fa-sort sort-icon ml-1"></i>
                                                </th>

                                                <th class="text-nowrap align-middle" rowspan="5">Subjek</th>
                                                <th class="text-nowrap align-middle" rowspan="5">Kategori</th>
                                                <th class="text-nowrap align-middle" rowspan="5">Item</th>

                                                <!-- HEADER SORTABLE: NOMINAL -->
                                                <th class="text-nowrap align-middle sortable cursor-pointer" rowspan="5"
                                                    data-sort-field="nominal">
                                                    Nominal <i class="fa fa-sort sort-icon ml-1"></i>
                                                </th>

                                                <th class="text-nowrap th-data align-middle text-white bg-info">Saldo Akhir
                                                </th>
                                                <th class="text-nowrap th-data align-middle text-white bg-info text-right"
                                                    id="akhir_kas_kecil">-</th>
                                                <th class="text-nowrap th-data align-middle text-white bg-success">Saldo
                                                    Akhir</th>
                                                <th class="text-nowrap th-data align-middle text-white bg-success text-right"
                                                    id="akhir_kas_besar">-</th>
                                                <th class="text-nowrap th-data align-middle text-white bg-warning">Saldo
                                                    Akhir</th>
                                                <th class="text-nowrap th-data align-middle text-white bg-warning text-right"
                                                    id="akhir_piutang">-</th>
                                                <th class="text-nowrap th-data align-middle text-white bg-danger">Saldo
                                                    Akhir</th>
                                                <th class="text-nowrap th-data align-middle text-white bg-danger text-right"
                                                    id="akhir_hutang">-</th>
                                            </tr>
                                            <!-- TR SISA KAS TETAP SAMA -->
                                            <tr class="tb-head">
                                                <th class="text-nowrap align-middle text-white bg-info">Saldo Berjalan</th>
                                                <th class="text-nowrap align-middle text-white bg-info text-right"
                                                    id="berjalan_kas_kecil">-</th>
                                                <th class="text-nowrap align-middle text-white bg-success">Saldo Berjalan
                                                </th>
                                                <th class="text-nowrap align-middle text-white bg-success text-right"
                                                    id="berjalan_kas_besar">-</th>
                                                <th class="text-nowrap align-middle text-white bg-warning">Saldo Berjalan
                                                </th>
                                                <th class="text-nowrap align-middle text-white bg-warning text-right"
                                                    id="berjalan_piutang">-</th>
                                                <th class="text-nowrap align-middle text-white bg-danger">Saldo Berjalan
                                                </th>
                                                <th class="text-nowrap align-middle text-white bg-danger text-right"
                                                    id="berjalan_hutang">-</th>
                                            </tr>
                                            <tr class="tb-head">
                                                <th class="text-nowrap align-middle text-white bg-info">Saldo Awal</th>
                                                <th class="text-nowrap align-middle text-white bg-info text-right"
                                                    id="awal_kas_kecil">-</th>
                                                <th class="text-nowrap align-middle text-white bg-success">Saldo Awal</th>
                                                <th class="text-nowrap align-middle text-white bg-success text-right"
                                                    id="awal_kas_besar">-</th>
                                                <th class="text-nowrap align-middle text-white bg-warning">Saldo Awal</th>
                                                <th class="text-nowrap align-middle text-white bg-warning text-right"
                                                    id="awal_piutang">-</th>
                                                <th class="text-nowrap align-middle text-white bg-danger">Saldo Awal</th>
                                                <th class="text-nowrap align-middle text-white bg-danger text-right"
                                                    id="awal_hutang">-</th>
                                            </tr>
                                            <tr class="tb-head">
                                                <th class="text-nowrap align-middle text-white bg-info">Kas Kecil In</th>
                                                <th class="text-nowrap align-middle text-white bg-info data-total">Kas
                                                    Kecil Out</th>
                                                <th class="text-nowrap align-middle text-white bg-success">Kas Besar In
                                                </th>
                                                <th class="text-nowrap align-middle text-white bg-success data-total">Kas
                                                    Besar Out</th>
                                                <th class="text-nowrap align-middle text-white bg-warning">Piutang In</th>
                                                <th class="text-nowrap align-middle text-white bg-warning data-total">
                                                    Piutang Out</th>
                                                <th class="text-nowrap align-middle text-white bg-danger">Hutang In</th>
                                                <th class="text-nowrap align-middle text-white bg-danger data-total">Hutang
                                                    Out</th>
                                            </tr>
                                            <tr class="tb-head">
                                                <th class="text-nowrap th-data align-middle text-white text-right bg-info"
                                                    id="total_kas_kecil_in">-</th>
                                                <th class="text-nowrap th-data align-middle text-white text-right bg-info"
                                                    id="total_kas_kecil_out">-</th>
                                                <th class="text-nowrap th-data align-middle text-white text-right bg-success"
                                                    id="total_kas_besar_in">-</th>
                                                <th class="text-nowrap th-data align-middle text-white text-right bg-success"
                                                    id="total_kas_besar_out">-</th>
                                                <th class="text-nowrap th-data align-middle text-white text-right bg-warning"
                                                    id="total_piutang_in">-</th>
                                                <th class="text-nowrap th-data align-middle text-white text-right bg-warning"
                                                    id="total_piutang_out">-</th>
                                                <th class="text-nowrap th-data align-middle text-white text-right bg-danger"
                                                    id="total_hutang_in">-</th>
                                                <th class="text-nowrap th-data align-middle text-white text-right bg-danger"
                                                    id="total_hutang_out">-</th>
                                            </tr>
                                        </thead>
                                        <tbody id="listData"></tbody>
                                    </table>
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
    <script src="{{ asset('js/pagination.js') }}"></script>
    <script src="{{ asset('js/flatpickr.js') }}"></script>
    <script src="{{ asset('js/month-select.js') }}"></script>
@endsection

@section('js')
    <script>
        let title = 'Arus Kas';
        let defaultLimitPage = 10;
        let totalPage = 1;
        let defaultAscending = 0;
        let defaultSearch = '';
        let customFilter = {};
        let selectOptions = [{
                id: '#f_toko',
                isUrl: '{{ route('master.toko') }}',
                placeholder: 'Pilih Toko'
            },
            {
                id: '#f_kategori',
                isUrl: '{{ route('master.aruskas.getKategori') }}',
                placeholder: 'Pilih Kategori'
            }
        ];
        let currentSortBy = 'tanggal';
        let currentOrder = 'desc';
        let currentAscending = 0;
        let currentPage = 1;
        let currentSearch = '';
        let currentFilter = {};
        let isLoading = false;
        let hasMorePages = true;
        let currentLimit = 30;
        let totalRowCount = 0;
        let skipCount = 0;

        async function getListData(limit = 30, page = 1, ascending = false, search = '', filter = {}, isAppend = false) {
            if (isLoading) return;
            isLoading = true;

            // 🔥 Tentukan nilai OFFSET (skip)
            if (!isAppend) {
                // Jika render/filter baru, hitung skip berdasarkan page (atau reset ke 0 jika page 1)
                skipCount = (page - 1) * limit;
                let skelRows = '';
                for (let i = 0; i < 8; i++) {
                    skelRows += `
                        <tr>
                            <td class="text-center"><span class="lk-skel" style="width:18px;"></span></td>
                            <td><span class="lk-skel" style="width:92px;"></span></td>
                            <td><span class="lk-skel" style="width:42px;"></span></td>
                            <td><span class="lk-skel" style="width:86px;"></span></td>
                            <td><span class="lk-skel" style="width:76px;"></span></td>
                            <td class="text-right"><span class="lk-skel" style="width:74px;"></span></td>
                            <td class="text-right"><span class="lk-skel" style="width:68px;"></span></td>
                            <td class="text-right"><span class="lk-skel" style="width:68px;"></span></td>
                            <td class="text-right"><span class="lk-skel" style="width:68px;"></span></td>
                            <td class="text-right"><span class="lk-skel" style="width:68px;"></span></td>
                            <td class="text-right"><span class="lk-skel" style="width:68px;"></span></td>
                            <td class="text-right"><span class="lk-skel" style="width:68px;"></span></td>
                            <td class="text-right"><span class="lk-skel" style="width:68px;"></span></td>
                            <td class="text-right"><span class="lk-skel" style="width:68px;"></span></td>
                        </tr>`;
                }
                $('#listData').html(skelRows);
            } else {
                // Jika scroll (isAppend = true), loader di-append di bawah tabel
                $('#listData').append(`
                    <tr id="loader-row">
                        <td colspan="14" class="text-center py-3">
                            <i class="fa fa-spinner fa-spin"></i> Memuat data lanjutan...
                        </td>
                    </tr>
                `);
            }

            try {
                let getDataRest = await renderAPI('GET', '{{ route('master.aruskas.get') }}', {
                    limit: limit,
                    skip: skipCount, // 🔥 Dikirim sebagai offset ke Backend Laravel
                    search: search,
                    ascending: ascending,
                    toko_id: {{ auth()->user()->toko_id }},
                    ...filter
                });

                $('#loader-row').remove();

                let backendResponse = getDataRest?.data;
                let rowList = backendResponse?.data;

                if (getDataRest && getDataRest.status == 200 && Array.isArray(rowList)) {
                    hasMorePages = backendResponse.has_more_pages;

                    // 🔥 Tambahkan skipCount sebanyak data yang BARU SAJA didapatkan
                    skipCount += rowList.length;

                    let handleDataArray = await Promise.all(
                        rowList.map(async item => await handleData(item))
                    );

                    await totalListData(backendResponse.data_total);

                    if (isAppend) {
                        let currentCount = $('#listData tr').length;
                        await appendListData(handleDataArray, currentCount);
                    } else {
                        await setListData(handleDataArray);
                    }
                }
            } catch (err) {
                $('#loader-row').remove();
                console.error("Error fetching data:", err);
            } finally {
                isLoading = false;
            }
        }

        // --------------------------------------------------------------------------
        // INFINITE SCROLL LISTENER (Sangat Adaptif)
        // --------------------------------------------------------------------------
        function setupInfiniteScroll() {
            // 1. Tangkap target scroll (bisa div container tabel atau window)
            let scrollTarget = $('.table-responsive').length ? $('.table-responsive') : $(window);

            scrollTarget.off('scroll').on('scroll', function() {
                let container = $(this);
                let scrollTop, innerHeight, scrollHeight;

                if (container.is(window)) {
                    scrollTop = $(window).scrollTop();
                    innerHeight = $(window).height();
                    scrollHeight = $(document).height();
                } else {
                    scrollTop = container.scrollTop();
                    innerHeight = container.innerHeight();
                    scrollHeight = container[0].scrollHeight;
                }

                // Trigger jika sisa scroll tinggal 150px dari bawah
                if ((scrollTop + innerHeight) >= (scrollHeight - 150)) {
                    if (hasMorePages && !isLoading) {
                        currentPage++;
                        getListData(currentLimit, currentPage, currentAscending, currentSearch, currentFilter,
                            true);
                    }
                }
            });
        }

        // Panggil sekali saat document ready / inisialisasi awal
        $(document).ready(function() {
            setupInfiniteScroll();
        });

        function generateRowHtml(element, index) {
            // Menangani kondisi jika fungsi handleData(item) mengembalikan objek bertingkat
            let row = element?.data ? element.data : element;
            let classCol = 'align-top text-dark text-wrap';

            return `
        <tr class="text-dark">
            <td class="${classCol} text-center">${index + 1}.</td>
            <td class="${classCol} td-data">${row.tgl}</td>
            <td class="${classCol} td-data">${row.subjek}</td>
            <td class="${classCol}">${row.kategori}</td>
            <td class="${classCol} td-data">${row.item}</td>
            <td class="${classCol} text-right">${row.nilai_transaksi}</td>
            <td class="${classCol} text-right">${row.kas_kecil_in}</td>
            <td class="${classCol} text-right">${row.kas_kecil_out}</td>
            <td class="${classCol} text-right">${row.kas_besar_in}</td>
            <td class="${classCol} text-right">${row.kas_besar_out}</td>
            <td class="${classCol} text-right">${row.piutang_in}</td>
            <td class="${classCol} text-right">${row.piutang_out}</td>
            <td class="${classCol} text-right">${row.hutang_in}</td>
            <td class="${classCol} text-right">${row.hutang_out}</td>
        </tr>`;
        }

        async function handleData(data) {

            return {
                id: data?.id ?? '-',
                tgl: data?.tgl,
                subjek: data?.subjek ?? '-',
                kategori: data?.kategori ?? '-',
                item: data?.item ?? '-',
                nilai_transaksi: data?.nilai_transaksi ?? 0,
                kas_kecil_in: data?.kas_kecil_in ?? 0,
                kas_kecil_out: data?.kas_kecil_out ?? 0,
                kas_besar_in: data?.kas_besar_in ?? 0,
                kas_besar_out: data?.kas_besar_out ?? 0,
                piutang_in: data?.piutang_in ?? 0,
                piutang_out: data?.piutang_out ?? 0,
                hutang_in: data?.hutang_in ?? 0,
                hutang_out: data?.hutang_out ?? 0
            };
        }

        async function setListData(dataList) {
            let getDataTable = '';
            dataList.forEach((element, index) => {
                getDataTable += generateRowHtml(element, index);
            });
            $('#listData').html(getDataTable);
            $('[data-toggle="tooltip"]').tooltip();
        }

        async function appendListData(dataList, startIndex) {
            let getDataTable = '';
            dataList.forEach((element, index) => {
                getDataTable += generateRowHtml(element, startIndex + index);
            });
            $('#listData').append(getDataTable);
            $('[data-toggle="tooltip"]').tooltip();
        }

        function setInputFilter() {
            const now = new Date();
            const year = now.getFullYear();
            const monthText = now.toLocaleString('id-ID', {
                month: 'long'
            });

            $('#time-report').html(
                `<i class="fa fa-calendar mr-1"></i><b>${title}</b> (Bulan <b class="text-primary">${monthText}</b> Tahun <b class="text-primary">${year}</b>)`
            );

            const bulanID = [
                "Januari", "Februari", "Maret", "April", "Mei", "Juni",
                "Juli", "Agustus", "September", "Oktober", "November", "Desember"
            ];

            flatpickr("#bulan_tahun", {
                plugins: [
                    new monthSelectPlugin({
                        shorthand: false,
                        dateFormat: "F Y",
                        theme: "light"
                    })
                ],
                disableMobile: true,
                locale: {
                    firstDayOfWeek: 1,
                    months: {
                        shorthand: bulanID,
                        longhand: bulanID
                    }
                },
                onReady: function(selectedDates, dateStr, instance) {
                    setTimeout(() => translateMonthPicker(), 10);
                    if (selectedDates.length > 0) {
                        instance.setDate(
                            `${bulanID[selectedDates[0].getMonth()]} ${selectedDates[0].getFullYear()}`,
                            false);
                    }
                },
                onChange: function(selectedDates, dateStr, instance) {
                    if (selectedDates.length > 0) {
                        instance.input.value =
                            `${bulanID[selectedDates[0].getMonth()]} ${selectedDates[0].getFullYear()}`;
                    }
                },
                onOpen: function() {
                    setTimeout(() => translateMonthPicker(), 10);
                }
            });
        }

        function translateMonthPicker() {
            const bulanID = [
                "Januari", "Februari", "Maret", "April", "Mei", "Juni",
                "Juli", "Agustus", "September", "Oktober", "November", "Desember"
            ];

            setTimeout(() => {
                $(".flatpickr-monthSelect-month").each(function(index) {
                    $(this).text(bulanID[index]);
                });
            }, 50);
        }

        async function totalListData(data) {
            let kas_kecil, kas_besar, piutang, hutang;

            if (data == null) {
                kas_kecil = {};
                kas_besar = {};
                piutang = {};
                hutang = {};
            } else {
                kas_kecil = data?.kas_kecil ?? {};
                kas_besar = data?.kas_besar ?? {};
                piutang = data?.piutang ?? {};
                hutang = data?.hutang ?? {};
            }

            function formatNumber(value) {
                return (value ?? 0).toLocaleString('id-ID');
            }

            $('#akhir_kas_kecil').html(formatNumber(kas_kecil.saldo_akhir));
            $('#berjalan_kas_kecil').html(formatNumber(kas_kecil.saldo_berjalan));
            $('#awal_kas_kecil').html(formatNumber(kas_kecil.saldo_awal));
            $('#total_kas_kecil_in').html(formatNumber(kas_kecil.kas_kecil_in));
            $('#total_kas_kecil_out').html(formatNumber(kas_kecil.kas_kecil_out));

            $('#akhir_kas_besar').html(formatNumber(kas_besar.saldo_akhir));
            $('#berjalan_kas_besar').html(formatNumber(kas_besar.saldo_berjalan));
            $('#awal_kas_besar').html(formatNumber(kas_besar.saldo_awal));
            $('#total_kas_besar_in').html(formatNumber(kas_besar.kas_besar_in));
            $('#total_kas_besar_out').html(formatNumber(kas_besar.kas_besar_out));

            $('#akhir_piutang').html(formatNumber(piutang.saldo_akhir));
            $('#berjalan_piutang').html(formatNumber(piutang.saldo_berjalan));
            $('#awal_piutang').html(formatNumber(piutang.saldo_awal));
            $('#total_piutang_in').html(formatNumber(piutang.piutang_in));
            $('#total_piutang_out').html(formatNumber(piutang.piutang_out));

            $('#akhir_hutang').html(formatNumber(hutang.saldo_akhir));
            $('#berjalan_hutang').html(formatNumber(hutang.saldo_berjalan));
            $('#awal_hutang').html(formatNumber(hutang.saldo_awal));
            $('#total_hutang_in').html(formatNumber(hutang.hutang_in));
            $('#total_hutang_out').html(formatNumber(hutang.hutang_out));
        }

        async function filterList() {
            function defaultTime(monthText, year) {
                const now = new Date();
                const yearDefault = now.getFullYear();
                const monthTextDefault = now.toLocaleString('id-ID', {
                    month: 'long'
                });
                $('#time-report').html(
                    `<i class="fa fa-calendar mr-1"></i><b>${title}</b> (Bulan <b class="text-primary">${monthText || monthTextDefault}</b> Tahun <b class="text-primary">${year || yearDefault}</b>)`
                );
            }

            document.getElementById('custom-filter').addEventListener('submit', async function(e) {
                e.preventDefault();

                let bulanTahun = document.getElementById("bulan_tahun").value.trim();

                let monthText = '',
                    year = '',
                    month = '';

                if (bulanTahun) {
                    let parts = bulanTahun.split(" ");
                    if (parts.length === 2) {
                        monthText = parts[0];
                        year = parts[1];
                        month = getMonthNumber(monthText);
                    }
                }

                customFilter = {
                    year: year || '',
                    month: month || '',
                };

                let selectedTokoIds = $('#f_toko').val();
                if (selectedTokoIds && selectedTokoIds.length > 0) {
                    customFilter['toko_selected'] = selectedTokoIds;
                }

                // TANGKAP FILTER KATEGORI (Mendukung Single / Multi-Select)
                let selectedKategori = $('#f_kategori').val();
                if (selectedKategori) {
                    customFilter['kategori'] = selectedKategori;
                }

                defaultSearch = $('.tb-search').val();
                currentPage = 1; // Reset halaman ke 1 saat submit filter

                await defaultTime(monthText, year);
                // IsAppend set to false (replace data)
                await getListData(defaultLimitPage, currentPage, defaultAscending, defaultSearch,
                    customFilter, false);
            });

            document.getElementById('tb-reset').addEventListener('click', async function() {
                $('#bulan_tahun').val('').trigger('change');
                $('#custom-filter select').val(null).trigger('change');
                $('.tb-search').val(''); // Reset input search juga
                skipCount = 0;
                customFilter = {};
                defaultSearch = '';
                currentPage = 1;

                // Reset Sorting
                currentSortBy = 'tanggal';
                currentOrder = 'desc';
                updateSortIcons();

                await defaultTime(null, null);
                await getListData(defaultLimitPage, currentPage, defaultAscending, defaultSearch,
                    customFilter, false);
            });

            // EVENT HANDLER UNTUK SORTING KOLOM
            $('.sortable').on('click', async function() {
                let field = $(this).data('sort-field');

                if (currentSortBy === field) {
                    currentOrder = currentOrder === 'asc' ? 'desc' : 'asc';
                } else {
                    currentSortBy = field;
                    currentOrder = 'asc';
                }

                updateSortIcons();
                currentPage = 1; // Reset ke page 1 jika sorting diubah
                await getListData(defaultLimitPage, currentPage, defaultAscending, defaultSearch,
                    customFilter, false);
            });
        }

        $('.table-responsive').off('scroll').on('scroll', async function() {
            let el = this;

            // Perhitungan murni posisi bawah elemen (tidak terpengaruh geseran horizontal)
            let isAtBottom = (el.scrollHeight - el.scrollTop) <= (el.clientHeight + 50);

            if (isAtBottom) {
                if (hasMorePages && !isLoading) {
                    currentPage++;

                    await getListData(
                        30,
                        currentPage,
                        defaultAscending,
                        defaultSearch,
                        customFilter,
                        true
                    );
                }
            }
        });

        // Hapus event lama, pasang event global yang mendeteksi window atau container utama tabel
        $(window).off('scroll.infiniteList').on('scroll.infiniteList', async function() {
            // Cek posisi scroll dari jendela browser / parent container utama
            let scrollHeight = $(document).height();
            let scrollTop = $(window).scrollTop();
            let clientHeight = $(window).height();

            // Jika sisa jarak dari bawah tinggal 100px
            if (scrollHeight - (scrollTop + clientHeight) <= 100) {
                if (hasMorePages && !isLoading) {
                    currentPage++;

                    await getListData(
                        30,
                        currentPage,
                        defaultAscending,
                        defaultSearch,
                        customFilter,
                        true // isAppend = true
                    );
                }
            }
        });

        function updateSortIcons() {
            $('.sortable').each(function() {
                let field = $(this).data('sort-field');
                let icon = $(this).find('.sort-icon');

                if (field === currentSortBy) {
                    if (currentOrder === 'asc') {
                        icon.attr('class', 'fa fa-sort-up sort-icon ml-1 text-primary');
                    } else {
                        icon.attr('class', 'fa fa-sort-down sort-icon ml-1 text-primary');
                    }
                } else {
                    icon.attr('class', 'fa fa-sort sort-icon ml-1 text-muted');
                }
            });
        }

        function getMonthNumber(monthName) {
            const monthNames = {
                "Januari": "1",
                "Februari": "2",
                "Maret": "3",
                "April": "4",
                "Mei": "5",
                "Juni": "6",
                "Juli": "7",
                "Agustus": "8",
                "September": "9",
                "Oktober": "10",
                "November": "11",
                "Desember": "12"
            };
            return monthNames[monthName] || '';
        }

        async function initPageLoad() {
            await setDynamicButton();
            await selectMulti(selectOptions);
            await setInputFilter();
            await getListData(defaultLimitPage, currentPage, defaultAscending, defaultSearch, customFilter);
            await searchList();
            await filterList();
        }
    </script>
@endsection
