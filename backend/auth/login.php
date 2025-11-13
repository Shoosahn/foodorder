<?php
// backend/auth/login.php
header('Content-Type: application/json; charset=utf-8');
session_start();
require_once __DIR__ . '/../database/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['status'=>'error','message'=>'Method not allowed']);
    exit;
}

$user = trim($_POST['user'] ?? '');
$password = $_POST['password'] ?? '';

if ($user === '' || $password === '') {
    http_response_code(400);
    echo json_encode(['status'=>'error','message'=>'Semua field wajib diisi']);
    exit;
}

$pdo = Database::getInstance()->getConnection();
$stmt = $pdo->prepare("SELECT id, username, password, role FROM users WHERE username = ? OR email = ?");
$stmt->execute([$user, $user]);
$u = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$u || !password_verify($password, $u['password'])) {
    http_response_code(401);
    echo json_encode(['status'=>'error','message'=>'Login gagal']);
    exit;
}

// Set session
$_SESSION['user_id'] = $u['id'];
$_SESSION['username'] = $u['username'];
$_SESSION['role'] = $u['role'] ?? 'user'; // default ke 'user' jika kosong

// Kirim role juga agar JS bisa redirect otomatis
echo json_encode([
    'status' => 'ok',
    'message' => 'Login berhasil',
    'role' => $_SESSION['role']
]);
