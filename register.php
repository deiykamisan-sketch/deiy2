<?php
include "db.php";

if (isset($_POST['register'])) {
    $u = $_POST['username'];
    $e = $_POST['email'];
    $p = password_hash($_POST['password'], PASSWORD_DEFAULT);

    mysqli_query($conn, "INSERT INTO users(username,email,password)
VALUES('$u','$e','$p')");

header("Location: login.php?success=1");
exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="form-box">
    <h2>Create Account</h2>

    <form method="POST">
        <input type="text" name="username" placeholder="Username" required>

        <input type="email" name="email" placeholder="Email" required>

        <input type="password" name="password" placeholder="Password" required>

        <button name="register">Register</button>
    </form>

    <p style="margin-top:10px;">
        Already have an account?
        <a href="login.php">Login</a>
    </p>
</div>

</body>
</html>