document.getElementById("form").addEventListener("submit", async (e) => {
  e.preventDefault();
  const f = new FormData(e.target);
  const msg = document.getElementById("msg");

  try {
    const res = await fetch("login.php", { method: "POST", body: f });
    const j = await res.json(); // langsung parse JSON

    if (j.status === "ok") {
      msg.innerHTML = '<div class="alert alert-success">Login berhasil. Mengalihkan...</div>';

      // Redirect berdasarkan role yang dikirim dari backend
      if (j.role === "admin") {
        setTimeout(() => (location.href = "admin/dashboard.php"), 800);
      } else {
        setTimeout(() => (location.href = "menu.php"), 800);
      }
    } else {
      msg.innerHTML = '<div class="alert alert-danger">' + j.message + "</div>";
    }
  } catch (err) {
    console.error(err);
    msg.innerHTML = '<div class="alert alert-warning">Terjadi kesalahan sistem.<br>' + err + "</div>";
  }
});
