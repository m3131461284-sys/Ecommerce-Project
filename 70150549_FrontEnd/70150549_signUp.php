<?php

include("includes/database.php");

if(isset($_POST['signup'])){

    $first_name = $_POST['firstname'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $gender = $_POST['gender'];
    $dob = $_POST['dob'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];

    /* CHECK PASSWORD */

    if($password != $confirm_password){

        echo "<script>alert('Passwords do not match')</script>";

    } else {

        /* CHECK EMAIL */

        $check_email = "SELECT * FROM users WHERE email='$email'";
        $run_email = mysqli_query($conn, $check_email);

        if(mysqli_num_rows($run_email) > 0){

            echo "<script>alert('Email already exists')</script>";

        } else {

            $insert_user = "INSERT INTO users
            (
                first_name,
                email,
                password,
                gender,
                date_of_birth,
                phone_number,
                address
            )

            VALUES
            (
                '$first_name',
                '$email',
                '$password',
                '$gender',
                '$dob',
                '$phone',
                '$address'
            )";

            mysqli_query($conn, $insert_user);

            echo "<script>alert('Account Created Successfully')</script>";
            echo "<script>window.location='70150549_login.php'</script>";

        }

    }

}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">

    <link rel="stylesheet" href="70150549_signup.css">
</head>

<body>

<div class="wrapper">

    <h1 class="h1-class">Sign Up</h1>

    <form method="POST">

        <div class="input-box">
            <input type="text"
                placeholder="Firstname"
                name="firstname"
                required>
        </div>

        <div class="input-box">
            <input type="email"
                placeholder="Email"
                name="email"
                required>
        </div>

        <div class="input-box">
            <input type="password"
                placeholder="Password"
                name="password"
                required>
        </div>

        <div class="input-box">
            <input type="password"
                placeholder="Confirm Password"
                name="confirm_password"
                required>
        </div>

        <div class="gender-class">

            <label>
                <input type="radio" name="gender" value="Male"> Male
            </label>

            <label>
                <input type="radio" name="gender" value="Female"> Female
            </label>

            <label>
                <input type="radio" name="gender" value="Other"> Other
            </label>

        </div>

        <div class="input-box">
            <label>Date of Birth</label><br>
            <input type="date"
                name="dob"
                required>
        </div>

        <div class="input-box">
            <label>Phone Number</label><br>
            <input type="text"
                placeholder="0321*******"
                name="phone"
                required>
        </div>

        <div class="input-box-address">

            <label>Address</label><br>

            <textarea name="address" required></textarea>

        </div>

        <button id="sign-up"
            type="submit"
            name="signup">

            Sign Up

        </button>

    </form>

    <p>
        Already have an account?
        <a href="70150549_login.php">Login</a>
    </p>

</div>

</body>
</html>