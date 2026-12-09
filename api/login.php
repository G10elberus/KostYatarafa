<?php
require __DIR__ . '/bootstrap.php';
apiRequirePost();

if (!$pdo) {
    apiRespond(503, ['error' => 'Database belum terhubung. Aktifkan MySQL di XAMPP dan impor database.sql lewat phpMyAdmin.']);
}

$data = apiReadJson();
$emailValue = $data['email'] ?? '';
$email = is_string($emailValue) ? trim($emailValue) : '';
$password = $data['password'] ?? '';

if (!filter_var($email, FILTER_VALIDATE_EMAIL) || !is_string($password) || $password === '') {
    apiRespond(422, ['error' => 'Masukkan email dan kata sandi yang valid.']);
}

$statement = $pdo->prepare('SELECT id, name, email, password_hash FROM users WHERE email = :email LIMIT 1');
$statement->execute(['email' => $email]);
$user = $statement->fetch();

if (!$user || !password_verify($password, $user['password_hash'])) {
    apiRespond(401, ['error' => 'Email atau kata sandi salah.']);
}

session_regenerate_id(true);
$_SESSION['user'] = [
    'id' => (int) $user['id'],
    'name' => $user['name'],
    'email' => $user['email'],
];
$_SESSION['csrf_token'] = bin2hex(random_bytes(32));

apiRespond(200, [
    'user' => ['name' => $user['name']],
    'csrf_token' => $_SESSION['csrf_token'],
]);
