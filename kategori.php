<?php
include 'koneksi.php';

if(isset($_POST['simpan'])){

    mysqli_query($conn,"
        INSERT INTO kategori(
            nama_kategori
        ) VALUES(
            '$_POST[kategori]'
        )
    ");
}

$data = mysqli_query($conn,"
    SELECT * FROM kategori
");
?>

<!DOCTYPE html>
<html>
<head>

<title>Kategori Buku</title>

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
rel="stylesheet">

<link rel="stylesheet" href="assets/style.css">

</head>
<body>

<div class="container mt-5">

<div class="card p-4">

<h3>Kategori Buku</h3>

<form method="POST" class="row g-3">

<div class="col-md-10">

<input
type="text"
name="kategori"
class="form-control"
placeholder="Nama kategori">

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
<th>Nama Kategori</th>
</tr>

<?php
$no=1;
while($d=mysqli_fetch_assoc($data)){
?>

<tr>

<td><?= $no++ ?></td>

<td>
<?= $d['nama_kategori'] ?>
</td>

</tr>

<?php } ?>

</table>

</div>

</div>

</body>
</html>