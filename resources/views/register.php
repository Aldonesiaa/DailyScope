<?php

$success = "";
$error = "";

if (isset($_POST['register'])) {

    $first  = mysqli_real_escape_string($conn, $_POST['first_name']);
    $last   = mysqli_real_escape_string($conn, $_POST['last_name']);
    $birth  = mysqli_real_escape_string($conn, $_POST['birthday']);
    $gender = mysqli_real_escape_string($conn, $_POST['gender']);
    $email  = mysqli_real_escape_string($conn, $_POST['email']);
    $pass   = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $cek = mysqli_query($conn, "SELECT email FROM register WHERE email='$email'");
    if (mysqli_num_rows($cek) > 0) {
        $error = "Email sudah terdaftar!";
    } else {

        $query = "INSERT INTO register
                 (nama_depan, nama_belakang, tanggal_lahir, jenis_kelamin, email, password, created_at)
                 VALUES
                 ('$first', '$last', '$birth', '$gender', '$email', '$pass', NOW())";

        if (mysqli_query($conn, $query)) {
            header("Location: login.php");
            exit;
        } else {
            $error = "Gagal daftar: " . mysqli_error($conn);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>DailyScope - Register</title>
  <link rel="stylesheet" href="../register.css">
</head>
<body>

  <header>
    <img src="asset/DailyScope.jpg" alt="DailyScope Logo">
    <button class="mode-toggle" id="modeToggle">🌙 Mode Gelap</button>
  </header>

  <div class="register-container">
    <h2>Buat Akun Baru</h2>

    <?php if ($error): ?>
      <div style="padding:10px;background:#ffd4d4;color:#a00000;border-radius:5px;margin-bottom:10px;">
        <?= $error ?>
      </div>
    <?php endif; ?>

    <form method="POST">
      <div class="form-group">
        <label>Nama Depan</label>
        <input type="text" name="first_name" required>
      </div>

      <div class="form-group">
        <label>Nama Belakang</label>
        <input type="text" name="last_name" required>
      </div>

      <div class="form-group">
        <label>Tanggal Lahir</label>
        <input type="date" name="birthday" required>
      </div>

      <div class="form-group">
        <label>Jenis Kelamin</label>
        <div class="radio-group">
          <label><input type="radio" name="gender" value="Perempuan" required> Perempuan</label>
          <label><input type="radio" name="gender" value="Laki-laki" required> Laki-laki</label>
        </div>
      </div>

      <div class="form-group">
        <label>Email / No HP</label>
        <input type="email" name="email" required>
      </div>

      <div class="form-group">
        <label>Kata Sandi</label>
        <input type="password" name="password" required>
      </div>

      <button type="submit" name="register">Daftar</button>

      <p class="note">Dengan membuat akun, Anda menyetujui Kebijakan Privasi <strong>DailyScope</strong>.</p>
      <p class="login-link">Sudah punya akun? <a href="login.php">Masuk</a></p>
    </form>
  </div>

  <script src="js/register.js"></script>

</body>
</html>
