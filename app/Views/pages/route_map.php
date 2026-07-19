<?php $pageTitle = 'خريطة الخط — ' . htmlspecialchars($route['code']); ?>

<style>
#routeMapContainer {
    height: calc(100vh - 120px);
    min-height: 500px;
    position: relative;
}
#routeMap {
    width: 100%;
    height: 100%;
    border-radius: 0;
}
.route-info-bar {
    background: #fff;
    border-bottom: 1px solid #e5e7eb;
    padding: .75rem 1.25rem;
    display: flex;
    align-items: center;
    gap: 1rem;
    flex-wrap: wrap;
}
.stop-popup-badge {
    display: inline-block;
    padding: 2px 8px;
    border-radius: 6px;
    font-weight: 700;
    font-size: .75rem;
    color: #fff;
}
.stations-sidebar {
    position: absolute;
    top: 10px;
    right: 10px;
    width: 240px;
    max-height: calc(100% - 20px);
    overflow-y: auto;
    background: rgba(255,255,255,.96);
    backdrop-filter: blur(8px);
    border-radius: 12px;
    box-shadow: 0 4px 20px rgba(0,0,0,.15);
    z-index: 1000;
    padding: .75rem;
}
[dir=rtl] .stations-sidebar { right:auto; left:10px; }
.station-item {
    display: flex;
    align-items: center;
    gap: .6rem;
    padding: .5rem .4rem;
    border-radius: 8px;
    cursor: pointer;
    transition: background .15s;
    font-size: .82rem;
}
.station-item:hover { background: #eff6ff; }
.station-num {
    width: 24px; height: 24px;
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-size: .7rem; font-weight: 700; color: #fff; flex-shrink: 0;
}
</style>

<!-- شريط معلومات الخط -->
<div class="route-info-bar">
    <a href="<?= BASE_URL ?>/routes/<?= $route['id'] ?>" class="btn btn-sm btn-outline-secondary">
        <i class="fas fa-arrow-right me-1"></i>تفاصيل الخط
    </a>
    <span class="stop-popup-badge" style="background:<?= htmlspecialchars($route['color_hex']) ?>;font-size:.9rem;padding:4px 14px">
        <?= htmlspecialchars($route['code']) ?>
    </span>
    <span class="fw-bold"><?= htmlspecialchars($route['name_ar']) ?></span>
    <?php if (!empty($route['name_en'])): ?>
    <span class="text-muted small"><?= htmlspecialchars($route['name_en']) ?></span>
    <?php endif; ?>
    <span class="ms-auto badge bg-light text-dark border">
        <i class="fas fa-map-marker-alt text-primary me-1"></i>
        <?= count($route['stations'] ?? []) ?> محطة
    </span>
</div>

<!-- الخريطة -->
<div id="routeMapContainer">
    <div id="routeMap"></div>

    <!-- قائمة المحطات الجانبية -->
    <?php if (!empty($route['stations'])): ?>
    <div class="stations-sidebar">
        <div class="fw-bold mb-2 small text-muted text-uppercase" style="letter-spacing:.06em">
            <i class="fas fa-list-ol me-1"></i>المحطات
        </div>
        <?php foreach ($route['stations'] as $idx => $st): ?>
        <div class="station-item" onclick="flyToStation(<?= (float)$st['latitude'] ?>, <?= (float)$st['longitude'] ?>)">
            <div class="station-num" style="background:<?= htmlspecialchars($route['color_hex']) ?>">
                <?= $idx + 1 ?>
            </div>
            <div class="flex-fill">
                <div class="fw-medium" style="line-height:1.2"><?= htmlspecialchars($st['name_ar']) ?></div>
                <?php if ($st['avg_travel_time_from_prev'] ?? 0): ?>
                <div class="text-muted" style="font-size:.7rem">
                    <i class="fas fa-clock me-1"></i><?= $st['avg_travel_time_from_prev'] ?> دق. من السابقة
                </div>
                <?php endif; ?>
            </div>
            <?php if ($st['is_major_stop'] ?? 0): ?>
            <i class="fas fa-star text-warning" title="محطة رئيسية" style="font-size:.7rem"></i>
            <?php endif; ?>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</div>

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
(function () {
    const ROUTE_COLOR = '<?= addslashes($route['color_hex']) ?>';
    const stations = <?= json_encode(array_map(function($s) {
        return [
            'id'       => $s['id'],
            'name_ar'  => $s['name_ar'],
            'code'     => $s['code'],
            'lat'      => (float)$s['latitude'],
            'lng'      => (float)$s['longitude'],
            'order'    => (int)$s['stop_order'],
            'major'    => (bool)($s['is_major_stop'] ?? false),
            'eta'      => (int)($s['cumulative_time'] ?? 0),
        ];
    }, $route['stations'] ?? [])) ?>;

    // إنشاء الخريطة
    const map = L.map('routeMap', { zoomControl: true });
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
    }).addTo(map);

    if (!stations.length) {
        map.setView([34.73, 36.72], 13);
        return;
    }

    // رسم مسار الخط كـ polyline
    const latlngs = stations.map(s => [s.lat, s.lng]);
    L.polyline(latlngs, {
        color: ROUTE_COLOR,
        weight: 5,
        opacity: .85,
        lineJoin: 'round'
    }).addTo(map);

    // أيقونة مخصصة لكل محطة
    function makeIcon(num, isMajor) {
        const size   = isMajor ? 32 : 26;
        const border = isMajor ? 3  : 2;
        const html   = `
            <div style="
                width:${size}px;height:${size}px;border-radius:50%;
                background:${ROUTE_COLOR};border:${border}px solid #fff;
                box-shadow:0 2px 8px rgba(0,0,0,.3);
                display:flex;align-items:center;justify-content:center;
                color:#fff;font-weight:700;font-size:${isMajor?12:10}px">
                ${num}
            </div>`;
        return L.divIcon({ html, className:'', iconSize:[size, size], iconAnchor:[size/2, size/2] });
    }

    // إضافة علامات المحطات
    stations.forEach((st, idx) => {
        const marker = L.marker([st.lat, st.lng], { icon: makeIcon(idx + 1, st.major) }).addTo(map);
        const etaStr = st.eta ? `<br><small>⏱ بعد ~${st.eta} دق. من الانطلاق</small>` : '';
        marker.bindPopup(`
            <strong>${st.name_ar}</strong><br>
            <span style="
                display:inline-block;padding:2px 8px;border-radius:4px;
                background:${ROUTE_COLOR};color:#fff;font-size:.75rem;font-weight:700">
                ${st.code}
            </span>
            ${etaStr}
            <br><a href="/city-transport/public/stations/${st.id}" class="btn btn-sm btn-primary mt-2 py-0 px-2">
                عرض المحطة
            </a>
        `);
    });

    // تحديد نقطة البداية والنهاية بشكل مميز
    if (stations.length >= 1) {
        L.circleMarker([stations[0].lat, stations[0].lng], {
            radius: 10, fillColor: '#22c55e', color: '#fff', weight: 2, fillOpacity: 1
        }).addTo(map).bindTooltip('نقطة الانطلاق', { permanent: false });

        if (stations.length > 1) {
            const last = stations[stations.length - 1];
            L.circleMarker([last.lat, last.lng], {
                radius: 10, fillColor: '#ef4444', color: '#fff', weight: 2, fillOpacity: 1
            }).addTo(map).bindTooltip('نقطة النهاية', { permanent: false });
        }
    }

    // تكبير الخريطة لتناسب المسار
    map.fitBounds(L.polyline(latlngs).getBounds(), { padding: [40, 40] });

    // دالة الطيران إلى محطة (تُستخدم من القائمة الجانبية)
    window.flyToStation = function(lat, lng) {
        map.flyTo([lat, lng], 16, { duration: 1 });
    };
})();
</script>
