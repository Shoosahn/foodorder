const menuGrid = document.getElementById("menu-grid");
const cartCount = document.getElementById("cart-count");
let cart = [];

// Format angka ke rupiah
function formatRp(n) {
  return new Intl.NumberFormat("id-ID").format(n);
}

// Load menu dari API
async function loadMenu() {
  try {
    const [resMakanan, resMinuman] = await Promise.all([
      fetch("../backend/api/menu_api.php?kategori=Makanan"),
      fetch("../backend/api/menu_api.php?kategori=Minuman"),
    ]);

    if (!resMakanan.ok || !resMinuman.ok) throw new Error("Gagal mengambil data menu.");

    const jMakanan = await resMakanan.json();
    const jMinuman = await resMinuman.json();

    let html = "";
    if (jMakanan.status === "ok" && jMakanan.data?.length) {
      html += `
        <h4 class="mb-3">Menu Makanan</h4>
        <div class="row g-3">${renderMenuItems(jMakanan.data)}</div><hr>`;
    }
    if (jMinuman.status === "ok" && jMinuman.data?.length) {
      html += `
        <h4 class="mb-3">Menu Minuman</h4>
        <div class="row g-3">${renderMenuItems(jMinuman.data)}</div>`;
    }

    menuGrid.innerHTML = html || '<div class="text-center">Tidak ada menu</div>';
  } catch (err) {
    console.error("Error:", err);
    menuGrid.innerHTML = '<div class="col-12 text-center text-danger">Terjadi kesalahan saat memuat menu.</div>';
  }
}

// Render item menu
function renderMenuItems(items) {
  return items
    .map(
      (it) => `
    <div class="col-12 col-sm-6 col-md-4">
      <div class="card h-100 shadow-sm">
        <img src="../uploads/${it.gambar || "placeholder.png"}" class="card-img-top" alt="${escapeHtml(it.nama)}">
        <div class="card-body d-flex flex-column">
          <h5 class="card-title">${escapeHtml(it.nama)}</h5>
          <p class="card-text small text-muted mb-2">Stok: ${it.stok}</p>
          <div class="card-footer mt-auto d-flex justify-content-between align-items-center">
            <strong>Rp ${formatRp(it.harga)}</strong>
            <button class="btn btn-sm btn-outline-primary" 
              data-id="${it.id}" 
              data-name="${escapeHtml(it.nama)}"
              data-harga="${it.harga}"
              data-stok="${it.stok}"
              ${it.stok <= 0 ? "disabled" : ""}>
              Tambah
            </button>
          </div>
        </div>
      </div>
    </div>`
    )
    .join("");
}

// Escape HTML
function escapeHtml(str) {
  return str
    ?.replace(/&/g, "&amp;")
    .replace(/</g, "&lt;")
    .replace(/>/g, "&gt;")
    .replace(/"/g, "&quot;")
    .replace(/'/g, "&#039;") || "";
}

// Event delegation untuk tombol Tambah
menuGrid.addEventListener("click", (e) => {
  if (e.target.matches("button[data-id]")) {
    const btn = e.target;
    const id = parseInt(btn.dataset.id);
    const name = btn.dataset.name;
    const harga = parseInt(btn.dataset.harga);
    const stok = parseInt(btn.dataset.stok);
    addToCart(id, name, harga, stok);
  }
});

// Keranjang
function addToCart(id, name, harga, stock) {
  const found = cart.find((x) => x.menu_id === id);
  if (found) {
    if (found.qty + 1 > stock) {
      alert("Stok tidak cukup");
      return;
    }
    found.qty++;
  } else {
    cart.push({ menu_id: id, name, harga, qty: 1 });
  }
  refreshCartUI();
}

function refreshCartUI() {
  cartCount.textContent = cart.reduce((s, i) => s + i.qty, 0);
}

function changeQty(i, delta) {
  cart[i].qty += delta;
  if (cart[i].qty <= 0) cart.splice(i, 1);
  refreshCartUI();
  renderCartModal();
}

function removeItem(i) {
  cart.splice(i, 1);
  refreshCartUI();
  renderCartModal();
}

// Modal keranjang
document.getElementById("view-cart")?.addEventListener("click", () => {
  renderCartModal();
  const modal = bootstrap.Modal.getOrCreateInstance(document.getElementById("cartModal"));
  modal.show();
});

function renderCartModal() {
  const el = document.getElementById("cart-items");
  const totalEl = document.getElementById("cart-total");

  if (cart.length === 0) {
    el.innerHTML = '<div class="text-center text-muted">Keranjang kosong</div>';
    totalEl.textContent = "0";
    return;
  }

  el.innerHTML =
    '<div class="list-group">' +
    cart
      .map(
        (it, idx) => `
    <div class="list-group-item d-flex justify-content-between align-items-center">
      <div>
        <strong>${escapeHtml(it.name)}</strong><br>
        <small class="text-muted">Rp ${formatRp(it.harga)} x ${it.qty} = Rp ${formatRp(it.harga * it.qty)}</small>
      </div>
      <div>
        <button class="btn btn-sm btn-outline-secondary me-1" onclick="changeQty(${idx}, -1)">-</button>
        <button class="btn btn-sm btn-outline-secondary me-2" onclick="changeQty(${idx}, 1)">+</button>
        <button class="btn btn-sm btn-outline-danger" onclick="removeItem(${idx})">Hapus</button>
      </div>
    </div>`
      )
      .join("") +
    "</div>";

  totalEl.textContent = formatRp(cart.reduce((s, i) => s + i.harga * i.qty, 0));
}

// Checkout
document.getElementById("checkout")?.addEventListener("click", async () => {
  if (cart.length === 0) return alert("Keranjang kosong");
  const items = cart.map((it) => ({ menu_id: it.menu_id, qty: it.qty }));

  try {
    const res = await fetch("../backend/api/order_api.php", {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      credentials: "same-origin",
      body: JSON.stringify({ items }),
    });

    const j = await res.json();
    if (j.status === "ok") {
      alert("Pesanan berhasil. ID: " + j.order_id);
      cart = [];
      refreshCartUI();
      bootstrap.Modal.getInstance(document.getElementById("cartModal"))?.hide();
      loadMenu();
    } else {
      alert("Gagal: " + j.message);
    }
  } catch (err) {
    alert("Terjadi kesalahan saat memproses pesanan.");
    console.error(err);
  }
});

// Tombol riwayat
document.getElementById("view-history")?.addEventListener("click", () => {
  window.location.href = "riwayat.php";
});

// Load menu awal
loadMenu();
