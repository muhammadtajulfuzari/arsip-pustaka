<?php
require_once __DIR__ . "/config/koneksi.php";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Pinjam Buku</title>
    <style>
        body { font-family: Arial; background:#f2f4f8; }
        .box {
            width:420px; margin:60px auto; background:#fff;
            padding:25px; border-radius:10px;
            box-shadow:0 6px 15px rgba(0,0,0,0.1);
        }
        input, button {
            width:100%; height:44px; margin-top:10px;
            padding:0 12px; box-sizing:border-box;
        }
        button {
            background:#e5533d; color:white; border:none;
            border-radius:6px; font-weight:bold;
        }
    </style>
</head>
<body>

<div class="box">
    <h3>Pinjam Buku</h3>

    <form action="proses/simpan_pinjam.php" method="post">
        <input type="text" name="judul" placeholder="Judul Buku" required>
        <input type="text" name="peminjam" placeholder="Nama Peminjam" required>
        <input type="date" name="tgl_pinjam" required>
        <button type="submit">Simpan Peminjaman</button>
    </form>
</div>

</body>
</html>