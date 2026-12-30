<script>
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
            '{{ route('retur.supplier.getDetail') }}', {
                toko_id: {{ auth()->user()->toko_id }},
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
        const statusLabel = data.status ? String(data.status).charAt(0).toUpperCase() + String(data.status).slice(1) : '-';
        const itemContent = `
            <div class="row mx-0" style="gap: 0.65rem 0;">
                <div class="col-6 col-md-3 px-1">
                    <div class="p-2 px-3 bg-white border rounded h-100" style="border-radius: 10px !important;">
                        <small class="d-block font-weight-bold text-uppercase" style="font-size: 0.65rem; color: #64748b; letter-spacing: 0.04em;">
                            <i class="fa fa-truck text-success mr-1"></i>Suplier
                        </small>
                        <strong class="d-block mt-1" style="font-size: 0.9rem;">${data.supplier || '-'}</strong>
                    </div>
                </div>
                <div class="col-6 col-md-3 px-1">
                    <div class="p-2 px-3 bg-white border rounded h-100" style="border-radius: 10px !important;">
                        <small class="d-block font-weight-bold text-uppercase" style="font-size: 0.65rem; color: #64748b; letter-spacing: 0.04em;">
                            <i class="fa fa-store text-success mr-1"></i>Toko
                        </small>
                        <strong class="d-block mt-1" style="font-size: 0.9rem;">${data.nama_toko || '-'}</strong>
                    </div>
                </div>
                <div class="col-6 col-md-3 px-1">
                    <div class="p-2 px-3 bg-white border rounded h-100" style="border-radius: 10px !important;">
                        <small class="d-block font-weight-bold text-uppercase" style="font-size: 0.65rem; color: #64748b; letter-spacing: 0.04em;">
                            <i class="fa fa-wallet text-success mr-1"></i>HPP / Refund
                        </small>
                        <strong class="d-block mt-1" style="font-size: 0.85rem; font-variant-numeric: tabular-nums;">
                            ${data.total_hpp || 'Rp 0'} <span class="text-muted font-weight-normal">/</span> <span class="text-success">${data.total_refund || 'Rp 0'}</span>
                        </strong>
                    </div>
                </div>
                <div class="col-6 col-md-3 px-1">
                    <div class="p-2 px-3 bg-white border rounded h-100" style="border-radius: 10px !important;">
                        <small class="d-block font-weight-bold text-uppercase" style="font-size: 0.65rem; color: #64748b; letter-spacing: 0.04em;">
                            <i class="fa fa-tag text-success mr-1"></i>Status &amp; Petugas
                        </small>
                        <strong class="d-block mt-1" style="font-size: 0.88rem;">${statusLabel} • ${data.created_by || '-'}</strong>
                    </div>
                </div>
            </div>
            <div class="d-flex justify-content-end align-items-center px-1 mt-2">
                <small class="text-muted"><i class="fa fa-clock mr-1"></i>${data.tanggal || '-'}</small>
            </div>
        `;
        $('#detailData2').html(itemContent);
    }

    async function handleData2(data) {
        return {
            id: data?.id ?? '-',
            barang: data?.barang ?? '-',
            status: data?.status ?? '-',
            tipe_kompensasi: data?.tipe_kompensasi ?? '-',
            format_harga_jual: data?.format_harga_jual ?? '-',
            format_hpp: data?.format_hpp ?? '-',
            format_total_hpp_barang: data?.format_total_hpp_barang ?? '-',
            format_jumlah_refund: data?.format_jumlah_refund ?? '-',
            format_total_hpp: data?.format_total_hpp ?? '-',
            format_total_refund: data?.format_total_refund ?? '-',
            format_selisih: data?.format_selisih ?? '-',
            qty_request: data?.qty_request ?? '-',
            qty_barang: data?.qty_barang ?? '-',
            qty_refund: data?.qty_refund ?? '-',
        };
    }

    async function setListData2(dataList, pagination) {
        totalPage2 = pagination.total_pages;
        currentPage2 = pagination.current_page;
        let display_from = ((defaultLimitPage2 * (currentPage2 - 1)) + 1);
        let display_to = Math.min(display_from + dataList.length - 1, pagination.total);

        let getDataTable = `
            <div class="col-12 px-0">
                <div class="table-responsive">
                    <table class="table table-hover table-bordered m-0" style="font-size: 0.82rem;">
                        <thead>
                            <tr style="background:#f1f5f9;">
                                <th class="text-center text-nowrap" style="width: 44px;">No</th>
                                <th>Barang</th>
                                <th class="text-center text-nowrap">Kompensasi</th>
                                <th class="text-center text-nowrap">Qty Retur</th>
                                <th class="text-right text-nowrap">Total HPP</th>
                                <th class="text-right text-nowrap">Total Refund</th>
                                <th class="text-right text-nowrap">Selisih</th>
                                <th class="text-center text-nowrap">Status</th>
                            </tr>
                        </thead>
                        <tbody>`;

        dataList.forEach((element, index) => {
            const number = display_from + index;
            const kompLower = String(element.tipe_kompensasi || '').toLowerCase();
            const kompBadge = kompLower === 'refund'
                ? '<span class="badge badge-success px-2 py-1" style="border-radius:6px;">Refund</span>'
                : `<span class="badge badge-info px-2 py-1" style="border-radius:6px;">${element.tipe_kompensasi}</span>`;

            const stBadge = Number(element.status) === 1
                ? '<span class="badge badge-success px-2 py-1" style="border-radius:999px;">Selesai</span>'
                : `<span class="badge badge-secondary px-2 py-1" style="border-radius:999px;">${element.status}</span>`;

            getDataTable += `
                <tr>
                    <td class="text-center text-muted align-middle">${number}</td>
                    <td class="align-middle">
                        <details>
                            <summary class="font-weight-bold" style="cursor:pointer;">${element.barang}</summary>
                            <div class="small text-muted mt-1">Harga Jual: <strong>${element.format_harga_jual}</strong></div>
                        </details>
                    </td>
                    <td class="text-center align-middle text-nowrap">${kompBadge}</td>
                    <td class="text-center align-middle text-nowrap">
                        <details>
                            <summary class="font-weight-bold" style="cursor:pointer;">${element.qty_request} Pcs</summary>
                            <div class="small text-muted text-left mt-1">
                                <div>• Refund: ${element.qty_refund} (${element.format_jumlah_refund})</div>
                                <div>• Barang: ${element.qty_barang} (${element.format_hpp})</div>
                            </div>
                        </details>
                    </td>
                    <td class="text-right align-middle text-nowrap" style="font-variant-numeric:tabular-nums;">${element.format_total_hpp}</td>
                    <td class="text-right align-middle text-nowrap font-weight-bold text-success" style="font-variant-numeric:tabular-nums;">${element.format_total_refund}</td>
                    <td class="text-right align-middle text-nowrap" style="font-variant-numeric:tabular-nums;">${element.format_selisih}</td>
                    <td class="text-center align-middle text-nowrap">${stBadge}</td>
                </tr>`;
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

    async function renderModalDetail() {
        const modalTitle = `<i class="fa fa-book mr-1"></i>Detail ${title}`;
        $('#modalLabel').html(modalTitle);

        const htmlContent = `
            <div class="mb-3" id="detailData2"></div>

            <div class="d-flex flex-wrap justify-content-between align-items-center mb-2" style="gap: 0.5rem;">
                <h6 class="m-0 font-weight-bold" style="font-size: 0.92rem;">Detail Item</h6>
                <div class="d-flex align-items-center" style="gap: 0.45rem;">
                    <select name="limitPage" id="limitPage3" class="form-control" style="width: 72px; min-width: 72px; height: 36px; font-weight: 600;">
                        <option value="10">10</option>
                        <option value="20">20</option>
                        <option value="30">30</option>
                    </select>
                    <div class="position-relative" style="width: 210px;">
                        <i class="fa fa-search" style="position: absolute; left: 0.7rem; top: 50%; transform: translateY(-50%); color: #94a3b8; font-size: 0.78rem; pointer-events: none;"></i>
                        <input class="tb-search3 form-control" type="search" name="search"
                            placeholder="Cari barang..." aria-label="search" style="height: 36px; padding-left: 2rem;">
                    </div>
                </div>
            </div>

            <div class="border rounded overflow-hidden" id="listData2"></div>

            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center pt-3" style="font-size: 0.8rem;">
                <div class="text-muted mb-2 mb-md-0">
                    Menampilkan <strong id="countPage2">0</strong> dari <strong id="totalPage2">0</strong> data
                </div>
                <nav>
                    <ul class="pagination justify-content-center justify-content-md-end m-0" id="pagination-js3"></ul>
                </nav>
            </div>`;

        $('#modal-data').html(htmlContent);
    }
</script>
