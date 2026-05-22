<?php
session_start();
include "db.php";

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tech Blog</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<header>
    <h1>💻 Tech Blog</h1>
    <p>Welcome <?php echo $_SESSION['user']; ?></p>
</header>

<nav>
    <a href="index.php">Home</a>
    <a href="posts.php">Posts</a>
    <a href="add_post.php">Add Post</a>
    <a href="about.php">About</a>
    <a href="contact.php">Contact</a>
    <a href="feedback.php">Feedback</a>
    <a href="logout.php">Logout</a>
</nav>

<div class="container">
    <h2>Latest Tech Posts</h2>

<?php
$res = mysqli_query($conn, "SELECT * FROM posts ORDER BY id DESC");

while ($row = mysqli_fetch_assoc($res)) {
    echo "<div class='post'>
        <h3>{$row['title']}</h3>
        <p>{$row['content']}</p>
    </div>";
}
?>
</div>

<footer>© 2026 Tech Blog</footer>

</body>
</html>