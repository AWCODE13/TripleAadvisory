<?php
include "../config.php";

$nama = $_POST['topik_nama'];

$sql = "INSERT INTO topik_populer (topik_nama) VALUES ('$nama')";
mysqli_query($config, $sql);

header("location:halamandaftartopik.php");
?>
