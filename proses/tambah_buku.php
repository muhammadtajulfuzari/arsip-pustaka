<?php
include "../config/koneksi.php";

$judul    = $_POST['judul'];
$penulis  = $_POST['penulis'];
$tahun    = $_POST['tahun'];
$kategori = $_POST['kategori'];

$query = "INSERT INTO buku (judul_buku, penulis, tahun_terbit, id_kategori)
          VALUES (?, ?, ?, ?)";

$stmt = mysqli_prepare($koneksi, $query);
mysqli_stmt_bind_param($stmt, "ssii", $judul, $penulis, $tahun, $kategori);

if (mysqli_stmt_execute($stmt)) {
    echo "<script>alert('Data buku berhasil disimpan'); window.location='../index.php';</script>";
} else {
    echo "<script>alert('Gagal menyimpan data'); window.location='../index.php';</script>";
}
?>