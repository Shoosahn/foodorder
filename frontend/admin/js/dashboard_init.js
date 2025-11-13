// dashboard_init.js
import { fetchMenu, removeMenu } from './menu_api.js';
import { showForm, editMenu, handleFormSubmit } from './menu_form.js';

const table = document.getElementById('menuTable');
const modalEl = document.getElementById('menuModal');
const modal = new bootstrap.Modal(modalEl);
const form = document.getElementById('menuForm');

export async function loadMenu() {
    try {
        const data = await fetchMenu();
        table.innerHTML = data.map(m => `
            <tr>
                <td>${m.id}</td>
                <td>${m.nama}</td>
                <td>Rp ${Number(m.harga).toLocaleString('id-ID')}</td>
                <td>${m.stok}</td>
                <td>${m.kategori}</td>
                <td>${m.gambar ? `<img src="../../uploads/${m.gambar}" width="60">` : '<small>-</small>'}</td>
                <td>
                    <button class="btn btn-sm btn-warning me-1" onclick='editMenu(${JSON.stringify(m)}, modal, form)'>Edit</button>
                    <button class="btn btn-sm btn-danger" onclick='deleteMenu(${m.id})'>Hapus</button>
                </td>
            </tr>
        `).join('');
    } catch (err) {
        table.innerHTML = `<tr><td colspan="7" class="text-danger text-center">Gagal memuat data: ${err.message}</td></tr>`;
    }
}

window.deleteMenu = async function(id) {
    if (!confirm('Yakin ingin menghapus menu ini?')) return;
    const j = await removeMenu(id);
    alert(j.message);
    loadMenu();
};

document.getElementById('btnTambahMenu').addEventListener('click', () => showForm(modal, form));
handleFormSubmit(form, modal, loadMenu);

// load table on init
loadMenu();
    