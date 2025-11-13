<?php
// backend/api/cek_login.php
session_start();
header('Content-Type: application/json; charset=utf-8');

// Jika sudah login, session user_id harus ada
if (isset($_SESSION['user_id'])) {
    // Pastikan role tersedia, default ke 'user' jika tidak ada
    $role = $_SESSION['role'] ?? 'pelanggan';

    echo json_encode([
        'logged_in' => true,
        'user' => [
            'id' => $_SESSION['user_id'],
            'username' => $_SESSION['username'] ?? null,
            'role' => $role
        ]
    ]);
} else {
    echo json_encode([
        'logged_in' => false
    ]);
}
