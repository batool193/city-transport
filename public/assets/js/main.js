/**
 * City Transport Routes - Main JavaScript
 * نظام خطوط النقل - JavaScript الرئيسي
 */

'use strict';

/* ===== تهيئة عامة ===== */
document.addEventListener('DOMContentLoaded', function() {
    initTooltips();
    initDeleteConfirm();
    initFlashMessages();
    initSearchAutocomplete();
    initStatusToggle();
    updateRelativeTimes();

    // تحديث الوقت في الـ QR page
    if (document.getElementById('qrTime')) {
        updateQrClock();
    }
});

/* ===== تهيئة Bootstrap Tooltips ===== */
function initTooltips() {
    const tooltips = document.querySelectorAll('[data-bs-toggle="tooltip"]');
    tooltips.forEach(el => new bootstrap.Tooltip(el));
}

/* ===== تأكيد الحذف ===== */
function initDeleteConfirm() {
    document.querySelectorAll('[data-confirm]').forEach(btn => {
        btn.addEventListener('click', function(e) {
            const message = this.dataset.confirm || 'هل أنت متأكد من هذا الإجراء؟';
            if (!confirm(message)) {
                e.preventDefault();
                e.stopPropagation();
            }
        });
    });
}

/* ===== إغلاق رسائل Flash تلقائياً ===== */
function initFlashMessages() {
    setTimeout(() => {
        document.querySelectorAll('.alert.fade.show').forEach(alert => {
            bootstrap.Alert.getOrCreateInstance(alert)?.close();
        });
    }, 5000);
}

/* ===== البحث التلقائي ===== */
function initSearchAutocomplete() {
    const searchInput = document.getElementById('mainSearch');
    if (!searchInput) return;

    let timeout;
    const dropdown = document.getElementById('searchDropdown');

    searchInput.addEventListener('input', function() {
        clearTimeout(timeout);
        const q = this.value.trim();

        if (q.length < 2) {
            if (dropdown) dropdown.classList.add('d-none');
            return;
        }

        timeout = setTimeout(async () => {
            try {
                const res = await fetch(`${BASE_URL}/api/search?q=${encodeURIComponent(q)}&type=all`);
                const data = await res.json();

                if (dropdown) {
                    renderSearchDropdown(data.data, dropdown);
                    dropdown.classList.remove('d-none');
                }
            } catch(err) {
                console.error('Search error:', err);
            }
        }, 300);
    });

    // إغلاق الـ dropdown عند النقر خارجه
    document.addEventListener('click', function(e) {
        if (!searchInput.contains(e.target) && dropdown && !dropdown.contains(e.target)) {
            dropdown.classList.add('d-none');
        }
    });
}

function renderSearchDropdown(data, dropdown) {
    let html = '';

    if (data.routes?.length) {
        html += `<div class="dropdown-header">الخطوط</div>`;
        data.routes.slice(0, 5).forEach(r => {
            html += `<a class="dropdown-item d-flex align-items-center gap-2" href="${BASE_URL}/routes/${r.id}">
                <span class="route-code-small" style="background:${r.color_hex||'#1565C0'};color:${r.text_color_hex||'#fff'}">${r.code}</span>
                <span>${r.name_ar || r.name_en}</span>
            </a>`;
        });
    }

    if (data.stations?.length) {
        html += `<div class="dropdown-header mt-1">المحطات</div>`;
        data.stations.slice(0, 5).forEach(s => {
            html += `<a class="dropdown-item d-flex align-items-center gap-2" href="${BASE_URL}/stations/${s.id}">
                <i class="fas fa-map-marker-alt text-primary"></i>
                <span>${s.name_ar || s.name_en}</span>
                <small class="text-muted ms-auto">${s.code}</small>
            </a>`;
        });
    }

    if (!html) {
        html = `<div class="dropdown-item text-muted text-center py-3">
            <i class="fas fa-search me-2"></i>لا توجد نتائج
        </div>`;
    }

    dropdown.innerHTML = html;
}

/* ===== تبديل حالة الخط ===== */
function initStatusToggle() {
    document.querySelectorAll('.status-toggle').forEach(btn => {
        btn.addEventListener('click', async function() {
            const id     = this.dataset.id;
            const status = this.dataset.status;
            const url    = `${BASE_URL}/api/admin/routes/${id}/status`;

            try {
                const res = await fetch(url, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': getCsrfToken() },
                    body: JSON.stringify({ status })
                });
                const data = await res.json();
                if (data.success) location.reload();
            } catch(err) {
                showToast('حدث خطأ في تحديث الحالة', 'error');
            }
        });
    });
}

