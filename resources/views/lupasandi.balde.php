<?php
session_start();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Lupa Kata Sandi - DailyScope</title>
  <link rel="stylesheet" href="../lupasandi.css">
</head>
<body>
  <header>
    <div class="logo">
      <div class="logo-box">DS</div>
      <h3>DailyScope</h3>
    </div>
    <button class="mode-toggle" onclick="toggleMode()">🌙 Mode Gelap</button>
  </header>

  <div class="container">
    <div class="card">
      <h2>Lupa Kata Sandi</h2>

      <div id="step1" class="fade show">
        <p>Masukkan email terdaftar Anda:</p>
        <input type="email" id="email" placeholder="Email Anda">
        <br>
        <button onclick="kirimKode()">Kirim Kode</button>
      </div>

      <div id="step2" class="fade">
        <p>Kode verifikasi telah dikirim ke email Anda (simulasi)</p>
        <input type="text" id="kode" placeholder="Masukkan kode">
        <br>
        <button onclick="verifikasiKode()">Verifikasi</button>
      </div>

      <div id="step3" class="fade">
        <p>Masukkan kata sandi baru Anda:</p>
        <input type="password" id="newPass" placeholder="Kata sandi baru">
        <br>
        <button onclick="gantiSandi()">Ganti Sandi</button>
      </div>

      <p style="margin-top: 15px;"><a href="login.php">← Kembali ke Login</a></p>
    </div>
  </div>

  <script>
    let kodeAsli = "";

    function showStep(stepToShow) {
      const steps = document.querySelectorAll(".fade");
      steps.forEach(step => {
        if (step.id === stepToShow) {
          step.classList.add("show");
        } else {
          step.classList.remove("show");
        }
      });
    }

    function kirimKode() {
      const email = document.getElementById("email").value.trim();
      if (!email) return alert("Email belum diisi!");
      kodeAsli = Math.floor(100000 + Math.random() * 900000).toString();
      alert("Kode verifikasi dikirim ke " + email + "\n(Kode: " + kodeAsli + ")");
      showStep("step2");
    }

    function verifikasiKode() {
      const kode = document.getElementById("kode").value.trim();
      if (kode === kodeAsli) {
        alert("Kode benar! Silakan ubah kata sandi Anda.");
        showStep("step3");
      } else {
        alert("Kode salah! Coba lagi.");
      }
    }

    function gantiSandi() {
      const newPass = document.getElementById("newPass").value.trim();
      if (!newPass) return alert("Kata sandi belum diisi!");
      alert("Kata sandi berhasil diubah!");
      window.location.href = "login.php";
    }

    function toggleMode() {
      document.body.classList.toggle("dark-mode");
      const btn = document.querySelector(".mode-toggle");
      if (document.body.classList.contains("dark-mode")) {
        btn.textContent = "☀️ Mode Terang";
      } else {
        btn.textContent = "🌙 Mode Gelap";
      }
    }
  </script>
</body>
</html>
