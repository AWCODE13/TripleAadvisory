<?php
include "config.php";
$id = $_GET['id'];

$data = mysqli_query($config, "SELECT * FROM kategori WHERE id_kategori='$id'");
$row = mysqli_fetch_assoc($data);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Edit Kategori</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500&display=swap');

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: "Poppins", sans-serif;
            background: linear-gradient(135deg, #0a0f24, #1a1a2e);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            color: #e0e0e0;
        }

        .glass-box {
            width: 420px;
            padding: 30px;
            background: rgba(255,255,255,0.06);
            border-radius: 14px;
            backdrop-filter: blur(10px);
            box-shadow: 0 0 20px rgba(0,212,255,0.25);
            text-align: center;
        }

        .glass-box h2 {
            margin-bottom: 20px;
            color: #00d4ff;
            text-shadow: 0 0 8px rgba(0,212,255,0.6);
        }

        label {
            display: block;
            text-align: left;
            margin: 10px 0 5px;
            color: #cce7ff;
            font-weight: 500;
        }

        input {
            width: 100%;
            padding: 12px;
            border-radius: 8px;
            border: none;
            outline: none;
            background: rgba(255,255,255,0.12);
            color: #e0e0e0;
            font-size: 14px;
            margin-bottom: 10px;
            transition: 0.3s;
        }

        input:focus {
            box-shadow: 0 0 10px rgba(0,212,255,0.8);
        }

        .btn-submit {
            width: 100%;
            padding: 12px;
            margin-top: 15px;
            background: rgba(0,212,255,0.4);
            border: none;
            border-radius: 8px;
            color: #000;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn-submit:hover {
            background: rgba(0,212,255,0.8);
            box-shadow: 0 0 12px rgba(0,212,255,0.6);
        }

        .btn-back {
            display: block;
            margin-top: 15px;
            text-decoration: none;
            color: #00d4ff;
            font-size: 14px;
            transition: 0.2s;
        }

        .btn-back:hover {
            text-shadow: 0 0 8px rgba(0,212,255,0.7);
        }
    </style>
</head>

<body>

<div class="glass-box">
    <h2>Edit Kategori</h2>

    <form action="kategori_edit_action.php" method="POST">
        <input type="hidden" name="id" value="<?= $row['id_kategori'] ?>">

        <label>Nama Kategori:</label>
        <input type="text" name="nama_kategori" value="<?= $row['nama_kategori'] ?>" required>

        <label>Link Kategori:</label>
        <input type="text" name="link_kategori" value="<?= $row['link_kategori'] ?>">

        <button type="submit" class="btn-submit">Update Kategori</button>
    </form>

    <a href="kategori.php" class="btn-back">← Kembali</a>
</div>

</body>
</html>
