<?php
include 'koneksi.php';

if(isset($_POST['simpan'])){

    mysqli_query($conn,"
        INSERT INTO buku(
            kode_buku,
            judul,
            penulis,
            stok
        ) VALUES(
            '$_POST[kode_buku]',
            '$_POST[judul]',
            '$_POST[penulis]',
            '$_POST[stok]'
        )
    ");
}

$data = mysqli_query($conn,"SELECT * FROM buku");
?>

<!DOCTYPE html>
<html>
<head>

    <title>Data Buku</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <link rel="stylesheet" href="assets/style.css">

</head>
<body>

<div class="container mt-5">

    <div class="card p-4">

        <h3>Data Buku</h3>

        <form method="POST" class="row g-3">

            <div class="col-md-2">

                <input
                    type="text"
                    name="kode_buku"
                    class="form-control"
                    placeholder="Kode Buku">

            </div>

            <div class="col-md-3">

                <input
                    type="text"
                    name="judul"
                    class="form-control"
                    placeholder="Judul">

            </div>

            <div class="col-md-3">

                <input
                    type="text"
                    name="penulis"
                    class="form-control"
                    placeholder="Penulis">

            </div>

            <div class="col-md-2">

                <input
                    type="number"
                    name="stok"
                    class="form-control"
                    placeholder="Stok">

            </div>

            <div class="col-md-2">

                <button
                    name="simpan"
                    class="btn btn-primary w-100">

                    Simpan

                </button>

            </div>

        </form>

        <hr>

        <table class="table table-bordered">

            <tr>
                <th>No</th>
                <th>Kode</th>
                <th>Judul</th>
                <th>Penulis</th>
                <th>Stok</th>
            </tr>

            <?php $no=1; while($d=mysqli_fetch_assoc($data)){ ?>

            <tr>

                <td><?= $no++ ?></td>
                <td><?= $d['kode_buku'] ?></td>
                <td><?= $d['judul'] ?></td>
                <td><?= $d['penulis'] ?></td>
                <td><?= $d['stok'] ?></td>

            </tr>

            <?php } ?>

        </table>

    </div>

</div>

</body>
</html>