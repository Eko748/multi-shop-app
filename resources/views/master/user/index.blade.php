@extends('layouts.main')

@section('title')
    Data User
@endsection

@section('css')
    <link rel="stylesheet" href="{{ asset('css/button-action.css') }}">
    <link rel="stylesheet" href="{{ asset('css/table.css') }}">
    <link rel="stylesheet" href="{{ asset('css/sweetalert2.css') }}">
    <style>
        .custom-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            flex-wrap: wrap;
            gap: 10px;
        }

        .custom-left {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
        }

        .custom-btn-tambah-wrap {
            flex: 1 1 auto;
        }

        .custom-form-import {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
        }

        .custom-input-file {
            padding: 8px;
            border: 1px solid #ccc;
            background-color: #fff;
            border-radius: 4px;
            flex: 1 1 auto;
        }

        .custom-btn-import {
            flex: 0 0 auto;
            white-space: nowrap;
        }

        .custom-right {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            flex-wrap: wrap;
            gap: 10px;
            flex: 0 0 auto;
        }

        .custom-limit-page {
            flex: 0 0 auto;
        }

        .custom-search {
            flex: 0 0 auto;
            width: 200px;
        }

        .login-history-table {
            table-layout: auto !important;
            width: 100%;
        }

        .login-history-table th,
        .login-history-table td {
            max-width: none !important;
            padding: 0.65rem 0.75rem !important;
            vertical-align: middle;
        }

        .login-history-table td.ua-col {
            min-width: 220px;
            max-width: 320px !important;
            white-space: normal;
        }

        @media (max-width: 767.98px) {
            .custom-header {
                flex-direction: column;
                align-items: stretch;
            }

            .custom-left {
                flex-direction: column;
                align-items: stretch;
            }

            .custom-btn-tambah-wrap {
                width: 100%;
            }

            .custom-form-import {
                flex-direction: row;
                justify-content: space-between;
                width: 100%;
            }

            .custom-input-file {
                flex: 1 1 65%;
            }

            .custom-btn-import {
                flex: 1 1 30%;
            }

            .custom-right {
                flex-direction: row;
                justify-content: space-between;
                width: 100%;
                margin-top: 10px;
            }

            .custom-limit-page {
                flex: 1 1 25%;
            }

            .custom-search {
                flex: 1 1 70%;
            }

            .custom-btn-tambah {
                width: 100%;
            }
        }
    </style>
@endsection

