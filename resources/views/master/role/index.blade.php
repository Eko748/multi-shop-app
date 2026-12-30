@extends('layouts.main')

@section('title')
    {{ $menu[0] }}
@endsection

@section('css')
    <link rel="stylesheet" href="{{ asset('css/sweetalert2.css') }}">
    <style>
        .rp-page > .pcoded-content { padding-top: 10px !important; }
        .rp-page .page-header { margin-top: 6px !important; margin-bottom: 10px !important; padding: 4px 0 !important; }

        .rp-grid {
            display: grid;
            grid-template-columns: 360px minmax(0, 1fr);
            gap: 0.9rem;
            align-items: start;
        }

        @media (max-width: 991.98px) {
            .rp-grid {
                grid-template-columns: 1fr;
            }
        }

        .rp-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 1px 4px rgba(15, 23, 42, 0.04);
        }

        .rp-card-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.5rem;
            padding: 0.7rem 0.95rem;
            background: #ffffff;
            border-bottom: 1px solid #e2e8f0;
            flex-wrap: wrap;
        }

        .rp-card-title {
            font-size: 0.92rem;
            font-weight: 700;
            color: #0f172a;
            margin: 0;
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
        }

        .rp-card-title i { color: #059669; }

        .rp-search-wrap {
            position: relative;
            width: 100%;
        }

        .rp-search-wrap i {
            position: absolute;
            left: 0.7rem;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 0.78rem;
            pointer-events: none;
        }

        .rp-search-wrap .form-control {
            padding-left: 2rem !important;
            height: 34px !important;
            min-height: 34px !important;
            font-size: 0.81rem !important;
        }

        /* Role List Items (Left Panel) */
        .rp-role-list {
            max-height: calc(100vh - 280px);
            min-height: 340px;
            overflow-y: auto;
            padding: 0.45rem;
        }

        .rp-role-item {
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 0.65rem 0.75rem;
            margin-bottom: 0.45rem;
            cursor: pointer;
            background: #ffffff;
            transition: all 0.15s ease;
        }

        .rp-role-item:hover {
            border-color: #94a3b8;
            background: #f8fafc;
        }

        .rp-role-item.active {
            border-color: #059669;
            background: #ecfdf5;
            box-shadow: 0 0 0 2px rgba(5, 150, 105, 0.12);
        }

        .rp-role-name {
            font-weight: 700;
            font-size: 0.86rem;
            color: #0f172a;
            display: flex;
            align-items: center;
            gap: 0.35rem;
        }

        .rp-role-item.active .rp-role-name { color: #065f46; }

        .rp-role-desc {
            font-size: 0.75rem;
            color: #64748b;
            margin: 0.18rem 0 0.45rem;
            line-height: 1.3;
        }

        .rp-role-meta {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.4rem;
        }

        .rp-mini-btn {
            height: 26px;
            padding: 0 0.5rem;
            border-radius: 5px;
            border: 1px solid transparent;
            font-size: 0.7rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 0.25rem;
            cursor: pointer;
            transition: all 0.15s ease;
        }

        .rp-mini-edit { background: #fffbeb; border-color: #fde68a; color: #b45309; }
        .rp-mini-edit:hover { background: #d97706; border-color: #d97706; color: #ffffff; }

        .rp-mini-del { background: #fef2f2; border-color: #fecaca; color: #b91c1c; }
        .rp-mini-del:hover { background: #dc2626; border-color: #dc2626; color: #ffffff; }

        /* Right Panel: Permission Matrix */
        .rp-perm-body {
            padding: 0.8rem 0.95rem;
            max-height: calc(100vh - 290px);
            min-height: 360px;
            overflow-y: auto;
        }

        .rp-group-card {
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            overflow: hidden;
            margin-bottom: 0.65rem;
            background: #ffffff;
        }

        .rp-group-header {
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            padding: 0.5rem 0.75rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.5rem;
        }

        .rp-group-title {
            font-weight: 700;
            font-size: 0.84rem;
            color: #1e293b;
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            cursor: pointer;
            flex: 1;
        }

        .rp-group-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 0.4rem 0.6rem;
            padding: 0.6rem 0.75rem;
        }

        @media (max-width: 1199.98px) {
            .rp-group-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }

        @media (max-width: 575.98px) {
            .rp-group-grid { grid-template-columns: 1fr; }
        }

        .rp-perm-item {
            display: flex;
            align-items: center;
            gap: 0.4rem;
            padding: 0.28rem 0.45rem;
            border-radius: 6px;
            transition: background 0.12s ease;
        }

        .rp-perm-item:hover { background: #f1f5f9; }

        .badge-method {
            font-size: 0.63rem;
            font-weight: 700;
            padding: 2px 5px;
            border-radius: 4px;
            text-transform: uppercase;
            letter-spacing: 0.02em;
            flex-shrink: 0;
        }

        .method-get { background: #dcfce7; color: #15803d; }
        .method-post { background: #dbeafe; color: #1d4ed8; }
        .method-put { background: #fef3c7; color: #b45309; }
        .method-delete { background: #fee2e2; color: #b91c1c; }

        .rp-perm-label {
            font-size: 0.78rem;
            color: #334155;
            margin: 0;
            cursor: pointer;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            display: flex;
            align-items: center;
            gap: 0.3rem;
        }

        .rp-perm-footer {
            padding: 0.65rem 0.95rem;
            border-top: 1px solid #e2e8f0;
            background: #f8fafc;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.5rem;
            flex-wrap: wrap;
        }

        .rp-skel {
            display: inline-block;
            height: 14px;
            border-radius: 5px;
            background: linear-gradient(90deg, #e2e8f0 25%, #f1f5f9 50%, #e2e8f0 75%);
            background-size: 200% 100%;
            animation: rp-shimmer 1.2s ease-in-out infinite;
        }

        @keyframes rp-shimmer {
            0% { background-position: 200% 0; }
            100% { background-position: -200% 0; }
        }

        /* Dark Mode */
        html.gss-dark .rp-card,
        html.gss-dark .rp-group-card,
        html.gss-dark .rp-role-item {
            background-color: #111c2b !important;
            border-color: #1f2e40 !important;
        }

        html.gss-dark .rp-card-head,
        html.gss-dark .rp-group-header,
        html.gss-dark .rp-perm-footer {
            background-color: #0e1824 !important;
            border-color: #1f2e40 !important;
        }

        html.gss-dark .rp-card-title,
        html.gss-dark .rp-role-name,
        html.gss-dark .rp-group-title {
            color: #f1f5f9 !important;
        }

        html.gss-dark .rp-role-item:hover,
        html.gss-dark .rp-perm-item:hover {
            background-color: #172738 !important;
        }

        html.gss-dark .rp-role-item.active {
            background-color: rgba(16, 185, 129, 0.14) !important;
            border-color: #2ecd7b !important;
        }

        html.gss-dark .rp-role-item.active .rp-role-name { color: #6ee7b7 !important; }
        html.gss-dark .rp-perm-label { color: #cbd5e1 !important; }
        html.gss-dark .rp-skel {
            background: linear-gradient(90deg, #1b2a3c 25%, #263950 50%, #1b2a3c 75%) !important;
            background-size: 200% 100% !important;
        }
    </style>
@endsection

@section('content')
    @php
        $canCreateRole = hasAnyPermission(['POST /role']);
        $canEditRole = hasAnyPermission(['PUT /role']);
        $canDeleteRole = hasAnyPermission(['DELETE /role']);
        $canEditPermission = hasAnyPermission(['PUT /role']);
    @endphp

    <div class="pcoded-main-container rp-page">
        <div class="pcoded-content pt-1 mt-1">
            @include('components.breadcrumbs')

            <div class="rp-grid">
                {{-- LEFT: ROLE LIST --}}
                <div class="rp-card">
                    <div class="rp-card-head">
                        <h6 class="rp-card-title"><i class="fa fa-user-shield"></i> Daftar Role</h6>
                        @if ($canCreateRole)
                            <button type="button" class="btn btn-sm btn-primary font-weight-bold" onclick="openAddModal()"
                                style="height: 32px; border-radius: 6px; padding: 0 0.65rem;">
                                <i class="fa fa-plus-circle mr-1"></i>Tambah
                            </button>
                        @endif
                    </div>
                    <div class="p-2 border-bottom">
                        <div class="rp-search-wrap">
                            <i class="fa fa-search"></i>
                            <input type="search" id="role-search" class="form-control" placeholder="Cari role..." autocomplete="off">
                        </div>
                    </div>
                    <div class="rp-role-list" id="role-list-container">
                        <div class="p-2"><span class="rp-skel w-100" style="height: 62px;"></span></div>
                        <div class="p-2"><span class="rp-skel w-100" style="height: 62px;"></span></div>
                        <div class="p-2"><span class="rp-skel w-100" style="height: 62px;"></span></div>
                    </div>
                </div>

                {{-- RIGHT: PERMISSION MATRIX --}}
                <div class="rp-card">
                    <div class="rp-card-head">
                        <h6 class="rp-card-title">
                            <i class="fa fa-key"></i>
                            <span>Hak Akses: <strong id="perm-role-name" class="text-success">Pilih Role</strong></span>
                        </h6>
                        <div class="d-flex align-items-center" style="gap: 0.4rem;">
                            <div class="rp-search-wrap" style="width: 210px;">
                                <i class="fa fa-search"></i>
                                <input type="search" id="perm-search" class="form-control" placeholder="Cari permission..." autocomplete="off">
                            </div>
                        </div>
                    </div>

                    <form id="formHakAkses" method="POST">
                        @csrf
                        <div class="rp-perm-body" id="list-permission">
                            <div class="text-center text-muted py-5">
                                <i class="fa fa-shield-halved fa-2x mb-2 d-block opacity-50"></i>
                                Pilih role di sebelah kiri untuk melihat dan mengatur hak aksesnya.
                            </div>
                        </div>
                        <div class="rp-perm-footer" id="perm-footer" style="display: none;">
                            <div class="d-flex align-items-center" style="gap: 0.45rem;">
                                <button type="button" class="btn btn-sm btn-outline-secondary" id="btn-expand-all" style="border-radius: 6px;">
                                    <i class="fa fa-angles-down mr-1"></i>Buka Semua
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-secondary" id="btn-collapse-all" style="border-radius: 6px;">
                                    <i class="fa fa-angles-up mr-1"></i>Tutup Semua
                                </button>
                            </div>
                            @if ($canEditPermission)
                                <button type="submit" class="btn btn-sm btn-primary font-weight-bold" id="btn-save-perm"
                                    style="height: 36px; border-radius: 7px; padding: 0 1rem;">
                                    <i class="fa fa-save mr-1"></i>Simpan Hak Akses
                                </button>
                            @else
                                <span class="badge badge-secondary"><i class="fa fa-lock mr-1"></i>Mode Lihat Saja</span>
                            @endif
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- Modal Tambah / Edit Role --}}
    <div class="modal fade" id="modal-form" tabindex="-1" role="dialog" aria-labelledby="modalLabel" aria-hidden="true">
        <div class="modal-dialog modal-md" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalLabel">Form Role</h5>
                    <button type="button" class="btn-close reset-all close" data-bs-dismiss="modal" aria-label="Close">
                        <i class="fa fa-xmark"></i>
                    </button>
                </div>
                <form id="form-data">
                    <div class="modal-body" id="modal-form-body"></div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            <i class="fa fa-times mr-1"></i>Tutup
                        </button>
                        <button type="submit" class="btn btn-success" id="save-btn">
                            <i class="fa fa-save mr-1"></i>Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('asset_js')
    <script src="{{ asset('js/content-handler.js') }}"></script>
@endsection

@section('js')
    <script>
        let title = "{{ $menu[0] }}";
        let authUserID = {{ auth()->user()->id }};
        let authTokoID = {{ auth()->user()->toko_id }};
        const canEditRole = @json($canEditRole);
        const canDeleteRole = @json($canDeleteRole);
        const canEditPermission = @json($canEditPermission);

        let allRoles = [];
        let activeRoleId = null;

        function escapeHtml(str) {
            return $('<div>').text(str ?? '').html();
        }

        async function loadRoles(search = '') {
            const container = $('#role-list-container');
            if (!allRoles.length) {
                container.html(`
                    <div class="p-2"><span class="rp-skel w-100" style="height: 62px;"></span></div>
                    <div class="p-2"><span class="rp-skel w-100" style="height: 62px;"></span></div>
                    <div class="p-2"><span class="rp-skel w-100" style="height: 62px;"></span></div>
                `);
            }

            const resp = await CRUDHandler.get('{{ route('master.getleveluser') }}', {
                page: 1,
                limit: 100,
                ascending: 1,
                search: search
            });

            if (resp && resp.status == 200 && Array.isArray(resp.data.data)) {
                allRoles = resp.data.data;
                renderRoleList(allRoles);

                if (allRoles.length > 0 && !activeRoleId) {
                    selectRole(allRoles[0].id);
                } else if (activeRoleId) {
                    const stillExists = allRoles.some(r => Number(r.id) === Number(activeRoleId));
                    if (stillExists) {
                        $(`.rp-role-item[data-role-id="${activeRoleId}"]`).addClass('active');
                    } else if (allRoles.length > 0) {
                        selectRole(allRoles[0].id);
                    }
                }
            } else {
                container.html('<div class="text-center text-muted py-4">Gagal memuat daftar role.</div>');
            }
        }

        function renderRoleList(roles) {
            const container = $('#role-list-container');
            if (!roles.length) {
                container.html('<div class="text-center text-muted py-4">Role tidak ditemukan.</div>');
                return;
            }

            const html = roles.map(role => {
                const isSuperAdmin = Number(role.id) === 1;
                const isActive = Number(role.id) === Number(activeRoleId);
                const encoded = encodeURIComponent(JSON.stringify(role));
                const pindahBadge = (isSuperAdmin || Boolean(role.bisa_pindah_toko))
                    ? '<span class="badge badge-success" style="font-size:0.66rem;">Pindah Toko: Ya</span>'
                    : '<span class="badge badge-secondary" style="font-size:0.66rem;">Pindah Toko: Tidak</span>';
                const hppBadge = (isSuperAdmin || Boolean(role.bisa_lihat_hpp))
                    ? '<span class="badge badge-info" style="font-size:0.66rem;">HPP: Ya</span>'
                    : '<span class="badge badge-secondary" style="font-size:0.66rem;">HPP: Tidak</span>';

                return `
                    <div class="rp-role-item ${isActive ? 'active' : ''}" data-role-id="${role.id}" onclick="selectRole(${role.id})">
                        <div class="rp-role-name">
                            ${isSuperAdmin ? '<i class="fa fa-crown text-warning"></i>' : '<i class="fa fa-user-tag text-success"></i>'}
                            <span>${escapeHtml(role.nama_level)}</span>
                        </div>
                        <div class="rp-role-desc">${escapeHtml(role.informasi || '-')}</div>
                        <div class="rp-role-meta">
                            <div class="d-flex flex-wrap align-items-center" style="gap: 0.25rem;">
                                ${pindahBadge}
                                ${hppBadge}
                            </div>
                            <div class="d-flex align-items-center" style="gap: 0.25rem;" onclick="event.stopPropagation();">
                                ${canEditRole ? `<button type="button" class="rp-mini-btn rp-mini-edit" onclick="openEditModal('${encoded}')" title="Edit Role"><i class="fa fa-edit"></i></button>` : ''}
                                ${(!isSuperAdmin && canDeleteRole) ? `<button type="button" class="rp-mini-btn rp-mini-del hapus-data" data-id="${role.id}" data-name="${escapeHtml(role.nama_level)}" title="Hapus Role"><i class="fa fa-trash"></i></button>` : ''}
                            </div>
                        </div>
                    </div>`;
            }).join('');

            container.html(html);
        }

        async function selectRole(roleId) {
            activeRoleId = Number(roleId);
            $('.rp-role-item').removeClass('active');
            $(`.rp-role-item[data-role-id="${activeRoleId}"]`).addClass('active');

            $('#list-permission').html(`
                <div class="mb-2"><span class="rp-skel w-100" style="height: 40px;"></span></div>
                <div class="mb-2"><span class="rp-skel w-100" style="height: 82px;"></span></div>
                <div class="mb-2"><span class="rp-skel w-100" style="height: 82px;"></span></div>
            `);
            $('#perm-footer').hide();

            const resp = await renderAPI(
                'GET',
                `{{ route('master.leveluser.permission.get', ['id' => '__ID__']) }}`.replace('__ID__', activeRoleId), {}
            ).then(r => r).catch(e => e.response);

            if (resp && resp.status === 200) {
                const data = resp.data.data;
                const isSuperAdmin = Boolean(data.is_super_admin) || Number(data.level?.id) === 1;
                const locked = isSuperAdmin || !canEditPermission;
                const disabledAttr = locked ? 'disabled' : '';

                $('#perm-role-name').text(data.level?.name || '-');

                let html = '';
                if (isSuperAdmin) {
                    html += `
                        <div class="alert alert-info py-2 px-3 mb-3" style="font-size: 0.82rem; border-radius: 8px;">
                            <i class="fa fa-lock mr-1"></i> Role <strong>Super Admin</strong> memiliki akses penuh ke seluruh sistem dan hak aksesnya tidak dapat diubah.
                        </div>`;
                }

                data.permissions_grouped.forEach((group, idx) => {
                    const collapseId = `collapseMenu${idx}`;
                    const allChecked = isSuperAdmin || group.permissions.every(p => data.assigned_permissions.includes(p.name));

                    html += `
                        <div class="rp-group-card" data-group-name="${escapeHtml((group.menu_name || '').toLowerCase())}">
                            <div class="rp-group-header">
                                <div class="d-flex align-items-center" style="gap: 0.5rem;">
                                    <input type="checkbox" class="check-all-group" id="check_all_group_${idx}"
                                        data-group-index="${idx}" ${allChecked ? 'checked' : ''} ${disabledAttr}
                                        style="width: 16px; height: 16px; cursor: ${locked ? 'not-allowed' : 'pointer'};">
                                    <div class="rp-group-title toggle-collapse" data-toggle="collapse" data-target="#${collapseId}" aria-expanded="true">
                                        <i class="fa fa-folder-open text-success"></i>
                                        <span>${escapeHtml(group.menu_name)}</span>
                                    </div>
                                </div>
                                <i class="fa fa-chevron-up text-muted toggle-collapse" data-toggle="collapse" data-target="#${collapseId}" style="cursor: pointer; font-size: 0.78rem;"></i>
                            </div>
                            <div class="collapse show" id="${collapseId}">
                                <div class="rp-group-grid">`;

                    group.permissions.forEach(perm => {
                        const isChecked = isSuperAdmin || data.assigned_permissions.includes(perm.name);
                        const labelText = perm.alias || perm.name;
                        const methodClass = `method-${(perm.method ?? '').toLowerCase()}`;
                        html += `
                            <div class="rp-perm-item" data-perm-search="${escapeHtml((labelText + ' ' + perm.name + ' ' + (perm.method ?? '')).toLowerCase())}">
                                <input type="checkbox" class="permission-checkbox" value="${escapeHtml(perm.name)}"
                                    data-group-index="${idx}" id="perm_${perm.id}" ${isChecked ? 'checked' : ''} ${disabledAttr}
                                    style="width: 15px; height: 15px; flex-shrink: 0; cursor: ${locked ? 'not-allowed' : 'pointer'};">
                                <label class="rp-perm-label" for="perm_${perm.id}" title="${escapeHtml(perm.name)}">
                                    <span class="badge-method ${methodClass}">${escapeHtml(perm.method ?? '')}</span>
                                    <span style="overflow: hidden; text-overflow: ellipsis;">${escapeHtml(labelText)}</span>
                                </label>
                            </div>`;
                    });

                    html += `
                                </div>
                            </div>
                        </div>`;
                });

                $('#list-permission').html(html);
                $('#perm-footer').show();
                $('#btn-save-perm').toggle(!isSuperAdmin && canEditPermission);
                filterPermissions($('#perm-search').val());
            } else {
                const msg = resp?.data?.message || 'Gagal memuat data hak akses.';
                $('#list-permission').html(`<div class="alert alert-warning text-center">${escapeHtml(msg)}</div>`);
            }
        }

        function filterPermissions(query) {
            const q = (query || '').trim().toLowerCase();
            $('.rp-group-card').each(function() {
                const $group = $(this);
                const groupMatch = ($group.data('group-name') || '').includes(q);
                let visibleCount = 0;

                $group.find('.rp-perm-item').each(function() {
                    const text = $(this).data('perm-search') || '';
                    const match = !q || groupMatch || text.includes(q);
                    $(this).toggle(match);
                    if (match) visibleCount++;
                });

                $group.toggle(visibleCount > 0);
            });
        }

        function openAddModal() {
            renderModalForm('add');
            $('#save-btn').removeClass('btn-primary').addClass('btn-success').prop('disabled', false)
                .html('<i class="fa fa-save mr-1"></i>Simpan');
            $('#modal-form').modal('show');
        }

        function openEditModal(encoded) {
            try {
                const item = JSON.parse(decodeURIComponent(encoded));
                renderModalForm('edit', item);
                $('#save-btn').removeClass('btn-success').addClass('btn-primary').prop('disabled', false)
                    .html('<i class="fa fa-edit mr-1"></i>Update');
                $('#modal-form').modal('show');
            } catch (e) {
                notificationAlert('info', 'Pemberitahuan', 'Terjadi kesalahan saat memuat data untuk diedit.');
            }
        }

        function renderModalForm(mode = 'add', data = {}) {
            $('#modalLabel').html(mode === 'edit'
                ? `<i class="fa fa-edit mr-1"></i>Edit ${title}`
                : `<i class="fa fa-circle-plus mr-1"></i>Tambah ${title}`);

            const html = `
                <div class="form-group">
                    <label for="nama_level" class="form-control-label">Nama Level User <sup class="text-danger">*</sup></label>
                    <input type="text" id="nama_level" name="nama_level" placeholder="Contoh: Karyawan" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="informasi" class="form-control-label">Informasi <sup class="text-danger">*</sup></label>
                    <textarea id="informasi" name="informasi" placeholder="Contoh: Karyawan Toko" class="form-control" required></textarea>
                </div>
                <div class="form-group">
                    <div class="custom-control custom-switch">
                        <input type="checkbox" class="custom-control-input" id="bisa_pindah_toko" name="bisa_pindah_toko" value="1">
                        <label class="custom-control-label" for="bisa_pindah_toko">Izinkan Pindah Toko</label>
                    </div>
                    <small id="bisa_pindah_toko_note" class="form-text text-muted d-none">
                        Role Super Admin selalu memiliki akses pindah toko dan tidak dapat diubah.
                    </small>
                </div>
                <div class="form-group mb-0">
                    <div class="custom-control custom-switch">
                        <input type="checkbox" class="custom-control-input" id="bisa_lihat_hpp" name="bisa_lihat_hpp" value="1">
                        <label class="custom-control-label" for="bisa_lihat_hpp">Izinkan Lihat HPP</label>
                    </div>
                    <small class="form-text text-muted" id="bisa_lihat_hpp_helper">
                        Menampilkan kolom HPP di halaman Lokasi &amp; Riwayat Barang.
                    </small>
                    <small id="bisa_lihat_hpp_note" class="form-text text-muted d-none">
                        Role Super Admin selalu memiliki akses melihat HPP dan tidak dapat diubah.
                    </small>
                </div>`;

            $('#modal-form-body').html(html);

            if (mode === 'edit') {
                const isSuperAdmin = Number(data.id) === 1;
                $('#nama_level').val(data.nama_level);
                $('#informasi').val(data.informasi);
                $('#bisa_pindah_toko').prop('checked', isSuperAdmin ? true : Boolean(data.bisa_pindah_toko));
                $('#bisa_pindah_toko').prop('disabled', isSuperAdmin);
                $('#bisa_pindah_toko_note').toggleClass('d-none', !isSuperAdmin);

                $('#bisa_lihat_hpp').prop('checked', isSuperAdmin ? true : Boolean(data.bisa_lihat_hpp));
                $('#bisa_lihat_hpp').prop('disabled', isSuperAdmin);
                $('#bisa_lihat_hpp_note').toggleClass('d-none', !isSuperAdmin);
                $('#bisa_lihat_hpp_helper').toggleClass('d-none', isSuperAdmin);

                if ($('#form-data input[name="id"]').length === 0) {
                    $('<input>').attr({ type: 'hidden', name: 'id', value: data.id }).appendTo('#form-data');
                } else {
                    $('#form-data input[name="id"]').val(data.id);
                }
            } else {
                $('#form-data input[name="id"]').remove();
            }
        }

        function refreshTable() {
            loadRoles($('#role-search').val().trim());
        }

        async function initPageLoad() {
            CRUDHandler.save({
                title: title,
                routePost: '{{ route('role.post') }}',
                routeUpdate: '{{ route('role.update') }}',
                userId: authUserID,
                tokoId: authTokoID,
                onSuccess: refreshTable
            });

            CRUDHandler.delete({
                title: title,
                routeDelete: '{{ route('role.delete') }}',
                userId: authUserID,
                tokoId: authTokoID,
                onSuccess: refreshTable
            });

            let roleTimer = null;
            $('#role-search').on('input', function() {
                const q = $(this).val().trim();
                clearTimeout(roleTimer);
                roleTimer = setTimeout(() => loadRoles(q), 250);
            });

            $('#perm-search').on('input', function() {
                filterPermissions($(this).val());
            });

            $('#btn-expand-all').on('click', function() {
                $('#list-permission .collapse').collapse('show');
            });

            $('#btn-collapse-all').on('click', function() {
                $('#list-permission .collapse').collapse('hide');
            });

            $(document).on('change', '.check-all-group', function() {
                const groupIndex = $(this).data('group-index');
                const isChecked = $(this).is(':checked');
                $(`.permission-checkbox[data-group-index="${groupIndex}"]`).prop('checked', isChecked);
            });

            $(document).on('change', '.permission-checkbox', function() {
                const groupIndex = $(this).data('group-index');
                const allGroup = $(`.permission-checkbox[data-group-index="${groupIndex}"]`);
                $(`.check-all-group[data-group-index="${groupIndex}"]`).prop('checked', allGroup.length === allGroup.filter(':checked').length);
            });

            $('#formHakAkses').on('submit', async function(e) {
                e.preventDefault();
                if (!activeRoleId) return;
                if (activeRoleId === 1) {
                    notificationAlert('warning', 'Pemberitahuan', 'Hak akses Super Admin tidak dapat diubah.');
                    return;
                }
                if (!canEditPermission) {
                    notificationAlert('error', 'Ditolak', 'Anda tidak memiliki izin mengubah hak akses.');
                    return;
                }

                const $btn = $('#btn-save-perm');
                const orig = $btn.html();
                $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm mr-1"></span>Menyimpan...');

                const permissions = $('.permission-checkbox:checked').map(function() {
                    return $(this).val();
                }).get();

                const res = await renderAPI(
                    'POST',
                    `{{ route('master.leveluser.permission.store', ['id' => '__ID__']) }}`.replace('__ID__', activeRoleId),
                    { permissions }
                ).then(r => r).catch(e => e.response);

                if (res && res.status === 200) {
                    notificationAlert('success', 'Berhasil', res.data.message);
                } else {
                    notificationAlert('error', 'Gagal', res?.data?.message ?? 'Gagal menyimpan hak akses.');
                }

                $btn.prop('disabled', false).html(orig);
            });

            await loadRoles();
        }
    </script>
@endsection
