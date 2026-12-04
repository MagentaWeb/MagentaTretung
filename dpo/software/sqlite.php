<?php
// Database Usage: SQLite

declare(strict_types=1);

$database = getenv('MAGENTATRETUNG_DB_PATH')
    ?: dirname(__DIR__) . '/storage/magentatretung.sqlite';

$directory = dirname($database);

if (!is_dir($directory)) {
    throw new RuntimeException(
        'SQLite directory does not exist: ' . $directory
    );
}

if (!is_writable($directory)) {
    throw new RuntimeException(
        'SQLite directory is not writable: ' . $directory
    );
}

$dsn = 'sqlite:' . $database;

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

$pdo = new PDO($dsn, null, null, $options);

$pdo->exec('PRAGMA foreign_keys = ON');
$pdo->exec('PRAGMA journal_mode = WAL');
$pdo->exec('PRAGMA busy_timeout = 5000');

return $pdo;
