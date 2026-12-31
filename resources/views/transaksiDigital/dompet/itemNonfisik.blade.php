<script>
    function renderItemNfSkeleton(rows = 4) {
        let trs = '';
        for (let i = 0; i < rows; i++) {
            trs += `<tr>
                <td class="text-center"><span class="td-skel-bar" style="width:16px;"></span></td>
                <td><span class="td-skel-bar" style="width:110px;"></span></td>
                <td><span class="td-skel-bar" style="width:70px;"></span></td>
                <td><span class="td-skel-bar" style="width:85px;"></span></td>
                <td class="text-center"><span class="td-skel-bar" style="width:56px;"></span></td>
            </tr>`;
        }
        return `<table class="table td-table m-0">
            <thead>
                <tr>
                    <th class="text-center" style="width:36px;">No</th>
                    <th>Nama Item</th>
                    <th>Tipe</th>
                    <th>Dibuat Oleh</th>
                    <th class="text-center" style="width:76px;">Aksi</th>
                </tr>
            </thead>
            <tbody>${trs}</tbody>
        </table>`;
    }

    async function getListData3(limit = 10, page = 1, ascending = 0, search = '', customFilter = {}) {
        $('#listData3').html(renderItemNfSkeleton(4));

        let filterParams = {
            ...customFilter
        };

        let getDataRest = await renderAPI(
            'GET',
            '{{ route('td.itemNonfisik.get') }}', {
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
                    dataArray.map(item => handleData3(item))
                );
                await setListData3(handleDataArray, getDataRest.data.pagination);
            } else {
                $('#listData3').html(`<div class="td-empty"><i class="fa fa-inbox"></i>Data item non fisik belum tersedia.</div>`);
                $('#countPage3').text("0 - 0");
                $('#totalPage3').text("0");
            }
        } else {
            let errorMessage = getDataRest?.data?.message || 'Data gagal dimuat';

            $('#listData3').html(`<div class="td-empty text-warning"><i class="fa fa-triangle-exclamation"></i>${errorMessage}</div>`);
            $('#countPage3').text("0 - 0");
            $('#totalPage3').text("0");
        }
    }

    async function handleData3(data) {
        const edit_button = `
            <button onClick="openEditModal3('${encodeURIComponent(JSON.stringify(data))}')" class="td-act-btn td-act-edit is-icon" title="Edit data ${data.nama}" data-id="${data?.id}">
                <i class="fas fa-edit"></i>
            </button>`;

        const delete_button = `
            <button onClick="deleteData3('${encodeURIComponent(JSON.stringify(data))}')" class="td-act-btn td-act-delete is-icon" title="Hapus data ${data.nama}" data-id="${data?.id}">
                <i class="fas fa-trash-alt"></i>
            </button>`;

        return {
            id: data?.id ?? '-',
            nama: data?.nama ?? '-',
            tipe: data?.tipe ?? '-',
            harga: data?.harga ?? '-',
            created_by: data?.created_by ?? '-',
            created_at: data?.created_at ?? '-',
            edit_button,
            delete_button,
        };
    }

    async function setListData3(dataList, pagination) {
        totalPage3 = pagination.total_pages;
        currentPage3 = pagination.current_page;
        let display_from = ((defaultLimitPage3 * (currentPage3 - 1)) + 1);
        let display_to = Math.min(display_from + dataList.length - 1, pagination.total);

        let getDataTable = `
            <table class="table td-table m-0">
                <thead>
                    <tr>
                        <th class="text-center" style="width:36px;">No</th>
                        <th>Nama Item</th>
                        <th>Tipe</th>
                        <th>Dibuat Oleh</th>
                        <th class="text-center" style="width:76px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>`;

        dataList.forEach((element, index) => {
            const number = display_from + index;
            getDataTable += `
                <tr>
                    <td class="text-center text-muted">${number}</td>
                    <td style="font-weight:600;">${element.nama}</td>
                    <td>${element.tipe}</td>
                    <td>
                        <div style="font-weight:600;font-size:0.74rem;line-height:1.2;">${element.created_by}</div>
                        <small class="text-muted" style="font-size:0.68rem;">${element.created_at}</small>
                    </td>
                    <td class="text-center"><div class="td-act-group">${element.edit_button || ''}${element.delete_button || ''}</div></td>
                </tr>`;
        });

        getDataTable += `
                </tbody>
            </table>`;

        $('#listData3').html(getDataTable);
        $('#totalPage3').text(pagination.total);
        $('#countPage3').text(`${display_from} - ${display_to}`);
        renderPagination('getListData3', '#pagination-js3', totalPage3);
    }

    async function saveData3(mode, encodedData) {
        $(document).off("click", "#save-btn").on("click", "#save-btn", async function(e) {
            e.preventDefault();

            let method = 'POST';
            let url = `{{ route('td.itemNonfisik.post') }}`;

            const btn = $(this);
            const saveButton = this;

            let formData = {
                item_nonfisik_tipe_id: $('#tipe_item').val(),
                nama: $('#nama_item').val(),
                toko_id: {{ auth()->user()->toko_id }},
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

                url = `{{ route('td.itemNonfisik.put') }}`;
                method = 'PUT';
            } else {
                formData.created_by = '{{ auth()->user()->id }}';
            }

            if (saveButton.disabled) return;

            swal({
                title: "Konfirmasi",
                text: `Apakah Anda yakin ingin menyimpan data ${title3} ini?`,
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
                            await getListData3(defaultLimitPage3, currentPage3,
                                defaultAscending3, defaultSearch3,
                                customFilter3);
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
                    notificationAlert('error', 'Kesalahan', error?.response?.data
                        ?.message || 'Terjadi kesalahan saat menyimpan data.');
                    saveButton.disabled = false;
                    btn.html(originalContent);
                }
            });
        });
    }

    async function deleteData3(encodedData) {
        let data = JSON.parse(decodeURIComponent(encodedData));

        swal({
            title: `Hapus Data ${title3} ${data?.tipe} ${data?.nama}`,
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
                `{{ route('td.itemNonfisik.delete') }}`, {
                    public_id: data.id,
                    toko_id: {{ auth()->user()->toko_id }},
                    deleted_by: '{{ auth()->user()->id }}'
                }
            ).then(function(response) {
                return response;
            }).catch(function(error) {
                let resp = error.response;
                return resp;
            });

            if (postDataRest.status == 200) {
                setTimeout(function() {
                    getListData3(defaultLimitPage3, currentPage3, defaultAscending3,
                        defaultSearch3, customFilter3);
                }, 500);
                notificationAlert('success', 'Pemberitahuan', postDataRest.data
                    .message);
            }
        }).catch(swal.noop);
    }

    function openAddModal3() {
        renderModalForm3('add');
        $('#save-btn')
            .removeClass('btn-primary')
            .addClass('btn-success')
            .prop('disabled', false)
            .html('<i class="fa fa-save mr-1"></i>Simpan');

        $('#modal-form').modal('show');
    }

    function openEditModal3(data) {
        try {
            renderModalForm3('edit', data);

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

    async function renderModalForm3(mode = 'add', encodedData = '') {
        let data = {};

        if (encodedData && typeof encodedData === 'string' && encodedData.trim() !== '') {
            try {
                data = JSON.parse(decodeURIComponent(encodedData));
            } catch (err) {
                notificationAlert('error', 'Error', 'Terjadi kesalahan saat membaca data enkripsi.');
            }
        }

        const modalTitle = mode === 'edit' ?
            `<i class="fa fa-edit mr-1"></i>Edit ${title3}` :
            `<i class="fa fa-circle-plus mr-1"></i>Tambah ${title3}`;

        $('#modalLabel').html(modalTitle);

        const formContent = `
        <form id="form-data">
            <div class="row">
                <div class="col-12 col-sm-12 col-md-6 col-lg-6 col-xl-6">
                    <div class="form-group">
                        <label for="nama_item">Nama Item</label>
                        <input type="text" class="form-control" id="nama_item" name="nama_item" placeholder="Masukkan Nama Item" required>
                    </div>
                </div>
                <div class="col-12 col-sm-12 col-md-6 col-lg-6 col-xl-6">
                    <div class="form-group">
                        <label for="tipe_item">${title4}</label>
                        <select class="form-control select2" id="tipe_item" name="tipe_item" required></select>
                    </div>
                </div>
            </div>
        </form>`;

        $('#modal-data').html(formContent);

        await selectData(selectOptions);

        if (mode === 'edit' && data && Object.keys(data).length > 0) {
            if ($('#tipe_item option[value="' + data.tipe_id + '"]').length === 0) {
                const newOption = new Option(data.tipe, data.tipe_id, true, true);
                $('#tipe_item').append(newOption).trigger('change');
            } else {
                $('#tipe_item').val(data.tipe_id).trigger('change');
            }

            if (data.harga && Array.isArray(data.harga)) {
                data.harga.forEach(item => {
                    $(`#hpp_${item.kategori_id}`).val(item.hpp);
                    $(`#harga_jual_${item.kategori_id}`).val(item.harga_jual);
                });
            }

            $('#nama_item').val(data.nama);
        }

        await saveData3(mode, encodedData);
    }
</script>
