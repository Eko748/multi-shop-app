@extends('layouts.main')

@section('title')
    Stok Barang
@endsection

@section('css')
    <link rel="stylesheet" href="{{ asset('css/button-action.css') }}">
    <link rel="stylesheet" href="{{ asset('css/table.css') }}">
    <link rel="stylesheet" href="{{ asset('css/sweetalert2.css') }}">
    <link rel="stylesheet" href="{{ asset('css/notyf.min.css') }}">
    <style>
        .sb-page > .pcoded-content { padding-top: 10px !important; }
        .sb-page .page-header { margin-top: 6px !important; margin-bottom: 10px !important; padding: 4px 0 !important; }

        .sb-card {
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 1px 4px rgba(15, 23, 42, 0.04);
        }

        .sb-toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            padding: 0.65rem 1rem;
            background: #ffffff;
            border-bottom: 1px solid #e2e8f0;
            flex-wrap: wrap;
        }

        .sb-toolbar-left,
        .sb-toolbar-right {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            flex-wrap: wrap;
        }

        .sb-summary-widget {
            display: inline-flex;
            align-items: center;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 9px;
            padding: 0.28rem 0.45rem;
            font-variant-numeric: tabular-nums;
        }

        .sb-summary-item {
            padding: 0.1rem 0.65rem;
        }

        .sb-summary-item + .sb-summary-item {
            border-left: 1px solid #cbd5e1;
        }

        .sb-summary-label {
            font-size: 0.65rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #64748b;
            display: block;
            line-height: 1.1;
        }

        .sb-summary-val {
            font-size: 0.96rem;
            font-weight: 800;
            color: #0f172a;
        }

        .sb-summary-val.is-hpp {
            color: #059669;
        }

        .sb-limit-select {
            width: 72px !important;
            min-width: 72px;
            font-weight: 600;
            padding: 0 0.45rem !important;
        }

        .sb-search-wrap {
            position: relative;
            width: 230px;
        }

        .sb-search-wrap i {
            position: absolute;
            left: 0.7rem;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 0.78rem;
            pointer-events: none;
        }

        .sb-search-wrap .form-control { padding-left: 2rem !important; width: 100%; }

        .sb-table {
            margin: 0 !important;
            font-size: 0.82rem;
        }

        .sb-table thead th {
            background: #f1f5f9 !important;
            color: #334155;
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.03em;
            padding: 0.55rem 0.6rem !important;
            border-bottom: 1px solid #cbd5e1 !important;
            white-space: nowrap;
            vertical-align: middle !important;
        }

        .sb-table tbody td {
            padding: 0.48rem 0.6rem !important;
            vertical-align: middle !important;
            border-bottom: 1px solid #e2e8f0;
            font-variant-numeric: tabular-nums;
        }

        .sb-table tbody tr:hover td {
            background-color: #f0fdf4 !important;
        }

        .sb-nama-col {
            min-width: 190px;
            max-width: 300px;
            width: 260px;
        }

        .sb-nama-wrap {
            display: flex;
            align-items: center;
            gap: 0.35rem;
            width: 100%;
            min-width: 0;
        }

        .sb-nama-text {
            flex: 1 1 auto;
            min-width: 0;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            line-height: 1.35;
        }

        .sb-nama-wrap.is-expanded {
            align-items: flex-start;
        }

        .sb-nama-wrap.is-expanded .sb-nama-text {
            white-space: normal;
            overflow-wrap: anywhere;
            word-break: break-word;
            text-overflow: clip;
        }

        .sb-nama-toggle {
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

        .sb-nama-toggle.is-visible {
            display: inline-flex;
        }

        .sb-nama-toggle:hover {
            background: #059669;
            border-color: #059669;
            color: #ffffff;
        }

        .sb-nama-wrap.is-expanded .sb-nama-toggle {
            background: #d1fae5;
            border-color: #10b981;
            color: #065f46;
            margin-top: 1px;
        }

        /* Level Harga Micro-Chips */
        .sb-level-chips {
            display: flex;
            flex-wrap: wrap;
            gap: 0.28rem;
        }

        .sb-level-chip {
            display: inline-flex;
            align-items: center;
            gap: 0.25rem;
            padding: 0.14rem 0.42rem;
            border-radius: 5px;
            background: #f1f5f9;
            border: 1px solid #e2e8f0;
            font-size: 0.72rem;
            color: #334155;
            line-height: 1.2;
            white-space: nowrap;
        }

        .sb-level-chip strong {
            color: #0f172a;
            font-weight: 700;
        }

        /* Modern Action Buttons */
        .sb-act-btn {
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

        .sb-act-btn i { font-size: 0.74rem; line-height: 1; }

        .sb-act-hpp { background: #ecfdf5; border-color: #a7f3d0; color: #047857 !important; }
        .sb-act-hpp:hover { background: #059669; border-color: #059669; color: #ffffff !important; }

        .sb-act-detail { background: #f0f9ff; border-color: #bae6fd; color: #0369a1 !important; }
        .sb-act-detail:hover { background: #0284c7; border-color: #0284c7; color: #ffffff !important; }

        .sb-act-edit { background: #fffbeb; border-color: #fde68a; color: #b45309 !important; }
        .sb-act-edit:hover { background: #d97706; border-color: #d97706; color: #ffffff !important; }

        .sb-act-del { background: #fef2f2; border-color: #fecaca; color: #b91c1c !important; }
        .sb-act-del:hover { background: #dc2626; border-color: #dc2626; color: #ffffff !important; }

        /* Shimmer Skeleton */
        .sb-skel {
            display: inline-block;
            height: 14px;
            border-radius: 5px;
            background: linear-gradient(90deg, #e2e8f0 25%, #f1f5f9 50%, #e2e8f0 75%);
            background-size: 200% 100%;
            animation: sb-shimmer 1.2s ease-in-out infinite;
            vertical-align: middle;
        }

        .sb-skel-btn { height: 26px; width: 54px; border-radius: 6px; }

        @keyframes sb-shimmer {
            0% { background-position: 200% 0; }
            100% { background-position: -200% 0; }
        }

        /* Modal Detail & Scroll Sections */
        .scroll-section {
            max-height: 300px;
            overflow-y: auto;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            padding: 0.6rem;
            background-color: #f8fafc;
        }

        .scroll-section table { margin-bottom: 0; font-size: 0.82rem; font-variant-numeric: tabular-nums; }
        .section-title { font-weight: 700; font-size: 0.82rem; color: #334155; text-transform: uppercase; letter-spacing: 0.03em; margin-bottom: 0.45rem; }
        .divider-col { border-right: 1px solid #e2e8f0; }

        .sb-footer {
            padding: 0.55rem 1rem;
            border-top: 1px solid #e2e8f0;
            background: #ffffff;
            font-size: 0.8rem;
            color: #475569;
        }

        @media (max-width: 768px) {
            .modal-dialog { max-width: 100%; margin: 0; }
            .divider-col { border-right: none; border-bottom: 1px solid #e2e8f0; padding-bottom: 0.75rem; margin-bottom: 0.75rem; }
            .sb-search-wrap { width: 100%; }
        }

        @media (min-width: 769px) {
            .modal-dialog { max-width: 90%; }
        }
    </style>
@endsection

@section('content')
    <div class="pcoded-main-container sb-page">
        <div class="pcoded-content pt-1 mt-1">
            @include('components.breadcrumbs')
            <div class="row">
                <div class="col-xl-12">
                    <div class="card sb-card m-0">
                        <div class="sb-toolbar">
                            <div class="sb-toolbar-left">
                                <div id="summaryWidget" class="sb-summary-widget">
                                    <!-- TOTAL STOK + DROPDOWN PER JENIS -->
                                    <div class="sb-summary-item dropdown">
                                        <span class="sb-summary-label">
                                            Total Stok
                                            <i class="fa fa-caret-down text-primary ml-1"
                                                id="dropdownJenisBtn" data-toggle="dropdown" aria-haspopup="true"
                                                aria-expanded="false" title="Lihat pecahan per jenis barang"
                                                style="cursor: pointer;"></i>
                                        </span>
                                        <span id="totalQtyVal" class="sb-summary-val">
                                            <span class="sb-skel" style="width:68px;"></span>
                                        </span>
                                        <div class="dropdown-menu dropdown-menu-left shadow-lg p-3 border-0 mt-2"
                                            aria-labelledby="dropdownJenisBtn"
                                            style="min-width: 280px; max-height: 300px; overflow-y: auto;">
                                            <h6 class="dropdown-header px-0 font-weight-bold border-bottom pb-2 mb-2">
                                                <i class="fa fa-boxes mr-1 text-primary"></i> Pecahan Per Jenis Barang
                                            </h6>
                                            <div id="listPecahanJenis">
                                                <div class="text-center text-muted p-2">
                                                    <i class="fa fa-spinner fa-spin"></i> Memuat...
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    @if (Auth::user()->role_id == 1)
                                        <div class="sb-summary-item">
                                            <span class="sb-summary-label">Total Nilai HPP</span>
                                            <span id="totalHppVal" class="sb-summary-val is-hpp">
                                                <span class="sb-skel" style="width:110px;"></span>
                                            </span>
                                        </div>
                                    @endif
                                </div>
                                <a href="{{ route('transaksi.pembelianbarang.index') }}" class="btn btn-primary font-weight-bold"
                                    style="height: 38px; border-radius: 7px; display: inline-flex; align-items: center; gap: 0.35rem;"
                                    data-container="body" data-toggle="tooltip" data-placement="top"
                                    title="Tambah Data Stok Barang">
                                    <i class="fa fa-circle-plus"></i> Tambah
                                </a>
                            </div>

                            <div class="sb-toolbar-right">
                                <select name="limitPage" id="limitPage" class="form-control sb-limit-select"
                                    title="Jumlah baris per halaman">
                                    <option value="10">10</option>
                                    <option value="20">20</option>
                                    <option value="30">30</option>
                                </select>
                                <div class="sb-search-wrap">
                                    <i class="fa fa-search"></i>
                                    <input id="tb-search" class="tb-search form-control" type="search"
                                        name="search" placeholder="Cari barang..." aria-label="search">
                                </div>
                            </div>
                        </div>
                        <div class="content">
                            <div class="card-body p-0">
                                <div class="table-responsive table-scroll-wrapper">
                                    <table class="table table-hover sb-table">
                                        <thead>
                                            <tr class="tb-head">
                                                <th class="text-center text-wrap align-middle" style="width: 44px;">No</th>
                                                <th class="text-wrap align-middle">Group</th>
                                                <th class="text-wrap align-middle sb-nama-col">Nama Barang</th>
                                                <th class="text-wrap align-middle text-center">
                                                    Stok
                                                    <button class="btn btn-link p-0 ml-1" id="sortAscStock" title="Urutkan Terkecil" style="font-size: 0.7rem;">▲</button>
                                                    <button class="btn btn-link p-0" id="sortDescStock" title="Urutkan Terbesar" style="font-size: 0.7rem;">▼</button>
                                                </th>
                                                @if (Auth::user()->role_id == 1)
                                                    <th class="text-wrap align-middle text-right">HPP Baru</th>
                                                @endif
                                                <th class="text-wrap align-middle">Level Harga</th>
                                                <th class="text-center text-wrap align-middle">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody id="listData">
                                        </tbody>
                                    </table>
                                </div>
                                <div class="sb-footer d-flex flex-column flex-md-row justify-content-between align-items-center">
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

    <div class="modal fade" id="modal-form" tabindex="-1" role="dialog" aria-labelledby="modalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalLabel"><i class="fa fa-edit mr-1"></i>Form Pengurangan Stok Barang
                    </h5>
                    <button type="button" class="btn-close reset-all close" data-bs-dismiss="modal"
                        aria-label="Close"><i class="fa fa-xmark"></i></button>
                </div>
                <div class="modal-body card-body">
                    <div class="mb-2">
                        <div class="alert alert-light border mb-2">
                            <div class="row">
                                <div class="col-md-12 mb-2">
                                    <label>Barang</label>
                                    <h5 id="label_barang"></h5>
                                </div>
                                <div class="col-md-6 mb-2">
                                    <label>Status</label>
                                    <select id="status" class="form-control form-control-sm">
                                        <option value="hilang">Barang Hilang</option>
                                        <option value="mati">Barang Mati/Rusak</option>
                                    </select>
                                </div>
                                <div class="col-md-6 mb-2">
                                    <label>Pesan</label>
                                    <input type="text" id="input-pesan" class="form-control form-control-sm"
                                        placeholder="Keterangan pengurangan stok">
                                </div>
                            </div>
                        </div>
                        <div class="scroll-section">
                            <div class="section-title">Detail Barang</div>
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped">
                                    <thead class="thead-light">
                                        <tr class="tb-head">
                                            <th class="text-center">No.</th>
                                            <th class="text-center">Tanggal Masuk</th>
                                            <th class="text-center">Stok</th>
                                            <th class="text-right">Harga Beli</th>
                                            <th class="text-right">Riwayat Hpp</th>
                                            <th>Input Stok Bermasalah</th>
                                        </tr>
                                    </thead>
                                    <tbody id="detailStockBarang"></tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" aria-label="Close"><i
                            class="fa fa-times mr-1"></i>Tutup</button>
                    <button type="submit" form="form-data" class="btn btn-success" id="save-btn">Simpan</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('asset_js')
    <script src="{{ asset('js/pagination.js') }}"></script>
    <script src="{{ asset('js/notyf.min.js') }}"></script>
@endsection

@section('js')
    <script>
        let title = 'Stok Barang';
        let defaultLimitPage = 10;
        let currentPage = 1;
        let totalPage = 1;
        let defaultAscending = 0;
        let defaultSearch = '';
        let customFilter = {};
        let notyf = new Notyf({
            duration: 3000,
            position: {
                x: 'center',
                y: 'top',
            }
        });

        async function getSummaryData(search = '') {
            $('#totalQtyVal').html('<i class="fa fa-spinner fa-spin"></i>');
            if ($('#totalHppVal').length) {
                $('#totalHppVal').html('<i class="fa fa-spinner fa-spin"></i>');
            }
            $('#listPecahanJenis').html(
                '<div class="text-center text-muted p-2"><i class="fa fa-spinner fa-spin"></i> Memuat...</div>');

            try {
                let response = await renderAPI(
                    'GET',
                    '{{ route('sb.summary') }}', {
                        toko_id: {{ auth()->user()->toko_id }},
                        search: search
                    }
                );

                if (response && response.status == 200 && response.data.data) {
                    let resData = response.data.data;
                    $('#totalQtyVal').text(resData.total_qty + ' Pcs');

                    if ($('#totalHppVal').length) {
                        $('#totalHppVal').text(resData.total_hpp);
                    }

                    // ==========================================
                    // RENDER ITEM PECAHAN PER JENIS DROPDOWN
                    // ==========================================
                    let isRoleAdmin = {{ Auth::user()->role_id == 1 ? 'true' : 'false' }};
                    let htmlList = '';

                    if (Array.isArray(resData.per_jenis) && resData.per_jenis.length > 0) {
                        htmlList +=
                            '<table class="table table-sm table-hover table-borderless mb-0" style="font-size: 12px;">';
                        htmlList += '<tbody>';

                        resData.per_jenis.forEach(item => {
                            htmlList += `
                        <tr class="border-bottom">
                            <td class="font-weight-bold text-left align-middle px-1 py-2">${item.nama_jenis}</td>
                            <td class="text-right align-middle px-1 py-2">
                                <span class="badge badge-primary px-2 py-1">${item.qty} Pcs</span>
                            </td>
                            ${isRoleAdmin ? `<td class="text-right align-middle px-1 py-2 text-success font-weight-bold">${item.total_hpp}</td>` : ''}
                        </tr>
                    `;
                        });

                        htmlList += '</tbody></table>';
                    } else {
                        htmlList = '<div class="text-center text-muted py-2 small">Tidak ada data jenis barang.</div>';
                    }

                    $('#listPecahanJenis').html(htmlList);

                } else {
                    $('#totalQtyVal').text('0 Pcs');
                    if ($('#totalHppVal').length) $('#totalHppVal').text('Rp 0');
                    $('#listPecahanJenis').html(
                        '<div class="text-center text-muted py-2 small">Gagal memuat data.</div>');
                }
            } catch (error) {
                $('#totalQtyVal').text('0 Pcs');
                if ($('#totalHppVal').length) $('#totalHppVal').text('Rp 0');
                $('#listPecahanJenis').html('<div class="text-center text-muted py-2 small">Terjadi kesalahan.</div>');
            }
        }

        // Tutup Popover jika klik di luar widget
        $(document).on('click', function(e) {
            if ($(e.target).data('toggle') !== 'popover' && $(e.target).parents('.popover.show').length === 0) {
                $('#btnDetailJenis').popover('hide');
            }
        });

        // Update fungsi getListData Anda untuk memanggil getSummaryData
        function escapeHtmlSb(str) {
            return String(str ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#39;');
        }

        function syncSbNamaOverflowButtons() {
            document.querySelectorAll('#listData .sb-nama-wrap').forEach((wrap) => {
                const textEl = wrap.querySelector('.sb-nama-text');
                const btn = wrap.querySelector('.sb-nama-toggle');
                if (!textEl || !btn) return;
                if (wrap.classList.contains('is-expanded')) {
                    btn.classList.add('is-visible');
                    return;
                }
                btn.classList.toggle('is-visible', textEl.scrollWidth > textEl.clientWidth + 1);
            });
        }

        $(document).off('click', '.sb-nama-toggle').on('click', '.sb-nama-toggle', function(e) {
            e.stopPropagation();
            const $btn = $(this);
            const $wrap = $btn.closest('.sb-nama-wrap');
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

        let sbResizeTimer = null;
        $(window).on('resize', function() {
            clearTimeout(sbResizeTimer);
            sbResizeTimer = setTimeout(syncSbNamaOverflowButtons, 150);
        });

        function renderSkeletonRows(rowCount = 10) {
            const count = Math.min(Math.max(parseInt(rowCount, 10) || 10, 5), 15);
            const isAdmin = {{ Auth::user()->role_id == 1 ? 'true' : 'false' }};
            let rows = '';
            for (let i = 0; i < count; i++) {
                rows += `
                    <tr>
                        <td class="text-center"><span class="sb-skel" style="width:18px;"></span></td>
                        <td><span class="sb-skel" style="width:36px;"></span></td>
                        <td><span class="sb-skel" style="width:160px;"></span></td>
                        <td class="text-center"><span class="sb-skel" style="width:28px;"></span></td>
                        ${isAdmin ? '<td class="text-right"><span class="sb-skel" style="width:74px;"></span></td>' : ''}
                        <td><span class="sb-skel" style="width:240px;"></span></td>
                        <td class="text-center">
                            <div class="d-flex justify-content-center" style="gap:0.3rem;">
                                <span class="sb-skel sb-skel-btn"></span>
                                <span class="sb-skel sb-skel-btn"></span>
                                <span class="sb-skel sb-skel-btn"></span>
                                <span class="sb-skel sb-skel-btn"></span>
                            </div>
                        </td>
                    </tr>`;
            }
            return rows;
        }

        async function getListData(limit = 10, page = 1, ascending = 0, search = '', customFilter = {}) {
            $('#listData').html(renderSkeletonRows(limit));

            // Panggil API summary secara paralel
            getSummaryData(search);

            let filterParams = {};

            let getDataRest = await renderAPI(
                'GET',
                '{{ route('sb.get') }}', {
                    page: page,
                    limit: limit,
                    ascending: ascending,
                    search: search,
                    toko_id: {{ auth()->user()->toko_id }},
                    ...filterParams
                }
            ).then(function(response) {
                return response;
            }).catch(function(error) {
                let resp = error.response;
                return resp;
            });

            if (getDataRest && getDataRest.status == 200 && Array.isArray(getDataRest.data.data)) {
                let handleDataArray = await Promise.all(
                    getDataRest.data.data.map(async item => await handleData(item))
                );
                await setListData(handleDataArray, getDataRest.data.pagination);
            } else {
                errorMessage = getDataRest?.data?.message;
                let errorRow = `
                    <tr class="text-dark">
                        <th class="text-center" colspan="${$('.tb-head th').length}"> ${errorMessage} </th>
                    </tr>`;
                $('#listData').html(errorRow);
                $('#countPage').text("0 - 0");
                $('#totalPage').text("0");
            }
        }

        async function handleData(data) {
            let levelChips = '';
            if (data.level_harga && typeof data.level_harga === 'object') {
                levelChips = Object.entries(data.level_harga).map(([key, value]) => {
                    return `<span class="sb-level-chip">${key}: <strong>${value}</strong></span>`;
                }).join('');
            }

            let level_harga_html = `<div class="sb-level-chips">${levelChips || '-'}</div>`;

            let detail_button = `
            <button type="button" id="detail-${data.id}" class="sb-act-btn sb-act-detail detail-data atur-harga-btn"
                data-id='${data.id}' data-id-barang='${data.id_barang}' data-container="body" data-toggle="tooltip" data-placement="top"
                title="Detail ${title}: ${data.nama_barang}"
                onclick="showModal(${data.id_barang}, '${btoa(encodeURIComponent(data.nama_barang))}', '${data.hpp_baru ?? 0}')">
                <i class="fa fa-book"></i>
                <span>Detail</span>
            </button>`;

            let edit_button = `
            <button type="button" id="kosong-${data.id}" class="sb-act-btn sb-act-del detail-data atur-harga-btn"
                data-container="body" data-toggle="tooltip" data-placement="top"
                title="Kosongkan ${title}: ${data.nama_barang}"
                onclick="editData('${encodeURIComponent(JSON.stringify(data))}')">
                <i class="fa fa-rotate"></i>
                <span>Kosong</span>
            </button>`;

            let stock_button = `
            <button type="button" class="sb-act-btn sb-act-edit edit-data"
                onClick="openEditModal('${encodeURIComponent(JSON.stringify(data))}')"
                title="Edit ${title}: ${data.nama_barang}">
                <i class="fa fa-edit"></i>
                <span>Edit</span>
            </button>`;

            let hpp_button = `
            <button type="button" id="hpp-${data.id}" class="sb-act-btn sb-act-hpp hpp-data atur-harga-btn"
                data-container="body" data-toggle="tooltip" data-placement="top"
                title="Edit HPP ${title}: ${data.nama_barang}"
                onclick="editHpp('${encodeURIComponent(JSON.stringify(data))}')">
                <i class="fa fa-wallet"></i>
                <span>HPP</span>
            </button>`;

            return {
                id: data?.id ?? '-',
                nama_toko_group: data?.nama_toko_group ?? '-',
                barcode: data?.barcode ?? '-',
                nama_barang: data?.nama_barang ?? '-',
                stock: data?.stock ?? '-',
                hpp_baru: data?.hpp_baru,
                warning: data?.warning,
                level_harga: level_harga_html,
                detail_button,
                edit_button,
                stock_button,
                hpp_button
            };
        }

        async function setListData(dataList, pagination) {
            totalPage = pagination.total_pages;
            currentPage = pagination.current_page;

            let display_from = ((defaultLimitPage * (currentPage - 1)) + 1);
            let display_to = Math.min(display_from + dataList.length - 1, pagination.total);

            let getDataTable = '';
            let classCol = 'align-center text-dark text-wrap';

            dataList.forEach((element, index) => {

                const warningClass = element.warning ?
                    'table-danger' :
                    '';

                const namaHtml = element.nama_barang && element.nama_barang !== '-'
                    ? `<div class="sb-nama-wrap">
                            <span class="sb-nama-text" title="${escapeHtmlSb(element.nama_barang)}">${escapeHtmlSb(element.nama_barang)}</span>
                            <button type="button" class="sb-nama-toggle" title="Tampilkan nama lengkap" aria-label="Tampilkan nama lengkap">
                                <i class="fa fa-chevron-down"></i>
                            </button>
                       </div>`
                    : '-';

                getDataTable += `
                <tr class="text-dark ${warningClass}">
                    <td class="${classCol} text-center">${display_from + index}.</td>
                    <td class="${classCol} text-nowrap">${element.nama_toko_group}</td>
                    <td class="align-middle text-dark sb-nama-col">${namaHtml}</td>
                    <td class="${classCol} text-center text-nowrap">${element.stock}</td>

                    @if (Auth::user()->role_id == 1)
                    <td class="${classCol} text-right text-nowrap">${element.hpp_baru}</td>
                    @endif

                    <td class="${classCol}">${element.level_harga}</td>

                    <td class="${classCol}">
                        <div class="d-flex justify-content-center w-100">
                            <div class="hovering p-1">
                                ${element.hpp_button}
                            </div>
                            <div class="hovering p-1">
                                ${element.detail_button}
                            </div>
                            <div class="hovering p-1">
                                ${element.stock_button}
                            </div>
                            <div class="hovering p-1">
                                ${element.edit_button}
                            </div>
                        </div>
                    </td>
                </tr>`;
            });

            $('#listData').html(getDataTable);
            $('#totalPage').text(pagination.total);
            $('#countPage').text(`${display_from} - ${display_to}`);
            $('[data-toggle="tooltip"]').tooltip();
            syncSbNamaOverflowButtons();
            requestAnimationFrame(syncSbNamaOverflowButtons);

            renderPagination();
        }

        async function openEditModal(encodedData) {
            try {
                let item = JSON.parse(decodeURIComponent(encodedData));

                const resp = await renderAPI('GET', '{{ route('sb.getDetail') }}', {
                    barang_id: item.id_barang
                }).then(r => r).catch(e => e
                    .response);

                if (resp.status !== 200) {
                    notyf.error(resp.data?.message || 'Gagal memuat data stok barang.');
                    return;
                }

                const stokData = resp.data.data;

                await renderTabDetailStockBarang(item.id_barang, '#detailStockBarang');
                let currentStock = item.stock;

                $('#label_barang').text(item.nama_barang);
                $('#maks-stock').text(currentStock);
                $('#input-pesan').val('');
                $('#stock')
                    .val(currentStock)
                    .attr('max', currentStock)
                    .attr('min', 0);

                $('#stock').on('input', function() {
                    const max = parseInt($(this).attr('max'), 10);
                    const value = parseInt($(this).val(), 10);
                    if (value > max) {
                        $(this).val(max);
                        notificationAlert('warning', 'Peringatan', 'Stok tidak boleh melebihi stok saat ini.');
                    }
                });

                saveData(encodedData);

                $('#save-btn')
                    .removeClass('btn-success')
                    .addClass('btn-primary')
                    .prop('disabled', false)
                    .html('<i class="fa fa-edit mr-1"></i>Update');

                $('#modal-form').modal('show');
            } catch (e) {
                notificationAlert('info', 'Pemberitahuan', 'Terjadi kesalahan saat memuat data untuk diedit.');
            }
        }

        async function saveData(encodedData) {
            $(document).on("click", "#save-btn", async function(e) {
                e.preventDefault();

                let data = JSON.parse(decodeURIComponent(encodedData));

                const btn = $(this);
                const saveButton = this;

                const status = $('#status').val(); // hilang/mati/rusak
                const message = $('#input-pesan').val();

                // Ambil semua input reduce-stock
                const stockReductions = [];
                document.querySelectorAll('.reduce-stock').forEach(input => {
                    const qty = parseInt(input.value, 10);
                    if (qty > 0) { // hanya yang ada pengurangan
                        stockReductions.push({
                            stock_barang_batch_id: input.dataset.id,
                            status: status,
                            qty: qty
                        });
                    }
                });

                if (stockReductions.length === 0) {
                    notificationAlert('info', 'Peringatan', 'Tidak ada stok yang dikurangi.');
                    return;
                }

                const payload = {
                    stock_barang_id: data.id,
                    user_id: {{ auth()->user()->id }},
                    toko_id: {{ auth()->user()->toko_id }},
                    message: message,
                    reductions: stockReductions
                };

                if (saveButton.disabled) return;

                swal({
                    title: "Konfirmasi",
                    text: `Apakah Anda yakin ingin menyimpan perubahan stok ini?`,
                    type: "question",
                    showCancelButton: true,
                    confirmButtonColor: '#2ecc71',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Ya, Simpan',
                    cancelButtonText: 'Batal',
                    reverseButtons: true,
                }).then(async (willSave) => {
                    if (!willSave) return;

                    saveButton.disabled = true;
                    const originalContent = btn.data('original-content') || btn.html();
                    btn.data('original-content', originalContent);
                    btn.html(
                        `<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Menyimpan`
                    );

                    loadingPage(true);

                    try {
                        const response = await renderAPI('PUT',
                            '{{ route('sb.updateStock') }}', payload);
                        loadingPage(false);

                        if (response.status >= 200 && response.status < 300) {
                            notificationAlert('success', 'Pemberitahuan', response.data
                                .message || 'Data berhasil disimpan.');
                            isDataSaved = true;

                            setTimeout(async function() {
                                await getListData(defaultLimitPage, currentPage,
                                    defaultAscending, defaultSearch,
                                    customFilter);
                            }, 500);

                            setTimeout(() => {
                                $('#modal-form').modal('hide');
                            }, 500);
                        } else {
                            notificationAlert('info', 'Pemberitahuan', response.data.message ||
                                'Terjadi kesalahan saat menyimpan.');
                            saveButton.disabled = false;
                            btn.html(btn.data('original-content'));
                        }
                    } catch (error) {
                        loadingPage(false);
                        notificationAlert('error', 'Kesalahan', error?.response?.data
                            ?.message || 'Terjadi kesalahan saat menyimpan data.');
                        saveButton.disabled = false;
                        btn.html(btn.data('original-content'));
                    }
                });
            });
        }

        async function showModal(id_barang, encoded_nama_barang, hpp_baru) {
            const nama_barang = decodeURIComponent(atob(encoded_nama_barang));
            const modalId = '#dynamicModal';
            const modalTitle = `${nama_barang} : ${hpp_baru}`;

            // const canAturHarga = hasPermission('POST /update-level-harga');
            // const canDetailBarang = hasPermission('GET /get-detail-barang/{id_barang}');
            const canAturHarga = true;
            const canDetailBarang = true;

            if (!document.querySelector(modalId)) {
                createModalSkeleton(canAturHarga, canDetailBarang);
            }

            $('.modal-barang-title').text(modalTitle);

            const resp = await renderAPI('GET', '{{ route('sb.getDetail') }}', {
                barang_id: id_barang
            }).then(r => r).catch(e => e
                .response);

            if (resp.status !== 200) {
                notyf.error(resp.data?.message || 'Gagal memuat data stok barang.');
                return;
            }

            const stokData = resp.data.data;

            await renderTabStokBarang(stokData);

            // if (canAturHarga) {
            await renderTabAturHarga(id_barang, stokData);
            // }

            // if (canDetailBarang) {
            await renderTabDetailBarang(id_barang);
            // }

            $(modalId).modal('show');
        }

        async function editData(encodedData) {
            let data = JSON.parse(decodeURIComponent(encodedData));

            swal({
                title: `Kosongkan ${title}`,
                html: `
                    <p class="font-weight-bold">Stok ${data.nama_barang} akan dikosongkan!</p>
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
                        'PUT',
                        '{{ route('sb.refreshStock') }}', {
                            id: data.id,
                            id_barang: data.id_barang,
                            toko_id: {{ auth()->user()->toko_id }},
                            user_id: {{ auth()->user()->id }},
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

        async function editHpp(encodedData) {
            let data = JSON.parse(decodeURIComponent(encodedData));

            swal({
                title: `Edit Hpp ${title}`,
                html: `
                    <p class="font-weight-bold">Hpp Saat ini ${data.hpp_baru}, Barang: ${data.nama_barang}</p>
                    <hr>
                    <div class="px-4" style="gap: 0.5rem;">
                        <div class="form-group">
                            <label for="input-hpp" class="form-control-label d-flex justify-content-start">
                                HPP<span class="text-danger ml-1">*</span>
                            </label>

                            <input
                                type="number"
                                id="input-hpp"
                                class="swal-content__input form-control mb-2"
                                placeholder="Masukkan HPP"
                                value="${data.real_hpp}"
                                step="0.01"
                            >

                            <small
                                class="text-muted font-italic d-block text-left"
                                style="font-size: 11px;"
                            >
                                Gunakan tanda titik (.) sebagai pemisah desimal.
                            </small>
                            <small
                                class="text-muted font-italic d-block text-left"
                                style="font-size: 11px;"
                            >
                                Maksimal nilai desimal: 6 angka dibelakang koma. Contoh: 12500.333333
                            </small>
                        </div>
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
                const hpp = document.getElementById('input-hpp')?.value;

                if (!hpp) {
                    notificationAlert("error", "Gagal", "HPP tidak boleh kosong!");
                    return;
                }
                if (!pin) {
                    notificationAlert("error", "Gagal", "PIN tidak boleh kosong!");
                    return;
                }
                if (!message) {
                    notificationAlert("error", "Gagal", "Pesan tidak boleh kosong!");
                    return;
                }

                let postDataRest = await renderAPI(
                        'PUT',
                        '{{ route('sb.updateHpp') }}', {
                            id: data.id,
                            id_barang: data.id_barang,
                            toko_id: '{{ auth()->user()->toko_id }}',
                            user_id: '{{ auth()->user()->id }}',
                            message: message,
                            pin: pin,
                            hpp: hpp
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

        function createModalSkeleton(canAturHarga, canDetailBarang) {
            const fullCol = 'col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12';
            const leftCol = 'col-12 col-sm-12 col-md-12 col-lg-8 col-xl-8 divider-col';
            const rightCol = 'col-12 col-sm-12 col-md-12 col-lg-4 col-xl-4';

            const detailBarangHTML = canDetailBarang ? `
            <div class="mb-2">
                <div class="section-title">Detail Barang</div>
                <div class="scroll-section">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead class="thead-light">
                                <tr class="tb-head">
                                    <th class="text-center">No.</th>
                                    <th>Tanggal Masuk</th>
                                    <th class="text-center">Stok</th>
                                    <th class="text-right">Harga Beli</th>
                                    <th class="text-right">Riwayat Hpp</th>
                                </tr>
                            </thead>
                            <tbody id="modal-detail-barang-body"></tbody>
                        </table>
                    </div>
                </div>
            </div>` : '';

            const barangTokoHTML = `
            <div class="mb-2">
                <div class="section-title">Barang di Toko</div>
                <div class="scroll-section">
                    <div class="table-responsive">
                        <table class="table table-striped table-sm">
                            <thead id="modal-stock-table-head">
                                <tr>
                                    <th class="toko-col">Nama Toko</th>
                                    <th>Stok</th>
                                </tr>
                            </thead>
                            <tbody id="modal-stock-table-body"></tbody>
                        </table>
                    </div>
                </div>
            </div>`;

            const aturHargaHTML = `
        <div class="${rightCol} mb-2">
            <div class="section-title">Atur Harga</div>
            <div id="dynamic-harga-form" class="harga-form mt-1"></div>
        </div>`;

            let content = '';

            if (canAturHarga) {
                content = `
            <div class="${leftCol}">
                ${canDetailBarang ? detailBarangHTML : ''}
                ${barangTokoHTML}
            </div>
            ${aturHargaHTML}`;
            } else if (canDetailBarang) {
                content = `
                <div class="${fullCol}">
                    ${detailBarangHTML}
                    ${barangTokoHTML}
                </div>`;
            } else {
                content = `
                <div class="${fullCol}">
                    ${barangTokoHTML}
                </div>`;
            }

            $('body').append(`
                <div class="modal fade" id="dynamicModal" tabindex="-1" role="dialog" aria-hidden="true">
                    <div class="modal-dialog modal-xl" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title modal-barang-title"></h5>
                                <button type="button" class="btn-close reset-all close" data-bs-dismiss="modal"
                                        aria-label="Close"><i class="fa fa-xmark"></i></button>
                            </div>
                            <div class="modal-body">
                                <div class="container-fluid">
                                    <div class="row">
                                        ${content}
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer"></div>
                        </div>
                    </div>
                </div>
            `);
        }

        async function renderTabStokBarang(stokData) {
            let rows = '';
            let showTokoColumn = false;

            // === DATA PER TOKO ===
            if (
                stokData &&
                Array.isArray(stokData.per_toko) &&
                stokData.per_toko.length > 0
            ) {
                showTokoColumn = true;

                stokData.per_toko.forEach(toko => {
                    if (!toko) return;

                    const levelHargaToko =
                        toko.level_harga &&
                        typeof toko.level_harga === 'object' &&
                        Object.keys(toko.level_harga).length > 0 ?
                        Object.entries(toko.level_harga)
                        .map(([nama, harga]) =>
                            `${nama}: ${formatRupiah(harga)}`
                        )
                        .join('<br>') :
                        'Tidak Ada Level Harga';

                    rows += `
                <tr>
                    <td>${toko.nama_toko ?? '-'}</td>
                    <td>${toko.stock ?? 0}</td>
                </tr>
            `;
                });

                // === TOKO UTAMA / STOK GLOBAL ===
            } else {
                const levelHargaList =
                    stokData?.level_harga &&
                    typeof stokData.level_harga === 'object' &&
                    Object.keys(stokData.level_harga).length > 0 ?
                    Object.entries(stokData.level_harga)
                    .map(([nama, harga]) =>
                        `${nama}: ${formatRupiah(harga)}`
                    )
                    .join('<br>') :
                    'Tidak Ada Level Harga';

                rows += `
                    <tr>
                        <td class="d-none">Toko Utama</td>
                        <td>${stokData?.stock ?? 0}</td>
                    </tr>
                `;
            }

            $('#modal-stock-table-body').html(rows);
            $('#modal-stock-table-head th.toko-col')
                .toggleClass('d-none', !showTokoColumn);
        }

        async function renderTabAturHarga(id_barang, stokData) {
            const hppValue = Number(stokData?.hpp_awal) || 0;

            // === NORMALISASI LEVEL HARGA (OBJECT → ARRAY) ===
            let levelHargaList = [];

            if (stokData?.level_harga && typeof stokData.level_harga === 'object') {
                levelHargaList = Object.entries(stokData.level_harga).map(
                    ([nama, harga]) => ({
                        nama,
                        harga: Number(harga) || 0
                    })
                );
            }

            let formContent = `<form class="level-harga-form">`;

            levelHargaList.forEach(level => {
                const cleanValue = level.harga;
                const safeName = level.nama.replace(/\s+/g, '-');
                const inputId = `harga-${id_barang}-${safeName}`;
                const persenId = `persen-${id_barang}-${safeName}`;

                const persen = hppValue > 0 ?
                    (((cleanValue - hppValue) / hppValue) * 100).toFixed(2) :
                    '0';

                formContent += `
        <div class="input-group mb-3">
            <div class="input-group-prepend">
                <span class="input-group-text">${level.nama}</span>
            </div>

            <input type="text"
                id="${inputId}"
                class="form-control level-harga"
                value="${cleanValue.toLocaleString('id-ID')}"
                data-raw-value="${cleanValue}"
                data-hpp-baru="${hppValue}"
                placeholder="Atur harga">

            <div class="input-group-append">
                <span class="input-group-text" id="${persenId}">
                    ${persen}%
                </span>
            </div>
        </div>
        `;
            });

            formContent += `
        <button type="submit" class="btn btn-primary w-100" id="btn-update-level-harga">
            <i class="fa fa-save mr-1"></i>Update
        </button>
        </form>
    `;

            $('#dynamic-harga-form').html(formContent);

            // === FORMAT INPUT & HITUNG PERSEN ===
            document.querySelectorAll('.level-harga').forEach(input => {
                input.addEventListener('input', function() {
                    let rawValue = this.value.replace(/[^0-9]/g, '');
                    this.dataset.rawValue = rawValue;
                    this.value = rawValue ?
                        Number(rawValue).toLocaleString('id-ID') :
                        '';
                    calculatePercentage(this);
                });
                calculatePercentage(input);
            });

            // === SUBMIT FORM ===
            document.querySelector('.level-harga-form')
                ?.addEventListener('submit', async function(e) {
                    e.preventDefault();

                    const formData = new FormData();
                    formData.append('stock_barang_id', stokData.id);

                    // 🔥 kirim ARRAY harga saja (backend format: [25000,30000,...])
                    document.querySelectorAll('.level-harga').forEach(input => {
                        const raw = Number(input.dataset.rawValue || 0);
                        formData.append('level_harga[]', raw);
                    });

                    const btnSubmit = document.querySelector('#btn-update-level-harga');
                    const originalBtnHTML = btnSubmit.innerHTML;

                    btnSubmit.innerHTML =
                        `<span class="spinner-border spinner-border-sm mr-1"></span> Mengupdate...`;
                    btnSubmit.disabled = true;

                    const resp = await renderAPI(
                        'POST',
                        '{{ route('sb.updateHarga') }}',
                        formData
                    );

                    if (resp.status === 200) {
                        notyf.success(resp.data.message || 'Harga berhasil diperbarui');
                        setTimeout(() => {
                            getListData(
                                defaultLimitPage,
                                currentPage,
                                defaultAscending,
                                defaultSearch,
                                customFilter
                            );
                        }, 1000);
                    } else {
                        notyf.error(resp.data?.message || 'Gagal memperbarui harga');
                    }

                    btnSubmit.innerHTML = originalBtnHTML;
                    btnSubmit.disabled = false;
                });

            function calculatePercentage(input) {
                const hpp = Number(input.dataset.hppBaru) || 0;
                const raw = Number(input.dataset.rawValue) || 0;
                const persen = hpp > 0 ? ((raw - hpp) / hpp) * 100 : 0;

                const [, barangId, ...suffix] = input.id.split('-');
                const persenElem = document.getElementById(
                    `persen-${barangId}-${suffix.join('-')}`
                );
                if (persenElem) persenElem.textContent = `${persen.toFixed(2)}%`;
            }
        }

        async function renderTabDetailBarang(id_barang, id = '#modal-detail-barang-body') {
            const detailResp = await renderAPI('GET', '{{ route('sb.getBarang') }}', {
                barang_id: id_barang,
                toko_id: {{ auth()->user()->toko_id }}
            }).then(r => r).catch(
                e => e.response);
            const target = id;

            if (detailResp && detailResp.status === 200 && Array.isArray(detailResp.data.data)) {
                const rows = detailResp.data.data.map((el, idx) => `
                <tr class="text-dark">
                    <td class="text-center">${idx + 1}.</td>
                    <td>${el.created_at}</td>
                    <td class="text-center">${el.qty}</td>
                    <td class="text-right">${el.harga}</td>
                    <td class="text-right">${el.hpp_baru}</td>
                </tr>`).join('');
                $(target).html(rows);

                document.querySelectorAll('.copy-btn').forEach(btn => {
                    btn.addEventListener('click', function() {
                        const text = document.getElementById(this.getAttribute('data-target'))
                            .innerText;
                        navigator.clipboard.writeText(text).then(() => {
                            notyf.success('QR Code berhasil disalin');
                        }).catch(() => {
                            notyf.error('Gagal menyalin QR Code');
                        });
                    });
                });
            } else {
                $(target).html(`<tr><td colspan="5">Tidak ada stok detail barang</td></tr>`);
            }
        }

        async function renderTabDetailStockBarang(id_barang, target = '#detailStockBarang') {
            const detailResp = await renderAPI('GET', '{{ route('sb.getBarang') }}', {
                barang_id: id_barang,
                toko_id: {{ auth()->user()->toko_id }},
                user_id: {{ auth()->user()->id }}
            }).catch(e => e.response);

            if (detailResp?.status === 200 && Array.isArray(detailResp.data.data)) {

                const rows = detailResp.data.data.map((el, idx) => `
                    <tr>
                        <td class="text-center">${idx + 1}</td>
                        <td class="text-center">${el.created_at}</td>
                        <td class="text-center">${el.qty}</td>
                        <td class="text-right">${el.harga}</td>
                        <td class="text-right">${el.hpp_baru}</td>
                        <td class="text-left">
                            <input type="number"
                                class="form-control form-control-sm reduce-stock"
                                min="0"
                                max="${el.qty}"
                                value="0"
                                data-id="${el.id}"
                                data-max="${el.qty}">
                            <small class="text-muted text-danger">Maks: ${el.qty}</small>
                        </td>
                    </tr>
                `).join('');

                $(target).html(rows);

                document.querySelectorAll('.copy-btn').forEach(btn => {
                    btn.onclick = () => {
                        const text = document.getElementById(btn.dataset.target).innerText;
                        navigator.clipboard.writeText(text)
                            .then(() => notyf.success('QR Code disalin'))
                            .catch(() => notyf.error('Gagal menyalin QR Code'));
                    };
                });

                document.querySelectorAll('.reduce-stock').forEach(input => {
                    input.addEventListener('input', function() {
                        const max = Number(this.dataset.max);
                        if (Number(this.value) > max) {
                            this.value = max;
                            notyf.error(`Maksimal pengurangan ${max}`);
                        }
                        if (Number(this.value) < 0) this.value = 0;
                    });
                });

            } else {
                $(target).html(`<tr><td colspan="7" class="text-center">Tidak ada stok</td></tr>`);
            }
        }

        function updateRawValue(el, index) {
            const value = el.value.replace(/\./g, '');
            document.getElementById(`level_harga_raw_${index}`).value = value;
        }

        function formatCurrency(input) {
            let value = input.value.replace(/\D/g, '');
            input.value = new Intl.NumberFormat('id-ID').format(value);
        }

        async function initPageLoad() {
            await getListData(defaultLimitPage, currentPage, defaultAscending, defaultSearch, customFilter);
            await searchList();
        }

        document.getElementById('sortAscStock').addEventListener('click', function() {
            handleSort('asc');
        });

        document.getElementById('sortDescStock').addEventListener('click', function() {
            handleSort('desc');
        });

        function handleSort(orderBy) {
            const currentSearch = document.getElementById('searchInput')?.value ||
                ''; // Adjust based on your search input ID
            const currentPage = 1; // Reset to the first page when sorting
            getListData(defaultLimitPage, currentPage, orderBy === 'asc' ? 1 : 0, currentSearch);
        }
    </script>
@endsection
