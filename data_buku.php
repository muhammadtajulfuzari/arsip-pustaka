<?php
require_once __DIR__ . "/config/koneksi.php";

$query = "
    SELECT buku.*, kategori.nama_kategori 
    FROM buku 
    LEFT JOIN kategori ON buku.id_kategori = kategori.id_kategori
";
$result = mysqli_query($koneksi, $query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Buku</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f2f4f8;
        }
        .container {
            width: 900px;
            margin: 40px auto;
            background: #fff;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 6px 15px rgba(0,0,0,0.08);
        }
        h2 {
            text-align: center;
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }
        th, td {
            padding: 10px;
            border: 1px solid #ddd;
            text-align: center;
        }
        th {
            background: #2c7be5;
            color: white;
        }
        tr:nth-child(even) {
            background: #f9f9f9;
        }
        a {
            display: inline-block;
            margin-bottom: 15px;
            text-decoration: none;
            color: #2c7be5;
            font-weight: bold;
        }
    </style>
</head>
<body>

<div class="container">
    <a href="index.php">← Input Data Buku</a>
    <h2>Data Buku</h2>

    <table>
        <tr>
            <th>No</th>
            <th>Judul Buku</th>
            <th>Penulis</th>
            <th>Tahun</th>
            <th>Kategori</th>
        </tr>

        <?php $no = 1; while ($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?= $no++; ?></td>
            <td><?= $row['judul_buku']; ?></td>
            <td><?= $row['penulis']; ?></td>
            <td><?= $row['tahun_terbit']; ?></td>
            <td><?= $row['nama_kategori']; ?></td>
        </tr>
        <?php } ?>
    </table>
</div>

</body>
</html>