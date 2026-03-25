<?php

declare(strict_types=1);

require_once __DIR__ . '/../config.php';

function db(): PDO
{
    static $pdo = null;

    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $pdo = new PDO(DB_DSN, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);

    return $pdo;
}

function migrateDatabase(): void
{
    $sql = file_get_contents(__DIR__ . '/../database/schema.sql');
    if ($sql === false) {
        throw new RuntimeException('تعذر قراءة ملف قاعدة البيانات.');
    }

    db()->exec($sql);

    $check = db()->query("SELECT COUNT(*) AS c FROM users")->fetch();
    if ((int) $check['c'] === 0) {
        $seed = db()->prepare('INSERT INTO users (full_name, email, password_hash, role, phone) VALUES (?, ?, ?, ?, ?)');
        $seed->execute(['مدير النظام', 'admin@embalor.com', password_hash('Admin@123', PASSWORD_DEFAULT), 'admin', '000000000']);
        $seed->execute(['عامل الإنتاج', 'worker@embalor.com', password_hash('Worker@123', PASSWORD_DEFAULT), 'worker', '000000001']);
        $seed->execute(['مصمم الشركة', 'designer@embalor.com', password_hash('Designer@123', PASSWORD_DEFAULT), 'designer', '000000002']);
    }
}
