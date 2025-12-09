<?php
session_start();
$koneksi = new mysqli("localhost", "root", "", "dailyscope_db");

$id = $_GET['id'];

// Ambil data berita
$q = $koneksi->query("SELECT * FROM berita WHERE id='$id'");
$berita = $q->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title><?= $berita['judul'] ?></title>
</head>
<body>

<h1><?= $berita['judul'] ?></h1>
<img src="data:image/jpeg;base64,<?= $berita['foto'] ?>" width="300">

<p><b>Kategori:</b> <?= $berita['kategori'] ?></p>
<p><?= nl2br($berita['isi']) ?></p>

<hr>

<h2>Komentar</h2>

<?php
$komen = $koneksi->query("SELECT * FROM komentar WHERE berita_id='$id' ORDER BY id DESC");
while ($c = $komen->fetch_assoc()):
?>
    <p><b><?= htmlspecialchars($c['nama']) ?></b><br>
    <?= nl2br(htmlspecialchars($c['komentar'])) ?></p>
    <hr>
<?php endwhile; ?>

<h3>Tulis Komentar</h3>
<form action="kirimKomentar.php" method="POST">
    <input type="hidden" name="berita_id" value="<?= $id ?>">

    <input type="text" name="nama" placeholder="Nama" required><br><br>
    <input type="email" name="email" placeholder="Email" required><br><br>
    
    <textarea name="komentar" placeholder="Komentar..." required></textarea><br><br>

    <button type="submit">Kirim</button>
</form>

</body>
</html>
