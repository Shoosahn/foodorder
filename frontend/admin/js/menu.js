const table = document.getElementById('menuTable');
const modal = new bootstrap.Modal(document.getElementById('menuModal'));
const form = document.getElementById('menuForm');
const idInput = document.getElementById('menuId');
const nama = document.getElementById('nama');
const harga = document.getElementById('harga');
const stok = document.getElementById('stok');
const kategori = document.getElementById('kategori');
const gambar = document.getElementById('gambar');
const btnTambahMenu = document.getElementById('btnTambahMenu');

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
        <td>${m.gambar ? `<img src="../../uploads/${m.gambar}" width="60">` : '<small class="text-muted">-</small>'}</td>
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
  gambar.value = '';
  document.getElementById('modalTitle').textContent = 'Edit Menu';
  modal.show();
}

form.addEventListener('submit', async e => {
  e.preventDefault();
  const formData = new FormData(form);
  if (idInput.value) formData.append('id', idInput.value);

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

btnTambahMenu.addEventListener('click', showForm);

// Load awal
loadMenu();
