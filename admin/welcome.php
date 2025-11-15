<?php
session_start();

// Cek apakah user sudah login
if(!isset($_SESSION['username'])){
    // Jika belum login, redirect ke frontend login
    header("Location: ../frontend/login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <title>Welcome Admin</title>
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500&display=swap');

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: "Roboto", sans-serif;
      background: linear-gradient(135deg, #0a0f24, #1a1a2e);
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      color: #e0e0e0;
    }

    .welcome-box {
      width: 400px;
      padding: 30px;
      background: rgba(255,255,255,0.05);
      border-radius: 12px;
      box-shadow: 0 0 20px rgba(0,212,255,0.25);
      backdrop-filter: blur(8px);
      text-align: center;
    }

    .welcome-box h2 {
      margin-bottom: 10px;
      color: #00d4ff;
      text-shadow: 0 0 10px rgba(0,212,255,0.4);
    }

    .welcome-box p {
      margin-bottom: 20px;
    }

    /* Menu buttons */
    .menu-btn {
      display: block;
      width: 100%;
      padding: 14px;
      margin: 10px 0;
      background: rgba(255,255,255,0.15);
      border: none;
      border-radius: 6px;
      color: #e0e0e0;
      font-size: 15px;
      cursor: pointer;
      text-decoration: none;
      transition: 0.3s;
    }

    .menu-btn:hover {
      background: rgba(0,212,255,0.4);
      color: #000;
      box-shadow: 0 0 12px rgba(0,212,255,0.6);
    }

    /* Logout */
    .logout-btn {
      display: block;
      margin-top: 15px;
      padding: 12px;
      background: #ff4d4d;
      color: #fff;
      border-radius: 6px;
      text-decoration: none;
      transition: 0.3s;
    }

    .logout-btn:hover {
      background: #d93636;
      box-shadow: 0 0 12px rgba(255,80,80,0.6);
    }
     .back-btn {
      position: absolute;
      top: 20px;
      left: 20px;
      padding: 10px 14px;
      background: rgba(255,255,255,0.1);
      color: #00d4ff;
      border-radius: 6px;
      text-decoration: none;
      font-size: 14px;
      transition: 0.3s;
      border: 1px solid rgba(0,212,255,0.4);
    }

    .back-btn:hover {
      background: rgba(255,255,255,0.2);
      box-shadow: 0 0 10px rgba(0,212,255,0.4);
    }
  </style>
</head>

<body>
<a href="../index.php" class="back-btn">← Kembali ke Halaman User</a>
<?php if (isset($_SESSION['username'])) { ?>
  <div class="welcome-box">
    <h2>Welcome Admin</h2>
    <p>Halo <b><?php echo $_SESSION['username']; ?></b>, silakan pilih menu:</p>

    <a class="menu-btn" href="halamanberita.php">Kelola Berita</a>
    <a class="menu-btn" href="halamanuser.php">Kelola User</a>
    <a class="menu-btn" href="halamandaftartopik.php">Kelola Topik Populer</a>
    <a class="menu-btn" href="kategori.php">Kelola Kategori</a>
    

    <a class="logout-btn" href="logout.php">Logout</a>
  </div>

<?php } else { ?>

  <div class="welcome-box">
    <h2>Akses Ditolak</h2>
    <p>Silakan login terlebih dahulu.</p>
    <a class="menu-btn" href="login.php">Kembali ke Login</a>
  </div>

<?php } ?>

</body>
</html>
