<?php
// Keep account database queries in the User model.
class UserModel {
    // Find an account by email when someone logs in.
    public static function byEmail(string $email): array|false {
        $stmt = db()->prepare('SELECT id, full_name, email, password_hash, role, is_active, approval_status FROM users WHERE email = ? LIMIT 1');
        $stmt->execute([$email]); return $stmt->fetch();
    }
    // Create a buyer or farmer account with an already-hashed password.
    public static function create(string $name, string $email, string $hash, ?string $phone, string $role, array $location): void {
        $stmt = db()->prepare('INSERT INTO users (full_name, email, password_hash, phone, role, farm_name, parish, community, farm_address, approval_status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
        $stmt->execute([$name, $email, $hash, $phone, $role, ...$location, $role === 'farmer' ? 'pending' : 'approved']);
    }
    public static function byId(int $id): array|false {
        $stmt = db()->prepare('SELECT * FROM users WHERE id = ?');
        $stmt->execute([$id]); return $stmt->fetch();
    }
    public static function all(): array {
        return db()->query('SELECT id, full_name, email, phone, role, is_active, approval_status FROM users ORDER BY full_name')->fetchAll();
    }
    public static function updateProfile(int $id, string $name, string $email, string $phone, ?string $hash, array $location): void {
        $sql = 'UPDATE users SET full_name=?, email=?, phone=?, farm_name=?, parish=?, community=?, farm_address=?';
        $params = [$name, $email, $phone ?: null, ...$location];
        if ($hash !== null) { $sql .= ', password_hash=?'; $params[] = $hash; }
        $params[] = $id;
        db()->prepare($sql . ' WHERE id=?')->execute($params);
    }
    public static function setActive(int $id, int $active): void {
        db()->prepare("UPDATE users SET is_active=? WHERE id=? AND role <> 'admin'")->execute([$active, $id]);
    }
    // Administrative actions cannot target administrator accounts.
    public static function resetPassword(int $id, string $hash): bool {
        $stmt = db()->prepare("UPDATE users SET password_hash=? WHERE id=? AND role <> 'admin'");
        $stmt->execute([$hash, $id]);
        return $stmt->rowCount() > 0;
    }
    public static function deleteAccount(int $id): bool {
        $stmt = db()->prepare("DELETE FROM users WHERE id=? AND role <> 'admin' AND NOT EXISTS (SELECT 1 FROM orders WHERE buyer_id=users.id OR farmer_id=users.id)");
        $stmt->execute([$id]);
        return $stmt->rowCount() > 0;
    }
    // Count registered users for the administrator dashboard.
    public static function countAll(): int { return (int)db()->query('SELECT COUNT(*) FROM users')->fetchColumn(); }
}
