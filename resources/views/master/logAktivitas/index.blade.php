@extends('layouts.main')

@section('title')
    {{ $menu[0] }}
@endsection

@section('css')
    <link rel="stylesheet" href="{{ asset('css/table.css') }}">
    <link rel="stylesheet" href="{{ asset('css/sweetalert2.css') }}">
    <style>
        .log-page > .pcoded-content { padding-top: 10px !important; }
        .log-page .page-header { margin-top: 6px !important; margin-bottom: 10px !important; padding: 4px 0 !important; }

        .log-card {
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 1px 4px rgba(15, 23, 42, 0.04);
            background: #ffffff;
        }

        .log-toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.65rem;
            padding: 0.7rem 1rem;
            background: #ffffff;
            border-bottom: 1px solid #e2e8f0;
            flex-wrap: wrap;
        }

        .log-toolbar-left,
        .log-toolbar-right {
            display: flex;
            align-items: center;
            gap: 0.45rem;
            flex-wrap: wrap;
        }

        .log-toolbar .btn,
        .log-toolbar .form-control {
            height: 36px !important;
            min-height: 36px !important;
            font-size: 0.82rem !important;
            border-radius: 7px !important;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .log-limit-select {
            width: 74px !important;
            min-width: 74px;
            padding: 0 0.45rem !important;
            font-weight: 600;
            border-color: #cbd5e1 !important;
        }

        .log-search-wrap {
            position: relative;
            width: 235px;
        }

        .log-search-wrap i {
            position: absolute;
            left: 0.7rem;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 0.78rem;
            pointer-events: none;
        }

        .log-search-wrap .form-control {
            width: 100%;
            padding-left: 2rem !important;
            border-color: #cbd5e1 !important;
        }

        .log-filter-drawer {
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            padding: 0.65rem 1rem;
        }

        .log-table {
            font-size: 0.81rem;
            margin: 0 !important;
            border-collapse: separate;
            border-spacing: 0;
        }

        .log-table thead tr.tb-head th {
            background: #f1f5f9;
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

        .log-table tbody td {
            padding: 0.48rem 0.6rem !important;
            vertical-align: middle !important;
            border-bottom: 1px solid #eef2f7;
            font-variant-numeric: tabular-nums;
        }

        .log-table tbody tr:hover td {
            background-color: #f0fdf4 !important;
        }

        .log-col-fit { width: 1% !important; white-space: nowrap !important; }

        .log-ip-code {
            font-family: 'Consolas', 'Courier New', monospace;
            font-size: 0.71rem;
            color: #64748b;
            word-break: break-all;
            display: block;
            margin-top: 2px;
        }

        .log-event-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.25rem;
            padding: 0.18rem 0.5rem;
            border-radius: 999px;
            font-size: 0.7rem;
            font-weight: 700;
            white-space: nowrap;
        }

        .log-ev-add { background: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
        .log-ev-edit { background: #fef3c7; color: #92400e; border: 1px solid #fde68a; }
        .log-ev-del { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }
        .log-ev-other { background: #e0f2fe; color: #0369a1; border: 1px solid #bae6fd; }

        .log-act-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.28rem;
            height: 29px;
            padding: 0 0.6rem;
            border-radius: 6px;
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            color: #1d4ed8;
            font-size: 0.74rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.15s ease;
        }

        .log-act-btn:hover { background: #2563eb; border-color: #2563eb; color: #ffffff; }

        .log-footer {
            padding: 0.6rem 1rem !important;
            border-top: 1px solid #e2e8f0;
            background: #ffffff;
            font-size: 0.8rem;
            color: #475569;
        }

        .log-skel {
            display: inline-block;
            height: 13px;
            border-radius: 5px;
            background: linear-gradient(90deg, #e2e8f0 25%, #f1f5f9 50%, #e2e8f0 75%);
            background-size: 200% 100%;
            animation: log-shimmer 1.2s ease-in-out infinite;
        }

        @keyframes log-shimmer {
            0% { background-position: 200% 0; }
            100% { background-position: -200% 0; }
        }

        /* Modal Detail Log Aktivitas */
        .log-modal .modal-content {
            border: 0;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 20px 50px rgba(15, 23, 42, 0.25);
        }

        .log-modal .modal-header {
            background: #0f172a;
            color: #ffffff;
            border-bottom: 0;
            padding: 0.9rem 1.25rem;
            align-items: center;
        }

        .log-modal .modal-title {
            font-size: 0.96rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 0.45rem;
        }

        .log-meta-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(210px, 1fr));
            gap: 0.6rem;
            margin-bottom: 1rem;
        }

        .log-meta-item {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 0.5rem 0.7rem;
        }

        .log-meta-item small {
            display: block;
            font-size: 0.65rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #64748b;
            margin-bottom: 2px;
        }

        .log-meta-item div {
            font-size: 0.82rem;
            font-weight: 600;
            color: #0f172a;
            word-break: break-word;
        }

        .log-desc-box {
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            border-radius: 8px;
            padding: 0.65rem 0.85rem;
            margin-bottom: 1rem;
            font-size: 0.82rem;
            color: #14532d;
        }

        .log-diff-table {
            font-size: 0.8rem;
            margin-bottom: 0;
            border: 1px solid #e2e8f0;
        }

        .log-diff-table thead th {
            background: #f1f5f9;
            color: #334155;
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            padding: 0.5rem 0.65rem !important;
        }

        .log-diff-table tbody td {
            padding: 0.48rem 0.65rem !important;
            vertical-align: top !important;
            word-break: break-word;
        }

        .log-diff-old {
            display: inline-block;
            background: #fee2e2;
            color: #991b1b;
            padding: 0.15rem 0.45rem;
            border-radius: 5px;
            font-weight: 600;
        }

        .log-diff-new {
            display: inline-block;
            background: #dcfce7;
            color: #166534;
            padding: 0.15rem 0.45rem;
            border-radius: 5px;
            font-weight: 600;
        }

        .badge-method {
            font-family: 'Consolas', monospace;
            font-size: 0.68rem;
            font-weight: 700;
            padding: 0.14rem 0.4rem;
            border-radius: 4px;
        }

        .method-get { background: rgba(16, 185, 129, 0.16); color: #047857; }
        .method-post { background: rgba(59, 130, 246, 0.16); color: #1d4ed8; }
        .method-put { background: rgba(245, 158, 11, 0.18); color: #b45309; }
        .method-delete { background: rgba(239, 68, 68, 0.16); color: #b91c1c; }

        @media (max-width: 767.98px) {
            .log-toolbar { flex-direction: column; align-items: stretch; }
            .log-toolbar-left, .log-toolbar-right, .log-search-wrap { width: 100%; }
        }
    </style>
@endsection

@section('content')
    <div class="pcoded-main-container log-page">
        <div class="pcoded-content pt-1 mt-1">
            @include('components.breadcrumbs')
            <div class="row">
                <div class="col-xl-12">
                    <div class="log-card">
                        <div class="log-toolbar">
                            <div class="log-toolbar-left">
                                <button class="btn-dynamic btn btn-outline-primary font-weight-bold px-3" type="button"
                                    data-toggle="collapse" data-target="#filter-collapse" aria-expanded="false"
                                    aria-controls="filter-collapse" title="Filter Log Aktivitas">
                                    <i class="fa fa-filter mr-1"></i> Filter
                                </button>
                            </div>
                            <div class="log-toolbar-right">
                                <select name="limitPage" id="limitPage" class="form-control log-limit-select" title="Jumlah baris per halaman">
                                    <option value="10">10</option>
                                    <option value="20">20</option>
                                    <option value="30">30</option>
                                    <option value="50">50</option>
                                </select>
                                <div class="log-search-wrap">
                                    <i class="fa fa-search"></i>
                                    <input id="tb-search" class="tb-search form-control" type="search" name="search"
                                        placeholder="Cari user / log / deskripsi..." aria-label="search">
                                </div>
                            </div>
                        </div>

                        <div class="collapse" id="filter-collapse">
                            <div class="log-filter-drawer">
                                <form id="custom-filter" class="row align-items-center m-0">
                                    <div class="col-md-4 px-1 mb-2 mb-md-0">
                                        <select class="form-control select2" id="logEvent" name="logEvent"></select>
                                    </div>
                                    <div class="col-auto px-1 d-flex" style="gap: 0.45rem;">
                                        <button class="btn btn-info px-3 font-weight-bold" id="tb-filter" type="submit">
                                            <i class="fa fa-magnifying-glass mr-1"></i>Cari
                                        </button>
                                        <button type="button" class="btn btn-secondary px-3 font-weight-bold" id="tb-reset">
                                            <i class="fa fa-rotate mr-1"></i>Reset
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table class="table log-table m-0">
                                <thead>
                                    <tr class="tb-head">
                                        <th class="text-center log-col-fit">No</th>
                                        <th class="log-col-fit">Waktu</th>
                                        <th style="min-width: 170px;">User &amp; IP Address</th>
                                        <th class="log-col-fit">Log</th>
                                        <th class="log-col-fit text-center">Event</th>
                                        <th style="min-width: 220px;">Deskripsi</th>
                                        <th style="min-width: 160px;">Pesan Sistem</th>
                                        <th class="text-center log-col-fit">Action</th>
                                    </tr>
                                </thead>
                                <tbody id="listData"></tbody>
                            </table>
                        </div>

                        <div class="log-footer d-flex flex-column flex-md-row justify-content-between align-items-center">
                            <div class="text-center text-md-start mb-2 mb-md-0">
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

    <!-- Modal Detail Log Aktivitas -->
    <div class="modal fade log-modal" id="logDetailModal" tabindex="-1" aria-labelledby="logDetailModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="logDetailModalLabel">
                        <i class="fa fa-book text-success"></i>
                        <span>Detail Log Aktivitas</span>
                        <span class="badge badge-secondary ml-1" id="logDetailId" style="font-family: 'Consolas', monospace;">#0</span>
                    </h5>
                    <button type="button" class="btn-close reset-all close text-white" data-bs-dismiss="modal" aria-label="Close">
                        <i class="fa fa-xmark"></i>
                    </button>
                </div>
                <div class="modal-body p-3 p-md-4">
                    <div class="log-meta-grid" id="logDetailMeta"></div>
                    <div class="log-desc-box" id="logDetailDesc"></div>

                    <h6 class="font-weight-bold mb-2 d-flex align-items-center" style="font-size: 0.86rem;">
                        <i class="fa fa-code-compare text-primary mr-2"></i>Perubahan Data
                    </h6>
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped log-diff-table" id="logChangeTable">
                            <thead>
                                <tr>
                                    <th style="width: 28%;">Field</th>
                                    <th style="width: 36%;">Old</th>
                                    <th style="width: 36%;">New</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>
                <div class="modal-footer py-2">
                    <button type="button" class="btn btn-secondary btn-sm font-weight-bold" data-bs-dismiss="modal" aria-label="Close">
                        <i class="fa fa-times mr-1"></i>Tutup
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('asset_js')
    <script src="{{ asset('js/pagination.js') }}"></script>
@endsection

@section('js')
    <script>
        let title = '{{ $menu[0] }}';
        let defaultLimitPage = 10;
        let currentPage = 1;
        let totalPage = 1;
        let defaultAscending = 0;
        let defaultSearch = '';
        let customFilter = {};
        let selectOptions = [{
            id: '#logEvent',
            isUrl: '{{ route('log.get.log-event') }}',
            placeholder: 'Pilih Log Event',
        }];

        function escapeHtmlLog(str) {
            return String(str ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#39;');
        }

        function renderEventBadge(eventName) {
            const ev = String(eventName || '-');
            const lower = ev.toLowerCase();
            let cls = 'log-ev-other';
            if (lower.includes('tambah') || lower.includes('create') || lower.includes('simpan')) cls = 'log-ev-add';
            else if (lower.includes('edit') || lower.includes('update') || lower.includes('ubah')) cls = 'log-ev-edit';
            else if (lower.includes('hapus') || lower.includes('delete') || lower.includes('cancel')) cls = 'log-ev-del';
            return `<span class="log-event-badge ${cls}">${escapeHtmlLog(ev)}</span>`;
        }

        function renderLogSkeleton(limit = 10) {
            const count = Math.min(Math.max(parseInt(limit, 10) || 10, 6), 12);
            let rows = '';
            for (let i = 0; i < count; i++) {
                rows += `
                    <tr>
                        <td class="text-center"><span class="log-skel" style="width:18px;"></span></td>
                        <td><span class="log-skel" style="width:92px;"></span></td>
                        <td><span class="log-skel" style="width:130px;"></span></td>
                        <td><span class="log-skel" style="width:72px;"></span></td>
                        <td class="text-center"><span class="log-skel" style="width:76px; height:20px; border-radius:999px;"></span></td>
                        <td><span class="log-skel" style="width:190px;"></span></td>
                        <td><span class="log-skel" style="width:130px;"></span></td>
                        <td class="text-center"><span class="log-skel" style="width:62px; height:28px;"></span></td>
                    </tr>`;
            }
            return rows;
        }

        async function getListData(limit = 10, page = 1, ascending = 0, search = '', filter = {}) {
            $('#listData').html(renderLogSkeleton(limit));

            let getDataRest = await renderAPI('GET', '{{ route('log.get') }}', {
                page: page,
                limit: limit,
                ascending: ascending,
                search: search,
                id_toko: '{{ auth()->user()->id_toko }}',
                id_user: '{{ auth()->user()->id }}',
                ...filter
            }).then(response => response).catch(error => error.response);

            if (getDataRest && getDataRest.status == 200 && Array.isArray(getDataRest.data.data) && getDataRest.data.data.length > 0) {
                await setListData(getDataRest.data.data, getDataRest.data.pagination);
            } else {
                $('#listData').html(`
                    <tr>
                        <td class="text-center text-muted py-5" colspan="8">
                            <i class="fa fa-book-open mb-2" style="font-size: 1.8rem; opacity: 0.4;"></i><br>
                            Tidak ada data log aktivitas.
                        </td>
                    </tr>`);
                $('#countPage').text('0 - 0');
                $('#totalPage').text('0');
            }
        }

        async function setListData(dataList, pagination) {
            totalPage = pagination.total_pages;
            currentPage = pagination.current_page;
            let display_from = ((pagination.per_page * (currentPage - 1)) + 1);
            let display_to = Math.min(display_from + dataList.length - 1, pagination.total);

            let rows = '';
            dataList.forEach((element, index) => {
                const encoded = encodeURIComponent(JSON.stringify(element));
                rows += `
                    <tr>
                        <td class="text-center log-col-fit text-muted">${display_from + index}.</td>
                        <td class="log-col-fit" style="font-size: 0.77rem;">${escapeHtmlLog(element.created_at ?? '-')}</td>
                        <td>
                            <div class="font-weight-bold">${escapeHtmlLog(element.user ?? '-')}</div>
                            <span class="log-ip-code">${escapeHtmlLog(element.ip_address ?? '-')}</span>
                        </td>
                        <td class="log-col-fit font-weight-bold">${escapeHtmlLog(element.log_name ?? '-')}</td>
                        <td class="text-center log-col-fit">${renderEventBadge(element.event)}</td>
                        <td style="word-break: break-word;">${escapeHtmlLog(element.description ?? '-')}</td>
                        <td class="text-muted" style="font-size: 0.78rem;">${escapeHtmlLog(element.message ?? '-')}</td>
                        <td class="text-center log-col-fit">
                            <button type="button" class="log-act-btn" onclick="openModal('${encoded}')" title="Detail Log Aktivitas">
                                <i class="fa fa-eye"></i> Detail
                            </button>
                        </td>
                    </tr>`;
            });

            $('#listData').html(rows);
            $('#totalPage').text(pagination.total);
            $('#countPage').text(`${display_from} - ${display_to}`);
            renderPagination();
        }

        async function filterList() {
            $('#custom-filter').off('submit').on('submit', async function(e) {
                e.preventDefault();
                customFilter = { log_event: $('#logEvent').val() || '' };
                defaultSearch = $('.tb-search').val();
                defaultLimitPage = $('#limitPage').val();
                currentPage = 1;
                await getListData(defaultLimitPage, currentPage, defaultAscending, defaultSearch, customFilter);
            });

            $('#tb-reset').off('click').on('click', async function() {
                $('#custom-filter select').val(null).trigger('change');
                customFilter = {};
                defaultSearch = $('.tb-search').val();
                defaultLimitPage = $('#limitPage').val();
                currentPage = 1;
                await getListData(defaultLimitPage, currentPage, defaultAscending, defaultSearch, customFilter);
            });
        }

        function formatLogValue(val) {
            if (val === null || val === undefined || val === '') return null;
            if (typeof val === 'object') return JSON.stringify(val, null, 2);
            return String(val);
        }

        function openModal(dataStr) {
            const data = JSON.parse(decodeURIComponent(dataStr));
            const { properties } = data;
            const method = String(data.method || '').toLowerCase();

            $('#logDetailId').text(`#${data.id ?? '-'}`);

            const metaItems = [
                { label: 'Log Name', val: escapeHtmlLog(data.log_name ?? '-') },
                { label: 'Event', val: renderEventBadge(data.event) },
                { label: 'User', val: escapeHtmlLog(data.user ?? '-') },
                { label: 'Waktu', val: escapeHtmlLog(data.created_at ?? '-') },
                { label: 'Endpoint', val: `<span class="badge-method method-${escapeHtmlLog(method)} mr-1">${escapeHtmlLog(data.method ?? '-')}</span><span style="font-family:Consolas,monospace;font-size:0.75rem;">${escapeHtmlLog(data.route ?? '-')}</span>` },
                { label: 'IP Address', val: `<span style="font-family:Consolas,monospace;font-size:0.75rem;">${escapeHtmlLog(data.ip_address ?? '-')}</span>` },
            ];

            $('#logDetailMeta').html(metaItems.map(m => `
                <div class="log-meta-item">
                    <small>${m.label}</small>
                    <div>${m.val}</div>
                </div>
            `).join(''));

            $('#logDetailDesc').html(`
                <div><strong>Deskripsi:</strong> ${escapeHtmlLog(data.description ?? '-')}</div>
                <div class="mt-1"><strong>Pesan:</strong> ${escapeHtmlLog(data.message ?? '-')}</div>
            `);

            const tbody = $('#logChangeTable tbody');
            tbody.empty();

            const oldData = properties?.changes?.old || {};
            const newData = properties?.changes?.new || {};
            const allKeys = new Set([...Object.keys(oldData), ...Object.keys(newData)]);

            if (allKeys.size === 0) {
                tbody.html(`<tr><td colspan="3" class="text-center text-muted py-3">Tidak ada rincian perubahan field.</td></tr>`);
            } else {
                allKeys.forEach(key => {
                    const oldVal = formatLogValue(oldData[key]);
                    const newVal = formatLogValue(newData[key]);
                    const oldCell = oldVal !== null ? `<span class="log-diff-old">${escapeHtmlLog(oldVal)}</span>` : '<span class="text-muted">–</span>';
                    const newCell = newVal !== null ? `<span class="log-diff-new">${escapeHtmlLog(newVal)}</span>` : '<span class="text-muted">–</span>';

                    tbody.append(`
                        <tr>
                            <td class="text-capitalize font-weight-bold">${escapeHtmlLog(key.replace(/_/g, ' '))}</td>
                            <td>${oldCell}</td>
                            <td>${newCell}</td>
                        </tr>
                    `);
                });
            }

            $('#logDetailModal').modal('show');
        }

        async function initPageLoad() {
            await Promise.all([
                setDynamicButton(),
                selectData(selectOptions),
                getListData(defaultLimitPage, currentPage, defaultAscending, defaultSearch, customFilter),
                searchList(),
                filterList(),
            ]);
        }
    </script>
@endsection
