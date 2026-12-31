<script>
    function renderTopupSkeleton(rows = 6) {
        let trs = '';
        for (let i = 0; i < rows; i++) {
            trs += `<tr>
                <td class="text-center"><span class="td-skel-bar" style="width:16px;"></span></td>
                <td><span class="td-skel-bar" style="width:70px;"></span></td>
                <td class="text-right"><span class="td-skel-bar" style="width:65px;"></span></td>
                <td class="text-right"><span class="td-skel-bar" style="width:60px;"></span></td>
                <td><span class="td-skel-bar" style="width:85px;"></span></td>
                <td class="text-center"><span class="td-skel-bar" style="width:26px;"></span></td>
            </tr>`;
        }
        return `<table class="table td-table m-0">
            <thead>
                <tr>
                    <th class="text-center" style="width:36px;">No</th>
                    <th>Kategori</th>
                    <th class="text-right">Saldo</th>
                    <th class="text-right">Harga</th>
                    <th>Info</th>
                    <th class="text-center" style="width:48px;">Aksi</th>
                </tr>
            </thead>
            <tbody>${trs}</tbody>
        </table>`;
    }

    async function getListData(limit = 10, page = 1, ascending = 0, search = '', customFilter = {}) {
        $('#listData').html(renderTopupSkeleton(6));

        let filterParams = {
            ...customFilter
        };

        let getDataRest = await renderAPI(
            'GET',
            '{{ route('td.dompetSaldo.get') }}', {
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
                    dataArray.map(item => handleData(item))
                );
                await setListData(handleDataArray, getDataRest.data.pagination);
            } else {
                $('#listData').html(`<div class="td-empty"><i class="fa fa-inbox"></i>Data top up belum tersedia.</div>`);
                $('#countPage').text("0 - 0");
                $('#totalPage').text("0");
            }
        } else {
            let errorMessage = getDataRest?.data?.message || 'Data gagal dimuat';

            $('#listData').html(`<div class="td-empty text-warning"><i class="fa fa-triangle-exclamation"></i>${errorMessage}</div>`);
            $('#countPage').text("0 - 0");
            $('#totalPage').text("0");
        }
    }

    async function handleData(data) {
        const edit_button = `
            <button onClick="openEditModal('${encodeURIComponent(JSON.stringify(data))}')" class="td-act-btn td-act-edit is-icon" title="Edit data ${data.format_saldo}" data-id="${data?.id}">
                <i class="fas fa-edit"></i>
            </button>`;

        const delete_button = `
            <button onClick="deleteData('${encodeURIComponent(JSON.stringify(data))}')" class="td-act-btn td-act-delete is-icon" title="Hapus data ${data.format_saldo}" data-id="${data?.id}">
                <i class="fas fa-trash-alt"></i>
            </button>`;

        let infoUser = `${data.created_by || '-'}`;
        let infoTime = `${data.created_at || '-'}`;
        if (data.updated_by != null) {
            infoUser = `${data.updated_by || '-'}`;
            infoTime = `${data.updated_at || '-'}`;
        }

        const info = `
            <div>
                <div style="font-weight:600;font-size:0.74rem;line-height:1.2;">${infoUser}</div>
                <small class="text-muted" style="font-size:0.68rem;">${infoTime}</small>
            </div>`;

        return {
            id: data?.id ?? '-',
            format_saldo: data?.format_saldo ?? '-',
            format_harga_beli: data?.format_harga_beli ?? '-',
            kategori: data?.kategori ?? '-',
            edit_button,
            delete_button,
            info
        };
    }

    async function setListData(dataList, pagination) {
        totalPage = pagination.total_pages;
        currentPage = pagination.current_page;
        let display_from = ((defaultLimitPage * (currentPage - 1)) + 1);
        let display_to = Math.min(display_from + dataList.length - 1, pagination.total);

        let getDataTable = `
            <table class="table td-table m-0">
                <thead>
                    <tr>
                        <th class="text-center" style="width:36px;">No</th>
                        <th>Kategori</th>
                        <th class="text-right">Saldo</th>
                        <th class="text-right">Harga</th>
                        <th>Info</th>
                        <th class="text-center" style="width:48px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>`;

        dataList.forEach((element, index) => {
            const number = display_from + index;
            getDataTable += `
                <tr>
                    <td class="text-center text-muted">${number}</td>
                    <td style="font-weight:600;">${element.kategori}</td>
                    <td class="text-right td-nominal">${element.format_saldo}</td>
                    <td class="text-right text-nowrap">${element.format_harga_beli || '-'}</td>
                    <td>${element.info}</td>
                    <td class="text-center"><div class="td-act-group">${element.delete_button}</div></td>
                </tr>`;
        });

        getDataTable += `
                </tbody>
            </table>`;

        $('#listData').html(getDataTable);
        $('#totalPage').text(pagination.total);
        $('#countPage').text(`${display_from} - ${display_to}`);
        renderPagination();
    }

    async function saveData(mode, encodedData) {
        $(document).off("click", "#save-btn").on("click", "#save-btn", async function(e) {
            e.preventDefault();

            let method = 'POST';
            let url = `{{ route('td.dompetSaldo.post') }}`;

            const btn = $(this);
            const saveButton = this;

            let formData = {
                toko_id: {{ auth()->user()->toko_id }},
                dompet_kategori_id: $('#dompet_kategori').val(),
                kas_id: $('#kas_id').val(),
                jenis_barang_id: $("#kas_id").select2('data')[0].jenis_id,
                tipe_kas: $("#kas_id").select2('data')[0].tipe_kas,
                saldo_kas: $("#kas_id").select2('data')[0].saldo_kas,
                harga_beli: $('#harga_beli').val().replace(/\./g, ''),
                saldo: $('#saldo').val().replace(/\./g, ''),
            };

            if (mode === 'edit') {
                let data = {};

                if (encodedData && typeof encodedData === 'string' && encodedData.trim() !== '') {
                    try {
                        data = JSON.parse(decodeURIComponent(encodedData));
                    } catch (err) {
                        notificationAlert('error', 'Error',
                            'Terjadi kesalahan saat membaca data enkripsi.');
                    }
                }

                if (data.id) {
                    formData.public_id = data.id;
                    formData.updated_by = '{{ auth()->user()->id }}';
                }

                url = `{{ route('td.dompetSaldo.put') }}`;
                method = 'PUT';
            } else {
                formData.created_by = '{{ auth()->user()->id }}';
            }

            if (saveButton.disabled) return;

            swal({
                title: "Konfirmasi",
                text: `Apakah Anda yakin ingin menyimpan data ${title} ini?`,
                type: "question",
                showCancelButton: true,
                confirmButtonColor: '#2ecc71',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Simpan',
                cancelButtonText: 'Batal',
                reverseButtons: true,
            }).then(async (willSave) => {
                if (!willSave) return;

                saveButton.disabled = true;
                const originalContent = btn.html();
                btn.data('original-content', originalContent);
                btn.html(
                    `<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Menyimpan`
                );

                loadingPage(true);

                try {
                    const response = await renderAPI(method, url, formData);
                    loadingPage(false);

                    if (response.status >= 200 && response.status < 300) {
                        notificationAlert('success', 'Pemberitahuan', response.data
                            .message || 'Data berhasil disimpan.');
                        isDataSaved = true;

                        setTimeout(async function() {
                            await getListData(defaultLimitPage, currentPage,
                                defaultAscending, defaultSearch,
                                customFilter);
                        }, 500);

                        setTimeout(() => {
                            $('#modal-form').modal('hide');
                        }, 500);

                    } else {
                        notificationAlert('info', 'Pemberitahuan', response.data.message ||
                            'Terjadi kesalahan saat menyimpan.');
                        saveButton.disabled = false;
                        btn.html(originalContent);
                    }
                } catch (error) {
                    loadingPage(false);

                    const errorsObj = error?.response?.data?.errors || null;
                    let firstError = null;

                    if (errorsObj) {
                        const allErrors = Object.values(errorsObj).flat();
                        firstError = allErrors.length > 0 ? allErrors[0] : null;
                    }

                    const message = firstError || error?.response?.data?.message ||
                        'Terjadi kesalahan saat menyimpan data.';

                    notificationAlert(
                        'error',
                        firstError ? 'Validasi Gagal' : 'Kesalahan',
                        message
                    );

                    saveButton.disabled = false;
                    btn.html(originalContent);
                }
            });
        });
    }

    async function deleteData(encodedData) {
        let data = JSON.parse(decodeURIComponent(encodedData));

        swal({
            title: `Hapus Data ${title} ${data?.kategori} ${data?.format_saldo}`,
            text: "Apakah anda yakin?",
            type: "warning",
            showCancelButton: true,
            confirmButtonText: "Ya, Hapus!",
            cancelButtonText: "Tidak, Batal!",
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            reverseButtons: true,
            confirmButtonClass: "btn btn-danger",
            cancelButtonClass: "btn btn-secondary",
        }).then(async (result) => {
            let postDataRest = await renderAPI(
                'DELETE',
                `{{ route('td.dompetSaldo.delete') }}`, {
                    public_id: data.id,
                    toko_id: {{ auth()->user()->toko_id }},
                    deleted_by: {{ auth()->user()->id }}
                }
            ).then(function(response) {
                return response;
            }).catch(function(error) {
                let resp = error.response;
                return resp;
            });

            if (postDataRest.status == 200) {
                setTimeout(function() {
                    getListData(defaultLimitPage, currentPage, defaultAscending,
                        defaultSearch, customFilter);
                }, 500);
                notificationAlert('success', 'Pemberitahuan', postDataRest.data
                    .message);
            }
        }).catch(swal.noop);
    }

    function openAddModal() {
        renderModalForm('add');
        $('#save-btn')
            .removeClass('btn-primary')
            .addClass('btn-success')
            .prop('disabled', false)
            .html('<i class="fa fa-save mr-1"></i>Simpan');

        $('#modal-form').modal('show');
    }

    function openEditModal(data) {
        try {
            renderModalForm('edit', data);

            $('#save-btn')
                .removeClass('btn-success')
                .addClass('btn-primary')
                .prop('disabled', false)
                .html('<i class="fa fa-edit mr-1"></i>Update');

            $('#modal-form').modal('show');
        } catch (e) {
            notificationAlert('error', 'Error', 'Terjadi kesalahan saat memuat data untuk diedit.');
        }
    }

    async function renderModalForm(mode = 'add', encodedData = '') {
        let data = {};

        if (encodedData && typeof encodedData === 'string' && encodedData.trim() !== '') {
            try {
                data = JSON.parse(decodeURIComponent(encodedData));
            } catch (err) {
                notificationAlert('error', 'Error', 'Terjadi kesalahan saat membaca data enkripsi.');
            }
        }

        const modalTitle = mode === 'edit' ?
            `<i class="fa fa-edit mr-1"></i>Edit ${title}` :
            `<i class="fa fa-circle-plus mr-1"></i>Tambah ${title}`;

        $('#modalLabel').html(modalTitle);

        const formContent = `
        <form id="form-data">
            <div class="row">
                <div class="${mode === 'add' ? 'col-6' : 'col-12'}">
                    <div class="form-group">
                        <label for="dompet_kategori">${title2}</label>
                        <select class="form-control select2" id="dompet_kategori" name="dompet_kategori" required></select>
                    </div>
                </div>

                ${mode === 'add' ? `
                <div class="col-6">
                    <div class="form-group">
                        <label for="kas_id">Sumber Dana</label>
                        <select id="kas_id" name="kas_id" class="form-control select2 w-100"></select>
                    </div>
                </div>
                ` : ''}

            </div>

            <div class="row">
                <div class="col-6">
                    <div class="form-group">
                        <label for="saldo">Saldo</label>
                        <input type="text" class="form-control rupiah" id="saldo" name="saldo" step="0.01" placeholder="Masukkan nominal saldo" required>
                    </div>
                </div>
                <div class="col-6">
                    <div class="form-group">
                        <label for="harga_beli">Harga Beli</label>
                        <input type="text" class="form-control rupiah" id="harga_beli" name="harga_beli" step="0.01" placeholder="Masukkan nominal harga beli" required>
                    </div>
                </div>
            </div>
        </form>`;

        $('#modal-data').html(formContent);

        await selectData(selectOptions);

        if (mode === 'edit' && data && Object.keys(data).length > 0) {
            if ($('#dompet_kategori option[value="' + data.id_kategori + '"]').length === 0) {
                const newOption = new Option(data.kategori, data.id_kategori, true, true);
                $('#dompet_kategori').append(newOption).trigger('change');
            } else {
                $('#dompet_kategori').val(data.id_kategori).trigger('change');
            }

            $('#saldo').val(data.saldo);
            $('#harga_beli').val(data.harga_beli);
        }

        await saveData(mode, encodedData);
    }
</script>
