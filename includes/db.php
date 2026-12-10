<?php
// Liga à base de dados com PDO (a forma segura de falar com o MySQL em PHP).
function db(): PDO {
    static $pdo = null;
    if ($pdo) return $pdo;

    $dsn = getenv('HOSPITALAR_DSN'); // só usado nos testes automáticos
    if ($dsn) {
        $pdo = new PDO($dsn);
    } else {
        $c = require __DIR__ . '/config.php';
        $pdo = new PDO("mysql:host={$c['host']};dbname={$c['nome']};charset=utf8mb4", $c['user'], $c['pass']);
    }
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    return $pdo;
}
