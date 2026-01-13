<?php
include "admin_guard.php";
include "db.php";

$id = $_GET['id'];

$res = mysqli_query($conn, "SELECT image_path FROM news WHERE id=$id");
$row = mysqli_fetch_assoc($res);

if ($row && $row['image_path']) {
    if (file_exists($row['image_path'])) {
        unlink($row['image_path']);
    }
}

mysqli_query($conn, "DELETE FROM news WHERE id=$id");

header("Location: admin.php");
exit;
?>
