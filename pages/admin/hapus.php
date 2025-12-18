<?php
include "../../config/koneksi.php";

$id = $_GET['id'];

// ambil gambar lama
$data = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT gambar FROM produk WHERE id=$id"));
$gambar = $data['gambar'];

// hapus file gambar
if(file_exists("../../images/$gambar")){
    unlink("../../images/$gambar");
}

// hapus dari database
mysqli_query($koneksi, "DELETE FROM produk WHERE id=$id");

header("Location: data.php");
?>