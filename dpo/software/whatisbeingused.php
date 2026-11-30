<?php
// MagentaTretung
// Database Selection Configuration

// Automatic or Setup Configuration
$AutomaticallyConfigured = false;
$ConfiguredInSetup = false;

// Database selection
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

// Database configuration file paths
$mariaDBPath    = __DIR__ . '/mariadb.php';
$mySQLPath      = __DIR__ . '/mysql.php';
$postgreSQLPath = __DIR__ . '/postgresql.php';
$SQLitePath     = __DIR__ . '/sqlite.php';
$SQLsrvPath     = __DIR__ . '/sqlserver.php';
?>
