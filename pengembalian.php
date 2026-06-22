<?php
include 'koneksi.php';

if(isset($_POST['simpan'])){

    mysqli_query($conn,"
        INSERT INTO pengembalian(
            id_peminjaman,
            tanggal_dikembalikan,
            total_denda,
            status_pengembalian
        ) VALUES(
            '$_POST[peminjaman]',
            '$_POST[tanggal]',
            '$_POST[denda]',
            'selesai'
        )
    ");

    mysqli_query($conn,"
        UPDATE peminjaman
        SET status='dikembalikan'
        WHERE id_peminjaman='$_POST[peminjaman]'
    ");
}

$peminjaman = mysqli_query($conn,"
    SELECT * FROM peminjaman
");

$data = mysqli_query($conn,"
    SELECT
        pg.id_pengembalian,
        p.kode_peminjaman,
        pg.tanggal_dikembalikan,
        pg.total_denda

    FROM pengembalian pg

    JOIN peminjaman p
    ON pg.id_peminjaman = p.id_peminjaman
");
?>

<!DOCTYPE html>
<html>
<head>

<title>Pengembalian Buku</title>

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
rel="stylesheet">

<link rel="stylesheet" href="assets/style.css">

</head>
<body>

<div class="container mt-5">

<div class="card p-4">

<h3>Pengembalian Buku</h3>

<form method="POST" class="row g-3">

<div class="col-md-4">

<select
name="peminjaman"
class="form-control">

<option>Pilih Peminjaman</option>

<?php while($p=mysqli_fetch_assoc($peminjaman)){ ?>

<option value="<?= $p['id_peminjaman'] ?>">

<?= $p['kode_peminjaman'] ?>

</option>

<?php } ?>

</select>

</div>

<div class="col-md-3">

<input
type="date"
name="tanggal"
class="form-control">

</div>

<div class="col-md-3">

<input
type="number"
name="denda"
class="form-control"
placeholder="Denda">

</div>

<div class="col-md-2">

<button
name="simpan"
class="btn btn-success w-100">

Simpan

</button>

</div>

</form>

<hr>

<table class="table table-bordered">

<tr>
<th>No</th>
<th>Kode</th>
<th>Tanggal Pengembalian</th>
<th>Denda</th>
</tr>

<?php
$no=1;
while($d=mysqli_fetch_assoc($data)){
?>

<tr>

<td><?= $no++ ?></td>

<td>
<?= $d['kode_peminjaman'] ?>
</td>

<td>
<?= $d['tanggal_dikembalikan'] ?>
</td>

<td>
Rp <?= number_format($d['total_denda']) ?>
</td>

</tr>

<?php } ?>

</table>

</div>

</div>

</body>
</html>