<?php
$koneksi = new mysqli("localhost", "root", "", "dailyscope_db");

$data = [];
$q = $koneksi->query("SELECT * FROM berita ORDER BY id DESC");

while ($r = $q->fetch_assoc()) {
    $data[] = $r;
}

echo json_encode($data);
?>
