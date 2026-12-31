<script>
    async function getCountData() {
        $('#countData').html(`<span class="td-skel-bar" style="width: 140px; height: 22px; opacity: 0.35;"></span>`);

        let getDataRest = await renderAPI(
            'GET',
            '{{ route('td.dompetSaldo.getSisaSaldo') }}', {
                toko_id: {{ auth()->user()->toko_id }},
            }
        ).then(function(response) {
            return response;
        }).catch(function(error) {
            return error.response;
        });

        if (getDataRest && getDataRest.status === 200) {
            const data = getDataRest.data.data;
            $('#countData').html(`<p class="mb-0">${data}</p>`);
        } else {
            let errorMessage = getDataRest?.data?.message || 'Gagal memuat';
            $('#countData').html(`<p class="mb-0" style="font-size:0.9rem;">${errorMessage}</p>`);
        }
    }

    function renderSaldoSkeleton(rows = 4) {
        let trs = '';
        for (let i = 0; i < rows; i++) {
            trs += `<tr>
                <td class="text-center"><span class="td-skel-bar" style="width:16px;"></span></td>
                <td><span class="td-skel-bar" style="width:85px;"></span></td>
                <td class="text-right"><span class="td-skel-bar" style="width:65px;"></span></td>
            </tr>`;
        }
        return `<table class="table td-table m-0">
            <thead>
                <tr>
                    <th class="text-center" style="width:36px;">No</th>
                    <th>Kategori</th>
                    <th class="text-right">Sisa Saldo</th>
                </tr>
            </thead>
            <tbody>${trs}</tbody>
        </table>`;
    }

    async function getListData2(limit = 10, page = 1, ascending = 0, search = '', customFilter = {}) {
        $('#listData2').html(renderSaldoSkeleton(4));

        let filterParams = {
            ...customFilter
        };

        let getDataRest = await renderAPI(
            'GET',
            '{{ route('td.dompetSaldo.getTotalPerKategori') }}', {
                page: page,
                limit: limit,
                ascending: ascending,
                search: search,
                toko_id: {{ auth()->user()->toko_id }},
                ...filterParams
            }
        ).then(function(response) {
            return response;
        }).catch(function(error) {
            return error.response;
        });

        if (getDataRest && getDataRest.status === 200) {
            const dataArray = getDataRest.data.data || [];

            if (Array.isArray(dataArray) && dataArray.length > 0) {
                let handleDataArray = await Promise.all(
                    dataArray.map(item => handleData2(item))
                );
                await setListData2(handleDataArray, getDataRest.data.pagination);
            } else {
                $('#listData2').html(`<div class="td-empty"><i class="fa fa-wallet"></i>Belum ada rincian saldo.</div>`);
                $('#countPage2').text("0 - 0");
                $('#totalPage2').text("0");
            }
        } else {
            let errorMessage = getDataRest?.data?.message || 'Data gagal dimuat';

            $('#listData2').html(`<div class="td-empty text-warning"><i class="fa fa-triangle-exclamation"></i>${errorMessage}</div>`);
            $('#countPage2').text("0 - 0");
            $('#totalPage2').text("0");
        }
    }

    async function handleData2(data) {
        return {
            nama_kategori: data?.nama_kategori ?? '-',
            total_saldo: data?.total_saldo ?? '-',
            format_total_saldo: data?.format_total_saldo ?? '-',
        };
    }

    async function setListData2(dataList, pagination) {
        totalPage2 = pagination.total_pages;
        currentPage2 = pagination.current_page;
        let display_from = ((defaultLimitPage2 * (currentPage2 - 1)) + 1);
        let display_to = Math.min(display_from + dataList.length - 1, pagination.total);

        let getDataTable = `
            <table class="table td-table m-0">
                <thead>
                    <tr>
                        <th class="text-center" style="width:36px;">No</th>
                        <th>Kategori</th>
                        <th class="text-right">Sisa Saldo</th>
                    </tr>
                </thead>
                <tbody>`;

        dataList.forEach((element, index) => {
            const number = display_from + index;
            getDataTable += `
                <tr>
                    <td class="text-center text-muted">${number}</td>
                    <td>${element.nama_kategori}</td>
                    <td class="text-right td-nominal">${element.format_total_saldo}</td>
                </tr>`;
        });

        getDataTable += `
                </tbody>
            </table>`;

        $('#listData2').html(getDataTable);
        $('#totalPage2').text(pagination.total);
        $('#countPage2').text(`${display_from} - ${display_to}`);
        $('[data-toggle="tooltip"]').tooltip();
        renderPagination('getListData2', '#pagination-js2', totalPage2);
    }
</script>
