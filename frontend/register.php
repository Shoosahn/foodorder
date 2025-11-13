<?php
session_start();
require_once __DIR__ . '/../backend/database/config.php'; // ganti path sesuai struktur kamu

// Jika user sudah login, arahkan ke menu
if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
  header("Location: menu.php");
  exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $username = trim($_POST['username'] ?? '');
  $email = trim($_POST['email'] ?? '');
  $password = trim($_POST['password'] ?? '');

  if ($username === '' || $email === '' || $password === '') {
    echo json_encode(['status' => 'error', 'message' => 'Semua kolom harus diisi.']);
    exit;
  }

  // Cek apakah username atau email sudah ada
  $stmt = $conn->prepare("SELECT id FROM user WHERE username = ? OR email = ?");
  $stmt->execute([$username, $email]);
  $existing = $stmt->fetch(PDO::FETCH_ASSOC);

  if ($existing) {
    echo json_encode(['status' => 'error', 'message' => 'Username atau email sudah terdaftar.']);
    exit;
  }

  // Hash password dan simpan
  $hashed = password_hash($password, PASSWORD_DEFAULT);
  $stmt = $conn->prepare("INSERT INTO user (username, email, password) VALUES (?, ?, ?)");

  if ($stmt->execute([$username, $email, $hashed])) {
    echo json_encode(['status' => 'ok']);
  } else {
    echo json_encode(['status' => 'error', 'message' => 'Gagal menyimpan ke database.']);
  }
  exit;
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Register - FoodOrder</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center justify-content-center" style="min-height:100vh;">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-6">
        <div class="card p-4 shadow-sm">
          <h4 class="mb-3 text-center">Daftar Akun Baru</h4>
          <form id="form" method="POST">
            <div class="mb-2">
              <input name="username" class="form-control" placeholder="Username" required>
            </div>
            <div class="mb-2">
              <input name="email" type="email" class="form-control" placeholder="Email" required>
            </div>
            <div class="mb-3">
              <input name="password" type="password" class="form-control" placeholder="Password" required>
            </div>
            <button class="btn btn-danger w-100" type="submit">Daftar</button>
            <div class="mt-3 text-center">
              <a href="login.php">Sudah punya akun? Login</a>
            </div>
          </form>
          <div id="msg" class="mt-3"></div>
        </div>
      </div>
    </div>
  </div>

<script src="js/register.js"></script>
</body>
</html>
