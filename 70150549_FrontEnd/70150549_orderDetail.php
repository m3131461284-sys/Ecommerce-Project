<?php

include("includes/database.php");
include("includes/header.php");

/* GET ORDER ID */

$order_id = $_GET['order_id'];

/* FETCH ORDER */

$get_order = "SELECT * FROM orders
              WHERE order_id='$order_id'";

$run_order = mysqli_query($conn, $get_order);

$row_order = mysqli_fetch_array($run_order);

/* FETCH ORDER ITEMS */

$get_items = "SELECT * FROM order_items
              WHERE order_id='$order_id'";

$run_items = mysqli_query($conn, $get_items);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Order Details</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <link rel="stylesheet" href="style.css">
    <link rel="icon" href="images/amzaon_icon.png" >


</head>

<body>

<div class="details-container">

    <div class="detail-box">

        <h1>Order Details</h1>

        <p><strong>Order ID:</strong> <?php echo $row_order['order_id']; ?></p>

        <p><strong>Order Date:</strong> <?php echo $row_order['order_date']; ?></p>

        <p><strong>Status:</strong> <?php echo $row_order['order_status']; ?></p>

        <p><strong>Customer:</strong> <?php echo $row_order['full_name']; ?></p>

        <p><strong>Email:</strong> <?php echo $row_order['email']; ?></p>

        <p><strong>Phone:</strong> <?php echo $row_order['phone']; ?></p>

        <p><strong>Address:</strong> <?php echo $row_order['address']; ?></p>

        <p><strong>City:</strong> <?php echo $row_order['city']; ?></p>

        <p><strong>Payment Method:</strong> <?php echo $row_order['payment_method']; ?></p>

        <p><strong>Estimated Delivery:</strong> 3 - 5 Working Days</p>

    </div>

    <div class="detail-box">

        <h2>Products</h2>

        <table>

            <tr>
                <th>Product ID</th>
                <th>Quantity</th>
                <th>Price</th>
            </tr>

            <?php

            while($row_item = mysqli_fetch_array($run_items)){

            ?>

            <tr>

                <td>
                    <?php echo $row_item['product_id']; ?>
                </td>

                <td>
                    <?php echo $row_item['quantity']; ?>
                </td>

                <td>
                    Rs. <?php echo $row_item['price']; ?>
                </td>

            </tr>

            <?php } ?>

        </table>

    </div>

    <div class="detail-box">

        <h2>Shipment Tracking</h2>

        <p>Your shipment is currently:
            <strong>
                <?php echo $row_order['order_status']; ?>
            </strong>
        </p>

        <br>

        <a href="70150549_contactUs.php"
           class="support-btn">

           Contact Customer Support

        </a>

    </div>

</div>

</body>
</html>

