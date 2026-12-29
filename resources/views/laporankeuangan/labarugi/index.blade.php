@extends('layouts.main')

@section('title')
    Laba Rugi
@endsection

@section('css')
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

        #bulan_tahun[readonly] {
            background-color: #ffffff;
            cursor: pointer;
            color: inherit;
        }

        .labarugi-card {
            width: 100%;
            max-width: 820px;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
        }

        .labarugi-table {
            width: 100%;
            table-layout: auto;
            font-size: 0.85rem;
            font-variant-numeric: tabular-nums;
            margin: 0 !important;
        }

        .labarugi-table td,
        .labarugi-table th {
            padding: 0.52rem 0.75rem;
            border-color: #e2e8f0;
            vertical-align: middle;
        }

        .labarugi-table .space-blank { width: 24px; }

        .labarugi-table td:nth-child(2) {
            word-break: break-word;
            white-space: normal;
        }

        .labarugi-table td:nth-child(3) {
            white-space: nowrap;
            min-width: 130px;
            font-weight: 600;
        }

        .labarugi-table tbody tr:hover td {
            background-color: #f0fdf4;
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

        @media (max-width: 575.98px) {
            .labarugi-table td,
            .labarugi-table th { padding: 0.45rem 0.5rem; font-size: 0.82rem; }
            .labarugi-table .space-blank { width: 12px; padding-left: 4px; padding-right: 4px; }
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
                            <span id="time-report" class="lk-period-badge font-weight-bold"></span>
                            <form id="custom-filter" class="d-flex align-items-center flex-wrap" style="gap: 0.45rem;">
                                <input type="text" id="bulan_tahun" class="form-control" style="width: 200px;"
                                    placeholder="Pilih Bulan & Tahun" readonly>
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
                        <div class="content py-3 px-2">
                            <div class="d-flex justify-content-center">
                                <div class="card labarugi-card m-0">
                                    <div class="table-responsive">
                                        <table class="table table-bordered labarugi-table">
                                            <tbody id="listData">
                                            </tbody>
                                        </table>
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
    <script src="{{ asset('js/pagination.js') }}"></script>
    <script src="{{ asset('js/flatpickr.js') }}"></script>
    <script src="{{ asset('js/month-select.js') }}"></script>
@endsection

@section('js')
    <script>
        let title = 'Laba Rugi';
        let defaultLimitPage = 10;
        let currentPage = 1;
        let totalPage = 1;
        let defaultAscending = 0;
        let defaultSearch = '';
        let customFilter = {};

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

        async function getListData(limit = 10, page = 1, ascending = 0, search = '', customFilter = {}) {
            let skelRows = '';
            for (let i = 0; i < 8; i++) {
                skelRows += `
                    <tr>
                        <td class="space-blank"></td>
                        <td><span class="lk-skel" style="width:${160 + (i % 3) * 45}px;"></span></td>
                        <td class="text-right"><span class="lk-skel" style="width:96px;"></span></td>
                    </tr>`;
            }
            $('#listData').html(skelRows);

            let filterParams = {};

            if (customFilter['month'] && customFilter['year']) {
                filterParams.month = customFilter['month'];
                filterParams.year = customFilter['year'];
            }

            let getDataRest = await renderAPI(
                    'GET',
                    '{{ route('master.labarugi.get') }}', {
                        page: page,
                        limit: limit,
                        ascending: ascending,
                        search: search,
                        toko_id: {{ auth()->user()->toko_id }},
                        ...filterParams
                    }
                ).then(response => response)
                .catch(error => error.response || {});

            if (getDataRest && getDataRest.status == 200 && Array.isArray(getDataRest.data.data)) {
                let handleDataArray = getDataRest.data.data.map(item => {
                    let kategori = item[0];
                    let items = item[1].map(subItem => [subItem[0], subItem[1]]);
                    return [kategori, items];
                });

                let handleDataTotalArray = (getDataRest.data.data_total ?? []).map(subItem => [subItem[0], subItem[1]]);

                await setListData(handleDataArray, handleDataTotalArray);
            } else {
                let errorMessage = getDataRest?.data?.message || 'Data gagal dimuat';
                let errorRow = `
                <tr class="text-dark">
                    <th class="text-center" colspan="${$('.tb-head th').length}"> ${errorMessage} </th>
                </tr>`;
                $('#listData').html(errorRow);
            }
        }

        async function setListData(dataList, dataTotalList) {
            let getDataTable = '';

            dataList.forEach(([kategori, items]) => {
                getDataTable += `<tr class="font-weight-bold"><td colspan="3">${kategori}</td></tr>`;

                items.forEach(([nama, nilai], index) => {
                    let isNegative = typeof nilai === 'string' ? nilai.includes('-') : parseFloat(
                        nilai) < 0;
                    let classBadge = isNegative ? 'text-danger' : '';
                    let isLastItem = index === items.length - 1 ? 'font-weight-bold' : '';

                    getDataTable += `
                    <tr class="${isLastItem}">
                        <td class="space-blank"></td>
                        <td>${nama}</td>
                        <td class="text-right ${classBadge}">${nilai}</td>
                    </tr>`;
                });
            });

            getDataTable += `<tr><td colspan="3" class="py-2"></td></tr>`;

            dataTotalList.forEach(([nama, nilai]) => {
                let isNegative = typeof nilai === 'string' ? nilai.includes('-') : parseFloat(nilai) < 0;
                let classBadge = isNegative ? 'text-danger' : '';

                getDataTable += `
                <tr class="font-weight-bold">
                    <td></td>
                    <td>${nama}</td>
                    <td class="text-right ${classBadge}">${nilai}</td>
                </tr>`;
            });

            $('#listData').html(getDataTable);
            $('[data-toggle="tooltip"]').tooltip();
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

                currentPage = 1;

                await defaultTime(monthText, year);
                await getListData(defaultLimitPage, currentPage, defaultAscending, defaultSearch,
                    customFilter);
            });

            document.getElementById('tb-reset').addEventListener('click', async function() {
                $('#bulan_tahun').val('').trigger('change');
                $('#custom-filter select').val(null).trigger('change');
                customFilter = {};
                defaultSearch = $('.tb-search').val();
                defaultLimitPage = $("#limitPage").val();
                currentPage = 1;

                await defaultTime(null, null);
                await getListData(defaultLimitPage, currentPage, defaultAscending, defaultSearch,
                    customFilter);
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
            await Promise.all([
                setInputFilter(),
                getListData(defaultLimitPage, currentPage, defaultAscending, defaultSearch, customFilter),
                filterList(),
            ]);
        }
    </script>
@endsection
