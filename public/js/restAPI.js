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

    // Hilangkan duplikasi prefix "Aksi dibatalkan!" jika sudah ada di data.message
    const cleanMessage = (data.message || '').replace(/^Aksi dibatalkan!\s*/i, '');

    const rowsHtml = changed.map(item => {
        const isAktiva = item.kategori === 'AKTIVA';
        const badge = isAktiva
            ? '<span class="badge badge-info" style="font-size:10px;">AKTIVA</span>'
            : '<span class="badge badge-warning" style="font-size:10px;">PASIVA</span>';

        const rowStyle = item.is_parent
            ? 'background-color:#f8f9fa;font-weight:600;'
            : 'background-color:#ffffff;';
        const nameIndent = item.is_parent ? '' : 'padding-left:16px;';
        const deltaColor = String(item.delta_format).startsWith('-') ? '#dc3545' : '#28a745';

        return `<tr style="${rowStyle}">
            <td style="text-align:left;vertical-align:middle;${nameIndent}">
                ${badge} <span style="color:#495057;">${escapeNeracaHtml(item.kode)}</span> ${escapeNeracaHtml(item.nama)}
            </td>
            <td style="text-align:right;vertical-align:middle;white-space:nowrap;">${escapeNeracaHtml(item.before_format)}</td>
            <td style="text-align:right;vertical-align:middle;white-space:nowrap;">${escapeNeracaHtml(item.after_format)}</td>
            <td style="text-align:right;vertical-align:middle;white-space:nowrap;font-weight:700;color:${deltaColor};">${escapeNeracaHtml(item.delta_format)}</td>
        </tr>`;
    }).join('');

    const html = `
        <div style="text-align:left;font-size:13px;line-height:1.5;color:#333;">
            <div class="alert alert-danger mb-3" style="padding:10px 14px;border-radius:6px;font-size:13px;">
                <strong>Aksi Dibatalkan!</strong> ${escapeNeracaHtml(cleanMessage)}
            </div>

            <div class="mb-3" style="background:#f8f9fa;padding:10px 12px;border-left:3px solid #dc3545;border-radius:4px;">
                <div style="font-weight:600;margin-bottom:3px;color:#212529;">Analisa Letak Kesalahan:</div>
                <div style="font-size:12.5px;color:#495057;">${escapeNeracaHtml(report.suspected_cause || data.errors || '')}</div>
            </div>

            ${rowsHtml ? `
            <div style="max-height:220px;overflow-y:auto;overflow-x:auto;border:1px solid #dee2e6;border-radius:6px;margin-bottom:12px;">
                <table class="table table-sm table-bordered mb-0" style="font-size:12px;width:100%;margin-bottom:0;">
                    <thead class="thead-light">
                        <tr>
                            <th style="text-align:left;">Komponen</th>
                            <th style="text-align:right;width:125px;">Sebelum</th>
                            <th style="text-align:right;width:125px;">Sesudah</th>
                            <th style="text-align:right;width:115px;">Perubahan</th>
                        </tr>
                    </thead>
                    <tbody>${rowsHtml}</tbody>
                </table>
            </div>` : ''}

            <div class="d-flex justify-content-between align-items-center flex-wrap" style="font-size:11.5px;color:#6c757d;gap:8px;">
                <div>
                    <strong>Toko:</strong> ${escapeNeracaHtml(report.toko_nama || '-')} &bull;
                    <strong>Periode:</strong> ${escapeNeracaHtml(report.periode || '-')} &bull;
                    <strong>Aksi:</strong> <code>${escapeNeracaHtml((report.action?.method || '') + ' ' + (report.action?.url || ''))}</code>
                </div>
                <button type="button" id="btn-copy-neraca-bug" class="btn btn-sm btn-outline-secondary" style="font-size:11.5px;">
                    <i class="fa fa-copy"></i> Salin Laporan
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
                width: '780px',
                confirmButtonText: 'Tutup',
                onOpen: function() {
                    const copyBtn = document.getElementById('btn-copy-neraca-bug');
                    if (copyBtn) {
                        copyBtn.addEventListener('click', function() {
                            if (navigator.clipboard && navigator.clipboard.writeText) {
                                navigator.clipboard.writeText(summaryText).then(() => {
                                    copyBtn.innerHTML = '<i class="fa fa-check"></i> Tersalin!';
                                    copyBtn.classList.replace('btn-outline-secondary', 'btn-success');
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
