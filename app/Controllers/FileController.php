<?php
// FileController — fayllar: yuklash/almashtirish/o'chirish/ko'rish (§5.7). Himoyalangan faylda huquq tekshiriladi.
declare(strict_types=1);

class FileController extends Controller {
    private function canAccess(array $file): bool {
        $u = Auth::user(); if (!$u) return $file['article_status'] === 'published';
        if (in_array($u['role'], ['admin','editor'], true)) return true;
        if ((int)$u['id'] === (int)$file['uploader_id']) return true;
        return $file['article_status'] === 'published';
    }
    public function index(): void {
        Auth::requireLogin();
        $q = trim($_GET['q'] ?? '');
        $rows = (new FileItem($this->db))->search($q);
        $st = $this->db->prepare('SELECT id,title FROM articles WHERE author_id=? ORDER BY title');
        if (Auth::role() === 'author') { $st->execute([Auth::id()]); $articles = $st->fetchAll(); }
        else $articles = $this->db->query('SELECT id,title FROM articles ORDER BY title')->fetchAll();
        $this->view('admin/files',['title'=>'Fayllar','files'=>$rows,'q'=>$q,'articles'=>$articles,'stats'=>(new FileItem($this->db))->stats()]);
    }
    public function upload(): void {
        Auth::requireLogin(); verifyCsrf();
        $res = FileUploader::store($_FILES['file'] ?? [], $this->cfg);
        if (isset($res['error'])) { flash('error', $res['error']); redirect('fayllar'); }
        $aid = (int)$this->input('article_id') ?: null;
        if ($aid) { $a = (new Article($this->db))->find($aid);
            if ($a && Auth::role()==='author' && (int)$a['author_id'] !== Auth::id()) { FileUploader::delete($this->cfg, $res); flash('error','Boshqa muallifning maqolasiga fayl bog‘lay olmaysiz.'); redirect('fayllar'); } }
        (new FileItem($this->db))->create(['article_id'=>$aid,'uploader_id'=>Auth::id(),'kind'=>$res['kind'],'original_name'=>$res['original_name'],
            'stored_name'=>$res['stored_name'],'mime'=>$res['mime'],'size'=>$res['size'],'title'=>$this->input('title') ?: $res['original_name'],'description'=>$this->input('description')]);
        flash('success','Fayl yuklandi va yozuvga bog‘landi.'); redirect('fayllar');
    }
    public function replace($id): void {
        Auth::requireLogin(); verifyCsrf();
        $row = (new FileItem($this->db))->find((int)$id);
        if (!$row || !((int)$row['uploader_id'] === Auth::id() || in_array(Auth::role(),['admin','editor'],true))) { http_response_code(403); exit('Ruxsat yo‘q.'); }
        $res = FileUploader::store($_FILES['file'] ?? [], $this->cfg);
        if (isset($res['error'])) { flash('error', $res['error']); redirect('fayllar'); }
        FileUploader::delete($this->cfg, $row); // eski fayl diskdan, yangisi avval saqlangan
        (new FileItem($this->db))->updateFile((int)$id, ['stored_name'=>$res['stored_name'],'original_name'=>$res['original_name'],'mime'=>$res['mime'],'size'=>$res['size'],'kind'=>$res['kind'],'title'=>$this->input('title') ?: $row['title'],'description'=>$this->input('description') ?: $row['description']]);
        flash('success','Fayl almashtirildi. Baza va disk holati moslandi.'); redirect('fayllar');
    }
    public function destroy($id): void {
        Auth::requireLogin(); verifyCsrf();
        $row = (new FileItem($this->db))->find((int)$id);
        if (!$row || !((int)$row['uploader_id'] === Auth::id() || in_array(Auth::role(),['admin','editor'],true))) { http_response_code(403); exit('Ruxsat yo‘q.'); }
        FileUploader::delete($this->cfg, $row);
        (new FileItem($this->db))->delete((int)$id);
        flash('success','Fayl o‘chirildi.'); redirect('fayllar');
    }
    public function download($id): void {
        $row = (new FileItem($this->db))->find((int)$id);
        if (!$row) { http_response_code(404); exit('Fayl topilmadi.'); }
        if (!$this->canAccess($row)) { http_response_code(403); exit('Bu faylni olishga huquqingiz yo‘q.'); }
        $path = rtrim($this->cfg['upload_dir'],'/') . '/' . $row['kind'] . '/' . basename($row['stored_name']);
        if (!is_file($path)) { http_response_code(404); exit('Fayl diskda topilmadi.'); }
        header('Content-Type: ' . $row['mime']);
        header('Content-Disposition: inline; filename="' . str_replace('"','',$row['original_name']) . '"');
        header('Content-Length: ' . filesize($path));
        readfile($path);
    }
}
