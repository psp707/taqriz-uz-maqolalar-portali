<?php
declare(strict_types=1);

abstract class Controller {
    protected PDO $db; protected array $cfg;
    public function __construct() {
        global $CFG, $PDO;
        $this->cfg = $CFG; $this->db = $PDO;
    }
    protected function view(string $t, array $d = []): void { View::render($t, $d); }
    protected function input(string $k, string $def = ''): string { return trim((string)($_POST[$k] ?? $_GET[$k] ?? $def)); }
}
