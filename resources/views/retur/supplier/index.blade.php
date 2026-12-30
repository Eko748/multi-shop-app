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
        #daterange[readonly] {
            background-color: white !important;
            cursor: pointer !important;
            color: inherit !important;
        }

        @media (max-width: 767.98px) {
            .filter-input {
                max-width: 100% !important;
            }
        }

        @media (min-width: 768px) {
            .filter-input {
                max-width: 300px;
            }
        }
    </style>
@endsection

@section('content')
    <div class="pcoded-main-container rs-page">
        <div class="pcoded-content pt-1 mt-1">
            @include('components.breadcrumbs')
            <div class="row">
                <div class="col-12">
                    <div class="card border shadow-sm m-0" style="border-radius: 10px; overflow: hidden;">
                        <!-- Single-Bar Toolbar (Matching Retur Member) -->
                        <div class="d-flex align-items-center justify-content-between flex-wrap px-3 py-2 bg-white border-bottom" style="gap: 0.65rem;">
                            <div class="d-flex align-items-center flex-wrap" style="gap: 0.5rem;">
                                <div class="d-inline-flex align-items-baseline px-3 py-1" style="gap: 0.4rem; border-radius: 8px; background: #f0f9ff; border: 1px solid #bae6fd; color: #0369a1; white-space: nowrap;">
                                    <span style="font-size: 0.65rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.04em; opacity: 0.85;">Total HPP</span>
                                    <strong id="rsTotalHpp" style="font-size: 1rem; font-weight: 800; font-variant-numeric: tabular-nums;">Rp 0</strong>
                                </div>
                                <div class="d-inline-flex align-items-baseline px-3 py-1" style="gap: 0.4rem; border-radius: 8px; background: linear-gradient(135deg, #059669 0%, #047857 100%); border: 1px solid #047857; color: #ffffff; box-shadow: 0 2px 6px rgba(5, 150, 105, 0.22); white-space: nowrap;">
                                    <span style="font-size: 0.65rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.04em; opacity: 0.88;">Total Refund</span>
                                    <strong id="rsTotalRefund" style="font-size: 1rem; font-weight: 800; font-variant-numeric: tabular-nums;">Rp 0</strong>
                                </div>
                            </div>

                            <div class="d-flex align-items-center flex-wrap" style="gap: 0.45rem;">
                                <select name="limitPage" id="limitPage" class="form-control"
                                    style="width: 72px; min-width: 72px; height: 38px; font-weight: 600;">
                                    <option value="30">30</option>
                                    <option value="50">50</option>
                                    <option value="100">100</option>
                                    <option value="200">200</option>
                                    <option value="300">300</option>
                                </select>
                                <div class="position-relative" style="width: 220px;">
                                    <i class="fa fa-search" style="position: absolute; left: 0.7rem; top: 50%; transform: translateY(-50%); color: #94a3b8; font-size: 0.78rem; pointer-events: none;"></i>
                                    <input class="tb-search form-control" type="search" name="search"
                                        placeholder="Cari suplier / tipe..." aria-label="search"
                                        style="height: 38px; padding-left: 2rem;">
                                </div>
                                <button
                                    class="btn-dynamic btn btn-outline-secondary d-inline-flex align-items-center justify-content-center m-0"
                                    type="button" data-toggle="collapse" data-target="#filter-collapse"
                                    aria-expanded="false" aria-controls="filter-collapse" data-container="body"
                                    data-toggle="tooltip" data-placement="top"
                                    style="height: 38px; width: 40px; border-radius: 7px;" title="Filter Data">
                                    <i class="fa fa-filter"></i>
                                </button>
                                <button type="button"
                                    class="btn btn-primary font-weight-bold d-inline-flex align-items-center justify-content-center m-0 px-3"
                                    id="btn-add-data" onclick="openAddModal()" data-container="body"
                                    data-toggle="tooltip" data-placement="top"
                                    style="height: 38px; border-radius: 7px; gap: 0.35rem;"
                                    title="Tambah Data {{ $menu[0] }}">
                                    <i class="fa fa-circle-plus"></i>
                                    <span class="d-none d-sm-inline">Tambah</span>
                                </button>
                            </div>
                        </div>

                        <!-- Filter Drawer -->
                        <div class="collapse border-bottom" id="filter-collapse" style="background: #f8fafc;">
                            <form id="custom-filter" class="px-3 py-2">
                                <div class="d-flex flex-column flex-md-row align-items-md-center" style="gap: 0.5rem;">
                                    <div class="input-group filter-input">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fa fa-calendar"></i></span>
                                        </div>
                                        <input class="form-control" type="text" id="daterange" name="daterange"
                                            placeholder="Pilih rentang tanggal">
                                    </div>
                                    <div class="d-flex" style="gap: 0.45rem;">
                                        <button class="btn btn-info font-weight-bold px-3" id="tb-filter" type="submit">
                                            <i class="fa fa-magnifying-glass mr-1"></i>Cari
                                        </button>
                                        <button type="button" class="btn btn-secondary font-weight-bold px-3" id="tb-reset">
                                            <i class="fa fa-rotate mr-1"></i>Reset
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>

                        <!-- Unified Table Body -->
                        <div id="listData"></div>

                        <!-- Unified Footer Pagination -->
                        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center px-3 py-2 border-top bg-white" id="paginateData" style="font-size: 0.8rem;">
                            <div class="text-center text-md-start mb-2 mb-md-0 text-muted">
                                Menampilkan <strong class="text-dark" id="countPage">0</strong> dari <strong class="text-dark" id="totalPage">0</strong> data
                            </div>
                            <nav class="text-center text-md-end">
                                <ul class="pagination justify-content-center justify-content-md-end m-0" id="pagination-js"></ul>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade dm-modal" id="modal-form" tabindex="-1" role="dialog" aria-labelledby="modalLabel"
        aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable" role="document">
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

    @include('retur.supplier.item')
    @include('retur.supplier.itemDetail')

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
