<?php
include "db.php";

$id = $_GET['id'];
$res = mysqli_query($conn, "SELECT * FROM feedback WHERE id=$id");
$row = mysqli_fetch_assoc($res);

if (isset($_POST['update'])) {
    $n = $_POST['name'];
    $e = $_POST['email'];
    $c = $_POST['comment'];

    mysqli_query($conn, "UPDATE feedback 
    SET name='$n', email='$e', comment='$c'
    WHERE id=$id");

    header("Location: feedback.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Feedback</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="form-box">
    <h2>Edit Feedback</h2>

    <form method="POST">
        <input type="text" name="name" value="<?php echo $row['name']; ?>" required>
        
        <input type="email" name="email" value="<?php echo $row['email']; ?>" required>
        
        <textarea name="comment" required><?php echo $row['comment']; ?></textarea>
        
        <button name="update">Update</button>
    </form>
</div>

</body>
</html>