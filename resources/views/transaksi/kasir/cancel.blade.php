@extends('layouts.main')

@section('title')
    Riwayat Cancel Nota
@endsection

@section('css')
    <link rel="stylesheet" href="{{ asset('css/table.css') }}">
    <link rel="stylesheet" href="{{ asset('css/daterange-picker.css') }}">
    <link rel="stylesheet" href="{{ asset('css/glossy.css') }}">
    <style>
        #daterange[readonly] {
            background-color: white !important;
            cursor: pointer !important;
            color: inherit !important;
        }

        @media (max-width: 768px) {
            #custom-filter {
                flex-direction: column;
            }

            #custom-filter input,
            #custom-filter button {
                width: 100%;
                margin-bottom: 10px;
            }
        }
    </style>
@endsection

@section('content')
    <div class="pcoded-main-container">
        <div class="pcoded-content pt-1 mt-1">
            @include('components.breadcrumbs')
            <div class="row">
                <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12 mb-2">
                    <div class="row">
                        <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12">
                            <div class="card shadow-sm border-0 m-0 rounded glossy-card bg-light h-100">
                                <div class="d-flex flex-row justify-content-between align-items-center p-3 flex-wrap">
                                    <h5 class="m-0">Riwayat Cancel Nota</h5>
                                    <div class="d-flex align-items-center" style="gap: 0.5rem;">
                                        <button
                                            class="btn-dynamic btn btn-md btn-outline-secondary d-flex align-items-center justify-content-center"
                                            type="button" data-toggle="collapse" data-target="#filter-collapse"
                                            aria-expanded="false" aria-controls="filter-collapse" data-container="body"
                                            data-toggle="tooltip" data-placement="top"
                                            style="flex: 0 0 45px; max-width: 45px;" title="Filter Data">
                                            <i class="fa fa-filter my-1"></i>
                                        </button>
                                    </div>
                                </div>
                                <hr class="m-0">
                                <div class="collapse" id="filter-collapse">
                                    <form id="custom-filter" class="p-3">
                                        <div class="d-flex flex-column flex-md-row justify-content-md-end align-items-md-center"
                                            style="gap: 1rem;">
                                            <div class="input-group w-25 w-md-auto filter-input">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text">
                                                        <i class="fa fa-calendar"></i>
                                                    </span>
                                                </div>
                                                <input class="form-control" type="text" id="daterange" name="daterange"
                                                    placeholder="Pilih rentang tanggal hapus">
                                            </div>
                                            <div class="d-flex justify-content-end" style="gap: 1rem;">
                                                <button class="btn btn-info" id="tb-filter" type="submit">
                                                    <i class="fa fa-magnifying-glass mr-1"></i>Cari
                                                </button>
                                                <button type="button" class="btn btn-secondary" id="tb-reset">
                                                    <i class="fa fa-rotate mr-1"></i>Reset
                                                </button>
                                            </div>
                                        </div>
                                    </form>
                                    <hr class="m-0">
                                </div>

                                <div class="d-flex flex-row justify-content-between align-items-center p-3 flex-wrap"
                                    style="gap: 0.5rem;">
                                    <select name="limitPage" id="limitPage" class="form-control"
                                        style="flex: 1 1 80px; max-width: 80px;">
                                        <option value="30">30</option>
                                        <option value="40">40</option>
                                        <option value="50">50</option>
                                        <option value="60">60</option>
                                        <option value="70">70</option>
                                        <option value="80">80</option>
                                        <option value="90">90</option>
                                        <option value="100">100</option>
                                        <option value="150">150</option>
                                        <option value="200">200</option>
                                    </select>
                                    <input class="tb-search form-control ms-auto" type="search" name="search"
                                        placeholder="Cari Nota / Barang / Member" aria-label="search"
                                        style="flex: 1 1 180px; max-width: 260px;">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12">
                            <div class="card shadow-sm border-0 m-0 rounded glossy-card bg-light h-100">
                                <div class="row overflow-auto" id="listData" style="max-height: 60vh;"></div>
                            </div>
                        </div>
                    </div>
                    <div class="row" id="paginateData">
                        <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12">
                            <div class="card shadow-sm border-0 m-0 rounded glossy-card bg-light h-100">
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
@endsection

