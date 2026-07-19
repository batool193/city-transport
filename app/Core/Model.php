<?php
namespace App\Core;

/**
 * الكلاس الأساسي للـ Models
 */
abstract class Model
{
    protected Database $db;
    protected string $table = '';
    protected string $primaryKey = 'id';

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    /**
     * جلب جميع السجلات
     */
    public function all(string $orderBy = 'id', string $direction = 'ASC'): array
    {
        return $this->db->fetchAll(
            "SELECT * FROM `{$this->table}` ORDER BY `{$orderBy}` {$direction}"
        );
    }

    /**
     * جلب سجل بالمعرف
     */
    public function find(int $id): ?array
    {
        return $this->db->fetchOne(
            "SELECT * FROM `{$this->table}` WHERE `{$this->primaryKey}` = :id LIMIT 1",
            ['id' => $id]
        );
    }

    /**
     * جلب سجل بشرط
     */
    public function findBy(string $column, mixed $value): ?array
    {
        return $this->db->fetchOne(
            "SELECT * FROM `{$this->table}` WHERE `{$column}` = :val LIMIT 1",
            ['val' => $value]
        );
    }

    /**
     * جلب جميع السجلات بشرط
     */
    public function where(string $column, mixed $value, string $orderBy = 'id'): array
    {
        return $this->db->fetchAll(
            "SELECT * FROM `{$this->table}` WHERE `{$column}` = :val ORDER BY `{$orderBy}`",
            ['val' => $value]
        );
    }

    /**
     * إنشاء سجل جديد
     */
    public function create(array $data): int
    {
        return $this->db->insert($this->table, $data);
    }

    /**
     * تحديث سجل
     */
    public function update(int $id, array $data): int
    {
        return $this->db->update(
            $this->table,
            $data,
            "`{$this->primaryKey}` = :pk_id",
            ['pk_id' => $id]
        );
    }

    /**
     * حذف سجل
     */
    public function delete(int $id): int
    {
        return $this->db->delete(
            $this->table,
            "`{$this->primaryKey}` = :id",
            ['id' => $id]
        );
    }

    /**
     * عد الكل
     */
    public function count(): int
    {
        return $this->db->count("SELECT COUNT(*) FROM `{$this->table}`");
    }

    /**
     * عد بشرط
     */
    public function countWhere(string $column, mixed $value): int
    {
        return $this->db->count(
            "SELECT COUNT(*) FROM `{$this->table}` WHERE `{$column}` = :val",
            ['val' => $value]
        );
    }

    /**
     * Pagination
     */
    public function paginate(int $page = 1, int $perPage = 20, string $sql = '', array $params = []): array
    {
        $offset = ($page - 1) * $perPage;

        if (empty($sql)) {
            $sql = "SELECT * FROM `{$this->table}`";
        }

        // عد الكل
        $countSql = preg_replace('/SELECT .+ FROM/i', 'SELECT COUNT(*) FROM', $sql);
        $countSql = preg_replace('/ORDER BY .+$/i', '', $countSql);
        $total = $this->db->count($countSql, $params);

        // جلب الصفحة
        $items = $this->db->fetchAll($sql . " LIMIT {$perPage} OFFSET {$offset}", $params);

        return [
            'items'      => $items,
            'total'      => $total,
            'page'       => $page,
            'per_page'   => $perPage,
            'last_page'  => (int) ceil($total / $perPage),
            'has_prev'   => $page > 1,
            'has_next'   => $page < (int) ceil($total / $perPage),
        ];
    }
}
