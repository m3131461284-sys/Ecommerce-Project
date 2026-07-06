<?php

include("includes/database.php");
include("includes/header.php");

if(!isset($_SESSION['user_id'])){
    echo "<script>alert('Please Login or Sign Up to access the cart')</script>";
    echo "<script>window.location='70150549_login.php'</script>";
    exit();
}

/* ADD TO CART */
if (isset($_POST['product_id'])) {

    $product_id = $_POST['product_id'];
    $quantity   = (int)$_POST['product_quantity'];

    if ($quantity < 1) $quantity = 1;

    $result = mysqli_query($conn, "SELECT * FROM products WHERE product_id='$product_id'");
    $row    = mysqli_fetch_array($result);

    if ($row) {

    // Fix image path
    $image = $row['product_image'];
    if (strpos($image, 'images/') === 0) {
        $image = '../70150549_BackEnd/' . $image;
    } else {
        $image = '../70150549_BackEnd/images/' . $image;
    }

    if (isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id]['quantity'] += $quantity;
    } else {
        $_SESSION['cart'][$product_id] = [
            'name'     => $row['product_name'],
            'price'    => $row['product_price'],
            'image'    => $image,
            'quantity' => $quantity
        ];
    }

    // Reduce stock in database
    mysqli_query($conn, "UPDATE products 
                         SET stock_quantity = stock_quantity - $quantity 
                         WHERE product_id = '$product_id' 
                         AND stock_quantity >= $quantity");
}

    header("Location: 70150549_product_detail.php?id=" . $product_id);
    exit();
}

/* REMOVE ITEM */
if (isset($_GET['remove'])) {
    $remove_id = $_GET['remove'];

    if (isset($_SESSION['cart'][$remove_id])) {
        $restore_qty = $_SESSION['cart'][$remove_id]['quantity'];

        // Restore stock back to database
        mysqli_query($conn, "UPDATE products 
                             SET stock_quantity = stock_quantity + $restore_qty 
                             WHERE product_id = '$remove_id'");

        unset($_SESSION['cart'][$remove_id]);
    }

    header("Location: 70150549_cart.php");
    exit();
}

/* UPDATE QUANTITY */
if (isset($_POST['update_cart'])) {
    foreach ($_POST['quantities'] as $pid => $qty) {
        $qty = (int)$qty;

        if (isset($_SESSION['cart'][$pid])) {
            $old_qty = $_SESSION['cart'][$pid]['quantity'];
            $diff = $qty - $old_qty;

            if ($qty < 1) {
                // Restore all stock and remove from cart
                mysqli_query($conn, "UPDATE products 
                                     SET stock_quantity = stock_quantity + $old_qty 
                                     WHERE product_id = '$pid'");
                unset($_SESSION['cart'][$pid]);
            } else {
                // Adjust stock based on difference
                if ($diff > 0) {
                    // User increased quantity — reduce stock
                    mysqli_query($conn, "UPDATE products 
                                         SET stock_quantity = stock_quantity - $diff 
                                         WHERE product_id = '$pid'
                                         AND stock_quantity >= $diff");
                } elseif ($diff < 0) {
                    // User decreased quantity — restore stock
                    $restore = abs($diff);
                    mysqli_query($conn, "UPDATE products 
                                         SET stock_quantity = stock_quantity + $restore 
                                         WHERE product_id = '$pid'");
                }
                $_SESSION['cart'][$pid]['quantity'] = $qty;
            }
        }
    }

    header("Location: 70150549_cart.php");
    exit();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Cart</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"
        integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="style.css">
    <link rel="icon" href="images/amzaon_icon.png">
</head>
<body>

<h1 class="shopping_cart_heading">Your Shopping Cart</h1>

<div class="cart-container">

<?php

$total = 0;

if (empty($_SESSION['cart'])) {

    echo "<h2 style='text-align:center; padding:40px;'>Your cart is empty</h2>";
    echo "<div style='text-align:center;'>
            <a href='70150549_product.php'>
                <button class='checkout-btn'>Continue Shopping</button>
            </a>
          </div>";

} else { ?>

    <form method="POST" action="70150549_cart.php">

        <?php foreach ($_SESSION['cart'] as $product_id => $item) {

            $subtotal = $item['price'] * $item['quantity'];
            $total   += $subtotal;
        ?>

        <div class="cart-item">

            <img src="<?php echo $item['image']; ?>" width="150">

            <h2><?php echo $item['name']; ?></h2>

            <p>Price: Rs. <?php echo number_format($item['price'], 2); ?></p>

            <p>
                Quantity:
                <input
                    type="number"
                    name="quantities[<?php echo $product_id; ?>]"
                    value="<?php echo $item['quantity']; ?>"
                    min="1"
                    style="width: 60px;">
            </p>

            <p>Subtotal: Rs. <?php echo number_format($subtotal, 2); ?></p>

            <a href="70150549_cart.php?remove=<?php echo $product_id; ?>"
               style="color: red;">
               Remove
            </a>

        </div>
        <hr>

        <?php } ?>

        <button type="submit" name="update_cart" class="checkout-btn">
            Update Cart
        </button>

    </form>

    <h2>Total: Rs. <?php echo number_format($total, 2); ?></h2>

    <br>

    <a href="70150549_checkout.php">
        <button class="checkout-btn">Proceed to Checkout</button>
    </a>

    <a href="70150549_product.php">
        <button class="checkout-btn" style="background: grey;">
            Continue Shopping
        </button>
    </a>

<?php } ?>

</div>

</body>
</html>
