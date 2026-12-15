<?php
// config/config.php — muhit sozlamalari (maxfiy qiymatlar faqat ENV orqali beriladi, repoga yozilmaydi)
return [
    'app_name'    => 'Taqriz.uz — Ilmiy va ommabop maqolalar portali',
    'app_url'     => getenv('APP_URL') ?: 'http://localhost:8000',
    'admin_mail'  => getenv('ADMIN_MAIL') ?: 'admin@taqriz.uz',
    // DB_DRIVER: mysql (talab qilinadi) | sqlite (faqat lokal demo tekshiruv uchun)
    'db_driver'   => getenv('DB_DRIVER') ?: 'mysql',
    'db_host'     => getenv('DB_HOST') ?: '127.0.0.1',
    'db_port'     => getenv('DB_PORT') ?: '3306',
    'db_name'     => getenv('DB_NAME') ?: 'ilmiy_portal',
    'db_user'     => getenv('DB_USER') ?: 'root',
    'db_pass'     => getenv('DB_PASS') ?: '',
    'db_file'     => getenv('DB_FILE') ?: (__DIR__ . '/../storage/database.sqlite'),
    'debug'       => getenv('APP_DEBUG') === '1',
    'upload_dir'  => __DIR__ . '/../storage/uploads',
    'max_image'   => 2 * 1024 * 1024,    // 2 MB
    'max_pdf'     => 5 * 1024 * 1024,    // 5 MB
    'max_video'   => 20 * 1024 * 1024,   // 20 MB
];
