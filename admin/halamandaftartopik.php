<?php
include "../config.php";
session_start();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Kelola Topik Populer</title>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500&display=swap');

        body {
            font-family: "Roboto", sans-serif;
            background: linear-gradient(135deg, #090e24, #1a1f37, #0a0f24);
            background-size: 400% 400%;
            animation: gradientBG 15s ease infinite;
            margin: 0;
            padding: 40px;
            color: #e0e0e0;
        }

        @keyframes gradientBG {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .glass-container {
            max-width: 1050px;
            margin: auto;
            padding: 25px;
            background: rgba(255,255,255,0.06);
            border-radius: 15px;
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255,255,255,0.15);
            box-shadow: 0 0 20px rgba(0,0,0,0.35);
        }

        h2 {
            text-align: center;
            margin-bottom: 25px;
            color: #00eaff;
            text-shadow: 0 0 12px #00eaff;
        }

        .login-info {
            margin-bottom: 20px;
            text-align: right;
            font-size: 14px;
            color: #ccc;
        }

        .login-info a {
            color: #00eaff;
            text-decoration: none;
        }

        /* Tombol */
        .btn {
            padding: 10px 18px;
            background: rgba(0, 238, 255, 0.3);
            color: white;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            transition: 0.3s;
            border: 1px solid #00eaff;
        }

        .btn:hover {
            background: #00eaff;
            color: #000;
            box-shadow: 0 0 12px #00eaff;
        }

        .btn-danger {
            background: rgba(255, 0, 80, 0.3);
            border: 1px solid #ff0059 !important;
        }

        .btn-danger:hover {
            background: #ff0059;
            color: #000;
            box-shadow: 0 0 12px #ff0059;
        }

        .btn-add {
            margin-bottom: 15px;
            display: inline-block;
        }

        .btn-back {
            margin-bottom: 15px;
            display: inline-block;
        }

        /* Table */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
            color: white;
        }

        th {
            background: rgba(0, 238, 255, 0.2);
            padding: 12px;
            border-bottom: 1px solid rgba(255,255,255,0.2);
        }

        td {
            padding: 12px;
            background: rgba(255,255,255,0.05);
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        tr:hover td {
            background: rgba(255,255,255,0.12);
        }
    </style>
</head>

<body>

<div class="glass-container">

    <div class="login-info">
        Anda Login Sebagai <b><?php echo $_SESSION['username']; ?></b> |
        <a href="logout.php">Logout</a>
    </div>

    <h2>Kelola Topik Populer</h2>

    <!-- Tombol kembali -->
    <a href="welcome.php" class="btn btn-back">← Kembali ke Halaman Admin</a>

    <!-- Tambah topik -->
    <a href="tambahtopik.php" class="btn btn-add">+ Tambah Topik</a>

    <table>
        <tr>
            <th>No</th>
            <th>Nama Topik</th>
            <th>Tanggal</th>
            <th>Aksi</th>
        </tr>

        <?php
        $no = 1;
        $sql = mysqli_query($config, "SELECT * FROM topik_populer ORDER BY topik_id DESC");
        while ($t = mysqli_fetch_array($sql)) {
        ?>
            <tr>
                <td><?= $no++; ?></td>
                <td><?= htmlspecialchars($t['topik_nama']); ?></td>
                <td><?= $t['created_at']; ?></td>
                <td>
                    <a href="edittopik.php?id=<?= $t['topik_id']; ?>" class="btn">Edit</a>
                    <a href="hapus_topik.php?id=<?= $t['topik_id']; ?>"
                       class="btn btn-danger"
                       onclick="return confirm('Hapus topik ini?')">Hapus</a>
                </td>
            </tr>
        <?php } ?>
    </table>

</div>

</body>
</html>
