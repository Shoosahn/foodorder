// menu_form.js
import { saveMenu } from './menu_api.js';

export function showForm(modal, form) {
    form.reset();
    form.querySelector('#menuId').value = '';
    form.querySelector('#modalTitle').textContent = 'Tambah Menu';
    modal.show();
}

export function editMenu(menu, modal, form) {
    form.querySelector('#menuId').value = menu.id;
    form.querySelector('#nama').value = menu.nama;
    form.querySelector('#harga').value = menu.harga;
    form.querySelector('#stok').value = menu.stok;
    form.querySelector('#kategori').value = menu.kategori;
    form.querySelector('#gambar').value = ''; // file input selalu kosong
    form.querySelector('#modalTitle').textContent = 'Edit Menu';
    modal.show();
}

export function handleFormSubmit(form, modal, loadMenu) {
    form.addEventListener('submit', async e => {
        e.preventDefault();

        const idInput = form.querySelector('#menuId');
        const nama = form.querySelector('#nama');
        const harga = form.querySelector('#harga');
        const stok = form.querySelector('#stok');
        const kategori = form.querySelector('#kategori');
        const gambar = form.querySelector('#gambar');

        const formData = new FormData();
        if (idInput.value) formData.append('id', idInput.value);
        formData.append('nama', nama.value);
        formData.append('harga', harga.value);
        formData.append('stok', stok.value);
        formData.append('kategori', kategori.value);
        if (gambar.files.length > 0) formData.append('gambar', gambar.files[0]);

        const j = await saveMenu(formData);
        alert(j.message);
        modal.hide();
        loadMenu();
    });
}
