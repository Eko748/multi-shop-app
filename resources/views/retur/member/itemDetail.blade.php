<script>
    let expectedQRCodes = [];

    async function getListData2(limit = 10, page = 1, ascending = 0, search = '', customFilter = {}) {
        const loadingCard = `
            <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12">
                <div class="card shadow-sm border-0 m-0 rounded glossy-card bg-light h-100">
                    <div class="d-flex justify-content-center align-items-center py-5">
                        <div class="spinner-border text-primary" role="status">
                            <span class="sr-only">Loading...</span>
                        </div>
                    </div>
                </div>
            </div>
        `;

        $('#detailData2, #listData2').html(loadingCard);

        let filterParams = {
            ...customFilter
        };

        let getDataRest = await renderAPI(
            'GET',
            '{{ route('retur.member.getDetail') }}', {
                page: page,
                limit: limit,
                ascending: ascending,
                search: search,
                ...filterParams
            }
        ).then(function(response) {
            return response;
        }).catch(function(error) {
            return error.response;
        });

        if (getDataRest && getDataRest.status === 200) {
            const dataArray = getDataRest.data.data.detail || [];

            if (Array.isArray(dataArray) && dataArray.length > 0) {
                let handleDataArray = await Promise.all(
                    dataArray.map(item => handleData2(item))
                );
                await setDetailData2(getDataRest.data.data.item);
                await setListData2(handleDataArray, getDataRest.data.pagination);
            } else {
                const emptyMessage = `
                <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12">
                    <div class="card shadow-sm border-0 m-0 rounded glossy-card bg-light h-100">
                        <div class="text-center my-3" role="alert">
                            Data tidak tersedia untuk ditampilkan.
                        </div>
                    </div>
                </div>`;
                $('#listData2, #detailData2').html(emptyMessage);
                $('#countPage2').text("0 - 0");
                $('#totalPage2').text("0");
            }
        } else {
            let errorMessage = getDataRest?.data?.message || 'Data gagal dimuat';
            const errorAlert = `
                <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12">
                    <div class="card shadow-sm border-0 m-0 rounded glossy-card bg-light h-100">
                        <div class="alert alert-warning text-center mt-4" role="alert">
                            ${errorMessage}
                        </div>
                    </div>
                </div>`;
            $('#listData2, #detailData2').html(errorAlert);
            $('#countPage2').text("0 - 0");
            $('#totalPage2').text("0");
        }
    }

    async function setDetailData2(data) {

        let itemContent = `
        <div class="col-12">
            <div class="row">
                <div class="col-lg-8">
                    <table class="table table-borderless table-sm mb-2">
                        <tbody>
                            <tr>
                                <td><strong>No. Nota</strong></td>
                                <td>: ${data.nota ?? '-'}</td>
                            </tr>
                            <tr>
                                <td><strong>Member</strong></td>
                                <td>: ${data.member}</td>
                            </tr>
                            <tr>
                                <td><strong>Toko</strong></td>
                                <td>: ${data.nama_toko}</td>
                            </tr>
                            <tr>
                                <td><strong>Status</strong></td>
                                <td>: ${data.status}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="col-lg-4 text-right small text-muted">
                    <div><strong>${data.created_by}</strong></div>
                    <div>${data.tanggal}</div>

                    <div class="mt-2">
                        <input
                            type="text"
                            id="scanQrcode"
                            class="form-control form-control-sm text-center"
                            placeholder="Cek Barang dengan Scan QR Code..."
                            autocomplete="off"
                        >
                    </div>
                </div>
            </div>
        </div>
    `;

        $('#detailData2').html(itemContent);

        initScannerInput();
    }

    function initScannerInput() {
        const $input = $('#scanQrcode');

        $input.focus();

        $input.on('keydown', function(e) {
            if (e.key === 'Enter') {

                e.preventDefault();
                e.stopPropagation();

                let scannedCode = $(this).val().trim();

                if (scannedCode !== '') {

                    let found = expectedQRCodes.find(item => item.qrcode === scannedCode);

                    if (found) {
                        notificationAlert(
                            'success',
                            'Sesuai',
                            `QR Code sesuai dengan barang: ${found.barang}`,
                        );
                    } else {
                        notificationAlert(
                            'warning',
                            'Salah',
                            `QR Code tidak termasuk dalam daftar barang yang harus disiapkan`,
                        );
                    }

                    $('#scanQrcode').prop('disabled', true);

                    setTimeout(() => {
                        $('#scanQrcode').val('').prop('disabled', false).focus();
                    }, 500);
                }
            }

        });
    }

    (function() {
        if (window.$ && $.fn.modal && $.fn.modal.Constructor) {
            const proto = $.fn.modal.Constructor.prototype;
            proto._enforceFocus = function() {};
            proto.enforceFocus = function() {};
        }
    })();

     async function handleData2(data) {
        return {
            id: data?.id ?? '-',
            barang: data?.barang ?? '-',
            supplier: data?.supplier ?? '-',
            tipe_kompensasi: data?.tipe_kompensasi ?? '-',
            format_harga_jual: data?.format_harga_jual ?? '-',
            format_hpp: data?.format_hpp ?? '-',
            format_total_hpp_barang: data?.format_total_hpp_barang ?? '-',
            format_jumlah_refund: data?.format_jumlah_refund ?? '-',
            format_total_refund: data?.format_total_refund ?? '-',
            qty_request: data?.qty_request ?? '-',
            qty_barang: data?.qty_barang ?? '-',
            qty_refund: data?.qty_refund ?? '-',
            qty_ke_supplier: data?.qty_ke_supplier ?? '-',
            qty_max_edit: data?.qty_max_edit ?? data?.qty_request ?? 1,
            stok_tersedia: data?.stok_tersedia ?? 0,
            is_retur_kedua: Boolean(data?.is_retur_kedua),
            has_retur_lanjutan: Boolean(data?.has_retur_lanjutan),
            can_edit: data?.can_edit ?? false,
            stock: data?.stock
        };
    }

    async function setListData2(dataList, pagination) {
        expectedQRCodes = [];
        totalPage2 = pagination.total_pages;
        currentPage2 = pagination.current_page;
        let display_from = ((defaultLimitPage2 * (currentPage2 - 1)) + 1);
        let display_to = Math.min(display_from + dataList.length - 1, pagination.total);
        let tdClass = 'text-wrap align-top';
        let getDataTable = `
        <div class="col-12">
            <div class="card shadow-sm border-0 m-0 rounded glossy-card bg-light">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover m-0">
                            <thead class="glossy-thead">
                                <tr>
                                    <th scope="col" class="${tdClass} text-center" style="width:5%">No</th>
                                    <th scope="col" class="${tdClass}" style="width:28%">Barang</th>
                                    <th scope="col" class="${tdClass}" style="width:12%">Kompensasi</th>
                                    <th scope="col" class="${tdClass}" style="width:13%">Qty Retur</th>
                                    <th scope="col" class="${tdClass} text-right" style="width:10%">Harga Jual</th>
                                    <th scope="col" class="${tdClass} text-right" style="width:10%">Hpp</th>
                                    <th scope="col" class="${tdClass} text-right" style="width:10%">Refund</th>
                                    <th scope="col" class="${tdClass} text-right" style="width:7%">Qty ke Suplier</th>
                                    <th scope="col" class="${tdClass} text-center" style="width:5%">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>`;

        dataList.forEach((element, index) => {
            if (element.stock && element.stock.length) {
                element.stock.forEach(s => {
                    expectedQRCodes.push({
                        qrcode: s.qrcode,
                        barang: element.barang
                    });
                });
            }
            const number = display_from + index;

            const editPayload = encodeURIComponent(JSON.stringify({
                id: element.id,
                barang: element.barang,
                tipe_kompensasi: element.tipe_kompensasi,
                qty_request: element.qty_request,
                qty_max_edit: element.qty_max_edit,
                stok_tersedia: element.stok_tersedia,
                is_retur_kedua: element.is_retur_kedua,
            }));

            const lockedTitle = element.has_retur_lanjutan
                ? 'Sudah memiliki retur lanjutan (retur ke-2)'
                : 'Sudah dikirim ke supplier';

            const editButton = element.can_edit ?
                `<button type="button" class="btn btn-sm btn-outline-warning"
                        onclick="openEditDetailRetur('${editPayload}')"
                        data-toggle="tooltip" data-placement="top" title="Koreksi detail retur">
                        <i class="fa fa-edit"></i>
                    </button>` :
                `<span class="badge badge-secondary" title="${lockedTitle}">Terkunci</span>`;

            getDataTable += `
                <tr class="glossy-tr">
                    <td class="${tdClass} text-center">${number}</td>
                    <td class="${tdClass}">
                        <details>
                            <summary>${element.barang}</summary>
                            <p>Supplier: ${element.supplier}</p>
                            ${
                               element.stock && element.stock.length
                                ? `
                                    <div>
                                        <div class="font-weight-bold">Siapkan Barang Berikut.</div>
                                        ${element.stock.map(s => s.html).join('')}
                                    </div>
                                `
                                : '<p>Tidak ada stok</p>'
                            }
                        </details>
                    </td>
                    <td class="${tdClass} text-left">${element.tipe_kompensasi}</td>
                    <td class="${tdClass} text-left"><details><summary>${element.qty_request}</summary><ul><li>Refund: ${element.qty_refund} (Total ${element.format_total_refund})</li><li>Barang: ${element.qty_barang} (Total${element.format_total_hpp_barang})</li></ul></details></td>
                    <td class="${tdClass} text-right">${element.format_harga_jual}</td>
                    <td class="${tdClass} text-right">${element.format_hpp}</td>
                    <td class="${tdClass} text-right">${element.format_jumlah_refund}</td>
                    <td class="${tdClass} text-right">${element.qty_ke_supplier}</td>
                    <td class="${tdClass} text-center">${editButton}</td>
                </tr>
            `;
        });

        getDataTable += `
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>`;

        $('#listData2').html(getDataTable);
        $('#totalPage2').text(pagination.total);
        $('#countPage2').text(`${display_from} - ${display_to}`);
        $('[data-toggle="tooltip"]').tooltip();
        renderPagination('getListData2', '#pagination-js2', totalPage2);
    }

    function editPanelHtml() {
        return `
        <div id="panelEditRetur" class="card border-warning mb-3 d-none">
            <div class="card-header bg-warning d-flex justify-content-between align-items-center py-2">
                <strong><i class="fa fa-edit mr-1"></i>Koreksi Detail Retur: <span id="editRetur-barang"></span></strong>
                <button type="button" class="btn btn-sm btn-light" onclick="closeEditDetailRetur()" title="Tutup">
                    <i class="fa fa-times"></i>
                </button>
            </div>
            <div class="card-body">
                <input type="hidden" id="editRetur-id">
                <div class="row">
                    <div class="col-md-4 form-group">
                        <label for="editRetur-kompensasi">Kompensasi <sup class="text-danger">*</sup></label>
                        <select id="editRetur-kompensasi" class="form-control">
                            <option value="refund">Refund</option>
                            <option value="barang">Barang Sejenis</option>
                        </select>
                    </div>
                    <div class="col-md-4 form-group">
                        <label for="editRetur-qty">Qty Retur <sup class="text-danger">*</sup></label>
                        <input type="number" id="editRetur-qty" class="form-control" min="1">
                        <div id="editRetur-info" class="mt-1"></div>
                    </div>
                    <div class="col-md-4 form-group">
                        <label for="editRetur-pin">PIN Toko <sup class="text-danger">*</sup></label>
                        <input type="password" id="editRetur-pin" class="form-control"
                            placeholder="Masukkan PIN Toko" autocomplete="new-password">
                    </div>
                </div>
                <div class="form-group">
                    <label for="editRetur-message">Alasan <sup class="text-danger">*</sup></label>
                    <textarea id="editRetur-message" class="form-control" rows="2"
                        placeholder="Contoh: salah input qty"></textarea>
                </div>
                <div class="text-right">
                    <button type="button" class="btn btn-secondary" onclick="closeEditDetailRetur()">
                        <i class="fa fa-times mr-1"></i>Batal
                    </button>
                    <button type="button" class="btn btn-warning" id="editRetur-submit" onclick="submitEditDetailRetur()">
                        <i class="fa fa-save mr-1"></i>Simpan Koreksi
                    </button>
                </div>
            </div>
        </div>`;
    }

    function openEditDetailRetur(encodedData) {
        const d = JSON.parse(decodeURIComponent(encodedData));
        const panel = document.getElementById('panelEditRetur');

        if (!panel) {
            notificationAlert('error', 'Gagal', 'Panel edit belum dipasang. Tambahkan ${editPanelHtml()} di renderModalDetail().');
            return;
        }

        $('#editRetur-id').val(d.id);
        $('#editRetur-barang').text(d.barang);
        $('#editRetur-kompensasi').val(d.tipe_kompensasi).prop('disabled', Boolean(d.is_retur_kedua));
        $('#editRetur-qty').val(d.qty_request).attr('max', d.qty_max_edit).data('max', Number(d.qty_max_edit));
        $('#editRetur-info').html(
            `<small class="text-danger">Maks: ${d.qty_max_edit}</small>
             <small class="text-success ml-2">Stok tersedia: ${d.stok_tersedia}</small>`
        );
        $('#editRetur-pin, #editRetur-message').val('');

        $(panel).removeClass('d-none');
        panel.scrollIntoView({
            behavior: 'smooth',
            block: 'start'
        });
        setTimeout(() => $('#editRetur-qty').trigger('focus').select(), 300);
    }

    function closeEditDetailRetur() {
        $('#panelEditRetur').addClass('d-none');
        $('#editRetur-pin, #editRetur-message').val('');
    }

    async function submitEditDetailRetur() {
        const btn = $('#editRetur-submit');
        if (btn.prop('disabled')) return;

        const id = $('#editRetur-id').val();
        const tipe = $('#editRetur-kompensasi').val();
        const qty = parseInt($('#editRetur-qty').val());
        const maxQty = Number($('#editRetur-qty').data('max'));
        const pin = ($('#editRetur-pin').val() || '').trim();
        const message = ($('#editRetur-message').val() || '').trim();

        if (!tipe || isNaN(qty) || qty < 1) {
            return notificationAlert('error', 'Gagal', 'Kompensasi dan qty wajib diisi dengan benar!');
        }
        if (maxQty && qty > maxQty) {
            return notificationAlert('error', 'Gagal', `Qty maksimal ${maxQty}!`);
        }
        if (!pin) {
            return notificationAlert('error', 'Gagal', 'PIN tidak boleh kosong!');
        }
        if (!message) {
            return notificationAlert('error', 'Gagal', 'Alasan tidak boleh kosong!');
        }

        const originalHtml = btn.html();
        btn.prop('disabled', true).html(
            '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Menyimpan'
        );

        try {
            const res = await renderAPI(
                'PUT',
                '{{ route('retur.member.putDetail') }}', {
                    id: id,
                    toko_id: {{ auth()->user()->toko_id }},
                    user_id: {{ auth()->user()->id }},
                    tipe_kompensasi: tipe,
                    qty_request: qty,
                    pin: pin,
                    message: message,
                }
            ).then(r => r).catch(e => e.response);

            if (res && res.status == 200) {
                notificationAlert('success', 'Pemberitahuan', res.data.message || 'Berhasil diperbarui.');
                closeEditDetailRetur();

                await Promise.all([
                    getListData2(defaultLimitPage2, currentPage2, defaultAscending2, defaultSearch2, customFilter2),
                    getListData(defaultLimitPage, currentPage, defaultAscending, defaultSearch, customFilter),
                ]);
            } else {
                notificationAlert('error', 'Gagal', res?.data?.message || 'Terjadi kesalahan pada sistem.');
            }
        } finally {
            btn.prop('disabled', false).html(originalHtml);
        }
    }

    async function renderModalDetail() {
        const modalTitle = `<i class="fa fa-book mr-1"></i>Detail ${title}`;
        $('#modalLabel').html(modalTitle);

        const htmlContent = `
            ${editPanelHtml()}
            <div class="row">
                <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12 mb-2">
                    <div class="row">
                        <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12">
                            <div class="card shadow-sm border-0 m-0 rounded glossy-card bg-light h-100">
                                <div class="d-flex flex-row justify-content-between align-items-center p-3 flex-wrap">
                                    <h5 class="m-0">Data Item <span id="detail-data"></span></h5>
                                </div>
                                <hr class="m-0">
                            </div>
                        </div>
                    </div>
                    <div class="row mb-0">
                        <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12">
                            <div class="card shadow-sm border-0 m-0 rounded glossy-card bg-light h-100">
                                <div class="row overflow-auto mb-0" id="detailData2" style="max-height: 50vh;"></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12 mb-2">
                    <div class="row">
                        <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12">
                            <div class="card shadow-sm border-0 m-0 rounded glossy-card bg-light h-100">
                                <div class="d-flex flex-row justify-content-between align-items-center p-3 flex-wrap">
                                    <h5 class="m-0">Detail Item</h5>
                                </div>
                                <hr class="m-0">
                                <div class="d-flex flex-row justify-content-between align-items-center p-3 flex-wrap"
                                    style="gap: 0.5rem;">
                                    <select name="limitPage" id="limitPage3" class="form-control"
                                        style="flex: 1 1 80px; max-width: 80px;">
                                        <option value="10">10</option>
                                        <option value="20">20</option>
                                        <option value="30">30</option>
                                    </select>
                                    <input class="tb-search3 form-control ms-auto" type="search" name="search"
                                        placeholder="Cari Data" aria-label="search"
                                        style="flex: 1 1 100px; max-width: 200px;">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12">
                            <div class="card shadow-sm border-0 m-0 rounded glossy-card bg-light h-100">
                                <div class="row overflow-auto" id="listData2" style="max-height: 50vh;"></div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12">
                            <div class="card shadow-sm border-0 m-0 rounded glossy-card bg-light h-100">
                                <div class="d-flex flex-column flex-md-row justify-content-between align-items-center p-3">
                                    <div class="text-center text-md-start mb-2 mb-md-0">
                                        <div class="pagination">
                                            <div>Menampilkan <span id="countPage2">0</span> dari <span
                                                    id="totalPage2">0</span> data</div>
                                        </div>
                                    </div>
                                    <nav class="text-center text-md-end">
                                        <ul class="pagination justify-content-center justify-content-md-end"
                                            id="pagination-js3">
                                        </ul>
                                    </nav>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>`;

        $('#modal-data').html(htmlContent);
    }
</script>
