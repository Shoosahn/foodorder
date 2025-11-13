<?php
session_start();
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
  header('Location: login.php');
  exit;
}
$username = $_SESSION['username'] ?? null;
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Menu - FoodOrder</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="css/menu.css">
  <style>
    .card-img { height:160px; object-fit:cover; }
    .cart-badge { position: absolute; top: -8px; right: -8px; }
  </style>
</head>
<body>
<header class="bg-danger text-white p-3"> 
  <div class="container d-flex justify-content-between align-items-center">
    <h1 class="h5 m-0">FoodOrder</h1>
    <div>
      <?php if($username): ?>
        <span class="me-3">Halo, <?=htmlspecialchars($username)?></span>
        <a class="btn btn-sm btn-light me-2" href="../backend/auth/logout.php">Logout</a>
        <a id="view-history" class="btn btn-sm btn-outline-light" href="#">Riwayat</a>
      <?php else: ?>
        <a class="btn btn-sm btn-light me-2" href="login.php">Login</a>
        <a class="btn btn-sm btn-outline-light" href="register.php">Daftar</a>
      <?php endif; ?>
    </div>
  </div>
</header>

<main class="container my-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="h4">Daftar Menu</h2>
    <div>
      <button id="view-cart" class="btn btn-outline-primary">Pesanan <span id="cart-count" class="badge bg-danger">0</span></button>
    </div>
  </div>
  <div id="menu-grid" class="row g-3"></div>
</main>

<!-- Cart modal -->
<div class="modal" tabindex="-1" id="cartModal">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header"><h5 class="modal-title">Pesanan</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
      <div class="modal-body">
        <div id="cart-items"></div>
        <div class="mt-3 text-end"><strong>Total: Rp <span id="cart-total">0</span></strong></div>
      </div>
      <div class="modal-footer">
        <button id="checkout" class="btn btn-danger">Checkout</button>
        <button class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="js/menu.js"></script>
<script>
  document.getElementById('view-history').addEventListener('click', function() {
    window.location.href = '../frontend/riwayat.php';
  });
</script>
<script src="js/logout.js"></script>
<script scr="js/riwayat.js"></script>
</body>
</html>
