<?php
include "admin_guard.php";
include "db.php";

$news = mysqli_query($conn, "
    SELECT news.*, users.full_name 
    FROM news 
    JOIN users ON news.created_by = users.id
    ORDER BY news.published_at DESC
");
?>
<link rel="stylesheet" href="style.css">

<h2>Admin Panel</h2>

<p>
  <a href="index.php">Home</a> |
  <a href="admin_news_add.php">Add News</a> |
  <a href="logout.php">Logout</a>
</p>

<h3>News List (CRUD)</h3>

<table border="1" cellpadding="6">
  <tr>
    <th>ID</th>
    <th>Title</th>
    <th>Author</th>
    <th>Published</th>
    <th>Image</th>
    <th>Actions</th>
  </tr>

  <?php while ($n = mysqli_fetch_assoc($news)) { ?>
    <tr>
      <td><?php echo $n['id']; ?></td>
      <td><?php echo $n['title']; ?></td>
      <td><?php echo $n['full_name']; ?></td>
      <td><?php echo $n['published_at']; ?></td>
      <td><?php echo $n['image_path'] ? "YES" : "NO"; ?></td>
      <td>
        <a href="admin_news_edit.php?id=<?php echo $n['id']; ?>">Edit</a> |
        <a href="admin_news_delete.php?id=<?php echo $n['id']; ?>" onclick="return confirm('Delete this news?');">Delete</a>
      </td>
    </tr>
  <?php } ?>
</table>
