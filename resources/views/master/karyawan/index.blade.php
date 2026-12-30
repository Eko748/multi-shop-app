@extends('layouts.main')

@section('title')
    Data Karyawan
@endsection

@section('css')
    <link rel="stylesheet" href="{{ asset('css/button-action.css') }}">
    <link rel="stylesheet" href="{{ asset('css/table.css') }}">
    <link rel="stylesheet" href="{{ asset('css/sweetalert2.css') }}">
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
                                @if (hasAnyPermission(['POST /karyawan/post']))
                                    <div class="custom-btn-tambah-wrap">
                                        <button type="button" class="btn btn-primary w-100" id="btn-add-data"
                                            onclick="openAddModal()">
                                            <i class="fa fa-circle-plus"></i><span> Tambah Data</span>
                                        </button>
                                    </div>
                                @endif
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
                                                <th class="text-wrap align-top">Nama Karyawan</th>
                                                <th class="text-wrap align-top">Nama Toko</th>
                                                <th class="text-wrap align-top">No. Hp</th>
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
                    <h5 class="modal-title" id="modalLabel">Tambah Data Karyawan</h5>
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
@endsection

@section('asset_js')
    <script src="{{ asset('js/pagination.js') }}"></script>
@endsection

@section('js')
    <script>
        let title = 'Data Karyawan';
        let defaultLimitPage = 10;
        let currentPage = 1;
        let totalPage = 1;
        let defaultAscending = 0;
        let defaultSearch = '';
        let customFilter = {};
        let selectOptions = [];

        @php
            $user = auth()->user();
            $activeTokoId = session('active_toko_id', $user->toko_id);
            $isSuperAdmin = (int) $user->role_id === 1;
            $isAllStore = $isSuperAdmin || strtolower(trim((string) $activeTokoId)) === 'all';
        @endphp

        async function getListData(limit = 10, page = 1, ascending = 0, search = '', customFilter = {}) {
            $('#listData').html(loadingData());

            let getDataRest = await renderAPI(
                'GET',
                '{{ route('master.getkaryawan') }}', {
                    page: page,
                    limit: limit,
                    ascending: ascending,
                    search: search,
                    toko_id: '{{ $activeTokoId }}'
                }
            ).then(function(response) {
                return response;
            }).catch(function(error) {
                return error.response;
            });

            if (getDataRest && getDataRest.status == 200 && Array.isArray(getDataRest.data.data)) {
                let handleDataArray = await Promise.all(
                    getDataRest.data.data.map(async item => await handleData(item))
                );
                await setListData(handleDataArray, getDataRest.data.pagination);
            } else {
                let errorMessage = getDataRest?.data?.message || 'Tidak ada data';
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
            let edit_button = '';
            let delete_button = '';
            if (hasPermission(['PUT /karyawan/put'])) {
                edit_button = `
                <a class="p-1 btn edit-data action_button" onClick="openEditModal('${encodeURIComponent(JSON.stringify(data))}')">
                    <span class="text-dark" title="Edit ${title}: ${data.nama}">Edit</span>
                    <div class="icon text-warning" title="Edit ${title}: ${data.nama}">
                        <i class="fa fa-edit"></i>
                    </div>
                </a>`;
            }
            if (hasPermission(['DELETE /karyawan/delete'])) {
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

            return {
                id: data?.id ?? '-',
                toko_id: data?.toko_id ?? null,
                nama: data?.nama ?? '-',
                nama_toko: data?.nama_toko ?? '-',
                no_hp: data?.no_hp ?? '-',
                alamat: data?.alamat ?? '-',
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
                        <td class="${classCol}">${element.nama_toko}</td>
                        <td class="${classCol}">${element.no_hp}</td>
                        <td class="${classCol}">${element.alamat}</td>
                        <td class="${classCol}">
                            <div class="d-flex justify-content-center w-100">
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
                    title: `Hapus ${title} ${name}`,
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
                        '{{ route('karyawan.delete') }}', {
                            id: id
                        }
                    ).then(function(response) {
                        return response;
                    }).catch(function(error) {
                        return error.response;
                    });

                    if (postDataRest && postDataRest.status == 200) {
                        setTimeout(function() {
                            getListData(defaultLimitPage, currentPage, defaultAscending,
                                defaultSearch, customFilter);
                        }, 500);
                        notificationAlert('success', 'Pemberitahuan', postDataRest.data.message);
                    } else {
                        notificationAlert('error', 'Gagal', postDataRest?.data?.message ||
                            'Gagal menghapus data');
                    }
                }).catch(swal.noop);
            });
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

        function openEditModal(encodedItem) {
            try {
                const item = JSON.parse(decodeURIComponent(encodedItem));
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
            const modalTitle = mode === 'edit' ?
                '<i class="fa fa-edit mr-1"></i>Edit Data Karyawan' :
                '<i class="fa fa-circle-plus mr-1"></i>Tambah Data Karyawan';

            $('#modalLabel').html(modalTitle);

            const isAllStore = {{ $isAllStore ? 'true' : 'false' }};
            const userTokoId = '{{ $user->toko_id }}';
            const activeTokoId = '{{ $activeTokoId }}';

            const formContent = `
                <div class="row">
                    <div class="col-xl-12">
                        <div class="card-body">
                            <div class="form-group">
                                <label for="toko_id" class="form-control-label">Nama Toko<span style="color: red">*</span></label>
                                ${isAllStore
                                    ? `<select id="toko_id" name="toko_id" class="form-control id-toko select2"></select>`
                                    : `<input type="hidden" id="toko_id" name="toko_id" value="${userTokoId}">
                                       <input type="text" class="form-control" value="{{ $user->toko->nama ?? 'Toko ID: ' . $user->toko_id }}" disabled>`
                                }
                            </div>
                            <div class="form-group">
                                <label for="nama" class="form-control-label">Nama Karyawan<span style="color: red">*</span></label>
                                <input type="text" id="nama" name="nama" placeholder="Contoh : Budi Santoso" class="form-control">
                            </div>
                            <div class="form-group">
                                <label for="no_hp" class="form-control-label">No HP</label>
                                <input type="text" id="no_hp" name="no_hp" placeholder="Contoh : 08123456789" class="form-control">
                            </div>
                            <div class="form-group">
                                <label for="alamat" class="form-control-label">Alamat</label>
                                <textarea name="alamat" id="alamat" rows="3" placeholder="Contoh : Jl. Raya Plumbon No. 10" class="form-control"></textarea>
                            </div>
                        </div>
                    </div>
                </div>
            `;

            await $('#form-data').html(formContent);

            selectOptions = [];
            if (isAllStore) {
                selectOptions.push({
                    id: '#toko_id',
                    isUrl: '{{ route('master.toko') }}',
                    placeholder: 'Pilih Toko',
                    isModal: '#modal-form',
                });
            }

            await selectData(selectOptions);

            if (mode === 'edit') {
                if (isAllStore && data.toko_id) {
                    if ($('#toko_id option[value="' + data.toko_id + '"]').length === 0) {
                        const newOption = new Option(data.nama_toko, data.toko_id, true, true);
                        $('#toko_id').append(newOption).trigger('change');
                    } else {
                        $('#toko_id').val(data.toko_id).trigger('change');
                    }
                }
                $('#nama').val(data.nama || '');
                $('#no_hp').val(data.no_hp === '-' ? '' : (data.no_hp || ''));
                $('#alamat').val(data.alamat === '-' ? '' : (data.alamat || ''));
            } else if (isAllStore && activeTokoId && String(activeTokoId).toUpperCase() !== 'ALL') {
                const activeName = @json(session('active_toko_nama', $user->toko->nama ?? ''));
                if (activeName) {
                    const opt = new Option(activeName, activeTokoId, true, true);
                    $('#toko_id').append(opt).trigger('change');
                }
            }

            $('#form-data').data('mode', mode);
            $('#form-data').data('id', data.id || null);
        }

        function saveData() {
            $(document).on('submit', '#form-data', async function(e) {
                e.preventDefault();

                const $btn = $('#save-btn');
                if ($btn.prop('disabled')) return;

                const mode = $(this).data('mode') || 'add';
                const id = $(this).data('id');
                const tokoId = $('#toko_id').val();
                const nama = $('#nama').val()?.trim();

                if (!tokoId) {
                    notificationAlert('warning', 'Peringatan', 'Nama Toko wajib dipilih.');
                    return;
                }
                if (!nama) {
                    notificationAlert('warning', 'Peringatan', 'Nama Karyawan wajib diisi.');
                    return;
                }

                $btn.prop('disabled', true).html(
                    '<span class="spinner-border spinner-border-sm mr-1"></span> Menyimpan...');

                const formData = {
                    toko_id: tokoId,
                    nama: nama,
                    no_hp: $('#no_hp').val()?.trim() || '',
                    alamat: $('#alamat').val()?.trim() || ''
                };

                const url = mode === 'edit' ? '{{ route('karyawan.update') }}' : '{{ route('karyawan.post') }}';
                const method = mode === 'edit' ? 'PUT' : 'POST';

                if (mode === 'edit') {
                    formData.id = id;
                }

                try {
                    const postData = await renderAPI(method, url, formData);

                    if (postData.status >= 200 && postData.status < 300) {
                        notificationAlert('success', 'Berhasil', postData.data.message || 'Berhasil');
                        $('#modal-form').modal('hide');
                        setTimeout(() => {
                            getListData(defaultLimitPage, currentPage, defaultAscending,
                                defaultSearch, customFilter);
                        }, 300);
                    } else {
                        notificationAlert('info', 'Pemberitahuan', postData.data?.message ||
                            'Terjadi kesalahan.');
                    }
                } catch (error) {
                    const resp = error.response;
                    notificationAlert('error', 'Kesalahan', resp?.data?.message ||
                        'Gagal menyimpan data karyawan.');
                } finally {
                    $btn.prop('disabled', false).html(mode === 'edit' ?
                        '<i class="fa fa-edit mr-1"></i>Update' :
                        '<i class="fa fa-save mr-1"></i>Simpan');
                }
            });
        }

        async function initPageLoad() {
            await Promise.all([
                getListData(defaultLimitPage, currentPage, defaultAscending, defaultSearch, customFilter),
                saveData(),
                deleteData(),
                searchList()
            ]);
        }
    </script>
@endsection
