<?php
// app/Models/Article.php — Maqolalar modeli + asosiy jarayon holat o'tishlari (§5.10)
declare(strict_types=1);

class Article {
    // Ruxsat etilgan holat o'tishlari: hozirgi => [maqsad => kim].
    // Masalan draftni bir tıkda published qilib bo'lmaydi; accepteddan keyin faqat nashr.
    public const TRANSITIONS = [
        'draft'            => ['in_review' => ['author','editor','admin']],
        'in_review'        => [], // faqat taqriz orqali o'zgaradi (ReviewController)
        'revision_needed'  => ['in_review' => ['author','editor','admin']],
        'accepted'         => ['published' => ['editor','admin']],
        'rejected'         => [],
        'published'        => ['archived' => ['editor','admin']],
        'archived'         => [],
    ];
    public function __construct(private PDO $db) {}
    public function canTransition(string $from, string $to, string $role): bool {
        return in_array($role, self::TRANSITIONS[$from][$to] ?? [], true);
    }
    private function where(array $f, bool $publicOnly): array {
        $w = ['1=1']; $p = [];
        if ($publicOnly) { $w[] = "a.status = 'published'"; }
        if (!empty($f['q'])) { $w[] = '(a.title LIKE ? OR a.abstract LIKE ? OR a.keywords LIKE ?)'; $p = array_merge($p, ['%'.$f['q'].'%','%'.$f['q'].'%','%'.$f['q'].'%']); }
        if (!empty($f['category_id'])) { $w[] = 'a.category_id = ?'; $p[] = (int)$f['category_id']; }
        if (!empty($f['status'])) { $w[] = 'a.status = ?'; $p[] = $f['status']; }
        if (!empty($f['author_id'])) { $w[] = 'a.author_id = ?'; $p[] = (int)$f['author_id']; }
        if (!empty($f['featured'])) { $w[] = 'a.featured = 1'; }
        return [implode(' AND ', $w), $p];
    }
    private function sortClause(?string $sort): string { // saralash maydoni faqat ruxsat etilgan ro'yxatdan (§5.4)
        $map = ['new'=>'a.created_at DESC','old'=>'a.created_at ASC','title'=>'a.title ASC','views'=>'a.view_count DESC','rating'=>'avg_score DESC'];
        return ' ORDER BY ' . ($map[$sort ?? ''] ?? 'a.created_at DESC');
    }
    public function paginate(array $f, int $page, int $per = 9, bool $publicOnly = false): array {
        [$where, $p] = $this->where($f, $publicOnly);
        $sql = "SELECT a.*, c.name category_name, u.name author_name,
                       (SELECT AVG((r.relevance_score+r.quality_score+r.originality_score)/3) FROM reviews r WHERE r.article_id=a.id) avg_score,
                       (SELECT COUNT(*) FROM reviews r WHERE r.article_id=a.id) reviews_count,
                       (SELECT COUNT(*) FROM versions v WHERE v.article_id=a.id) versions_count
                FROM articles a JOIN categories c ON c.id=a.category_id JOIN users u ON u.id=a.author_id
                WHERE $where";
        $st = $this->db->prepare("SELECT COUNT(*) FROM articles a WHERE $where"); $st->execute($p);
        $total = (int)$st->fetchColumn();
        $pages = max(1, (int)ceil($total / $per)); $page = min(max(1,$page), $pages);
        $st = $this->db->prepare($sql . $this->sortClause($f['sort'] ?? null) . ' LIMIT ? OFFSET ?');
        $st->execute([...$p, $per, ($page-1)*$per]);
        return ['rows' => $st->fetchAll(), 'total' => $total, 'pages' => $pages, 'page' => $page];
    }
    public function allForExport(array $f, bool $publicOnly = false): array { // eksport: joriy filtrdagi BARCHA yozuvlar (§5.9)
        [$where, $p] = $this->where($f, $publicOnly);
        $st = $this->db->prepare("SELECT a.id,a.title,c.name category,u.name author,a.status,a.view_count,a.created_at,a.published_at
            FROM articles a JOIN categories c ON c.id=a.category_id JOIN users u ON u.id=a.author_id WHERE $where" . $this->sortClause($f['sort'] ?? null));
        $st->execute($p); return $st->fetchAll();
    }
    public function find(int $id): ?array {
        $st = $this->db->prepare("SELECT a.*, c.name category_name, u.name author_name
            FROM articles a JOIN categories c ON c.id=a.category_id JOIN users u ON u.id=a.author_id WHERE a.id=?");
        $st->execute([$id]); return $st->fetch() ?: null;
    }
    public function findBySlug(string $slug): ?array {
        $st = $this->db->prepare("SELECT a.*, c.name category_name, u.name author_name
            FROM articles a JOIN categories c ON c.id=a.category_id JOIN users u ON u.id=a.author_id WHERE a.slug=?");
        $st->execute([$slug]); return $st->fetch() ?: null;
    }
    public function slugExists(string $slug, int $except = 0): bool {
        $st = $this->db->prepare('SELECT COUNT(*) FROM articles WHERE slug=? AND id != ?');
        $st->execute([$slug, $except]); return (int)$st->fetchColumn() > 0;
    }
    public function create(array $d): int {
        $d['reading_time'] = readingTime($d['body']);
        // Maqola + v1 versiya BITTA tranzaksiyada: ikkinchi INSERT xato bersa, maqola ham yozilmaydi (izchillik, §5.10)
        $this->db->beginTransaction();
        try {
            $this->db->prepare('INSERT INTO articles (title,slug,category_id,author_id,abstract,keywords,body,status,featured,reading_time) VALUES (?,?,?,?,?,?,?,?,?,?)')
                ->execute([$d['title'],$d['slug'],$d['category_id'],$d['author_id'],$d['abstract'],$d['keywords'],$d['body'],$d['status'],$d['featured'] ?? 0,$d['reading_time']]);
            $id = (int)$this->db->lastInsertId();
            // v1 versiya avtomatik yaratiladi — jarayon versiyalar bilan bog'lanadi (§5.10)
            $this->db->prepare('INSERT INTO versions (article_id,version_number,change_note,content_snapshot,created_by) VALUES (?,?,?,?,?)')
                ->execute([$id, 1, 'Birinchi versiya (topsirish)', $d['body'], $d['author_id']]);
            $this->db->commit();
            return $id;
        } catch (Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }
    public function update(int $id, array $d): void {
        $this->db->prepare('UPDATE articles SET title=?,slug=?,category_id=?,abstract=?,keywords=?,body=?,featured=?,reading_time=? WHERE id=?')
            ->execute([$d['title'],$d['slug'],$d['category_id'],$d['abstract'],$d['keywords'],$d['body'],$d['featured'] ?? 0, readingTime($d['body']), $id]);
    }
    // Holatni o'zgartirish modeli o'zida tekshiradi: $role berilsa canTransition() MAJBURIY.
    // $role = null — faqat ichki tizim chaqiruvi uchun (masalan, delete()dagi arxivlash,
    // u controllerda huquq+CSRF tekshiruvidan keyin chaqiriladi). Tashqi har qanday chaqiruvda rol berilishi shart.
    public function setStatus(int $id, string $status, ?string $role = null): void {
        if ($role !== null) {
            $st = $this->db->prepare('SELECT status FROM articles WHERE id = ?');
            $st->execute([$id]);
            $from = $st->fetchColumn();
            if ($from === false) throw new DomainException('Maqola topilmadi (ID: ' . $id . ').');
            if (!$this->canTransition((string)$from, $status, $role)) {
                throw new DomainException('Bu holat o‘tishi mumkin emas: "' . statusLabel((string)$from) . '" → "' . statusLabel($status) . '" (' . $role . ' roli bilan).');
            }
        }
        $driver = $this->db->getAttribute(PDO::ATTR_DRIVER_NAME);
        $now = $driver === 'sqlite' ? "datetime('now')" : 'NOW()';
        $pub = $status === 'published' ? ", published_at = $now" : '';
        $this->db->prepare("UPDATE articles SET status=? $pub WHERE id=?")->execute([$status, $id]);
    }
    public function incrementViews(int $id): void { $this->db->prepare('UPDATE articles SET view_count = view_count + 1 WHERE id = ?')->execute([$id]); }
    // Taqriz YOKI versiya tarixi (v1 dan ko'p) bor maqola jismoniy o'chirilmaydi — arxivlanadi (§5.4).
    // Tarixsiz qoralama (faqat v1, taqrizsiz) jismonan o'chiriladi. Qaytaradi: 'archived'|'deleted'.
    public function delete(int $id): string {
        $st = $this->db->prepare('SELECT COUNT(*) FROM reviews WHERE article_id = ?');
        $st->execute([$id]); $reviews = (int)$st->fetchColumn();
        $st = $this->db->prepare('SELECT COUNT(*) FROM versions WHERE article_id = ?');
        $st->execute([$id]); $versions = (int)$st->fetchColumn();
        if ($reviews > 0 || $versions > 1) { $this->setStatus($id, 'archived'); return 'archived'; }
        $this->db->prepare('DELETE FROM articles WHERE id = ?')->execute([$id]);
        return 'deleted';
    }
    public function stats(): array {
        $c = fn($q) => (int)$this->db->query($q)->fetchColumn();
        return ['total' => $c('SELECT COUNT(*) FROM articles'), 'published' => $c("SELECT COUNT(*) FROM articles WHERE status='published'"),
                'in_review' => $c("SELECT COUNT(*) FROM articles WHERE status='in_review'"), 'reviews' => $c('SELECT COUNT(*) FROM reviews'),
                'authors' => $c('SELECT COUNT(DISTINCT author_id) FROM articles'), 'views' => $c('SELECT COALESCE(SUM(view_count),0) FROM articles')];
    }
    public function latestPublished(int $n = 6): array {
        return $this->db->query("SELECT a.*, c.name category_name, u.name author_name FROM articles a JOIN categories c ON c.id=a.category_id JOIN users u ON u.id=a.author_id WHERE a.status='published' ORDER BY COALESCE(a.published_at,a.created_at) DESC LIMIT $n")->fetchAll();
    }
    public function featured(int $n = 3): array {
        return $this->db->query("SELECT a.*, c.name category_name, u.name author_name FROM articles a JOIN categories c ON c.id=a.category_id JOIN users u ON u.id=a.author_id WHERE a.status='published' AND a.featured=1 ORDER BY a.view_count DESC LIMIT $n")->fetchAll();
    }
}
