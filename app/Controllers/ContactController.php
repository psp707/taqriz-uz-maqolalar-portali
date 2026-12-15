<?php
// Aloqa shakli (§5.8): bazaga saqlanadi + mail() + tezlik cheklovi
declare(strict_types=1);

class ContactController extends Controller {
    public function index(): void { $this->view('contact',['title'=>'Aloqa','errors'=>[],'sent'=>false]); }
    public function store(): void {
        verifyCsrf();
        $in = ['name'=>$this->input('name'),'email'=>$this->input('email'),'subject'=>$this->input('subject'),'message'=>$this->input('message')];
        $ip = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
        $v = new Validator();
        $v->required($in['name'],'Ism')->minLen($in['name'],2,'Ism')->required($in['email'],'Email')->email($in['email'])
          ->required($in['message'],'Xabar')->minLen($in['message'],10,'Xabar')->maxLen($in['message'],2000,'Xabar');
        $cm = new ContactMessage($this->db);
        if ($cm->recentByIp($ip, 10) >= 3) $v->errors[] = 'Xabar yuborish tezligi cheklangan. 10 daqiqadan keyin urining.';
        if ($v->fails()) { setOld($in); $this->view('contact',['title'=>'Aloqa','errors'=>$v->errors,'sent'=>false]); return; }
        $in['ip'] = $ip; $in['mail_status'] = Mailer::sendContact($this->cfg, $in); // xabar avval bazaga yoziladi modeli ichida emas, mail natijasi bilan birga:
        $cm->create($in); // pochta ishlamasa ham xabar yo'qolmaydi (§5.8)
        clearOld(); flash('success','Xabaringiz qabul qilindi. Tez orada javob beramiz.'); redirect('aloqa');
    }
}
