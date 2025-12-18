<?php
$koneksi = mysqli_connect("localhost", "root", "", "uas_divani");

if(!$koneksi){
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>