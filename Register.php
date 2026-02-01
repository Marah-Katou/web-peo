<?php
include "cononDatabase.php";

if (isset($_POST['register'])) {

    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirm = $_POST['confirm_password'];

    if ($password != $confirm) {
        echo "Passwords do not match";
        exit();
    }

    $check = "SELECT * FROM users WHERE email='$email'";
        $result = mysqli_query($con, $check);

    if (mysqli_num_rows($result) > 0) {
        echo "Email already exists";
        exit();
    }

    $sql = "INSERT INTO users (email, password)
            VALUES ('$email', '$password')";

    if (mysqli_query($con, $sql)) {
        echo "Register success";
    } else {
        echo "Error";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
</head>
<body>

<center>
    <h2>Register</h2>

    <form method="post">
        <label>Email</label><br>
        <input type="email" name="email" required><br><br>

        <label>Password</label><br>
        <input type="password" name="password" required><br><br>

        <label>Confirm Password</label><br>
        <input type="password" name="confirm_password" required><br><br>

        <input type="submit" name="register" value="Register">
    </form>
</center>

</body>
</html>