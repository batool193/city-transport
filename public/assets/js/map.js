/**
 * Leaflet Interactive Map - خريطة تفاعلية
 * City Transport Routes
 */

'use strict';

let map, stationsLayer, routesLayer, vehiclesLayer, heatLayer;
let allStations = [], allRoutes = [], allVehicles = [];

/* ===== تهيئة الخريطة ===== */
function initMap(containerId, lat, lng, zoom) {
    map = L.map(containerId, {
        center: [lat, lng],
        zoom: zoom,
        zoomControl: true,
    });

    // طبقة الخريطة التخطيطية — بدون إنترنت
    initCityBackground(map);

    stationsLayer = L.layerGroup().addTo(map);
    routesLayer   = L.layerGroup().addTo(map);
    vehiclesLayer = L.layerGroup().addTo(map);

    return map;
}

/* ===== إضافة المحطات ===== */
function addStations(stations) {
    allStations = stations;
    stationsLayer.clearLayers();

    stations.forEach(station => {
        if (!station.latitude || !station.longitude) return;

        const isHub = station.is_transfer_hub == 1;
        const isTerm= station.is_terminal == 1;

        const icon = L.divIcon({
            className: '',
            html: `<div class="map-station-marker ${isHub ? 'hub' : ''} ${isTerm ? 'terminal' : ''}">
                <i class="fas fa-circle"></i>
            </div>`,
            iconSize: [20, 20],
            iconAnchor: [10, 10],
        });

        const marker = L.marker([station.latitude, station.longitude], { icon });
        marker.bindPopup(buildStationPopup(station), { maxWidth: 280 });
        stationsLayer.addLayer(marker);
    });
}

/* ===== إضافة مسارات الخطوط ===== */
function addRoutes(routes) {
    allRoutes = routes;
    routesLayer.clearLayers();

    routes.forEach(route => {
        if (!route.path_json) return;
        try {
            const coords = JSON.parse(route.path_json);
            if (!coords.length) return;

            const polyline = L.polyline(coords, {
                color: route.color_hex || '#1565C0',
                weight: 4,
                opacity: 0.8,
                smoothFactor: 1,
                dashArray: route.status === 'suspended' ? '10, 5' : null,
            });

            polyline.bindPopup(buildRoutePopup(route), { maxWidth: 260 });
            polyline.bindTooltip(`<strong>${route.code}</strong> ${route.name_ar}`, {
                sticky: true, direction: 'top'
            });

            routesLayer.addLayer(polyline);

            // محطات على الخط
            if (route.stations) {
                route.stations.forEach(st => {
                    if (!st.latitude) return;
                    const dot = L.circleMarker([st.latitude, st.longitude], {
                        radius: st.is_major_stop ? 7 : 4,
                        fillColor: route.color_hex || '#1565C0',
                        color: '#fff',
                        weight: 2,
                        fillOpacity: 1,
                    });
                    dot.bindTooltip(st.name_ar, { direction: 'top', sticky: true });
                    routesLayer.addLayer(dot);
                });
            }
        } catch(e) {
            console.warn('خطأ في مسار الخط', route.code, e);
        }
    });
}

/* ===== إضافة المركبات ===== */
function addVehicles(vehicles) {
    allVehicles = vehicles;
    vehiclesLayer.clearLayers();

    vehicles.forEach(v => {
        if (!v.gps_lat || !v.gps_lng) return;

        const icon = L.divIcon({
            className: '',
            html: `<div class="map-vehicle-marker" style="transform:rotate(${v.heading || 0}deg)">
                <i class="fas fa-bus" style="color:${v.route_color_hex || '#E65100'}"></i>
            </div>`,
            iconSize: [28, 28],
            iconAnchor: [14, 14],
        });

        const marker = L.marker([v.gps_lat, v.gps_lng], { icon });
        marker.bindPopup(`
            <div class="p-2" style="font-family:Cairo,Arial;direction:rtl">
                <div class="fw-bold mb-1">
                    <span style="background:${v.route_color_hex||'#1565C0'};color:#fff;padding:2px 8px;border-radius:6px">
                        ${v.route_code || '?'}
                    </span>
                    ${v.vehicle_code}
                </div>
                <div class="text-muted small">${v.plate_number}</div>
                <div class="mt-1">
                    السرعة: <strong>${v.speed_kmh || 0} كم/س</strong>
                </div>
            </div>
        `, { maxWidth: 200 });

        vehiclesLayer.addLayer(marker);
    });
}

