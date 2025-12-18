<?php 
include "../../config/koneksi.php";

$data = mysqli_query($koneksi, "SELECT * FROM produk");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Produk</title>

    <!-- Path CSS yang benar -->
    <link rel="stylesheet" href="../../css/style.css">

    <!-- (Opsional) CSS tambahan -->
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 20px;
        }
        table {
            border-collapse: collapse;
            width: 100%;
        }
        table th, table td {
            padding: 10px;
            border: 1px solid #ccc;
            text-align: center;
        }
        img {
            width: 80px;
        }
        a.tambah {
            padding: 10px 15px;
            background: blue;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }
        a.btn {
            padding: 5px 10px;
            border-radius: 5px;
            color: white;
            text-decoration: none;
        }
        .edit { background: orange; }
        .hapus { background: red; }
    </style>
</head>
<body>

<h2>Data Produk</h2>

<a href="tambah.php" class="tambah">+ Tambah Produk</a>
<br><br>

<table>
    <tr>
        <th>No</th>
        <th>Nama Produk</th>
        <th>Gambar</th>
        <th>Harga</th>
        <th>Aksi</th>
    </tr>

    <?php 
    $no = 1; 
    while($row = mysqli_fetch_assoc($data)) { 
    ?>
    <tr>
        <td><?= $no++ ?></td>
        <td><?= $row['nama'] ?></td>
        <td><img src="../../images/<?= $row['gambar'] ?>" alt=""></td>
        <td>Rp <?= number_format($row['harga']) ?></td>
        <td>
            <a href="edit.php?id=<?= $row['id'] ?>" class="btn edit">Edit</a>
            <a href="hapus.php?id=<?= $row['id'] ?>" class="btn hapus" onclick="return confirm('Yakin hapus?')">Hapus</a>
        </td>
    </tr>
    <?php } ?>
</table>

</body>
</html>