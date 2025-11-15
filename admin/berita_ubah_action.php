<?php
session_start();
include "config.php";

$berita_id = $_POST["berita_id"];
$judul = $_POST["judul"];
$isiberita = $_POST["isi"];
$link   = ($_POST['berita_link']);
$tgl_upload = $_POST["tanggal"];
$usernama = $_POST["user_nama"];

$lokasifile = $_FILES['gambar']['tmp_name']; //nama file temporary yang akan disimpan di server
$namafile = $_FILES['gambar']['name']; //membaca nama file yang akan diupload

$uploaddir = "uploads/"; //folder penyimpanan berkas/file
$uploadfile = $uploaddir.$namafile; //menggabungkan nama folder dan nama file

if(!empty($lokasifile)) {
    // Jika ada file gambar baru yang diupload
    $sql = "UPDATE berita SET berita_judul='$judul', berita_isi='$isiberita', berita_tanggal='$tgl_upload', berita_gambar='$uploadfile', 
    berita_link='$link', user_nama='$usernama' WHERE berita_id='$berita_id'";
    $hasil = mysqli_query($config, $sql);
    
    if($hasil) {
        move_uploaded_file($lokasifile, $uploadfile);
        echo "<script> alert('Data berhasil diubah')</script>";
        echo "Nama File: <b>$namafile</b> sukses di upload<br/>";
        echo "<br><a href='halamanberita.php'>kembali</a>";
    } else {
        echo "Data gagal disimpan";
    }
} else {
    // Jika tidak ada file gambar baru yang diupload (hanya update teks)
    $sql = "UPDATE berita SET berita_judul='$judul', berita_isi='$isiberita', berita_link='$link', user_nama='$usernama' WHERE berita_id='$berita_id'";
    $hasil = mysqli_query($config, $sql);
    
    if($hasil) {
        header('location:halamanberita.php');
    }
}
?>