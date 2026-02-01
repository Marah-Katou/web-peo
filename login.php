<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>login</title>
</head>
<body>
    <center>
     <h1>Hello in login page </h1>
     <?php
           if (isset($_GET["statusCode"])) {
            if ($_GET["statusCode"] == "201") {
                echo "<b> login success </b>";
            }
        }
?>
     <form action ="login_done.php" method="post">
            <label>email</label>
            <input type="email" name="email">
            <br>
            <label>password</label>
            <input type="password" name="password">
<br>
            <input type="submit" name="login" value="login">
     </form>
    </center>
</body>
</html>