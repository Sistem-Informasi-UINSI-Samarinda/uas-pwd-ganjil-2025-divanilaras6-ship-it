<?php 
include "../../config/koneksi.php";

if(isset($_POST['submit'])){
    $nama = $_POST['nama'];
    $harga = $_POST['harga'];

    // upload gambar
    $gambar = $_FILES['gambar']['name'];
    $tmp    = $_FILES['gambar']['tmp_name'];

    move_uploaded_file($tmp, "../../images/" . $gambar);

    mysqli_query($koneksi, "INSERT INTO produk (nama, harga, gambar) 
                            VALUES ('$nama', '$harga', '$gambar')");

    header("Location: data.php");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Produk</title>

    <style>
        body { font-family: Arial; padding: 20px; }
        form { width: 350px; }
        input, button { padding: 10px; width: 100%; margin-bottom: 10px; }
        button { background: blue; color: white; cursor: pointer; border: none; }
    </style>
</head>
<body>

<h2>Tambah Produk</h2>

<form action="" method="POST" enctype="multipart/form-data">
    <label>Nama Produk</label>
    <input type="text" name="nama" required>

    <label>Harga</label>
    <input type="number" name="harga" required>

    <label>Gambar</label>
    <input type="file" name="gambar" required>

    <button type="submit" name="submit">Simpan</button>
</form>

</body>
</html>