<?php
session_start();
include "koneksi.php";

if (isset($_POST['login'])) {

    $email = trim($_POST['email']);
    $pass  = trim($_POST['password']);

    if ($email == "" || $pass == "") {
        $_SESSION['loginErr'] = "Email dan password wajib diisi!";
        header("Location: login.php");
        exit;
    }

    // Cek akun di database
    $stmt = $koneksi->prepare("SELECT id, name, email, password, role FROM tb_users WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {

        $row = $result->fetch_assoc();

        // Cek password
        if (password_verify($pass, $row['password'])) {

            // Simpan data user ke session
            $_SESSION['user'] = [
                "id"    => $row['id'],
                "name"  => $row['name'],
                "email" => $row['email'],
                "role"  => $row['role']
            ];

            header("Location: dashboard.php");
            exit;

        } else {
            $_SESSION['loginErr'] = "Password salah!";
            header("Location: login.php");
            exit;
        }

    } else {
        $_SESSION['loginErr'] = "Email tidak ditemukan!";
        header("Location: login.php");
        exit;
    }
}
?>
