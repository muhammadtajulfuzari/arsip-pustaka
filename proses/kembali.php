<?php
require_once __DIR__ . "/../config/koneksi.php";

$id = $_GET['id'];
$tgl = date('Y-m-d');

mysqli_query($koneksi, "
UPDATE peminjaman 
SET status='Dikembalikan', tanggal_kembali='$tgl'
WHERE id_peminjaman=$id
");

header("Location: ../data_peminjaman.php");