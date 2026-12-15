<?php
// app/Core/View.php — View: HTML chiqaradi. Bu yerda SQL so'rovi YOZILMAYDI (§5.2)
declare(strict_types=1);

class View {
    public static function render(string $template, array $data = []): void {
        extract($data, EXTR_SKIP);
        $contentFile = __DIR__ . '/../Views/' . $template . '.php';
        if (!file_exists($contentFile)) { http_response_code(500); exit('View topilmadi: ' . h($template)); }
        $user = Auth::user();
        ob_start(); require $contentFile; $content = ob_get_clean();
        require __DIR__ . '/../Views/layout.php';
    }
}
