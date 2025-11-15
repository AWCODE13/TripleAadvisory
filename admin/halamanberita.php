<?php
session_start();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Berita - Glassmorphism</title>
    <style>
        /* Background Futuristik */
        body {
            margin: 0;
            padding: 0;
            font-family: "Poppins", Arial, sans-serif;
            background: linear-gradient(135deg, #0f1424, #1b1f3b, #2d1e54);
            background-size: 400% 400%;
            animation: gradientBG 12s ease infinite;
            color: #fff;
        }

        @keyframes gradientBG {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        /* Login Info Glass */
        .login-info {
            width: fit-content;
            margin: 20px auto;
            padding: 10px 20px;
            background: rgba(255,255,255,0.12);
            border-radius: 12px;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.25);
            box-shadow: 0 0 10px rgba(0,255,255,0.3);
        }

        .login-info a {
            color: #00eaff;
            text-decoration: none;
        }

        /* Glass Container */
        .glass-card {
            width: 90%;
            max-width: 1200px;
            margin: 20px auto;
            padding: 25px;
            background: rgba(255, 255, 255, 0.10);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.40);
            backdrop-filter: blur(15px);
            border-radius: 18px;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        h2 {
            text-align: center;
            text-shadow: 0 0 10px cyan;
            margin-bottom: 20px;
        }

        /* Tombol */
        .btn, .btn-danger, .btn-back, .btn-add {
            padding: 8px 16px;
            border-radius: 8px;
            text-decoration: none;
            color: #fff;
            font-weight: 500;
            margin-bottom: 10px;
            display: inline-block;
            border: 1px solid rgba(255,255,255,0.3);
            backdrop-filter: blur(4px);
            transition: 0.25s;
        }

        .btn {
            background: rgba(0,255,255,0.25);
            box-shadow: 0 0 8px rgba(0,255,255,0.5);
        }

        .btn-back {
            background: rgba(0,140,255,0.25);
            box-shadow: 0 0 8px rgba(0,140,255,0.5);
        }

        .btn-add {
            background: rgba(0,255,170,0.25);
            box-shadow: 0 0 8px rgba(0,255,170,0.5);
        }

        .btn-danger {
            background: rgba(255,0,0,0.25);
            box-shadow: 0 0 8px rgba(255,0,0,0.5);
        }

        .btn:hover {
            transform: scale(1.05);
            opacity: 0.85;
        }

        /* Tabel Glass */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
            background: rgba(255,255,255,0.08);
            border-radius: 12px;
            overflow: hidden;
            backdrop-filter: blur(10px);
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid rgba(255,255,255,0.15);
        }

        th {
            background: rgba(0,255,255,0.25);
            text-shadow: 0 0 8px cyan;
        }

        tr:hover {
            background: rgba(255,255,255,0.15);
        }

        /* Gambar */
        .img-berita {
            width: 120px;
            height: auto;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(255,255,255,0.3);
        }
    </style>
</head>
<body>

<div class="login-info">
    Anda Login Sebagai <b><?php echo $_SESSION['username']; ?></b>
    | <a href="logout.php">Logout</a>
</div>

<div class="glass-card">
    <h2>Data Berita</h2>

    <a href="welcome.php" class="btn-back">← Kembali ke Halaman Admin</a>
    <a class="btn-add" href="beritatambah.php">+ Tambah Berita</a>

    <table>
        <tr>
            <th>No</th>
            <th>Judul</th>
            <th>Isi</th>
            <th>Tanggal Upload</th>
            <th>Gambar</th>
            <th>Link Berita</th>
            <th>Kelola</th>
        </tr>

        <?php
        include "config.php";

        $sql = "SELECT berita_id, berita_judul, berita_isi, berita_tanggal, berita_gambar , berita_link
                FROM berita ORDER BY berita_id";
        $hasil = mysqli_query($config, $sql);

        $no = 1;
        while ($data = mysqli_fetch_array($hasil)) {
        ?>
        <tr>
            <td><?= $no; ?></td>
            <td><?= $data['berita_judul']; ?></td>
            <td><?= $data['berita_isi']; ?></td>
            <td><?= $data['berita_tanggal']; ?></td>
            <td>
                <img class="img-berita" src="<?= $data['berita_gambar']; ?>">
            </td>
            <td><?=$data['berita_link'];?> </td>
            
            <td align="center">
                <a class="btn" href="berita_ubah.php?berita_id=<?= $data['berita_id']; ?>">Edit</a>
                <a class="btn-danger" href="beritahapus.php?berita_id=<?= $data['berita_id']; ?>"
                   onclick="return confirm('Hapus berita ini?')">Hapus</a>
            </td>
        </tr>
        <?php $no++; } ?>
    </table>
</div>

</body>
</html>
