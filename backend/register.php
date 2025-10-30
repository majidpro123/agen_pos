<?php
include '../config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = $_POST['nama'];
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];

    $sql = "INSERT INTO users (nama, username, password, role)
            VALUES ('$nama', '$username', '$password', '$role')";

    if (mysqli_query($koneksi, $sql)) {
        header("Location: ../public/login.html");
        exit;
    } else {
        echo "Gagal: " . mysqli_error($koneksi);
    }
}
?>
