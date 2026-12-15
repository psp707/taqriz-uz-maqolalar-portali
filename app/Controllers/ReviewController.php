<?php
// Taqrizlar bo'limi (3/4) — asosiy jarayonning yuragi: taqriz qarori maqola holatini o'zgartiradi (§5.10)
declare(strict_types=1);

class ReviewController extends Controller {
    public function index(): void {
        $f = ['q'=>trim($_GET['q']??''),'decision'=>$_GET['decision']??'','article_id'=>$_GET['article_id']??'','sort'=>$_GET['sort']??'new','page'=>max(1,(int)($_GET['page']??1))];
        $user = Auth::user();
        $filters = array_filter($f, fn($v)=>$v!=='');
        if ($user && $user['role'] === 'author') { // muallif faqat o'z maqolalariga yozilgan taqrizlarni ko'radi
            $ids = $this->db->prepare('SELECT id FROM articles WHERE author_id=?'); $ids->execute([$user['id']]);
            $myIds = array_column($ids->fetchAll(),'id');
            if (empty($filters['article_id'])) $filters['__mine'] = $myIds;
        }
        // author scope ni modelga article_id orqali berish soddalashtirildi:
        if (!empty($filters['__mine'])) {
            $page = $f['page'];
            $res = ['rows'=>[],'total'=>0,'pages'=>1,'page'=>1];
            foreach ($filters['__mine'] as $aid) {
                $one = (new Review($this->db))->paginate(['article_id'=>$aid,'decision'=>$filters['decision']??'','q'=>$filters['q']??'','sort'=>$filters['sort']??'new'], $page, 50);
                $res['rows'] = array_merge($res['rows'], $one['rows']); $res['total'] += $one['total'];
            }
        } else {
            $res = (new Review($this->db))->paginate($filters, $f['page'], 10);
        }
        $this->view('reviews/index', ['title'=>'Taqrizlar','res'=>$res,'f'=>$f,'user'=>$user]);
    }
    public function create(): void {
        Auth::requireRole('admin','editor');
        $aid = (int)($_GET['article_id'] ?? 0);
        $articles = $this->db->query("SELECT id,title,status FROM articles WHERE status='in_review' ORDER BY created_at DESC")->fetchAll();
        $this->view('reviews/form', ['title'=>'Taqriz yozish','articles'=>$articles,'article_id'=>$aid,'errors'=>[]]);
    }
    public function store(): void {
        Auth::requireRole('admin','editor'); verifyCsrf();
        $in = ['article_id'=>(int)$this->input('article_id'),'relevance'=>$this->input('relevance'),'quality'=>$this->input('quality'),
               'originality'=>$this->input('originality'),'decision'=>$this->input('decision'),'comment'=>$this->input('comment'),'suggestions'=>$this->input('suggestions')];
        $v = new Validator();
        $v->intRange($in['relevance'],1,5,'Mavzuga moslik')->intRange($in['quality'],1,5,'Ilmiylik sifati')->intRange($in['originality'],1,5,'Asllik (originality)')
          ->enum($in['decision'], array_keys(Review::DECISIONS), 'Qaror')->required($in['comment'],'Taqriz matni')->minLen($in['comment'],30,'Taqriz matni');
        if ($v->fails()) { setOld($in); $this->view('reviews/form',['title'=>'Taqriz yozish','articles'=>$this->db->query("SELECT id,title,status FROM articles WHERE status='in_review'")->fetchAll(),'article_id'=>$in['article_id'],'errors'=>$v->errors]); return; }
        $verId = null;
        $st = $this->db->prepare('SELECT id FROM versions WHERE article_id=? ORDER BY version_number DESC LIMIT 1');
        $st->execute([$in['article_id']]); $verId = (int)$st->fetchColumn() ?: null;
        try {
            (new Review($this->db))->createWithStatus($in['article_id'], $verId, Auth::id(), $in);
        } catch (DomainException $e) {
            flash('error', $e->getMessage()); redirect('taqrizlar/yangi?article_id='.$in['article_id']);
        }
        clearOld(); flash('success','Taqriz saqlandi va maqola holati yangilandi: '.Review::DECISIONS[$in['decision']].'.');
        redirect('maqola/'.$in['article_id']);
    }
    public function destroy($id): void {
        Auth::requireRole('admin'); verifyCsrf();
        (new Review($this->db))->delete((int)$id);
        flash('success','Taqriz o‘chirildi.'); redirect('taqrizlar');
    }
}
