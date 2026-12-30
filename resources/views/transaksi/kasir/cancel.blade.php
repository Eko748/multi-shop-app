@extends('layouts.main')

@section('title')
    Riwayat Cancel Nota
@endsection

@section('css')
    <link rel="stylesheet" href="{{ asset('css/table.css') }}">
    <link rel="stylesheet" href="{{ asset('css/daterange-picker.css') }}">
    <link rel="stylesheet" href="{{ asset('css/notyf.min.css') }}">
    <style>
        .cn-page > .pcoded-content { padding-top: 10px !important; }
        .cn-page .page-header { margin-top: 6px !important; margin-bottom: 10px !important; padding: 4px 0 !important; }

        .cn-card {
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 1px 4px rgba(15, 23, 42, 0.04);
            background: #ffffff;
        }

        .cn-toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.7rem;
            padding: 0.7rem 1rem;
            background: #ffffff;
            border-bottom: 1px solid #e2e8f0;
            flex-wrap: wrap;
        }

        .cn-toolbar-left,
        .cn-toolbar-right {
            display: flex;
            align-items: center;
            gap: 0.45rem;
            flex-wrap: wrap;
        }

        .cn-pill {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            height: 36px;
            padding: 0 0.75rem;
            border-radius: 8px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            font-size: 0.76rem;
            color: #475569;
            font-variant-numeric: tabular-nums;
            white-space: nowrap;
        }

        .cn-pill-label {
            text-transform: uppercase;
            font-weight: 700;
            font-size: 0.65rem;
            letter-spacing: 0.04em;
            color: #64748b;
        }

        .cn-pill strong {
            font-size: 0.86rem;
            font-weight: 800;
            color: #0f172a;
        }

        .cn-pill.is-nominal {
            background: #dc2626;
            border-color: #dc2626;
            color: #fef2f2;
        }

        .cn-pill.is-nominal .cn-pill-label { color: #fecaca; }
        .cn-pill.is-nominal strong { color: #ffffff; }

        .cn-toolbar .btn,
        .cn-toolbar .form-control {
            height: 36px !important;
            min-height: 36px !important;
            font-size: 0.82rem !important;
            border-radius: 7px !important;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .cn-limit-select {
            width: 74px !important;
            min-width: 74px;
            padding: 0 0.45rem !important;
            font-weight: 600;
            border-color: #cbd5e1 !important;
        }

        .cn-search-wrap {
            position: relative;
            width: 245px;
        }

        .cn-search-wrap i {
            position: absolute;
            left: 0.7rem;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 0.78rem;
            pointer-events: none;
        }

        .cn-search-wrap .form-control {
            width: 100%;
            padding-left: 2rem !important;
            border-color: #cbd5e1 !important;
        }

        .cn-filter-drawer {
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            padding: 0.65rem 1rem;
        }

        .cn-filter-form {
            display: flex;
            align-items: center;
            gap: 0.55rem;
            flex-wrap: wrap;
        }

        .cn-filter-form .input-group {
            width: 265px;
            flex-wrap: nowrap;
        }

        #daterange[readonly] {
            background-color: #ffffff !important;
            cursor: pointer !important;
        }

        .cn-table {
            font-size: 0.82rem;
            margin: 0 !important;
            border-collapse: separate;
            border-spacing: 0;
        }

        .cn-table thead tr.tb-head th {
            background: #f1f5f9;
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

        .cn-table tbody td {
            padding: 0.48rem 0.55rem !important;
            vertical-align: middle !important;
            border-bottom: 1px solid #eef2f7;
            font-variant-numeric: tabular-nums;
        }

        .cn-table tbody tr:hover td {
            background-color: #fef2f2 !important;
        }

        .cn-col-fit { width: 1% !important; white-space: nowrap !important; }

        /* Expandable nama barang */
        .cn-nama-col {
            min-width: 200px;
            max-width: 340px;
            width: 100%;
        }

        .cn-nama-wrap {
            display: flex;
            align-items: center;
            gap: 0.35rem;
            width: 100%;
            min-width: 0;
        }

        .cn-nama-text {
            flex: 1 1 auto;
            min-width: 0;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            line-height: 1.35;
        }

        .cn-nama-wrap.is-expanded { align-items: flex-start; }
        .cn-nama-wrap.is-expanded .cn-nama-text {
            white-space: normal;
            overflow-wrap: anywhere;
            word-break: break-word;
            text-overflow: clip;
        }

        .cn-nama-toggle {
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
            cursor: pointer;
        }

        .cn-nama-toggle.is-visible { display: inline-flex; }
        .cn-nama-toggle:hover { background: #dc2626; border-color: #dc2626; color: #fff; }
        .cn-nama-wrap.is-expanded .cn-nama-toggle {
            background: #fee2e2;
            border-color: #f87171;
            color: #991b1b;
            margin-top: 1px;
        }

        .cn-nota-code {
            font-family: 'Consolas', 'Courier New', monospace;
            font-weight: 700;
            font-size: 0.78rem;
            color: #0f172a;
            cursor: pointer;
        }

        .cn-nota-code:hover { color: #dc2626; text-decoration: underline; }

        .cn-tipe-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.2rem;
            padding: 0.1rem 0.42rem;
            border-radius: 4px;
            font-size: 0.68rem;
            font-weight: 600;
            margin-top: 2px;
        }

        .cn-tipe-nota { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }
        .cn-tipe-detail { background: #f1f5f9; color: #475569; border: 1px solid #cbd5e1; }

        .cn-status-pill {
            display: inline-flex;
            align-items: center;
            gap: 0.25rem;
            padding: 0.2rem 0.55rem;
            border-radius: 999px;
            font-size: 0.71rem;
            font-weight: 700;
            white-space: nowrap;
        }

        .cn-status-this { background: #e0f2fe; color: #0369a1; border: 1px solid #bae6fd; }
        .cn-status-last { background: #fef3c7; color: #92400e; border: 1px solid #fde68a; }
        .cn-status-old { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }

        .cn-footer {
            padding: 0.6rem 1rem !important;
            border-top: 1px solid #e2e8f0;
            background: #ffffff;
            font-size: 0.8rem;
            color: #475569;
        }

        .cn-skel {
            display: inline-block;
            height: 13px;
            border-radius: 5px;
            background: linear-gradient(90deg, #e2e8f0 25%, #f1f5f9 50%, #e2e8f0 75%);
            background-size: 200% 100%;
            animation: cn-shimmer 1.2s ease-in-out infinite;
        }

        @keyframes cn-shimmer {
            0% { background-position: 200% 0; }
            100% { background-position: -200% 0; }
        }

        @media (max-width: 767.98px) {
            .cn-toolbar { flex-direction: column; align-items: stretch; }
            .cn-toolbar-left, .cn-toolbar-right, .cn-search-wrap, .cn-filter-form .input-group { width: 100%; }
        }
    </style>
@endsection

@section('content')
    <div class="pcoded-main-container cn-page">
        <div class="pcoded-content pt-1 mt-1">
            @include('components.breadcrumbs')
            <div class="row">
                <div class="col-12">
                    <div class="cn-card">
                        <div class="cn-toolbar">
                            <div class="cn-toolbar-left">
                                <button class="btn-dynamic btn btn-outline-primary font-weight-bold px-3" type="button"
                                    data-toggle="collapse" data-target="#filter-collapse" aria-expanded="false"
                                    aria-controls="filter-collapse">
                                    <i class="fa fa-filter mr-1"></i> Filter
                                </button>
                                <span class="cn-pill">
                                    <span class="cn-pill-label">Data</span>
                                    <strong id="cnTotalData">0</strong>
                                </span>
                                <span class="cn-pill">
                                    <span class="cn-pill-label">Qty</span>
                                    <strong id="cnTotalQty">0</strong>
                                </span>
                                <span class="cn-pill is-nominal">
                                    <span class="cn-pill-label">Nominal</span>
                                    <strong id="cnTotalNominal">Rp 0</strong>
                                </span>
                            </div>

                            <div class="cn-toolbar-right">
                                <select name="limitPage" id="limitPage" class="form-control cn-limit-select" title="Jumlah baris per halaman">
                                    <option value="10">10</option>
                                    <option value="30" selected>30</option>
                                    <option value="50">50</option>
                                    <option value="100">100</option>
                                    <option value="200">200</option>
                                </select>
                                <div class="cn-search-wrap">
                                    <i class="fa fa-search"></i>
                                    <input class="tb-search form-control" type="search" name="search"
                                        placeholder="Cari Nota / Barang / Member..." aria-label="search">
                                </div>
                            </div>
                        </div>

                        <div class="collapse" id="filter-collapse">
                            <div class="cn-filter-drawer">
                                <form id="custom-filter" class="cn-filter-form">
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fa fa-calendar"></i></span>
                                        </div>
                                        <input class="form-control" type="text" id="daterange" name="daterange"
                                            placeholder="Pilih rentang tanggal hapus">
                                    </div>
                                    <button class="btn btn-info px-3 font-weight-bold" id="tb-filter" type="submit">
                                        <i class="fa fa-magnifying-glass mr-1"></i>Cari
                                    </button>
                                    <button type="button" class="btn btn-secondary px-3 font-weight-bold" id="tb-reset">
                                        <i class="fa fa-rotate mr-1"></i>Reset
                                    </button>
                                </form>
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table class="table cn-table m-0">
                                <thead>
                                    <tr class="tb-head">
                                        <th class="text-center cn-col-fit">No</th>
                                        <th class="cn-col-fit">Toko</th>
                                        <th class="cn-nama-col">Nama Barang</th>
                                        <th class="text-center cn-col-fit">Qty</th>
                                        <th class="text-right cn-col-fit">Nominal</th>
                                        <th class="cn-col-fit">Nota Transaksi</th>
                                        <th class="cn-col-fit">Tgl Transaksi</th>
                                        <th class="cn-col-fit">Member / Guest</th>
                                        <th class="cn-col-fit">Informasi Hapus</th>
                                        <th class="text-center cn-col-fit">Status</th>
                                    </tr>
                                </thead>
                                <tbody id="listData"></tbody>
                            </table>
                        </div>

                        <div class="cn-footer d-flex flex-column flex-md-row justify-content-between align-items-center" id="paginateData">
                            <div class="text-center text-md-start mb-2 mb-md-0">
                                Menampilkan <strong class="text-dark" id="countPage">0</strong> dari <strong class="text-dark" id="totalPage">0</strong> data
                                <span class="text-muted ml-2 d-none d-md-inline">• Klik nomor nota untuk salin</span>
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
        let defaultLimitPage = 30;
        let currentPage = 1;
        let totalPage = 1;
        let defaultAscending = 0;
        let defaultSearch = '';
        let customFilter = {};
        const notyf = new Notyf({ duration: 2000, position: { x: 'center', y: 'top' } });

        function escapeHtml(text) {
            if (text === null || text === undefined) return '';
            return String(text)
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }

        function syncCnNamaButtons() {
            document.querySelectorAll('#listData .cn-nama-wrap').forEach((wrap) => {
                const textEl = wrap.querySelector('.cn-nama-text');
                const btn = wrap.querySelector('.cn-nama-toggle');
                if (!textEl || !btn) return;
                if (wrap.classList.contains('is-expanded')) {
                    btn.classList.add('is-visible');
                    return;
                }
                btn.classList.toggle('is-visible', textEl.scrollWidth > textEl.clientWidth + 1);
            });
        }

        function renderSkeleton(limit = 10) {
            const count = Math.min(Math.max(parseInt(limit, 10) || 10, 6), 14);
            let rows = '';
            for (let i = 0; i < count; i++) {
                const nameW = 140 + ((i * 23) % 85);
                rows += `
                    <tr>
                        <td class="text-center"><span class="cn-skel" style="width:18px;"></span></td>
                        <td><span class="cn-skel" style="width:36px;"></span></td>
                        <td><span class="cn-skel" style="width:${nameW}px;"></span></td>
                        <td class="text-center"><span class="cn-skel" style="width:24px;"></span></td>
                        <td class="text-right"><span class="cn-skel" style="width:70px;"></span></td>
                        <td><span class="cn-skel" style="width:130px;"></span></td>
                        <td><span class="cn-skel" style="width:110px;"></span></td>
                        <td><span class="cn-skel" style="width:75px;"></span></td>
                        <td><span class="cn-skel" style="width:125px;"></span></td>
                        <td class="text-center"><span class="cn-skel" style="width:66px; height:20px; border-radius:999px;"></span></td>
                    </tr>`;
            }
            return rows;
        }

        function renderStatusBadge(status) {
            const safeStatus = escapeHtml(status || '-');
            if (status === 'Bulan Ini') {
                return `<span class="cn-status-pill cn-status-this">${safeStatus}</span>`;
            }
            if (status === 'Bulan Lalu') {
                return `<span class="cn-status-pill cn-status-last">${safeStatus}</span>`;
            }
            return `<span class="cn-status-pill cn-status-old">${safeStatus}</span>`;
        }

        async function getListData(limit = 30, page = 1, ascending = 0, search = '', filter = {}) {
            $('#listData').html(renderSkeleton(limit));

            let params = {
                page: page,
                limit: limit,
                ascending: ascending,
                search: search,
                toko_id: @json(session('active_toko_id', auth()->user()->toko_id)),
                role_id: {{ (int) auth()->user()->role_id }},
                ...filter
            };

            let getDataRest = await renderAPI('GET', '{{ route('tb.kasir.cancel') }}', params)
                .then(response => response)
                .catch(error => error.response);

            if (getDataRest && getDataRest.status == 200 && Array.isArray(getDataRest.data?.data?.item)) {
                const items = getDataRest.data.data.item;
                if (items.length === 0) {
                    $('#listData').html(`
                        <tr>
                            <td class="text-center text-muted py-5" colspan="10">
                                <i class="fa fa-ban mb-2" style="font-size: 1.8rem; opacity: 0.4;"></i><br>
                                Tidak ada data riwayat cancel nota.
                            </td>
                        </tr>`);
                    $('#countPage').text('0 - 0');
                    $('#totalPage').text('0');
                    $('#cnTotalData').text('0');
                    $('#cnTotalQty').text('0');
                    $('#cnTotalNominal').text('Rp 0');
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
                    <tr>
                        <td class="text-center text-muted py-5" colspan="10">
                            <i class="fa fa-folder-open mb-2" style="font-size: 1.8rem; opacity: 0.4;"></i><br>
                            Data tidak tersedia untuk ditampilkan.
                        </td>
                    </tr>`);
                $('#countPage').text('0 - 0');
                $('#totalPage').text('0');
                $('#cnTotalData').text('0');
                $('#cnTotalQty').text('0');
                $('#cnTotalNominal').text('Rp 0');
                $('#pagination-js').html('');
            }
        }

        async function setListData(dataList, pagination, totalQty, totalNominal) {
            totalPage = pagination.total_pages;
            currentPage = pagination.current_page;
            let display_from = ((pagination.per_page * (currentPage - 1)) + 1);
            let display_to = Math.min(display_from + dataList.length - 1, pagination.total);

            $('#cnTotalData').text(pagination.total ?? 0);
            $('#cnTotalQty').text(totalQty || 0);
            $('#cnTotalNominal').text(totalNominal || 'Rp 0');

            let rows = '';
            dataList.forEach((item, index) => {
                const number = display_from + index;
                const dihapusOleh = escapeHtml(item?.informasi?.dihapus_oleh ?? item?.dihapus_oleh ?? '-');
                const tanggalHapus = escapeHtml(item?.informasi?.tanggal_hapus ?? item?.tanggal_hapus ?? '-');
                const keterangan = item?.keterangan
                    ? `<div class="small text-muted mt-1">Ket: ${escapeHtml(item.keterangan)}</div>`
                    : '';
                const tipeBadge = item?.tipe_hapus === 'nota'
                    ? `<span class="cn-tipe-badge cn-tipe-nota"><i class="fa fa-file-circle-xmark"></i>Hapus Nota</span>`
                    : `<span class="cn-tipe-badge cn-tipe-detail"><i class="fa fa-circle-minus"></i>Hapus Detail</span>`;
                const nama = item?.nama_barang ?? '-';

                rows += `
                    <tr>
                        <td class="text-center cn-col-fit text-muted">${number}</td>
                        <td class="cn-col-fit font-weight-bold">${escapeHtml(item?.toko ?? '-')}</td>
                        <td class="cn-nama-col">
                            <div class="cn-nama-wrap">
                                <span class="cn-nama-text" title="${escapeHtml(nama)}">${escapeHtml(nama)}</span>
                                <button type="button" class="cn-nama-toggle" title="Tampilkan nama lengkap" aria-label="Tampilkan nama lengkap">
                                    <i class="fa fa-chevron-down"></i>
                                </button>
                            </div>
                        </td>
                        <td class="text-center cn-col-fit font-weight-bold">${item?.qty ?? 0}</td>
                        <td class="text-right cn-col-fit font-weight-bold text-danger">${escapeHtml(item?.nominal ?? 'Rp 0')}</td>
                        <td class="cn-col-fit">
                            <div class="cn-nota-code btn-copy-nota" data-nota="${escapeHtml(item?.nota ?? '')}" title="Klik untuk salin">${escapeHtml(item?.nota ?? '-')}</div>
                            ${tipeBadge}
                            ${keterangan}
                        </td>
                        <td class="cn-col-fit text-muted" style="font-size: 0.78rem;">${escapeHtml(item?.tanggal_transaksi ?? '-')}</td>
                        <td class="cn-col-fit">${escapeHtml(item?.member ?? 'Guest')}</td>
                        <td class="cn-col-fit" style="font-size: 0.76rem;">
                            <div><span class="text-muted">Oleh:</span> <strong>${dihapusOleh}</strong></div>
                            <div class="text-muted">${tanggalHapus}</div>
                        </td>
                        <td class="text-center cn-col-fit">${renderStatusBadge(item?.status_cancel)}</td>
                    </tr>
                `;
            });

            $('#listData').html(rows);
            $('#totalPage').text(pagination.total);
            $('#countPage').text(`${display_from} - ${display_to}`);
            syncCnNamaButtons();
            requestAnimationFrame(syncCnNamaButtons);
            renderPagination();
        }

        $(document).off('click', '.cn-nama-toggle').on('click', '.cn-nama-toggle', function(e) {
            e.stopPropagation();
            const $btn = $(this);
            const $wrap = $btn.closest('.cn-nama-wrap');
            const expanded = $wrap.toggleClass('is-expanded').hasClass('is-expanded');
            const $icon = $btn.find('i');
            $icon.toggleClass('fa-chevron-down', !expanded).toggleClass('fa-chevron-up', expanded);
            $btn.attr('title', expanded ? 'Ringkas nama barang' : 'Tampilkan nama lengkap');
        });

        $(document).off('click', '.btn-copy-nota').on('click', '.btn-copy-nota', function() {
            const nota = $(this).data('nota');
            if (!nota) return;
            navigator.clipboard.writeText(nota).then(() => notyf.success(`Nota ${nota} disalin`));
        });

        let cnResizeTimer = null;
        $(window).on('resize', () => {
            clearTimeout(cnResizeTimer);
            cnResizeTimer = setTimeout(syncCnNamaButtons, 150);
        });

        async function filterList() {
            let dateRangePickerList = initializeDateRangePicker();

            $('#custom-filter').off('submit').on('submit', async function(e) {
                e.preventDefault();
                let startDate = dateRangePickerList.data('daterangepicker')?.startDate;
                let endDate = dateRangePickerList.data('daterangepicker')?.endDate;

                customFilter = {};
                if ($('#daterange').val() !== '' && startDate && endDate) {
                    customFilter.start_date = startDate.startOf('day').format('YYYY-MM-DD HH:mm:ss');
                    customFilter.end_date = endDate.endOf('day').format('YYYY-MM-DD HH:mm:ss');
                }

                defaultSearch = $('.tb-search').val();
                defaultLimitPage = $('#limitPage').val();
                currentPage = 1;
                await getListData(defaultLimitPage, currentPage, defaultAscending, defaultSearch, customFilter);
            });

            $('#tb-reset').off('click').on('click', async function() {
                $('#daterange').val('');
                $('.tb-search').val('');
                customFilter = {};
                defaultSearch = '';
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
