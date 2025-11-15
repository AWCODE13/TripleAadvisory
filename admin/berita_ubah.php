<?php
session_start();
include "config.php";

$berita_id = $_GET['berita_id'];
$sql = "SELECT * FROM berita WHERE berita_id=$berita_id";
$hasil = mysqli_query($config, $sql);
$data = mysqli_fetch_assoc($hasil);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Edit Berita</title>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500&display=swap');

        body {
            font-family: "Roboto", sans-serif;
            background: linear-gradient(135deg, #0a0f24, #1a1a2e);
            color: #e0e0e0;
            height: 100vh;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .edit-box {
            width: 500px;
            padding: 25px;
            background: rgba(255,255,255,0.05);
            border-radius: 12px;
            box-shadow: 0 0 20px rgba(0,212,255,0.25);
            backdrop-filter: blur(8px);
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #00d4ff;
            text-shadow: 0 0 10px rgba(0,212,255,0.4);
        }

        label {
            font-size: 14px;
        }

        input[type="text"],
        input[type="date"],
        textarea,
        input[type="file"] {
            width: 100%;
            padding: 12px;
            margin-top: 6px;
            margin-bottom: 15px;
            border: none;
            border-radius: 6px;
            background: rgba(255,255,255,0.15);
            color: #e0e0e0;
            font-size: 14px;
            outline: none;
            transition: 0.3s;
        }

        input:focus, textarea:focus {
            background: rgba(255,255,255,0.25);
            box-shadow: 0 0 10px rgba(0,212,255,0.4);
        }

        textarea {
            resize: vertical;
        }

        button {
            width: 100%;
            padding: 14px;
            border: none;
            background: #00d4ff;
            color: #000;
            border-radius: 6px;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
            margin-bottom: 10px;
        }

        button:hover {
            background: #00aacc;
            box-shadow: 0 0 10px rgba(0,212,255,0.6);
        }

        .btn-back {
            text-decoration: none;
            display: block;
            text-align: center;
            padding: 12px;
            background: #008CBA;
            color: white;
            border-radius: 6px;
            transition: 0.3s;
        }

        .btn-back:hover {
            opacity: 0.85;
        }
    </style>
</head>

<body>

<div class="edit-box">
    <h2>Edit Berita</h2>

    <form method="POST" action="berita_ubah_action.php" enctype="multipart/form-data">

        <input type="hidden" name="berita_id" value="<?= $data['berita_id']; ?>">

        <label>Judul Berita:</label>
        <input type="text" name="judul" value="<?= $data['berita_judul']; ?>" required>

        <label>Isi Berita:</label>
        <textarea name="isi" rows="6" required><?= $data['berita_isi']; ?></textarea>

        <label>Tanggal:</label>
        <input type="date" name="tanggal">

        <label>Gambar Baru (opsional):</label>
        <input type="file" name="gambar">

        <label>Link Berita (Optional):</label>
        <input type="text" name="berita_link" placeholder="https://example.com">
        
        <label>Nama User:</label>
        <input type="text" name="user_nama" value="<?= $_SESSION['username']; ?>" readonly>

        <button type="submit">Simpan Perubahan</button>
    </form>

    <a href="halamanberita.php" class="btn-back">← Kembali</a>
</div>

</body>
</html>