/* ===== بناء Popup المحطة ===== */
function buildStationPopup(station) {
    const routes = station.routes ? station.routes.split(',').map(r =>
        `<span class="badge bg-primary me-1">${r.trim()}</span>`
    ).join('') : '';

    return `
    <div style="font-family:Cairo,Arial;direction:rtl;min-width:200px">
        <div class="fw-bold fs-6 mb-1">
            <i class="fas fa-map-marker-alt text-primary me-1"></i>
            ${escHtml(station.name_ar)}
        </div>
        <div class="text-muted small mb-2">
            <span class="badge bg-secondary me-1">${station.code}</span>
            ${station.zone ? `<span>${station.zone}</span>` : ''}
        </div>
        ${routes ? `<div class="mb-2">الخطوط: ${routes}</div>` : ''}
        <div class="d-flex gap-1 mt-2">
            <a href="${BASE_URL}/stations/${station.id}" class="btn btn-sm btn-primary flex-1">
                <i class="fas fa-bus me-1"></i>عرض الوصول
            </a>
            ${station.qr_token ? `
            <a href="${BASE_URL}/station/qr/${station.qr_token}" class="btn btn-sm btn-outline-primary">
                <i class="fas fa-qrcode"></i>
            </a>` : ''}
        </div>
    </div>`;
}

/* ===== بناء Popup الخط ===== */
function buildRoutePopup(route) {
    const statusColors = {
        active: 'success', inactive: 'secondary',
        suspended: 'warning', maintenance: 'info'
    };
    const statusLabels = {
        active: 'نشط', inactive: 'متوقف',
        suspended: 'معلق', maintenance: 'صيانة'
    };

    return `
    <div style="font-family:Cairo,Arial;direction:rtl;min-width:220px">
        <div class="fw-bold fs-6 mb-1">
            <span style="background:${route.color_hex};color:${route.text_color_hex};
                         padding:3px 10px;border-radius:8px;font-size:1.1rem">
                ${route.code}
            </span>
            <span class="ms-2">${escHtml(route.name_ar)}</span>
        </div>
        <div class="text-muted small mb-2">
            <span class="badge bg-${statusColors[route.status] || 'secondary'}">
                ${statusLabels[route.status] || route.status}
            </span>
            ${route.type ? `<span class="ms-1">· ${route.type}</span>` : ''}
        </div>
        ${route.frequency_minutes ? `
        <div class="small mb-1">
            <i class="fas fa-clock me-1 text-muted"></i>
            كل ${route.frequency_minutes} دقيقة
        </div>` : ''}
        <a href="${BASE_URL}/routes/${route.id}" class="btn btn-sm btn-primary w-100 mt-1">
            <i class="fas fa-info-circle me-1"></i>تفاصيل الخط
        </a>
    </div>`;
}

/* ===== تصفية المحطات والخطوط ===== */
function filterByZone(zone) {
    stationsLayer.clearLayers();
    const filtered = zone ? allStations.filter(s => s.zone === zone) : allStations;
    addStationsToLayer(filtered);
}

