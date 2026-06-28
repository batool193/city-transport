<?php
namespace App\Models;

use App\Core\Model;

class Setting extends Model
{
    protected string $table = 'settings';
    private static array $cache = [];

    public function get(string $key, mixed $default = null): mixed
    {
        if (isset(self::$cache[$key])) {
            return self::$cache[$key];
        }

        $row = $this->db->fetchOne("SELECT value, type FROM settings WHERE `key` = :key", ['key' => $key]);
        if (!$row) return $default;

        $value = $this->cast($row['value'], $row['type']);
        self::$cache[$key] = $value;
        return $value;
    }

    public function set(string $key, mixed $value, ?int $userId = null): void
    {
        $existing = $this->findBy('key', $key);
        if ($existing) {
            $this->db->update('settings', [
                'value'      => (string) $value,
                'updated_by' => $userId,
            ], '`key` = :k', ['k' => $key]);
        } else {
            $this->db->insert('settings', ['key' => $key, 'value' => (string) $value]);
        }
        self::$cache[$key] = $value;
    }

    public function allGrouped(): array
    {
        $rows = $this->db->fetchAll("SELECT * FROM settings ORDER BY `group`, `key`");
        $grouped = [];
        foreach ($rows as $row) {
            $grouped[$row['group']][] = $row;
        }
        return $grouped;
    }

    private function cast(string $value, string $type): mixed
    {
        return match($type) {
            'number'  => (float) $value,
            'boolean' => (bool)(int) $value,
            'json'    => json_decode($value, true),
            default   => $value,
        };
    }
}
