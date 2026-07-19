<?php
namespace App\Models;

use App\Core\Model;

class Feedback extends Model
{
    protected string $table = 'feedback';

    public function allWithDetails(): array
    {
        return $this->filtered(null);
    }

    public function filtered(?string $status): array
    {
        $where  = $status ? "WHERE f.status = :status" : '';
        $params = $status ? ['status' => $status] : [];
        return $this->db->fetchAll("
            SELECT f.*, u.full_name as user_name,
                   r.code as route_code, r.name_ar as route_name,
                   s.name_ar as station_name
            FROM feedback f
            LEFT JOIN users u ON f.user_id = u.id
            LEFT JOIN routes r ON f.route_id = r.id
            LEFT JOIN stations s ON f.station_id = s.id
            {$where}
            ORDER BY f.created_at DESC
        ", $params);
    }

    public function approved(): array
    {
        return $this->db->fetchAll("
            SELECT f.*, u.full_name as user_name,
                   r.code as route_code, r.name_ar as route_name,
                   s.name_ar as station_name
            FROM feedback f
            LEFT JOIN users u ON f.user_id = u.id
            LEFT JOIN routes r ON f.route_id = r.id
            LEFT JOIN stations s ON f.station_id = s.id
            WHERE f.status = 'approved'
            ORDER BY f.created_at DESC
            LIMIT 50
        ");
    }

    public function forRoute(int $routeId): array
    {
        return $this->db->fetchAll("
            SELECT f.*, u.full_name as user_name
            FROM feedback f
            LEFT JOIN users u ON f.user_id = u.id
            WHERE f.route_id = :rid AND f.status = 'approved'
            ORDER BY f.created_at DESC
        ", ['rid' => $routeId]);
    }

    public function avgRatingForRoute(int $routeId): float
    {
        $row = $this->db->fetchOne(
            "SELECT ROUND(AVG(rating_overall), 2) as avg FROM feedback WHERE route_id = :id AND status = 'approved'",
            ['id' => $routeId]
        );
        return (float) ($row['avg'] ?? 0);
    }

    public function pending(): array
    {
        return $this->where('status', 'pending', 'created_at');
    }
}
