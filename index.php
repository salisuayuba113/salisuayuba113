<?php 
  include 'db.php';
    if (isset($_POST['submit'])) {
        $fullname =    $_POST['fullname'];
        $email = $_POST['email'];
        $username =  $_POST['username'];
        $password =   $_POST['password'];

        $sql = "INSERT INTO register_form (fullname, email, username, password) VALUES('$fullname', '$email', '$username', $password) ";
        mysqli_query($conn, $sql);
        echo "<script></script>";
    }
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <title></title>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link href="css/style.css" rel="stylesheet">
        <script>alert("Record added successfully")</script>
    </head>
    <body>
        <form method = "POST">
            <input type="text" name="fullname" id="" value="" placeholder = "Enter Full Name">
            <br><br>
            <input type="email" name="email" id="" value="" placeholder = "Enter Your Email">
            <br><br>
            <input type="text" name="username" value="" placeholder = "Enter Your Username">
            <br><br>
            <input type="password" name="password" id="" value="" placeholder = "Enter Your Password">
            <br><br>
            <button name="submit">REGISTER NOW</button>
        </form>
    </body>
</html>