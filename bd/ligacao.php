<?php
// Única ligação PDO utilizada no site e na administração.
$caminhoBd = __DIR__ . '/Croché.sqlite';
if (!is_file($caminhoBd)) {
    throw new RuntimeException('A base de dados não existe.');
}
$bd = new PDO('sqlite:' . $caminhoBd, null, null, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);
$bd->exec('PRAGMA foreign_keys = ON');
$bd->exec('PRAGMA busy_timeout = 5000');
