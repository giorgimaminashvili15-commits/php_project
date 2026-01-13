<?php session_start(); ?>
<?php
include "db.php";
$result = mysqli_query($conn, "SELECT * FROM teams");
$team_count = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM teams"))[0];
$driver_count = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM drivers"))[0];
$race_count = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM races"))[0];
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
      <a href="#news">News</a>
      <a href="#stats">Stats</a>
      <a href="admin.php">Admin</a>
    </div>
  </div>
</div>

<div class="container">


<?php if (isset($_SESSION['user_id'])) { ?>
  <div class="authbar">
    <span class="small">Logged in</span>
    <div class="authlinks">
      <a class="btn btn-ghost" href="admin.php">Admin Panel</a>
      <a class="btn btn-ghost" href="logout.php">Logout</a>
    </div>
  </div>
<?php } else { ?>
  <div class="authbar">
    <span class="small">Guest</span>
    <div class="authlinks">
      <a class="btn btn-ghost" href="login.php">Login</a>
      <a class="btn btn-ghost" href="register.php">Register</a>
    </div>
  </div>
<?php } ?>

<div class="grid">
  <div class="card" id="stats">
<h2>F1 Statistics</h2>
<ul>
    <li>Teams: <?php echo $team_count; ?></li>
    <li>Drivers: <?php echo $driver_count; ?></li>
    <li>Races: <?php echo $race_count; ?></li>
</ul>
  </div>

  <div class="card">

<h2>Formula 1 Teams</h2>

<ul>
<?php while ($row = mysqli_fetch_assoc($result)) { ?>
    <li>
        <?php echo $row['name']; ?> (<?php echo $row['country']; ?>)
    </li>
<?php } ?>
</ul>
  </div>
</div>
<?php
$drivers = mysqli_query($conn, "
    SELECT drivers.first_name, drivers.last_name, drivers.number, teams.name AS team
    FROM drivers
    JOIN teams ON drivers.team_id = teams.id
");
?>
<div class="grid">
  <div class="card">
<h2>Drivers</h2>
<ul>
<?php while ($d = mysqli_fetch_assoc($drivers)) { ?>
    <li>
        <?php echo $d['first_name']." ".$d['last_name']; ?>
        (#<?php echo $d['number']; ?>) - <?php echo $d['team']; ?>
    </li>
<?php } ?>
</ul>
  </div>
  <div class="card">
<?php
$races = mysqli_query($conn, "SELECT * FROM races");
?>

<h2>Races</h2>
<ul>
<?php while ($r = mysqli_fetch_assoc($races)) { ?>
    <li>
        <?php echo $r['race_name']; ?> – <?php echo $r['location']; ?>
        (<?php echo $r['race_date']; ?>)
    </li>
<?php } ?>
</ul>

<?php
$results = mysqli_query($conn, "
    SELECT races.race_name, drivers.first_name, drivers.last_name, race_results.position, race_results.points
    FROM race_results
    JOIN races ON race_results.race_id = races.id
    JOIN drivers ON race_results.driver_id = drivers.id
    ORDER BY race_results.position
");
?>

<h2>Race Results</h2>
<ul>
<?php while ($res = mysqli_fetch_assoc($results)) { ?>
    <li>
        <?php echo $res['race_name']; ?>:
        <?php echo $res['position']; ?> –
        <?php echo $res['first_name']." ".$res['last_name']; ?>
        (<?php echo $res['points']; ?> pts)
    </li>
<?php } ?>
</ul>
  </div>
</div>

<?php
$search = "";
if (isset($_GET['q'])) {
    $search = $_GET['q'];
}

$news_sql = "
    SELECT news.title, news.content, news.image_path, users.full_name
    FROM news
    JOIN users ON news.created_by = users.id
";

if ($search != "") {
    $news_sql .= " WHERE news.title LIKE '%$search%' OR news.content LIKE '%$search%'";
}

$news = mysqli_query($conn, $news_sql);
?>
<div class="card" id="news">
<h2>News</h2>
<form method="get" class="searchbar">
    <input type="text" name="q" placeholder="Search news..." value="<?php echo htmlspecialchars($search); ?>">
    <button type="submit">Search</button>
    <a href="index.php">Reset</a>
</form>
<br>

<?php while ($n = mysqli_fetch_assoc($news)) { ?>
  <div class="news-item">
    <div>
      <?php if (!empty($n['image_path'])) { ?>
        <img src="<?php echo htmlspecialchars($n['image_path']); ?>" alt="news">
      <?php } else { ?>
        <div class="card" style="background:#0f0f13;border-style:dashed;color:var(--muted);text-align:center;padding:40px;">
          No image
        </div>
      <?php } ?>
    </div>

    <div>
      <h3 class="news-title"><?php echo htmlspecialchars($n['title']); ?></h3>
      <p class="news-body"><?php echo nl2br(htmlspecialchars($n['content'])); ?></p>

      <div class="news-meta">
        <span class="badge">F1 News</span>
        <span class="small">By <?php echo htmlspecialchars($n['full_name']); ?></span>
      </div>
    </div>
  </div>

  <hr class="hr">
<?php } ?>

</div>
<script src="app.js"></script>

</div>
