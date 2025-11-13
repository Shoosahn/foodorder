<?php
header('Content-Type: application/json; charset=utf-8');
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['status'=>'error','message'=>'Method not allowed']);
    exit;
}

// Pastikan login
if (empty($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['status'=>'error','message'=>'Silakan login terlebih dahulu']);
    exit;
}

// Ambil data dari frontend
$raw = file_get_contents('php://input');
$data = json_decode($raw, true);

if (!isset($data['items']) || !is_array($data['items']) || count($data['items'])===0) {
    http_response_code(400);
    echo json_encode(['status'=>'error','message'=>'Items tidak valid']);
    exit;
}

require_once __DIR__ . '/../models/Order.php';

try {
    $order = new Order();
    $orderId = $order->createOrder((int)$_SESSION['user_id'], $data['items']);
    echo json_encode(['status'=>'ok','order_id'=>$orderId]);
} catch (Exception $e) {
    http_response_code(400);
    echo json_encode(['status'=>'error','message'=>$e->getMessage()]);
}
