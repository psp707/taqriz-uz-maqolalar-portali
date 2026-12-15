<?php
// app/Models/Review.php — Taqrizlar modeli. Taqriz yozish = maqola holatini ham o'zgartiradi (tranzaksiyada, §5.10)
declare(strict_types=1);

class Review {
    public const DECISIONS = ['accept' => 'Qabul qilish', 'revision' => 'Tuzatish talab etiladi', 'reject' => 'Rad etish'];
    public function __construct(private PDO $db) {}
    public function forArticle(int $articleId): array {
        $st = $this->db->prepare('SELECT r.*, u.name reviewer_name, v.version_number FROM reviews r JOIN users u ON u.id=r.reviewer_id LEFT JOIN versions v ON v.id=r.version_id WHERE r.article_id=? ORDER BY r.created_at DESC');
        $st->execute([$articleId]); return $st->fetchAll();
    }
    public function paginate(array $f, int $page, int $per = 10): array {
        $w = ['1=1']; $p = [];
        if (!empty($f['article_id'])) { $w[] = 'r.article_id = ?'; $p[] = (int)$f['article_id']; }
        if (!empty($f['decision'])) { $w[] = 'r.decision = ?'; $p[] = $f['decision']; }
        if (!empty($f['q'])) { $w[] = '(a.title LIKE ? OR r.comment LIKE ?)'; $p = array_merge($p, ['%'.$f['q'].'%','%'.$f['q'].'%']); }
        $where = implode(' AND ', $w);
        $st = $this->db->prepare("SELECT COUNT(*) FROM reviews r JOIN articles a ON a.id=r.article_id WHERE $where"); $st->execute($p);
        $total = (int)$st->fetchColumn(); $pages = max(1,(int)ceil($total/$per)); $page = min(max(1,$page),$pages);
        $sort = ['new'=>'r.created_at DESC','score'=>'avg_score DESC','old'=>'r.created_at ASC'][$f['sort'] ?? 'new'] ?? 'r.created_at DESC';
        $st = $this->db->prepare("SELECT r.*, a.title article_title, a.slug article_slug, u.name reviewer_name,
            ((r.relevance_score+r.quality_score+r.originality_score)/3) avg_score
            FROM reviews r JOIN articles a ON a.id=r.article_id JOIN users u ON u.id=r.reviewer_id WHERE $where ORDER BY $sort LIMIT ? OFFSET ?");
        $st->execute([...$p, $per, ($page-1)*$per]);
        return ['rows'=>$st->fetchAll(),'total'=>$total,'pages'=>$pages,'page'=>$page];
    }
    public function createWithStatus(int $articleId, ?int $versionId, int $reviewerId, array $d): void {
        // Bitta tranzaksiya: taqriz qo'shiladi + maqola holati qarorga mos o'zgaradi.
        // bir vaqtda ikkita taqriz kelsa, holat tekshiruvi tranzaksiya ichida qayta qilinadi.
        $this->db->beginTransaction();
        try {
            try { // MySQL: qatorni bloklash (FOR UPDATE); SQLite demo: oddiy SELECT. Prepare ham try ichida!
                $st = $this->db->prepare('SELECT status, author_id FROM articles WHERE id = ? FOR UPDATE');
                $st->execute([$articleId]);
            } catch (Throwable) {
                $st = $this->db->prepare('SELECT status, author_id FROM articles WHERE id = ?');
                $st->execute([$articleId]);
            }
            $a = $st->fetch();
            if (!$a || $a['status'] !== 'in_review') throw new DomainException('Faqat "Taqrizda" holatidagi maqolaga taqriz yoziladi.');
            if ((int)$a['author_id'] === $reviewerId) throw new DomainException('Muallif o‘z maqolasiga o‘zi taqriz yoza olmaydi.');
            $this->db->prepare('INSERT INTO reviews (article_id,version_id,reviewer_id,relevance_score,quality_score,originality_score,decision,comment,suggestions) VALUES (?,?,?,?,?,?,?,?,?)')
                ->execute([$articleId,$versionId,$reviewerId,$d['relevance'],$d['quality'],$d['originality'],$d['decision'],$d['comment'],$d['suggestions']]);
            $newStatus = ['accept'=>'accepted','revision'=>'revision_needed','reject'=>'rejected'][$d['decision']];
            $this->db->prepare('UPDATE articles SET status = ? WHERE id = ?')->execute([$newStatus, $articleId]);
            $this->db->commit();
        } catch (Throwable $e) { $this->db->rollBack(); throw $e; }
    }
    public function delete(int $id): void { $this->db->prepare('DELETE FROM reviews WHERE id = ?')->execute([$id]); }
}
