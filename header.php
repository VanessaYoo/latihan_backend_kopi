<?php
session_start();
include "koneksi.php";

//tambah
//datang dari sv.php dan inisialisasi
$errors = $_SESSION['errors'] ?? [];
$success = $_SESSION['success'] ?? false;
unset($_SESSION['success']); //hapus session buka var (var masi dipake dipaling bawah index.php)
unset($_SESSION['errors']);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Kelas Kopi Online</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<header>
    <h1>Kelas Kopi Online Sabda Setia</h1>
    <p>Belajar menyeduh kopi dan membangun bisnis kopi rumahan</p>
</header>