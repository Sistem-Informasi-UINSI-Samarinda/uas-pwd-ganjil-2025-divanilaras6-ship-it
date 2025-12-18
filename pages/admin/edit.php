<?php 
include "../../config/koneksi.php";

$id = $_GET['id'];
$produk = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM produk WHERE id=$id"));

if(isset($_POST['submit'])){
    $nama = $_POST['nama'];
    $harga = $_POST['harga'];

    // jika upload gambar baru
    if($_FILES['gambar']['name'] != ""){
        $gambar = $_FILES['gambar']['name'];
        $tmp    = $_FILES['gambar']['tmp_name'];
        move_uploaded_file($tmp, "../../images/" . $gambar);
    } else {
        $gambar = $produk['gambar'];
    }

    mysqli_query($koneksi, "UPDATE produk SET 
                                nama='$nama',
                                harga='$harga',
                                gambar='$gambar'
                            WHERE id=$id");

    header("Location: data.php");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Produk</title>

    <style>
        body { font-family: Arial; padding: 20px; }
        form { width: 350px; }
        input, button { padding: 10px; width: 100%; margin-bottom: 10px; }
        button { background: orange; color: white; cursor: pointer; border: none; }
        img { width: 150px; margin-bottom: 10px; }
    </style>
</head>
<body>

<h2>Edit Produk</h2>

<form method="POST" enctype="multipart/form-data">
    <label>Nama Produk</label>
    <input type="text" name="nama" value="<?= $produk['nama'] ?>" required>

    <label>Harga</label>
    <input type="number" name="harga" value="<?= $produk['harga'] ?>" required>

    <label>Gambar Lama</label><br>
    <img src="../../images/<?= $produk['gambar'] ?>">

    <label>Gambar Baru (opsional)</label>
    <input type="file" name="gambar">

    <button type="submit" name="submit">Update</button>
</form>

</body>
</html>       