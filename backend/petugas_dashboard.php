<?php
session_start();

if (!isset($_SESSION['username']) || $_SESSION['role'] != 'petugas') {
    header("Location: ../public/login.html");
    exit;
}

include '../public/dashboard_petugas.html';
?>
