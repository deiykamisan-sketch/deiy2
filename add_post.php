<?php
session_start();
include "db.php";

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}


if (isset($_POST['add_post'])) {
    $title = $_POST['title'];
    $content = $_POST['content'];

    mysqli_query($conn, "INSERT INTO posts(title, content)
    VALUES('$title','$content')");

    echo "<p style='text-align:center;color:green;'>Post Added Successfully!</p>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Post</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="form-box">
    <h2>Add New Post</h2>

    <form method="POST">
        <input type="text" name="title" placeholder="Post Title" required>

        <textarea name="content" placeholder="Post Content..." required></textarea>

        <button name="add_post">Add Post</button>
    </form>
</div>

</body>
</html>