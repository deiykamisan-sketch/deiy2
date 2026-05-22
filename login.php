<?php
if (isset($_GET['success'])) {
    echo "<p style='color:green;text-align:center;'>Account created! Please login.</p>";
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="form-box">
    <h2>Login</h2>

    <form action="login_process.php" method="POST">
        <input type="text" name="username" placeholder="Username" required>
        
        <input type="password" name="password" placeholder="Password" required>
        
        <button type="submit">Login</button>
    </form>
</div>

</body>
</html>