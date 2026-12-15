<?php
// app/Models/ArticleVersion.php — Versiyalar: har bir tuzatish yangi versiya, eski versiya o'chirilmaydi (§5.10)
declare(strict_types=1);

class ArticleVersion {
    public function __construct(private PDO $db) {}
    public function forArticle(int $articleId): array {
        $st = $this->db->prepare('SELECT v.*, u.name created_by_name FROM versions v JOIN users u ON u.id=v.created_by WHERE v.article_id=? ORDER BY v.version_number DESC');
        $st->execute([$articleId]); return $st->fetchAll();
    }
    public function find(int $id): ?array {
        $st = $this->db->prepare('SELECT v.*, u.name created_by_name, a.title article_title, a.slug article_slug FROM versions v JOIN users u ON u.id=v.created_by JOIN articles a ON a.id=v.article_id WHERE v.id=?');
        $st->execute([$id]); return $st->fetch() ?: null;
    }
    public function latestNumber(int $articleId): int {
        $st = $this->db->prepare('SELECT COALESCE(MAX(version_number),0) FROM versions WHERE article_id=?');
        $st->execute([$articleId]); return (int)$st->fetchColumn();
    }
    // Yangi versiya qo'shish: raqam avtomatik oshadi, holat "Taqrizda"ga qaytadi (tranzaksiyada).
    // Nashr qilingan/rad etilgan maqolaga yangi versiya qo'shib bo'lmaydi — taqiqlangan o'tish (§5.10 tekshiruvi).
    public function add(int $articleId, int $authorId, string $changeNote, string $snapshot, ?string $fileTitle = null): int {
        $this->db->beginTransaction();
        try {
            $st = $this->db->prepare('SELECT status, author_id FROM articles WHERE id = ?');
            $st->execute([$articleId]); $a = $st->fetch();
            if (!$a) throw new DomainException('Maqola topilmadi.');
            if (!in_array($a['status'], ['draft','revision_needed','in_review'], true))
                throw new DomainException('Bu holatdagi ("'.statusLabel($a['status']).'") maqolaga yangi versiya qo‘shilmaydi.');
            $num = $this->latestNumber($articleId) + 1;
            if (mb_strlen(trim($snapshot)) < 50) throw new DomainException('Versiya matni juda qisqa (kamida 50 belgi).');
            $this->db->prepare('INSERT INTO versions (article_id,version_number,change_note,content_snapshot,created_by) VALUES (?,?,?,?,?)')
                ->execute([$articleId, $num, $changeNote, $snapshot, $authorId]);
            $id = (int)$this->db->lastInsertId();
            if ($a['status'] === 'revision_needed')
                $this->db->prepare("UPDATE articles SET status='in_review' WHERE id=?")->execute([$articleId]);
            $this->db->commit(); return $id;
        } catch (Throwable $e) { $this->db->rollBack(); throw $e; }
    }
    public function paginate(array $f, int $page, int $per = 12): array {
        $w = ['1=1']; $p = [];
        if (!empty($f['article_id'])) { $w[] = 'v.article_id = ?'; $p[] = (int)$f['article_id']; }
        if (!empty($f['q'])) { $w[] = '(a.title LIKE ? OR v.change_note LIKE ?)'; $p = array_merge($p, ['%'.$f['q'].'%','%'.$f['q'].'%']); }
        $where = implode(' AND ', $w);
        $st = $this->db->prepare("SELECT COUNT(*) FROM versions v JOIN articles a ON a.id=v.article_id WHERE $where"); $st->execute($p);
        $total = (int)$st->fetchColumn(); $pages = max(1,(int)ceil($total/$per)); $page = min(max(1,$page),$pages);
        $st = $this->db->prepare("SELECT v.id,v.version_number,v.change_note,v.created_at,a.id article_id,a.title article_title,a.slug article_slug,a.status article_status,u.name created_by_name
            FROM versions v JOIN articles a ON a.id=v.article_id JOIN users u ON u.id=v.created_by WHERE $where ORDER BY v.created_at DESC LIMIT ? OFFSET ?");
        $st->execute([...$p, $per, ($page-1)*$per]);
        return ['rows'=>$st->fetchAll(),'total'=>$total,'pages'=>$pages,'page'=>$page];
    }
}
