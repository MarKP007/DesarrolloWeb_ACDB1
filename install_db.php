<?php

$config = require __DIR__ . '/config/database.php';
$sqlFile = __DIR__ . '/sql/schema.sql';
$sql = file_get_contents($sqlFile);

try {
    $pdo = new PDO(
        "mysql:host={$config['host']};charset=utf8mb4",
        $config['user'],
        $config['pass'],
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );

    foreach (array_filter(array_map('trim', explode(';', $sql))) as $query) {
        if ($query !== '') {
            $pdo->exec($query);
        }
    }

    echo "Base de datos creada correctamente.\n";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
    echo "Edita config/database.php con tu usuario y contraseña de MySQL.\n";
    exit(1);
}
