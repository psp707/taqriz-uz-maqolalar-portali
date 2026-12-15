<?php
// app/Models/User.php — Model: foydalanuvchilar, parol xeshi password_hash/password_verify (§5.5, §5.6)
declare(strict_types=1);

class User {
    public function __construct(private PDO $db) {}
    public function findByEmail(string $email): ?array {
        $st = $this->db->prepare('SELECT * FROM users WHERE email = ? LIMIT 1');
        $st->execute([$email]); $r = $st->fetch(); return $r ?: null;
    }
    public function find(int $id): ?array {
        $st = $this->db->prepare('SELECT id,name,email,role,phone,bio,is_active,created_at FROM users WHERE id = ?');
        $st->execute([$id]); $r = $st->fetch(); return $r ?: null;
    }
    public function all(): array { return $this->db->query('SELECT id,name,email,role,phone,bio,is_active,created_at FROM users ORDER BY role, name')->fetchAll(); }
    public function create(string $name, string $email, string $plainPass, string $role = 'author'): int {
        $st = $this->db->prepare('INSERT INTO users (name,email,password_hash,role) VALUES (?,?,?,?)');
        $st->execute([$name, $email, password_hash($plainPass, PASSWORD_DEFAULT), $role]);
        return (int)$this->db->lastInsertId();
    }
    public function verify(array $user, string $plain): bool { return (bool)$user['is_active'] && password_verify($plain, $user['password_hash']); }
    public function updateRole(int $id, string $role): void {
        $this->db->prepare('UPDATE users SET role = ? WHERE id = ?')->execute([$role, $id]);
    }
    public function setActive(int $id, int $active): void {
        $this->db->prepare('UPDATE users SET is_active = ? WHERE id = ?')->execute([$active, $id]);
    }
    public function countByRole(): array {
        $out = [];
        foreach ($this->db->query('SELECT role, COUNT(*) c FROM users GROUP BY role')->fetchAll() as $r) $out[$r['role']] = (int)$r['c'];
        return $out;
    }
    // Kirish urinishlarini cheklash (§5.6/5)
    public function recentFails(string $email, string $ip): int {
        $driver = $this->db->getAttribute(PDO::ATTR_DRIVER_NAME);
        $since = $driver === 'sqlite'
            ? "datetime('now', '-15 minutes')"
            : 'DATE_SUB(NOW(), INTERVAL 15 MINUTE)';
        $st = $this->db->prepare("SELECT COUNT(*) FROM login_attempts WHERE email = ? AND ip = ? AND success = 0 AND created_at >= $since");
        $st->execute([$email, $ip]);
        return (int)$st->fetchColumn();
    }
    public function logAttempt(string $email, string $ip, bool $success): void {
        $this->db->prepare('INSERT INTO login_attempts (email,ip,success) VALUES (?,?,?)')->execute([$email, $ip, $success ? 1 : 0]);
    }
}
