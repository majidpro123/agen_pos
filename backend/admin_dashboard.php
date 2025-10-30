<?php
session_start();

if (!isset($_SESSION['username']) || $_SESSION['role'] != 'admin') {
    header("Location: ../public/login.html");
    exit;
}

// Jika lolos pengecekan, tampilkan dashboard admin
include '../public/dashboard_admin.html';
?>
