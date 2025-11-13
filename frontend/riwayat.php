<?php
session_start();
if(empty($_SESSION['user_id'])) { header('Location: login.php'); exit; }
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Riwayat Pesanan</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="css/riwayat.css">
</head>
<body>
<div class="container py-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Riwayat Pesanan</h3>
    <a href="menu.php" class="btn btn-outline-primary">Kembali ke Menu</a>
  </div>
  <table class="table table-bordered" id="table-orders">
    <thead class="table-light">
      <tr>
        <th>ID</th>
        <th>Total (Rp)</th>
        <th>Status</th>
        <th>Tanggal</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody></tbody>
  </table>
</div>
<script src="js/riwayat.js"></script>
</body>
</html>
