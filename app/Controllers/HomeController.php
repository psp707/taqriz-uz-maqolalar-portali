<?php
declare(strict_types=1);

class HomeController extends Controller {
    public function index(): void {
        $a = new Article($this->db); $c = new Category($this->db);
        $this->view('home', [
            'title' => 'Bosh sahifa', 'metaDesc' => 'Ilmiy va ommabop maqolalar portali: maqolalar, yo‘nalishlar, taqrizlar va versiyalar.',
            'featured' => $a->featured(3), 'latest' => $a->latestPublished(6),
            'categories' => $c->all(true), 'stats' => $a->stats(),
            'reviewsCount' => (int)$this->db->query('SELECT COUNT(*) FROM reviews')->fetchColumn(),
        ]);
    }
    public function about(): void { $this->view('about', ['title' => 'Biz haqimizda']); }
}
