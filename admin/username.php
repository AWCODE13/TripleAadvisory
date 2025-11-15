<?php

include 'config.php';

$sql = "Select*from user";
$query = mysqli_query($config, $sql);
$row = mysqli_fetch_assoc($query);

echo "<pre>";
print_r($row);
echo "</pre>";

echo "Username : " . $row['user_nama'] . "<br />";
echo "Nama Lengkap : " . $row['user_namalengkap'] . "<br />";
echo "Email : " . $row['user_email'] . "<br />";

//NAMA  : M. ARKIAN WIBOWO
//NIM   : 24.12.3160

?>