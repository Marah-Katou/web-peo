<?php
session_start();

if (!isset($_SESSION['user_email'])) {
    header("Location: login.php");
}
?>

<h2>Welcome <?php echo $_SESSION['user_email']; ?></h2>