<?php
include "config.php";

$nama = $_POST['nama_kategori'];
$link = $_POST['link_kategori'];

mysqli_query($config, "INSERT INTO kategori (nama_kategori, link_kategori) VALUES ('$nama', '$link')");

header("location:kategori.php");
?>
