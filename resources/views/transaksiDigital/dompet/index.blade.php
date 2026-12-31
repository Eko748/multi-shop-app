@extends('layouts.main')

@section('title')
    {{ $menu[0] }}
@endsection

@section('css')
    <link rel="stylesheet" href="{{ asset('css/button-action.css') }}">
    <link rel="stylesheet" href="{{ asset('css/table.css') }}">
    <link rel="stylesheet" href="{{ asset('css/sweetalert2.css') }}">
    <link rel="stylesheet" href="{{ asset('css/glossy.css') }}">
@endsection

@section('content')
    <div class="pcoded-main-container dd-page">
        <div class="pcoded-content pt-1 mt-1">
            @include('components.breadcrumbs')
            <div class="row">
                <div class="col-lg-5 mb-2">
                    <div class="td-card h-100" id="tambahData">
                        <div class="td-toolbar">
                            <div class="td-toolbar-left">
                                <h5 class="td-title">Riwayat Top Up</h5>
                            </div>
                            <div class="td-toolbar-right">
                                <select name="limitPage" id="limitPage" class="form-control td-limit-select">
                                    <option value="10">10</option>
                                    <option value="20">20</option>
                                    <option value="30">30</option>
                                </select>
                                <input class="tb-search form-control td-search-input is-sm" type="search" name="search"
                                    placeholder="Cari..." aria-label="search">
                                <button type="button" class="td-btn-filter" onclick="openFilterModal()" title="Filter Data">
                                    <i class="fa fa-filter"></i>
                                </button>
                                <button type="button" class="td-btn-add add-data" onclick="openAddModal()"
                                    title="Tambah Data Saldo Digital">
                                    <i class="fa fa-circle-plus"></i>
                                    <span class="d-none d-sm-inline">Tambah</span>
                                </button>
                            </div>
                        </div>
                        <div class="td-list-wrap flex-grow-1" id="listData"></div>
                        <div class="td-footer" id="paginateData">
                            <div>Menampilkan <strong id="countPage">0</strong> / <strong id="totalPage">0</strong> data</div>
                            <nav><ul class="pagination pagination-sm justify-content-end m-0" id="pagination-js"></ul></nav>
                        </div>
                    </div>
                </div>
                <div class="col-lg-7 mb-2">
                    <div class="row">
                        <div class="col-12 mb-2">
                            <div class="td-card" id="tambahData3">
                                <div class="td-toolbar">
                                    <div class="td-toolbar-left">
                                        <h5 class="td-title">Item Non Fisik</h5>
                                    </div>
                                    <div class="td-toolbar-right">
                                        <select name="limitPage" id="limitPage3" class="form-control td-limit-select">
                                            <option value="10">10</option>
                                            <option value="20">20</option>
                                            <option value="30">30</option>
                                        </select>
                                        <input class="tb-search3 form-control td-search-input is-sm" type="search" name="search"
                                            placeholder="Cari..." aria-label="search">
                                        <button type="button" class="td-btn-filter" onclick="openFilterModal3()" title="Filter Data">
                                            <i class="fa fa-filter"></i>
                                        </button>
                                        <button type="button" class="td-btn-add add-data" onclick="openAddModal3()"
                                            title="Tambah Data Item Non Fisik">
                                            <i class="fa fa-circle-plus"></i>
                                            <span class="d-none d-sm-inline">Tambah</span>
                                        </button>
                                    </div>
                                </div>
                                <div class="td-list-wrap" id="listData3"></div>
                                <div class="td-footer" id="paginateData3">
                                    <div>Menampilkan <strong id="countPage3">0</strong> / <strong id="totalPage3">0</strong> data</div>
                                    <nav><ul class="pagination pagination-sm justify-content-end m-0" id="pagination-js3"></ul></nav>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 mb-2 mb-md-0">
                            <div class="td-card h-100" id="tambahData2">
                                <div class="td-toolbar">
                                    <div class="td-toolbar-left">
                                        <h5 class="td-title">Kategori Saldo</h5>
                                    </div>
                                    <div class="td-toolbar-right">
                                        <button type="button" class="td-btn-filter" onclick="openFilterModal2()" title="Filter Data">
                                            <i class="fa fa-filter"></i>
                                        </button>
                                        <button type="button" class="td-btn-add add-data" onclick="openAddModal2()"
                                            title="Tambah Data Kategori Saldo">
                                            <i class="fa fa-circle-plus"></i>
                                            <span class="d-none d-sm-inline">Tambah</span>
                                        </button>
                                    </div>
                                </div>
                                <div class="d-flex align-items-center justify-content-between px-2 py-2 border-bottom" style="gap: 0.4rem;">
                                    <select name="limitPage" id="limitPage2" class="form-control td-limit-select">
                                        <option value="10">10</option>
                                        <option value="20">20</option>
                                        <option value="30">30</option>
                                    </select>
                                    <input class="tb-search2 form-control td-search-input flex-grow-1" type="search" name="search"
                                        placeholder="Cari kategori..." aria-label="search" style="width:auto;">
                                </div>
                                <div class="td-list-wrap flex-grow-1" id="listData2"></div>
                                <div class="td-footer" id="paginateData2">
                                    <div><strong id="countPage2">0</strong> / <strong id="totalPage2">0</strong></div>
                                    <nav><ul class="pagination pagination-sm justify-content-end m-0" id="pagination-js2"></ul></nav>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="td-card h-100" id="tambahData4">
                                <div class="td-toolbar">
                                    <div class="td-toolbar-left">
                                        <h5 class="td-title">Tipe Item</h5>
                                    </div>
                                    <div class="td-toolbar-right">
                                        <button type="button" class="td-btn-filter" onclick="openFilterModal4()" title="Filter Data">
                                            <i class="fa fa-filter"></i>
                                        </button>
                                        <button type="button" class="td-btn-add add-data" onclick="openAddModal4()"
                                            title="Tambah Data Tipe Item">
                                            <i class="fa fa-circle-plus"></i>
                                            <span class="d-none d-sm-inline">Tambah</span>
                                        </button>
                                    </div>
                                </div>
                                <div class="d-flex align-items-center justify-content-between px-2 py-2 border-bottom" style="gap: 0.4rem;">
                                    <select name="limitPage" id="limitPage4" class="form-control td-limit-select">
                                        <option value="10">10</option>
                                        <option value="20">20</option>
                                        <option value="30">30</option>
                                    </select>
                                    <input class="tb-search4 form-control td-search-input flex-grow-1" type="search" name="search"
                                        placeholder="Cari tipe..." aria-label="search" style="width:auto;">
                                </div>
                                <div class="td-list-wrap flex-grow-1" id="listData4"></div>
                                <div class="td-footer" id="paginateData4">
                                    <div><strong id="countPage4">0</strong> / <strong id="totalPage4">0</strong></div>
                                    <nav><ul class="pagination pagination-sm justify-content-end m-0" id="pagination-js4"></ul></nav>
                                </div>
                            </div>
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
@endsection

