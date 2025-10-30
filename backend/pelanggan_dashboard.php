<?php
session_start();

if (!isset($_SESSION['username']) || $_SESSION['role'] != 'pelanggan') {
    header("Location: ../public/login.html");
    exit;
}

include '../public/dashboard_pelanggan.html';
?>
