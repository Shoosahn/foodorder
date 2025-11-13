<?php
// --- Perbaikan: matikan warning/notices supaya tidak mengganggu JSON ---
error_reporting(0);
ini_set('display_errors', 0);

header('Content-Type: application/json; charset=utf-8');
session_start();

// Pastikan user login
if (empty($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['status'=>'error', 'message'=>'Harus login terlebih dahulu']);
    exit;
}

$userId = $_SESSION['user_id'] ?? null;

// --- Pastikan path ke config.php benar ---
require_once __DIR__ . '/../database/config.php';

try {
    // --- Pastikan Database::getInstance()->getConnection() mengembalikan PDO ---
    $pdo = Database::getInstance()->getConnection();

    // Ambil semua pesanan user yang login, urut dari terbaru
    $stmt = $pdo->prepare("SELECT id, total, status, dibuat_pada FROM pesanan WHERE id_pengguna=? ORDER BY dibuat_pada DESC");
    $stmt->execute([$userId]);
    $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // --- Selalu encode array kosong jika tidak ada data ---
    echo json_encode([
        'status' => 'ok',
        'orders' => $orders ?: []
    ]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'status' => 'error',
        'message' => 'Terjadi kesalahan server'
    ]);
}