@section('js')
    <script>
        let title = 'Saldo Digital';
        let defaultLimitPage = 10;
        let currentPage = 1;
        let totalPage = 1;
        let defaultAscending = 0;
        let defaultSearch = '';
        let customFilter = {};

        let title2 = 'Kategori Saldo';
        let defaultLimitPage2 = 10;
        let currentPage2 = 1;
        let totalPage2 = 1;
        let defaultAscending2 = 0;
        let defaultSearch2 = '';
        let customFilter2 = {};

        let title3 = 'Item Non Fisik';
        let defaultLimitPage3 = 10;
        let currentPage3 = 1;
        let totalPage3 = 1;
        let defaultAscending3 = 0;
        let defaultSearch3 = '';
        let customFilter3 = {};

        let title4 = 'Tipe Item';
        let defaultLimitPage4 = 10;
        let currentPage4 = 1;
        let totalPage4 = 1;
        let defaultAscending4 = 0;
        let defaultSearch4 = '';
        let customFilter4 = {};

        let selectOptions = [{
            id: '#dompet_kategori',
            isUrl: '{{ route('td.dompetKategori.getNama') }}',
            placeholder: `Pilih ${title2}`,
            isModal: '#modal-form',
        }, {
            id: '#tipe_item',
            isUrl: '{{ route('td.itemNonfisikTipe.getNama') }}',
            placeholder: `Pilih ${title4}`,
            isModal: '#modal-form',
        }, {
            id: '#kas_id',
            isUrl: '{{ route('total.kas') }}',
            placeholder: 'Pilih Kas',
            isModal: '#modal-form',
            isFilter: {
                toko_id: {{ auth()->user()->toko_id }}
            },
            extraFields: {
                jenis_id: 'jenis_id',
                tipe_kas: 'tipe_kas',
                saldo_kas: 'saldo_kas',
            }
        }];
    </script>

    @include('transaksiDigital.dompet.saldo')
    @include('transaksiDigital.dompet.kategori')
    @include('transaksiDigital.dompet.itemNonfisik')
    @include('transaksiDigital.dompet.itemNonfisikTipe')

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
            },
            getListData3: {
                fn: getListData3,
                getConfig: () => ({
                    limit: defaultLimitPage3,
                    page: currentPage3,
                    asc: defaultAscending3,
                    search: defaultSearch3,
                    filter: customFilter3
                }),
                setPage: (val) => currentPage3 = val,
                getTotalPage: () => totalPage3,
                setSearch: (val) => defaultSearch3 = val,
                setLimit: (val) => {
                    defaultLimitPage3 = val;
                }
            },
            getListData4: {
                fn: getListData4,
                getConfig: () => ({
                    limit: defaultLimitPage4,
                    page: currentPage4,
                    asc: defaultAscending4,
                    search: defaultSearch4,
                    filter: customFilter4
                }),
                setPage: (val) => currentPage4 = val,
                getTotalPage: () => totalPage4,
                setSearch: (val) => defaultSearch4 = val,
                setLimit: (val) => {
                    defaultLimitPage4 = val;
                }
            }
        };

        async function initPageLoad() {
            await Promise.all([
                getListData(defaultLimitPage, currentPage, defaultAscending, defaultSearch, customFilter),
                searchList(),
                getListData2(defaultLimitPage2, currentPage2, defaultAscending2, defaultSearch2, customFilter2),
                searchList('getListData2', '#limitPage2', '.tb-search2'),
                saveData2(),
                getListData3(defaultLimitPage3, currentPage3, defaultAscending3, defaultSearch3, customFilter3),
                searchList('getListData3', '#limitPage3', '.tb-search3'),
                saveData3(),
                getListData4(defaultLimitPage4, currentPage4, defaultAscending4, defaultSearch4, customFilter4),
                searchList('getListData4', '#limitPage4', '.tb-search4'),
                saveData4(),
            ])
        }
    </script>
@endsection
