<?php
session_start();
include "config.php";
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <title>Login Admin</title>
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

    /* Tombol kembali */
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

    /* Container */
    .login-box {
      width: 360px;
      padding: 30px;
      background: rgba(255,255,255,0.05);
      border-radius: 12px;
      box-shadow: 0 0 20px rgba(0,212,255,0.25);
      backdrop-filter: blur(8px);
      text-align: center;
      position: relative;
    }

    .login-box h2 {
      margin-bottom: 20px;
      color: #00d4ff;
      text-shadow: 0 0 10px rgba(0,212,255,0.4);
    }

    /* Input */
    .login-box input {
      width: 100%;
      padding: 14px;
      margin: 12px 0;
      border: none;
      border-radius: 6px;
      background: rgba(255,255,255,0.15);
      color: #e0e0e0;
      font-size: 14px;
      outline: none;
      transition: 0.3s;
    }

    .login-box input:focus {
      background: rgba(255,255,255,0.25);
      box-shadow: 0 0 10px rgba(0,212,255,0.4);
    }

    /* Button */
    .login-box button {
      width: 100%;
      padding: 14px;
      margin-top: 10px;
      background: #00d4ff;
      border: none;
      border-radius: 6px;
      font-size: 15px;
      font-weight: bold;
      cursor: pointer;
      color: #000;
      transition: 0.3s;
    }

    .login-box button:hover {
      background: #00aacc;
      box-shadow: 0 0 10px rgba(0,212,255,0.5);
    }
  </style>
</head>

<body>

  <!-- Tombol Kembali -->
  <a href="../index.php" class="back-btn">← Kembali ke Halaman User</a>

  <div class="login-box">
    <h2>Login Admin Triple A Advisory</h2>

    <form action="login_action.php" method="post">
      <input type="text" name="txtUsername" placeholder="Username" required>
      <input type="password" name="txtPassword" placeholder="Password" required>
      <button type="submit">Login</button>
    </form>
  </div>

</body>
</html>
