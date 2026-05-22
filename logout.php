<?php
session_start();
session_destroy();
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="form-box">
    <h2>You have logged out</h2>
    <a href="login.php">Login Again</a>
</div>

</body>
</html>