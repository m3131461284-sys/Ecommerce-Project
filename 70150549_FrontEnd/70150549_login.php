<?php

include("includes/database.php");

if(isset($_POST['login'])){

    $email    = $_POST['email'];
    $password = $_POST['password'];

    $get_user = "SELECT * FROM users
                 WHERE email='$email'
                 AND password='$password'";

    $run_user = mysqli_query($conn, $get_user);

    if(mysqli_num_rows($run_user) > 0){

        $row_user = mysqli_fetch_array($run_user);

        /* CHECK IF USER IS BLOCKED */
        if($row_user['is_blocked'] == 1){
            echo "<script>alert('Your account has been blocked. Please contact support.')</script>";
        } else {
            $_SESSION['user_id']   = $row_user['user_id'];
            $_SESSION['user_name'] = $row_user['first_name'];
            echo "<script>alert('Login Successful')</script>";
            echo "<script>window.location='70150549_home.php'</script>";
        }

    } else {
        echo "<script>alert('Invalid Email or Password')</script>";
    }

}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>

    <link rel="stylesheet" href="70150549_login.css">

    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">

</head>

<body>

<div class="login-container">

    <h2>Login</h2>

    <form method="POST">

        <div class="input-box">

            <input type="email"
                name="email"
                placeholder="Email"
                required>

        </div>

        <div class="input-box">

            <input type="password"
                name="password"
                placeholder="Password"
                required>

        </div>

        <div class="options">

            <a href="70150549_forgetPassword.php">

                Forgot Password?

            </a>

        </div>

        <button type="submit"
            name="login">

            Login

        </button>

        <p>

            Don't have an account?

            <a href="70150549_signUp.php">

                Sign Up

            </a>

        </p>

    </form>

</div>

</body>
</html>