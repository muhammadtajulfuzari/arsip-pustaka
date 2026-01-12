<?php
require_once __DIR__ . "/config/koneksi.php";
$data = mysqli_query($koneksi, "SELECT * FROM peminjaman");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Peminjaman Buku</title>
    <style>
        body { font-family: Arial; background:#f2f4f8; }
        .container {
            width:900px; margin:40px auto; background:#fff;
            padding:25px; border-radius:10px;
        }
        table { width:100%; border-collapse:collapse; }
        th, td {
            border:1px solid #ddd; padding:10px; text-align:center;
        }
        th { background:#2c7be5; color:white; }
        a.btn {
            padding:6px 10px; background:#28a745;
            color:white; border-radius:4px; text-decoration:none;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Data Peminjaman Buku</h2>
    <a href="pinjam_buku.php">+ Pinjam Buku</a>

    <table>
        <tr>
            <th>No</th>
            <th>Judul Buku</th>
            <th>Peminjam</th>
            <th>Tgl Pinjam</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>

        <?php $no=1; while($row=mysqli_fetch_assoc($data)){ ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= $row['judul_buku'] ?></td>
            <td><?= $row['peminjam'] ?></td>
            <td><?= $row['tanggal_pinjam'] ?></td>
            <td><?= $row['status'] ?></td>
            <td>
                <?php if($row['status']=='Dipinjam'){ ?>
                <a class="btn" href="proses/kembali.php?id=<?= $row['id_peminjaman'] ?>">
                    Kembalikan
                </a>
                <?php } ?>
            </td>
        </tr>
        <?php } ?>
    </table>
</div>

</body>
</html>