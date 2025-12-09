<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: login.php"); exit;
}

$koneksi = new mysqli("localhost", "root", "", "dailyscope_db");
if ($koneksi->connect_errno) die("Koneksi gagal: " . $koneksi->connect_error);

// TOTAL PEMBACA (jumlah view semua berita)
$totalPembaca = $koneksi->query("SELECT SUM(view) AS total FROM berita")->fetch_assoc()['total'] ?? 0;

// BERITA TERPOPULER
$populer = $koneksi->query("SELECT judul, view FROM berita ORDER BY view DESC LIMIT 1")->fetch_assoc();

// PENGUNJUNG HARIAN (contoh: ambil data 7 hari terakhir)
$pengunjung = $koneksi->query("
    SELECT tanggal, jumlah 
    FROM statistik_pengunjung 
    ORDER BY tanggal ASC
");

$labels = [];
$jumlah = [];
while ($row = $pengunjung->fetch_assoc()) {
    $labels[] = $row['tanggal'];
    $jumlah[] = $row['jumlah'];
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Analytics</title>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
body { margin:0; font-family:Arial; background:#f5f5f5; }
.container-admin { display:flex; height:100vh; }
.sidebar { width:240px; background:#46ad55; padding:25px 20px; color:white; }
.sidebar a { color:white; text-decoration:none; padding:10px 0; display:block; }

.content { flex:1; padding:30px; overflow:auto; }

.cards {
    display:flex;
    gap:20px;
    margin-bottom:30px;
}
.card {
    flex:1;
    background:white;
    padding:20px;
    border-radius:10px;
    box-shadow:0 2px 6px rgba(0,0,0,.1);
}
.card h3 { margin:0; font-size:18px; color:#666; }
.card .angka { font-size:32px; margin-top:10px; font-weight:bold; color:#222; }

.chart-box {
    background:white;
    padding:20px;
    border-radius:10px;
    box-shadow:0 2px 6px rgba(0,0,0,.1);
}
</style>

</head>
<body>

<div class="container-admin">

<!-- SIDEBAR -->
<aside class="sidebar">
    <h2>Menu</h2>
    <a href="dashboard.php">Dashboard</a>
    <a href="analytics.php" style="font-weight:bold;">Analytics</a>
    <a href="berita.php">Kelola Berita</a>
    <a href="pengaturan.php">Pengaturan</a>
    <a href="logout.php">Logout</a>
</aside>

<!-- CONTENT -->
<main class="content">
    <h2>Analytics / Statistik</h2>
    <p>Biar kamu tahu perkembangan website.</p>

    <div class="cards">
        <div class="card">
            <h3>Total Pembaca</h3>
            <div class="angka"><?= $totalPembaca ?></div>
        </div>

        <div class="card">
            <h3>Berita Paling Populer</h3>
            <div class="angka"><?= $populer['judul'] ?? '-' ?></div>
        </div>

        <div class="card">
            <h3>Pengunjung Hari Ini</h3>
            <div class="angka">
                <?= $jumlah ? end($jumlah) : 0 ?>
            </div>
        </div>
    </div>

    <div class="chart-box">
        <h3>Grafik Pengunjung Per Hari</h3>
        <canvas id="pengunjungChart"></canvas>
    </div>

</main>

</div>

<script>
const ctx = document.getElementById('pengunjungChart');

new Chart(ctx, {
    type: 'line',
    data: {
        labels: <?= json_encode($labels) ?>,
        datasets: [{
            label: 'Pengunjung',
            data: <?= json_encode($jumlah) ?>,
            borderWidth: 2
        }]
    },
    options: {
        responsive: true,
        scales: {
            y: { beginAtZero: true }
        }
    }
});
</script>

</body>
</html>
