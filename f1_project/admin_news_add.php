<?php
include "admin_guard.php";
include "db.php";

if (isset($_POST['add'])) {
    $title = $_POST['title'];
    $content = $_POST['content'];
    $user_id = $_SESSION['user_id'];

    $image_path = NULL;

    if (isset($_FILES['image']) && $_FILES['image']['name'] != "") {
        $filename = time() . "_" . basename($_FILES['image']['name']);
        $target = "uploads/" . $filename;

        if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
            $image_path = $target;
        }
    }

    $imgValue = $image_path ? "'$image_path'" : "NULL";

    mysqli_query($conn, "INSERT INTO news (title, content, image_path, created_by)
                         VALUES ('$title', '$content', $imgValue, $user_id)");

    header("Location: admin.php");
    exit;
}
?>

<h2>Add News</h2>
<link rel="stylesheet" href="style.css">

<p><a href="admin.php">Back to Admin</a></p>

<form method="post" enctype="multipart/form-data">
    Title:<br>
    <input type="text" name="title" required style="width:400px;"><br><br>

    Content:<br>
    <textarea name="content" required style="width:400px; height:120px;"></textarea><br><br>

    Image (optional):<br>
    <input type="file" name="image"><br><br>

    <button type="submit" name="add">Add News</button>
</form>
