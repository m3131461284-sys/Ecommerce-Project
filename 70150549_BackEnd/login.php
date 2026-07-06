<!-- Username = admin, password = 12345678 -->



<?php

include("database.php");

if (isset($_POST['login'])) {

    $user_input = $_POST['user_input'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM admins 
            WHERE username='$user_input' 
            OR email='$user_input' 
            OR mobile='$user_input'";

    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {

        $row = mysqli_fetch_assoc($result);

       if(password_verify($password, $row['password'])) {

            $_SESSION['admin_id'] = $row['admin_id'];
            $_SESSION['admin_name'] = $row['full_name'];

            header("Location: dashboard.php");
            exit();
        } 
        else {
            $error = "Incorrect Password!";
        }
    }
     else {
        $error = "Admin Not Found!";
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Admin Login</title>
    <link rel="stylesheet" href="style.css">
</head>

<body class="login-body">

    <div class="login-container">

        <h2 class="admin_heading">Admin Login</h2>

        <?php
        if (isset($error)) {
            echo "<p style='color:red;'>$error</p>";
        }
        ?>

        <form method="POST">

            <input class="login-input" type="text" name="user_input" placeholder="Username / Email / Mobile" required>

            <input class="login-input" type="password" name="password" placeholder="Password" required>

            <button class="login-submit" type="submit" name="login">
                Login
            </button>

        </form>

        <p class="note">E-Commerce Admin Panel</p>

    </div>

</body>

</html>
