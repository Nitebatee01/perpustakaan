<?php
session_start();

if(!isset($_SESSION['login'])){
    header("Location: login.php");
}

include 'koneksi.php';

$buku = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM buku"));
$anggota = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM anggota"));
$peminjaman = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM peminjaman"));
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <span class="navbar-brand">
            Dashboard Perpustakaan
        </span>

        <a href="logout.php" class="btn btn-danger">
            Logout
        </a>
    </div>
</nav>

<div class="container mt-5">

    <div class="row g-4">

        <!-- Buku -->
        <div class="col-md-4">
            <div class="card dashboard-card text-center p-4">
                <h1><?= $buku ?></h1>
                <p>Total Buku</p>

                <a href="buku.php" class="btn btn-primary">
                    Kelola Buku
                </a>
            </div>
        </div>

        <!-- Anggota -->
        <div class="col-md-4">
            <div class="card dashboard-card text-center p-4">
                <h1><?= $anggota ?></h1>
                <p>Total Anggota</p>

                <a href="anggota.php" class="btn btn-success">
                    Kelola Anggota
                </a>
            </div>
        </div>

        <!-- Peminjaman -->
        <div class="col-md-4">
            <div class="card dashboard-card text-center p-4">
                <h1><?= $peminjaman ?></h1>
                <p>Total Peminjaman</p>

                <a href="peminjaman.php" class="btn btn-warning">
                    Kelola Peminjaman
                </a>
            </div>
        </div>

        <!-- Kategori -->
        <div class="col-md-4">
            <div class="card dashboard-card text-center p-4">
                <h1>📚</h1>
                <p>Kategori Buku</p>

                <a href="kategori.php" class="btn btn-info">
                    Kelola Kategori
                </a>
            </div>
        </div>

        <!-- Pengembalian -->
        <div class="col-md-4">
            <div class="card dashboard-card text-center p-4">
                <h1>↩️</h1>
                <p>Pengembalian</p>

                <a href="pengembalian.php" class="btn btn-secondary">
                    Kelola Pengembalian
                </a>
            </div>
        </div>

    </div>

</div>

</body>
</html>