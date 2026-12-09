<?php
require __DIR__ . '/bootstrap.php';
apiRequirePost();

if (!$pdo) {
    apiRespond(503, ['error' => 'Database belum terhubung. Aktifkan MySQL di XAMPP dan impor database.sql lewat phpMyAdmin.']);
}

$data = apiReadJson();
$nameValue = $data['name'] ?? '';
$emailValue = $data['email'] ?? '';
$name = is_string($nameValue) ? trim($nameValue) : '';
$email = is_string($emailValue) ? trim($emailValue) : '';
$password = $data['password'] ?? '';
$confirmation = $data['password_confirmation'] ?? '';

if ($name === '' || strlen($name) > 100 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    apiRespond(422, ['error' => 'Masukkan nama dan email yang valid.']);
}
if (!is_string($password) || strlen($password) < 8) {
    apiRespond(422, ['error' => 'Kata sandi harus minimal 8 karakter.']);
}
if (!is_string($confirmation) || $password !== $confirmation) {
    apiRespond(422, ['error' => 'Konfirmasi kata sandi tidak cocok.']);
}

try {
    $statement = $pdo->prepare(
        'INSERT INTO users (name, email, password_hash) VALUES (:name, :email, :password_hash)'
    );
    $statement->execute([
        'name' => $name,
        'email' => $email,
        'password_hash' => password_hash($password, PASSWORD_DEFAULT),
    ]);

    session_regenerate_id(true);
    $_SESSION['user'] = [
        'id' => (int) $pdo->lastInsertId(),
        'name' => $name,
        'email' => $email,
    ];
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

    apiRespond(201, [
        'user' => ['name' => $name],
        'csrf_token' => $_SESSION['csrf_token'],
    ]);
} catch (PDOException $exception) {
    if ($exception->getCode() === '23000') {
        apiRespond(409, ['error' => 'Email tersebut sudah terdaftar. Silakan login.']);
    }
    throw $exception;
}
