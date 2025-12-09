<?php
$koneksi = new mysqli("localhost", "root", "", "dailyscope_db");
$data = $koneksi->query("SELECT * FROM berita");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Cetak Data Berita</title>

<style>
body { font-family: Arial; margin:20px; }
h2 { text-align:center; margin-bottom:20px; }

table {
    width:100%;
    border-collapse:collapse;
}
th, td {
    padding:10px;
    border:1px solid #000;
}
th {
    background:#ddd;
}
.foto {
    width:70px;
    height:70px;
    object-fit:cover;
}
@media print {
    button { display:none; }
}
</style>

</head>
<body>

<h2>Laporan Data Berita</h2>

<button onclick="window.print()" style="padding:8px 14px; margin-bottom:15px;">Print</button>

<table>
    <tr>
        <th>ID</th>
        <th>Foto</th>
        <th>Judul</th>
        <th>Kategori</th>
        <th>Keterangan</th>
    </tr>

    <?php while ($row = $data->fetch_assoc()): ?>
    <tr>
        <td><?= $row['id'] ?></td>
        <td><img src="data:image/jpeg;base64,<?= $row['foto'] ?>" class="foto"></td>
        <td><?= $row['judul'] ?></td>
        <td><?= $row['kategori'] ?></td>
        <td><?= $row['isi'] ?></td>
    </tr>
    <?php endwhile; ?>
</table>

</body>
</html>
