<?php
require_once __DIR__ . "/../config/koneksi.php";

$judul   = $_POST['judul'];
$peminjam = $_POST['peminjam'];
$tgl = $_POST['tgl_pinjam'];

$query = "INSERT INTO peminjaman 
(judul_buku, peminjam, tanggal_pinjam, status)
VALUES (?, ?, ?, 'Dipinjam')";

$stmt = mysqli_prepare($koneksi, $query);
mysqli_stmt_bind_param($stmt, "sss", $judul, $peminjam, $tgl);
mysqli_stmt_execute($stmt);

echo "<script>
alert('Buku berhasil dipinjam');
window.location='../data_peminjaman.php';
</script>";