<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

$koneksi = new mysqli("localhost", "root", "", "dailyscope_db");
if ($koneksi->connect_errno) die("Koneksi gagal: " . $koneksi->connect_error);

if (!empty($_POST['aksi'])) {

    $aksi     = $_POST['aksi'];
    $judul    = $_POST['judul'] ?? "";
    $kategori = $_POST['kategori'] ?? "";
    $isi      = $_POST['isi'] ?? "";
    $foto     = $_POST['foto'] ?? "";
    $id       = $_POST['id'] ?? "";

    if ($aksi == "tambah") {
        $stmt = $koneksi->prepare("INSERT INTO berita (judul, kategori, isi, foto) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $judul, $kategori, $isi, $foto);
    }

    if ($aksi == "edit") {
        if ($foto == "") {
            $stmt = $koneksi->prepare("UPDATE berita SET judul=?, kategori=?, isi=? WHERE id=?");
            $stmt->bind_param("sssi", $judul, $kategori, $isi, $id);
        } else {
            $stmt = $koneksi->prepare("UPDATE berita SET judul=?, kategori=?, isi=?, foto=? WHERE id=?");
            $stmt->bind_param("ssssi", $judul, $kategori, $isi, $foto, $id);
        }
    }

    if ($aksi == "hapus") {
        $koneksi->query("DELETE FROM berita WHERE id=$id");
        echo "ok";
        exit;
    }

    $stmt->execute();
    echo "ok";
    exit;
}

$dataBerita = $koneksi->query("SELECT * FROM berita");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Kelola Berita</title>

<style>
    body { margin:0; background:#f5f5f5; font-family:Arial; }
    .container-admin { display:flex; height:100vh; }
    .sidebar { width:240px; background:#46ad55; padding:25px 20px; color:white; }
    .sidebar a { color:white; text-decoration:none; padding:10px 0; display:block; }
    .content { flex:1; padding:35px; background:white; overflow:auto; }
    .header { display:flex; justify-content:space-between; align-items:center; margin-bottom:20px; }

    .btn-primary { background:#0d6efd; color:#fff; padding:10px 14px; border-radius:5px; cursor:pointer; border:none; }
    .btn-print { background:#198754; color:#fff; padding:10px 14px; border-radius:5px; cursor:pointer; border:none; }

    table { width:100%; border-collapse:collapse; }
    th, td { padding:10px; border-bottom:1px solid #ddd; }
    th { background:#eee; }
    .foto { width:80px; height:80px; object-fit:cover; }

    .btn-edit { background:#ffc107; padding:6px 10px; border:none; cursor:pointer; }
    .btn-delete { background:#dc3545; color:#fff; padding:6px 10px; border:none; cursor:pointer; }

    .popup-overlay {
        display:none; position:fixed; top:0; left:0; width:100%; height:100%;
        background:rgba(0,0,0,.6); justify-content:center; align-items:center;
    }

    .popup-box {
        width:420px; background:#fff; padding:20px; border-radius:8px;
    }

    .popup-box input,
    .popup-box select,
    .popup-box textarea {
        width:100%; padding:8px; margin:6px 0;
    }
</style>

</head>
<body>

<div class="container-admin">

    <!-- Sidebar -->
    <aside class="sidebar">
        <h2>Menu</h2>
        <a href="dashboard.php">Dashboard</a>
        <a href="berita.blade.php" style="font-weight:bold;">Kelola Berita</a>
        <a href="pengaturan.php">Pengaturan</a>
        <a href="logout.php">Logout</a>
    </aside>

    <!-- Content -->
    <main class="content">

        <div class="header">
            <h2>Kelola Berita</h2>
            <div>
                <button onclick="openForm()" class="btn-primary">+ Tambah Berita</button>
                <button onclick="window.open('cetak_berita.php','_blank')" class="btn-print">Cetak</button>
            </div>
        </div>

        <table>
            <tr>
                <th>ID</th>
                <th>Foto</th>
                <th>Judul</th>
                <th>Kategori</th>
                <th>Keterangan</th>
                <th>Aksi</th>
            </tr>

            <?php while ($row = $dataBerita->fetch_assoc()): ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><img class="foto" src="data:image/jpeg;base64,<?= $row['foto'] ?>"></td>
                <td><?= $row['judul'] ?></td>
                <td><?= $row['kategori'] ?></td>
                <td><?= $row['isi'] ?></td>
                <td>
                    <button class="btn-edit" onclick='editForm(<?= json_encode($row) ?>)'>Edit</button>
                    <button class="btn-delete" onclick="hapusBerita(<?= $row['id'] ?>)">Hapus</button>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>

    </main>
</div>

<!-- Popup Form -->
<div id="popup" class="popup-overlay">
    <div class="popup-box">
        <h3 id="title">Tambah Berita</h3>

        <input type="hidden" id="id_berita">

        <label>Judul</label>
        <input type="text" id="judul">

        <label>Kategori</label>
        <select id="kategori">
            <option value="">-- Pilih --</option>
            <option>Internasional</option>
            <option>Teknologi</option>
            <option>Olahraga</option>
        </select>

        <label>Isi</label>
        <textarea id="isi"></textarea>

        <label>Foto</label>
        <input type="file" id="foto">

        <br><br>

        <button class="btn-primary" onclick="simpan()">Simpan</button>
        <button class="btn-delete" onclick="closeForm()">Batal</button>
    </div>
</div>

<!-- Popup Statistik (unused but kept) -->
<div id="popupStat" class="popup-overlay">
    <div class="popup-box">
        <h3 id="popupStatTitle">Edit Data</h3>
        <input type="text" id="popupStatInput">
        <div style="display:flex; gap:10px;">
            <button class="btn-primary" onclick="simpanEditStat()">Simpan</button>
            <button class="btn-delete" onclick="tutupPopupStat()">Batal</button>
        </div>
    </div>
</div>

<script>
function openForm() {
    popup.style.display = "flex";
    title.innerHTML = "Tambah Berita";

    id_berita.value = "";
    judul.value = "";
    kategori.value = "";
    isi.value = "";
    foto.value = "";
}

function editForm(d) {
    popup.style.display = "flex";
    title.innerHTML = "Edit Berita";

    id_berita.value = d.id;
    judul.value = d.judul;
    kategori.value = d.kategori;
    isi.value = d.isi;
}

function simpan() {
    let aksi = id_berita.value === "" ? "tambah" : "edit";

    let fotoInput = foto.files.length
        ? new Promise(res => {
            let reader = new FileReader();
            reader.onload = e => res(e.target.result.split(",")[1]);
            reader.readAsDataURL(foto.files[0]);
        })
        : Promise.resolve("");

    fotoInput.then(base64 => {

        let form = new FormData();
        form.append("aksi", aksi);
        form.append("id", id_berita.value);
        form.append("judul", judul.value);
        form.append("kategori", kategori.value);
        form.append("isi", isi.value);
        form.append("foto", base64);

        fetch("berita.php", { method: "POST", body: form })
            .then(r => r.text())
            .then(r => r == "ok" ? location.reload() : alert(r));
    });
}

function hapusBerita(id) {
    if (!confirm("Hapus berita ini?")) return;

    let f = new FormData();
    f.append("aksi", "hapus");
    f.append("id", id);

    fetch("berita.php", { method: "POST", body: f })
        .then(r => r.text())
        .then(r => r == "ok" ? location.reload() : alert(r));
}

function closeForm() { popup.style.display = "none"; }
function tutupPopupStat() { popupStat.style.display = "none"; }
function simpanEditStat() { alert("Statistik disimpan!"); tutupPopupStat(); }
</script>

</body>
</html>
