<?php
include "config.php";

$id = $_POST['id'];
$nama = $_POST['nama_kategori'];
$link = $_POST['link_kategori'];

mysqli_query($config, "UPDATE kategori SET 
    nama_kategori='$nama',
    link_kategori='$link'
WHERE id_kategori='$id'");

header("location:kategori.php");
?>
