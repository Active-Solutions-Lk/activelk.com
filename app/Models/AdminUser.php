<?php
declare(strict_types=1);

namespace App\Models;

class AdminUser extends Model {
    protected static string $table = 'admin_users';

    public static function findByUsername(string $username): ?array {
        try {
            $db = static::getDb();
            $stmt = $db->prepare("SELECT * FROM admin_users WHERE username = :u AND is_active = 1 LIMIT 1");
            $stmt->execute(['u' => $username]);
            $row = $stmt->fetch();
            return $row ?: null;
        } catch (\Throwable $e) {
            // Static fallback for offline demo / DB unmigrated state
            if ($username === 'admin') {
                return [
                    'id' => 1,
                    'username' => 'admin',
                    'email' => 'admin@activelk.com',
                    'full_name' => 'System Administrator',
                    'role' => 'super_admin',
                    // Admin@Active2026
                    'password_hash' => '$2y$10$LGOzQqfZGx2lf.wqTfZ7puHRO/YI7uR/8Ggu48JZVV4xz/vpdouIy'
                ];
            }
            return null;
        }
    }

    public static function updateLastLogin(int $id): void {
        try {
            $db = static::getDb();
            $stmt = $db->prepare("UPDATE admin_users SET last_login = NOW() WHERE id = :id");
            $stmt->execute(['id' => $id]);
        } catch (\Throwable $e) {}
    }
}
