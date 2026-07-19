<?php
namespace App\Models;

use App\Core\Model;

class ServiceAlert extends Model
{
    protected string $table = 'service_alerts';

    public function active(): array
    {
        return $this->db->fetchAll("
            SELECT sa.*, r.code as route_code, r.name_ar as route_name,
                   s.name_ar as station_name
            FROM service_alerts sa
            LEFT JOIN routes r ON sa.route_id = r.id
            LEFT JOIN stations s ON sa.station_id = s.id
            WHERE sa.is_active = 1
            AND (sa.ends_at IS NULL OR sa.ends_at > NOW())
            ORDER BY FIELD(sa.severity,'critical','high','medium','low'), sa.created_at DESC
        ");
    }

    public function activeForRoute(int $routeId): array
    {
        return $this->db->fetchAll("
            SELECT * FROM service_alerts
            WHERE is_active = 1
            AND (route_id = :rid OR route_id IS NULL)
            AND (ends_at IS NULL OR ends_at > NOW())
            ORDER BY created_at DESC
        ", ['rid' => $routeId]);
    }

    public function allWithDetails(): array
    {
        return $this->db->fetchAll("
            SELECT sa.*,
                   r.code as route_code, u.full_name as creator_name,
                   CASE
                       WHEN sa.ends_at IS NOT NULL AND sa.ends_at < NOW() THEN 'expired'
                       WHEN sa.is_active = 0 THEN 'resolved'
                       ELSE 'active'
                   END as status
            FROM service_alerts sa
            LEFT JOIN routes r ON sa.route_id = r.id
            LEFT JOIN users u ON sa.created_by = u.id
            ORDER BY sa.created_at DESC
        ");
    }
}