@section('content')
    <div class="pcoded-main-container dm-page">
        <div class="pcoded-content pt-1 mt-1">
            @include('components.breadcrumbs')
            <div class="row">
                <div class="col-xl-12">
                    <div class="card">
                        <div class="card-header custom-header">
                            <div class="custom-left">
                                <div class="custom-btn-tambah-wrap">
                                    @if (hasPermission('POST /user/post'))
                                        <button type="button" class="btn btn-primary w-100" id="btn-add-data"
                                            onclick="openAddModal()">
                                            <i class="fa fa-circle-plus"></i><span> Tambah Data</span>
                                        </button>
                                    @endif
                                </div>
                            </div>
                            <div class="custom-right">
                                <div class="custom-limit-page">
                                    <select name="limitPage" id="limitPage" class="form-control">
                                        <option value="10">10</option>
                                        <option value="20">20</option>
                                        <option value="30">30</option>
                                    </select>
                                </div>
                                <div class="custom-search">
                                    <input id="tb-search" class="tb-search form-control" type="search" name="search"
                                        placeholder="Cari Data" aria-label="search">
                                </div>
                            </div>
                        </div>
                        <div class="content">
                            <div class="card-body p-0">
                                <div class="table-responsive table-scroll-wrapper">
                                    <table class="table table-striped m-0">
                                        <thead>
                                            <tr class="tb-head">
                                                <th class="text-center text-wrap align-top">No</th>
                                                <th class="text-wrap align-top">Nama User</th>
                                                <th class="text-wrap align-top">Level</th>
                                                <th class="text-wrap align-top">Toko</th>
                                                <th class="text-wrap align-top">Username</th>
                                                <th class="text-wrap align-top">Alamat</th>
                                                <th class="text-center text-wrap align-top">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody id="listData">
                                        </tbody>
                                    </table>
                                </div>
                                <div class="d-flex flex-column flex-md-row justify-content-between align-items-center p-3">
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

    <div id="modal-form" class="modal fade dm-modal bd-example-modal-lg" tabindex="-1" role="dialog"
        aria-labelledby="myLargeModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalLabel">Tambah Data User</h5>
                    <button type="button" class="btn-close reset-all close" data-bs-dismiss="modal" aria-label="Close"><i
                            class="fa fa-xmark"></i></button>
                </div>
                <div class="modal-body">
                    <form id="form-data">
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" aria-label="Close"><i
                            class="fa fa-times mr-1"></i>Tutup</button>
                    <button type="submit" form="form-data" class="btn btn-success" id="save-btn">Simpan</button>
                </div>
            </div>
        </div>
    </div>

    @if ((int) auth()->user()->role_id === 1)
        <div id="modal-detail" class="modal fade dm-modal" tabindex="-1" role="dialog" aria-labelledby="modalDetailLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalDetailLabel">
                            <i class="fa fa-history mr-1"></i> Riwayat Login User
                        </h5>
                        <button type="button" class="btn-close close" data-bs-dismiss="modal" aria-label="Close"><i
                                class="fa fa-xmark"></i></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3 p-3 bg-light rounded border" id="detail-user-info">
                        </div>
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover mb-0 bg-white login-history-table">
                                <thead class="thead-light">
                                    <tr>
                                        <th class="text-center align-middle text-nowrap" style="width: 45px;">No</th>
                                        <th class="align-middle">Perangkat / Browser</th>
                                        <th class="align-middle text-nowrap">IP Address</th>
                                        <th class="align-middle">Lokasi</th>
                                        <th class="align-middle text-nowrap">Waktu Login</th>
                                        <th class="align-middle text-nowrap">Aktivitas Terakhir</th>
                                        <th class="align-middle text-nowrap">Waktu Logout</th>
                                        <th class="text-center align-middle text-nowrap">Status</th>
                                        <th class="text-center align-middle text-nowrap">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody id="detail-login-history-body" class="bg-white">
                                </tbody>
                            </table>
                        </div>
                        <div class="d-flex flex-wrap justify-content-between align-items-center mt-3"
                            id="detail-login-history-pagination"></div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            <i class="fa fa-times mr-1"></i> Tutup
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif
@endsection

@section('asset_js')
    <script src="{{ asset('js/pagination.js') }}"></script>
@endsection

