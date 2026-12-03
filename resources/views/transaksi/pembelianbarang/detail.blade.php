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

        .table tbody tr {
            height: 20px;
            line-height: 1.2;
        }

        .table tbody tr td {
            padding: 8px;
        }

        .btn-small {
            padding: 4px 8px;
            font-size: 12px;
            line-height: 1.2;
        }

        .status-select-small {
            height: 30px;
            font-size: 12px;
            padding: 4px 8px;
        }
    </style>
@endsection

@section('content')
    <div class="pcoded-main-container">
        <div class="pcoded-content pt-1 mt-1">
            @include('components.breadcrumbs')
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center flex-wrap">
                            <a href="{{ url()->previous() }}" class="btn btn-danger mb-2">Kembali</a>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <ul class="list-group list-group-flush">
                                        <li class="list-group-item">
                                            <div class="d-flex">
                                                <div class="mr-2">
                                                    <h5 class="mb-0"><i class="fa fa-barcode"></i> Nomor Nota</h5>
                                                </div>
                                                <span id="no_nota"
                                                    class="badge badge-pill badge-primary ml-auto align-self-center"></span>
                                            </div>
                                        </li>
                                        <li class="list-group-item">
                                            <div class="d-flex">
                                                <div class="mr-2">
                                                    <h5 class="mb-0"><i class="fa fa-user"></i> Nama Supplier</h5>
                                                </div>
                                                <span id="nama_supplier"
                                                    class="badge badge-pill badge-secondary ml-auto align-self-center"></span>
                                            </div>
                                        </li>
                                    </ul>
                                </div>

                                <div class="col-md-6">
                                    <ul class="list-group list-group-flush">
                                        <li class="list-group-item">
                                            <div class="d-flex">
                                                <div class="mr-2">
                                                    <h5 class="mb-0"><i class="fa fa-calendar-day"></i> Tanggal Nota</h5>
                                                </div>
                                                <span id="tgl_nota"
                                                    class="badge badge-pill badge-secondary ml-auto align-self-center"></span>
                                            </div>
                                        </li>
                                        <li class="list-group-item">
                                            <div class="d-flex">
                                                <div class="mr-2">
                                                    <h5 class="mb-0"><i class="fa fa-wallet"></i> Total Transaksi</h5>
                                                </div>
                                                <span id="total_transaksi"
                                                    class="badge badge-pill badge-secondary ml-auto align-self-center"></span>
                                            </div>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <hr class="mt-0">
                            <div class="row">
                                <div class="col-12 d-flex justify-content-end" style="gap: 10px;">
                                    <div class="mb-2" style="width: 100%; max-width: 200px;">
                                        <select name="limitPage" id="limitPage" class="form-control">
                                            <option value="10">10</option>
                                            <option value="20">20</option>
                                            <option value="30">30</option>
                                            <option value="50">50</option>
                                            <option value="100">100</option>
                                            <option value="200">200</option>
                                            <option value="300">300</option>
                                        </select>
                                    </div>
                                    <div class="mb-2" style="width: 100%; max-width: 300px;">
                                        <input id="tb-search" class="tb-search form-control" type="search" name="search"
                                            placeholder="Cari Data" aria-label="search">
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="table-responsive">
                                        <table class="table table-bordered">
                                            <thead>
                                                <tr class="tb-head">
                                                    <th style="width: 40px;" class="text-center">No</th>
                                                    <th style="min-width: 200px;">QR Code</th>
                                                    <th style="min-width: 200px;">Barang</th>
                                                    <th class="text-right">Qty IN</th>
                                                    <th class="text-right">Harga</th>
                                                    <th class="text-right">Total</th>
                                                    <th class="text-right">Qty OUT</th>
                                                    <th class="text-right">Qty Sisa</th>
                                                    <th class="text-center">Aksi</th>
                                                </tr>
                                            </thead>
                                            <tbody id="listData">
                                            </tbody>
                                            <tfoot id="detail-footer">
                                            </tfoot>
                                        </table>
                                    </div>
                                    <div
                                        class="d-flex flex-column flex-md-row justify-content-between align-items-center p-3">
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
                                    <div class="qr-text">${text ?? ''}</div>
                                </div>

                                <div class="label-text">
                                    <div class="label-name">${displayName}</div>
                                    <div class="label-date">${tanggal ?? ''}</div>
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
                                        size: 110mm 17mm;
                                        margin: 0;
                                    }

                                    body, html {
                                        margin: 0;
                                        padding: 0;
                                    }

                                    .page {
                                        page-break-after: always;
                                        width: 110mm;
                                        height: 17mm;
                                        margin: 0;
                                        padding: 0;
                                        box-sizing: border-box;
                                    }
                                }

                                body {
                                    font-family: Arial, sans-serif;
                                }

                                .label-container {
                                    display: flex;
                                    flex-wrap: nowrap;
                                    justify-content: flex-start;
                                    column-gap: 2mm;
                                }

                                .label {
                                    width: 32mm;
                                    height: 15mm;
                                    display: flex;
                                    align-items: center;
                                    padding: 0;
                                    box-sizing: border-box;
                                    margin-top: 0.5mm;
                                    margin-bottom: 0.5mm;
                                    margin-left: 2.5mm;
                                }

                                .label-left {
                                    display: flex;
                                    flex-direction: column;
                                    align-items: center;
                                }

                                .qr-text {
                                    font-size: 5px;
                                    max-width: 16mm;
                                    white-space: nowrap;
                                    overflow: hidden;
                                    text-overflow: ellipsis;
                                    font-weight: bold;
                                }

                                .label img {
                                    width: 14mm;
                                    height: 14mm;
                                    object-fit: contain;
                                    margin-right: 0.5mm;
                                }

                                .label-text {
                                    display: flex;
                                    flex-direction: column;
                                    justify-content: space-between;
                                    height: 100%;
                                    margin-top: 0.5mm;
                                }

                                .label-name {
                                    font-size: 10px;
                                    line-height: 1.2;
                                    font-weight: bold;
                                }

                                .label-date {
                                    font-size: 8px;
                                    max-width: 16mm;
                                    white-space: nowrap;
                                    overflow: hidden;
                                    text-overflow: ellipsis;
                                    text-align: left;
                                    margin-bottom: 0.5mm;
                                    font-weight: bold;
                                }
                            </style>
                        </head>
                        <body>${imagesHtml}</body>
                    </html>
                `);

                printWindow.document.close();

                printWindow.onload = function() {
                    printWindow.focus();
                    setTimeout(() => {
                        printWindow.print();
                    }, 0);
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
            const words = namaBarang.trim().split(/\s+/);
            let result = '';
            let totalLength = 0;

            for (let i = 0; i < words.length; i++) {
                let word = words[i];
                if (word.length > 7) {
                    word = word.substring(0, 7) + '..';
                }

                let wordWithSpace = (result ? ' ' : '') + word;
                if (totalLength + wordWithSpace.length > 40) {
                    result += '..';
                    break;
                }

                result += wordWithSpace;
                totalLength = result.length;
            }

            return result;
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
                        data-text="${text}" data-tanggal="${tanggal}" data-qrcode="${qrCodePath}" data-barang="${namaBarang}" data-max="${maxQty}">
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
                            data-qrcode="${item.qrcode_path}"
                            data-nama="${item.nama_barang}"
                            data-text="${item.qrcode}"
                            data-tanggal="${item.tanggal}">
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
                                    <div class="qr-text">${text ?? ''}</div>
                                </div>

                                <div class="label-text">
                                    <div class="label-name">${displayName}</div>
                                    <div class="label-date">${tanggal ?? ''}</div>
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
                                        size: 110mm 17mm;
                                        margin: 0;
                                    }

                                    body, html {
                                        margin: 0;
                                        padding: 0;
                                    }

                                    .page {
                                        page-break-after: always;
                                        width: 110mm;
                                        height: 17mm;
                                        margin: 0;
                                        padding: 0;
                                        box-sizing: border-box;
                                    }
                                }

                                body {
                                    font-family: Arial, sans-serif;
                                }

                                .label-container {
                                    display: flex;
                                    flex-wrap: nowrap;
                                    justify-content: flex-start;
                                    column-gap: 2mm;
                                }

                                .label {
                                    width: 32mm;
                                    height: 15mm;
                                    display: flex;
                                    align-items: center;
                                    padding: 0;
                                    box-sizing: border-box;
                                    margin-top: 0.5mm;
                                    margin-bottom: 0.5mm;
                                    margin-left: 2.5mm;
                                }

                                .label-left {
                                    display: flex;
                                    flex-direction: column;
                                    align-items: center;
                                }

                                .qr-text {
                                    font-size: 5px;
                                    max-width: 16mm;
                                    white-space: nowrap;
                                    overflow: hidden;
                                    text-overflow: ellipsis;
                                    font-weight: bold;
                                }

                                .label img {
                                    width: 14mm;
                                    height: 14mm;
                                    object-fit: contain;
                                    margin-right: 0.5mm;
                                }

                                .label-text {
                                    display: flex;
                                    flex-direction: column;
                                    justify-content: space-between;
                                    height: 100%;
                                    margin-top: 0.5mm;
                                }

                                .label-name {
                                    font-size: 10px;
                                    line-height: 1.2;
                                    font-weight: bold;
                                }

                                .label-date {
                                    font-size: 8px;
                                    max-width: 16mm;
                                    white-space: nowrap;
                                    overflow: hidden;
                                    text-overflow: ellipsis;
                                    text-align: left;
                                    margin-bottom: 0.5mm;
                                    font-weight: bold;
                                }
                            </style>
                        </head>
                        <body>${imagesHtml}</body>
                    </html>
                `);

                printWindow.document.close();

                printWindow.onload = function() {
                    printWindow.focus();
                    setTimeout(() => {
                        printWindow.print();
                    }, 0);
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

            detailBody.innerHTML = `
        <tr id="loading-spinner">
            <td colspan="10" class="text-center py-4">
                <div class="spinner-border text-primary" role="status">
                    <span class="sr-only">Loading...</span>
                </div>
            </td>
        </tr>
    `;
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
                        <button type="button" class="btn btn-outline-warning btn-sm" style="min-width: 120px;" data-container="body" data-toggle="tooltip" data-placement="top"
                            title="Edit Barang" onClick="openModalEdit('${btoa(JSON.stringify(item))}')">
                            <i class="fa fa-edit"></i>
                            <span class="d-none d-md-inline"> Edit</span>
                        </button>
                    `);
                        // }

                        buttons.push(`
                    <a href="${item.qrcode_path}"
                    download="${item.qrcode}.png"
                    class="btn btn-outline-success btn-sm"
                    style="min-width: 120px;"
                    data-container="body"
                    data-toggle="tooltip"
                    data-placement="top"
                    title="Unduh QR Code">
                        <i class="fa fa-download"></i>
                        <span class="d-none d-md-inline"> Unduh</span>
                    </a>
                `);

                        buttons.push(`
                    <button type="button" class="btn btn-outline-info btn-sm open-modal-print" style="min-width: 120px;" data-container="body" data-toggle="tooltip" data-placement="top"
                        title="Atur print QR Code"
                        data-text="${item.qrcode}" data-tanggal="${item.tanggal}" data-qty="${item.qty}" data-barang="${item.nama_barang}" data-qrcode="${item.qrcode_path}">
                        <i class="fa fa-print"></i>
                        <span class="d-none d-md-inline"> Print</span>
                    </button>
                `);

                        buttons.push(`
                <button type="button" class="btn btn-outline-danger btn-sm" style="min-width: 120px;" data-container="body" data-toggle="tooltip" data-placement="top"
                    onclick="deleteData('${encodeURIComponent(JSON.stringify(item))}')"
                    title="Hapus ${title}: ${item.nama_barang}"
                    data-id='${item.id}'
                    data-name='${item.nama_barang}'>
                    <i class="fa fa-trash-alt"></i>
                    <span class="d-none d-md-inline"> Hapus</span>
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
