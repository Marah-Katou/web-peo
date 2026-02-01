<?php
session_start();
include "cononDatabase.php";

$email = $_POST['email'];
$password = $_POST['password'];

$sql = "SELECT * FROM users 
        WHERE email='$email' 
        AND password='$password'";

$result = mysqli_query($con, $sql);

if (mysqli_num_rows($result) == 1) {
    $_SESSION['user_email'] = $email;

    header("Location: Dashboard.php");
    exit();

} else {
    echo "Invalid email or password";
}
?>
