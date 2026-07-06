<?php

include("includes/database.php");
include("includes/header.php");

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us</title>
    
    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"
    integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw=="
    crossorigin="anonymous"
    referrerpolicy="no-referrer" />

    <link rel="stylesheet" href="style.css">

    <link rel="icon" href="images/amzaon_icon.png">
    
</head>

<body>

     <!-- About Header -->

    <header class="about-us">

        <h1>About Our Store</h1>

    </header>

    <!-- About Section -->

    <section class="about">

        <h2>Who We Are</h2>

        <p>
            Welcome to our online store! We started our journey in 2023 with the goal
            of providing high-quality products at affordable prices. Our mission is
            to make shopping easy and enjoyable for everyone.
        </p>

        <h2>Our Mission</h2>

        <p>
            Our mission is to deliver the best products with excellent customer service
            and fast delivery. We believe in quality, trust, and customer satisfaction.
        </p>

        <h2>Our Values</h2>

        <ul>
            <li>Customer Satisfaction</li>
            <li>Quality Products</li>
            <li>Honesty & Trust</li>
            <li>Innovation</li>
        </ul>

    </section>

    <!-- Team Section -->

    <section class="team">

        <h2>Meet Our Team</h2>

        <div class="team-container">

            <div class="member">

                <img src="images/owner.jpeg" alt="Member 1">

                <h3>Mohsin Zaheer</h3>

                <p>Founder & CEO</p>

            </div>

            <div class="member">

                <img src="images/owner.jpeg" alt="Member 2">

                <h3>Sherjeel Shaukat</h3>

                <p>Marketing Manager</p>

            </div>

        </div>

    </section>

</body>
</html>

<?php

include("includes/footer.php");

?>