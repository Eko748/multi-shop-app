@extends('layouts.main')

@section('title')
    Update Profile
@endsection

@section('css')
    <link rel="stylesheet" href="{{ asset('css/notyf.min.css') }}">
    <style>
        .pf-page > .pcoded-content { padding-top: 12px !important; }
        .pf-page .page-header { margin-top: 6px !important; margin-bottom: 10px !important; padding: 4px 0 !important; }

        .pf-hero {
            background: linear-gradient(135deg, #065f46 0%, #059669 60%, #10b981 100%);
            color: #ffffff;
            border-radius: 12px;
            padding: 1.1rem 1.35rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            flex-wrap: wrap;
            margin-bottom: 1rem;
            box-shadow: 0 6px 20px rgba(5, 150, 105, 0.2);
        }

        .pf-hero-left {
            display: flex;
            align-items: center;
            gap: 0.9rem;
        }

        .pf-avatar {
            width: 54px;
            height: 54px;
            border-radius: 14px;
            background: rgba(255, 255, 255, 0.2);
            border: 2px solid rgba(255, 255, 255, 0.45);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.35rem;
            font-weight: 800;
            color: #ffffff;
            flex-shrink: 0;
        }

        .pf-hero-name {
            font-size: 1.15rem;
            font-weight: 800;
            margin: 0;
            line-height: 1.2;
        }

        .pf-hero-meta {
            font-size: 0.8rem;
            opacity: 0.9;
            margin-top: 0.2rem;
            display: flex;
            align-items: center;
            gap: 0.65rem;
            flex-wrap: wrap;
        }

        .pf-role-badge {
            background: rgba(255, 255, 255, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.35);
            padding: 0.16rem 0.55rem;
            border-radius: 999px;
            font-size: 0.72rem;
            font-weight: 700;
        }

        .pf-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 1px 4px rgba(15, 23, 42, 0.04);
            height: 100%;
        }

        .pf-card-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.5rem;
            padding: 0.8rem 1.1rem;
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
        }

        .pf-card-title {
            font-size: 0.92rem;
            font-weight: 700;
            color: #0f172a;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .pf-icon-box {
            width: 28px;
            height: 28px;
            border-radius: 7px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 0.82rem;
        }

        .pf-icon-box.is-emerald { background: #dcfce7; color: #059669; }
        .pf-icon-box.is-amber { background: #fef3c7; color: #d97706; }
        .pf-icon-box.is-sky { background: #e0f2fe; color: #0284c7; }

        .pf-card-body { padding: 1.1rem; }

        .pf-label {
            font-size: 0.78rem;
            font-weight: 700;
            color: #475569;
            margin-bottom: 0.35rem;
        }

        .pf-pw-wrap {
            position: relative;
        }

        .pf-pw-wrap .form-control {
            padding-right: 2.35rem !important;
        }

        .pf-pw-toggle {
            position: absolute;
            right: 0.4rem;
            top: 50%;
            transform: translateY(-50%);
            border: 0;
            background: transparent;
            color: #94a3b8;
            width: 30px;
            height: 30px;
            border-radius: 6px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
        }

        .pf-pw-toggle:hover { color: #059669; background: #f1f5f9; }

        .pf-submit-btn {
            height: 38px;
            border-radius: 8px;
            font-weight: 700;
            font-size: 0.85rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.4rem;
        }

        .login-history-table {
            width: 100%;
            font-size: 0.8rem;
            margin: 0;
        }

        .login-history-table thead th {
            background: #f1f5f9;
            color: #334155;
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.03em;
            padding: 0.55rem 0.65rem !important;
            border-bottom: 1px solid #cbd5e1 !important;
            white-space: nowrap;
        }

        .login-history-table tbody td {
            padding: 0.5rem 0.65rem !important;
            vertical-align: middle;
            border-bottom: 1px solid #eef2f7;
            font-variant-numeric: tabular-nums;
        }

        .login-history-table tbody tr:hover td {
            background-color: #f8fafc;
        }

        .login-history-table td.ua-col {
            min-width: 210px;
            max-width: 310px;
            white-space: normal;
        }

        .pf-ip-code {
            font-family: 'Consolas', 'Courier New', monospace;
            font-size: 0.75rem;
            background: #f1f5f9;
            padding: 0.14rem 0.4rem;
            border-radius: 4px;
            color: #334155;
        }

        .pf-skel {
            display: inline-block;
            height: 13px;
            border-radius: 5px;
            background: linear-gradient(90deg, #e2e8f0 25%, #f1f5f9 50%, #e2e8f0 75%);
            background-size: 200% 100%;
            animation: pf-shimmer 1.2s ease-in-out infinite;
        }

        @keyframes pf-shimmer {
            0% { background-position: 200% 0; }
            100% { background-position: -200% 0; }
        }
    </style>
@endsection

@section('content')
    @php
        $user = auth()->user();
        $initial = strtoupper(mb_substr(trim($user->nama ?? 'U'), 0, 1));
        $roleName = optional($user->leveluser)->name ?? optional($user->role)->name ?? 'User';
        $tokoName = optional($user->toko)->nama ?? '-';
    @endphp
    <div class="pcoded-main-container pf-page">
        <div class="pcoded-content pt-1 mt-1">
            @include('components.breadcrumbs')

            <!-- Hero Profile Banner -->
            <div class="pf-hero">
                <div class="pf-hero-left">
                    <div class="pf-avatar" id="heroAvatar">{{ $initial }}</div>
                    <div>
                        <h4 class="pf-hero-name" id="heroName">{{ $user->nama }}</h4>
                        <div class="pf-hero-meta">
                            <span><i class="fa fa-at mr-1"></i><span id="heroUsername">{{ $user->username }}</span></span>
                            <span><i class="fa fa-store mr-1"></i>{{ $tokoName }}</span>
                            <span class="pf-role-badge"><i class="fa fa-shield-halved mr-1"></i>{{ $roleName }}</span>
                        </div>
                    </div>
                </div>
                <div class="pf-hero-meta">
                    <span><i class="fa fa-location-dot mr-1"></i>{{ $user->alamat ?: 'Alamat belum diisi' }}</span>
                </div>
            </div>

            <div class="row">
                <!-- LEFT: PROFILE -->
                <div class="col-lg-6 mb-3">
                    <div class="pf-card">
                        <div class="pf-card-head">
                            <h5 class="pf-card-title">
                                <span class="pf-icon-box is-emerald"><i class="fa fa-user"></i></span>
                                Informasi Profile
                            </h5>
                        </div>
                        <div class="pf-card-body">
                            <form id="form-profile">
                                <div class="form-group">
                                    <label class="pf-label">Nama Lengkap</label>
                                    <input type="text" name="nama" class="form-control" value="{{ $user->nama }}" placeholder="Masukkan nama lengkap">
                                </div>
                                <div class="form-group">
                                    <label class="pf-label">Username</label>
                                    <input type="text" name="username" class="form-control" value="{{ $user->username }}" placeholder="Masukkan username">
                                </div>
                                <div class="form-group">
                                    <label class="pf-label">Alamat</label>
                                    <textarea name="alamat" class="form-control" rows="3" placeholder="Masukkan alamat lengkap">{{ $user->alamat }}</textarea>
                                </div>
                                <button type="submit" class="btn btn-success w-100 pf-submit-btn">
                                    <i class="fa fa-save"></i> Update Profile
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- RIGHT: PASSWORD -->
                <div class="col-lg-6 mb-3">
                    <div class="pf-card">
                        <div class="pf-card-head">
                            <h5 class="pf-card-title">
                                <span class="pf-icon-box is-amber"><i class="fa fa-lock"></i></span>
                                Keamanan Akun
                            </h5>
                        </div>
                        <div class="pf-card-body">
                            <form id="form-password">
                                <div class="form-group">
                                    <label class="pf-label">Password Lama</label>
                                    <div class="pf-pw-wrap">
                                        <input type="password" name="old_password" class="form-control" placeholder="Masukkan password lama">
                                        <button type="button" class="pf-pw-toggle" tabindex="-1" title="Lihat/Sembunyikan">
                                            <i class="fa fa-eye"></i>
                                        </button>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="pf-label">Password Baru</label>
                                    <div class="pf-pw-wrap">
                                        <input type="password" name="new_password" class="form-control" placeholder="Masukkan password baru">
                                        <button type="button" class="pf-pw-toggle" tabindex="-1" title="Lihat/Sembunyikan">
                                            <i class="fa fa-eye"></i>
                                        </button>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="pf-label">Konfirmasi Password</label>
                                    <div class="pf-pw-wrap">
                                        <input type="password" name="confirm_password" class="form-control" placeholder="Ulangi password baru">
                                        <button type="button" class="pf-pw-toggle" tabindex="-1" title="Lihat/Sembunyikan">
                                            <i class="fa fa-eye"></i>
                                        </button>
                                    </div>
                                </div>
                                <button type="submit" class="btn btn-warning text-white w-100 pf-submit-btn">
                                    <i class="fa fa-key"></i> Update Password
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- BOTTOM: RIWAYAT LOGIN -->
                <div class="col-12">
                    <div class="pf-card">
                        <div class="pf-card-head">
                            <h5 class="pf-card-title">
                                <span class="pf-icon-box is-sky"><i class="fa fa-clock-rotate-left"></i></span>
                                Riwayat Login Saya
                            </h5>
                            <button type="button" class="btn btn-sm btn-outline-primary font-weight-bold" id="btn-refresh-history">
                                <i class="fa fa-sync-alt mr-1"></i> Refresh
                            </button>
                        </div>
                        <div class="table-responsive">
                            <table class="table login-history-table">
                                <thead>
                                    <tr>
                                        <th class="text-center text-nowrap" style="width: 44px;">No</th>
                                        <th>Perangkat / Browser</th>
                                        <th class="text-nowrap">IP Address</th>
                                        <th>Lokasi</th>
                                        <th class="text-nowrap">Waktu Login</th>
                                        <th class="text-nowrap">Aktivitas Terakhir</th>
                                        <th class="text-nowrap">Waktu Logout</th>
                                        <th class="text-center text-nowrap">Status</th>
                                        @if ((int) $user->role_id === 1)
                                            <th class="text-center text-nowrap">Aksi</th>
                                        @endif
                                    </tr>
                                </thead>
                                <tbody id="my-login-history-body"></tbody>
                            </table>
                        </div>
                        <div class="d-flex flex-wrap justify-content-between align-items-center px-3 py-2 border-top" id="my-login-history-pagination"></div>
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
        const notyf = new Notyf({ duration: 3000, position: { x: 'right', y: 'top' } });
        const url = @json(route('user.updateProfile'));

        $(document).off('click', '.pf-pw-toggle').on('click', '.pf-pw-toggle', function() {
            const $input = $(this).siblings('input');
            const isHidden = $input.attr('type') === 'password';
            $input.attr('type', isHidden ? 'text' : 'password');
            $(this).find('i').toggleClass('fa-eye', !isHidden).toggleClass('fa-eye-slash', isHidden);
        });

        function handleError(error) {
            if (error.response) {
                const status = error.response.status;
                const data = error.response.data;
                if (status === 422 && data.errors) {
                    Object.values(data.errors).forEach(errArr => errArr.forEach(msg => notyf.error(msg)));
                } else {
                    notyf.error(data.message || 'Terjadi kesalahan server');
                }
            } else {
                notyf.error('Tidak dapat terhubung ke server');
            }
        }

        function updateProfile() {
            $('#form-profile').off('submit').on('submit', async function(e) {
                e.preventDefault();
                const btn = $(this).find('button[type="submit"]');
                const originalText = btn.html();
                btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm mr-1"></span> Menyimpan...');

                const payload = {
                    id: userId,
                    nama: $('input[name="nama"]').val(),
                    username: $('input[name="username"]').val(),
                    alamat: $('textarea[name="alamat"]').val(),
                };

                try {
                    let res = await renderAPI('PATCH', url, payload);
                    if (res.status === 200) {
                        notyf.success(res.data.message || 'Profile berhasil diupdate');
                        $('#heroName').text(payload.nama || '-');
                        $('#heroUsername').text(payload.username || '-');
                        $('#heroAvatar').text((payload.nama || 'U').trim().charAt(0).toUpperCase());
                    }
                } catch (error) {
                    handleError(error);
                } finally {
                    btn.prop('disabled', false).html(originalText);
                }
            });
        }

        function updatePassword() {
            $('#form-password').off('submit').on('submit', async function(e) {
                e.preventDefault();
                const btn = $(this).find('button[type="submit"]');
                const originalText = btn.html();
                btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm mr-1"></span> Menyimpan...');

                const payload = {
                    id: userId,
                    old_password: $('input[name="old_password"]').val(),
                    new_password: $('input[name="new_password"]').val(),
                    confirm_password: $('input[name="confirm_password"]').val(),
                };

                try {
                    let res = await renderAPI('PATCH', url, payload);
                    if (res.status === 200) {
                        notyf.success(res.data.message || 'Password berhasil diupdate');
                        $('#form-password')[0].reset();
                    }
                } catch (error) {
                    handleError(error);
                } finally {
                    btn.prop('disabled', false).html(originalText);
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

            let pagesHtml = `<li class="page-item ${current <= 1 ? 'disabled' : ''}"><a class="page-link" href="#" data-page="${current - 1}">&laquo;</a></li>`;
            const startPage = Math.max(1, current - 2);
            const endPage = Math.min(totalPages, current + 2);
            if (startPage > 1) {
                pagesHtml += `<li class="page-item"><a class="page-link" href="#" data-page="1">1</a></li>`;
                if (startPage > 2) pagesHtml += `<li class="page-item disabled"><span class="page-link">...</span></li>`;
            }
            for (let p = startPage; p <= endPage; p++) {
                pagesHtml += `<li class="page-item ${p === current ? 'active' : ''}"><a class="page-link" href="#" data-page="${p}">${p}</a></li>`;
            }
            if (endPage < totalPages) {
                if (endPage < totalPages - 1) pagesHtml += `<li class="page-item disabled"><span class="page-link">...</span></li>`;
                pagesHtml += `<li class="page-item"><a class="page-link" href="#" data-page="${totalPages}">${totalPages}</a></li>`;
            }
            pagesHtml += `<li class="page-item ${current >= totalPages ? 'disabled' : ''}"><a class="page-link" href="#" data-page="${current + 1}">&raquo;</a></li>`;

            $container.html(`
                <div class="small text-muted mb-2 mb-sm-0">Menampilkan <strong>${from} - ${to}</strong> dari <strong>${total}</strong> data</div>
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

        function renderHistorySkeleton(colSpan) {
            let rows = '';
            for (let i = 0; i < 5; i++) {
                rows += `<tr>` + Array.from({ length: colSpan }).map((_, idx) =>
                    `<td class="${idx === 0 ? 'text-center' : ''}"><span class="pf-skel" style="width:${idx === 1 ? '170px' : (idx === 0 ? '18px' : '72px')};"></span></td>`
                ).join('') + `</tr>`;
            }
            return rows;
        }

        async function loadMyLoginHistory(page = 1) {
            myHistoryPage = page;
            const tbody = $('#my-login-history-body');
            const paginationBox = $('#my-login-history-pagination');
            const colSpan = isSuperAdmin ? 9 : 8;
            tbody.html(renderHistorySkeleton(colSpan));
            paginationBox.html('');

            try {
                const res = await renderAPI('GET', @json(route('user.myLoginHistory')), { page: page, limit: 10 });
                const list = res.data?.data || [];
                const pagination = res.data?.pagination || null;

                if (!list.length) {
                    tbody.html(`<tr><td colspan="${colSpan}" class="text-center text-muted py-4">Belum ada riwayat login.</td></tr>`);
                    return;
                }

                const startNo = Number(pagination?.from) || ((page - 1) * 10 + 1);
                let rows = '';
                list.forEach((item, idx) => {
                    let badge = '';
                    if (item.status === 'active') {
                        badge = '<span class="badge badge-success">Aktif</span>';
                        if (item.is_current_session) badge += ' <span class="badge badge-primary">Sesi Ini</span>';
                    } else if (item.status === 'force_logged_out') {
                        badge = '<span class="badge badge-danger">Logout Paksa</span>';
                        if (item.forced_by_name) badge += `<div class="small text-muted mt-1">oleh ${item.forced_by_name}</div>`;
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
                        actionCol = `<td class="text-center text-nowrap">${actionBtn}</td>`;
                    }

                    const locationHtml = (item.latitude && item.longitude)
                        ? `<div class="font-weight-bold">${item.location_name || 'Lokasi Terdeteksi'}</div>
                           <a href="https://www.google.com/maps?q=${item.latitude},${item.longitude}" target="_blank" class="small text-info text-nowrap">
                               <i class="fa fa-map-marker-alt mr-1"></i>${item.latitude}, ${item.longitude}
                           </a>`
                        : (item.location_name ? `<span>${item.location_name}</span>` : '<span class="text-muted">-</span>');

                    rows += `
                        <tr>
                            <td class="text-center text-muted">${startNo + idx}.</td>
                            <td class="ua-col">
                                <div class="font-weight-bold">${item.device}</div>
                                <small class="text-muted d-block text-break mt-1">${item.user_agent}</small>
                            </td>
                            <td class="text-nowrap"><span class="pf-ip-code">${item.ip_address}</span></td>
                            <td style="min-width: 165px;">${locationHtml}</td>
                            <td class="text-nowrap">${item.login_at}</td>
                            <td class="text-nowrap">${item.last_activity}</td>
                            <td class="text-nowrap">${item.logout_at}</td>
                            <td class="text-center text-nowrap">${badge}</td>
                            ${actionCol}
                        </tr>
                    `;
                });

                tbody.html(rows);
                renderMyHistoryPagination(paginationBox, pagination, (targetPage) => loadMyLoginHistory(targetPage));
            } catch (error) {
                const msg = error?.response?.data?.message || 'Gagal memuat riwayat login.';
                tbody.html(`<tr><td colspan="${colSpan}" class="text-center text-danger py-3">${msg}</td></tr>`);
            }
        }

        function bindProfileHistoryEvents() {
            $('#btn-refresh-history').off('click').on('click', () => loadMyLoginHistory(1));

            if (isSuperAdmin) {
                $(document).off('click', '.btn-force-logout-self').on('click', '.btn-force-logout-self', async function() {
                    const historyId = $(this).data('id');
                    const isCurrent = $(this).data('current') == 1;
                    const confirmMsg = isCurrent
                        ? 'Ini adalah sesi Anda saat ini. Anda akan langsung keluar setelah logout paksa. Lanjutkan?'
                        : 'Perangkat lain yang menggunakan sesi ini akan langsung ter-logout. Lanjutkan?';
                    if (!confirm(confirmMsg)) return;

                    try {
                        const res = await renderAPI('POST', @json(route('user.forceLogout')), { login_history_id: historyId });
                        notyf.success(res.data?.message || 'Session berhasil di-logout paksa.');
                        if (isCurrent) window.location.href = '/';
                        else await loadMyLoginHistory(myHistoryPage);
                    } catch (error) {
                        handleError(error);
                    }
                });
            }
        }

        $(document).ready(function() {
            updateProfile();
            updatePassword();
            bindProfileHistoryEvents();
            loadMyLoginHistory();
        });
    </script>
@endsection
