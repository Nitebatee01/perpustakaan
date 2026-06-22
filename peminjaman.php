<?php
session_start();

if(!isset($_SESSION['login'])){
    header("Location: login.php");
    exit;
}

include 'koneksi.php';

/* Tambah Data */
if(isset($_POST['simpan'])){

    $kode = $_POST['kode_peminjaman'];
    $id_anggota = $_POST['id_anggota'];
    $tanggal_pinjam = $_POST['tanggal_pinjam'];
    $tanggal_kembali = $_POST['tanggal_kembali'];
    $status = $_POST['status'];

    mysqli_query($conn,"INSERT INTO peminjaman
    (kode_peminjaman,id_anggota,tanggal_pinjam,tanggal_kembali,status)
    VALUES
    ('$kode','$id_anggota','$tanggal_pinjam','$tanggal_kembali','$status')");

    header("Location: peminjaman.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Peminjaman</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>
<body>

<div class="container mt-4">

    <h2>Data Peminjaman</h2>

    <a href="dashboard.php" class="btn btn-secondary mb-3">
        Kembali
    </a>

    <div class="card mb-4">
        <div class="card-header">
            Tambah Peminjaman
        </div>

        <div class="card-body">

            <form method="POST">

                <div class="mb-3">
                    <label>Kode Peminjaman</label>
                    <input type="text"
                           name="kode_peminjaman"
                           class="form-control"
                           required>
                </div>

                <div class="mb-3">
                    <label>ID Anggota</label>
                    <input type="number"
                           name="id_anggota"
                           class="form-control"
                           required>
                </div>

                <div class="mb-3">
                    <label>Tanggal Pinjam</label>
                    <input type="date"
                           name="tanggal_pinjam"
                           class="form-control"
                           required>
                </div>

                <div class="mb-3">
                    <label>Tanggal Kembali</label>
                    <input type="date"
                           name="tanggal_kembali"
                           class="form-control"
                           required>
                </div>

                <div class="mb-3">
                    <label>Status</label>
                    <select name="status" class="form-control">
                        <option value="dipinjam">Dipinjam</option>
                        <option value="dikembalikan">Dikembalikan</option>
                    </select>
                </div>

                <button type="submit"
                        name="simpan"
                        class="btn btn-primary">
                    Simpan
                </button>

            </form>

        </div>
    </div>

    <div class="card">
        <div class="card-header">
            Data Peminjaman
        </div>

        <div class="card-body">

            <table class="table table-bordered">

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Kode</th>
                        <th>ID Anggota</th>
                        <th>Tanggal Pinjam</th>
                        <th>Tanggal Kembali</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>

                <?php
                $query = mysqli_query($conn,
                "SELECT * FROM peminjaman ORDER BY id_peminjaman DESC");

                while($row = mysqli_fetch_assoc($query)){
                ?>

                    <tr>
                        <td><?= $row['id_peminjaman']; ?></td>
                        <td><?= $row['kode_peminjaman']; ?></td>
                        <td><?= $row['id_anggota']; ?></td>
                        <td><?= $row['tanggal_pinjam']; ?></td>
                        <td><?= $row['tanggal_kembali']; ?></td>
                        <td><?= $row['status']; ?></td>
                    </tr>

                <?php } ?>

                </tbody>

            </table>

        </div>
    </div>

</div>

</body>
</html>