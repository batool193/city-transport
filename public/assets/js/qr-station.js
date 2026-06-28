/**
 * QR Station Page - Real-time Updates
 * صفحة محطة QR - التحديث الآني للباصات القادمة
 */

'use strict';

let refreshTimer;
let countdownTimer;
let secondsLeft = REFRESH_INTERVAL;

/* ===== بدء التشغيل ===== */
document.addEventListener('DOMContentLoaded', function() {
    updateClock();
    setInterval(updateClock, 1000);
    startRefreshCountdown();

    // أول تحديث بعد 30 ثانية
    refreshTimer = setTimeout(refreshArrivals, REFRESH_INTERVAL * 1000);
});

/* ===== تحديث الساعة ===== */
function updateClock() {
    const now  = new Date();
    const time = now.toLocaleTimeString('ar-SY', { hour: '2-digit', minute: '2-digit' });
    const date = now.toLocaleDateString('ar-SY', { year: 'numeric', month: '2-digit', day: '2-digit' });

    const timeEl = document.getElementById('qrTime');
    const dateEl = document.getElementById('qrDate');
    if (timeEl) timeEl.textContent = time;
    if (dateEl) dateEl.textContent = date;
}

/* ===== العداد التنازلي ===== */
function startRefreshCountdown() {
    secondsLeft = REFRESH_INTERVAL;

    clearInterval(countdownTimer);
    countdownTimer = setInterval(() => {
        secondsLeft--;
        const counter = document.getElementById('refreshCounter');
        if (counter) {
            counter.textContent = secondsLeft;
            // تغيير اللون عند الاقتراب من التحديث
            counter.style.background = secondsLeft <= 5 ? '#E65100' : '#1565C0';
        }

        if (secondsLeft <= 0) {
            clearInterval(countdownTimer);
        }
    }, 1000);
}

/* ===== تحديث قائمة الباصات ===== */
async function refreshArrivals() {
    const icon = document.getElementById('refreshIcon');
    if (icon) icon.classList.remove('d-none');

    try {
        const res  = await fetch(`${BASE_URL}/api/stations/${STATION_ID}/arrivals?limit=10&_t=${Date.now()}`);
        const data = await res.json();

        if (data.success && data.arrivals) {
            renderArrivals(data.arrivals);
        }
    } catch(err) {
        console.warn('تعذّر تحديث البيانات:', err);
    } finally {
        if (icon) icon.classList.add('d-none');

        // إعادة جدولة التحديث القادم
        startRefreshCountdown();
        clearTimeout(refreshTimer);
        refreshTimer = setTimeout(refreshArrivals, REFRESH_INTERVAL * 1000);
    }
}

/* ===== رسم قائمة الباصات ===== */
function renderArrivals(arrivals) {
    const container = document.getElementById('arrivalsList');
    if (!container) return;

    if (!arrivals || arrivals.length === 0) {
        container.innerHTML = `
            <div class="qr-empty-state">
                <i class="fas fa-bus-slash fa-3x text-muted mb-3"></i>
                <p class="text-muted">لا توجد رحلات قادمة حالياً</p>
                <small class="text-muted">يرجى التحقق من الجدول الزمني</small>
            </div>`;
        return;
    }

    // ترتيب الوصول
    const sortedArrivals = arrivals.sort((a, b) => a.eta_minutes - b.eta_minutes);

    let html = `
    <!-- رأس الجدول -->
    <div class="arrival-header">
        <div class="col-route-code">الخط</div>
        <div class="col-route-name">الوجهة</div>
        <div class="col-eta">الوصول</div>
    </div>`;

    sortedArrivals.forEach(arrival => {
        const etaMin      = parseInt(arrival.eta_minutes) || 0;
        const isNow       = etaMin <= 1;
        const isCancelled = arrival.route_status === 'suspended';
        const isDelayed   = (arrival.eta_label || '').includes('متأخر');
        const congLevel   = arrival.congestion_level || 'normal';

        const congBadge = {
            crowded:      `<div class="congestion-indicator congestion-crowded">مزدحم</div>`,
            very_crowded: `<div class="congestion-indicator congestion-very">مزدحم جداً</div>`,
            empty:        `<div class="congestion-indicator congestion-empty">فارغ</div>`,
        };

        const etaHtml = isCancelled
            ? `<div class="eta-badge eta-cancelled"><i class="fas fa-times-circle me-1"></i>ملغى</div>`
            : isNow
            ? `<div class="eta-badge eta-now"><i class="fas fa-circle me-1"></i>الآن</div>`
            : isDelayed
            ? `<div class="eta-badge eta-delayed"><i class="fas fa-clock me-1"></i>متأخر</div>`
            : `<div class="eta-badge eta-normal"><span class="eta-minutes">${etaMin}</span><span class="eta-unit">دق.</span></div>`;

        const vehicleHtml = arrival.vehicle_code
            ? `<div class="vehicle-id text-muted" style="font-size:0.65rem"><i class="fas fa-id-badge me-1"></i>${escHtml(arrival.vehicle_code)}</div>`
            : '';

        html += `
        <div class="arrival-row ${isNow ? 'arrival-now' : ''} ${isCancelled ? 'arrival-cancelled' : ''}">
            <div class="col-route-code">
                <div class="route-code-badge"
                     style="background:${arrival.color_hex || '#1565C0'};color:${arrival.text_color_hex || '#fff'}">
                    ${escHtml(arrival.route_code)}
                </div>
                ${congBadge[congLevel] || ''}
            </div>
            <div class="col-route-name">
                <div class="route-name-primary">${escHtml(arrival.route_name_ar || arrival.route_code)}</div>
                ${arrival.destination_name_ar ? `
                <div class="route-destination">
                    <span class="text-muted small">${escHtml(arrival.destination_name_ar)}</span>
                </div>` : ''}
                ${vehicleHtml}
            </div>
            <div class="col-eta">${etaHtml}</div>
        </div>`;
    });

    container.innerHTML = html;

    // تأثير ظهور
    container.style.opacity = '0';
    requestAnimationFrame(() => {
        container.style.transition = 'opacity 0.3s ease';
        container.style.opacity = '1';
    });
}

/* ===== تنظيف HTML ===== */
function escHtml(str) {
    if (!str) return '';
    return String(str)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;');
}

/* ===== دعم وضع عدم الاتصال ===== */
window.addEventListener('online', function() {
    showOfflineBanner(false);
    refreshArrivals();
});
window.addEventListener('offline', function() {
    showOfflineBanner(true);
});

function showOfflineBanner(show) {
    let banner = document.getElementById('offlineBanner');
    if (show && !banner) {
        banner = document.createElement('div');
        banner.id = 'offlineBanner';
        banner.style.cssText = `
            position: fixed; top: 0; left: 0; right: 0; z-index: 9999;
            background: #B71C1C; color: #fff; text-align: center;
            padding: 0.5rem; font-weight: 700; font-size: 0.85rem;
        `;
        banner.textContent = '⚠️ لا يوجد اتصال بالإنترنت - آخر بيانات معروضة';
        document.body.prepend(banner);
    } else if (!show && banner) {
        banner.remove();
    }
}
