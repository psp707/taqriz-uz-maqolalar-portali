<?php
// Yo'nalishlar bo'limi (2/4) — to'liq CRUD (admin/editor)
declare(strict_types=1);

class CategoryController extends Controller {
    public function index(): void {
        $this->view('categories/index', ['title'=>'Yo‘nalishlar','categories'=>(new Category($this->db))->all(false),'user'=>Auth::user()]);
    }
    public function create(): void { Auth::requireRole('admin','editor'); $this->view('categories/form',['title'=>'Yangi yo‘nalish','cat'=>null,'errors'=>[]]); }
    private function validate(array $in, int $except = 0): array {
        $v = new Validator();
        $v->required($in['name'],'Nomi')->minLen($in['name'],2,'Nomi')->maxLen($in['name'],120,'Nomi');
        $slug = slugify($in['slug'] ?: $in['name']);
        if ((new Category($this->db))->slugExists($slug, $except)) $v->errors[] = 'Bu slug band.';
        return [$v->errors, $slug];
    }
    public function store(): void {
        Auth::requireRole('admin','editor'); verifyCsrf();
        $in = ['name'=>$this->input('name'),'slug'=>$this->input('slug'),'description'=>$this->input('description'),'icon'=>$this->input('icon','📰'),'is_active'=>isset($_POST['is_active'])?1:0];
        [$e,$slug] = $this->validate($in);
        if ($e) { setOld($in); $this->view('categories/form',['title'=>'Yangi yo‘nalish','cat'=>null,'errors'=>$e]); return; }
        $in['slug']=$slug; (new Category($this->db))->create($in); clearOld(); flash('success','Yo‘nalish yaratildi.'); redirect('yonalishlar');
    }
    public function edit($id): void { Auth::requireRole('admin','editor'); $this->view('categories/form',['title'=>'Yo‘nalishni tahrirlash','cat'=>(new Category($this->db))->find((int)$id),'errors'=>[]]); }
    public function update($id): void {
        Auth::requireRole('admin','editor'); verifyCsrf();
        $in = ['name'=>$this->input('name'),'slug'=>$this->input('slug'),'description'=>$this->input('description'),'icon'=>$this->input('icon','📰'),'is_active'=>isset($_POST['is_active'])?1:0];
        [$e,$slug] = $this->validate($in,(int)$id);
        if ($e) { setOld($in); $this->view('categories/form',['title'=>'Tahrirlash','cat'=>(new Category($this->db))->find((int)$id),'errors'=>$e]); return; }
        $in['slug']=$slug; (new Category($this->db))->update((int)$id,$in); clearOld(); flash('success','Yo‘nalish yangilandi.'); redirect('yonalishlar');
    }
    public function destroy($id): void {
        Auth::requireRole('admin','editor'); verifyCsrf();
        $ok = (new Category($this->db))->delete((int)$id);
        flash($ok?'success':'error', $ok?'Yo‘nalish o‘chirildi.':'O‘chirish mumkin emas: bu yo‘nalishda maqolalar bor.');
        redirect('yonalishlar');
    }
}
