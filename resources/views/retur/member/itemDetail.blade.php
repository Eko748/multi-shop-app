<script>
    let expectedQRCodes = [];
    let currentReturHeader = null;

    async function getListData2(limit = 10, page = 1, ascending = 0, search = '', customFilter = {}) {
        let skelRows = '';
        for (let i = 0; i < 4; i++) {
            skelRows += `
                <tr>
                    <td class="text-center"><span class="rm-skel" style="width:18px;"></span></td>
                    <td><span class="rm-skel" style="width:180px;"></span></td>
                    <td><span class="rm-skel" style="width:60px;"></span></td>
                    <td><span class="rm-skel" style="width:40px;"></span></td>
                    <td class="text-right"><span class="rm-skel" style="width:72px;"></span></td>
                    <td class="text-right"><span class="rm-skel" style="width:72px;"></span></td>
                    <td class="text-right"><span class="rm-skel" style="width:72px;"></span></td>
                    <td class="text-right"><span class="rm-skel" style="width:32px;"></span></td>
                    <td class="text-center"><span class="rm-skel" style="width:32px;height:26px;"></span></td>
                </tr>`;
        }
        const loadingTable = `
            <div class="rm-table-wrap w-100">
                <div class="table-responsive">
                    <table class="table rm-table w-100">
                        <thead>
                            <tr>
                                <th class="text-center" style="width:5%">No</th>
                                <th style="width:28%">Barang</th>
                                <th style="width:11%">Kompensasi</th>
                                <th style="width:11%">Qty Retur</th>
                                <th class="text-right" style="width:10%">Harga Jual</th>
                                <th class="text-right" style="width:10%">HPP</th>
                                <th class="text-right" style="width:10%">Refund</th>
                                <th class="text-right" style="width:8%">Qty ke Suplier</th>
                                <th class="text-center" style="width:7%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>${skelRows}</tbody>
                    </table>
                </div>
            </div>`;

        $('#listData2').html(loadingTable);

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
        currentReturHeader = data;

        let itemContent = `
        <div class="rmd-head-card w-100">
            <div class="rmd-meta-grid mb-2">
                <div class="rmd-meta-item">
                    <div class="rmd-label"><i class="fa fa-barcode"></i>No. Nota</div>
                    <div class="rmd-value">${data.nota ?? '-'}</div>
                </div>
                <div class="rmd-meta-item">
                    <div class="rmd-label"><i class="fa fa-user"></i>Member</div>
                    <div class="rmd-value">${data.member ?? '-'}</div>
                </div>
                <div class="rmd-meta-item">
                    <div class="rmd-label"><i class="fa fa-store"></i>Toko</div>
                    <div class="rmd-value">${data.nama_toko ?? '-'}</div>
                </div>
                <div class="rmd-meta-item">
                    <div class="rmd-label"><i class="fa fa-tag"></i>Status & Petugas</div>
                    <div class="rmd-value text-capitalize">${data.status ?? '-'} <span class="text-muted font-weight-normal" style="font-size:0.74rem;">• ${data.created_by ?? '-'}</span></div>
                </div>
            </div>
            <div class="d-flex flex-column flex-md-row align-items-stretch align-items-md-center justify-content-between" style="gap: 0.5rem;">
                <div class="flex-grow-1" style="max-width: 420px;">
                    <input
                        type="text"
                        id="scanQrcode"
                        class="form-control"
                        placeholder="Cek Barang dengan Scan QR Code..."
                        autocomplete="off"
                    >
                </div>
                <div class="d-flex align-items-center justify-content-end" style="gap: 0.5rem;">
                    <span class="text-muted small mr-1"><i class="fa fa-clock mr-1"></i>${data.tanggal ?? '-'}</span>
                    <button type="button" class="btn btn-sm btn-primary font-weight-bold" onclick="cetakNotaRetur('${data.id}')" style="height: 36px; border-radius: 7px; padding: 0 0.85rem;">
                        <i class="fa fa-print mr-1"></i>Cetak Nota
                    </button>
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
            sisa_retur_kedua: data?.sisa_retur_kedua ?? 0,
            can_retur_kedua: Boolean(data?.can_retur_kedua),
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
        <div class="rm-table-wrap w-100">
            <div class="table-responsive">
                <table class="table table-hover rm-table w-100">
                    <thead>
                        <tr>
                            <th scope="col" class="text-center" style="width:4%">No</th>
                            <th scope="col" style="width:28%">Barang</th>
                            <th scope="col" style="width:11%">Kompensasi</th>
                            <th scope="col" style="width:11%">Qty Retur</th>
                            <th scope="col" class="text-right" style="width:10%">Harga Jual</th>
                            <th scope="col" class="text-right" style="width:10%">HPP</th>
                            <th scope="col" class="text-right" style="width:10%">Refund</th>
                            <th scope="col" class="text-right" style="width:9%">Qty ke Suplier</th>
                            <th scope="col" class="text-center" style="width:7%">Aksi</th>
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
                        data-toggle="tooltip" data-container="#modal-form" data-placement="top" title="Koreksi detail retur">
                        <i class="fa fa-edit"></i>
                    </button>` :
                `<span class="badge badge-secondary" title="${lockedTitle}">Terkunci</span>`;

            const returKeduaButton = element.can_retur_kedua ?
                `<button type="button" class="btn btn-sm btn-outline-danger"
                        onclick="startReturLanjutan(${element.id})"
                        data-toggle="tooltip" data-container="#modal-form" data-placement="left" title="Ajukan Retur Ke-2 (Refund)">
                        <i class="fa fa-rotate-left"></i>
                    </button>` :
                '';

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
                    <td class="${tdClass} text-center">
                        <div class="d-flex justify-content-center align-items-center" style="gap: 0.25rem;">
                            ${editButton}
                            ${returKeduaButton}
                        </div>
                    </td>
                </tr>
            `;
        });

        getDataTable += `
                    </tbody>
                </table>
            </div>
        </div>`;

        $('#listData2').html(getDataTable);
        $('#totalPage2').text(pagination.total);
        $('#countPage2').text(`${display_from} - ${display_to}`);
        $('[data-toggle="tooltip"]').tooltip();
        renderPagination('getListData2', '#pagination-js2', totalPage2);
    }

    function openEditDetailRetur(encodedData) {
        const d = JSON.parse(decodeURIComponent(encodedData));
        const modalEl = document.getElementById('modal-edit-retur-detail');

        if (!modalEl) {
            notificationAlert('error', 'Gagal', 'Modal edit detail retur tidak ditemukan.');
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

        $('#modal-edit-retur-detail').modal('show');
        setTimeout(() => $('#editRetur-qty').trigger('focus').select(), 350);
    }

    function closeEditDetailRetur() {
        $('#modal-edit-retur-detail').modal('hide');
        $('#editRetur-pin, #editRetur-message').val('');
    }

    function startReturLanjutan(detailId) {
        const memberId = currentReturHeader?.member_id ?? 'Guest';
        const memberNama = currentReturHeader?.member ?? 'Guest';
        openAddModalWithReturKedua(memberId, memberNama, detailId);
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
            <div id="detailData2" class="w-100"></div>
            <div class="d-flex justify-content-between align-items-center flex-wrap mb-2" style="gap: 0.5rem;">
                <h6 class="m-0 font-weight-bold text-secondary">Detail Item <span class="text-muted font-weight-normal" id="detail-data"></span></h6>
                <div class="d-flex align-items-center" style="gap: 0.5rem;">
                    <select name="limitPage" id="limitPage3" class="form-control rm-limit-select" style="width: 72px;">
                        <option value="10">10</option>
                        <option value="20">20</option>
                        <option value="30">30</option>
                    </select>
                    <div class="rm-search-wrap" style="width: 220px;">
                        <i class="fa fa-search"></i>
                        <input class="tb-search3 form-control" type="search" name="search"
                            placeholder="Cari barang..." aria-label="search">
                    </div>
                </div>
            </div>
            <div id="listData2" class="w-100" style="max-height: 48vh; overflow-y: auto;"></div>
            <div class="rm-footer d-flex flex-column flex-md-row justify-content-between align-items-center mt-2 rounded">
                <div class="text-center text-md-start mb-1 mb-md-0">
                    Menampilkan <strong class="text-dark" id="countPage2">0</strong> dari <strong class="text-dark" id="totalPage2">0</strong> data
                </div>
                <nav class="text-center text-md-end">
                    <ul class="pagination justify-content-center justify-content-md-end m-0" id="pagination-js2"></ul>
                </nav>
            </div>`;

        $('#modal-data').html(htmlContent);
    }
</script>
