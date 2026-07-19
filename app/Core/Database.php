<?php
namespace App\Core;

use PDO;
use PDOException;

/**
 * كلاس الاتصال بقاعدة البيانات (Singleton Pattern)
 * Database Connection Class
 */
class Database
{
    private static ?Database $instance = null;
    private PDO $connection;

    private function __construct()
    {
        try {
            $dsn = sprintf(
                'mysql:host=%s;dbname=%s;charset=%s',
                DB_HOST,
                DB_NAME,
                DB_CHARSET
            );

            $this->connection = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
                PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci",
            ]);
        } catch (PDOException $e) {
            if (APP_ENV === 'development') {
                die('خطأ في الاتصال بقاعدة البيانات: ' . $e->getMessage());
            } else {
                die('خطأ في الاتصال بالنظام. يرجى المحاولة لاحقاً.');
            }
        }
    }

    /**
     * الحصول على نسخة واحدة من الاتصال
     */
    public static function getInstance(): self
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * الحصول على كائن PDO
     */
    public function getConnection(): PDO
    {
        return $this->connection;
    }

    /**
     * تنفيذ استعلام مع بارامترات
     */
    public function query(string $sql, array $params = []): \PDOStatement
    {
        $stmt = $this->connection->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }

    /**
     * جلب صف واحد
     */
    public function fetchOne(string $sql, array $params = []): ?array
    {
        $stmt = $this->query($sql, $params);
        $result = $stmt->fetch();
        return $result === false ? null : $result;
    }

    /**
     * جلب جميع الصفوف
     */
    public function fetchAll(string $sql, array $params = []): array
    {
        return $this->query($sql, $params)->fetchAll();
    }

    /**
     * إدراج سجل جديد
     */
    public function insert(string $table, array $data): int
    {
        $columns = implode(', ', array_keys($data));
        $placeholders = ':' . implode(', :', array_keys($data));
        $sql = "INSERT INTO `{$table}` ({$columns}) VALUES ({$placeholders})";
        $this->query($sql, $data);
        return (int) $this->connection->lastInsertId();
    }

    /**
     * تحديث سجل
     */
    public function update(string $table, array $data, string $where, array $whereParams = []): int
    {
        $setParts = array_map(fn($col) => "`{$col}` = :{$col}", array_keys($data));
        $set = implode(', ', $setParts);
        $sql = "UPDATE `{$table}` SET {$set} WHERE {$where}";
        $stmt = $this->query($sql, array_merge($data, $whereParams));
        return $stmt->rowCount();
    }

    /**
     * حذف سجل
     */
    public function delete(string $table, string $where, array $params = []): int
    {
        $sql = "DELETE FROM `{$table}` WHERE {$where}";
        $stmt = $this->query($sql, $params);
        return $stmt->rowCount();
    }

    /**
     * عد الصفوف
     */
    public function count(string $sql, array $params = []): int
    {
        $stmt = $this->query($sql, $params);
        return (int) $stmt->fetchColumn();
    }

    /**
     * بدء معاملة (Transaction)
     */
    public function beginTransaction(): void
    {
        $this->connection->beginTransaction();
    }

    /**
     * تأكيد المعاملة
     */
    public function commit(): void
    {
        $this->connection->commit();
    }

    /**
     * إلغاء المعاملة
     */
    public function rollback(): void
    {
        $this->connection->rollBack();
    }

    /**
     * الحصول على آخر ID مدرج
     */
    public function lastInsertId(): int
    {
        return (int) $this->connection->lastInsertId();
    }

    // منع النسخ والاستنساخ
    private function __clone() {}
    public function __wakeup() {}
}
