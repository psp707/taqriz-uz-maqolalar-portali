<?php
// AdminController — boshqaruv paneli (§5.5 jadvali: hisoblar faqat admin)
declare(strict_types=1);

class AdminController extends Controller {
    public function dashboard(): void {
        Auth::requireLogin();
        $u = Auth::user();
        $a = new Article($this->db);
        $byStatus = [];
        foreach ($this->db->query('SELECT status, COUNT(*) c FROM articles GROUP BY status')->fetchAll() as $r) $byStatus[$r['status']] = (int)$r['c'];
        $my = ['rows'=>[],'total'=>0];
        if ($u['role'] === 'author') $my = $a->paginate(['author_id'=>$u['id']], 1, 10);
        $this->view('admin/dashboard', ['title'=>'Boshqaruv paneli','user'=>$u,'stats'=>$a->stats(),'byStatus'=>$byStatus,
            'byRole'=>(new User($this->db))->countByRole(),'myArticles'=>$my['rows'],
            'recentReviews'=>(new Review($this->db))->paginate([],1,5)['rows'],
            'unread'=>(new ContactMessage($this->db))->unreadCount(), 'fileStats'=>(new FileItem($this->db))->stats()]);
    }
    public function users(): void {
        Auth::requireRole('admin');
        $this->view('admin/users',['title'=>'Foydalanuvchilar','users'=>(new User($this->db))->all()]);
    }
    public function updateUser($id): void {
        Auth::requireRole('admin'); verifyCsrf();
        $role = $this->input('role');
        if (!in_array($role, ['admin','editor','author'], true)) { flash('error','Rol noto‘g‘ri.'); redirect('boshqaruv/foydalanuvchilar'); }
        if ((int)$id === Auth::id() && $role !== 'admin') { flash('error','O‘zingizdan administratorlikni olib tashlay olmaysiz.'); redirect('boshqaruv/foydalanuvchilar'); }
        (new User($this->db))->updateRole((int)$id, $role);
        flash('success','Rol yangilandi.'); redirect('boshqaruv/foydalanuvchilar');
    }
    public function toggleUser($id): void {
        Auth::requireRole('admin'); verifyCsrf();
        if ((int)$id === Auth::id()) { flash('error','O‘zingizni bloklay olmaysiz.'); redirect('boshqaruv/foydalanuvchilar'); }
        $u = (new User($this->db))->find((int)$id);
        (new User($this->db))->setActive((int)$id, $u['is_active'] ? 0 : 1);
        flash('success','Foydalanuvchi holati o‘zgardi.'); redirect('boshqaruv/foydalanuvchilar');
    }
    public function contacts(): void {
        Auth::requireRole('admin','editor');
        $this->view('admin/contacts',['title'=>'Aloqa xabarlari','messages'=>(new ContactMessage($this->db))->all()]);
    }
    public function readContact($id): void { Auth::requireRole('admin','editor'); verifyCsrf(); (new ContactMessage($this->db))->markRead((int)$id); redirect('boshqaruv/xabarlar'); }
    public function deleteContact($id): void { Auth::requireRole('admin','editor'); verifyCsrf(); (new ContactMessage($this->db))->delete((int)$id); flash('success','Xabar o‘chirildi.'); redirect('boshqaruv/xabarlar'); }
}
