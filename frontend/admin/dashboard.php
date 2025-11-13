<?php
session_start();

// Batasi akses hanya untuk admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Dashboard Admin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background-color: #f8f9fa; }
    .card { border-radius: .5rem; }
  </style>
</head>
<body class="p-4">
  <div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h2>Dashboard Admin</h2>
      <div>
        <a href="../welcome.php" class="btn btn-outline-danger btn-sm">Logout</a>
      </div>
    </div>

    <div class="card shadow-sm mb-4">
      <div class="card-body">
        <div class="d-flex justify-content-between mb-3">
          <h5>Daftar Menu</h5>
          <button class="btn btn-primary btn-sm" onclick="showForm()">+ Tambah Menu</button>
        </div>

        <div class="table-responsive">
          <table class="table table-bordered align-middle">
            <thead class="table-light">
              <tr>
                <th>ID</th>
                <th>Nama</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Kategori</th>
                <th>Gambar</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody id="menuTable">
              <tr><td colspan="7" class="text-center text-muted">Memuat data...</td></tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal Form -->
  <div class="modal fade" id="menuModal" tabindex="-1">
    <div class="modal-dialog">
      <div class="modal-content">
        <form id="menuForm" enctype="multipart/form-data">
          <div class="modal-header">
            <h5 class="modal-title" id="modalTitle">Tambah Menu</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body">
            <input type="hidden" id="menuId">
            <div class="mb-2">
              <label>Nama</label>
              <input type="text" id="nama" class="form-control" required>
            </div>
            <div class="mb-2">
              <label>Harga</label>
              <input type="number" id="harga" class="form-control" required>
            </div>
            <div class="mb-2">
              <label>Stok</label>
              <input type="number" id="stok" class="form-control" required>
            </div>
            <div class="mb-2">
              <label>Kategori</label>
              <select id="kategori" class="form-select" required>
                <option value="">-- Pilih Kategori --</option>
                <option value="Makanan">Makanan</option>
                <option value="Minuman">Minuman</option>
              </select>
            </div>
            <div class="mb-2">
              <label>Gambar</label>
              <input type="file" id="gambar" class="form-control" accept="image/*">
              <small class="text-muted">Biarkan kosong jika tidak ingin mengubah gambar</small>
            </div>
          </div>
          <div class="modal-footer">
            <button class="btn btn-primary" type="submit">Simpan</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    const table = document.getElementById('menuTable');
    const modal = new bootstrap.Modal(document.getElementById('menuModal'));
    const form = document.getElementById('menuForm');
    const idInput = document.getElementById('menuId');
    const nama = document.getElementById('nama');
    const harga = document.getElementById('harga');
    const stok = document.getElementById('stok');
    const kategori = document.getElementById('kategori');
    const gambar = document.getElementById('gambar');

    async function loadMenu() {
      try {
        const res = await fetch('../../backend/api/admin/menu_api.php');
        const j = await res.json();
        if (j.status !== 'ok') throw new Error(j.message);
        table.innerHTML = j.data.map(m => `
          <tr>
            <td>${m.id}</td>
            <td>${m.nama}</td>
            <td>Rp ${Number(m.harga).toLocaleString('id-ID')}</td>
            <td>${m.stok}</td>
            <td>${m.kategori}</td>
            <td>
              ${m.gambar ? `<img src="../../uploads/${m.gambar}" alt="${m.nama}" width="60">` : '<small class="text-muted">-</small>'}
            </td>
            <td>
              <button class="btn btn-sm btn-warning me-1" onclick='editMenu(${JSON.stringify(m)})'>Edit</button>
              <button class="btn btn-sm btn-danger" onclick='deleteMenu(${m.id})'>Hapus</button>
            </td>
          </tr>
        `).join('');
      } catch (err) {
        table.innerHTML = `<tr><td colspan="7" class="text-danger text-center">Gagal memuat data: ${err.message}</td></tr>`;
      }
    }

    function showForm() {
      form.reset();
      idInput.value = '';
      document.getElementById('modalTitle').textContent = 'Tambah Menu';
      modal.show();
    }

    function editMenu(m) {
      idInput.value = m.id;
      nama.value = m.nama;
      harga.value = m.harga;
      stok.value = m.stok;
      kategori.value = m.kategori;
      gambar.value = ''; // file input selalu kosong
      document.getElementById('modalTitle').textContent = 'Edit Menu';
      modal.show();
    }

    form.addEventListener('submit', async e => {
      e.preventDefault();

      const formData = new FormData();
      if (idInput.value) formData.append('id', idInput.value);
      formData.append('nama', nama.value);
      formData.append('harga', harga.value);
      formData.append('stok', stok.value);
      formData.append('kategori', kategori.value);
      if (gambar.files.length > 0) {
        formData.append('gambar', gambar.files[0]);
      }

      const res = await fetch('../../backend/api/admin/menu_api.php', {
        method: 'POST',
        body: formData
      });

      const j = await res.json();
      alert(j.message);
      modal.hide();
      loadMenu();
    });

    async function deleteMenu(id) {
      if (!confirm('Yakin ingin menghapus menu ini?')) return;
      const res = await fetch('../../backend/api/admin/menu_api.php', {
        method: 'DELETE',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({id})
      });
      const j = await res.json();
      alert(j.message);
      loadMenu();
    }

    loadMenu();
  </script>
</body>
</html>
