<?php
session_start();
include "db.php";

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $hash = hash('sha256', $password);
    $result = mysqli_query($conn, "SELECT * FROM users WHERE email='$email' AND password_hash='$hash'");

    if (mysqli_num_rows($result) == 1) {
        $user = mysqli_fetch_assoc($result);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role'] = $user['role'];
        header("Location: index.php");
        exit;
    } else {
        $error = "Invalid login";
    }
}
?>

<link rel="stylesheet" href="style.css">

<div class="topbar">
  <div class="container">
    <div class="brand">
      <div class="brand-badge"></div>
      <div>FORMULA 1</div>
    </div>
    <div class="nav">
      <a href="index.php">Home</a>
      <a href="index.php#news">News</a>
      <a href="index.php#stats">Stats</a>
      <a href="admin.php">Admin</a>
    </div>
  </div>
</div>

<div class="container">
  <div class="card">
    <h2>Login</h2>

    <?php if (isset($error)) echo "<p class='small'>$error</p>"; ?>

    <form method="post">
      <label>Email:</label>
      <input type="email" name="email" required>

      <label>Password:</label>
      <input type="password" name="password" required>

      <div style="margin-top:12px; display:flex; gap:10px; align-items:center;">
        <button type="submit" name="login">Login</button>
        <a class="btn btn-ghost" href="register.php">Create account</a>
      </div>
    </form>
  </div>
</div>
