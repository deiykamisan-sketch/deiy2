<?php
include "db.php";

if (isset($_POST['add'])) {
    $n = $_POST['name'];
    $e = $_POST['email'];
    $c = $_POST['comment'];

    mysqli_query($conn, "INSERT INTO feedback(name,email,comment)
        VALUES('$n','$e','$c')");
}
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="form-box">
    <h2>Feedback</h2>

    <form method="POST">
        <input type="text" name="name" placeholder="Name" required>
        <input type="email" name="email" placeholder="Email" required>
        <textarea name="comment" placeholder="Your feedback..." required></textarea>
        <button name="add">Submit</button>
    </form>
</div>

</body>
</html>
<?php
$res = mysqli_query($conn, "SELECT * FROM feedback ORDER BY id DESC");

while ($row = mysqli_fetch_assoc($res)) {
    echo "<div class='feedback-box'>
    
        <h3>{$row['name']}</h3>
        <p class='email'>{$row['email']}</p>
        
        <p class='comment'>{$row['comment']}</p>
        
        <div class='actions'>
            <a href='edit_feedback.php?id={$row['id']}'>Edit</a>
            <a href='delete_feedback.php?id={$row['id']}'>Delete</a>
        </div>

    </div>";
}
?>