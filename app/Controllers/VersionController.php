<?php
// Versiyalar bo'limi (4/4) — har bir tuzatish yangi versiya sifatida saqlanadi (§5.10)
declare(strict_types=1);

class VersionController extends Controller {
    public function index(): void {
        $f = ['q'=>trim($_GET['q']??''),'article_id'=>$_GET['article_id']??'','page'=>max(1,(int)($_GET['page']??1))];
        $res = (new ArticleVersion($this->db))->paginate(array_filter($f, fn($v)=>$v!==''), $f['page'], 12);
        $this->view('versions/index',['title'=>'Versiyalar','res'=>$res,'f'=>$f,'user'=>Auth::user()]);
    }
    public function show($id): void {
        $v = (new ArticleVersion($this->db))->find((int)$id);
        if (!$v) { http_response_code(404); $this->view('errors/404',['title'=>'Topilmadi']); return; }
        $a = (new Article($this->db))->find((int)$v['article_id']);
        $u = Auth::user(); $canSee = $a['status']==='published' || ($u && ((int)$u['id']===(int)$a['author_id'] || in_array($u['role'],['admin','editor'],true)));
        if (!$canSee) { http_response_code(403); $this->view('errors/403',['title'=>'Ruxsat yo‘q']); return; }
        $this->view('versions/show',['title'=>'Versiya v'.$v['version_number'],'version'=>$v,'article'=>$a]);
    }
    public function store(): void { // yangi versiya qo'shish (faqat muallif/egasi yoki muharrir)
        Auth::requireLogin(); verifyCsrf();
        $aid = (int)$this->input('article_id'); $note = $this->input('change_note'); $snap = cleanHtml(trim((string)($_POST['content_snapshot']??'')));
        $a = (new Article($this->db))->find($aid);
        if (!$a) { flash('error','Maqola topilmadi.'); redirect('versiyalar'); }
        $u = Auth::user();
        if ($u['role']==='author' && (int)$a['author_id'] !== (int)$u['id']) { http_response_code(403); exit('Boshqa muallif maqolasiga versiya qo‘sha olmaysiz.'); }
        $v = new Validator(); $v->required($note,'O‘zgarish izohi')->minLen($note,10,'O‘zgarish izohi')->required($snap,'Yangi matn')->minLen($snap,50,'Yangi matn');
        if ($v->fails()) { setOld(['article_id'=>$aid,'change_note'=>$note,'content_snapshot'=>$snap]); flash('error', implode(' ', $v->errors)); redirect('maqola/'.$aid); }
        try {
            $vid = (new ArticleVersion($this->db))->add($aid, Auth::id(), $note, $snap);
        } catch (DomainException $e) { flash('error', $e->getMessage()); redirect('maqola/'.$aid); }
        clearOld(); flash('success','Yangi versiya v'.((new ArticleVersion($this->db))->latestNumber($aid)).' qo‘shildi.'); redirect('versiya/'.$vid);
    }
}
