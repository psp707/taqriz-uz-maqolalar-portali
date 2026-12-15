<?php
declare(strict_types=1);

class Category { // Yo'nalishlar bo'limi modeli
    public function __construct(private PDO $db) {}
    public function all(bool $activeOnly = false): array {
        $q = 'SELECT c.*, COUNT(a.id) AS articles_count FROM categories c LEFT JOIN articles a ON a.category_id = c.id AND a.status = "published"';
        if ($activeOnly) $q .= ' WHERE c.is_active = 1';
        return $this->db->query($q . ' GROUP BY c.id ORDER BY c.name')->fetchAll();
    }
    public function find(int $id): ?array {
        $st = $this->db->prepare('SELECT * FROM categories WHERE id = ?'); $st->execute([$id]); return $st->fetch() ?: null;
    }
    public function findBySlug(string $slug): ?array {
        $st = $this->db->prepare('SELECT * FROM categories WHERE slug = ?'); $st->execute([$slug]); return $st->fetch() ?: null;
    }
    public function slugExists(string $slug, int $except = 0): bool {
        $st = $this->db->prepare('SELECT COUNT(*) FROM categories WHERE slug = ? AND id != ?');
        $st->execute([$slug, $except]); return (int)$st->fetchColumn() > 0;
    }
    public function create(array $d): int {
        $this->db->prepare('INSERT INTO categories (name,slug,description,icon,is_active) VALUES (?,?,?,?,?)')
            ->execute([$d['name'],$d['slug'],$d['description'],$d['icon'], $d['is_active']]);
        return (int)$this->db->lastInsertId();
    }
    public function update(int $id, array $d): void {
        $this->db->prepare('UPDATE categories SET name=?,slug=?,description=?,icon=?,is_active=? WHERE id=?')
            ->execute([$d['name'],$d['slug'],$d['description'],$d['icon'],$d['is_active'],$id]);
    }
    public function delete(int $id): bool { // bog'langan maqolalar bo'lsa o'chirish rad etiladi (FK RESTRICT)
        if ((int)$this->db->query("SELECT COUNT(*) FROM articles WHERE category_id = $id")->fetchColumn() > 0) return false;
        $this->db->prepare('DELETE FROM categories WHERE id = ?')->execute([$id]); return true;
    }
}
