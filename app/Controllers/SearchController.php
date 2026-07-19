<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Route;
use App\Models\Station;

class SearchController extends Controller
{
    public function index(array $params = []): void
    {
        $this->view('pages.search', ['title' => $this->t('search.title'), 'results' => null, 'query' => '']);
    }

    public function search(array $params = []): void
    {
        $query      = $this->sanitize($this->input('q', ''));
        $type       = $this->input('type', 'all');
        $status     = $this->input('status', '');
        $routeType  = $this->input('route_type', '');
        $stationId  = (int) $this->input('station_id', 0);
        $time       = $this->input('time', '');

        $routes   = [];
        $stations = [];

        if ($type === 'all' || $type === 'routes') {
            $filters = [
                'code'       => $query,
                'name'       => $query,
                'status'     => $status,
                'type'       => $routeType,
                'station_id' => $stationId ?: null,
            ];
            $routes = (new Route())->search($filters);
        }

        if ($type === 'all' || $type === 'stations') {
            $stations = (new Station())->search($query, $this->getLang());
        }

        // جلب الجداول إذا طُلب وقت محدد
        $schedules = [];
        if ($time && $stationId) {
            $schedules = $this->db->fetchAll("
                SELECT r.code, r.name_ar, r.color_hex, s.departure_time
                FROM schedules s
                JOIN routes r ON s.route_id = r.id
                JOIN route_stations rs ON rs.route_id = r.id AND rs.station_id = :sid
                WHERE s.departure_time >= :time AND s.is_active = 1
                ORDER BY s.departure_time
                LIMIT 20
            ", ['sid' => $stationId, 'time' => $time . ':00']);
        }

        $this->view('pages.search', [
            'title'     => $this->t('search.results'),
            'query'     => $query,
            'type'      => $type,
            'routes'    => $routes,
            'stations'  => $stations,
            'schedules' => $schedules,
            'status'    => $status,
            'routeType' => $routeType,
            'stationId' => $stationId,
            'time'      => $time,
        ]);
    }
}
