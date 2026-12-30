@extends('layouts.main')

@section('title')
    Detail Pembelian Barang
@endsection

@section('css')
    <link rel="stylesheet" href="{{ asset('css/notyf.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/sweetalert2.css') }}">
    <style>
        .atur-harga-btn {
            display: none;
        }

        .pbd-page > .pcoded-content {
            padding-top: 10px !important;
        }

        .pbd-page .page-header {
            margin-top: 6px !important;
            margin-bottom: 10px !important;
            padding-top: 4px !important;
            padding-bottom: 4px !important;
        }

        .pbd-card {
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 1px 4px rgba(15, 23, 42, 0.04);
        }

        .pbd-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            padding: 0.7rem 1rem;
            background: #ffffff;
            border-bottom: 1px solid #e2e8f0;
            flex-wrap: wrap;
        }

        .pbd-kpi-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 0.7rem;
            margin-bottom: 1rem;
        }

        .pbd-kpi-box {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 9px;
            padding: 0.65rem 0.85rem;
            font-variant-numeric: tabular-nums;
        }

        .pbd-kpi-box.is-main {
            background: #ecfdf5;
            border-color: #a7f3d0;
        }

        .pbd-kpi-label {
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #64748b;
            display: flex;
            align-items: center;
            gap: 0.35rem;
        }

        .pbd-kpi-label i {
            color: #059669;
        }

        .pbd-kpi-val {
            font-size: 1rem;
            font-weight: 800;
            color: #0f172a;
            margin-top: 0.2rem;
            word-break: break-word;
        }

        .pbd-kpi-box.is-main .pbd-kpi-val {
            color: #047857;
            font-size: 1.1rem;
        }

        .pbd-controls {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 0.5rem;
            margin-bottom: 0.75rem;
            flex-wrap: wrap;
        }

        .pbd-limit-select {
            width: 78px !important;
            min-width: 78px;
            font-weight: 600;
            padding: 0 0.45rem !important;
        }

        .pbd-search-wrap {
            position: relative;
            width: 240px;
        }

        .pbd-search-wrap i {
            position: absolute;
            left: 0.7rem;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 0.78rem;
            pointer-events: none;
        }

        .pbd-search-wrap .form-control {
            padding-left: 2rem !important;
            width: 100%;
        }

        .pbd-table-wrap {
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            overflow: hidden;
        }

        .pbd-table {
            margin: 0 !important;
            font-size: 0.83rem;
        }

        .pbd-table thead th {
            background: #f1f5f9 !important;
            color: #334155;
            font-size: 0.73rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.03em;
            padding: 0.55rem 0.6rem !important;
            border-bottom: 1px solid #cbd5e1 !important;
            border-right: 1px solid #e2e8f0;
            white-space: nowrap;
            vertical-align: middle !important;
        }

        .pbd-table tbody td {
            padding: 0.5rem 0.6rem !important;
            border-bottom: 1px solid #e2e8f0;
            border-right: 1px solid #f1f5f9;
            vertical-align: middle !important;
            font-variant-numeric: tabular-nums;
        }

        .pbd-table tbody tr:hover td {
            background-color: #f0fdf4 !important;
        }

        /* Compact Modern Action Buttons */
        .pbd-act-btn {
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

        .pbd-act-edit { background: #fffbeb; border-color: #fde68a; color: #b45309 !important; }
        .pbd-act-edit:hover { background: #d97706; border-color: #d97706; color: #ffffff !important; }

        .pbd-act-dl { background: #ecfdf5; border-color: #a7f3d0; color: #047857 !important; }
        .pbd-act-dl:hover { background: #059669; border-color: #059669; color: #ffffff !important; }

        .pbd-act-print { background: #f0f9ff; border-color: #bae6fd; color: #0369a1 !important; }
        .pbd-act-print:hover { background: #0284c7; border-color: #0284c7; color: #ffffff !important; }

        .pbd-act-del { background: #fef2f2; border-color: #fecaca; color: #b91c1c !important; }
        .pbd-act-del:hover { background: #dc2626; border-color: #dc2626; color: #ffffff !important; }

        /* Shimmer Skeleton */
        .pbd-skel {
            display: inline-block;
            height: 14px;
            border-radius: 5px;
            background: linear-gradient(90deg, #e2e8f0 25%, #f1f5f9 50%, #e2e8f0 75%);
            background-size: 200% 100%;
            animation: pbd-shimmer 1.2s ease-in-out infinite;
            vertical-align: middle;
        }

        .pbd-skel-btn { height: 26px; width: 54px; border-radius: 6px; }

        @keyframes pbd-shimmer {
            0% { background-position: 200% 0; }
            100% { background-position: -200% 0; }
        }

        .pbd-footer {
            padding: 0.55rem 0.25rem 0;
            font-size: 0.8rem;
            color: #475569;
        }

        @media (max-width: 991.98px) {
            .pbd-kpi-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }

        @media (max-width: 575.98px) {
            .pbd-kpi-grid { grid-template-columns: 1fr; }
            .pbd-search-wrap { width: 100%; }
        }
    </style>
@endsection

@section('content')
    <div class="pcoded-main-container pbd-page">
        <div class="pcoded-content pt-1 mt-1">
            @include('components.breadcrumbs')
            <div class="row">
                <div class="col-12">
                    <div class="card pbd-card m-0">
                        <div class="pbd-header">
                            <a href="{{ url()->previous() }}" class="btn btn-outline-danger font-weight-bold" style="height: 36px; display: inline-flex; align-items: center; gap: 0.35rem; border-radius: 7px;">
                                <i class="fa fa-arrow-left"></i> Kembali
                            </a>
                            <div class="pbd-controls m-0">
                                <select name="limitPage" id="limitPage" class="form-control pbd-limit-select" title="Jumlah baris">
                                    <option value="10">10</option>
                                    <option value="20">20</option>
                                    <option value="30">30</option>
                                    <option value="50">50</option>
                                    <option value="100">100</option>
                                    <option value="200">200</option>
                                    <option value="300">300</option>
                                </select>
                                <div class="pbd-search-wrap">
                                    <i class="fa fa-search"></i>
                                    <input id="tb-search" class="tb-search form-control" type="search" name="search"
                                        placeholder="Cari nama barang..." aria-label="search">
                                </div>
                            </div>
                        </div>
                        <div class="card-body p-3">
                            <div class="pbd-kpi-grid">
                                <div class="pbd-kpi-box">
                                    <div class="pbd-kpi-label"><i class="fa fa-barcode"></i> Nomor Nota</div>
                                    <div class="pbd-kpi-val" id="no_nota"><span class="pbd-skel" style="width:90px;"></span></div>
                                </div>
                                <div class="pbd-kpi-box">
                                    <div class="pbd-kpi-label"><i class="fa fa-user"></i> Nama Supplier</div>
                                    <div class="pbd-kpi-val" id="nama_supplier"><span class="pbd-skel" style="width:110px;"></span></div>
                                </div>
                                <div class="pbd-kpi-box">
                                    <div class="pbd-kpi-label"><i class="fa fa-calendar-day"></i> Tanggal Nota</div>
                                    <div class="pbd-kpi-val" id="tgl_nota"><span class="pbd-skel" style="width:120px;"></span></div>
                                </div>
                                <div class="pbd-kpi-box is-main">
                                    <div class="pbd-kpi-label"><i class="fa fa-wallet"></i> Total Transaksi</div>
                                    <div class="pbd-kpi-val" id="total_transaksi"><span class="pbd-skel" style="width:110px;"></span></div>
                                </div>
                            </div>

                            <div class="pbd-table-wrap">
                                <div class="table-responsive">
                                    <table class="table table-hover pbd-table">
                                        <thead>
                                            <tr class="tb-head">
                                                <th style="width: 44px;" class="text-center">No</th>
                                                <th style="min-width: 180px;">QR Code</th>
                                                <th style="min-width: 200px;">Barang</th>
                                                <th class="text-right">Qty IN</th>
                                                <th class="text-right">Harga</th>
                                                <th class="text-right">Total</th>
                                                <th class="text-right">Qty OUT</th>
                                                <th class="text-right">Qty Sisa</th>
                                                <th class="text-center" style="min-width: 260px;">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody id="listData">
                                        </tbody>
                                        <tfoot id="detail-footer">
                                        </tfoot>
                                    </table>
                                </div>
                            </div>

                            <div class="pbd-footer d-flex flex-column flex-md-row justify-content-between align-items-center">
                                <div class="text-center text-md-start mb-2 mb-md-0">
                                    Menampilkan <strong class="text-dark" id="countPage">0</strong> dari <strong
                                        class="text-dark" id="totalPage">0</strong> data
                                </div>
                                <nav class="text-center text-md-end">
                                    <ul class="pagination justify-content-center justify-content-md-end m-0"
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
    <div id="modal-form" class="modal fade bd-example-modal-lg" tabindex="-1" role="dialog" aria-labelledby="modal-title"
        aria-hidden="true">
        <div class="modal-dialog modal-md">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modal-title"></h5>
                    <button type="button" class="btn-close reset-all close" data-bs-dismiss="modal"
                        aria-label="Close"><i class="fa fa-xmark"></i></button>
                </div>
                <div class="modal-body">
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalEditDetail" tabindex="-1" aria-labelledby="modalEditLabel" aria-hidden="true">
        <div class="modal-dialog modal-md">
            <div class="modal-content">
                <form id="formEditDetail">
                    <div class="modal-header">
                        <h5 class="modal-title"><i class="fa fa-edit mr-1"></i>Edit Detail Pembelian Barang</h5>
                        <button type="button" class="btn-close reset-all close" data-bs-dismiss="modal"
                            aria-label="Close"><i class="fa fa-xmark"></i></button>
                    </div>
                    <div class="modal-body">
                        <h5>Barang: <span id="edit_barang"></span></h5>
                        <input type="hidden" id="edit_id_detail" name="id">
                        <div class="form-group">
                            <label>Qty</label>
                            <input type="number" id="edit_qty" name="qty" class="form-control" required>
                            <small class="font-weight-bold">Minimal: <span class="text-danger"
                                    id="min_qty">1</span></small>
                        </div>
                        <div class="form-group">
                            <label>Harga Barang</label>
                            <input type="text" id="edit_harga_barang" name="harga_barang" class="form-control rupiah"
                                required>
                        </div>
                        <hr>
                        <div class="form-group">
                            <label for="edit_pin">PIN Toko<sup class="text-danger">*</sup></label>
                            <input type="password" id="edit_pin" class="form-control" placeholder="Masukkan PIN Toko"
                                autocomplete="new-password" inputmode="numeric">
                        </div>
                        <div class="form-group">
                            <label for="edit_message">Pesan / Alasan<sup class="text-danger">*</sup></label>
                            <textarea id="edit_message" class="form-control" rows="3"
                                placeholder="Contoh: Koreksi harga sesuai nota supplier"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> Simpan
                            Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('asset_js')
    <script src="{{ asset('js/notyf.min.js') }}"></script>
    <script src="{{ asset('js/pagination.js') }}"></script>
@endsection

@section('js')
    <script>
        let title = 'Detail Pembelian Barang'
        let defaultLimitPage = 10;
        let currentPage = 1;
        let totalPage = 1;
        let defaultAscending = 0;
        let defaultSearch = '';
        let customFilter = {};

        let urlParams = new URLSearchParams(window.location.search);
        let dataParams = urlParams.get('r');

        $('#modal-form').on('hidden.bs.modal', function() {
            $(this).find('.modal-body').html('');
        });

        async function showData() {
            $('#modal-form').on('hidden.bs.modal', function() {
                $(this).find('.modal-body').html('');
            });

            $(document).off("click", "#confirm-print").on("click", "#confirm-print", function() {
                const qty = parseInt($("#qty_print").val());
                const maxQty = parseInt($(this).data("max"));
                const qrCodePath = $(this).data("qrcode");
                const namaBarang = $(this).data("barang");
                const tanggal = $(this).data("tanggal");
                const text = $(this).data("text");

                if (isNaN(qty) || qty < 1 || qty > maxQty) {
                    notificationAlert('error', 'Error',
                        `Jumlah print tidak valid. Harus antara 1 hingga ${maxQty}`);
                    return;
                }

                const width = 1020;
                const height = 620;

                const left = (screen.width / 2) - (width / 2);
                const top = (screen.height / 2) - (height / 2);

                const printWindow = window.open(
                    '',
                    'printWindow',
                    `width=${width},height=${height},top=${top},left=${left},resizable=no,scrollbars=no,toolbar=no,menubar=no,location=no,status=no`
                );

                let imagesHtml = '';
                for (let i = 0; i < qty; i++) {
                    if (i % 3 === 0) {
                        if (i !== 0) imagesHtml += `</div></div>`;
                        imagesHtml += `<div class="page"><div class="label-container">`;
                    }

                    let displayName = formatLabelText(namaBarang);


                    imagesHtml += `
                            <div class="label">
                                <div class="label-left">
                                    <img src="${qrCodePath}" alt="QR Code">
                                    <div class="label-date">${escapeHtmlAttr(tanggal ?? '')}</div>
                                </div>

                                <div class="label-text">
                                    <div class="label-name">${escapeHtmlAttr(displayName)}</div>
                                </div>
                            </div>
                        `;

                    if (i === qty - 1) {
                        imagesHtml += `</div></div>`;
                    }
                }

                printWindow.document.write(`
                    <html>
                        <head>
                            <title>Print QR Code</title>
                            <style>
                                @media print {
                                    @page {
                                        size: 115mm 18.5mm;
                                        margin: 0;
                                    }

                                    body, html {
                                        margin: 0;
                                        padding: 0;
                                    }

                                    .page {
                                        page-break-after: always;
                                        width: 115mm;
                                        height: 18.5mm;
                                        margin: 0;
                                        padding: 0;
                                        box-sizing: border-box;
                                    }
                                }

                                body {
                                    font-family: 'Consolas', 'Courier New', monospace;
                                    margin: 0;
                                    padding: 0;
                                }

                                .page {
                                    width: 115mm;
                                    height: 18.5mm;
                                    margin: 0;
                                    padding: 0;
                                    box-sizing: border-box;
                                }

                                .label-container {
                                    display: flex;
                                    flex-wrap: nowrap;
                                    justify-content: flex-start;
                                    column-gap: 4.5mm;
                                }

                                .label {
                                    width: 32mm;
                                    height: 17.5mm;
                                    display: flex;
                                    align-items: center;
                                    padding: 0;
                                    box-sizing: border-box;
                                    margin-top: 0.5mm;
                                    margin-bottom: 0.5mm;
                                    margin-left: 2.5mm;
                                    flex-shrink: 0;
                                    overflow: hidden;
                                }

                                .label-left {
                                    display: flex;
                                    flex-direction: column;
                                    align-items: center;
                                    justify-content: center;
                                    flex-shrink: 0;
                                    margin-right: 0.6mm;
                                }

                                .qr-text {
                                    font-family: 'Consolas', 'Courier New', monospace;
                                    font-size: 5px;
                                    max-width: 15mm;
                                    white-space: nowrap;
                                    overflow: hidden;
                                    text-overflow: ellipsis;
                                    font-weight: bold;
                                }

                                .label img {
                                    width: 13.5mm;
                                    height: 13.5mm;
                                    object-fit: contain;
                                    display: block;
                                }

                                .label-text {
                                    display: flex;
                                    flex-direction: column;
                                    justify-content: flex-start;
                                    height: 100%;
                                    width: 17.2mm;
                                    min-width: 0;
                                    overflow: hidden;
                                    padding-top: 0.2mm;
                                    padding-bottom: 0.2mm;
                                    box-sizing: border-box;
                                    font-family: 'Consolas', 'Courier New', monospace;
                                }

                                .label-name {
                                    font-family: 'Consolas', 'Courier New', monospace;
                                    font-size: 9.5px;
                                    line-height: 1.08;
                                    font-weight: bold;
                                    word-break: break-word;
                                    overflow-wrap: anywhere;
                                    overflow: hidden;
                                    flex: 1 1 auto;
                                    min-height: 0;
                                    margin-bottom: 0;
                                }

                                .label-date {
                                    font-family: 'Consolas', 'Courier New', monospace;
                                    font-size: 7.5px;
                                    line-height: 1;
                                    max-width: 14mm;
                                    white-space: nowrap;
                                    overflow: hidden;
                                    text-align: center;
                                    font-weight: bold;
                                    flex-shrink: 0;
                                    margin-top: 0.4mm;
                                }
                            </style>
                        </head>
                        <body>${imagesHtml}</body>
                    </html>
                `);

                printWindow.document.close();

                printWindow.onload = function() {
                    fitPrintLabelNames(printWindow);
                    printWindow.focus();
                    setTimeout(() => {
                        fitPrintLabelNames(printWindow);
                        printWindow.print();
                    }, 50);
                };

                const handleAfterPrint = () => {
                    printWindow.close();
                    setTimeout(() => {
                        const input = document.getElementById('qty_print');
                        if (input) {
                            input.blur();
                            setTimeout(() => {
                                input.focus();
                                input.select();
                            }, 10);
                        }
                    }, 300);
                    window.removeEventListener('afterprint', handleAfterPrint);
                };

                window.addEventListener('afterprint', handleAfterPrint);
            });
        }

        function formatLabelText(namaBarang) {
            return String(namaBarang ?? '').trim().replace(/\s+/g, ' ');
        }

        function escapeHtmlAttr(str) {
            return String(str ?? '')
                .replace(/&/g, '&amp;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#39;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;');
        }

        function fitPrintLabelNames(printWin) {
            const doc = printWin && printWin.document;
            if (!doc) return;

            const labels = doc.querySelectorAll('.label-text');
            labels.forEach((box) => {
                const nameEl = box.querySelector('.label-name');
                if (!nameEl) return;

                if (!nameEl.dataset.fullText) {
                    nameEl.dataset.fullText = nameEl.textContent || '';
                }

                const fullText = nameEl.dataset.fullText.trim().replace(/\s+/g, ' ');
                if (!fullText) return;
                nameEl.textContent = fullText;

                const boxRect = box.getBoundingClientRect();
                const nameRect = nameEl.getBoundingClientRect();
                const dateEl = box.querySelector('.label-date');
                const availableHeight = dateEl
                    ? (dateEl.getBoundingClientRect().top - 1.5 - nameRect.top)
                    : (nameEl.clientHeight || (boxRect.bottom - nameRect.top));

                if (!availableHeight || availableHeight < 12) {
                    return;
                }

                if (nameEl.scrollHeight <= availableHeight + 1) {
                    return;
                }

                let low = 1;
                let high = fullText.length;
                let best = '';

                while (low <= high) {
                    const mid = Math.floor((low + high) / 2);
                    const candidate = fullText.slice(0, mid).trimEnd();
                    nameEl.textContent = candidate + '...';

                    if (nameEl.scrollHeight <= availableHeight + 1) {
                        best = nameEl.textContent;
                        low = mid + 1;
                    } else {
                        high = mid - 1;
                    }
                }

                nameEl.textContent = best || fullText;
            });
        }

        $(document).on("click", ".open-modal-print", function() {
            const maxQty = $(this).data("qty");
            const qrCodePath = $(this).data("qrcode");
            const namaBarang = $(this).data("barang");
            const tanggal = $(this).data("tanggal");
            const text = $(this).data("text");

            $("#modal-form .modal-body").html("");
            $("#modal-title").html(`Form Print QR Code`);
            $("#modal-form").modal("show");

            $("#modal-form .modal-body").html(`
                <div class="mb-3">
                    <label for="qty_print" class="form-label">Jumlah Print</label>
                    <input type="number" id="qty_print" class="form-control" min="1" max="${maxQty}" value="${maxQty}">
                    <small class="form-text text-danger">Maksimum: ${maxQty}</small>
                </div>
                <div class="justify-content-end">
                    <button type="button" class="btn btn-primary w-100" id="confirm-print"
                        data-text="${escapeHtmlAttr(text)}" data-tanggal="${escapeHtmlAttr(tanggal)}" data-qrcode="${escapeHtmlAttr(qrCodePath)}" data-barang="${escapeHtmlAttr(namaBarang)}" data-max="${maxQty}">
                        <i class="fa fa-print mr-1"></i>Konfirmasi Print
                    </button>
                </div>
            `);
        });

        $(document).on("click", ".open-modal-print-all", function() {
            const itemsJson = $(this).data("items");

            let items;
            if (typeof itemsJson === "string") {
                items = JSON.parse(decodeURIComponent(itemsJson));
            } else {
                items = itemsJson;
            }

            $("#modal-form .modal-body").html("");
            $("#modal-title").html(`Form Print QR Code Semua Barang`);
            $("#modal-form").modal("show");

            let formHtml = `<form id="print-all-form">`;

            items.forEach((item, index) => {
                formHtml += `
                    <div class="mb-3">
                        <label class="form-label">${index + 1}. ${item.nama_barang}</label>
                        <input type="number" class="form-control qty-print-all"
                            name="qty_print_all[${item.id}]"
                            min="0" max="${item.qty}"
                            value="${item.qty}"
                            data-qrcode="${escapeHtmlAttr(item.qrcode_path)}"
                            data-nama="${escapeHtmlAttr(item.nama_barang_label || item.nama_barang)}"
                            data-text="${escapeHtmlAttr(item.qrcode)}"
                            data-tanggal="${escapeHtmlAttr(item.tanggal)}">
                        <small class="form-text text-danger">Maksimum: ${item.qty}</small>
                    </div>
                `;
            });

            formHtml += `
                    <div class="justify-content-end">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fa fa-print mr-1"></i>Konfirmasi Print Semua
                        </button>
                    </div>
                </form>`;

            $("#modal-form .modal-body").html(formHtml);
        });

        $(document).off("submit", "#print-all-form").on("submit", "#print-all-form", function(e) {
            e.preventDefault();

            const width = 1020;
            const height = 620;

            const left = (screen.width / 2) - (width / 2);
            const top = (screen.height / 2) - (height / 2);

            const printWindow = window.open(
                '',
                'printWindow',
                `width=${width},height=${height},top=${top},left=${left},resizable=no,scrollbars=no,toolbar=no,menubar=no,location=no,status=no`
            );
            let imagesHtml = '';
            let count = 0;

            $(".qty-print-all").each(function() {
                const qty = parseInt($(this).val());
                const max = parseInt($(this).attr("max"));
                const qrCodePath = $(this).data("qrcode");
                const namaBarang = $(this).data("nama");
                const tanggal = $(this).data("tanggal");
                const text = $(this).data("text");

                if (!isNaN(qty) && qty > 0 && qty <= max) {
                    for (let i = 0; i < qty; i++) {
                        if (count % 3 === 0) {
                            if (count !== 0) imagesHtml += `</div></div>`;
                            imagesHtml += `<div class="page"><div class="label-container">`;
                        }

                        let displayName = formatLabelText(namaBarang);

                        imagesHtml += `
                            <div class="label">
                                <div class="label-left">
                                    <img src="${qrCodePath}" alt="QR Code">
                                    <div class="label-date">${escapeHtmlAttr(tanggal ?? '')}</div>
                                </div>

                                <div class="label-text">
                                    <div class="label-name">${escapeHtmlAttr(displayName)}</div>
                                </div>
                            </div>
                        `;
                        count++;
                    }
                }
            });

            if (count > 0) {
                imagesHtml += `</div></div>`;

                printWindow.document.write(`
                    <html>
                        <head>
                            <title>Print QR Code</title>
                            <style>
                                @media print {
                                    @page {
                                        size: 115mm 18.5mm;
                                        margin: 0;
                                    }

                                    body, html {
                                        margin: 0;
                                        padding: 0;
                                    }

                                    .page {
                                        page-break-after: always;
                                        width: 115mm;
                                        height: 18.5mm;
                                        margin: 0;
                                        padding: 0;
                                        box-sizing: border-box;
                                    }
                                }

                                body {
                                    font-family: 'Consolas', 'Courier New', monospace;
                                    margin: 0;
                                    padding: 0;
                                }

                                .page {
                                    width: 115mm;
                                    height: 18.5mm;
                                    margin: 0;
                                    padding: 0;
                                    box-sizing: border-box;
                                }

                                .label-container {
                                    display: flex;
                                    flex-wrap: nowrap;
                                    justify-content: flex-start;
                                    column-gap: 4.5mm;
                                }

                                .label {
                                    width: 32mm;
                                    height: 17.5mm;
                                    display: flex;
                                    align-items: center;
                                    padding: 0;
                                    box-sizing: border-box;
                                    margin-top: 0.5mm;
                                    margin-bottom: 0.5mm;
                                    margin-left: 2.5mm;
                                    flex-shrink: 0;
                                    overflow: hidden;
                                }

                                .label-left {
                                    display: flex;
                                    flex-direction: column;
                                    align-items: center;
                                    justify-content: center;
                                    flex-shrink: 0;
                                    margin-right: 0.6mm;
                                }

                                .qr-text {
                                    font-family: 'Consolas', 'Courier New', monospace;
                                    font-size: 5px;
                                    max-width: 15mm;
                                    white-space: nowrap;
                                    overflow: hidden;
                                    text-overflow: ellipsis;
                                    font-weight: bold;
                                }

                                .label img {
                                    width: 13.5mm;
                                    height: 13.5mm;
                                    object-fit: contain;
                                    display: block;
                                }

                                .label-text {
                                    display: flex;
                                    flex-direction: column;
                                    justify-content: flex-start;
                                    height: 100%;
                                    width: 17.2mm;
                                    min-width: 0;
                                    overflow: hidden;
                                    padding-top: 0.2mm;
                                    padding-bottom: 0.2mm;
                                    box-sizing: border-box;
                                    font-family: 'Consolas', 'Courier New', monospace;
                                }

                                .label-name {
                                    font-family: 'Consolas', 'Courier New', monospace;
                                    font-size: 9.5px;
                                    line-height: 1.08;
                                    font-weight: bold;
                                    word-break: break-word;
                                    overflow-wrap: anywhere;
                                    overflow: hidden;
                                    flex: 1 1 auto;
                                    min-height: 0;
                                    margin-bottom: 0;
                                }

                                .label-date {
                                    font-family: 'Consolas', 'Courier New', monospace;
                                    font-size: 7.5px;
                                    line-height: 1;
                                    max-width: 14mm;
                                    white-space: nowrap;
                                    overflow: hidden;
                                    text-align: center;
                                    font-weight: bold;
                                    flex-shrink: 0;
                                    margin-top: 0.4mm;
                                }
                            </style>
                        </head>
                        <body>${imagesHtml}</body>
                    </html>
                `);

                printWindow.document.close();

                printWindow.onload = function() {
                    fitPrintLabelNames(printWindow);
                    printWindow.focus();
                    setTimeout(() => {
                        fitPrintLabelNames(printWindow);
                        printWindow.print();
                    }, 50);
                };

                const handleAfterPrint = () => {
                    printWindow.close();
                    window.removeEventListener('afterprint', handleAfterPrint);
                };

                window.addEventListener('afterprint', handleAfterPrint);
            } else {
                notificationAlert('error', 'Error', 'Tidak ada barang yang dipilih untuk dicetak.');
            }
        });

        async function getListData(limit = 10, page = 1, ascending = 0, search = '', customFilter = {}) {
            const detailBody = document.getElementById('listData');
            const detailFooter = document.getElementById('detail-footer');
            let filterParams = {};

            let skelRows = '';
            const skelCount = Math.min(Math.max(parseInt(limit, 10) || 10, 5), 12);
            for (let i = 0; i < skelCount; i++) {
                skelRows += `
                    <tr>
                        <td class="text-center"><span class="pbd-skel" style="width:18px;"></span></td>
                        <td><span class="pbd-skel" style="width:130px;"></span></td>
                        <td><span class="pbd-skel" style="width:155px;"></span></td>
                        <td class="text-right"><span class="pbd-skel" style="width:28px;"></span></td>
                        <td class="text-right"><span class="pbd-skel" style="width:70px;"></span></td>
                        <td class="text-right"><span class="pbd-skel" style="width:78px;"></span></td>
                        <td class="text-right"><span class="pbd-skel" style="width:28px;"></span></td>
                        <td class="text-right"><span class="pbd-skel" style="width:28px;"></span></td>
                        <td class="text-center">
                            <div class="d-flex justify-content-center" style="gap:0.3rem;">
                                <span class="pbd-skel pbd-skel-btn"></span>
                                <span class="pbd-skel pbd-skel-btn"></span>
                                <span class="pbd-skel pbd-skel-btn"></span>
                                <span class="pbd-skel pbd-skel-btn"></span>
                            </div>
                        </td>
                    </tr>`;
            }
            detailBody.innerHTML = skelRows;
            detailFooter.innerHTML = '';

            try {
                let response = await renderAPI('GET', '{{ route('tb.pb.getDetail') }}', {
                    pembelian_barang_id: dataParams,
                    page: page,
                    limit: limit,
                    ascending: ascending,
                    search: search,
                    ...filterParams
                });

                if (response.status === 200) {
                    const data = response.data.data;
                    const pagination = response.data.pagination;

                    $('#no_nota').text(data.no_nota || '-');
                    $('#nama_supplier').text(data.nama_supplier || '-');
                    $('#tgl_nota').text(data.tgl_nota || '-');
                    $('#total_transaksi').text(data.total);

                    detailBody.innerHTML = '';
                    detailFooter.innerHTML = '';

                    if (!data.detail || data.detail.length === 0) {
                        // Jika array kosong
                        detailBody.innerHTML = `
                    <tr class="text-dark">
                        <td class="text-center" colspan="10">Tidak ada data</td>
                    </tr>`;
                        $('#countPage').text("0 - 0");
                        $('#totalPage').text("0");
                        return; // stop eksekusi selanjutnya
                    }

                    let subTotal = 0;
                    totalPage = pagination.total_pages;
                    currentPage = pagination.current_page;

                    const jsonItems = encodeURIComponent(JSON.stringify(data.detail));

                    data.detail.forEach((item, index) => {
                        let buttons = [];

                        // if (hasPermission(['PUT /pembelianbarang/edit/detail-pembelian-barang'])) {
                        buttons.push(`
                        <button type="button" class="pbd-act-btn pbd-act-edit" data-container="body" data-toggle="tooltip" data-placement="top"
                            title="Edit Barang" onClick="openModalEdit('${btoa(JSON.stringify(item))}')">
                            <i class="fa fa-edit"></i>
                            <span class="d-none d-md-inline">Edit</span>
                        </button>
                    `);
                        // }

                        buttons.push(`
                    <a href="${item.qrcode_path}"
                    download="${item.qrcode}.png"
                    class="pbd-act-btn pbd-act-dl"
                    data-container="body"
                    data-toggle="tooltip"
                    data-placement="top"
                    title="Unduh QR Code">
                        <i class="fa fa-download"></i>
                        <span class="d-none d-md-inline">Unduh</span>
                    </a>
                `);

                        buttons.push(`
                    <button type="button" class="pbd-act-btn pbd-act-print open-modal-print" data-container="body" data-toggle="tooltip" data-placement="top"
                        title="Atur print QR Code"
                        data-text="${escapeHtmlAttr(item.qrcode)}" data-tanggal="${escapeHtmlAttr(item.tanggal)}" data-qty="${item.qty}" data-barang="${escapeHtmlAttr(item.nama_barang_label || item.nama_barang)}" data-qrcode="${escapeHtmlAttr(item.qrcode_path)}">
                        <i class="fa fa-print"></i>
                        <span class="d-none d-md-inline">Print</span>
                    </button>
                `);

                        buttons.push(`
                <button type="button" class="pbd-act-btn pbd-act-del" data-container="body" data-toggle="tooltip" data-placement="top"
                    onclick="deleteData('${encodeURIComponent(JSON.stringify(item))}')"
                    title="Hapus ${title}: ${item.nama_barang}"
                    data-id='${item.id}'
                    data-name='${item.nama_barang}'>
                    <i class="fa fa-trash-alt"></i>
                    <span class="d-none d-md-inline">Hapus</span>
                </button>`);

                        detailBody.innerHTML += `
                <tr>
                    <td class="text-center">${index + 1}</td>
                    <td>
                        <div class="d-flex align-items-start" style="gap: 10px; flex-wrap: wrap;">
                            <img src="${item.qrcode_path}" alt="QR Code" style="max-width: 50px; max-height: 50px; object-fit: contain;">
                            <div class="d-flex flex-column" style="flex: 1; min-width: 0;">
                                <span id="qrcode-text-${index}" class="mr-2 mb-1 text-dark font-weight-bold text-truncate" style="max-width: 150px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                    ${item.qrcode || '-'}
                                </span>
                                <button type="button" class="btn btn-sm btn-outline-primary copy-btn" data-target="qrcode-text-${index}">
                                    <i class="fas fa-copy"></i>
                                </button>
                            </div>
                        </div>
                    </td>
                    <td style="word-break: break-word; white-space: normal;">${item.nama_barang}</td>
                    <td class="text-right">${item.qty}</td>
                    <td class="text-right">${item.format_harga_barang}</td>
                    <td class="text-right">${item.total_harga}</td>
                    <td class="text-right">${item.qty_out}</td>
                    <td class="text-right">${item.qty_now}</td>
                    <td>
                        <div class="d-flex flex-wrap justify-content-center" style="gap: 0.5rem;">
                            ${buttons.join('')}
                        </div>
                    </td>
                </tr>`;
                    });

                    // Footer subtotal
                    detailFooter.innerHTML = `
            <tr>
                <th colspan="5" class="text-right">SubTotal</th>
                <th class="text-right">${data.sub_total}</th>
                <th colspan="2"></th>
                <th>
                    <button type="button" class="btn btn-info btn-sm w-100 open-modal-print-all" data-container="body" data-toggle="tooltip" data-placement="top"
                        title="Atur semua print QR Code"
                        data-items='${jsonItems}'>
                        <i class="fa fa-print"></i> Print Semua
                    </button>
                </th>
            </tr>`;

                    const notyf = new Notyf({
                        duration: 2000,
                        position: {
                            x: 'center',
                            y: 'top'
                        },
                    });

                    document.querySelectorAll('.copy-btn').forEach(button => {
                        button.addEventListener('click', function() {
                            const targetId = this.getAttribute('data-target');
                            const targetText = document.getElementById(targetId)?.textContent;

                            if (targetText) {
                                navigator.clipboard.writeText(targetText).then(() => {
                                    notyf.success('QR Code berhasil disalin!');
                                }).catch(() => {
                                    notyf.error('Gagal menyalin QR Code');
                                });
                            } else {
                                notyf.error('Data QR Code tidak ditemukan');
                            }
                        });
                    });

                    let display_from = (limit * (currentPage - 1)) + 1;
                    let display_to = Math.min(display_from + data.detail.length - 1, pagination.total);

                    $('#countPage').text(`${display_from} - ${display_to}`);
                    $('#totalPage').text(`${pagination.total}`);
                    $('[data-toggle="tooltip"]').tooltip();
                    renderPagination();

                } else {
                    // Response bukan 200
                    detailBody.innerHTML = `
            <tr class="text-dark">
                <td class="text-center" colspan="10">Tidak ada data</td>
            </tr>`;
                    $('#countPage').text("0 - 0");
                    $('#totalPage').text("0");
                }
            } catch (err) {
                detailBody.innerHTML = `
        <tr class="text-danger">
            <td colspan="10" class="text-center">Gagal memuat data detail.</td>
        </tr>`;
                $('#countPage').text("0 - 0");
                $('#totalPage').text("0");
            }
        }

        let qtyTimer;

        async function openModalEdit(encodedItem) {
            const item = JSON.parse(atob(encodedItem));
            $('#edit_barang').html(item.nama_barang);

            $('#edit_id_detail').val(item.id);
            $('#edit_qty').val(item.qty);
            $('#edit_harga_barang').val(item.harga_barang);

            const minQty = item.qty_out > 0 ? item.qty_out : 1;

            $('#edit_qty').attr('min', minQty);
            $('#min_qty').text(minQty);

            $('#edit_qty').off('input').on('input', function() {
                const $this = $(this);

                // reset timer setiap ngetik
                clearTimeout(qtyTimer);

                qtyTimer = setTimeout(() => {
                    let val = parseFloat($this.val());

                    if (isNaN(val) || val < minQty) {
                        $this.val(minQty);
                    }
                }, 800); // ⏱️ delay 800ms (bisa ubah jadi 1000ms = 1 detik)
            });

            $('#edit_pin, #edit_message').val('').removeClass('is-invalid');
            $('#modalEditDetail').modal('show');
        }

        async function submitEditDetail(e) {
            e.preventDefault();

            const pin = $('#edit_pin').val().trim();
            const message = $('#edit_message').val().trim();

            $('#edit_pin').toggleClass('is-invalid', !pin);
            $('#edit_message').toggleClass('is-invalid', !message);

            if (!pin) {
                return notificationAlert('error', 'Gagal', 'PIN tidak boleh kosong!');
            }
            if (!message) {
                return notificationAlert('error', 'Gagal', 'Pesan tidak boleh kosong!');
            }

            const submitBtn = $(e.target).find('button[type="submit"]');
            const originalBtnHTML = submitBtn.html();

            submitBtn
                .html(
                    '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Memperbarui...'
                )
                .prop('disabled', true);

            const payload = {
                id: $('#edit_id_detail').val(),
                qty: $('#edit_qty').val(),
                harga_barang: $('#edit_harga_barang').val().replace(/\./g, ''),
                user_id: {{ auth()->user()->id }},
                toko_id: {{ auth()->user()->toko_id }},
                pin: pin,
                message: message
            };

            try {
                let response = await renderAPI('PUT', '{{ route('tb.pb.putDetail') }}', payload);

                if (response.status === 200) {
                    $('#modalEditDetail').modal('hide');
                    notificationAlert('success', 'Berhasil', response.data.message || 'Data berhasil diperbarui!');

                    await getListData(defaultLimitPage, currentPage, defaultAscending, defaultSearch, customFilter);
                } else {
                    notificationAlert('error', 'Pemberitahuan', response.data.message || 'Gagal memperbarui data.');
                }
            } catch (error) {
                const resp = error.response?.data;
                notificationAlert(
                    'error',
                    'Kesalahan',
                    resp?.errors?.exception || resp?.message || 'Terjadi kesalahan server.'
                );
            } finally {
                submitBtn.html(originalBtnHTML).prop('disabled', false);
            }
        }

        $('#formEditDetail').on('submit', submitEditDetail);

        async function deleteData(encodedData) {
            let data = JSON.parse(decodeURIComponent(encodedData));

            swal({
                title: `Hapus ${title}`,
                html: `
                    <p class="font-weight-bold">${title} ${data.nama_barang} akan dihapus!</p>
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
                        'DELETE',
                        '{{ route('tb.pb.deleteDetail') }}', {
                            id: data.id,
                            deleted_by: {{ auth()->user()->id }},
                            toko_id: {{ auth()->user()->toko_id }},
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

        async function initPageLoad() {
            await Promise.all([
                getListData(defaultLimitPage, currentPage, defaultAscending, defaultSearch, customFilter),
                searchList(),
                showData(),
            ])
        }
    </script>
@endsection
