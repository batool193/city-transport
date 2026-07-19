<?php
namespace App\Models;

use App\Core\Model;
use App\Core\Auth;

class User extends Model
{
    protected string $table = 'users';

    public function findByEmail(string $email): ?array
    {
        return $this->db->fetchOne(
            "SELECT u.*, r.name as role_name FROM users u JOIN roles r ON u.role_id = r.id WHERE u.email = :email",
            ['email' => $email]
        );
    }

    public function allWithRole(): array
    {
        return $this->db->fetchAll("
            SELECT u.*, r.name_ar as role_name_ar
            FROM users u JOIN roles r ON u.role_id = r.id
            ORDER BY u.created_at DESC
        ");
    }

    public function register(array $data): int
    {
        return $this->create([
            'full_name'     => $data['full_name'],
            'email'         => $data['email'],
            'phone'         => $data['phone'] ?? null,
            'password_hash' => Auth::hashPassword($data['password']),
            'role_id'       => 3,
            'preferred_lang'=> $data['lang'] ?? 'ar',
        ]);
    }

    public function countByRole(): array
    {
        return $this->db->fetchAll("
            SELECT r.name_ar, COUNT(u.id) as count
            FROM users u JOIN roles r ON u.role_id = r.id
            GROUP BY u.role_id
        ");
    }

    public function createResetToken(string $email): string
    {
        $token = Auth::generateResetToken();
        $this->db->insert('password_resets', [
            'email'      => $email,
            'token'      => $token,
            'expires_at' => date('Y-m-d H:i:s', time() + 3600),
        ]);
        return $token;
    }

    public function findByResetToken(string $token): ?array
    {
        return $this->db->fetchOne("
            SELECT * FROM password_resets
            WHERE token = :token AND used = 0 AND expires_at > NOW()
        ", ['token' => $token]);
    }
}
