<?php
session_start();
include "db.php";

$u = $_POST['username'];
$p = $_POST['password'];

$res = mysqli_query($conn, "SELECT * FROM users WHERE username='$u'");

if ($row = mysqli_fetch_assoc($res)) {
    if (password_verify($p, $row['password'])) {
        $_SESSION['user'] = $row['username'];
        $_SESSION['email'] = $row['email'];
        header("Location: index.php");
    } else {
        echo "Wrong password";
    }
} else {
    echo "User not found";
}
?>