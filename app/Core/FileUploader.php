<?php
// app/Core/FileUploader.php — fayl yuklash xavfsizligi (§5.7): hajm + kengaytma + MIME tekshiruvi, tasodifiy nom, public'dan tashqarida saqlash
declare(strict_types=1);

class FileUploader {
    public static function store(array $file, array $cfg): array {
        // => ['stored_name','original_name','mime','size','kind'] yoki xato
        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) return ['error' => 'Fayl yuklanmadi (kod: ' . ($file['error'] ?? '?') . ').'];
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
        $map = [
            'jpg' => ['image/jpeg', 'image', $cfg['max_image']], 'jpeg' => ['image/jpeg', 'image', $cfg['max_image']],
            'png' => ['image/png', 'image', $cfg['max_image']], 'webp' => ['image/webp', 'image', $cfg['max_image']],
            'pdf' => ['application/pdf', 'pdf', $cfg['max_pdf']],
            'mp4' => ['video/mp4', 'video', $cfg['max_video']],
        ];
        if (!isset($map[$ext])) return ['error' => 'Ruxsat etilgan fayl turlari: JPG, PNG, WEBP, PDF, MP4.'];
        [$allowedMime, $kind, $limit] = $map[$ext];
        if ($mime !== $allowedMime) return ['error' => "Fayl turi va kengaytmasi mos emas (aniqlangan MIME: $mime)."];
        if ($file['size'] > $limit) return ['error' => 'Fayl hajmi limitdan oshgan (' . round($limit/1048576,1) . ' MB).'];
        if ($file['size'] === 0) return ['error' => 'Bo‘sh fayl qabul qilinmaydi.'];
        $stored = bin2hex(random_bytes(16)) . '.' . $ext; // server tasodifiy nom beradi, foydalanuvchi nomi faqat ma'lumot sifatida saqlanadi
        $destDir = rtrim($cfg['upload_dir'], '/') . '/' . $kind;
        if (!is_dir($destDir)) mkdir($destDir, 0775, true);
        if (!move_uploaded_file($file['tmp_name'], $destDir . '/' . $stored)) return ['error' => 'Faylni saqlashda xato yuz berdi.'];
        return ['stored_name' => $stored, 'original_name' => $file['name'], 'mime' => $mime, 'size' => (int)$file['size'], 'kind' => $kind, 'path' => $destDir . '/' . $stored];
    }
    public static function delete(array $cfg, array $row): void {
        $p = rtrim($cfg['upload_dir'],'/') . '/' . $row['kind'] . '/' . basename($row['stored_name']);
        if (is_file($p)) unlink($p);
    }
}
