<?php

include("database.php");

if(!isset($_SESSION['admin_id'])){
    header("Location: login.php");
    exit();
}

$admin_id = $_SESSION['admin_id'];


/* FETCH ADMIN DATA */

$query = "SELECT * FROM admins
          WHERE admin_id='$admin_id'";

$result = mysqli_query($conn, $query);

$admin = mysqli_fetch_assoc($result);


/* UPDATE PROFILE */

if(isset($_POST['update_profile'])){

    $full_name = trim($_POST['full_name']);
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $mobile = trim($_POST['mobile']);
    $password = trim($_POST['password']);

    /* VALIDATION */

    if(empty($full_name) || empty($username) || empty($email)){

        $error = "Required fields cannot be empty.";

    }else{

        /* PASSWORD HASHING */

        if(!empty($password)){

            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        }else{

            $hashed_password = $admin['password'];
        }

        /* UPDATE QUERY */

        $update = "UPDATE admins SET

                   full_name='$full_name',
                   username='$username',
                   email='$email',
                   mobile='$mobile',
                   password='$hashed_password'
                   WHERE admin_id='$admin_id'";

        mysqli_query($conn, $update);

        $_SESSION['admin_name'] = $full_name;

        $success = "Profile Updated Successfully.";

        header("Refresh:1");
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Profile Management</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<!-- Sidebar -->

<div class="sidebar">

    <h2 class="panel_heading">Admin Panel</h2>

 <a href="dashboard.php">Dashboard</a>
        <a href="orders.php">Orders</a>
        <a href="products.php">Products</a>
        <a href="categories.php">Categories</a>
        <a href="customers.php">Customers</a>
        <a href="profile.php">Profile</a>
        <a href="analytics.php">Analytics</a>
        <a href="logout.php">Logout</a>

</div>


<!-- Main Content -->

<div class="main_dashboard">

    <h1>Profile Management</h1>


    <!-- Messages -->

    <?php

    if(isset($error)){
        echo "<p style='color:red;'>$error</p>";
    }

    if(isset($success)){
        echo "<p style='color:green;'>$success</p>";
    }

    ?>


    <!-- Profile Form -->

    <form method="POST" enctype="multipart/form-data">

        <!-- Name -->

        <input
            type="text"
            name="full_name"
            class="login-input"
            placeholder="Full Name"
            required
            value="<?php echo $admin['full_name']; ?>"
        >


        <!-- Username -->

        <input
            type="text"
            name="username"
            class="login-input"
            placeholder="Username"
            required
            value="<?php echo $admin['username']; ?>"
        >


        <!-- Email -->

        <input
            type="email"
            name="email"
            class="login-input"
            placeholder="Email"
            required
            value="<?php echo $admin['email']; ?>"
        >


        <!-- Mobile -->

        <input
            type="text"
            name="mobile"
            class="login-input"
            placeholder="Mobile"
            value="<?php echo $admin['mobile']; ?>"
        >


        <!-- Password -->

        <input
            type="password"
            name="password"
            class="login-input"
            placeholder="New Password"
        >


        <button
            type="submit"
            name="update_profile"
            class="login-submit"
        >
            Update Profile
        </button>

    </form>

</div>

</body>
</html>