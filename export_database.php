<?php

$database = __DIR__ . '/database/database.sqlite';
$output = __DIR__ . '/database_simpel.sql';

if (!file_exists($database)) {
    die("Database SQLite tidak ditemukan.\n");
}

$pdo = new PDO('sqlite:' . $database);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$tables = $pdo->query("
    SELECT name
    FROM sqlite_master
    WHERE type = 'table'
    AND name NOT LIKE 'sqlite_%'
    ORDER BY name
")->fetchAll(PDO::FETCH_COLUMN);

// Tabel yang strukturnya disimpan, tetapi datanya tidak diekspor.
$tablesWithoutData = [
    'users',
    'sessions',
    'password_reset_tokens',
    'cache',
    'cache_locks',
    'jobs',
    'job_batches',
    'failed_jobs',
];

$sql = "-- Database SIMPEL\n";
$sql .= "-- Export struktur dan data aplikasi\n\n";
$sql .= "PRAGMA foreign_keys=OFF;\n\n";

foreach ($tables as $table) {
    $safeTable = '"' . str_replace('"', '""', $table) . '"';

    $create = $pdo->query(
        "SELECT sql FROM sqlite_master
         WHERE type='table' AND name=" . $pdo->quote($table)
    )->fetchColumn();

    if (!$create) {
        continue;
    }

    $sql .= "DROP TABLE IF EXISTS $safeTable;\n";
    $sql .= $create . ";\n\n";

    if (in_array($table, $tablesWithoutData, true)) {
        continue;
    }

    $columns = $pdo->query(
        "PRAGMA table_info($safeTable)"
    )->fetchAll(PDO::FETCH_COLUMN, 1);

    $rows = $pdo->query(
        "SELECT * FROM $safeTable"
    )->fetchAll(PDO::FETCH_ASSOC);

    foreach ($rows as $row) {
        $columnNames = array_map(
            fn($column) => '"' . str_replace('"', '""', $column) . '"',
            $columns
        );

        $values = array_map(
            fn($value) => $value === null
                ? 'NULL'
                : $pdo->quote((string) $value),
            array_values($row)
        );

        $sql .= "INSERT INTO $safeTable (" .
            implode(', ', $columnNames) .
            ") VALUES (" . implode(', ', $values) . ");\n";
    }

    $sql .= "\n";
}

$sql .= "PRAGMA foreign_keys=ON;\n";

file_put_contents($output, $sql);

echo "Export database berhasil!\n";
echo "File: database_simpel.sql\n";
echo "Jumlah tabel: " . count($tables) . "\n";