@section('asset_js')
    <script src="{{ asset('js/moment.js') }}"></script>
    <script src="{{ asset('js/daterange-picker.js') }}"></script>
    <script src="{{ asset('js/daterange-custom.js') }}"></script>
    <script src="{{ asset('js/pagination.js') }}"></script>
@endsection

@section('js')
    <script>
        let defaultLimitPage = 30;
        let currentPage = 1;
        let totalPage = 1;
        let defaultAscending = 0;
        let defaultSearch = '';
        let customFilter = {};

        function escapeHtml(text) {
            if (text === null || text === undefined) return '';
            return String(text)
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }

        function renderStatusBadge(status) {
            const safeStatus = escapeHtml(status || '-');
            if (status === 'Bulan Ini') {
                return `<span class="badge badge-info">${safeStatus}</span>`;
            }
            if (status === 'Bulan Lalu') {
                return `<span class="badge badge-warning">${safeStatus}</span>`;
            }
            return `<span class="badge badge-danger">${safeStatus}</span>`;
        }

        async function getListData(limit = 30, page = 1, ascending = 0, search = '', customFilter = {}) {
            $('#listData').html(`
                <div class="col-12">
                    <div class="card shadow-sm border-0 m-0 rounded glossy-card bg-light h-100">
                        <div class="d-flex justify-content-center align-items-center py-5">
                            <div class="spinner-border text-primary" role="status">
                                <span class="sr-only">Loading...</span>
                            </div>
                        </div>
                    </div>
                </div>
            `);

            let params = {
                page: page,
                limit: limit,
                ascending: ascending,
                search: search,
                toko_id: {{ auth()->user()->toko_id }},
                role_id: {{ auth()->user()->role_id }},
                ...customFilter
            };

            let getDataRest = await renderAPI(
                'GET',
                '{{ route('tb.kasir.cancel') }}',
                params
            ).then(function(response) {
                return response;
            }).catch(function(error) {
                return error.response;
            });

            if (getDataRest && getDataRest.status == 200 && Array.isArray(getDataRest.data.data.item)) {
                const items = getDataRest.data.data.item;
                if (items.length === 0) {
                    $('#listData').html(`
                        <div class="col-12">
                            <div class="card shadow-sm border-0 m-0 rounded glossy-card bg-light h-100">
                                <div class="text-center my-4 text-muted" role="alert">
                                    Tidak ada data riwayat cancel nota.
                                </div>
                            </div>
                        </div>
                    `);
                    $('#countPage').text('0 - 0');
                    $('#totalPage').text('0');
                    $('#pagination-js').html('');
                    return;
                }

                await setListData(
                    items,
                    getDataRest.data.pagination,
                    getDataRest.data.data.total_qty ?? 0,
                    getDataRest.data.data.total_nominal ?? 'Rp 0'
                );
            } else {
                $('#listData').html(`
                    <div class="col-12">
                        <div class="card shadow-sm border-0 m-0 rounded glossy-card bg-light h-100">
                            <div class="text-center my-4 text-muted" role="alert">
                                Data tidak tersedia untuk ditampilkan.
                            </div>
                        </div>
                    </div>
                `);
                $('#countPage').text('0 - 0');
                $('#totalPage').text('0');
                $('#pagination-js').html('');
            }
        }

        async function setListData(dataList, pagination, totalQty, totalNominal) {
            totalPage = pagination.total_pages;
            currentPage = pagination.current_page;
            let display_from = ((defaultLimitPage * (currentPage - 1)) + 1);
            let display_to = Math.min(display_from + dataList.length - 1, pagination.total);
            let tdClass = 'text-wrap align-top';

            let html = `
                <div class="col-12">
                    <div class="card shadow-sm border-0 m-0 rounded glossy-card bg-light">
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover m-0">
                                    <thead class="glossy-thead">
                                        <tr>
                                            <th scope="col" class="${tdClass} text-center" style="width:4%">No</th>
                                            <th scope="col" class="${tdClass}" style="width:8%">Toko</th>
                                            <th scope="col" class="${tdClass}" style="width:18%">Nama Barang</th>
                                            <th scope="col" class="${tdClass} text-center" style="width:6%">Qty</th>
                                            <th scope="col" class="${tdClass} text-right" style="width:10%">Nominal</th>
                                            <th scope="col" class="${tdClass}" style="width:15%">Nota Transaksi</th>
                                            <th scope="col" class="${tdClass}" style="width:11%">Tgl Transaksi</th>
                                            <th scope="col" class="${tdClass}" style="width:11%">Member / Guest</th>
                                            <th scope="col" class="${tdClass}" style="width:14%">Informasi</th>
                                            <th scope="col" class="${tdClass} text-center" style="width:8%">Status</th>
                                        </tr>
                                    </thead>
                                    <thead>
                                        <tr>
                                            <th colspan="3" class="${tdClass}"></th>
                                            <th class="${tdClass} text-center"><span class="badge badge-primary">${totalQty || 0}</span></th>
                                            <th class="${tdClass} text-right"><span class="badge badge-primary">${escapeHtml(totalNominal || 'Rp 0')}</span></th>
                                            <th colspan="5"></th>
                                        </tr>
                                    </thead>
                                    <tbody>`;

            dataList.forEach((item, index) => {
                const number = display_from + index;
                const dihapusOleh = escapeHtml(item?.informasi?.dihapus_oleh ?? item?.dihapus_oleh ?? '-');
                const tanggalHapus = escapeHtml(item?.informasi?.tanggal_hapus ?? item?.tanggal_hapus ?? '-');
                const keterangan = item?.keterangan
                    ? `<div><small class="text-muted">Ket: ${escapeHtml(item.keterangan)}</small></div>`
                    : '';
                const tipeBadge = item?.tipe_hapus === 'nota'
                    ? `<span class="badge badge-light border text-secondary">Hapus Nota</span>`
                    : `<span class="badge badge-light border text-secondary">Hapus Detail</span>`;

                html += `
                    <tr class="glossy-tr">
                        <td class="${tdClass} text-center">${number}</td>
                        <td class="${tdClass}">${escapeHtml(item?.toko ?? '-')}</td>
                        <td class="${tdClass}">${escapeHtml(item?.nama_barang ?? '-')}</td>
                        <td class="${tdClass} text-center">${item?.qty ?? 0}</td>
                        <td class="${tdClass} text-right">${escapeHtml(item?.nominal ?? 'Rp 0')}</td>
                        <td class="${tdClass}">
                            <div class="font-weight-bold">${escapeHtml(item?.nota ?? '-')}</div>
                            ${tipeBadge}
                            ${keterangan}
                        </td>
                        <td class="${tdClass}">${escapeHtml(item?.tanggal_transaksi ?? '-')}</td>
                        <td class="${tdClass}">${escapeHtml(item?.member ?? 'Guest')}</td>
                        <td class="${tdClass}">
                            <div><small class="text-muted">Dihapus oleh:</small> <small class="font-weight-bold">${dihapusOleh}</small></div>
                            <div><small class="text-muted">Tgl hapus:</small> <small>${tanggalHapus}</small></div>
                        </td>
                        <td class="${tdClass} text-center">${renderStatusBadge(item?.status_cancel)}</td>
                    </tr>
                `;
            });

            html += `
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>`;

            $('#listData').html(html);
            $('#totalPage').text(pagination.total);
            $('#countPage').text(`${display_from} - ${display_to}`);
            $('[data-toggle="tooltip"]').tooltip();
            renderPagination();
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
                    start_date: $("#daterange").val() != '' ? startDate : '',
                    end_date: $("#daterange").val() != '' ? endDate : ''
                };

                defaultSearch = $('.tb-search').val();
                defaultLimitPage = $("#limitPage").val();
                currentPage = 1;

                await getListData(defaultLimitPage, currentPage, defaultAscending, defaultSearch, customFilter);
            });

            document.getElementById('tb-reset').addEventListener('click', async function() {
                $('#daterange').val('');
                customFilter = {};
                defaultSearch = $('.tb-search').val();
                defaultLimitPage = $("#limitPage").val();
                currentPage = 1;
                await getListData(defaultLimitPage, currentPage, defaultAscending, defaultSearch, customFilter);
            });
        }

        async function initPageLoad() {
            await Promise.all([
                getListData(defaultLimitPage, currentPage, defaultAscending, defaultSearch, customFilter),
                searchList(),
                filterList()
            ]);
        }
    </script>
@endsection
