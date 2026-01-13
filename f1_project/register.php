<?php
include "db.php";

if (isset($_POST['register'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    $hash = hash('sha256', $password);

    $query = "INSERT INTO users (full_name, email, password_hash) 
              VALUES ('$name', '$email', '$hash')";

    if (mysqli_query($conn, $query)) {
        $success = "Registration successful";
    } else {
        $error = "Registration failed";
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
    <h2>Register</h2>

    <?php if (isset($success)) echo "<p class='small'>$success</p>"; ?>
    <?php if (isset($error)) echo "<p class='small'>$error</p>"; ?>

    <form method="post">
      <label>Full name:</label>
      <input type="text" name="name" required>

      <label>Email:</label>
      <input type="email" name="email" required>

      <label>Password:</label>
      <input type="password" name="password" required>

      <div style="margin-top:12px; display:flex; gap:10px; align-items:center;">
        <button type="submit" name="register">Register</button>
        <a class="btn btn-ghost" href="login.php">Back to login</a>
      </div>
    </form>
  </div>
</div>
