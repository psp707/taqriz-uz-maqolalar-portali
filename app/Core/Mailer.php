<?php
// app/Core/Mailer.php — aloqa xabarini sozlangan manzilga yuborish (§5.8). Xat yuborilmasa ham xabar bazada saqlanadi.
declare(strict_types=1);

class Mailer {
    public static function sendContact(array $cfg, array $msg): string {
        $to = $cfg['admin_mail']; // qabul qiluvchi server sozlamasida — foydalanuvchi o'zgartira olmaydi
        $subject = '=?UTF-8?B?' . base64_encode('Yangi aloqa xabari: ' . ($msg['subject'] ?: 'Mavzusiz')) . '?=';
        $body = "Ism: {$msg['name']}\nEmail: {$msg['email']}\n\n{$msg['message']}";
        $headers = 'From: no-reply@' . (parse_url($cfg['app_url'], PHP_URL_HOST) ?: 'localhost') . "\r\nContent-Type: text/plain; charset=UTF-8";
        $ok = @mail($to, $subject, $body, $headers);
        error_log('Aloqa maili ' . ($ok ? 'yuborildi' : 'YUBORILMADI (SMTP sozlanmagan bo‘lishi mumkin)') . ' -> ' . $to . ' | mavzu: ' . ($msg['subject'] ?? ''));
        return $ok ? 'sent' : 'failed';
    }
}
