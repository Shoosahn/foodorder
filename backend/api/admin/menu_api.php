<?php
// admin/menu_api.php
session_start();
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../../models/Menu.php';

// Cek login & role
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'admin') {
    http_response_code(403);
    echo json_encode(['status' => 'error', 'message' => 'Akses ditolak. Hanya admin yang bisa mengakses.']);
    exit;
}

$menu = new Menu();
$uploadDir = __DIR__ . '/../../uploads/';

try {
    $method = $_SERVER['REQUEST_METHOD'];

    switch ($method) {
        case 'GET':
            $kategori = $_GET['kategori'] ?? null;
            $data = $kategori ? $menu->getByKategori($kategori) : $menu->all();
            echo json_encode(['status' => 'ok', 'data' => $data]);
            break;

        case 'POST':
            // Periksa data wajib
            if (!isset($_POST['nama'], $_POST['harga'], $_POST['stok'], $_POST['kategori'])) {
                http_response_code(400);
                echo json_encode(['status'=>'error','message'=>'Data tidak lengkap']);
                exit;
            }

            $id = $_POST['id'] ?? null; // Ada id = edit, tidak ada = create
            $data = [
                'nama' => $_POST['nama'],
                'harga' => $_POST['harga'],
                'stok' => $_POST['stok'],
                'kategori' => $_POST['kategori'],
                'gambar' => null
            ];

            // Upload gambar jika ada
            if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === UPLOAD_ERR_OK) {
                $tmpName = $_FILES['gambar']['tmp_name'];
                $originalName = basename($_FILES['gambar']['name']);
                $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
                $allowed = ['jpg','jpeg','png','gif'];

                if (!in_array($ext, $allowed)) {
                    echo json_encode(['status'=>'error','message'=>'Tipe file tidak diizinkan']);
                    exit;
                }

                $gambarName = basename($_FILES['gambar']['name']);
                move_uploaded_file($tmpName, $uploadDir . $gambarName);
                $data['gambar'] = $gambarName;
            }

            if ($id) {
                // UPDATE
                $success = $menu->update($id, $data);
                echo json_encode($success ? ['status'=>'ok','message'=>'Menu berhasil diupdate'] : ['status'=>'error','message'=>'Gagal update menu']);
            } else {
                // CREATE
                if (!$data['gambar']) $data['gambar'] = 'placeholder.png'; // default gambar
                $success = $menu->create($data);
                echo json_encode($success ? ['status'=>'ok','message'=>'Menu berhasil dibuat'] : ['status'=>'error','message'=>'Gagal membuat menu']);
            }
            break;

        case 'DELETE':
            $input = json_decode(file_get_contents('php://input'), true);
            if (!$input || !isset($input['id'])) {
                http_response_code(400);
                echo json_encode(['status'=>'error','message'=>'ID menu tidak ditemukan']);
                exit;
            }

            $success = $menu->delete($input['id']);
            echo json_encode($success ? ['status'=>'ok','message'=>'Menu berhasil dihapus'] : ['status'=>'error','message'=>'Gagal hapus menu']);
            break;

        default:
            http_response_code(405);
            echo json_encode(['status'=>'error','message'=>'Method tidak diizinkan']);
            break;
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['status'=>'error','message'=>$e->getMessage()]);
}
