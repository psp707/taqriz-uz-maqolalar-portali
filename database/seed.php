<?php
// database/seed.php — demo foydalanuvchilarni password_hash() bilan (qayta) yaratish.
// Ishlatish (schema.sql importidan keyin, yoki seed.sql dagi hashlar amal qilmasa):
//   php database/seed.php
declare(strict_types=1);
$root = __DIR__ . '/..';
$CFG = require $root . '/config/config.php';
require $root . '/app/Core/helpers.php';
require_once $root . '/app/Core/Database.php';
$pdo = Database::pdo($CFG);
$users = [
    ['Abdulloh Abbosov', 'admin@taqriz.uz', 'admin123', 'admin'],
    ['Abdulloh Abbosov', 'editor@taqriz.uz', 'editor123', 'editor'],
    ['Abdulloh Abbosov', 'author@taqriz.uz', 'author123', 'author'],
    ['Abdulloh Abbosov', 'malika@taqriz.uz', 'author123', 'author'],
    ['Abdulloh Abbosov', 'sardor@taqriz.uz', 'author123', 'author'],
];
foreach ($users as [$name, $email, $pass, $role]) {
    $hash = password_hash($pass, PASSWORD_DEFAULT);
    if ($CFG['db_driver'] === 'sqlite') {
        $st = $pdo->prepare('INSERT INTO users (name,email,password_hash,role) VALUES (?,?,?,?) ON CONFLICT(email) DO UPDATE SET password_hash=excluded.password_hash, role=excluded.role');
    } else {
        $st = $pdo->prepare('INSERT INTO users (name,email,password_hash,role) VALUES (?,?,?,?) ON DUPLICATE KEY UPDATE password_hash=VALUES(password_hash), role=VALUES(role)');
    }
    $st->execute([$name, $email, $hash, $role]);
    echo "✅ $role — $email / $pass\n";
}
echo "Demo hisoblar tayyor.\n";
