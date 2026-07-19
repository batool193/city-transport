<?php
namespace App\Models;

use App\Core\Model;

class IssueReport extends Model
{
    protected string $table = 'issue_reports';

    public function findWithDetails(int $id): ?array
    {
        return $this->db->fetchOne("
            SELECT ir.*, u.full_name as reporter_name, u.phone as reporter_phone,
                   r.code as route_code, r.name_ar as route_name,
                   s.name_ar as station_name,
                   v.vehicle_code, v.plate_number,
                   ru.full_name as resolver_name
            FROM issue_reports ir
            LEFT JOIN users u  ON ir.user_id     = u.id
            LEFT JOIN routes r ON ir.route_id    = r.id
            LEFT JOIN stations s ON ir.station_id = s.id
            LEFT JOIN vehicles v ON ir.vehicle_id = v.id
            LEFT JOIN users ru ON ir.resolved_by  = ru.id
            WHERE ir.id = :id
        ", ['id' => $id]);
    }

    public function allWithDetails(): array
    {
        return $this->db->fetchAll("
            SELECT ir.*, u.full_name as reporter_name,
                   r.code as route_code, r.name_ar as route_name,
                   s.name_ar as station_name,
                   v.vehicle_code, v.plate_number,
                   ru.full_name as resolver_name
            FROM issue_reports ir
            LEFT JOIN users u ON ir.user_id = u.id
            LEFT JOIN routes r ON ir.route_id = r.id
            LEFT JOIN stations s ON ir.station_id = s.id
            LEFT JOIN vehicles v ON ir.vehicle_id = v.id
            LEFT JOIN users ru ON ir.resolved_by = ru.id
            ORDER BY
                FIELD(ir.priority, 'critical','high','medium','low'),
                FIELD(ir.status, 'new','under_review','resolved','rejected'),
                ir.created_at DESC
        ");
    }

    public function filtered(?string $status, ?string $type): array
    {
        $where  = [];
        $params = [];
        if ($status) { $where[] = 'ir.status = :status'; $params['status'] = $status; }
        if ($type)   { $where[] = 'ir.type = :type';     $params['type']   = $type;   }
        $sql = "
            SELECT ir.*, u.full_name as reporter_name,
                   r.code as route_code, r.name_ar as route_name,
                   s.name_ar as station_name,
                   v.vehicle_code, v.plate_number,
                   ru.full_name as resolver_name
            FROM issue_reports ir
            LEFT JOIN users u ON ir.user_id = u.id
            LEFT JOIN routes r ON ir.route_id = r.id
            LEFT JOIN stations s ON ir.station_id = s.id
            LEFT JOIN vehicles v ON ir.vehicle_id = v.id
            LEFT JOIN users ru ON ir.resolved_by = ru.id
            " . ($where ? 'WHERE ' . implode(' AND ', $where) : '') . "
            ORDER BY
                FIELD(ir.priority, 'critical','high','medium','low'),
                FIELD(ir.status, 'new','under_review','resolved','rejected'),
                ir.created_at DESC
        ";
        return $this->db->fetchAll($sql, $params);
    }

    public function byStatus(string $status): array
    {
        return $this->db->fetchAll("
            SELECT ir.*, u.full_name as reporter_name,
                   r.code as route_code, s.name_ar as station_name
            FROM issue_reports ir
            LEFT JOIN users u ON ir.user_id = u.id
            LEFT JOIN routes r ON ir.route_id = r.id
            LEFT JOIN stations s ON ir.station_id = s.id
            WHERE ir.status = :status
            ORDER BY ir.created_at DESC
        ", ['status' => $status]);
    }

    public function countByStatus(): array
    {
        return $this->db->fetchAll("
            SELECT status, COUNT(*) as count FROM issue_reports GROUP BY status
        ");
    }

    public function countByType(): array
    {
        return $this->db->fetchAll("
            SELECT type, COUNT(*) as count FROM issue_reports GROUP BY type ORDER BY count DESC
        ");
    }
}
