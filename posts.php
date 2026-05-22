<?php include "db.php"; ?>

<link rel="stylesheet" href="style.css">

<h2>All Posts</h2>

<?php
$res = mysqli_query($conn, "SELECT * FROM posts");

while ($row = mysqli_fetch_assoc($res)) {
    echo "<div class='post'>
        <h3>{$row['title']}</h3>
        <p>{$row['content']}</p>
    </div>";
}
?>