<?php

declare(strict_types=1);

require_once __DIR__ . '/../api/core/Env.php';

$projectRoot = dirname(__DIR__);
Env::load($projectRoot);

$schemaPath = $projectRoot . '/database/schema.sql';
if (!is_file($schemaPath)) {
    fwrite(STDERR, "Khong tim thay file schema: {$schemaPath}\n");
    exit(1);
}

$host = Env::get('DB_HOST', '127.0.0.1');
$port = Env::get('DB_PORT', '3306');
$user = Env::get('DB_USER', 'root');
$pass = Env::get('DB_PASS', '');
$charset = Env::get('DB_CHARSET', 'utf8mb4');

$adminDsn = sprintf('mysql:host=%s;port=%s;charset=%s', $host, $port, $charset);

try {
    $pdo = new PDO($adminDsn, $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (Throwable $e) {
    fwrite(STDERR, "Khong the ket noi MySQL de import schema.\n");
    fwrite(STDERR, $e->getMessage() . "\n");
    exit(1);
}

$sql = file_get_contents($schemaPath);
if ($sql === false) {
    fwrite(STDERR, "Khong the doc schema SQL.\n");
    exit(1);
}

try {
    $pdo->exec($sql);
    fwrite(STDOUT, "Da import schema thanh cong vao database quan_ly_sinh_vien.\n");
} catch (Throwable $e) {
    fwrite(STDERR, "Import schema that bai.\n");
    fwrite(STDERR, $e->getMessage() . "\n");
    exit(1);
}
