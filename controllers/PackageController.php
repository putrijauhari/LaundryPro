<?php
require_once __DIR__ . '/../config/database.php';

function getPackages(): array
{
    initSchema();
    $connection = getConnection();
    $result = $connection->query('SELECT id, name, price_per_kg, description FROM packages ORDER BY id');
    $packages = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    $connection->close();

    return $packages;
}
