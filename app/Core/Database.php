<?php
// app/Core/Database.php — PDO orqali MySQLga ulanish (talab: §5.3). SQLite faqat lokal demo uchun zaxira.
declare(strict_types=1);

class Database {
    private static ?PDO $pdo = null;
    public static function pdo(array $cfg): PDO {
        if (self::$pdo) return self::$pdo;
        $opt = [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, PDO::ATTR_EMULATE_PREPARES => false];
        try {
            if (($cfg['db_driver'] ?? 'mysql') === 'sqlite') {
                $file = $cfg['db_file'];
                $new = !file_exists($file) || filesize($file) === 0;
                self::$pdo = new PDO('sqlite:' . $file, null, null, $opt);
                self::$pdo->exec('PRAGMA foreign_keys = ON');
                if ($new) self::initSqlite(self::$pdo);
            } else {
                $dsn = "mysql:host={$cfg['db_host']};port={$cfg['db_port']};dbname={$cfg['db_name']};charset=utf8mb4";
                self::$pdo = new PDO($dsn, $cfg['db_user'], $cfg['db_pass'], $opt);
            }
        } catch (PDOException $e) {
            error_log('DB xatosi: ' . $e->getMessage());
            http_response_code(500);
            exit('Maʼlumotlar bazasiga ulanib bo‘lmadi. config/config.php va bazani tekshiring (echo: ' . $e->getMessage() . ')');
        }
        return self::$pdo;
    }
    private static function initSqlite(PDO $pdo): void { // demo rejim: schema_sqlite.sql + seed.sql (MySQLga xos SET qatorlari olib tashlanadi)
        $root = __DIR__ . '/../..';
        $pdo->exec((string)file_get_contents($root . '/database/schema_sqlite.sql'));
        $seed = (string)file_get_contents($root . '/database/seed.sql');
        $seed = preg_replace('/^\s*(SET|USE|CREATE DATABASE|DROP DATABASE).*$/mi', '', $seed);
        $seed = preg_replace('/^\s*--.*$/m', '', $seed); // izoh qatorlari INSERTni yashirib qolmasligi uchun
        $seed = str_replace('`', '"', $seed);
        $seed = str_replace('NOW()', 'CURRENT_TIMESTAMP', $seed); // MySQL seed.sql ni sqlite demo'da ham ishlatish
        foreach (array_filter(array_map('trim', explode(";\n", $seed))) as $stmt) {
            if ($stmt !== '' && !str_starts_with($stmt, '--')) $pdo->exec($stmt);
        }
    }
}
