<?php   
include("includes/database.php");
/* CHECK IF LOGGED IN USER STILL EXISTS IN DATABASE */
if(isset($_SESSION['user_id'])){
    $check_user = mysqli_query($conn, "SELECT user_id FROM users WHERE user_id='".$_SESSION['user_id']."'");
    
    if(mysqli_num_rows($check_user) == 0){
        // User was deleted by admin — clear session and redirect to login
        session_destroy();
        echo "<script>alert('Your account has been removed. Please contact support.')</script>";
        echo "<script>window.location='70150549_login.php'</script>";
        exit();
    }
}
?>




<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="includes/style.css">

</head>

<body>

    <!-- Navbar -->
    <header>
        <div class="navbar">
            <div class="nav-logo border">
                <div class="logo"></div>
            </div>

            <div class="nav-address border">
                <p class="add-first">Deliever to</p>
                <div class="add-icon">
                    <i class="fa-solid fa-location-dot"></i>
                    <p class="add-sec">Pakistan</p>
                </div>
            </div>

            <!-- <div class="nav-search">
                <select class="search-select" id="">
                    <option value="">All</option>
                    <option value="">All Departments</option>
                    <option value="">Air & Crafts</option>
                    <option value="">Automotive</option>
                    <option value="">Baby</option>
                    <option value="">Beauty & Personal Care</option>
                    <option value="">Boy's Fashion</option>
                    <option value="">Books</option>
                    <option value="">Computers</option>
                    <option value="">Deals</option>

                    <input class="search-input" type="text" placeholder="Search Amazon">

                    <div class="search-icon">
                        <i class="fa-solid fa-magnifying-glass"></i>
                    </div>
                </select>
            </div> -->

            <div class="signin border">

                <?php

                if (isset($_SESSION['user_name'])) {

                    echo "<a href='#'>Hello, " . $_SESSION['user_name'] . "</a>";
                } else {

                    echo "<a href='70150549_signUp.php'>Hello, Sign In</a>";
                }

                ?>

            </div>

            <?php if (isset($_SESSION['user_name'])) { ?>

                <div class="login border">

                    <a href="70150549_logout.php">

                        Logout

                    </a>

                </div>

            <?php } else { ?>

                <div class="login border">

                    <a href="70150549_login.php">

                        Login

                    </a>

                </div>

            <?php } ?>


        </div>

        <div class="sec-nav ">
            <ul>
                <li> <a class="border" href="70150549_home.php">Home</a> </li>
                <li> <a class="border" href="70150549_product.php">Products</a> </li>
                <li> <a class="border" href="70150549_aboutUs.php">About Us</a> </li>
                <li> <a class="border" href="70150549_contactUs.php">Contact Us</a> </li>
                <li> <a class="border" href="70150549_myorders.php">My Orders</a> </li>
                <li> <a class="border" href="70150549_checkout.php">Check Out</a> </li>
                <li> <a class="border" href="70150549_cart.php">Cart</a> </li>
            </ul>
        </div>
    </header>

</body>

</html>