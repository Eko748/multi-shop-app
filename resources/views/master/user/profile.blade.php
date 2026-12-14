@extends('layouts.main')

@section('title')
    Update Profile
@endsection

@section('css')
    <link rel="stylesheet" href="{{ asset('css/notyf.min.css') }}">
    <style>
        .card {
            transition: all 0.2s ease;
        }

        .card:hover {
            transform: translateY(-3px);
        }

        .form-control:focus {
            box-shadow: none;
            border-color: #4e73df;
        }

        .btn {
            transition: 0.2s;
        }

        .btn:hover {
            transform: scale(1.02);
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
    </style>
@endsection

@section('content')
    <div class="pcoded-main-container">
        <div class="pcoded-content pt-3">

            <div class="row p-3">

                <!-- ===== LEFT: PROFILE ===== -->
                <div class="col-md-6 mb-3">
                    <div class="card shadow-sm border-0 rounded glossy-card bg-light h-100">
                        <div class="card-body">

                            <h5 class="mb-3 d-flex align-items-center">
                                <i class="fa fa-user mr-2 text-primary"></i>
                                Informasi Profile
                            </h5>

                            <form id="form-profile">

                                <div class="form-group">
                                    <label>Nama</label>
                                    <input type="text" name="nama" class="form-control"
                                        value="{{ auth()->user()->nama }}">
                                </div>

                                <div class="form-group">
                                    <label>Username</label>
                                    <input type="text" name="username" class="form-control"
                                        value="{{ auth()->user()->username }}">
                                </div>

                                <div class="form-group">
                                    <label>Alamat</label>
                                    <textarea name="alamat" class="form-control" rows="3">{{ auth()->user()->alamat }}</textarea>
                                </div>

                                <button type="submit" class="btn btn-primary w-100">
                                    <i class="fa fa-save mr-1"></i> Update Profile
                                </button>

                            </form>

                        </div>
                    </div>
                </div>

                <!-- ===== RIGHT: PASSWORD ===== -->
                <div class="col-md-6 mb-3">
                    <div class="card shadow-sm border-0 rounded glossy-card bg-light h-100">
                        <div class="card-body">

                            <h5 class="mb-3 d-flex align-items-center">
                                <i class="fa fa-lock mr-2 text-warning"></i>
                                Keamanan Akun
                            </h5>

                            <form id="form-password">

                                <div class="form-group">
                                    <label>Password Lama</label>
                                    <input type="password" name="old_password" class="form-control">
                                </div>

                                <div class="form-group">
                                    <label>Password Baru</label>
                                    <input type="password" name="new_password" class="form-control">
                                </div>

                                <div class="form-group">
                                    <label>Konfirmasi Password</label>
                                    <input type="password" name="confirm_password" class="form-control">
                                </div>

                                <button type="submit" class="btn btn-warning w-100">
                                    <i class="fa fa-key mr-1"></i> Update Password
                                </button>

                            </form>

                        </div>
                    </div>
                </div>

                <!-- ===== BOTTOM: RIWAYAT LOGIN ===== -->
                <div class="col-12 mt-2">
                    <div class="card shadow-sm border-0 rounded glossy-card bg-light">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h5 class="mb-0 d-flex align-items-center">
                                    <i class="fa fa-history mr-2 text-info"></i>
                                    Riwayat Login Saya
                                </h5>
                                <button type="button" class="btn btn-sm btn-outline-primary" id="btn-refresh-history">
                                    <i class="fa fa-sync-alt mr-1"></i> Refresh
                                </button>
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
                                            @if ((int) auth()->user()->role_id === 1)
                                                <th class="text-center align-middle text-nowrap">Aksi</th>
                                            @endif
                                        </tr>
                                    </thead>
                                    <tbody id="my-login-history-body" class="bg-white">
                                    </tbody>
                                </table>
                            </div>
                            <div class="d-flex flex-wrap justify-content-between align-items-center mt-3"
                                id="my-login-history-pagination"></div>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </div>
@endsection

@section('asset_js')
    <script src="{{ asset('js/notyf.min.js') }}"></script>
@endsection

@section('js')
    <script>
        const userId = @json(auth()->user()->id);
        const isSuperAdmin = @json((int) auth()->user()->role_id === 1);
        const notyf = new Notyf({
            duration: 3000,
            position: {
                x: 'right',
                y: 'top',
            }
        });
        const url = @json(route('user.updateProfile'));

        function handleError(error) {
            if (error.response) {
                const status = error.response.status;
                const data = error.response.data;

                if (status === 422) {
                    // validasi error
                    if (data.errors) {
                        Object.values(data.errors).forEach(errArr => {
                            errArr.forEach(msg => notyf.error(msg));
                        });
                    } else {
                        notyf.error(data.message || 'Validasi gagal');
                    }

                } else if (status === 404) {
                    notyf.error(data.message || 'Data tidak ditemukan');

                } else if (status === 403) {
                    notyf.error(data.message || 'Akses ditolak');

                } else {
                    notyf.error(data.message || 'Terjadi kesalahan server');
                }

            } else {
                notyf.error('Tidak dapat terhubung ke server');
            }
        }

        async function updateProfile() {
            $('#form-profile').off('submit').on('submit', async function(e) {
                e.preventDefault();

                const btn = $(this).find('button[type="submit"]');
                const originalText = btn.html();

                // 🔥 set loading
                btn.prop('disabled', true);
                btn.html(`
            <span class="spinner-border spinner-border-sm mr-1"></span>
            Menyimpan...
        `);

                const payload = {
                    id: userId,
                    nama: $('input[name="nama"]').val(),
                    username: $('input[name="username"]').val(),
                    alamat: $('textarea[name="alamat"]').val(),
                };

                try {
                    let res = await renderAPI(
                        'PATCH',
                        url,
                        payload
                    );

                    if (res.status === 200) {
                        notyf.success(res.data.message || 'Profile berhasil diupdate');
                    }

                } catch (error) {
                    handleError(error);
                } finally {
                    // 🔥 balikin tombol
                    btn.prop('disabled', false);
                    btn.html(originalText);
                }
            });
        }

        async function updatePassword() {
            $('#form-password').off('submit').on('submit', async function(e) {
                e.preventDefault();

                const btn = $(this).find('button[type="submit"]');
                const originalText = btn.html();

                // 🔥 loading state
                btn.prop('disabled', true);
                btn.html(`
            <span class="spinner-border spinner-border-sm mr-1"></span>
            Menyimpan...
        `);

                const payload = {
                    id: userId,
                    old_password: $('input[name="old_password"]').val(),
                    new_password: $('input[name="new_password"]').val(),
                    confirm_password: $('input[name="confirm_password"]').val(),
                };

                try {
                    let res = await renderAPI(
                        'PATCH',
                        url,
                        payload
                    );

                    if (res.status === 200) {
                        notyf.success(res.data.message || 'Password berhasil diupdate');
                        $('#form-password')[0].reset();
                    }

                } catch (error) {
                    handleError(error);
                } finally {
                    // 🔥 restore tombol
                    btn.prop('disabled', false);
                    btn.html(originalText);
                }
            });
        }

        let myHistoryPage = 1;

        function renderMyHistoryPagination($container, pagination, onPageChange) {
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
                <nav aria-label="Pagination Riwayat Login Saya">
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

        async function loadMyLoginHistory(page = 1) {
            myHistoryPage = page;
            const tbody = $('#my-login-history-body');
            const paginationBox = $('#my-login-history-pagination');
            const colSpan = isSuperAdmin ? 9 : 8;
            tbody.html(`<tr><td colspan="${colSpan}" class="text-center py-3"><i class="fa fa-spinner fa-spin mr-1"></i> Memuat riwayat login...</td></tr>`);
            paginationBox.html('');

            try {
                const res = await renderAPI('GET', @json(route('user.myLoginHistory')), {
                    page: page,
                    limit: 10
                });
                const list = res.data?.data || [];
                const pagination = res.data?.pagination || null;

                if (!list.length) {
                    tbody.html(`<tr style="background-color: #ffffff;"><td colspan="${colSpan}" class="text-center text-muted py-4">Belum ada riwayat login.</td></tr>`);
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

                    let actionCol = '';
                    if (isSuperAdmin) {
                        const actionBtn = item.is_active
                            ? `<button type="button" class="btn btn-sm btn-danger btn-force-logout-self text-nowrap" data-id="${item.id}" data-current="${item.is_current_session ? 1 : 0}">
                                    <i class="fa fa-power-off mr-1"></i>Logout Paksa
                               </button>`
                            : '<span class="text-muted">-</span>';
                        actionCol = `<td class="text-center align-middle text-nowrap">${actionBtn}</td>`;
                    }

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
                            ${actionCol}
                        </tr>
                    `;
                });

                tbody.html(rows);
                renderMyHistoryPagination(paginationBox, pagination, (targetPage) => {
                    loadMyLoginHistory(targetPage);
                });
            } catch (error) {
                const msg = error?.response?.data?.message || 'Gagal memuat riwayat login.';
                tbody.html(`<tr><td colspan="${colSpan}" class="text-center text-danger py-3">${msg}</td></tr>`);
            }
        }

        function bindProfileHistoryEvents() {
            $('#btn-refresh-history').off('click').on('click', function() {
                loadMyLoginHistory(1);
            });

            if (isSuperAdmin) {
                $(document).off('click', '.btn-force-logout-self').on('click', '.btn-force-logout-self', async function() {
                    const historyId = $(this).data('id');
                    const isCurrent = $(this).data('current') == 1;
                    const confirmMsg = isCurrent
                        ? 'Ini adalah sesi Anda saat ini. Anda akan langsung keluar setelah logout paksa. Lanjutkan?'
                        : 'Perangkat lain yang menggunakan sesi ini akan langsung ter-logout. Lanjutkan?';

                    if (!confirm(confirmMsg)) return;

                    try {
                        const res = await renderAPI('POST', @json(route('user.forceLogout')), {
                            login_history_id: historyId
                        });
                        notyf.success(res.data?.message || 'Session berhasil di-logout paksa.');
                        if (isCurrent) {
                            window.location.href = '/';
                        } else {
                            await loadMyLoginHistory(myHistoryPage);
                        }
                    } catch (error) {
                        handleError(error);
                    }
                });
            }
        }

        function initPageLoad() {
            updateProfile();
            updatePassword();
            bindProfileHistoryEvents();
            loadMyLoginHistory();
        }

        $(document).ready(function() {
            initPageLoad();
        });
    </script>
@endsection
