<?php $pageTitle = 'الخريطة التفاعلية'; ?>

<!-- Map Page - Full screen style -->
<div class="map-page-wrapper">
    <!-- Controls Panel -->
    <div class="map-controls-panel" id="mapPanel">
        <div class="map-panel-header d-flex align-items-center justify-content-between">
            <h6 class="mb-0 fw-bold"><i class="fas fa-layer-group me-2"></i>الطبقات والتصفية</h6>
            <button class="btn btn-sm btn-outline-secondary d-md-none" id="closePanelBtn">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <!-- Layers Toggle -->
        <div class="map-panel-section">
            <div class="small fw-bold text-muted mb-2">الطبقات</div>
            <div class="form-check form-switch mb-1">
                <input class="form-check-input" type="checkbox" id="showStations" checked>
                <label class="form-check-label small" for="showStations">
                    <i class="fas fa-map-marker-alt text-primary me-1"></i>المحطات
                </label>
            </div>
            <div class="form-check form-switch mb-1">
                <input class="form-check-input" type="checkbox" id="showRoutes" checked>
                <label class="form-check-label small" for="showRoutes">
                    <i class="fas fa-route text-success me-1"></i>مسارات الخطوط
                </label>
            </div>
            <div class="form-check form-switch mb-1">
                <input class="form-check-input" type="checkbox" id="showVehicles" checked>
                <label class="form-check-label small" for="showVehicles">
                    <i class="fas fa-bus text-warning me-1"></i>المركبات
                </label>
            </div>
            <div class="form-check form-switch mb-1">
                <input class="form-check-input" type="checkbox" id="showHeatmap">
                <label class="form-check-label small" for="showHeatmap">
                    <i class="fas fa-fire text-danger me-1"></i>خريطة الازدحام
                </label>
            </div>
        </div>

        <!-- Filter by Route -->
        <div class="map-panel-section">
            <div class="small fw-bold text-muted mb-2">تصفية حسب الخط</div>
            <select id="routeFilter" class="form-select form-select-sm">
                <option value="">كل الخطوط</option>
                <?php foreach ($routes as $route): ?>
                <option value="<?= htmlspecialchars($route['code']) ?>"
                        data-color="<?= htmlspecialchars($route['color_hex'] ?? '#1565C0') ?>">
                    <?= htmlspecialchars($route['code']) ?> — <?= htmlspecialchars($route['name_ar']) ?>
                </option>
                <?php endforeach; ?>
            </select>
        </div>

        <!-- Zone Filter -->
        <div class="map-panel-section">
            <div class="small fw-bold text-muted mb-2">المنطقة</div>
            <select id="zoneFilter" class="form-select form-select-sm">
                <option value="">كل المناطق</option>
                <?php foreach ($zones as $zone): ?>
                <option value="<?= htmlspecialchars($zone) ?>"><?= htmlspecialchars($zone) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <!-- Active Routes Summary -->
        <div class="map-panel-section">
            <div class="small fw-bold text-muted mb-2">الخطوط النشطة</div>
            <div class="routes-legend">
                <?php foreach (array_slice($routes, 0, 10) as $route): ?>
                <?php if ($route['status'] === 'active'): ?>
                <div class="route-legend-item">
                    <span class="route-legend-dot" style="background:<?= htmlspecialchars($route['color_hex'] ?? '#1565C0') ?>"></span>
                    <span class="route-legend-code"><?= htmlspecialchars($route['code']) ?></span>
                    <span class="route-legend-name"><?= htmlspecialchars($route['name_ar']) ?></span>
                </div>
                <?php endif; ?>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Map Stats -->
        <div class="map-panel-section border-top pt-2 mt-1">
            <div class="d-flex justify-content-between">
                <small class="text-muted"><i class="fas fa-map-marker-alt me-1"></i>المحطات</small>
                <small class="fw-bold"><?= count($stations) ?></small>
            </div>
            <div class="d-flex justify-content-between mt-1">
                <small class="text-muted"><i class="fas fa-route me-1"></i>الخطوط</small>
                <small class="fw-bold"><?= count($routes) ?></small>
            </div>
            <div class="d-flex justify-content-between mt-1">
                <small class="text-muted"><i class="fas fa-bus me-1"></i>المركبات</small>
                <small class="fw-bold"><?= count($vehicles) ?></small>
            </div>
        </div>
    </div>

    <!-- Map Container -->
    <div id="mainMap"></div>

    <!-- Mobile Toggle -->
    <button class="map-panel-toggle d-md-none" id="openPanelBtn">
        <i class="fas fa-layer-group"></i>
    </button>

    <!-- Recenter button -->
    <button class="map-recenter-btn" id="recenterBtn" title="إعادة التمركز">
        <i class="fas fa-crosshairs"></i>
    </button>
</div>

