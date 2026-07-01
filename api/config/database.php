<?php

declare(strict_types=1);

require_once __DIR__ . '/../core/Env.php';

$projectRoot = dirname(__DIR__, 2);
Env::load($projectRoot);

$database = Env::get('DB_NAME', 'quan_ly_sinh_vien');
$charset = Env::get('DB_CHARSET', 'utf8mb4');
$dsn = Env::get('DB_DSN');

if ($dsn === null) {
    $socket = Env::get('DB_SOCKET');
    if ($socket !== null) {
        $dsn = sprintf(
            'mysql:unix_socket=%s;dbname=%s;charset=%s',
            $socket,
            $database,
            $charset
        );
    } else {
        $host = Env::get('DB_HOST', '127.0.0.1');
        $port = Env::get('DB_PORT', '3306');
        $dsn = sprintf(
            'mysql:host=%s;port=%s;dbname=%s;charset=%s',
            $host,
            $port,
            $database,
            $charset
        );
    }
}

return [
    'dsn' => $dsn,
    'username' => Env::get('DB_USER', 'root'),
    'password' => Env::get('DB_PASS', ''),
];
