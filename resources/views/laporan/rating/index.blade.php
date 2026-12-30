@extends('layouts.main')

@section('title')
    Rekapitulasi Rating Barang
@endsection

@section('css')
    <link rel="stylesheet" href="{{ asset('css/button-action.css') }}">
    <link rel="stylesheet" href="{{ asset('css/table.css') }}">
    <link rel="stylesheet" href="{{ asset('css/daterange-picker.css') }}">
    <link rel="stylesheet" href="{{ asset('css/sweetalert2.css') }}">
    <style>
        #daterange[readonly] {
            background-color: white !important;
            cursor: pointer !important;
            color: inherit !important;
        }

        .rb-table th,
        .rb-table td {
            padding: 0.42rem 0.45rem !important;
            vertical-align: middle !important;
        }

        .rb-table th.rb-col-fit,
        .rb-table td.rb-col-fit {
            width: 1% !important;
            white-space: nowrap !important;
            padding-left: 0.45rem !important;
            padding-right: 0.45rem !important;
        }

        .rb-nama-col {
            min-width: 220px;
            max-width: 420px;
            width: 100%;
        }

        #planTable {
            table-layout: auto;
            width: 100%;
            font-size: 0.78rem;
        }

        #planTable th,
        #planTable td {
            padding: 0.35rem 0.35rem !important;
            vertical-align: middle !important;
        }

        #planTable th.plan-fit,
        #planTable td.plan-fit {
            width: 1% !important;
            white-space: nowrap !important;
        }

        #planTable .rb-plan-nama-col {
            width: 100% !important;
            max-width: 1px !important;
            min-width: 120px !important;
            overflow: hidden;
        }

        #planTable .qty-input {
            width: 56px !important;
            padding: 0.2rem 0.3rem !important;
            height: 30px !important;
            min-height: 30px !important;
            text-align: center;
        }

        .rb-nama-wrap {
            display: flex;
            align-items: center;
            gap: 0.35rem;
            width: 100%;
            min-width: 0;
        }

        .rb-nama-text {
            flex: 1 1 auto;
            min-width: 0;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            line-height: 1.35;
        }

        .rb-nama-wrap.is-expanded {
            align-items: flex-start;
        }

        .rb-nama-wrap.is-expanded .rb-nama-text {
            white-space: normal;
            overflow-wrap: anywhere;
            word-break: break-word;
            text-overflow: clip;
        }

        .rb-nama-toggle {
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

        .rb-nama-toggle.is-visible {
            display: inline-flex;
        }

        .rb-nama-toggle:hover {
            background: #059669;
            border-color: #059669;
            color: #ffffff;
        }

        .rb-nama-wrap.is-expanded .rb-nama-toggle {
            background: #d1fae5;
            border-color: #10b981;
            color: #065f46;
            margin-top: 1px;
        }
    </style>
@endsection

@section('content')
    <div class="pcoded-main-container rekap-page">
        <div class="pcoded-content pt-1 mt-1">
            @include('components.breadcrumbs')
            <div class="row">
                <div class="col-md-7">
                    <div class="card">
                        <div class="card-header">
                            <div class="row">
                                <div class="col-12 col-sm-12 col-md-8 col-lg-8 col-xl-6">
                                    <div class="row align-items-center">
                                        <div class="col-12 col-sm-12 col-md-4 col-lg-4 col-xl-3 col-xxl-3 mb-2">
                                            <button class="btn-dynamic btn btn-outline-primary w-100" type="button"
                                                data-toggle="collapse" data-target="#filter-collapse" aria-expanded="false"
                                                aria-controls="filter-collapse">
                                                <i class="fa fa-filter"></i> Filter
                                            </button>
                                        </div>
                                        <div class="col-12 col-sm-12 col-md-8 col-lg-8 col-xl-9 col-xxl-9 mb-2">
                                            <span id="time-report" class="font-weight-bold"></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12 col-sm12 col-md-4 col-lg-4 col-xl-6">
                                    <div class="row justify-content-end">
                                        <div class="col-4 col-sm-4 col-md-4 col-lg-3 col-xl-3 col-xxl-3">
                                            <select name="limitPage" id="limitPage" class="form-control mr-2 mb-2 mb-lg-0">
                                                <option value="100">100</option>
                                                <option value="150">150</option>
                                                <option value="200">200</option>
                                            </select>
                                        </div>
                                        <div class="col-8 col-sm-8 col-md-8 col-lg-5 col-xl-5 col-xxl-5">
                                            <input id="tb-search" class="tb-search form-control mb-2 mb-lg-0" type="search"
                                                name="search" placeholder="Cari Data" aria-label="search">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="content">
                            <div class="collapse my-2 px-4" id="filter-collapse">
                                <form id="custom-filter" class="row g-2 align-items-end">
                                    <div class="col-md-4">
                                        <input class="form-control" type="text" id="daterange" name="daterange"
                                            placeholder="Pilih rentang tanggal">
                                    </div>
                                    <div class="col-md-4">
                                        <select class="form-control select2" id="jenis_barang" name="jenis_barang"
                                            style="width: 100%;"></select>
                                    </div>
                                    <div class="col-md-2">
                                        <button class="btn btn-info w-100" id="tb-filter" type="submit">
                                            <i class="fa fa-magnifying-glass mr-2"></i> Cari
                                        </button>
                                    </div>
                                    <div class="col-md-2">
                                        <button type="button" class="btn btn-secondary w-100" id="tb-reset">
                                            <i class="fa fa-rotate mr-2"></i> Reset
                                        </button>
                                    </div>
                                </form>
                            </div>
                            <div class="card-body p-0">
                                <div class="table-responsive table-scroll-wrapper">
                                    <table class="table table-striped rb-table m-0">
                                        <thead id="tableHeader"></thead>
                                        <tbody id="listData"></tbody>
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
                <div class="col-md-5">
                    <div class="card shadow-sm">
                        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                            <span><i class="fa fa-cart-plus mr-2"></i>Plan Order</span>
                            <div>
                                <button id="btn-delete-selected" class="btn btn-danger btn-sm mr-1 d-none">
                                    <i class="fa fa-trash"></i> Hapus Terpilih (<span id="selected-count">0</span>)
                                </button>
                                <button id="btn-download-pdf" class="btn btn-light btn-sm text-danger mr-1">
                                    <i class="fa fa-file-pdf"></i> Download
                                </button>
                                <button id="btn-print-pdf" class="btn btn-light btn-sm text-primary mr-1">
                                    <i class="fa fa-print"></i> Print
                                </button>
                                <!-- Tombol Save diaktifkan (hapus d-none) -->
                                <button id="btn-save-plan" class="btn btn-light btn-sm text-success">
                                    <i class="fa fa-save"></i> Save Plan
                                </button>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-bordered rb-table mb-0" id="planTable">
                                <thead class="thead-light">
                                    <tr>
                                        <th class="plan-fit text-center">
                                            <input type="checkbox" id="checkAllPlan">
                                        </th>
                                        <th class="plan-fit text-center">No</th>
                                        <th class="rb-plan-nama-col">Nama Barang</th>
                                        <th class="plan-fit text-center">Qty</th>
                                        <th class="plan-fit text-right">HPP</th>
                                        <th class="plan-fit text-right">Total HPP</th>
                                        <th class="plan-fit text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody id="planList">
                                    <tr>
                                        <td colspan="7" class="text-center text-muted">Belum ada item</td>
                                    </tr>
                                </tbody>
                                <tfoot class="bg-light">
                                    <tr>
                                        <th colspan="5" class="text-right">Total</th>
                                        <th id="grandTotal" class="text-right">Rp 0</th>
                                        <th></th>
                                    </tr>
                                </tfoot>
                            </table>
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
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.6.0/jspdf.plugin.autotable.min.js"></script>
@endsection

@section('js')
    <script>
        let title = 'Rating Barang';
        let defaultLimitPage = 100;
        let currentPage = 1;
        let totalPage = 1;
        let defaultAscending = 0;
        let defaultSearch = '';
        let customFilter = {};
        let selectOptions = [{
            id: '#jenis_barang',
            isUrl: '{{ route('master.jenisBarang') }}',
            placeholder: 'Pilih Jenis Barang',
        }];

        function escapeHtmlRb(str) {
            return String(str ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#39;');
        }

        function syncRbNamaOverflowButtons() {
            document.querySelectorAll('#listData .rb-nama-wrap, #planList .rb-nama-wrap').forEach((wrap) => {
                const textEl = wrap.querySelector('.rb-nama-text');
                const btn = wrap.querySelector('.rb-nama-toggle');
                if (!textEl || !btn) return;

                if (wrap.classList.contains('is-expanded')) {
                    btn.classList.add('is-visible');
                    return;
                }

                btn.classList.toggle('is-visible', textEl.scrollWidth > textEl.clientWidth + 1);
            });
        }

        $(document).off('click', '.rb-nama-toggle').on('click', '.rb-nama-toggle', function(e) {
            e.stopPropagation();
            const $btn = $(this);
            const $wrap = $btn.closest('.rb-nama-wrap');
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

        let rbResizeTimer = null;
        $(window).on('resize', function() {
            clearTimeout(rbResizeTimer);
            rbResizeTimer = setTimeout(syncRbNamaOverflowButtons, 150);
        });

        async function getListData(limit = 100, page = 1, ascending = 0, search = '', customFilter = {}) {
            $('#listData').html(loadingData());

            let filterParams = {
                ...customFilter
            };

            let getDataRest = await renderAPI(
                    'GET',
                    '{{ route('rekapitulasi.getRatingBarang') }}', {
                        page: page,
                        limit: limit,
                        ascending: ascending,
                        search: search,
                        toko_id: @json((string) session('active_toko_id', auth()->user()->toko_id ?? 'ALL')),
                        role_id: {{ (int) (auth()->user()->role_id ?? 0) }},
                        ...filterParams
                    }
                ).then(response => response)
                .catch(error => error.response);

            if (getDataRest && getDataRest.status == 200 && getDataRest.data?.data) {
                await setListData(getDataRest.data.data, getDataRest.data.pagination);
            } else {
                const errorMessage = getDataRest?.data?.message || 'Terjadi kesalahan';
                const errorRow = `
            <tr class="text-dark">
                <th class="text-center" colspan="999">${errorMessage}</th>
            </tr>`;
                $('#listData').html(errorRow);
                $('#countPage').text("0 - 0");
                $('#totalPage').text("0");
            }
        }

        async function setListData(dataObject, pagination) {
            totalPage = pagination.total_pages;
            currentPage = pagination.current_page;

            const dataListArray = Object.entries(dataObject);
            const dataCount = dataListArray.length;

            let display_from = ((defaultLimitPage * (currentPage - 1)) + 1);
            let display_to = Math.min(display_from + dataCount - 1, pagination.total);

            let classCol = 'align-center text-dark text-wrap';
            let tableHead = '';
            let subHeader = '';
            let getDataTable = '';
            let rowIndex = display_from;

            if (dataCount === 0) {
                $('#listData').html(`
            <tr class="text-dark">
                <td class="${classCol} text-center" colspan="999">Tidak ada data</td>
            </tr>
        `);
                $('#tableHeader').html('');
                $('#countPage').text("0 - 0");
                $('#totalPage').text("0");
                return;
            }

            const firstBarang = dataListArray[0][0];
            const isSingleToko = dataObject[firstBarang]?.hasOwnProperty('Jumlah Item Terjual');
            const isMultiToko = dataObject[firstBarang]?.hasOwnProperty('Jumlah Item Terjual Per Toko');

            let tokoList = [];

            if (isMultiToko) {
                tokoList = Object.keys(dataObject[firstBarang]['Jumlah Item Terjual Per Toko']);
            }

            tableHead += `<tr class="tb-head text-dark">
        <th class="${classCol} rb-col-fit text-center" rowspan="${isMultiToko ? 2 : 1}">NO</th>
        <th class="${classCol} rb-nama-col" rowspan="${isMultiToko ? 2 : 1}">NAMA BARANG</th>`;

            if (isSingleToko) {
                tableHead += `<th class="${classCol} rb-col-fit text-center" rowspan="1">Item Terjual</th>`;
            } else if (isMultiToko) {
                tableHead +=
                    `<th class="${classCol} text-center" colspan="${tokoList.length}">Item Terjual Per Toko</th>`;
            }

            tableHead += `
        <th class="${classCol} rb-col-fit text-center" rowspan="${isMultiToko ? 2 : 1}">Stok</th>
        <th class="${classCol} rb-col-fit text-center" rowspan="${isMultiToko ? 2 : 1}">HPP</th>
        <th class="${classCol} rb-col-fit text-center" rowspan="${isMultiToko ? 2 : 1}">Action</th>
    </tr>`;

            if (isMultiToko) {
                subHeader += `<tr class="tb-subhead text-dark">`;
                tokoList.forEach(toko => {
                    subHeader += `<th class="${classCol} rb-col-fit text-center">${toko}</th>`;
                });
                subHeader += `</tr>`;
            }

            $('#tableHeader').html(tableHead + subHeader);

            dataListArray.forEach(([namaBarang, tokoData]) => {
                // Ambil barang_id langsung dari tokoData
                const barangId = tokoData['barang_id'] ?? 0;

                let row = `<tr class="text-dark">
            <td class="${classCol} rb-col-fit text-center">${rowIndex++}</td>
            <td class="${classCol} rb-nama-col">
                <div class="rb-nama-wrap">
                    <span class="rb-nama-text" title="${escapeHtmlRb(namaBarang)}">${escapeHtmlRb(namaBarang)}</span>
                    <button type="button" class="rb-nama-toggle" title="Tampilkan nama lengkap" aria-label="Tampilkan nama lengkap">
                        <i class="fa fa-chevron-down"></i>
                    </button>
                </div>
            </td>`;

                if (isSingleToko) {
                    const jumlahTerjual = tokoData['Jumlah Item Terjual'] ?? 0;
                    row +=
                        `<td class="${classCol} rb-col-fit text-center"><span class="font-weight-bold">${jumlahTerjual}</span></td>`;
                } else if (isMultiToko) {
                    tokoList.forEach(toko => {
                        const jumlah = tokoData['Jumlah Item Terjual Per Toko'][toko] ?? 0;
                        row +=
                            `<td class="${classCol} rb-col-fit text-center"><span class="font-weight-bold">${jumlah}</span></td>`;
                    });
                }

                const stockNow = tokoData['Stok Sekarang'] ?? 0;
                row += `<td class="${classCol} rb-col-fit text-center">${stockNow}</td>`;

                const hppJual = tokoData['HPP Jual'] ?? 0;
                row += `<td class="${classCol} rb-col-fit text-center">${formatRupiah(hppJual)}</td>
            <td class="${classCol} rb-col-fit text-center">
                <button class="btn btn-sm btn-outline-primary btn-add-plan"
                    data-barang-id="${barangId}"
                    data-nama="${escapeHtmlRb(namaBarang)}"
                    data-hpp="${hppJual}">
                    <i class="fa fa-plus"></i> Tambah
                </button>
            </td>`;

                row += `</tr>`;
                getDataTable += row;
            });

            $('#listData').html(getDataTable);
            $('#totalPage').text(pagination.total);
            $('#countPage').text(`${display_from} - ${display_to}`);
            $('[data-toggle="tooltip"]').tooltip();
            syncRbNamaOverflowButtons();
            requestAnimationFrame(syncRbNamaOverflowButtons);
            renderPagination();
        }

        let planList = [];

        // 1. Handler Tambah Item ke Plan (Pastikan menyimpan barang_id)
        $(document).on('click', '.btn-add-plan', function() {
            const barang_id = $(this).data('barang-id'); // Ambil barang_id
            const nama = $(this).data('nama');
            const hpp = parseFloat($(this).data('hpp'));

            const existing = planList.findIndex(p => p.barang_id === barang_id);
            if (existing !== -1) {
                planList[existing].qty += 1;
            } else {
                planList.push({
                    barang_id: barang_id,
                    nama: nama,
                    qty: 1,
                    hpp: hpp,
                    selected: false
                });
            }
            renderPlanTable();
        });

        // 2. Event Handler Simpan Plan Order via AJAX
        $(document).on('click', '#btn-save-plan', function() {
            if (planList.length === 0) {
                notificationAlert("success", "Perhatian",
                    "Plan Order masih kosong! Silakan tambahkan item terlebih dahulu.");
                return;
            }

            // Format array item yang akan dikirim ke backend
            const itemsPayload = planList.map(item => ({
                barang_id: item.barang_id,
                qty: item.qty,
                hpp: item.hpp,
                total_hpp: item.hpp * item.qty
            }));

            const $btn = $(this);
            $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Menyimpan...');

            $.ajax({
                url: '{{ route('planorder.post') }}', // Sesuaikan URL endpoint API/Route Laravel kamu
                type: 'POST',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') // CSRF Token Laravel
                },
                contentType: 'application/json',
                data: JSON.stringify({
                    toko_id: @json(session('active_toko_id', auth()->user()->toko_id)),
                    items: itemsPayload
                }),
                success: function(response) {
                    notificationAlert("success", "Berhasil", "Plan Order berhasil disimpan!");
                    planList = [];
                    renderPlanTable();
                },
                error: function(xhr) {
                    const res = xhr.responseJSON;
                    notificationAlert("error", "Perhatian", res && res.message ? res.message :
                        'Gagal menyimpan Plan Order!');
                },
                complete: function() {
                    $btn.prop('disabled', false).html('<i class="fa fa-save"></i> Save Plan');
                }
            });
        });

        function renderPlanTable() {
            const tbody = $('#planList');
            tbody.empty();

            // Reset status checkAll dan tombol bulk delete
            $('#checkAllPlan').prop('checked', false);
            updateBulkDeleteButton();

            if (planList.length === 0) {
                tbody.html(`<tr><td colspan="7" class="text-center text-muted">Belum ada item</td></tr>`);
                $('#grandTotal').text('Rp 0');
                $('#checkAllPlan').prop('disabled', true);
                return;
            }

            $('#checkAllPlan').prop('disabled', false);

            let totalAll = 0;
            planList.forEach((item, i) => {
                const total = item.hpp * item.qty;
                totalAll += total;

                const isChecked = item.selected ? 'checked' : '';

                tbody.append(`
            <tr>
                <td class="plan-fit text-center">
                    <input type="checkbox" class="plan-item-checkbox" data-index="${i}" ${isChecked}>
                </td>
                <td class="plan-fit text-center">${i + 1}</td>
                <td class="rb-plan-nama-col">
                    <div class="rb-nama-wrap">
                        <span class="rb-nama-text" title="${escapeHtmlRb(item.nama)}">${escapeHtmlRb(item.nama)}</span>
                        <button type="button" class="rb-nama-toggle" title="Tampilkan nama lengkap" aria-label="Tampilkan nama lengkap">
                            <i class="fa fa-chevron-down"></i>
                        </button>
                    </div>
                </td>
                <td class="plan-fit text-center"><input type="number" min="1" class="form-control form-control-sm qty-input"
                    data-index="${i}" value="${item.qty}"></td>
                <td class="plan-fit text-right">${formatRupiah(item.hpp)}</td>
                <td class="plan-fit text-right total-hpp" id="total-${i}">${formatRupiah(total)}</td>
                <td class="plan-fit text-center">
                    <button class="btn btn-sm btn-danger btn-remove" data-index="${i}" style="padding: 0.25rem 0.45rem;">
                        <i class="fa fa-trash"></i>
                    </button>
                </td>
            </tr>
        `);
            });

            $('#grandTotal').text(formatRupiah(totalAll));
            syncRbNamaOverflowButtons();
            requestAnimationFrame(syncRbNamaOverflowButtons);
        }

        // Fungsi untuk memperbarui tampilan tombol Bulk Delete
        function updateBulkDeleteButton() {
            const selectedCount = planList.filter(item => item.selected).length;

            if (selectedCount > 0) {
                $('#selected-count').text(selectedCount);
                $('#btn-delete-selected').removeClass('d-none');
            } else {
                $('#btn-delete-selected').addClass('d-none');
            }

            // Update status Check All jika semua item tercentang
            if (planList.length > 0 && selectedCount === planList.length) {
                $('#checkAllPlan').prop('checked', true);
            } else {
                $('#checkAllPlan').prop('checked', false);
            }
        }

        // Handler Tambah Plan Item
        // Tambahkan .off('click') sebelum .on('click')
        $(document).off('click', '.btn-add-plan').on('click', '.btn-add-plan', function() {
            const barang_id = $(this).data('barang-id');
            const nama = $(this).data('nama');
            const hpp = parseFloat($(this).data('hpp'));

            const existing = planList.findIndex(p => p.barang_id === barang_id);
            if (existing !== -1) {
                planList[existing].qty += 1;
            } else {
                planList.push({
                    barang_id: barang_id,
                    nama: nama,
                    qty: 1,
                    hpp: hpp,
                    selected: false
                });
            }
            renderPlanTable();
        });

        // Handler Ubah Qty
        $(document).on('change', '.qty-input', function() {
            const index = $(this).data('index');
            const qty = parseInt($(this).val()) || 0;
            planList[index].qty = qty;
            renderPlanTable();
        });

        // Handler Hapus Single Item
        $(document).on('click', '.btn-remove', function() {
            const index = $(this).data('index');
            planList.splice(index, 1);
            renderPlanTable();
        });

        // --- LOGIKA BULK DELETE (TANPA ALERT) ---

        // 1. Check All Checkbox
        $(document).on('change', '#checkAllPlan', function() {
            const isChecked = $(this).is(':checked');
            planList.forEach(item => item.selected = isChecked);
            $('.plan-item-checkbox').prop('checked', isChecked);
            updateBulkDeleteButton();
        });

        // 2. Individual Item Checkbox
        $(document).on('change', '.plan-item-checkbox', function() {
            const index = $(this).data('index');
            planList[index].selected = $(this).is(':checked');
            updateBulkDeleteButton();
        });

        // 3. Eksekusi Hapus Langsung Tanpa Confirm/Alert
        $(document).on('click', '#btn-delete-selected', function() {
            // Menyaring dan menyimpan item yang TIDAK dicentang
            planList = planList.filter(item => !item.selected);
            renderPlanTable();
        });

        $('#btn-save-plan').on('click', async function() {
            if (planList.length === 0) {
                notificationAlert("warning", "Perhatian", "Belum ada item yang ditambahkan.");
                return;
            }
            notificationAlert("success", "Berhasil", "Plan order berhasil disimpan!");
        });

        // ====== Fungsi utilitas tanggal sekarang ======
        function getCurrentDateTime() {
            const now = new Date();
            const day = String(now.getDate()).padStart(2, '0');
            const month = now.toLocaleString('id-ID', {
                month: 'long'
            });
            const year = now.getFullYear();
            const time = now.toLocaleTimeString('id-ID', {
                hour12: false
            });
            return `Tanggal ${day} ${month} ${year} - Pukul ${time}`;
        }

        // ====== PRINT PDF (pop-up window seperti sebelumnya) ======
        $('#btn-print-pdf').on('click', function() {
            if (planList.length === 0) {
                notificationAlert("warning", "Perhatian", "Belum ada data untuk dicetak.");
                return;
            }

            const printWindow = window.open('', '_blank');
            const currentDate = getCurrentDateTime();

            let html = `
        <html>
        <head>
            <title>Plan Order PDF</title>
            <style>
                body { font-family: Arial; padding: 20px; }
                h3 { margin-bottom: 5px; }
                p.date-text { margin-top: 0; font-size: 14px; color: #555; }
                table { border-collapse: collapse; width: 100%; margin-top: 20px; }
                th, td { border: 1px solid #000; padding: 8px; text-align: center; }
                th { background: #f0f0f0; }
                tfoot td { font-weight: bold; }
            </style>
        </head>
        <body>
            <h3>Plan Order Barang</h3>
            <p class="date-text">${currentDate}</p>
            <table>
                <thead>
                    <tr>
                        <th>No</th><th>Nama Barang</th><th>Qty</th><th>HPP</th><th>Total HPP</th>
                    </tr>
                </thead>
                <tbody>
    `;

            let totalAll = 0;
            planList.forEach((p, i) => {
                const total = p.qty * p.hpp;
                totalAll += total;
                html += `
            <tr>
                <td>${i + 1}</td>
                <td style="text-align: left;">${p.nama}</td>
                <td>${p.qty}</td>
                <td style="text-align: right;">${formatRupiah(p.hpp)}</td>
                <td style="text-align: right;">${formatRupiah(total)}</td>
            </tr>
        `;
            });

            html += `
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="4">Total</td>
                        <td style="text-align: right;">${formatRupiah(totalAll)}</td>
                    </tr>
                </tfoot>
            </table>
        </body>
        </html>
    `;

            printWindow.document.write(html);
            printWindow.document.close();
            printWindow.print();
        });

        $('#btn-download-pdf').on('click', async function() {
            if (planList.length === 0) {
                alert('Belum ada data untuk diunduh.');
                return;
            }

            const {
                jsPDF
            } = window.jspdf;
            const doc = new jsPDF();
            const currentDate = getCurrentDateTime();

            doc.setFontSize(14);
            doc.text('Plan Order Barang', 14, 15);
            doc.setFontSize(11);
            doc.text(currentDate, 14, 22);

            const tableData = planList.map((p, i) => [
                i + 1,
                p.nama,
                p.qty,
                formatRupiah(p.hpp),
                formatRupiah(p.qty * p.hpp)
            ]);

            const totalAll = planList.reduce((sum, p) => sum + (p.qty * p.hpp), 0);

            doc.autoTable({
                startY: 30,
                head: [
                    ['No', 'Nama Barang', 'Qty', 'HPP', 'Total HPP']
                ],
                body: tableData,
                foot: [
                    ['', '', '', 'Total', formatRupiah(totalAll)]
                ],
                theme: 'grid',
                styles: {
                    fontSize: 10,
                    cellPadding: 3
                },
                headStyles: {
                    fillColor: [66, 135, 245],
                    halign: 'center'
                },
                columnStyles: {
                    0: {
                        halign: 'center',
                        cellWidth: 15
                    }, // No
                    1: {
                        halign: 'left',
                        cellWidth: 60
                    }, // Nama Barang
                    2: {
                        halign: 'center',
                        cellWidth: 20
                    }, // Qty
                    3: {
                        halign: 'right',
                        cellWidth: 35
                    }, // HPP
                    4: {
                        halign: 'right',
                        cellWidth: 35
                    } // Total HPP
                },
                footStyles: {
                    fillColor: [66, 135, 245],
                    fontStyle: 'bold',
                    halign: 'right'
                }
            });

            doc.save(`Plan Order_${currentDate}.pdf`);
        });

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
                    startDate: $("#daterange").val() != '' ? startDate : '',
                    endDate: $("#daterange").val() != '' ? endDate : '',
                    jenis_barang: $("#jenis_barang").val() || '',
                };

                defaultSearch = $('.tb-search').val();
                defaultLimitPage = $("#limitPage").val();
                currentPage = 1;

                $('#time-report').html(
                    `<i class="fa fa-file-text mr-1"></i><b>${title}</b> <br>(<b class="text-primary">${startDate}</b> s/d <b class="text-primary">${endDate}</b>)`
                );

                await getListData(defaultLimitPage, currentPage, defaultAscending, defaultSearch,
                    customFilter);
            });

            document.getElementById('tb-reset').addEventListener('click', async function() {
                $('#daterange').val('');
                $('#custom-filter select').val(null).trigger('change');
                customFilter = {};
                defaultSearch = $('.tb-search').val();
                defaultLimitPage = $("#limitPage").val();
                currentPage = 1;
                await setTimeReport();
                await getListData(defaultLimitPage, currentPage, defaultAscending, defaultSearch,
                    customFilter);
            });
        }

        function setTimeReport() {
            const now = new Date();
            const formattedNow =
                `${now.getFullYear()}-${String(now.getMonth() + 1).padStart(2, '0')}-${String(now.getDate()).padStart(2, '0')} ${String(now.getHours()).padStart(2, '0')}:${String(now.getMinutes()).padStart(2, '0')}:${String(now.getSeconds()).padStart(2, '0')}`;

            $('#time-report').html(
                `<i class="fa fa-file-text mr-1"></i><b>${title}</b> saat ini <br>(<b class="text-primary">${formattedNow}</b>)`
            );
        }

        async function initPageLoad() {
            await selectData(selectOptions);
            await setTimeReport();
            await setDynamicButton();
            await getListData(defaultLimitPage, currentPage, defaultAscending, defaultSearch, customFilter);
            await searchList();
            await filterList();
        }
    </script>
@endsection
