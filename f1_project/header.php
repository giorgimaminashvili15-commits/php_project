<?php if (session_status() === PHP_SESSION_NONE) session_start(); ?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Formula 1</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<header class="topbar">
  <div class="navwrap">
    <div class="brand">
      <span class="brand-dot"></span>
      <span class="brand-text">FORMULA 1</span>
    </div>

    <nav class="navlinks">
      <a href="index.php">Home</a>
      <a href="index.php#news">News</a>
      <a href="index.php#stats">Stats</a>
      <a href="admin.php">Admin</a>
    </nav>
  </div>
</header>

<main class="container">
