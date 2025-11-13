<?php
// backend/auth/register.php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../database/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405); echo json_encode(['status'=>'error','message'=>'Method not allowed']); exit;
}

$username = trim($_POST['username'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

if ($username==='' || $email==='' || $password==='') {
    http_response_code(400); echo json_encode(['status'=>'error','message'=>'Semua field wajib diisi']); exit;
}

$pdo = Database::getInstance()->getConnection();
try {
    // cek unik
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE username = ? OR email = ?");
    $stmt->execute([$username, $email]);
    if ($stmt->fetchColumn() > 0) {
        http_response_code(409);
        echo json_encode(['status'=>'error','message'=>'Username atau email sudah terpakai']);
        exit;
    }
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $ins = $pdo->prepare("INSERT INTO users (username,email,password,role) VALUES (?,?,?, 'customer')");
    $ins->execute([$username, $email, $hash]);
    echo json_encode(['status'=>'ok','message'=>'Registrasi berhasil']);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['status'=>'error','message'=>$e->getMessage()]);
}
