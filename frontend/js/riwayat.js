async function loadOrders() {
  try {
    const res = await fetch("../../backend/api/riwayat_api.php", {
      credentials: "same-origin",
    });
    const data = await res.json();
    const tbody = document.querySelector("#table-orders tbody");
    tbody.innerHTML = "";

    if (data.status === "ok" && data.orders.length) {
      data.orders.forEach((order) => {
        let aksi = "";
        if (order.status === "menunggu") {
          aksi = `
                        <button class="btn btn-success btn-sm me-1" onclick="updateOrder(${order.id}, 'dibayar')">Bayar</button>
                        <button class="btn btn-danger btn-sm" onclick="updateOrder(${order.id}, 'dibatalkan')">Batal</button>
                    `;
        }
        tbody.innerHTML += `
                    <tr>
                        <td>${order.id}</td>
                        <td>${Number(order.total).toLocaleString()}</td>
                        <td>${order.status}</td>
                        <td>${order.dibuat_pada}</td>
                        <td>${aksi}</td>
                    </tr>
                `;
      });
    } else {
      tbody.innerHTML =
        '<tr><td colspan="5" class="text-center">Belum ada pesanan</td></tr>';
    }
  } catch (err) {
    console.error(err);
    alert("Terjadi kesalahan saat memuat pesanan.");
  }
}

async function updateOrder(orderId, action) {
  try {
    const res = await fetch("../backend/api/update_pesanan.php", {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      credentials: "same-origin",
      body: JSON.stringify({ order_id: orderId, action }),
    });
    const data = await res.json();
    alert(data.message);
    loadOrders();
  } catch (err) {
    console.error(err);
    alert("Gagal memperbarui pesanan.");
  }
}

// Load riwayat saat halaman dibuka
loadOrders();
