<?php
session_start();
require_once __DIR__ . '/../backend/database/config.php'; // koneksi database

// Jika sudah login, redirect sesuai role
if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
    $role = $_SESSION['role'] ?? 'user';
    if ($role === 'admin') {
        header("Location: ../frontend/admin/dashboard.php");
    } else {
        header("Location: /menu.php");
    }
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $input_user = trim($_POST['user'] ?? '');
    $input_pass = trim($_POST['password'] ?? '');

    if ($input_user === '' || $input_pass === '') {
        echo json_encode(['status' => 'error', 'message' => 'Mohon isi semua kolom.']);
        exit;
    }

    // Gunakan PDO
    $stmt = $conn->prepare("SELECT id, username, email, password, role FROM user WHERE username = ? OR email = ?");
    $stmt->execute([$input_user, $input_user]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user) {
        if (password_verify($input_pass, $user['password'])) {
            $_SESSION['logged_in'] = true;
            $_SESSION['username'] = $user['username'];
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role'] = $user['role'] ?? 'user'; // simpan role

            echo json_encode([
                'status' => 'ok',
                'role' => $_SESSION['role'] // kirim role ke JS untuk redirect
            ]);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Password salah.']);
        }
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Username atau email tidak ditemukan.']);
    }

    exit;
}
?>

<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Login - FoodOrder</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center justify-content-center" style="min-height:100vh;">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-5">
        <div class="card p-4 shadow-sm">
          <h4 class="mb-3 text-center">Login</h4>
          <form id="form" method="POST">
            <div class="mb-2">
              <input name="user" class="form-control" placeholder="Username atau Email" required>
            </div>
            <div class="mb-3">
              <input name="password" type="password" class="form-control" placeholder="Password" required>
            </div>
            <button class="btn btn-danger w-100" type="submit">Login</button>
            <div class="mt-3 text-center">
              <a href="register.php">Belum punya akun? Daftar</a>
            </div>
          </form>
          <div id="msg" class="mt-3"></div>
        </div>
      </div>
    </div>
  </div>

<script src="js/login.js"></script>
</body>
</html>
