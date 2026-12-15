<?php
// AuthController — ro'yxatdan o'tish (faqat 'author' roli beriladi), kirish (rate-limit), chiqish (§5.5)
declare(strict_types=1);

class AuthController extends Controller {
    public function loginForm(): void { $this->view('auth/login',['title'=>'Kirish','errors'=>[]]); }
    public function registerForm(): void { $this->view('auth/register',['title'=>'Ro‘yxatdan o‘tish','errors'=>[]]); }
    public function register(): void {
        verifyCsrf();
        $in = ['name'=>$this->input('name'),'email'=>$this->input('email'),'phone'=>$this->input('phone'),'password'=>$this->input('password')];
        $v = new Validator();
        $v->required($in['name'],'Ism')->minLen($in['name'],2,'Ism')->required($in['email'],'Email')->email($in['email'])
          ->phone($in['phone'])->required($in['password'],'Parol')->minLen($in['password'],8,'Parol');
        $m = new User($this->db);
        if ($m->findByEmail($in['email'])) $v->errors[] = 'Bu email bilan hisob allaqachon mavjud.';
        if ($v->fails()) { $in['password']=''; setOld($in); $this->view('auth/register',['title'=>'Ro‘yxatdan o‘tish','errors'=>$v->errors]); return; }
        $id = $m->create($in['name'], $in['email'], $in['password'], 'author'); // rol majburan author — foydalanuvchi o'ziga admin belgilay olmaydi (§5.5)
        clearOld(); Auth::login($m->find($id));
        flash('success','Xush kelibsiz, '.$in['name'].'!'); redirect('boshqaruv');
    }
    public function login(): void {
        verifyCsrf();
        $email = $this->input('email'); $pass = $this->input('password'); $ip = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
        $m = new User($this->db);
        if ($m->recentFails($email, $ip) >= 5) { // 15 daqiqada 5 muvaffaqiyatsiz urinish — vaqtincha blok (§5.6/5)
            $this->view('auth/login',['title'=>'Kirish','errors'=>['Juda ko‘p noto‘g‘ri urinish. 15 daqiqadan keyin qayta urining.']]); return;
        }
        $u = $m->findByEmail($email);
        if (!$u || !$m->verify($u, $pass)) {
            $m->logAttempt($email, $ip, false);
            $this->view('auth/login',['title'=>'Kirish','errors'=>['Email yoki parol noto‘g‘ri.']]); return; // umumiy xabar
        }
        $m->logAttempt($email, $ip, true);
        Auth::login($u); flash('success','Tizimga kirdingiz: '.$u['name']); redirect('boshqaruv');
    }
    public function logout(): void { verifyCsrf(); Auth::logout(); flash('success','Tizimdan chiqdingiz.'); redirect(''); }
}
