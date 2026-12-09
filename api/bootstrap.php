<?php
session_start();

if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

require_once __DIR__ . '/../config/database.php';

function apiRespond($statusCode, array $data)
{
    http_response_code($statusCode);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data);
    exit;
}

function apiReadJson()
{
    $data = json_decode(file_get_contents('php://input'), true);
    return is_array($data) ? $data : [];
}

function apiRequirePost()
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('Allow: POST');
        apiRespond(405, ['error' => 'Metode permintaan tidak didukung.']);
    }

    $token = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    if (!hash_equals($_SESSION['csrf_token'], $token)) {
        apiRespond(400, ['error' => 'Sesi formulir tidak valid. Muat ulang halaman, lalu coba lagi.']);
    }
}

try {
    $pdo = getDatabaseConnection();
} catch (PDOException $exception) {
    $pdo = null;
}
