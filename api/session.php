<?php
require __DIR__ . '/bootstrap.php';

$user = $_SESSION['user'] ?? null;
apiRespond(200, [
    'csrf_token' => $_SESSION['csrf_token'],
    'user' => $user ? ['name' => $user['name']] : null,
]);
