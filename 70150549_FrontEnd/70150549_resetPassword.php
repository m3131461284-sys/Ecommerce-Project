<?php

include("includes/database.php");

if(isset($_POST['change_password'])){

    $token = $_POST['token'];
    $new_password = $_POST['new_password'];

    $check_token = "SELECT * FROM users
                    WHERE reset_token='$token'";

    $run_token = mysqli_query($conn, $check_token);

    if(mysqli_num_rows($run_token) > 0){

        $update_password = "UPDATE users
                            SET password='$new_password',
                            reset_token=NULL
                            WHERE reset_token='$token'";

        mysqli_query($conn, $update_password);

        echo "<script>alert('Password Updated')</script>";
        echo "<script>window.location='70150549_login.php'</script>";

    } else {

        echo "<script>alert('Invalid Reset Code')</script>";

    }

}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Reset Password</title>

    <link rel="stylesheet" href="70150549_login.css">
</head>

<body>

<div class="login-container">

    <h2>Reset Password</h2>

    <form method="POST">

        <div class="input-box">

            <input type="text"
                name="token"
                placeholder="Enter Reset Code"
                required>

        </div>

        <div class="input-box">

            <input type="password"
                name="new_password"
                placeholder="New Password"
                required>

        </div>

        <button type="submit"
            name="change_password">

            Update Password

        </button>

    </form>

</div>

</body>
</html>