<style>
.map-page-wrapper {
    position: relative;
    height: calc(100vh - 65px);
    overflow: hidden;
}
#mainMap {
    width: 100%; height: 100%;
    z-index: 1;
}
.map-controls-panel {
    position: absolute; top: 1rem; right: 1rem; z-index: 500;
    background: #fff; border-radius: 12px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.15);
    width: 250px; max-height: calc(100vh - 120px);
    overflow-y: auto; scrollbar-width: thin;
}
.map-panel-header {
    padding: 0.85rem 1rem; border-bottom: 1px solid #eee;
    font-size: 0.875rem; background: #f8fafc; border-radius: 12px 12px 0 0;
    position: sticky; top: 0; z-index: 1;
}
.map-panel-section { padding: 0.75rem 1rem; border-bottom: 1px solid #f0f4f8; }
.map-panel-section:last-child { border-bottom: none; }
.routes-legend { max-height: 150px; overflow-y: auto; }
.route-legend-item {
    display: flex; align-items: center; gap: 0.5rem;
    padding: 0.2rem 0; font-size: 0.75rem;
}
.route-legend-dot {
    width: 12px; height: 12px; border-radius: 50%; flex-shrink: 0;
}
.route-legend-code { font-weight: 700; min-width: 30px; }
.route-legend-name { color: #555; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; flex: 1; }
.map-panel-toggle {
    position: absolute; bottom: 1.5rem; right: 1rem; z-index: 500;
    background: #1565C0; color: #fff; border: none;
    width: 50px; height: 50px; border-radius: 50%;
    font-size: 1.1rem; box-shadow: 0 4px 12px rgba(0,0,0,0.3);
    cursor: pointer;
}
.map-recenter-btn {
    position: absolute; bottom: 1.5rem; left: 1rem; z-index: 500;
    background: #fff; border: 1px solid #ddd;
    width: 40px; height: 40px; border-radius: 8px;
    font-size: 1rem; color: #555; cursor: pointer;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}
.map-recenter-btn:hover { background: #f0f4f8; }
@media (max-width: 768px) {
    .map-controls-panel { right: -270px; transition: right 0.3s ease; width: 260px; }
    .map-controls-panel.open { right: 0; }
}
</style>

<script src="<?= BASE_URL ?>/assets/js/map.js"></script>

<script>
const BASE_URL  = '<?= BASE_URL ?>';
const MAP_LAT   = <?= MAP_CENTER_LAT ?>;
const MAP_LNG   = <?= MAP_CENTER_LNG ?>;
const MAP_ZOOM  = <?= MAP_DEFAULT_ZOOM ?>;

const stationsData = <?= json_encode($stations) ?>;
const routesData   = <?= json_encode($routes) ?>;
const vehiclesData = <?= json_encode($vehicles) ?>;
const heatmapData  = <?= json_encode($heatmap ?? []) ?>;

document.addEventListener('DOMContentLoaded', function() {
    initMap('mainMap', MAP_LAT, MAP_LNG, MAP_ZOOM);
    addStations(stationsData);
    addRoutes(routesData);
    addVehicles(vehiclesData);

    // Check URL params
    const urlParams = new URLSearchParams(window.location.search);
    const routeCode   = urlParams.get('route');
    const stationId   = urlParams.get('station');

    if (routeCode) {
        document.getElementById('routeFilter').value = routeCode;
        filterByRouteCode(routeCode);
    }
    if (stationId) {
        const st = stationsData.find(s => s.id == stationId);
        if (st && st.latitude) {
            map.setView([st.latitude, st.longitude], 16);
        }
    }

    // Layer toggles
    document.getElementById('showStations').addEventListener('change', function() {
        if (this.checked) { stationsLayer.addTo(map); } else { map.removeLayer(stationsLayer); }
    });
    document.getElementById('showRoutes').addEventListener('change', function() {
        if (this.checked) { routesLayer.addTo(map); } else { map.removeLayer(routesLayer); }
    });
    document.getElementById('showVehicles').addEventListener('change', function() {
        if (this.checked) { vehiclesLayer.addTo(map); } else { map.removeLayer(vehiclesLayer); }
    });
    document.getElementById('showHeatmap').addEventListener('change', function() {
        if (this.checked) {
            window._heatLayer = addHeatmapCircles(heatmapData);
        } else if (window._heatLayer) {
            map.removeLayer(window._heatLayer);
        }
    });

    // Route filter
    document.getElementById('routeFilter').addEventListener('change', function() {
        filterByRouteCode(this.value);
    });

    // Zone filter
    document.getElementById('zoneFilter').addEventListener('change', function() {
        filterByZone(this.value);
    });

    // Recenter
    document.getElementById('recenterBtn').addEventListener('click', function() {
        map.setView([MAP_LAT, MAP_LNG], MAP_ZOOM);
    });

    // Mobile panel toggle
    const panel = document.getElementById('mapPanel');
    document.getElementById('openPanelBtn')?.addEventListener('click', () => panel.classList.add('open'));
    document.getElementById('closePanelBtn')?.addEventListener('click', () => panel.classList.remove('open'));

    // Auto-refresh vehicles every 30s
    setInterval(async () => {
        try {
            const res = await fetch(`${BASE_URL}/api/vehicles`);
            const data = await res.json();
            if (data.success) {
                vehiclesLayer.clearLayers();
                addVehicles(data.vehicles);
            }
        } catch(e) {}
    }, 30000);
});
</script>
