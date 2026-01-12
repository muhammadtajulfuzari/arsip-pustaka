<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . "/config/koneksi.php";

$kategori = mysqli_query($koneksi, "SELECT * FROM kategori");
if (!$kategori) {
    die("Error kategori: " . mysqli_error($koneksi));
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Input Data Buku</title>
    <style>
        body {
    font-family: Arial, sans-serif;
    background: #f2f4f8;
}

.container {
    width: 420px;              /* ukuran kotak pas */
    margin: 80px auto;
    background: #ffffff;
    padding: 30px 28px;
    border-radius: 10px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.08);
}

h2 {
    text-align: center;
    margin-bottom: 25px;
    font-size: 20px;
}

input,
select {
    width: 100%;
    height: 44px;              /* tinggi seragam */
    padding: 0 12px;
    margin-bottom: 14px;
    border: 1px solid #ccc;
    border-radius: 6px;
    font-size: 14px;
    box-sizing: border-box;    /* PENTING: biar presisi */
}

input:focus,
select:focus {
    outline: none;
    border-color: #2c7be5;
}

button {
    width: 100%;
    height: 46px;
    background: #2c7be5;
    color: #ffffff;
    border: none;
    border-radius: 6px;
    font-size: 15px;
    font-weight: bold;
    cursor: pointer;
    margin-top: 10px;
}

button:hover {
    background: #1f5fd1;
}
    </style>
</head>
<body>

<div class="container">
    <h2>Input Data Buku</h2>

    <form action="proses/tambah_buku.php" method="post">
        <input type="text" name="judul" placeholder="Judul Buku" required>
        <input type="text" name="penulis" placeholder="Penulis" required>
        <input type="number" name="tahun" placeholder="Tahun Terbit" required>

        <select name="kategori" required>
            <option value="">-- Pilih Kategori --</option>
            <?php while ($row = mysqli_fetch_assoc($kategori)) { ?>
                <option value="<?= $row['id_kategori']; ?>">
                    <?= $row['nama_kategori']; ?>
                </option>
            <?php } ?>
        </select>

        <button type="submit">Simpan Data</button>
    </form>
</div>

</body>
</html>