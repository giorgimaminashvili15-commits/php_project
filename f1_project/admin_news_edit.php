<?php
include "admin_guard.php";
include "db.php";

$id = $_GET['id'];

$res = mysqli_query($conn, "SELECT * FROM news WHERE id=$id");
$news = mysqli_fetch_assoc($res);

if (isset($_POST['update'])) {
    $title = $_POST['title'];
    $content = $_POST['content'];

    $image_sql = "";

    if (isset($_FILES['image']) && $_FILES['image']['name'] != "") {
        if ($news['image_path'] && file_exists($news['image_path'])) {
            unlink($news['image_path']);
        }

        $filename = time() . "_" . basename($_FILES['image']['name']);
        $target = "uploads/" . $filename;

        if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
            $image_sql = ", image_path='$target'";
        }
    }

    mysqli_query($conn, "
        UPDATE news 
        SET title='$title', content='$content' $image_sql
        WHERE id=$id
    ");

    header("Location: admin.php");
    exit;
}
?>

<h2>Edit News</h2>
<link rel="stylesheet" href="style.css">

<p><a href="admin.php">Back</a></p>

<form method="post" enctype="multipart/form-data">
    Title:<br>
    <input type="text" name="title" value="<?php echo $news['title']; ?>" style="width:400px;"><br><br>

    Content:<br>
    <textarea name="content" style="width:400px; height:120px;"><?php echo $news['content']; ?></textarea><br><br>

    Replace image (optional):<br>
    <input type="file" name="image"><br><br>

    <button type="submit" name="update">Update</button>
</form>
