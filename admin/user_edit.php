<!DOCTYPE html>
<html>
<head>
    <title>Halaman Ubah Data</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: "Segoe UI", sans-serif;
            background: linear-gradient(135deg, #090e24, #1a1f37, #0a0f24);
            background-size: 400% 400%;
            animation: gradientBG 15s ease infinite;
            color: #fff;
        }

        @keyframes gradientBG {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .glass-card {
            max-width: 600px;
            margin: 60px auto;
            padding: 30px;
            border-radius: 20px;
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.15);
            box-shadow: 0 8px 30px rgba(0,0,0,0.3);
        }

        h3 {
            text-align: center;
            font-size: 26px;
            margin-bottom: 25px;
            color: #00eaff;
            text-shadow: 0 0 10px #00eaff;
        }

        table {
            width: 100%;
        }

        td {
            padding: 10px 8px;
            color: #e0e0e0;
            font-size: 15px;
        }

        input[type="text"],
        input[type="email"] {
            width: 95%;
            padding: 12px;
            border-radius: 12px;
            border: 1px solid rgba(255,255,255,0.3);
            background: rgba(255,255,255,0.08);
            color: #fff;
            font-size: 15px;
            backdrop-filter: blur(8px);
            transition: 0.3s;
        }

        input[type="text"]:focus,
        input[type="email"]:focus {
            border-color: #00eaff;
            box-shadow: 0 0 10px #00eaff;
            outline: none;
        }

        input[type="submit"],
        input[type="reset"] {
            padding: 12px 22px;
            margin-top: 15px;
            margin-right: 10px;
            border: none;
            border-radius: 10px;
            font-weight: bold;
            cursor: pointer;
            font-size: 15px;
            transition: 0.3s;
            color: white;
        }

        input[type="submit"] {
            background: rgba(0, 238, 255, 0.3);
            border: 1px solid #00eaff;
        }

        input[type="submit"]:hover {
            background: #00eaff;
            color: #000;
            box-shadow: 0 0 15px #00eaff;
        }

        input[type="reset"] {
            background: rgba(255, 0, 98, 0.3);
            border: 1px solid #ff007b;
        }

        input[type="reset"]:hover {
            background: #ff007b;
            color: #000;
            box-shadow: 0 0 15px #ff007b;
        }

        a {
            display: inline-block;
            margin-top: 20px;
            color: #00eaff;
            text-decoration: none;
            text-shadow: 0 0 8px #00eaff;
        }

        a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="glass-card">

<?php
    include "config.php";
    $user = $_GET['user_nama'];
    $sql = "SELECT * FROM user WHERE user_nama='$user'";
    $hasil = mysqli_query($config, $sql);
    $data = mysqli_fetch_assoc($hasil);
?>

<h3>Ubah Data User</h3>

<form method="POST" action="user_edit_action.php">
<table>
    <tr>
        <td>Username</td>
        <td> : </td>
        <td>
            <input type="text" value="<?php echo $data['user_nama']?>" disabled>
            <input type="hidden" name="username" value="<?php echo $data['user_nama']?>">
        </td>
    </tr>

    <tr>
        <td>Password</td>
        <td> : </td>
        <td>
            <input type="text" name="password" value="<?php echo $data['user_password']?>">
        </td>
    </tr>

    <tr>
        <td>Nama Lengkap</td>
        <td> : </td>
        <td>
            <input type="text" name="namalengkap" value="<?php echo $data['user_namalengkap']?>">
        </td>
    </tr>

    <tr>
        <td>Email</td>
        <td> : </td>
        <td>
            <input type="email" name="email" value="<?php echo $data['user_email']?>">
        </td>
    </tr>

    <tr>
        <td colspan="3" align="center">
            <input type="submit" name="ubah" value="Simpan">
            <input type="reset" value="Batal">
        </td>
    </tr>
</table>
</form>

<a href="halamanuser.php"><< Kembali</a>

</div>

</body>
</html>
