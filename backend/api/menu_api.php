<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../models/Menu.php';

try {
    $menu = new Menu();
    $kategori = $_GET['kategori'] ?? null;

    if ($kategori) {
        $stmt = $menu->getByKategori($kategori);
        $data = $stmt;
    } else {
        $data = $menu->all();
    }

    echo json_encode(['status' => 'ok', 'data' => $data]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
