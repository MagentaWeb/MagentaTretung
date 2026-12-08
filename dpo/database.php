<?php
// Database Selection & Connection
declare(strict_types=1);

// MariaDB
$mariaDB    = false;
// MySQL
$mySQL      = false;
// PostgreSQL
$postgreSQL = false;
// SQLite
$SQLite     = false;
// Microsoft SQL Server
$SQLsrv     = false;

if ($mariaDB == true) {
    $host = getenv('MAGENTATRETUNG_DB_HOST') ?: '127.0.0.1';
    $port = getenv('MAGENTATRETUNG_DB_PORT') ?: '3306';
    $name = getenv('MAGENTATRETUNG_DB_NAME') ?: '';     // To be configured...
    $user = getenv('MAGENTATRETUNG_DB_USER') ?: '';     // To be configured...
    $pass = getenv('MAGENTATRETUNG_DB_PASSWORD') ?: ''; // To be configured...

    $dsn = "mysql:host={$host};port={$port};dbname={$name};charset=utf8mb4";

    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];

    return new PDO($dsn, $user, $pass, $options);
} elseif ($mySQL == true) {
    $host = getenv('MAGENTATRETUNG_DB_HOST') ?: '127.0.0.1';
    $port = getenv('MAGENTATRETUNG_DB_PORT') ?: '3306';
    $name = getenv('MAGENTATRETUNG_DB_NAME') ?: '';     // To be configured...
    $user = getenv('MAGENTATRETUNG_DB_USER') ?: '';     // To be configured...
    $pass = getenv('MAGENTATRETUNG_DB_PASSWORD') ?: ''; // To be configured...

    $dsn = "mysql:host={$host};port={$port};dbname={$name};charset=utf8mb4";

    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];

    return new PDO($dsn, $user, $pass, $options);
} elseif ($postgreSQL == true) {
    $host = getenv('MAGENTATRETUNG_DB_HOST') ?: '127.0.0.1';
    $port = getenv('MAGENTATRETUNG_DB_PORT') ?: '5432';
    $name = getenv('MAGENTATRETUNG_DB_NAME') ?: '';     // To be configured...
    $user = getenv('MAGENTATRETUNG_DB_USER') ?: '';     // To be configured...
    $pass = getenv('MAGENTATRETUNG_DB_PASSWORD') ?: ''; // To be configured...

    $dsn = "pgsql:host={$host};port={$port};dbname={$name}";

    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];

    return new PDO($dsn, $user, $pass, $options);
} elseif ($SQLite == true) {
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
} elseif ($SQLsrv == true) {
    $host = getenv('MAGENTATRETUNG_DB_HOST') ?: '127.0.0.1';
    $port = getenv('MAGENTATRETUNG_DB_PORT') ?: '1433';
    $name = getenv('MAGENTATRETUNG_DB_NAME') ?: '';     // To be configured...
    $user = getenv('MAGENTATRETUNG_DB_USER') ?: '';     // To be configured...
    $pass = getenv('MAGENTATRETUNG_DB_PASSWORD') ?: ''; // To be configured...

    $dsn = "sqlsrv:Server={$host},{$port};Database={$name};Encrypt=true;TrustServerCertificate=false";

    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];

    return new PDO($dsn, $user, $pass, $options);
} else {
    throw new Exception("Error: No database is selected or it was wrongly configured", 1);
}
?>
