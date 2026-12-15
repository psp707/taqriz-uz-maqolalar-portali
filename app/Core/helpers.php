<?php
// app/Core/helpers.php — umumiy yordamchi funksiyalar (XSS himoyasi shu yerda: h())
declare(strict_types=1);

function h(?string $s): string { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function url(string $path = ''): string { return '/' . ltrim($path, '/'); }
function redirect(string $path): void { header('Location: ' . url($path)); exit; }
function slugify(string $s): string {
    $s = mb_strtolower($s, 'UTF-8');
    $map = ["\u{2018}"=>"", "\u{2019}"=>"", "\u{02BB}"=>"", "\u{02BC}"=>"", "\u{0060}"=>"", "'"=>"", "\u{00AB}"=>"-", "\u{00BB}"=>"-"]; $s = strtr($s, $map); $s = str_replace(["sh","ch"],["sh","ch"],$s);
    $s = strtr($s, $map);
    $s = preg_replace('/[^a-z0-9]+/u', '-', $s);
    return trim((string)$s, '-');
}
function readingTime(string $text): int { // JS dagi hisoblashning serverdagi aksi (§5.1: holatni hisoblash)
    $w = count(preg_split('/\s+/u', trim(strip_tags($text))) ?: []);
    return max(1, (int)ceil($w / 200));
}
function wordCount(string $text): int { return count(preg_split('/\s+/u', trim(strip_tags($text))) ?: []); }
function statusLabel(string $s): string {
    return ['draft'=>'Qoralama','in_review'=>'Taqrizda','revision_needed'=>'Tuzatish kerak','accepted'=>'Qabul qilindi','rejected'=>'Rad etildi','published'=>'Nashr qilindi','archived'=>'Arxivlandi'][$s] ?? $s;
}
function statusBadge(string $s): string {
    $cls = ['draft'=>'muted','in_review'=>'warning','revision_needed'=>'warning','accepted'=>'info','rejected'=>'error','published'=>'success','archived'=>'muted'][$s] ?? 'muted';
    return '<span class="badge badge-'.$cls.'">'.h(statusLabel($s)).'</span>';
}
function flash(string $key, ?string $msg = null) {
    if ($msg !== null) { $_SESSION['flash_'.$key] = $msg; return null; }
    $v = $_SESSION['flash_'.$key] ?? null; unset($_SESSION['flash_'.$key]); return $v;
}
function old(string $key, string $def = ''): string { return $_SESSION['old'][$key] ?? $def; }
function setOld(array $in): void { $_SESSION['old'] = $in; }
function clearOld(): void { unset($_SESSION['old']); }
function csrfToken(): string {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function csrfField(): string { return '<input type="hidden" name="_token" value="'.h(csrfToken()).'">'; }
function verifyCsrf(): void {
    if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['_token'] ?? '')) {
        http_response_code(419); exit('Xavfsizlik tokeni yaroqsiz (CSRF). Sahifani yangilab qayta urining.');
    }
}
function strLimit(string $s, int $n = 160): string {
    $s = trim(strip_tags($s));
    return mb_strlen($s) > $n ? mb_substr($s, 0, $n-1) . '…' : $s;
}
function cleanHtml(string $html): string { // faqat ruxsat etilgan teglar, atributlar (onclick/style) tozalanadi — XSS (§5.6/3)
    $h = strip_tags($html, '<p><h2><h3><ul><ol><li><strong><em><blockquote><br>');
    return preg_replace('/<(\/?)(p|h2|h3|ul|ol|li|strong|em|blockquote|br)\b[^>]*>/i', '<$1$2>', $h);
}
function formatDate(?string $d): string {
    if (!$d) return '—';
    $t = strtotime($d); return $t ? date('d.m.Y', $t) : $d;
}