function filterByRouteCode(code) {
    routesLayer.clearLayers();
    const filtered = code ? allRoutes.filter(r => r.code === code) : allRoutes;

    // رسم الخطوط المصفاة دون الكتابة فوق allRoutes
    filtered.forEach(route => {
        if (!route.path_json) return;
        try {
            const coords = JSON.parse(route.path_json);
            if (!coords.length) return;

            const polyline = L.polyline(coords, {
                color: route.color_hex || '#1565C0',
                weight: 4, opacity: 0.8, smoothFactor: 1,
                dashArray: route.status === 'suspended' ? '10, 5' : null,
            });
            polyline.bindPopup(buildRoutePopup(route), { maxWidth: 260 });
            polyline.bindTooltip(`<strong>${route.code}</strong> ${route.name_ar}`, {
                sticky: true, direction: 'top'
            });
            routesLayer.addLayer(polyline);

            if (route.stations) {
                route.stations.forEach(st => {
                    if (!st.latitude) return;
                    const dot = L.circleMarker([st.latitude, st.longitude], {
                        radius: st.is_major_stop ? 7 : 4,
                        fillColor: route.color_hex || '#1565C0',
                        color: '#fff', weight: 2, fillOpacity: 1,
                    });
                    dot.bindTooltip(st.name_ar, { direction: 'top', sticky: true });
                    routesLayer.addLayer(dot);
                });
            }
        } catch(e) {
            console.warn('خطأ في مسار الخط', route.code, e);
        }
    });

    if (filtered.length > 0 && code) {
        const route = filtered[0];
        if (route.stations?.length >= 2) {
            const coords = route.stations.map(s => [s.latitude, s.longitude]).filter(c => c[0]);
            if (coords.length) {
                map.fitBounds(L.latLngBounds(coords), { padding: [50, 50] });
            }
        }
    }
}

function addStationsToLayer(stations) {
    stations.forEach(station => {
        if (!station.latitude) return;
        const icon = L.divIcon({
            className: '',
            html: `<div class="map-station-marker">●</div>`,
            iconSize: [18, 18], iconAnchor: [9, 9],
        });
        const m = L.marker([station.latitude, station.longitude], { icon });
        m.bindPopup(buildStationPopup(station));
        stationsLayer.addLayer(m);
    });
}

/* ===== خريطة حرارية (محاكاة بسيطة بدون مكتبة) ===== */
function addHeatmapCircles(data) {
    const heatGroup = L.layerGroup().addTo(map);

    data.forEach(point => {
        const intensity = Math.min(point.avg_congestion || 1, 4);
        const colors    = ['#00C853', '#FFD600', '#FF6D00', '#D50000'];
        const radii     = [10, 20, 30, 40];
        const color     = colors[Math.floor(intensity) - 1] || colors[0];
        const radius    = radii[Math.floor(intensity) - 1] || 15;

        L.circle([point.latitude, point.longitude], {
            radius: radius * 10,
            fillColor: color,
            fillOpacity: 0.4,
            stroke: false,
        }).addTo(heatGroup);
    });

    return heatGroup;
}

/* ===== تنظيف HTML ===== */
function escHtml(str) {
    return String(str || '')
        .replace(/&/g, '&amp;').replace(/</g, '&lt;')
        .replace(/>/g, '&gt;').replace(/"/g, '&quot;');
}

/* ===== Map Styles ===== */
const mapStyle = document.createElement('style');
mapStyle.textContent = `
    .map-station-marker {
        width: 16px; height: 16px; border-radius: 50%;
        background: #1565C0; border: 3px solid #fff;
        box-shadow: 0 2px 6px rgba(0,0,0,0.3);
        display: flex; align-items: center; justify-content: center;
        cursor: pointer; transition: transform 0.2s;
        font-size: 0; color: transparent;
    }
    .map-station-marker.hub {
        background: #7B1FA2; width: 20px; height: 20px;
        border-width: 3px;
    }
    .map-station-marker.terminal { background: #C62828; }
    .map-station-marker:hover { transform: scale(1.3); }

    .map-vehicle-marker {
        width: 28px; height: 28px; border-radius: 50%;
        background: #fff; border: 2px solid #E65100;
        display: flex; align-items: center; justify-content: center;
        font-size: 14px; box-shadow: 0 2px 8px rgba(0,0,0,0.2);
        cursor: pointer;
    }
`;
document.head.appendChild(mapStyle);
