async function renderAPI(method, url, body) {
    const csrf = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    const config = {
        headers: {
            'X-CSRF-TOKEN': csrf
        },
        withCredentials: true
    };

    if (method === 'GET' || method === 'DELETE') {
        return axios[method.toLowerCase()](url, {
            ...config,
            params: body
        });
    }

    return axios[method.toLowerCase()](url, body, config);
}

function escapeNeracaHtml(str) {
    return String(str ?? '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#39;');
}

function showNeracaUnbalancedModal(data) {
    const report = data.neraca_report || {};
    const changed = Array.isArray(report.changed_items) ? report.changed_items : [];
    const summaryText = report.summary_text || data.message || '';

    const rowsHtml = changed.map(item => {
        const badge = item.kategori === 'AKTIVA'
            ? '<span class="badge badge-info">AKTIVA</span>'
            : '<span class="badge badge-warning">PASIVA</span>';
        const indent = item.is_parent ? 'font-weight:600;' : 'padding-left:14px;';
        return `<tr>
            <td style="text-align:left;${indent}">${badge} ${escapeNeracaHtml(item.kode)} ${escapeNeracaHtml(item.nama)}</td>
            <td style="text-align:right;">${escapeNeracaHtml(item.before_format)}</td>
            <td style="text-align:right;">${escapeNeracaHtml(item.after_format)}</td>
            <td style="text-align:right;font-weight:600;">${escapeNeracaHtml(item.delta_format)}</td>
        </tr>`;
    }).join('');

    const html = `
        <div style="text-align:left;font-size:13px;">
            <div class="alert alert-danger mb-2" style="padding:8px 12px;">
                <strong>Aksi Dibatalkan!</strong><br>
                ${escapeNeracaHtml(data.message)}
            </div>
            <div class="mb-2">
                <strong>Analisa Letak Kesalahan:</strong><br>
                <span>${escapeNeracaHtml(report.suspected_cause || data.errors || '')}</span>
            </div>
            ${rowsHtml ? `
            <div style="max-height:180px;overflow:auto;border:1px solid #dee2e6;border-radius:4px;margin-bottom:10px;">
                <table class="table table-sm table-bordered mb-0" style="font-size:12px;">
                    <thead class="thead-light">
                        <tr>
                            <th>Komponen</th>
                            <th style="text-align:right;">Sebelum</th>
                            <th style="text-align:right;">Sesudah</th>
                            <th style="text-align:right;">Perubahan</th>
                        </tr>
                    </thead>
                    <tbody>${rowsHtml}</tbody>
                </table>
            </div>` : ''}
            <div style="font-size:11px;color:#555;">
                <strong>Toko:</strong> ${escapeNeracaHtml(report.toko_nama || '-')} |
                <strong>Periode:</strong> ${escapeNeracaHtml(report.periode || '-')} |
                <strong>Aksi:</strong> ${escapeNeracaHtml((report.action?.method || '') + ' ' + (report.action?.url || ''))}
            </div>
            <div class="mt-2 text-right">
                <button type="button" id="btn-copy-neraca-bug" class="btn btn-sm btn-outline-secondary">
                    <i class="fa fa-copy"></i> Salin Laporan untuk Developer
                </button>
            </div>
        </div>
    `;

    window.__neracaUnbalancedAlertActive = true;

    setTimeout(() => {
        if (typeof swal === 'function') {
            swal({
                title: 'Neraca Tidak Seimbang',
                html: html,
                type: 'error',
                width: '720px',
                confirmButtonText: 'Tutup',
                onOpen: function() {
                    const copyBtn = document.getElementById('btn-copy-neraca-bug');
                    if (copyBtn) {
                        copyBtn.addEventListener('click', function() {
                            if (navigator.clipboard && navigator.clipboard.writeText) {
                                navigator.clipboard.writeText(summaryText).then(() => {
                                    copyBtn.innerText = 'Tersalin!';
                                });
                            }
                        });
                    }
                }
            }).then(() => {
                window.__neracaUnbalancedAlertActive = false;
            }).catch(() => {
                window.__neracaUnbalancedAlertActive = false;
            });
        } else {
            alert(summaryText);
            window.__neracaUnbalancedAlertActive = false;
        }
    }, 100);
}

if (typeof axios !== 'undefined') {
    axios.interceptors.response.use(
        function(response) {
            const method = (response?.config?.method || '').toUpperCase();
            const url = response?.config?.url || '';
            if (['POST', 'PUT', 'PATCH', 'DELETE'].includes(method) && typeof window.playActionSound === 'function') {
                window.playActionSound(method, url);
            }
            return response;
        },
        function(error) {
            const data = error?.response?.data;
            if (data && data.neraca_unbalanced === true) {
                showNeracaUnbalancedModal(data);
            }
            if (typeof window.playErrorSound === 'function') {
                const method = (error?.config?.method || '').toUpperCase();
                if (['POST', 'PUT', 'PATCH', 'DELETE'].includes(method)) {
                    window.playErrorSound();
                }
            }
            return Promise.reject(error);
        }
    );
}
