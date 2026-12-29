@extends('layouts.main')

@section('title')
    Neraca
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

        .lk-toolbar .btn {
            height: 38px;
            border-radius: 7px;
            font-size: 0.82rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            padding: 0 0.85rem;
            margin: 0 !important;
        }

        #bulan_tahun[readonly] {
            background-color: #ffffff;
            cursor: pointer;
            color: inherit;
        }

        .space-blank { width: 28px; }

        #listData {
            width: 100%;
            min-width: 860px;
            table-layout: fixed;
            border-collapse: separate;
            border-spacing: 0;
            font-size: 0.84rem;
            font-variant-numeric: tabular-nums;
        }

        #listData td,
        #listData th {
            padding: 0.5rem 0.65rem;
            border-right: 1px solid #e2e8f0;
            border-bottom: 1px solid #e2e8f0;
            vertical-align: middle;
        }

        #listData .kategori-data td:nth-child(1),
        #listData .kategori-data td:nth-child(5) {
            width: 5%;
            white-space: nowrap;
            color: #64748b;
            font-weight: 600;
        }

        #listData .kategori-data td:nth-child(2),
        #listData .kategori-data td:nth-child(6) {
            width: 29%;
            word-break: break-word;
            white-space: normal;
        }

        #listData .kategori-data td:nth-child(3),
        #listData .kategori-data td:nth-child(7) {
            width: 14%;
            white-space: nowrap;
            text-align: right;
            font-weight: 600;
        }

        #listData .kategori-data td:nth-child(4) {
            width: 4%;
            background: #f8fafc;
            border-left: 1px solid #cbd5e1;
            border-right: 1px solid #cbd5e1;
        }

        #listData tr.kategori-data:not(.bg-dark):not(.text-white):hover td:not(.bg-dark):not(.text-white):nth-child(1),
        #listData tr.kategori-data:not(.bg-dark):not(.text-white):hover td:not(.bg-dark):not(.text-white):nth-child(2),
        #listData tr.kategori-data:not(.bg-dark):not(.text-white):hover td:not(.bg-dark):not(.text-white):nth-child(3),
        #listData tr.kategori-data:not(.bg-dark):not(.text-white):hover td:not(.bg-dark):not(.text-white):nth-child(5),
        #listData tr.kategori-data:not(.bg-dark):not(.text-white):hover td:not(.bg-dark):not(.text-white):nth-child(6),
        #listData tr.kategori-data:not(.bg-dark):not(.text-white):hover td:not(.bg-dark):not(.text-white):nth-child(7) {
            background-color: #f0fdf4;
        }

        .table-neraca td { vertical-align: middle; }
        .table-neraca .cell-wrap.invisible { visibility: hidden; }
        .table-neraca .child-code { font-weight: 600; opacity: .7; margin-right: .35rem; }

        .table-neraca .toggle-child {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 24px;
            height: 24px;
            border: 1px solid #cbd5e1;
            border-radius: 5px;
            background: #f8fafc;
            color: #334155;
            cursor: pointer;
            transition: all 0.15s ease;
        }

        .table-neraca .toggle-child:hover {
            background: #ecfdf5;
            border-color: #059669;
            color: #059669;
        }

        .table-neraca .toggle-child .chev { font-size: .78rem; line-height: 1; }
        .table-neraca .indent { padding-left: 1.25rem; }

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

        @media (max-width: 991.98px) {
            #listData td,
            #listData th { padding: 6px; font-size: 0.82rem; }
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
                                <span id="time-report" class="lk-period-badge font-weight-bold"></span>
                                <a href="{{ route('laporankeuangan.neraca.penyesuaian.index') }}"
                                    class="btn btn-primary" title="Tambah Data Penyesuaian Neraca">
                                    <i class="fa fa-circle-plus"></i>
                                    <span class="d-none d-sm-inline">Penyesuaian</span>
                                </a>
                            </div>
                            <div class="lk-toolbar-right">
                                <form id="custom-filter" class="d-flex justify-content-end align-items-center flex-wrap"
                                    style="gap:0.45rem">
                                    <input type="text" id="bulan_tahun" class="form-control" style="width:190px;"
                                        placeholder="Pilih Bulan & Tahun" readonly>

                                    <button class="btn btn-info" id="tb-filter" type="submit">
                                        <i class="fa fa-magnifying-glass"></i>Cari
                                    </button>

                                    <button type="button" class="btn btn-secondary" id="tb-reset">
                                        <i class="fa fa-rotate"></i>Reset
                                    </button>

                                    <button type="button" class="btn btn-danger" onclick="exportPDF()">
                                        <i class="fa fa-file-pdf"></i>PDF
                                    </button>

                                    <button type="button" class="btn btn-success" onclick="exportExcel()">
                                        <i class="fa fa-file-excel"></i>Excel
                                    </button>
                                </form>
                            </div>
                        </div>
                        <div class="content">
                            <div class="p-3">
                                <div class="table-responsive" style="border: 1px solid #cbd5e1; border-radius: 10px; overflow-x: auto;">
                                    <table class="table table-neraca m-0">
                                        <tbody id="listData">
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="d-flex justify-content-center px-3 pb-3" id="note">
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
    <script src="https://cdn.jsdelivr.net/npm/xlsx/dist/xlsx.full.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/xlsx-js-style/dist/xlsx.bundle.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/jspdf@latest/dist/jspdf.umd.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/jspdf-autotable@latest/dist/jspdf.plugin.autotable.min.js"></script>
@endsection

@section('js')
    <script>
        let title = 'Neraca';
        let defaultLimitPage = 10;
        let currentPage = 1;
        let totalPage = 1;
        let defaultAscending = 0;
        let defaultSearch = '';
        let customFilter = {};
        let neracaData = [];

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
                    <tr class="kategori-data">
                        <td><span class="lk-skel" style="width:28px;"></span></td>
                        <td><span class="lk-skel" style="width:${120 + (i % 3) * 35}px;"></span></td>
                        <td class="text-right"><span class="lk-skel" style="width:88px;"></span></td>
                        <td></td>
                        <td><span class="lk-skel" style="width:28px;"></span></td>
                        <td><span class="lk-skel" style="width:${110 + ((i + 1) % 3) * 40}px;"></span></td>
                        <td class="text-right"><span class="lk-skel" style="width:88px;"></span></td>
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
                    '{{ route('master.getNeraca') }}', {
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
                let handleDataArray = getDataRest.data.data;
                neracaData = handleDataArray;

                let note = getDataRest.data.note;
                await setListData(handleDataArray);
                $('#note').html(`
                    <div class="card w-100" style="max-width: 960px;">
                        <div class="card-body p-2">
                            <div id="note">
                                <p class="font-weight-bold">Catatan:</p>
                                <ul>
                                    <li>Stock Hilang: <span id="stock_hilang_qty">${note.stock_hilang.qty}</span> Qty, Total HPP:
                                        <span id="stock_hilang_total_hpp">${formatRupiah(note.stock_hilang.total_hpp)}</span></li>
                                    <li>Stock Mati: <span id="stock_mati_qty">${note.stock_mati.qty}</span> Qty, Total HPP:
                                        <span id="stock_mati_total_hpp">${formatRupiah(note.stock_mati.total_hpp)}</span></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                `);
            } else {
                let errorMessage = getDataRest?.data?.message || 'Data gagal dimuat';
                let errorRow = `
                <tr class="text-dark">
                    <th class="text-center" colspan="${$('.tb-head th').length}"> ${errorMessage} </th>
                </tr>`;
                $('#listData').html(errorRow);
            }
        }

        async function setListData(dataList) {
            let html = '';

            const aktiva = dataList.find(k => k.kategori === 'AKTIVA') || {
                total: 0,
                subkategori: []
            };
            const pasiva = dataList.find(k => k.kategori === 'PASIVA') || {
                total: 0,
                subkategori: []
            };

            const subAktiva = aktiva.subkategori || [];
            const subPasiva = pasiva.subkategori || [];

            const maxSub = Math.max(subAktiva.length, subPasiva.length);

            // Helper untuk memformat teks Nama agar teks Total Dividen berada di pojok kanan sel
            const formatNamaCell = (namaText, isIndent = false, kode = '') => {
                if (!namaText) return '';

                let mainName = namaText;
                let dividenText = '';

                // Cek jika terdapat pola (Total Dividen ...)
                const match = namaText.match(/\((Total Dividen [^)]+)\)/);
                if (match) {
                    mainName = namaText.replace(match[0], '').trim();
                    dividenText =
                        `<span class="badge badge-light text-muted font-weight-normal border ml-2">${match[1]}</span>`;
                }

                const kodeSpan = isIndent ? `<span class="mr-4">${kode}</span>` : '';

                // Jika ada teks dividen, gunakan d-flex justify-content-between
                if (dividenText) {
                    return `
                <div class="d-flex justify-content-between align-items-center w-100">
                    <span>${kodeSpan} ${mainName}</span>
                    <span class="text-right">${dividenText}</span>
                </div>
            `;
                }

                return `${kodeSpan} ${mainName}`;
            };

            html += `
                <tr class="font-weight-bold bg-light">
                    <td colspan="2">AKTIVA</td>
                    <td class="text-right">${aktiva.format || ''}</td>
                    <td></td>
                    <td colspan="2">PASIVA</td>
                    <td class="text-right">${pasiva.format || ''}</td>
                </tr>
            `;

            for (let i = 0; i < maxSub; i++) {
                const subA = subAktiva[i] || {
                    judul: '',
                    total: '',
                    item: []
                };
                const subP = subPasiva[i] || {
                    judul: '',
                    total: '',
                    item: []
                };

                const aRows = (subA.item || []).map(x => ({
                    kode: x.kode ?? '',
                    nama: x.nama ?? '',
                    nilai: x.nilai ?? '',
                    format: x.format ?? '',
                    sub: x.sub ?? null
                }));
                const pRows = (subP.item || []).map(x => ({
                    kode: x.kode ?? '',
                    nama: x.nama ?? '',
                    nilai: x.nilai ?? '',
                    format: x.format ?? '',
                    sub: x.sub ?? null
                }));

                const childrenMap = rows => rows.reduce((acc, r) => {
                    if (r.sub) acc[r.sub] = (acc[r.sub] || 0) + (Number(r.nilai) || 0);
                    return acc;
                }, {});

                const aChildrenMap = childrenMap(aRows);
                const pChildrenMap = childrenMap(pRows);

                const maxRow = Math.max(aRows.length, pRows.length);
                const subABadge = Number(subA.total) < 0 ? 'text-danger' : '';
                const subPBadge = Number(subP.total) < 0 ? 'text-danger' : '';

                html += `
                    <tr class="font-weight-bold bg-dark text-white">
                        <td colspan="2">${subA.judul}</td>
                        <td class="text-right ${subABadge}">${subA.format}</td>
                        <td></td>
                        <td colspan="2">${subP.judul}</td>
                        <td class="text-right ${subPBadge}">${subP.format}</td>
                    </tr>
                `;

                if (maxRow === 0) continue;

                for (let j = 0; j < maxRow; j++) {
                    const a = aRows[j] || {
                        kode: '',
                        nama: '',
                        nilai: '',
                        format: '',
                        sub: null
                    };
                    const p = pRows[j] || {
                        kode: '',
                        nama: '',
                        nilai: '',
                        format: '',
                        sub: null
                    };

                    const aIsParent = !!(a.kode && !a.sub && Object.prototype.hasOwnProperty.call(aChildrenMap, a
                    .kode));
                    const pIsParent = !!(p.kode && !p.sub && Object.prototype.hasOwnProperty.call(pChildrenMap, p
                    .kode));

                    const aBadge = Number(a.nilai) < 0 ? 'text-danger' : '';
                    const pBadge = Number(p.nilai) < 0 ? 'text-danger' : '';

                    const aToggle = aIsParent ? `
                <button type="button" class="toggle-child" aria-expanded="true" data-side="left"
                        data-parent-code="${a.kode}" data-toggle="tooltip" data-placement="left" title="Total: ${a.format}">
                    <span class="chev">▾</span>
                </button>` : '';

                    const pToggle = pIsParent ? `
                <button type="button" class="toggle-child" aria-expanded="true" data-side="right"
                        data-parent-code="${p.kode}" data-toggle="tooltip" data-placement="left" title="Total: ${p.format}">
                    <span class="chev">▾</span>
                </button>` : '';

                    const aValueHtml = aIsParent ? '' : (a.format ?? '');
                    const pValueHtml = pIsParent ? '' : (p.format ?? '');

                    // Format isi sel nama untuk Aktiva dan Pasiva
                    const aNamaContent = formatNamaCell(a.nama, !!a.sub, a.kode);
                    const pNamaContent = formatNamaCell(p.nama, !!p.sub, p.kode);

                    html += `
                <tr class="kategori-data child-row"
                    data-parent-left="${a.sub ? a.sub : ''}"
                    data-parent-right="${p.sub ? p.sub : ''}">
                    <td class="text-center left-cell"><div class="cell-wrap">${a.sub ? '' : a.kode}</div></td>
                    <td class="left-cell"><div class="cell-wrap ${a.sub ? 'indent' : ''}">${aNamaContent}</div></td>
                    <td class="text-right ${aBadge} left-cell"><div class="cell-wrap">${aValueHtml} ${aToggle}</div></td>
                    <td></td>
                    <td class="text-center right-cell"><div class="cell-wrap">${p.sub ? '' : p.kode}</div></td>
                    <td class="right-cell"><div class="cell-wrap ${p.sub ? 'indent' : ''}">${pNamaContent}</div></td>
                    <td class="text-right ${pBadge} right-cell"><div class="cell-wrap">${pValueHtml} ${pToggle}</div></td>
                </tr>
            `;
                }
            }

            $('#listData').html(html);

            $('[data-toggle="tooltip"]').tooltip({
                container: 'body'
            });

            $('#listData').off('click', '.toggle-child').on('click', '.toggle-child', function(e) {
                e.preventDefault();
                const $btn = $(this);
                const side = $btn.data('side');
                const parent = $btn.data('parentCode');
                const expanded = $btn.attr('aria-expanded') === 'true';

                if (side === 'left') {
                    $(`#listData tr.child-row[data-parent-left="${parent}"] td.left-cell .cell-wrap`)
                        .css('display', expanded ? 'none' : 'block');
                } else {
                    $(`#listData tr.child-row[data-parent-right="${parent}"] td.right-cell .cell-wrap`)
                        .css('display', expanded ? 'none' : 'block');
                }

                $btn.attr('aria-expanded', expanded ? 'false' : 'true');
                $btn.find('.chev').text(expanded ? '▸' : '▾');
            });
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

                // Jika tidak ada input filter, fallback ke bulan & tahun berjalan untuk API
                const now = new Date();
                const currentYear = String(now.getFullYear());
                const currentMonth = String(now.getMonth() + 1);

                customFilter = {
                    year: year || currentYear,
                    month: month || currentMonth,
                };

                currentPage = 1;

                await defaultTime(monthText, year);
                await getListData(defaultLimitPage, currentPage, defaultAscending, defaultSearch,
                    customFilter);
            });

            document.getElementById('tb-reset').addEventListener('click', async function() {
                $('#bulan_tahun').val('').trigger('change');
                $('#custom-filter select').val(null).trigger('change');

                // Saat reset, kembalikan filter ke bulan & tahun berjalan
                const now = new Date();
                customFilter = {
                    year: String(now.getFullYear()),
                    month: String(now.getMonth() + 1)
                };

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

        function exportExcel() {
            const now = new Date();
            const namaBulanIndo = [
                'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
                'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
            ];
            const defaultPeriode = `${namaBulanIndo[now.getMonth()]} ${now.getFullYear()}`;

            const periode = $('#bulan_tahun').val() || defaultPeriode;

            const printedAt =
                String(now.getDate()).padStart(2, '0') + '-' +
                String(now.getMonth() + 1).padStart(2, '0') + '-' +
                now.getFullYear() + ' ' +
                String(now.getHours()).padStart(2, '0') + ':' +
                String(now.getMinutes()).padStart(2, '0') + ':' +
                String(now.getSeconds()).padStart(2, '0');

            const data = [];

            // Header laporan
            data.push(['LAPORAN NERACA']);
            data.push([`Periode: ${periode}`]);
            data.push([`Dicetak pada: ${printedAt}`]);
            data.push([]);

            // Header tabel
            data.push([
                'Kategori',
                'Nama Akun',
                'Nilai'
            ]);

            neracaData.forEach(kategori => {

                data.push([
                    kategori.kategori,
                    '',
                    kategori.format
                ]);

                kategori.subkategori.forEach(sub => {

                    data.push([
                        '',
                        sub.judul,
                        sub.format
                    ]);

                    const childrenMap = {};

                    sub.item.forEach(item => {
                        if (item.sub) {
                            childrenMap[item.sub] = true;
                        }
                    });

                    sub.item.forEach(item => {

                        const isParent =
                            item.kode &&
                            !item.sub &&
                            childrenMap[item.kode];

                        const nama =
                            item.sub ?
                            `↳ ${item.nama}` :
                            item.nama;

                        data.push([
                            '',
                            isParent ?
                            `${nama} (${item.format})` :
                            nama,
                            isParent ?
                            '-' :
                            item.format
                        ]);
                    });
                });
            });

            const ws = XLSX.utils.aoa_to_sheet(data);

            // Lebar kolom
            ws['!cols'] = [{
                    wch: 20
                },
                {
                    wch: 70
                },
                {
                    wch: 25
                }
            ];

            // Merge Judul
            ws['!merges'] = [{
                    s: {
                        r: 0,
                        c: 0
                    },
                    e: {
                        r: 0,
                        c: 2
                    }
                },
                {
                    s: {
                        r: 1,
                        c: 0
                    },
                    e: {
                        r: 1,
                        c: 2
                    }
                },
                {
                    s: {
                        r: 2,
                        c: 0
                    },
                    e: {
                        r: 2,
                        c: 2
                    }
                }
            ];

            const wb = XLSX.utils.book_new();

            XLSX.utils.book_append_sheet(
                wb,
                ws,
                'Neraca'
            );

            const fileName =
                `Laporan Neraca Periode ${periode} - Dicetak ${printedAt}.xlsx`;

            XLSX.writeFile(
                wb,
                fileName
            );
        }

        function exportPDF() {

            const {
                jsPDF
            } = window.jspdf;

            const doc = new jsPDF({
                orientation: 'portrait',
                unit: 'mm',
                format: 'a4'
            });

            const now = new Date();
            const namaBulanIndo = [
                'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
                'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
            ];
            const defaultPeriode = `${namaBulanIndo[now.getMonth()]} ${now.getFullYear()}`;

            const periode = $('#bulan_tahun').val() || defaultPeriode;

            const printedAt =
                String(now.getDate()).padStart(2, '0') + '-' +
                String(now.getMonth() + 1).padStart(2, '0') + '-' +
                now.getFullYear() + ' ' +
                String(now.getHours()).padStart(2, '0') + ':' +
                String(now.getMinutes()).padStart(2, '0') + ':' +
                String(now.getSeconds()).padStart(2, '0');

            let body = [];

            neracaData.forEach(kategori => {

                body.push([
                    kategori.kategori,
                    '',
                    kategori.format
                ]);

                kategori.subkategori.forEach(sub => {

                    body.push([
                        '',
                        sub.judul,
                        sub.format
                    ]);

                    const childrenMap = {};

                    sub.item.forEach(item => {
                        if (item.sub) {
                            childrenMap[item.sub] = true;
                        }
                    });

                    sub.item.forEach(item => {

                        const isParent =
                            item.kode &&
                            !item.sub &&
                            childrenMap[item.kode];

                        const nama =
                            item.sub ?
                            `   |- ${item.nama}` :
                            item.nama;

                        body.push([
                            '',
                            isParent ?
                            `${nama} (${item.format})` :
                            nama,
                            isParent ?
                            '-' :
                            item.format
                        ]);

                    });
                });
            });

            doc.setFont('helvetica', 'bold');
            doc.setFontSize(16);

            doc.text(
                'LAPORAN NERACA',
                105,
                15, {
                    align: 'center'
                }
            );

            doc.setFont('helvetica', 'normal');
            doc.setFontSize(11);

            doc.text(
                `Periode: ${periode}`,
                105,
                22, {
                    align: 'center'
                }
            );

            doc.setDrawColor(150);

            doc.line(
                12,
                27,
                198,
                27
            );

            doc.autoTable({

                startY: 35,

                head: [
                    [
                        'Kategori',
                        'Nama Akun',
                        'Nilai'
                    ]
                ],

                body,

                theme: 'grid',

                margin: {
                    top: 35,
                    left: 12,
                    right: 12,
                    bottom: 18
                },

                headStyles: {
                    fillColor: [0, 102, 51],
                    textColor: [255, 255, 255],
                    fontStyle: 'bold',
                    halign: 'center',
                    valign: 'middle',
                    fontSize: 10
                },

                styles: {
                    font: 'helvetica',
                    fontSize: 9,
                    cellPadding: 2.5,
                    overflow: 'linebreak',
                    lineWidth: 0.1
                },

                columnStyles: {
                    0: {
                        cellWidth: 35
                    },
                    1: {
                        cellWidth: 'auto'
                    },
                    2: {
                        cellWidth: 50,
                        halign: 'right'
                    }
                },

                didParseCell: function(data) {

                    if (data.section !== 'body') {
                        return;
                    }

                    const row = data.row.raw;

                    if (!row) {
                        return;
                    }

                    const kategori = row[0];
                    const nama = row[1];

                    if (
                        kategori === 'AKTIVA' ||
                        kategori === 'PASIVA'
                    ) {

                        data.cell.styles.fillColor = [235, 235, 235];

                        data.cell.styles.fontStyle =
                            'bold';

                        data.cell.styles.fontSize =
                            10;
                    }

                    if (
                        nama &&
                        (
                            nama.includes('ASET LANCAR') ||
                            nama.includes('ASET TETAP') ||
                            nama.includes('HUTANG') ||
                            nama.includes('EKUITAS')
                        )
                    ) {

                        data.cell.styles.fillColor = [220, 240, 220];

                        data.cell.styles.fontStyle =
                            'bold';
                    }
                },

                didDrawPage: function(data) {

                    const pageWidth =
                        doc.internal.pageSize.getWidth();

                    const pageHeight =
                        doc.internal.pageSize.getHeight();

                    const pageNumber =
                        doc.internal.getCurrentPageInfo().pageNumber;

                    doc.setFontSize(8);

                    doc.setFont(
                        'helvetica',
                        'normal'
                    );

                    doc.text(
                        `Halaman ${pageNumber}`,
                        12,
                        pageHeight - 8
                    );

                    doc.setFont(
                        'helvetica',
                        'italic'
                    );

                    doc.text(
                        `Dicetak pada tanggal: ${printedAt}`,
                        pageWidth - 12,
                        pageHeight - 8, {
                            align: 'right'
                        }
                    );
                }
            });

            const fileName =
                `Laporan Neraca Periode ${periode} - Dicetak ${printedAt}.pdf`;

            doc.save(fileName);
        }

        async function initPageLoad() {
            await setInputFilter();
            await getListData(defaultLimitPage, currentPage, defaultAscending, defaultSearch, customFilter);
            await filterList();
        }
    </script>
@endsection
