<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Route;
use App\Models\Station;
use App\Models\Vehicle;

class MapController extends Controller
{
    public function index(array $params = []): void
    {
        $routeModel   = new Route();
        $stationModel = new Station();
        $vehicleModel = new Vehicle();

        $routes   = $routeModel->forMap();
        $stations = $stationModel->forMap();
        $vehicles = $vehicleModel->forMap();

        // استخراج المناطق الفريدة من المحطات
        $zones = array_values(array_unique(array_filter(
            array_column($stations, 'zone')
        )));
        sort($zones);

        $this->view('pages.map', [
            'title'    => $this->t('map.title'),
            'routes'   => $routes,
            'stations' => $stations,
            'vehicles' => $vehicles,
            'zones'    => $zones,
            'heatmap'  => [],
            'mapLat'   => MAP_CENTER_LAT,
            'mapLng'   => MAP_CENTER_LNG,
            'mapZoom'  => MAP_DEFAULT_ZOOM,
        ]);
    }
}
