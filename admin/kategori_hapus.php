<?php
include "config.php";
$id = $_GET['id'];

mysqli_query($config, "DELETE FROM kategori WHERE id_kategori='$id'");
header("location:kategori.php");
