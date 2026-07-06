<?php

include("includes/database.php");

if(isset($_POST['reset'])){

    $email = $_POST['email'];

    $check_email = "SELECT * FROM users WHERE email='$email'";
    $run_email = mysqli_query($conn, $check_email);

    if(mysqli_num_rows($run_email) > 0){

    $token = rand(100000, 999999);

    $update_token = "UPDATE users SET reset_token='$token' WHERE email='$email'";
    $result = mysqli_query($conn, $update_token);

    if($result && mysqli_affected_rows($conn) > 0){
        echo "<script>alert('Your Reset Code is: $token')</script>";
        echo "<script>window.location='70150549_resetPassword.php'</script>";
    } else {
        echo "<script>alert('Token update failed: " . mysqli_error($conn) . "')</script>";
    }

} else {
    echo "<script>alert('Email not found')</script>";
}

}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Forgot Password</title>

    <link rel="stylesheet" href="70150549_login.css">
</head>

<body>

<div class="login-container">

    <h2>Forgot Password</h2>

    <form method="POST">

        <div class="input-box">

            <input type="email"
                name="email"
                placeholder="Enter Email"
                required>

        </div>

        <button type="submit"
            name="reset">

            Send Reset Code

        </button>

    </form>

</div>

</body>
</html>