<?php
session_start();
include '../config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = "SELECT * FROM users WHERE username = '$username'";
    $result = mysqli_query($koneksi, $query);
    $user = mysqli_fetch_assoc($result);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];

        if ($user['role'] == 'admin') {
            header("Location: ../public/dashboard_admin.html");
        } elseif ($user['role'] == 'petugas') {
            header("Location: ../public/dashboard_petugas.html");
        } else {
            header("Location: ../public/dashboard_pelanggan.html");
        }
        exit;
    } else {
        echo "Username atau password salah!";
    }
}
?>
