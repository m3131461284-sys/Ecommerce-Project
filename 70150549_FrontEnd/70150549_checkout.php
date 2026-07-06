<?php

include("includes/database.php");
include("includes/header.php");

/* REDIRECT TO LOGIN IF NOT LOGGED IN */
if(!isset($_SESSION['user_id'])){
    echo "<script>alert('Please Login to place an order')</script>";
    echo "<script>window.location='70150549_login.php'</script>";
    exit();
}

/* CHECK IF CART IS EMPTY */

if(empty($_SESSION['cart'])){

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <title>Checkout Page</title>

    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"
    integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw=="
    crossorigin="anonymous"
    referrerpolicy="no-referrer" />

    <link rel="stylesheet" href="style.css">

</head>

<body>

<div style="text-align:center; padding:100px;">

    <h1>Your Cart is Empty</h1>

    <br>

    <a href="70150549_product.php">

        <button class="btn_place_order">

            Continue Shopping

        </button>

    </a>

</div>

</body>
</html>

<?php
exit();

}

/* PLACE ORDER */

/* PLACE ORDER */

if(isset($_POST['place_order'])){

    $user_id        = $_SESSION['user_id']; 
    $full_name      = $_POST['customer_name'];
    $email          = $_POST['customer_email'];
    $phone          = $_POST['customer_phone'];
    $address        = $_POST['customer_address'];
    $city           = $_POST['customer_city'];
    $payment_method = $_POST['payment_method'];
    $total_amount = 0;

    foreach($_SESSION['cart'] as $item){

        $subtotal = $item['price'] * $item['quantity'];
        $total_amount += $subtotal;

    }

    /* ADD SHIPPING */

    $total_amount = $total_amount + 200;

    /* INSERT ORDER */

$insert_order = "INSERT INTO orders
    (
        user_id,
        full_name,
        email,
        phone,
        address,
        city,
        payment_method,
        total_amount
    )

    VALUES
    (
        '$user_id',
        '$full_name',
        '$email',
        '$phone',
        '$address',
        '$city',
        '$payment_method',
        '$total_amount'
    )";

    mysqli_query($conn, $insert_order);

    /* GET ORDER ID */

    $order_id = mysqli_insert_id($conn);

    /* INSERT ORDER ITEMS */

    foreach($_SESSION['cart'] as $product_id => $item){

        $quantity = $item['quantity'];
        $price    = $item['price'];

        $insert_items = "INSERT INTO order_items
        (
            order_id,
            product_id,
            quantity,
            price
        )

        VALUES
        (
            '$order_id',
            '$product_id',
            '$quantity',
            '$price'
        )";

        mysqli_query($conn, $insert_items);

    }

    /* CLEAR CART */

    unset($_SESSION['cart']);

    echo "<script>alert('Order Placed Successfully')</script>";
    echo "<script>window.location='70150549_home.php'</script>";

}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <title>Checkout Page</title>

    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"
    integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw=="
    crossorigin="anonymous"
    referrerpolicy="no-referrer" />

    <link rel="stylesheet" href="style.css">

</head>

<body>

<div class="container_checkout">

    <!-- Customer Information -->

    <form method="POST" class="form-section-checkout">

        <h2 class="customer_info">Customer Information</h2>

        <input class="checkout_input"
        type="text"
        name="customer_name"
        placeholder="Full Name"
        required>

        <input class="checkout_input"
        type="email"
        name="customer_email"
        placeholder="Email"
        required>

        <input class="checkout_input"
        type="text"
        name="customer_phone"
        placeholder="Phone Number"
        required>

        <input class="checkout_input"
        type="text"
        name="customer_address"
        placeholder="Address"
        required>

        <input class="checkout_input"
        type="text"
        name="customer_city"
        placeholder="City"
        required>

        <h2 class="payment_method">Payment Method</h2>

        <select class="checkout_select" name="payment_method">

            <option>Credit Card</option>
            <option>Debit Card</option>
            <option>Cash on Delivery</option>

        </select>

        <button class="btn_place_order"
        type="submit"
        name="place_order">

            Place Order

        </button>

    </form>

    <!-- Order Summary -->

    <div class="summary-section-checkout">

        <h2 class="order_summary">Order Summary</h2>

        <?php

        $grand_total = 0;

        foreach($_SESSION['cart'] as $item){

            $subtotal = $item['price'] * $item['quantity'];
            $grand_total += $subtotal;

        ?>

        <div class="summary-box">

            <p>

                <?php echo $item['name']; ?>

                ×

                <?php echo $item['quantity']; ?>

            </p>

            <p>

                Rs. <?php echo $subtotal; ?>

            </p>

        </div>

        <?php } ?>

        <div class="summary-box">

            <p>Shipping</p>

            <p>Rs. 200</p>

        </div>

        <div class="summary-box total">

            <p>Total</p>

            <p>

                Rs. <?php echo $grand_total + 200; ?>

            </p>

        </div>

    </div>

</div>

</body>
</html>
