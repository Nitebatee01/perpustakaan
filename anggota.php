<?php
include 'koneksi.php';

if(isset($_POST['simpan'])){

    mysqli_query($conn,"
        INSERT INTO anggota(
            kode_anggota,
            nama,
            kelas,
            jurusan
        ) VALUES(
            '$_POST[kode]',
            '$_POST[nama]',
            '$_POST[kelas]',
            '$_POST[jurusan]'
        )
    ");
}

$data = mysqli_query($conn,"SELECT * FROM anggota");
?>

<!DOCTYPE html>
<html>
<head>

<title>Data Anggota</title>

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
rel="stylesheet">

<link rel="stylesheet" href="assets/style.css">

</head>
<body>

<div class="container mt-5">

<div class="card p-4">

<h3>Data Anggota</h3>

<form method="POST" class="row g-3">

<div class="col-md-2">
<input type="text" name="kode" class="form-control" placeholder="Kode">
</div>

<div class="col-md-3">
<input type="text" name="nama" class="form-control" placeholder="Nama">
</div>

<div class="col-md-2">
<input type="text" name="kelas" class="form-control" placeholder="Kelas">
</div>

<div class="col-md-3">
<input type="text" name="jurusan" class="form-control" placeholder="Jurusan">
</div>

<div class="col-md-2">
<button name="simpan" class="btn btn-success w-100">
Simpan
</button>
</div>

</form>

<hr>

<table class="table table-bordered">

<tr>
<th>No</th>
<th>Kode</th>
<th>Nama</th>
<th>Kelas</th>
<th>Jurusan</th>
</tr>

<?php $no=1; while($d=mysqli_fetch_assoc($data)){ ?>

<tr>

<td><?= $no++ ?></td>
<td><?= $d['kode_anggota'] ?></td>
<td><?= $d['nama'] ?></td>
<td><?= $d['kelas'] ?></td>
<td><?= $d['jurusan'] ?></td>

</tr>

<?php } ?>

</table>

</div>

</div>

</body>
</html>