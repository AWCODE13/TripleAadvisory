<?php
include "config.php";
$query = mysqli_query($config, "SELECT * FROM kategori ORDER BY id_kategori DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Daftar Kategori</title>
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
            min-height: 100vh;
            padding: 30px;
            color: #e0e0e0;
            display: flex;
            justify-content: center;
        }

        .glass-container {
            width: 90%;
            max-width: 900px;
            background: rgba(255,255,255,0.06);
            padding: 25px;
            border-radius: 14px;
            box-shadow: 0 0 20px rgba(0,212,255,0.25);
            backdrop-filter: blur(10px);
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #00d4ff;
            text-shadow: 0 0 10px rgba(0,212,255,0.4);
        }

        /* Button Tambah */
        .btn-add {
            display: inline-block;
            padding: 10px 18px;
            background: rgba(0,212,255,0.4);
            color: #000;
            text-decoration: none;
            font-weight: bold;
            border-radius: 8px;
            margin-bottom: 15px;
            transition: 0.3s;
        }

        .btn-add:hover {
            background: rgba(0,212,255,0.8);
            box-shadow: 0 0 12px rgba(0,212,255,0.6);
        }

        /* Table */
        table {
            width: 100%;
            border-collapse: collapse;
            overflow: hidden;
            border-radius: 12px;
        }

        th, td {
            padding: 12px;
            text-align: left;
        }

        th {
            background: rgba(0,212,255,0.3);
            color: #000;
            font-weight: bold;
            text-shadow: none;
        }

        tr {
            background: rgba(255,255,255,0.06);
            border-bottom: 1px solid rgba(255,255,255,0.15);
        }

        tr:hover {
            background: rgba(255,255,255,0.12);
        }

        /* Tombol Edit / Hapus */
        .btn {
            padding: 6px 14px;
            margin-right: 5px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 14px;
            color: #000;
            background: rgba(0,212,255,0.5);
            transition: 0.3s;
        }

        .btn:hover {
            background: rgba(0,212,255,0.85);
            box-shadow: 0 0 10px rgba(0,212,255,0.5);
        }

        .btn-danger {
            background: rgba(255,50,50,0.6);
            color: #fff !important;
        }

        .btn-danger:hover {
            background: rgba(255,50,50,0.85);
            box-shadow: 0 0 10px rgba(255,50,50,0.5);
        }

        /* Back Button */
        .btn-back {
            display: inline-block;
            margin-bottom: 15px;
            color: #00d4ff;
            text-decoration: none;
            transition: 0.3s;
        }

        .btn-back:hover {
            text-shadow: 0 0 10px rgba(0,212,255,0.7);
        }
    </style>
</head>

<body>

<div class="glass-container">

    <h2>Daftar Kategori</h2>

    <a href="welcome.php" class="btn-back">← Kembali ke Halaman Admin</a><br>

    <a href="kategori_tambah.php" class="btn-add">+ Tambah Kategori</a>

    <table>
        <tr>
            <th>ID</th>
            <th>Nama Kategori</th>
            <th>Link</th>
            <th>Aksi</th>
        </tr>

        <?php while($row = mysqli_fetch_assoc($query)): ?>
        <tr>
            <td><?= $row['id_kategori']; ?></td>
            <td><?= $row['nama_kategori']; ?></td>
            <td><?= $row['link_kategori']; ?></td>
            <td>
                <a class="btn" href="kategori_edit.php?id=<?= $row['id_kategori']; ?>">Edit</a>
                <a class="btn-danger btn" 
                   href="kategori_hapus.php?id=<?= $row['id_kategori']; ?>"
                   onclick="return confirm('Hapus kategori ini?')">
                   Hapus
                </a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>

</div>

</body>
</html>
