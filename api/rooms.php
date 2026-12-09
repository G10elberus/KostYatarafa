<?php
require __DIR__ . '/bootstrap.php';

if (!$pdo) {
    apiRespond(503, ['error' => 'Database belum terhubung. Aktifkan MySQL di XAMPP dan impor database.sql lewat phpMyAdmin.']);
}

try {
    $statement = $pdo->query(
        'SELECT name, location, price_per_month, facilities FROM rooms WHERE is_available = 1 ORDER BY id'
    );
    apiRespond(200, ['rooms' => $statement->fetchAll()]);
} catch (PDOException $exception) {
    apiRespond(503, ['error' => 'Data kos belum tersedia. Pastikan database.sql sudah diimpor lewat phpMyAdmin.']);
}
