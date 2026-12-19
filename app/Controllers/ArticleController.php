<?php
// app/Controllers/ArticleController.php — Maqolalar bo'limi (1/4) + CRUD + holat jarayoni (§5.4, §5.10)
declare(strict_types=1);

class ArticleController extends Controller {
    private function filters(): array {
        return ['q'=>trim($_GET['q']??''), 'category_id'=>$_GET['category']??'', 'status'=>$_GET['status']??'',
                'sort'=>$_GET['sort']??'new', 'page'=>max(1,(int)($_GET['page']??1))];
    }
    private function visibleScope(?array $user): array { // oddiy muallif faqat o'z maqolalarini (hammasi holatda), mehmon faqat published
        if (!$user) return ['public'=>true,'f'=>[]];
        if ($user['role'] === 'author') return ['public'=>false,'f'=>['author_id'=>$user['id']]];
        return ['public'=>false,'f'=>[]];
    }
    public function index(): void {
        $f = $this->filters(); $user = Auth::user();
        $scope = $this->visibleScope($user);
        $filters = array_merge($scope['f'], array_filter($f, fn($v)=>$v!==''));
        if (!$user) unset($filters['status']); // mehmon status filtrini ishlata olmaydi (serverda)
        $model = new Article($this->db);
        $res = $model->paginate($filters, $f['page'], 9, $scope['public']);
        $this->view('articles/index', ['title'=>'Maqolalar','res'=>$res,'f'=>$f,
            'categories'=>(new Category($this->db))->all(true), 'user'=>$user]);
    }
    public function show($slugOrId): void {
        $model = new Article($this->db);
        $a = is_numeric($slugOrId) ? $model->find((int)$slugOrId) : $model->findBySlug((string)$slugOrId);
        if (!$a) { http_response_code(404); $this->view('errors/404',['title'=>'Topilmadi']); return; }
        $user = Auth::user(); $isOwner = $user && ((int)$user['id'] === (int)$a['author_id']);
        $canSeeAll = $user && in_array($user['role'], ['admin','editor'], true);
        if (!$canSeeAll && !$isOwner && $a['status'] !== 'published') { http_response_code(403); $this->view('errors/403',['title'=>'Ruxsat yo‘q']); return; }
        if ($a['status'] === 'published') $model->incrementViews((int)$a['id']);
        $this->view('articles/show', ['title'=>$a['title'],'article'=>$a,
            'reviews'=>(new Review($this->db))->forArticle((int)$a['id']),
            'versions'=>(new ArticleVersion($this->db))->forArticle((int)$a['id']),
            'files'=>(new FileItem($this->db))->forArticle((int)$a['id']),
            'user'=>$user, 'isOwner'=>$isOwner, 'canSeeAll'=>$canSeeAll,
            'metaDesc'=>strLimit($a['abstract'],160)]);
    }
    public function create(): void {
        Auth::requireLogin();
        $this->view('articles/form', ['title'=>'Yangi maqola yaratish','article'=>null,'categories'=>(new Category($this->db))->all(true),'errors'=>[]]);
    }
    private function validateArticle(array $in, int $except = 0): array {
        $v = new Validator();
        $v->required($in['title'],'Sarlavha')->minLen($in['title'],10,'Sarlavha')->maxLen($in['title'],255,'Sarlavha')
          ->required($in['abstract'],'Annotatsiya')->minLen($in['abstract'],40,'Annotatsiya')
          ->required($in['body'],'Maqola matni')->minLen($in['body'],200,'Maqola matni')
          ->required($in['category_id'],'Yo‘nalish');
        if (!preg_match('/^[\p{L}\p{N}\s\-.,:;()«»"\'‘’]+$/u', $in['title'])) $v->errors[] = 'Sarlavhada ruxsat etilmagan belgilar bor.';
        $slug = slugify($in['slug'] ?: $in['title']);
        if ((new Article($this->db))->slugExists($slug, $except)) $v->errors[] = 'Bu slug band. Boshqa slug tanlang.';
        if (!(new Category($this->db))->find((int)$in['category_id'])) $v->errors[] = 'Tanlangan yo‘nalish mavjud emas.';
        return [$v->errors, $slug];
    }
    public function store(): void {
        Auth::requireLogin(); verifyCsrf();
        $in = ['title'=>$this->input('title'),'slug'=>$this->input('slug'),'category_id'=>$this->input('category_id'),
               'abstract'=>$this->input('abstract'),'keywords'=>$this->input('keywords'),'body'=>cleanHtml(trim((string)($_POST['body']??''))),
               'featured'=>isset($_POST['featured'])?1:0];
        // oddiy muallif o'ziga featured yoqa olmaydi
        if (Auth::role() === 'author') $in['featured'] = 0;
        [$errors,$slug] = $this->validateArticle($in);
        if ($errors) { setOld($in); $this->view('articles/form',['title'=>'Yangi maqola','article'=>null,'categories'=>(new Category($this->db))->all(true),'errors'=>$errors]); return; }
        $in['slug'] = $slug; $in['author_id'] = Auth::id(); $in['status'] = 'draft'; // doim qoralamadan boshlanadi
        $id = (new Article($this->db))->create($in);
        clearOld(); flash('success','Maqola qoralama sifatida saqlandi. Endi uni taqrizga yuborishingiz mumkin.');
        redirect('maqola/'.$id);
    }
    private function ownArticle(int $id): array {
        $a = (new Article($this->db))->find($id);
        if (!$a) { http_response_code(404); exit('Maqola topilmadi.'); }
        $u = Auth::user();
        if ($u['role'] === 'author' && (int)$a['author_id'] !== (int)$u['id']) { http_response_code(403); exit('Boshqa muallifning maqolasini o‘zgartira olmaysiz.'); }
        return $a;
    }
    public function edit($id): void {
        Auth::requireLogin(); $a = $this->ownArticle((int)$id);
        $this->view('articles/form',['title'=>'Maqolani tahrirlash','article'=>$a,'categories'=>(new Category($this->db))->all(true),'errors'=>[]]);
    }
    public function update($id): void {
        Auth::requireLogin(); verifyCsrf(); $a = $this->ownArticle((int)$id);
        $in = ['title'=>$this->input('title'),'slug'=>$this->input('slug'),'category_id'=>$this->input('category_id'),
               'abstract'=>$this->input('abstract'),'keywords'=>$this->input('keywords'),'body'=>cleanHtml(trim((string)($_POST['body']??''))),
               'featured'=>isset($_POST['featured'])?1:0];
        if (Auth::role() === 'author') $in['featured'] = (int)$a['featured'];
        [$errors,$slug] = $this->validateArticle($in, (int)$id);
        if ($errors) { setOld($in); $this->view('articles/form',['title'=>'Tahrirlash','article'=>$a,'categories'=>(new Category($this->db))->all(true),'errors'=>$errors]); return; }
        $in['slug'] = $slug;
        (new Article($this->db))->update((int)$id, $in);
        clearOld(); flash('success','Maqola yangilandi.'); redirect('maqola/'.$id);
    }
    public function destroy($id): void { // faqat POST + CSRF; GET bilan o'chirish mumkin emas (§5.2)
        Auth::requireRole('admin','editor','author'); verifyCsrf(); $a = $this->ownArticle((int)$id);
        $res = (new Article($this->db))->delete((int)$id); // 'archived' (tarix bor) | 'deleted' (tarixsiz)
        flash('success', $res === 'archived'
            ? 'Maqola arxivlandi — taqriz/versiyalar tarixi saqlab qolindi.'
            : 'Maqola o‘chirildi.');
        redirect('maqolalar');
    }
    public function changeStatus($id): void { // Asosiy jarayon: huquq + holat o'tishi MODELDA majburiy tekshiriladi (§5.10)
        Auth::requireLogin(); verifyCsrf(); $a = $this->ownArticle((int)$id); // egalik controllerda
        $to = $this->input('to_status');
        try {
            // Rol uzatiladi -> setStatus() ichida canTransition() tekshiruvi bajariladi;
            // ruxsatsiz o'tish DomainException beradi (controllerdan chetlab o'tib bo'lmaydi).
            (new Article($this->db))->setStatus((int)$id, $to, Auth::role());
        } catch (DomainException $e) {
            flash('error', $e->getMessage()); redirect('maqola/'.$id);
        }
        flash('success','Holat o‘zgardi: '.statusLabel($to)); redirect('maqola/'.$id);
    }
    public function exportCsv(): void { // CSV eksport: joriy filtrdagi barcha yozuvlar, UTF-8 BOM, formula himoyasi (§5.9)
        Auth::requireLogin();
        $f = $this->filters(); $user = Auth::user();
        $scope = $this->visibleScope($user);
        $filters = array_merge($scope['f'], array_filter($f, fn($v)=>$v!==''));
        if (!$user) unset($filters['status']);
        $rows = (new Article($this->db))->allForExport($filters, $scope['public']);
        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="maqolalar.csv"');
        $out = fopen('php://output','w'); fwrite($out, "\xEF\xBB\xBF");
        fputcsv($out, ['ID','Sarlavha','Yo‘nalish','Muallif','Holat','Ko‘rishlar','Yaratilgan','Nashr sanasi'], ';');
        $guard = fn($v) => is_string($v) && preg_match('/^[=+\-@]/', $v) ? "'".$v : $v;
        foreach ($rows as $r) fputcsv($out, [$r['id'],$guard($r['title']),$guard($r['category_name']),$guard($r['author_name']),statusLabel($r['status']),$r['view_count'],$r['created_at'],$r['published_at']??''], ';');
        fclose($out);
    }
}
