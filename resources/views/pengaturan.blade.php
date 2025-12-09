<?php
session_start();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>DailyScope - Pengaturan</title>
  <link rel="stylesheet" href="../pengaturan.css">
</head>
<body>

  <header>
    <img src="asset/DailyScope.jpg" alt="DailyScope Logo">
  </header>

  <div class="settings-container">
    <h2>Pengaturan</h2>

    <div class="setting-item">
      <label for="notifications">Aktifkan Notifikasi</label>
      <input type="checkbox" id="notifications" class="toggle">
    </div>

    <div class="setting-item">
      <label for="language">Bahasa</label>
      <select id="language">
        <option value="id">Indonesia</option>
        <option value="en">English</option>
      </select>
    </div>

    <div class="setting-item">
      <label for="theme">Mode Gelap</label>
      <input type="checkbox" id="theme" class="toggle">
    </div>

    <div class="setting-item">
      <label for="fontSize">Ukuran Font</label>
      <select id="fontSize">
        <option value="small">Kecil</option>
        <option value="medium" selected>Sedang</option>
        <option value="large">Besar</option>
      </select>
    </div>

    <button id="saveBtn">Simpan</button>
    <button id="resetBtn">Reset ke Default</button>

    <hr>
    <div class="setting-item">
      <label for="feedback">Kirim Saran</label>
    </div>
    <textarea id="feedback" placeholder="Tulis saranmu di sini..."></textarea>
    <button id="sendFeedback">Kirim</button>

    <div class="back-link">
      <a href="profile.php">Kembali ke Profil</a>
    </div>
  </div>

  <footer></footer>

  <script>
    const notif = document.getElementById("notifications");
    const lang = document.getElementById("language");
    const theme = document.getElementById("theme");
    const fontSize = document.getElementById("fontSize");
    const saveBtn = document.getElementById("saveBtn");
    const resetBtn = document.getElementById("resetBtn");
    const feedback = document.getElementById("feedback");
    const sendFeedback = document.getElementById("sendFeedback");

    // Muat pengaturan tersimpan
    window.addEventListener("load", () => {
      const settings = JSON.parse(localStorage.getItem("settings")) || {};
      notif.checked = settings.notifications || false;
      lang.value = settings.language || "id";
      theme.checked = settings.darkMode || false;
      fontSize.value = settings.fontSize || "medium";

      if (settings.darkMode) document.body.classList.add("dark");
      applyFontSize(fontSize.value);
    });

    // Mode gelap
    theme.addEventListener("change", () => {
      document.body.classList.toggle("dark", theme.checked);
    });

    // Ukuran font
    fontSize.addEventListener("change", () => {
      applyFontSize(fontSize.value);
    });

    function applyFontSize(size) {
      document.body.style.fontSize =
        size === "small" ? "14px" : size === "large" ? "18px" : "16px";
    }

    // Simpan pengaturan
    saveBtn.addEventListener("click", () => {
      const settings = {
        notifications: notif.checked,
        language: lang.value,
        darkMode: theme.checked,
        fontSize: fontSize.value
      };
      localStorage.setItem("settings", JSON.stringify(settings));
      alert("✅ Pengaturan disimpan!");

      if (settings.notifications) alert("🔔 Notifikasi diaktifkan!");

      // Ubah bahasa teks utama
      if (settings.language === "en") {
        document.querySelector("h2").textContent = "Settings";
        saveBtn.textContent = "Save";
        resetBtn.textContent = "Reset to Default";
      } else {
        document.querySelector("h2").textContent = "Pengaturan";
        saveBtn.textContent = "Simpan";
        resetBtn.textContent = "Reset ke Default";
      }
    });

    // Reset pengaturan
    resetBtn.addEventListener("click", () => {
      localStorage.removeItem("settings");
      alert("⚙️ Pengaturan telah direset!");
      location.reload();
    });

    // Kirim saran (sementara hanya alert)
    sendFeedback.addEventListener("click", () => {
      if (feedback.value.trim() === "") {
        alert("❗ Harap isi saran terlebih dahulu.");
        return;
      }
      alert("📨 Terima kasih atas sarannya!");
      feedback.value = "";
    });
  </script>

</body>
</html>
