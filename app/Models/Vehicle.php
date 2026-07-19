<?php
namespace App\Models;

use App\Core\Model;

/**
 * نموذج المركبات
 */
class Vehicle extends Model
{
    protected string $table = 'vehicles';

    public function allWithRoute(): array
    {
        return $this->db->fetchAll("
            SELECT v.*, r.code as route_code, r.name_ar as route_name,
                   r.color_hex, r.text_color_hex
            FROM vehicles v
            LEFT JOIN routes r ON v.assigned_route_id = r.id
            ORDER BY v.vehicle_code
        ");
    }

    public function findWithDetails(int $id): ?array
    {
        return $this->db->fetchOne("
            SELECT v.*, r.code as route_code, r.name_ar as route_name,
                   r.color_hex, r.status as route_status
            FROM vehicles v
            LEFT JOIN routes r ON v.assigned_route_id = r.id
            WHERE v.id = :id
        ", ['id' => $id]);
    }

    public function getActiveOnRoute(int $routeId): array
    {
        return $this->db->fetchAll("
            SELECT * FROM vehicles
            WHERE assigned_route_id = :rid AND current_status = 'active'
            ORDER BY vehicle_code
        ", ['rid' => $routeId]);
    }

    public function updateLocation(int $id, float $lat, float $lng, float $speed = 0): void
    {
        $this->update($id, [
            'gps_lat'         => $lat,
            'gps_lng'         => $lng,
            'speed_kmh'       => $speed,
            'last_gps_update' => date('Y-m-d H:i:s'),
        ]);

        // تسجيل في سجل التتبع
        $this->db->insert('vehicle_tracking', [
            'vehicle_id'   => $id,
            'latitude'     => $lat,
            'longitude'    => $lng,
            'speed_kmh'    => $speed,
            'recorded_at'  => date('Y-m-d H:i:s'),
        ]);
    }

    public function countByStatus(): array
    {
        return $this->db->fetchAll("
            SELECT current_status, COUNT(*) as count
            FROM vehicles GROUP BY current_status
        ");
    }

    public function forMap(): array
    {
        return $this->db->fetchAll("
            SELECT v.id, v.vehicle_code, v.plate_number, v.type,
                   v.current_status, v.congestion_level,
                   v.gps_lat, v.gps_lng, v.heading, v.speed_kmh,
                   r.code as route_code, r.color_hex
            FROM vehicles v
            LEFT JOIN routes r ON v.assigned_route_id = r.id
            WHERE v.gps_lat IS NOT NULL AND v.gps_lng IS NOT NULL
            AND v.current_status = 'active'
        ");
    }
}
