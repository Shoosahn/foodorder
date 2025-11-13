<?php
header('Content-Type: application/json; charset=utf-8');
session_start();

if (empty($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['status'=>'error', 'message'=>'Harus login terlebih dahulu']);
    exit;
}

$userId = $_SESSION['user_id'] ?? null;

$data = json_decode(file_get_contents('php://input'), true);
$orderId = $data['order_id'] ?? null;
$action = $data['action'] ?? null;

if (!$orderId || !in_array($action, ['dibayar','dibatalkan'])) {
    http_response_code(400);
    echo json_encode(['status'=>'error', 'message'=>'Data tidak valid']);
    exit;
}

require_once __DIR__ . '/../database/config.php';

try {
    $pdo = Database::getInstance()->getConnection();

    // Pastikan pesanan milik user ini
    $stmt = $pdo->prepare("SELECT * FROM pesanan WHERE id=? AND id_pengguna=?");
    $stmt->execute([$orderId, $userId]);
    $order = $stmt->fetch();

    if (!$order) {
        echo json_encode(['status'=>'error', 'message'=>'Pesanan tidak ditemukan']);
        exit;
    }

    // Update status pesanan
    $update = $pdo->prepare("UPDATE pesanan SET status=? WHERE id=?");
    $update->execute([$action, $orderId]);

    echo json_encode(['status'=>'ok', 'message'=>"Pesanan berhasil diubah menjadi '{$action}'"]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['status'=>'error','message'=>$e->getMessage()]);
}
