<?php
session_start();

// Cek login
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

// Cek role
if ($_SESSION['user']['role'] !== 'admin') {
    echo "<script>
        alert('Akses ditolak! Khusus Admin.');
        window.location='dashboard.php';
    </script>";
    exit;
}
?>


$username = $_SESSION['user']['username'] ?? 'Admin';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard DailyScope</title>

  <link rel="stylesheet" href="style.css">
  <link rel="stylesheet" href="css/admin.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body>

<header>Dashboard DailyScope</header>

<div class="container">

  <!-- SIDEBAR -->
  <div class="sidebar">
    <h2>Menu</h2>
    <ul>
      <li><a href="#" onclick="tampilkanHalaman('dashboard')"><i class="fa-solid fa-gauge"></i> Dashboard</a></li>
      <li><a href="berita.php"><i class="fa-solid fa-newspaper"></i> Berita</a></li>
      <li><a href="#" onclick="tampilkanHalaman('riwayat')"><i class="fa-solid fa-clock-rotate-left"></i> Riwayat Login</a></li>
      <li><a href="#" onclick="tampilkanHalaman('profil')"><i class="fa-solid fa-user"></i> Profil</a></li>
      <li><a href="#" onclick="tampilkanHalaman('pengaturan')"><i class="fa-solid fa-gear"></i> Pengaturan</a></li>
      <li><a href="index.php"><i class="fa-solid fa-globe"></i> Halaman Berita</a></li>
      <li><a href="#" onclick="logout()"><i class="fa-solid fa-right-from-bracket"></i> Logout</a></li>
    </ul>
  </div>

  <!-- CONTENT -->
  <div class="content" id="konten">
    <div class="welcome-section">
      <h1>Selamat Datang, <?php echo htmlspecialchars($username); ?>!</h1>
      <p>Di sini kamu dapat mengelola berita, pengguna, dan data lainnya.</p>
    </div>
  </div>

</div>

<footer class="footer-menu">
  <nav><a href="#"></a></nav>
</footer>

<!-- POPUP FORM BERITA -->
<form id="formBerita" class="popup-berita" onsubmit="return false;">
  <div class="popup-berita-content">
    <h3 id="judulPopup">Tambah Berita</h3>

    <div class="form-control">
      <label>Judul Berita</label>
      <input type="text" id="judul">
    </div>

    <div class="form-control">
      <label>Jenis Berita</label>
      <select id="jenis">
        <option value="">-- Pilih Jenis --</option>
        <option>Internasional</option>
        <option>Teknologi</option>
        <option>Olahraga</option>
      </select>
    </div>

    <div class="form-control">
      <label>Isi Berita</label>
      <input type="text" id="isi">
    </div>

    <button type="button" class="btn" onclick="simpanBerita()">Simpan</button>
    <button type="button" class="btn btn-danger" onclick="tutupFormBerita()">Batal</button>
  </div>
</form>

<div id="toast" class="toast"></div>

<script src="js/script.js"></script>

<!-- POPUP TAMBAH / EDIT DATA -->
<div id="popupInput" class="popup-overlay" style="display:none;">
  <div class="popup-box">
    <h3 id="popupTitle">Tambah Data</h3>

    <input type="text" id="popupInput1" placeholder="Masukkan judul berita...">
    <input type="text" id="popupInput2" placeholder="Masukkan isi berita...">

    <div class="popup-actions">
      <button id="popupOk" class="btn">OK</button>
      <button id="popupCancel" class="btn btn-danger">Batal</button>
    </div>
  </div>
</div>

<script>
/* LOGOUT */
function logout() {
  if (confirm("Yakin ingin logout?")) {
    localStorage.removeItem("riwayatLogin");
    window.location.href = "logout.php";
  }
}

/* TAMPIL RIWAYAT LOGIN */
function tampilkanRiwayatLogin() {
  const konten = document.getElementById("konten");
  let riwayat = JSON.parse(localStorage.getItem("riwayatLogin") || "[]");

  let html = `
    <h2 style="color:green;">Riwayat Login</h2>
    <button class="btn-hapus" onclick="hapusSemuaRiwayat()">Hapus Semua</button>
    <div class="riwayat-container">
  `;

  if (riwayat.length === 0) {
    html += `<p>Belum ada riwayat login.</p>`;
  } else {
    riwayat.forEach((data, index) => {
      html += `
        <div class="riwayat-card">
          <strong>Login ke-${index + 1}</strong><br>
          ${data.waktu}<br>
          <button class="btn-hapus" onclick="hapusRiwayat(${index})">Hapus</button>
        </div>
      `;
    });
  }

  html += `</div>`;
  konten.innerHTML = html;
}

function hapusRiwayat(index) {
  let riwayat = JSON.parse(localStorage.getItem("riwayatLogin") || "[]");
  riwayat.splice(index, 1);
  localStorage.setItem("riwayatLogin", JSON.stringify(riwayat));
  tampilkanRiwayatLogin();
}

function hapusSemuaRiwayat() {
  if (confirm("Yakin ingin menghapus semua riwayat login?")) {
    localStorage.removeItem("riwayatLogin");
    tampilkanRiwayatLogin();
  }
}
</script>

</body>
</html>
