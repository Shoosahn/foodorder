document.addEventListener("DOMContentLoaded", () => {
  const logoutBtn = document.getElementById("logout-btn");
  if (!logoutBtn) return;

  logoutBtn.addEventListener("click", (e) => {
    e.preventDefault();

    const confirmBox = document.createElement("div");
    confirmBox.innerHTML = `
      <div style="
        position: fixed; top: 0; left: 0; width: 100%; height: 100%;
        background: rgba(0,0,0,0.5); display: flex;
        justify-content: center; align-items: center; z-index: 9999;">
        <div style="
          background: white; padding: 20px; border-radius: 8px;
          text-align: center; min-width: 250px;">
          <p>Apakah Anda yakin ingin logout?</p>
          <button id="yesLogout" class="btn btn-danger">Ya</button>
          <button id="cancelLogout" class="btn btn-secondary ms-2">Cancel</button>
        </div>
      </div>
    `;
    document.body.appendChild(confirmBox);

    document.getElementById("yesLogout").onclick = () => {
      window.location.href = "../backend/auth/logout.php"; // sesuaikan path
    };

    document.getElementById("cancelLogout").onclick = () => {
      confirmBox.remove();
    };
  });
});
