document.getElementById("form").addEventListener("submit", async (e) => {
  e.preventDefault();
  const f = new FormData(e.target);
  const res = await fetch("register.php", { method: "POST", body: f });
  const text = await res.text();
  try {
    const j = JSON.parse(text);
    const msg = document.getElementById("msg");
    if (j.status === "ok") {
      msg.innerHTML =
        '<div class="alert alert-success">Registrasi berhasil. <a href="login.php">Login sekarang</a></div>';
      e.target.reset();
    } else {
      msg.innerHTML = '<div class="alert alert-danger">' + j.message + "</div>";
    }
  } catch {
    document.getElementById("msg").innerHTML =
      '<div class="alert alert-warning">Terjadi kesalahan sistem.<br>' +
      text +
      "</div>";
  }
});
