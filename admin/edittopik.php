<?php
include "config.php";

$id = $_GET['id'];
$data = mysqli_query($config, "SELECT * FROM topik_populer WHERE topik_id='$id'");
$t = mysqli_fetch_array($data);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Edit Topik</title>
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
            width: 420px;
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

        input[type="text"] {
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

        input[type="text"]:focus {
            background: rgba(255,255,255,0.25);
            box-shadow: 0 0 10px rgba(0,212,255,0.4);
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
            padding: 10px;
            background: #008CBA;
            color: white;
            border-radius: 6px;
            transition: 0.3s;
        }

        .btn-back:hover {
            opacity: 0.8;
        }
    </style>
</head>

<body>

<div class="edit-box">
    <h2>Edit Topik Populer</h2>

    <form action="edit_topik_action.php" method="POST">
        <input type="hidden" name="topik_id" value="<?= $t['topik_id']; ?>">

        <label>Nama Topik:</label>
        <input type="text" name="topik_nama" value="<?= htmlspecialchars($t['topik_nama']); ?>" required>

        <button type="submit">Update</button>
    </form>

    <a href="halamandaftartopik.php" class="btn-back">← Kembali</a>
</div>

</body>
</html>