@section('js')
    <script>
        const isSuperAdmin = @json((int) auth()->user()->role_id === 1);
        let title = 'Data User';
        let defaultLimitPage = 10;
        let currentPage = 1;
        let totalPage = 1;
        let defaultAscending = 0;
        let defaultSearch = '';
        let customFilter = {};
        let currentModalMode = 'add';
        let currentEditUserId = null;
        let usernameDebounceTimer = null;
        let isUsernameAvailable = false;
        let detailTargetUserId = null;
        let detailTargetUserName = '';
        let selectOptions = [{
                id: '#toko_id',
                isUrl: '{{ route('master.toko') }}',
                placeholder: 'Pilih Toko',
                isModal: '#modal-form',
            },
            {
                id: '#role_id',
                isUrl: '{{ route('master.levelUser') }}',
                placeholder: 'Pilih Role',
                isModal: '#modal-form',
                isFilter: {
                    exclude_super_admin: isSuperAdmin ? 0 : 1
                }
            }
        ];

        async function getListData(limit = 10, page = 1, ascending = 0, search = '', customFilter = {}) {
            $('#listData').html(loadingData());

            let filterParams = {};

            let getDataRest = await renderAPI(
                'GET',
                '{{ route('master.getdatauser') }}', {
                    page: page,
                    limit: limit,
                    ascending: ascending,
                    search: search,
                    toko_id: {{ auth()->user()->toko_id }},
                    user_id: {{ auth()->user()->id }},
                    ...filterParams
                }
            ).then(function(response) {
                return response;
            }).catch(function(error) {
                let resp = error.response;
                return resp;
            });

            if (getDataRest && getDataRest.status == 200 && Array.isArray(getDataRest.data.data)) {
                let handleDataArray = await Promise.all(
                    getDataRest.data.data.map(async item => await handleData(item))
                );
                await setListData(handleDataArray, getDataRest.data.pagination);
            } else {
                let errorMessage = getDataRest?.data?.message || 'Data gagal dimuat';
                let errorRow = `
                <tr class="text-dark">
                    <th class="text-center" colspan="${$('.tb-head th').length}"> ${errorMessage} </th>
                </tr>`;
                $('#listData').html(errorRow);
                $('#countPage').text("0 - 0");
                $('#totalPage').text("0");
            }
        }

        async function handleData(data) {
            let status = '';
            if (data?.status === 'Sukses') {
                status =
                    `<span class="badge badge-success custom-badge"><i class="mx-1 fa fa-circle-check"></i>Sukses</span>`;
            } else if (data?.status === 'Gagal') {
                status =
                    `<span class="badge badge-danger custom-badge"><i class="mx-1 fa fa-circle-xmark"></i>Gagal</span>`;
            } else {
                status = `<span class="badge badge-secondary custom-badge">Tidak Diketahui</span>`;
            }

            let detail_button = '';
            let edit_button = '';
            let delete_button = '';

            if (isSuperAdmin) {
                detail_button = `
            <button class="p-1 btn detail-data action_button" onClick="openDetailModal(${data.id}, '${encodeURIComponent(data.nama)}')">
                <span class="text-dark" title="Riwayat Login: ${data.nama}">Detail</span>
                <div class="icon text-info" title="Riwayat Login: ${data.nama}">
                    <i class="fa fa-history"></i>
                </div>
            </button>`;
            }

            if (hasPermission('PUT /user/put')) {
                edit_button = `
            <button class="p-1 btn edit-data action_button" onClick="openEditModal('${encodeURIComponent(JSON.stringify(data))}')">
                <span class="text-dark" title="Edit ${title}: ${data.nama}">Edit</span>
                <div class="icon text-warning" title="Edit ${title}: ${data.nama}">
                    <i class="fa fa-edit"></i>
                </div>
            </button>`;
            }

            if (hasPermission('DELETE /user/delete')) {
                delete_button = `
                <a class="p-1 btn hapus-data action_button"
                    data-container="body" data-toggle="tooltip" data-placement="top"
                    title="Hapus ${title}: ${data.nama}"
                    data-id='${data.id}'
                    data-name='${data.nama}'>
                    <span class="text-dark">Hapus</span>
                    <div class="icon text-danger">
                        <i class="fa fa-trash"></i>
                    </div>
                </a>`;
            }

            if (!detail_button && !edit_button && !delete_button) {
                edit_button =
                    `<span style="background-color: rgba(0, 123, 255, 0.1); color: #007bff; font-style: italic; padding: 4px 8px; border-radius: 4px; display: inline-block;">Tidak ada aksi</span>`;
            }

            return {
                id: data?.id ?? '-',
                nama: data?.nama ?? '-',
                nama_level: data?.nama_level ?? '-',
                nama_toko: data?.nama_toko ?? '-',
                username: data?.username ?? '-',
                alamat: data?.alamat ?? '-',
                detail_button,
                edit_button,
                delete_button,
            };
        }


        async function setListData(dataList, pagination) {
            totalPage = pagination.total_pages;
            currentPage = pagination.current_page;
            let display_from = ((defaultLimitPage * (currentPage - 1)) + 1);
            let display_to = Math.min(display_from + dataList.length - 1, pagination.total);

            let getDataTable = '';
            let classCol = 'align-center text-dark text-wrap';
            dataList.forEach((element, index) => {
                getDataTable += `
                    <tr class="text-dark">
                        <td class="${classCol} text-center">${display_from + index}.</td>
                        <td class="${classCol}">${element.nama}</td>
                        <td class="${classCol}">${element.nama_level}</td>
                        <td class="${classCol}">${element.nama_toko}</td>
                        <td class="${classCol}">${element.username}</td>
                        <td class="${classCol}">${element.alamat}</td>
                        <td class="${classCol}">
                            <div class="d-flex justify-content-center w-100">
                                ${element.detail_button ? `<div class="hovering p-1">${element.detail_button}</div>` : ''}
                                <div class="hovering p-1">
                                    ${element.edit_button}
                                </div>
                                <div class="hovering p-1">
                                    ${element.delete_button}
                                </div>
                            </div>
                        </td>
                    </tr>`;
            });

            $('#listData').html(getDataTable);
            $('#totalPage').text(pagination.total);
            $('#countPage').text(`${display_from} - ${display_to}`);
            $('[data-toggle="tooltip"]').tooltip();
            renderPagination();
        }

        async function deleteData() {
            $(document).on("click", ".hapus-data", async function() {
                isActionForm = "destroy";
                let id = $(this).attr("data-id");
                let name = $(this).attr("data-name");

                swal({
                    title: `Hapus User ${name}`,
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
                        '{{ route('user.delete') }}', {
                            id: id,
                            user_id: {{ auth()->user()->id }}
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
            })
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
                let item = JSON.parse(decodeURIComponent(data));

                renderModalForm('edit', item);

                $('#save-btn')
                    .removeClass('btn-success')
                    .addClass('btn-primary')
                    .prop('disabled', false)
                    .html('<i class="fa fa-edit mr-1"></i>Update');

                $('#modal-form').modal('show');
            } catch (e) {
                notificationAlert('info', 'Pemberitahuan', 'Terjadi kesalahan saat memuat data untuk diedit.');
            }
        }

        async function renderModalForm(mode = 'add', data = {}) {
            currentModalMode = mode;
            currentEditUserId = mode === 'edit' ? data.id : null;
            isUsernameAvailable = mode === 'edit';
            clearTimeout(usernameDebounceTimer);

            const title = mode === 'edit' ?
                '<i class="fa fa-edit mr-1"></i>Edit Data User' :
                '<i class="fa fa-circle-plus mr-1"></i>Tambah Data User';

            $('#modalLabel').html(title);

            const passwordLabel = mode === 'edit'
                ? 'Password <small class="text-muted">(opsional, isi jika ingin mengganti)</small>'
                : 'Password<span style="color: red">*</span>';

            const passwordPlaceholder = mode === 'edit'
                ? 'Kosongkan jika tidak ingin mengubah password'
                : 'Masukkan password';

            const formContent = `
                <div class="row">
                    <div class="col-xl-12">
                        <div class="card-body">
                                <div class="row p-0">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="toko_id" class=" form-control-label">Toko<span
                                                    style="color: red">*</span></label>
                                            <select name="toko_id" id="toko_id" class="form-control select2" tabindex="1" ${mode === 'edit' ? 'disabled' : ''}>
                                            </select>
                                            ${mode === 'edit' ? `<small class="text-muted">Toko tidak dapat diubah setelah user dibuat.</small><input type="hidden" name="toko_id" value="${data.toko_id ?? ''}">` : ''}
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="role_id" class="form-control-label">Role<span
                                                    style="color: red">*</span></label>
                                            <select name="role_id" id="role_id" class="form-control" tabindex="2">
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="nama" class=" form-control-label">Nama<span
                                                    style="color: red">*</span></label>
                                            <input required type="text" id="nama" name="nama"
                                                placeholder="Masukkan nama" class="form-control">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="username" class=" form-control-label">Username<span
                                                    style="color: red">*</span></label>
                                            <input type="text" id="username" name="username" placeholder="Masukkan username (min. 3 karakter)"
                                                class="form-control" autocomplete="off">
                                            <small id="username-feedback" class="form-text mt-1"></small>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="password" class=" form-control-label">${passwordLabel}</label>
                                            <div class="input-group">
                                                <input type="password" id="password" class="form-control" name="password"
                                                    placeholder="${passwordPlaceholder}" autocomplete="new-password">
                                                <button type="button" class="btn btn-outline-secondary" id="toggle-password" tabindex="-1" title="Lihat/Sembunyikan Password">
                                                    <i class="fa fa-eye"></i>
                                                </button>
                                            </div>
                                            <div id="password-rules" class="mt-2 small">
                                                <div id="rule-length" class="text-muted"><i class="fa fa-circle mr-1"></i> Minimal 6 karakter</div>
                                                <div id="rule-letter" class="text-muted"><i class="fa fa-circle mr-1"></i> Minimal 1 huruf (a-z / A-Z)</div>
                                                <div id="rule-number" class="text-muted"><i class="fa fa-circle mr-1"></i> Minimal 1 angka (0-9)</div>
                                                <div class="text-muted"><i class="fa fa-info-circle mr-1"></i> Simbol diperbolehkan (tidak wajib)</div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="alamat" class=" form-control-label">Alamat<span
                                                    style="color: red">*</span></label>
                                            <input type="text" name="alamat" id="alamat"
                                                placeholder="Masukkan alamat" class="form-control">
                                        </div>
                                    </div>
                                </div>
                        </div>
                    </div>
                </div>
            `;

            await $('#form-data').html(formContent);

            const modalSelectOptions = selectOptions.map(opt => {
                if (opt.id === '#toko_id') {
                    return { ...opt, isDisabled: mode === 'edit' };
                }
                return opt;
            });

            await selectData(modalSelectOptions);

            bindFormInteractions();

            if (mode === 'edit') {
                $('#nama').val(data.nama);
                $('#username').val(data.username);
                $('#no_hp').val(data.no_hp);
                $('#alamat').val(data.alamat);
                $('#username-feedback').html('<span class="text-muted"><i class="fa fa-info-circle mr-1"></i>Username saat ini</span>');

                setSelect2Value(
                    "#role_id",
                    data.role_id,
                    data.nama_level
                );

                setSelect2Value(
                    "#toko_id",
                    data.toko_id,
                    data.nama_toko
                );

                if ($('#form-data input[name="id"]').length === 0) {
                    $('<input>').attr({
                        type: 'hidden',
                        name: 'id',
                        value: data.id
                    }).appendTo('#form-data');
                } else {
                    $('#form-data input[name="id"]').val(data.id);
                }
            }
        }

        function setRuleState(selector, valid, neutral = false) {
            const el = $(selector);
            const label = el.text().trim();
            if (neutral) {
                el.removeClass('text-success text-danger').addClass('text-muted');
                el.html(`<i class="fa fa-circle mr-1"></i> ${label}`);
            } else if (valid) {
                el.removeClass('text-muted text-danger').addClass('text-success');
                el.html(`<i class="fa fa-circle-check mr-1"></i> ${label}`);
            } else {
                el.removeClass('text-muted text-success').addClass('text-danger');
                el.html(`<i class="fa fa-circle-xmark mr-1"></i> ${label}`);
            }
        }

        function validatePasswordLive(value) {
            if (currentModalMode === 'edit' && value.length === 0) {
                setRuleState('#rule-length', false, true);
                setRuleState('#rule-letter', false, true);
                setRuleState('#rule-number', false, true);
                return true;
            }

            const hasLength = value.length >= 6;
            const hasLetter = /[a-zA-Z]/.test(value);
            const hasNumber = /[0-9]/.test(value);

            setRuleState('#rule-length', hasLength);
            setRuleState('#rule-letter', hasLetter);
            setRuleState('#rule-number', hasNumber);

            return hasLength && hasLetter && hasNumber;
        }

        function bindFormInteractions() {
            $('#toggle-password').off('click').on('click', function() {
                const input = $('#password');
                const icon = $(this).find('i');
                if (input.attr('type') === 'password') {
                    input.attr('type', 'text');
                    icon.removeClass('fa-eye').addClass('fa-eye-slash');
                } else {
                    input.attr('type', 'password');
                    icon.removeClass('fa-eye-slash').addClass('fa-eye');
                }
            });

            $('#password').off('input').on('input', function() {
                validatePasswordLive($(this).val());
            });

            $('#username').off('input').on('input', function() {
                clearTimeout(usernameDebounceTimer);
                const val = $(this).val().trim();

                if (val.length === 0) {
                    isUsernameAvailable = false;
                    $('#username-feedback').html(
                        '<span class="text-danger"><i class="fa fa-circle-xmark mr-1"></i>Username wajib diisi.</span>'
                    );
                    return;
                }

                if (val.length < 3) {
                    isUsernameAvailable = false;
                    $('#username-feedback').html(
                        '<span class="text-danger"><i class="fa fa-circle-xmark mr-1"></i>Username minimal 3 karakter.</span>'
                    );
                    return;
                }

                isUsernameAvailable = null;
                $('#username-feedback').html(
                    '<span class="text-muted"><i class="fa fa-spinner fa-spin mr-1"></i>Mengecek ketersediaan username...</span>'
                );

                usernameDebounceTimer = setTimeout(async () => {
                    try {
                        const res = await renderAPI('GET', '{{ route('user.checkUsername') }}', {
                            username: val,
                            ignore_id: currentEditUserId || ''
                        });

                        if ($('#username').val().trim() !== val) return;

                        if (res.data && res.data.available) {
                            isUsernameAvailable = true;
                            $('#username-feedback').html(
                                `<span class="text-success"><i class="fa fa-circle-check mr-1"></i>${res.data.message || 'Username aman digunakan.'}</span>`
                            );
                        } else {
                            isUsernameAvailable = false;
                            $('#username-feedback').html(
                                `<span class="text-danger"><i class="fa fa-circle-xmark mr-1"></i>${res.data?.message || 'Username sudah digunakan.'}</span>`
                            );
                        }
                    } catch (err) {
                        if ($('#username').val().trim() !== val) return;
                        isUsernameAvailable = false;
                        $('#username-feedback').html(
                            `<span class="text-danger"><i class="fa fa-circle-xmark mr-1"></i>${err?.response?.data?.message || 'Gagal mengecek username.'}</span>`
                        );
                    }
                }, 500);
            });
        }

        let detailHistoryPage = 1;

        async function openDetailModal(userId, encodedName) {
            if (!isSuperAdmin) return;
            detailTargetUserId = userId;
            detailTargetUserName = decodeURIComponent(encodedName || '');
            detailHistoryPage = 1;
            $('#modalDetailLabel').html(`<i class="fa fa-history mr-1"></i> Riwayat Login: ${detailTargetUserName}`);
            $('#modal-detail').modal('show');
            await loadUserLoginHistory(userId, 1);
        }

        function renderHistoryPagination($container, pagination, onPageChange) {
            if (!pagination || !pagination.total) {
                $container.html('');
                return;
            }

            const current = Number(pagination.current_page) || 1;
            const totalPages = Number(pagination.total_pages) || 1;
            const from = Number(pagination.from) || 0;
            const to = Number(pagination.to) || 0;
            const total = Number(pagination.total) || 0;

            let pagesHtml = '';
            const prevDisabled = current <= 1 ? 'disabled' : '';
            const nextDisabled = current >= totalPages ? 'disabled' : '';

            pagesHtml += `<li class="page-item ${prevDisabled}"><a class="page-link" href="#" data-page="${current - 1}">&laquo;</a></li>`;

            const startPage = Math.max(1, current - 2);
            const endPage = Math.min(totalPages, current + 2);

            if (startPage > 1) {
                pagesHtml += `<li class="page-item"><a class="page-link" href="#" data-page="1">1</a></li>`;
                if (startPage > 2) {
                    pagesHtml += `<li class="page-item disabled"><span class="page-link">...</span></li>`;
                }
            }

            for (let p = startPage; p <= endPage; p++) {
                const active = p === current ? 'active' : '';
                pagesHtml += `<li class="page-item ${active}"><a class="page-link" href="#" data-page="${p}">${p}</a></li>`;
            }

            if (endPage < totalPages) {
                if (endPage < totalPages - 1) {
                    pagesHtml += `<li class="page-item disabled"><span class="page-link">...</span></li>`;
                }
                pagesHtml += `<li class="page-item"><a class="page-link" href="#" data-page="${totalPages}">${totalPages}</a></li>`;
            }

            pagesHtml += `<li class="page-item ${nextDisabled}"><a class="page-link" href="#" data-page="${current + 1}">&raquo;</a></li>`;

            $container.html(`
                <div class="small text-muted mb-2 mb-sm-0">Menampilkan ${from} - ${to} dari ${total} data</div>
                <nav aria-label="Pagination Riwayat Login">
                    <ul class="pagination pagination-sm mb-0">${pagesHtml}</ul>
                </nav>
            `);

            $container.find('a.page-link').off('click').on('click', function(e) {
                e.preventDefault();
                const targetPage = Number($(this).data('page'));
                if (!targetPage || targetPage < 1 || targetPage > totalPages || targetPage === current) return;
                onPageChange(targetPage);
            });
        }

        async function loadUserLoginHistory(userId, page = 1) {
            detailHistoryPage = page;
            const tbody = $('#detail-login-history-body');
            const infoBox = $('#detail-user-info');
            const paginationBox = $('#detail-login-history-pagination');
            tbody.html('<tr><td colspan="9" class="text-center py-3"><i class="fa fa-spinner fa-spin mr-1"></i> Memuat riwayat login...</td></tr>');
            if (page === 1) {
                infoBox.html('');
            }
            paginationBox.html('');

            try {
                const res = await renderAPI('GET', '{{ route('user.loginHistory') }}', {
                    user_id: userId,
                    page: page,
                    limit: 10
                });

                const user = res.data?.user || {};
                infoBox.html(`
                    <div class="row">
                        <div class="col-md-3 col-6 mb-2 mb-md-0">
                            <small class="text-muted d-block">Nama</small>
                            <span class="font-weight-bold text-dark">${user.nama || '-'}</span>
                        </div>
                        <div class="col-md-3 col-6 mb-2 mb-md-0">
                            <small class="text-muted d-block">Username</small>
                            <span class="font-weight-bold text-dark">${user.username || '-'}</span>
                        </div>
                        <div class="col-md-3 col-6">
                            <small class="text-muted d-block">Role</small>
                            <span class="font-weight-bold text-dark">${user.role || '-'}</span>
                        </div>
                        <div class="col-md-3 col-6">
                            <small class="text-muted d-block">Toko</small>
                            <span class="font-weight-bold text-dark">${user.toko || '-'}</span>
                        </div>
                    </div>
                `);

                const list = res.data?.data || [];
                const pagination = res.data?.pagination || null;
                if (!list.length) {
                    tbody.html('<tr style="background-color: #ffffff;"><td colspan="9" class="text-center text-muted py-4">Belum ada riwayat login.</td></tr>');
                    return;
                }

                const startNo = Number(pagination?.from) || ((page - 1) * 10 + 1);
                let rows = '';
                list.forEach((item, idx) => {
                    let badge = '';
                    if (item.status === 'active') {
                        badge = '<span class="badge badge-success">Aktif</span>';
                        if (item.is_current_session) {
                            badge += ' <span class="badge badge-primary">Sesi Ini</span>';
                        }
                    } else if (item.status === 'force_logged_out') {
                        badge = '<span class="badge badge-danger">Logout Paksa</span>';
                        if (item.forced_by_name) {
                            badge += `<div class="small text-muted mt-1">oleh ${item.forced_by_name}</div>`;
                        }
                    } else if (item.status === 'logged_out') {
                        badge = '<span class="badge badge-secondary">Logout</span>';
                    } else {
                        badge = '<span class="badge badge-warning">Kedaluwarsa</span>';
                    }

                    const actionBtn = item.is_active
                        ? `<button type="button" class="btn btn-sm btn-danger btn-force-logout text-nowrap" data-id="${item.id}">
                                <i class="fa fa-power-off mr-1"></i>Logout Paksa
                           </button>`
                        : '<span class="text-muted">-</span>';

                    const locationHtml = (item.latitude && item.longitude)
                        ? `<div class="font-weight-bold text-dark">${item.location_name || 'Lokasi Terdeteksi'}</div>
                           <a href="https://www.google.com/maps?q=${item.latitude},${item.longitude}" target="_blank" class="small text-info text-nowrap">
                               <i class="fa fa-map-marker-alt mr-1"></i>${item.latitude}, ${item.longitude}
                           </a>`
                        : (item.location_name ? `<span class="text-dark">${item.location_name}</span>` : '<span class="text-muted">-</span>');

                    rows += `
                        <tr style="background-color: #ffffff;">
                            <td class="text-center align-middle">${startNo + idx}.</td>
                            <td class="align-middle ua-col">
                                <div class="font-weight-bold text-dark">${item.device}</div>
                                <small class="text-muted d-block text-break mt-1">${item.user_agent}</small>
                            </td>
                            <td class="align-middle text-nowrap">${item.ip_address}</td>
                            <td class="align-middle" style="min-width: 170px;">${locationHtml}</td>
                            <td class="align-middle text-nowrap">${item.login_at}</td>
                            <td class="align-middle text-nowrap">${item.last_activity}</td>
                            <td class="align-middle text-nowrap">${item.logout_at}</td>
                            <td class="text-center align-middle text-nowrap">${badge}</td>
                            <td class="text-center align-middle text-nowrap">${actionBtn}</td>
                        </tr>
                    `;
                });

                tbody.html(rows);
                renderHistoryPagination(paginationBox, pagination, (targetPage) => {
                    loadUserLoginHistory(userId, targetPage);
                });
            } catch (error) {
                const msg = error?.response?.data?.message || 'Gagal memuat riwayat login.';
                tbody.html(`<tr><td colspan="9" class="text-center text-danger py-3">${msg}</td></tr>`);
            }
        }

        function bindForceLogout() {
            $(document).off('click', '.btn-force-logout').on('click', '.btn-force-logout', function() {
                const historyId = $(this).data('id');
                swal({
                    title: 'Logout Paksa Session?',
                    text: 'Perangkat terkait akan langsung ter-logout dari sistem.',
                    type: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#dc3545',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Ya, Logout Paksa',
                    cancelButtonText: 'Batal',
                    reverseButtons: true,
                }).then(async (confirm) => {
                    if (!confirm) return;
                    try {
                        const res = await renderAPI('POST', '{{ route('user.forceLogout') }}', {
                            login_history_id: historyId
                        });
                        notificationAlert('success', 'Berhasil', res.data?.message || 'Session berhasil di-logout paksa.');
                        if (detailTargetUserId) {
                            await loadUserLoginHistory(detailTargetUserId, detailHistoryPage);
                        }
                    } catch (error) {
                        notificationAlert('error', 'Gagal', error?.response?.data?.message || 'Gagal melakukan logout paksa.');
                    }
                }).catch(swal.noop);
            });
        }

        async function saveData() {
            $(document).on("click", "#save-btn", async function(e) {
                e.preventDefault();

                const btn = $(this);
                const saveButton = this;
                const form = $('#form-data')[0];
                const formData = new FormData(form);

                const userId = '{{ auth()->user()->id }}';
                formData.append('user_id', userId);

                if (saveButton.disabled) return;

                const usernameVal = ($('#username').val() || '').trim();
                if (usernameVal.length < 3) {
                    notificationAlert('warning', 'Validasi', 'Username minimal 3 karakter.');
                    $('#username').focus();
                    return;
                }
                if (isUsernameAvailable === null) {
                    notificationAlert('info', 'Validasi', 'Sedang mengecek ketersediaan username, silakan tunggu sebentar.');
                    return;
                }
                if (isUsernameAvailable === false) {
                    notificationAlert('warning', 'Validasi', 'Username sudah digunakan, silakan pilih username lain.');
                    $('#username').focus();
                    return;
                }

                const passwordVal = $('#password').val() || '';
                if (!validatePasswordLive(passwordVal)) {
                    notificationAlert('warning', 'Validasi', 'Password minimal 6 karakter dan harus mengandung minimal 1 huruf dan 1 angka.');
                    $('#password').focus();
                    return;
                }

                swal({
                    title: "Konfirmasi",
                    text: `Apakah Anda yakin ingin menyimpan ${title} ini?`,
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
                    const originalContent = btn.data('original-content') || btn.html();
                    btn.data('original-content', originalContent);
                    btn.html(
                        `<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Menyimpan`
                    );

                    loadingPage(true);

                    const isEdit = formData.get('id') !== null && formData.get('id') !== '';
                    const url = isEdit ?
                        `{{ route('user.update') }}` : `{{ route('user.post') }}`;

                    let method = 'POST';

                    if (isEdit) {
                        formData.append('_method', 'PUT');
                        formData.append('id', formData.get('id'));
                    }

                    try {
                        const response = await renderAPI(method, url, formData);
                        loadingPage(false);

                        if (response.status >= 200 && response.status < 300) {
                            notificationAlert('success', 'Pemberitahuan', response.data
                                .message || 'Data berhasil disimpan.');
                            isDataSaved = true;

                            setTimeout(async function() {
                                await getListData(defaultLimitPage, currentPage,
                                    defaultAscending,
                                    defaultSearch, customFilter);
                            }, 500);

                            setTimeout(() => {
                                $('#modal-form').modal('hide');
                            }, 500);

                        } else {
                            notificationAlert('info', 'Pemberitahuan', response.data.message ||
                                'Terjadi kesalahan saat menyimpan.');
                            saveButton.disabled = false;
                            btn.html(btn.data('original-content'));
                        }
                    } catch (error) {
                        loadingPage(false);
                        let errMsg = error?.response?.data?.message || 'Terjadi kesalahan saat menyimpan data.';
                        if (error?.response?.data?.errors) {
                            const firstErr = Object.values(error.response.data.errors)[0];
                            if (Array.isArray(firstErr) && firstErr.length) {
                                errMsg = firstErr[0];
                            }
                        }
                        notificationAlert('error', 'Kesalahan', errMsg);
                        saveButton.disabled = false;
                        btn.html(btn.data('original-content'));
                    }
                });
            });
        }

        async function initPageLoad() {
            await Promise.all([
                getListData(defaultLimitPage, currentPage, defaultAscending, defaultSearch, customFilter),
                searchList(),
                deleteData(),
                saveData(),
                bindForceLogout(),
            ])
        }
    </script>
@endsection
