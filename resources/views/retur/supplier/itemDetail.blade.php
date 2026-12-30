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
        const statusLower = String(data.status || '').toLowerCase();
        const statusPill = statusLower === 'selesai'
            ? '<span class="badge badge-success px-2 py-1" style="border-radius:999px;"><i class="fa fa-circle-check mr-1"></i>Selesai</span>'
            : (statusLower === 'proses'
                ? '<span class="badge badge-info px-2 py-1" style="border-radius:999px;"><i class="fa fa-spinner fa-spin mr-1"></i>Proses</span>'
                : `<span class="badge badge-secondary px-2 py-1" style="border-radius:999px;">${data.status || '-'}</span>`);

        const itemContent = `
            <div class="col-12">
                <div class="d-flex flex-wrap justify-content-between align-items-center mb-3" style="gap:0.5rem;">
                    <div class="d-flex align-items-center" style="gap:0.5rem;">
                        ${statusPill}
                        <span class="small text-muted"><i class="fa fa-user-circle mr-1"></i><strong>${data.created_by || '-'}</strong></span>
                    </div>
                    <span class="small text-muted"><i class="fa fa-calendar-alt mr-1"></i>${data.tanggal || '-'}</span>
                </div>
                <div class="row" style="row-gap:0.5rem;">
                    <div class="col-6 col-md-3">
                        <div class="p-2 px-3 rounded border h-100" style="background:#f8fafc;">
                            <small class="text-muted d-block font-weight-bold" style="font-size:0.65rem;text-transform:uppercase;letter-spacing:0.04em;">Suplier</small>
                            <strong class="d-block mt-1">${data.supplier || '-'}</strong>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="p-2 px-3 rounded border h-100" style="background:#f8fafc;">
                            <small class="text-muted d-block font-weight-bold" style="font-size:0.65rem;text-transform:uppercase;letter-spacing:0.04em;">Toko</small>
                            <strong class="d-block mt-1">${data.nama_toko || '-'}</strong>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="p-2 px-3 rounded border h-100" style="background:#f0f9ff;border-color:#bae6fd !important;">
                            <small class="d-block font-weight-bold" style="font-size:0.65rem;text-transform:uppercase;letter-spacing:0.04em;color:#0369a1;">Total HPP</small>
                            <strong class="d-block mt-1" style="color:#0369a1;font-variant-numeric:tabular-nums;">${data.total_hpp || 'Rp 0'}</strong>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="p-2 px-3 rounded border h-100" style="background:#ecfdf5;border-color:#a7f3d0 !important;">
                            <small class="d-block font-weight-bold" style="font-size:0.65rem;text-transform:uppercase;letter-spacing:0.04em;color:#047857;">Total Refund</small>
                            <strong class="d-block mt-1" style="color:#047857;font-variant-numeric:tabular-nums;">${data.total_refund || 'Rp 0'}</strong>
                        </div>
                    </div>
                </div>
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