/* ===== طلب AJAX عام ===== */
async function ajaxPost(url, data = {}) {
    const form = new FormData();
    Object.entries(data).forEach(([k, v]) => form.append(k, v));
    form.append('ct_csrf_token', getCsrfToken());

    const res = await fetch(url, { method: 'POST', body: form });
    return await res.json();
}

/* ===== الحصول على CSRF Token ===== */
function getCsrfToken() {
    return document.querySelector('meta[name="csrf-token"]')?.content ||
           document.querySelector('[name="ct_csrf_token"]')?.value || '';
}

/* ===== Toast Notifications ===== */
function showToast(message, type = 'info') {
    const colors = {
        success: '#2E7D32', error: '#C62828',
        warning: '#E65100', info: '#1565C0'
    };
    const icons = {
        success: 'check-circle', error: 'times-circle',
        warning: 'exclamation-triangle', info: 'info-circle'
    };

    const toast = document.createElement('div');
    toast.className = 'ct-toast';
    toast.style.cssText = `
        position: fixed; bottom: 2rem; left: 50%; transform: translateX(-50%);
        background: ${colors[type] || colors.info}; color: #fff;
        padding: 0.75rem 1.5rem; border-radius: 50px;
        box-shadow: 0 8px 30px rgba(0,0,0,0.2);
        display: flex; align-items: center; gap: 0.5rem;
        font-family: 'Cairo', Arial, sans-serif; font-weight: 600;
        z-index: 9999; animation: slideUp 0.3s ease;
        font-size: 0.9rem;
    `;
    toast.innerHTML = `<i class="fas fa-${icons[type]}"></i> ${message}`;
    document.body.appendChild(toast);

    setTimeout(() => {
        toast.style.animation = 'slideDown 0.3s ease forwards';
        setTimeout(() => toast.remove(), 300);
    }, 3500);
}

/* ===== حذف عبر AJAX ===== */
async function deleteItem(url, confirmMsg = 'هل أنت متأكد من الحذف؟') {
    if (!confirm(confirmMsg)) return;

    try {
        const res = await fetch(url, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': getCsrfToken() },
        });
        const data = await res.json();
        if (data.success) {
            showToast('تم الحذف بنجاح', 'success');
            setTimeout(() => location.reload(), 800);
        } else {
            showToast('فشل الحذف', 'error');
        }
    } catch(err) {
        showToast('حدث خطأ', 'error');
    }
}

/* ===== تحديث الأوقات النسبية ===== */
function updateRelativeTimes() {
    document.querySelectorAll('[data-time]').forEach(el => {
        const time = new Date(el.dataset.time);
        const now  = new Date();
        const diff = Math.floor((now - time) / 60000); // دقائق

        if (diff < 1)       el.textContent = 'الآن';
        else if (diff < 60) el.textContent = `منذ ${diff} دقيقة`;
        else if (diff < 1440) el.textContent = `منذ ${Math.floor(diff/60)} ساعة`;
        else el.textContent = `منذ ${Math.floor(diff/1440)} يوم`;
    });
}

/* ===== تصدير CSV ===== */
function exportTableCSV(tableId, filename = 'export.csv') {
    const table = document.getElementById(tableId);
    if (!table) return;

    const rows = Array.from(table.querySelectorAll('tr'));
    const csv  = rows.map(row =>
        Array.from(row.querySelectorAll('th, td'))
            .map(cell => '"' + cell.textContent.trim().replace(/"/g, '""') + '"')
            .join(',')
    ).join('\n');

    const blob = new Blob(['\uFEFF' + csv], { type: 'text/csv;charset=utf-8;' });
    const link = document.createElement('a');
    link.href = URL.createObjectURL(blob);
    link.download = filename;
    link.click();
}

/* ===== فلترة جدول ===== */
function filterTable(inputId, tableId) {
    const input = document.getElementById(inputId);
    const table = document.getElementById(tableId);
    if (!input || !table) return;

    input.addEventListener('input', function() {
        const q = this.value.toLowerCase().trim();
        table.querySelectorAll('tbody tr').forEach(row => {
            row.style.display = row.textContent.toLowerCase().includes(q) ? '' : 'none';
        });
    });
}

/* ===== Style لـ Toast animation ===== */
const style = document.createElement('style');
style.textContent = `
    @keyframes slideUp   { from { opacity:0; transform: translateX(-50%) translateY(20px); } to { opacity:1; transform: translateX(-50%) translateY(0); } }
    @keyframes slideDown { from { opacity:1; transform: translateX(-50%) translateY(0); }    to { opacity:0; transform: translateX(-50%) translateY(20px); } }
    .route-code-small { padding: 2px 8px; border-radius: 6px; font-size: 0.8rem; font-weight: 800; }
    .dropdown-header  { padding: 0.35rem 1rem; font-size: 0.72rem; font-weight: 700; color: #888; text-transform: uppercase; }
`;
document.head.appendChild(style);
