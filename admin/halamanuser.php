<!DOCTYPE html>
<html lang="en">
<head>
    <title>Data User - Glassmorphism</title>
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

        /* Container Glass */
        .glass-card {
            width: 90%;
            max-width: 1100px;
            margin: 40px auto;
            padding: 25px;
            background: rgba(255, 255, 255, 0.12);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.37);
            backdrop-filter: blur(15px);
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        h3 {
            text-align: center;
            font-size: 28px;
            margin-bottom: 15px;
            letter-spacing: 1px;
            text-shadow: 0 0 10px #7af7ff;
        }

        /* Tombol Futuristik */
        .btn, .btn-danger, .btn-back, .btn-add {
            padding: 8px 16px;
            border-radius: 8px;
            text-decoration: none;
            color: #fff;
            font-weight: 500;
            display: inline-block;
            transition: 0.3s;
            border: 1px solid rgba(255,255,255,0.3);
            backdrop-filter: blur(5px);
        }

        .btn {
            background: rgba(0, 255, 255, 0.25);
            box-shadow: 0 0 10px rgba(0,255,255,0.5);
        }

        .btn-add {
            margin-bottom: 10px;
            background: rgba(0, 255, 170, 0.25);
            box-shadow: 0 0 10px rgba(0,255,170,0.5);
        }

        .btn-back {
            background: rgba(0, 140, 255, 0.25);
            box-shadow: 0 0 10px rgba(0,140,255,0.5);
            margin-bottom: 10px;
        }

        .btn-danger {
            background: rgba(255, 0, 0, 0.3);
            box-shadow: 0 0 10px rgba(255, 0, 0, 0.5);
        }

        .btn:hover {
            transform: scale(1.05);
            opacity: 0.85;
        }

        /* Tabel Glass */
        table {
            width: 100%;
            margin-top: 15px;
            border-collapse: collapse;
            background: rgba(255,255,255,0.08);
            border-radius: 15px;
            overflow: hidden;
            backdrop-filter: blur(10px);
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid rgba(255,255,255,0.2);
        }

        th {
            background: rgba(0, 255, 255, 0.25);
            text-shadow: 0 0 10px cyan;
            font-size: 15px;
        }

        tr:hover {
            background: rgba(255,255,255,0.15);
        }
    </style>
</head>
<body>

<div class="glass-card">
    <h3>Data User</h3>

    <a href="welcome.php" class="btn-back">← Kembali ke Halaman Admin</a>
    <a href="user_tambah.php" class="btn-add">+ Tambah User</a>

    <table>
        <tr>
            <th>No.</th>
            <th>Username</th>
            <th>Password</th>
            <th>Nama Lengkap</th>
            <th>E-Mail</th>
            <th>Kelola</th>
        </tr>

        <?php
        include "config.php";

        $sql = "SELECT user_nama, user_password, user_namalengkap, user_email 
                FROM user ORDER BY user_namalengkap";

        $hasil = mysqli_query($config, $sql);

        $no = 1;
        while ($data = mysqli_fetch_array($hasil)) {
        ?>
        <tr>
            <td><?= $no; ?></td>
            <td><?= $data['user_nama']; ?></td>
            <td><?= $data['user_password']; ?></td>
            <td><?= $data['user_namalengkap']; ?></td>
            <td><?= $data['user_email']; ?></td>
            <td align="center">
                <a class="btn" href="user_edit.php?user_nama=<?= $data['user_nama']; ?>">Edit</a>
                <a class="btn-danger" href="user_hapus.php?user_nama=<?= $data['user_nama']; ?>"
                    onclick="return confirm('Yakin ingin menghapus user ini?')">
                    Hapus
                </a>
            </td>
        </tr>
        <?php $no++; } ?>
    </table>
</div>

</body>
</html>
