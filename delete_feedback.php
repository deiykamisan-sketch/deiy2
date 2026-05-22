<?php
include "db.php";

$id = $_GET['id'];

if (isset($_POST['confirm'])) {
    mysqli_query($conn, "DELETE FROM feedback WHERE id=$id");
    header("Location: feedback.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Delete Feedback</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="form-box">
    <h2 style="color:red;">Delete Feedback</h2>

    <p>Are you sure you want to delete this feedback?</p>

    <form method="POST">
        <button class="delete-btn" name="confirm">Yes, Delete</button>
    </form>

    <br>

    <a href="feedback.php" class="cancel-btn">Cancel</a>
</div>

</body>
</html>