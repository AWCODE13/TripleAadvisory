<?php
include "../config.php";

$id = $_POST['topik_id'];
$nama = $_POST['topik_nama'];

$sql = "UPDATE topik_populer SET topik_nama='$nama' WHERE topik_id='$id'";
mysqli_query($config, $sql);

header("location:halamandaftartopik.php");
?>
