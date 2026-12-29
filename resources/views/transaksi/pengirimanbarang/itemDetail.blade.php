<script>
    async function getListData2(limit = 10, page = 1, ascending = 0, search = '', customFilter = {}) {
        const skelCount = Math.min(Math.max(parseInt(limit, 10) || 10, 5), 10);
        let skelRows = '';
        for (let i = 0; i < skelCount; i++) {
            skelRows += `
                <tr>
                    <td class="text-center"><span class="pg-skel" style="width:18px;"></span></td>
                    <td><span class="pg-skel" style="width:180px;"></span></td>
                    <td class="text-center"><span class="pg-skel" style="width:32px;"></span></td>
                    <td class="text-right"><span class="pg-skel" style="width:78px;"></span></td>
                    <td class="text-center"><span class="pg-skel" style="width:32px;"></span></td>
                </tr>`;
        }
        const loadingCard = `
            <div class="pg-table-wrap w-100">
                <div class="table-responsive">
                    <table class="table pg-table w-100">
                        <thead>
                            <tr>
                                <th class="text-center" style="width:5%">No</th>
                                <th style="width:43%">Barang</th>
                                <th class="text-center" style="width:16%">Qty Kirim</th>
                                <th class="text-right" style="width:20%">Harga</th>
                                <th class="text-center" style="width:16%">Qty Terima</th>
                            </tr>
                        </thead>
                        <tbody>${skelRows}</tbody>
                    </table>
                </div>
            </div>`;

        $('#listData2').html(loadingCard);

        let filterParams = {
            ...customFilter
        };

        let getDataRest = await renderAPI(
            'GET',
            '{{ route('distribusi.pengiriman.detail') }}', {
                page: page,
                limit: limit,
                ascending: ascending,
                search: search,
                toko_id: {{ auth()->user()->id }},
                ...filterParams
            }
        ).then(function(response) {
            return response;
        }).catch(function(error) {
            return error.response;
        });

        if (getDataRest && getDataRest.status === 200) {
            const dataArray = getDataRest.data.data.item || [];

            if (Array.isArray(dataArray) && dataArray.length > 0) {
                let handleDataArray = await Promise.all(
                    dataArray.map(item => handleData2(item))
                );
                await setListData2(handleDataArray, getDataRest.data.pagination);
                $('#hargaBeli').text(formatRupiah(getDataRest.data.data.total.total_send))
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

    async function setDetailData2(encodedData) {
        let data = JSON.parse(decodeURIComponent(encodedData));

        let status = '';
        if (data?.status === 'Sukses') {
            status =
                `<span class="badge badge-success custom-badge"><i class="mx-1 fa fa-circle-check"></i>Sukses</span>`;
        } else if (data?.status === 'Pending') {
            status =
                `<span class="badge badge-info custom-badge"><i class="mx-1 fa fa-circle-half-stroke "></i>Pending</span>`;
        } else if (data?.status === 'Progress') {
            status =
                `<span class="badge badge-warning custom-badge"><i class="mx-1 fa fa-spinner fa-spin"></i>Progress</span>`;
        } else if (data?.status === 'Gagal') {
            status =
                `<span class="badge badge-danger custom-badge"><i class="mx-1 fa fa-circle-xmark"></i>Gagal</span>`;
        } else {
            status = `<span class="badge badge-secondary custom-badge">Tidak Diketahui</span>`;
        }

        let itemContent = `
            <div class="pg-detail-head-card w-100">
                <div class="pgd-meta-grid">
                    <div class="pgd-meta-item">
                        <div class="pgd-label"><i class="fa fa-tag"></i>Status</div>
                        <div class="pgd-value">${status}</div>
                    </div>
                    <div class="pgd-meta-item">
                        <div class="pgd-label"><i class="fa fa-route"></i>Asal → Tujuan</div>
                        <div class="pgd-value">${data.toko_asal} → ${data.toko_tujuan}</div>
                    </div>
                    <div class="pgd-meta-item">
                        <div class="pgd-label"><i class="fa fa-user"></i>Pengirim / Ekspedisi</div>
                        <div class="pgd-value" style="font-size: 0.82rem;">${data.nama_pengirim} <span class="text-muted font-weight-normal">/ ${data.ekspedisi || '-'}</span></div>
                    </div>
                    <div class="pgd-meta-item is-main">
                        <div class="pgd-label"><i class="fa fa-money-bill-wave"></i>Total Harga</div>
                        <div class="pgd-value"><span id="hargaBeli">-</span></div>
                    </div>
                    <div class="pgd-meta-item">
                        <div class="pgd-label"><i class="fa fa-barcode"></i>No Resi</div>
                        <div class="pgd-value">${data.no_resi}</div>
                    </div>
                    <div class="pgd-meta-item">
                        <div class="pgd-label"><i class="fa fa-calendar-day"></i>Tanggal Kirim</div>
                        <div class="pgd-value" style="font-size: 0.82rem;">${data.tgl_kirim}</div>
                    </div>
                    <div class="pgd-meta-item">
                        <div class="pgd-label"><i class="fa fa-calendar-check"></i>Tanggal Terima</div>
                        <div class="pgd-value" style="font-size: 0.82rem;">${data.tgl_terima ?? '<span class="badge badge-secondary"><i>Belum diterima</i></span>'}</div>
                    </div>
                    <div class="pgd-meta-item">
                        <div class="pgd-label"><i class="fa fa-box"></i>Total Qty Kirim</div>
                        <div class="pgd-value">${data.total_item} pcs</div>
                    </div>
                </div>
            </div>
        `;

        $('#detail-nota').html(`<strong>No Resi:</strong> ${data.no_resi}`);
        $('#detailData2').html(itemContent);
    }

    async function handleData2(data) {
        return {
            id: data?.id ?? '-',
            barang: data?.barang ?? '-',
            text: data?.text ?? '-',
            qty_send: data?.qty_send ?? '-',
            harga_beli: data?.harga_beli ?? '-',
            qty_verified: data?.qty_verified ?? '-',
        };
    }

    async function setListData2(dataList, pagination) {
        totalPage2 = pagination.total_pages;
        currentPage2 = pagination.current_page;
        let display_from = ((defaultLimitPage2 * (currentPage2 - 1)) + 1);
        let display_to = Math.min(display_from + dataList.length - 1, pagination.total);
        let tdClass = 'text-wrap align-top';
        let getDataTable = `
        <div class="pg-table-wrap w-100">
            <div class="table-responsive">
                <table class="table table-hover pg-table w-100">
                    <thead>
                        <tr>
                            <th scope="col" class="text-center" style="width:5%">No</th>
                            <th scope="col" style="width:43%">Barang</th>
                            <th scope="col" class="text-center" style="width:16%">Qty Kirim</th>
                            <th scope="col" class="text-right" style="width:20%">Harga</th>
                            <th scope="col" class="text-center" style="width:16%">Qty Terima</th>
                        </tr>
                    </thead>
                    <tbody>`;

        dataList.forEach((element, index) => {
            const number = display_from + index;
            getDataTable += `
                <tr>
                    <td class="text-center text-muted">${number}</td>
                    <td>${element.text}</td>
                    <td class="text-center font-weight-bold">${element.qty_send}</td>
                    <td class="text-right font-weight-bold text-nowrap">${element.harga_beli}</td>
                    <td class="text-center">${element.qty_verified}</td>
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
        renderPagination('getListData2', '#pagination-js3', totalPage2);
    }

    async function renderModalDetail() {
        const modalTitle = `<i class="fa fa-folder-open mr-1"></i>Detail ${title}`;
        $('#modalDetail').html(modalTitle);

        const htmlContent = `
            <div id="detailData2" class="w-100"></div>
            <div class="d-flex justify-content-between align-items-center flex-wrap mb-2" style="gap: 0.5rem;">
                <h6 class="m-0 font-weight-bold text-secondary">Detail Item <span class="text-muted font-weight-normal" id="detail-nota"></span></h6>
                <div class="d-flex align-items-center" style="gap: 0.5rem;">
                    <select name="limitPage" id="limitPage3" class="form-control pg-limit-select" style="width: 72px;">
                        <option value="10">10</option>
                        <option value="20">20</option>
                        <option value="30">30</option>
                    </select>
                    <div class="pg-search-wrap" style="width: 220px;">
                        <i class="fa fa-search"></i>
                        <input class="tb-search3 form-control" type="search" name="search"
                            placeholder="Cari barang..." aria-label="search">
                    </div>
                </div>
            </div>
            <div id="listData2" class="w-100" style="max-height: 48vh; overflow-y: auto;"></div>
            <div class="pg-footer d-flex flex-column flex-md-row justify-content-between align-items-center mt-2 rounded">
                <div class="text-center text-md-start mb-1 mb-md-0">
                    Menampilkan <strong class="text-dark" id="countPage2">0</strong> dari <strong id="totalPage2" class="text-dark">0</strong> data
                </div>
                <nav class="text-center text-md-end">
                    <ul class="pagination justify-content-center justify-content-md-end m-0" id="pagination-js3"></ul>
                </nav>
            </div>`;

        $('#modal-data').html(htmlContent);
    }
</script>
