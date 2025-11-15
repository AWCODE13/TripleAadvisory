<?php
session_start();
include "admin/config.php";   // karena login_action.php 1 folder dengan folder admin

$username = $_POST['txtUsername'];
$password = $_POST['txtPassword'];

// Mencegah SQL Injection
$username = mysqli_real_escape_string($config, $username);
$password = mysqli_real_escape_string($config, $password);

// Query
$sql = "SELECT user_nama, user_password FROM user 
        WHERE user_nama='$username'";

$hasil = mysqli_query($config, $sql) or exit("Error query: <b>".$sql."</b>.");

// Cek username
if(mysqli_num_rows($hasil) > 0){
    $data = mysqli_fetch_array($hasil);

    // Cek password PLAIN TEXT
    if($password === $data['user_password']){
        $_SESSION['username'] = $data['user_nama'];

        // Redirect ke admin/welcome.php (INI YANG BIKIN LOGIN GAGAL)
        header("Location: admin/welcome.php");
        exit();
    } else {
        echo "<h2>Password salah</h2>
        <p>Klik <a href='login.php'>disini</a> untuk kembali login.</p>";
    }

} else {
    echo "<h2>Username tidak ditemukan</h2>
    <p>Klik <a href='login.php'>disini</a> untuk kembali login.</p>";
}
?>
