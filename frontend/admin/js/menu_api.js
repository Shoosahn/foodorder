// menu_api.js
export async function fetchMenu() {
    const res = await fetch('../../backend/api/admin/menu_api.php');
    const j = await res.json();
    if (j.status !== 'ok') throw new Error(j.message);
    return j.data;
}

export async function saveMenu(formData) {
    const res = await fetch('../../backend/api/admin/menu_api.php', {
        method: 'POST',
        body: formData
    });
    return res.json();
}

export async function removeMenu(id) {
    const res = await fetch('../../backend/api/admin/menu_api.php', {
        method: 'DELETE',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({id})
    });
    return res.json();
}
