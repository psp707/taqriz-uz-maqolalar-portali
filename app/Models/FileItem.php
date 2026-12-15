<?php
// app/Models/FileItem.php — Fayl metama'lumotlari (rasm/PDF/video). Haqiqiy fayl storage/uploads da (public'dan tashqarida)
declare(strict_types=1);

class FileItem {
    public function __construct(private PDO $db) {}
    public function create(array $d): int {
        $this->db->prepare('INSERT INTO files (article_id,uploader_id,kind,original_name,stored_name,mime,size,title,description) VALUES (?,?,?,?,?,?,?,?,?)')
            ->execute([$d['article_id'],$d['uploader_id'],$d['kind'],$d['original_name'],$d['stored_name'],$d['mime'],$d['size'],$d['title'],$d['description']]);
        return (int)$this->db->lastInsertId();
    }
    public function find(int $id): ?array {
        $st = $this->db->prepare('SELECT f.*, u.name uploader_name, a.title article_title, a.status article_status FROM files f JOIN users u ON u.id=f.uploader_id LEFT JOIN articles a ON a.id=f.article_id WHERE f.id=?');
        $st->execute([$id]); return $st->fetch() ?: null;
    }
    public function forArticle(int $articleId): array {
        $st = $this->db->prepare('SELECT * FROM files WHERE article_id=? ORDER BY created_at DESC'); $st->execute([$articleId]); return $st->fetchAll();
    }
    public function search(string $q, int $limit = 30): array {
        $st = $this->db->prepare('SELECT f.*, a.title article_title FROM files f LEFT JOIN articles a ON a.id=f.article_id WHERE f.title LIKE ? OR f.original_name LIKE ? OR f.description LIKE ? ORDER BY f.created_at DESC LIMIT ?');
        $st->execute(['%'.$q.'%','%'.$q.'%','%'.$q.'%', $limit]); return $st->fetchAll();
    }
    public function all(int $limit = 50): array {
        return $this->db->query("SELECT f.*, u.name uploader_name, a.title article_title FROM files f JOIN users u ON u.id=f.uploader_id LEFT JOIN articles a ON a.id=f.article_id ORDER BY f.created_at DESC LIMIT $limit")->fetchAll();
    }
    public function updateFile(int $id, array $d): void {
        $this->db->prepare('UPDATE files SET stored_name=?,original_name=?,mime=?,size=?,kind=?,title=?,description=? WHERE id=?')
            ->execute([$d['stored_name'],$d['original_name'],$d['mime'],$d['size'],$d['kind'],$d['title'],$d['description'],$id]);
    }
    public function delete(int $id): void { $this->db->prepare('DELETE FROM files WHERE id=?')->execute([$id]); }
    public function stats(): array {
        $out = ['image'=>0,'pdf'=>0,'video'=>0];
        foreach ($this->db->query('SELECT kind, COUNT(*) c FROM files GROUP BY kind')->fetchAll() as $r) $out[$r['kind']] = (int)$r['c'];
        return $out;
    }
}
