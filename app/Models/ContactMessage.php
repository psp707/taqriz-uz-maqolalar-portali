<?php
declare(strict_types=1);

class ContactMessage {
    public function __construct(private PDO $db) {}
    public function create(array $d): int {
        $this->db->prepare('INSERT INTO contact_messages (name,email,subject,message,mail_status,ip) VALUES (?,?,?,?,?,?)')
            ->execute([$d['name'],$d['email'],$d['subject'],$d['message'],$d['mail_status'],$d['ip']]);
        return (int)$this->db->lastInsertId();
    }
    public function all(): array { return $this->db->query('SELECT * FROM contact_messages ORDER BY created_at DESC LIMIT 100')->fetchAll(); }
    public function recentByIp(string $ip, int $minutes = 10): int {
        $driver = $this->db->getAttribute(PDO::ATTR_DRIVER_NAME);
        $since = $driver === 'sqlite' ? "datetime('now', '-$minutes minutes')" : "DATE_SUB(NOW(), INTERVAL $minutes MINUTE)";
        $st = $this->db->prepare("SELECT COUNT(*) FROM contact_messages WHERE ip=? AND created_at >= $since");
        $st->execute([$ip]);
        return (int)$st->fetchColumn();
    }
    public function markRead(int $id): void { $this->db->prepare('UPDATE contact_messages SET is_read=1 WHERE id=?')->execute([$id]); }
    public function delete(int $id): void { $this->db->prepare('DELETE FROM contact_messages WHERE id=?')->execute([$id]); }
    public function unreadCount(): int { return (int)$this->db->query('SELECT COUNT(*) FROM contact_messages WHERE is_read=0')->fetchColumn(); }
}
