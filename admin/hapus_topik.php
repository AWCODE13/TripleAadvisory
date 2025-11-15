<?php
include "../config.php";

$id = $_GET['id'];
mysqli_query($config, "DELETE FROM topik_populer WHERE topik_id='$id'");

header("location:halamandaftartopik.php");
?>
