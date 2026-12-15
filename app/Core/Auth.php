<?php
// app/Core/Auth.php — autentifikatsiya + RBAC (§5.5). Har bir himoyalangan so'rovda serverda tekshiriladi.
declare(strict_types=1);

class Auth {
    public static function user(): ?array { return $_SESSION['user'] ?? null; }
    public static function id(): ?int { return $_SESSION['user']['id'] ?? null; }
    public static function role(): ?string { return $_SESSION['user']['role'] ?? null; }
    public static function check(): bool { return isset($_SESSION['user']); }
    public static function hasRole(string ...$roles): bool { return in_array(self::role(), $roles, true); }
    public static function requireLogin(): void {
        if (!self::check()) { flash('error', 'Davom etish uchun tizimga kiring.'); redirect('kirish'); }
    }
    public static function requireRole(string ...$roles): void {
        self::requireLogin();
        if (!self::hasRole(...$roles)) { http_response_code(403); View::render('errors/403', ['title' => 'Ruxsat yo‘q']); exit; }
    }
    public static function login(array $user): void {
        session_regenerate_id(true); // kirishda sessiya ID yangilanadi (§5.5)
        unset($user['password_hash']);
        $_SESSION['user'] = $user;
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    public static function logout(): void { $_SESSION = []; session_destroy(); }
}
