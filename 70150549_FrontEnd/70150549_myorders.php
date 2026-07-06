<?php

include("includes/database.php");
include("includes/header.php");

/* FETCH ALL ORDERS */

$get_orders = "SELECT * FROM orders ORDER BY order_date DESC";

$run_orders = mysqli_query($conn, $get_orders);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>My Orders</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <link rel="stylesheet" href="style.css">
    <link rel="icon" href="images/amzaon_icon.png" >

</head>

<body>

<div class="orders-container">

    <h1>My Orders</h1>

    <?php

    while($row = mysqli_fetch_array($run_orders)){

        $order_id     = $row['order_id'];
        $order_date   = $row['order_date'];
        $status       = $row['order_status'];
        $total_amount = $row['total_amount'];

    ?>

    <div class="order-box">

        <h2>Order ID: <?php echo $order_id; ?></h2>

        <p><strong>Order Date:</strong> <?php echo $order_date; ?></p>

        <p><strong>Status:</strong> <?php echo $status; ?></p>

        <p><strong>Total Amount:</strong> Rs. <?php echo $total_amount; ?></p>

        <br>

        <a class="view-btn"
           href="70150549_orderDetail.php?order_id=<?php echo $order_id; ?>">

           View Details

        </a>

    </div>

    <?php } ?>

</div>

</body>
</html>
