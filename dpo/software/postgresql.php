<?php
// Database Usage: PostgreSQL

declare(strict_types=1);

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

?>
