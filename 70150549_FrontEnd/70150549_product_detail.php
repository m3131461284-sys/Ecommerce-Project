<?php
include("includes/database.php");
include("includes/header.php");

/* GET PRODUCT ID */
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: 70150549_product.php");
    exit();
}

$product_id = $_GET['id'];

/* FETCH SINGLE PRODUCT */
$get_product = "SELECT products.*, categories.category_name 
                FROM products 
                INNER JOIN categories 
                ON products.category_id = categories.category_id
                WHERE product_id='$product_id'";

$run_product = mysqli_query($conn, $get_product);
$row_product = mysqli_fetch_array($run_product);

/* IF PRODUCT NOT FOUND */
if (!$row_product) {
    header("Location: 70150549_product.php");
    exit();
}

$product_name        = $row_product['product_name'];
$product_price       = $row_product['product_price'];
$product_description = $row_product['product_description'];
$category_name       = $row_product['category_name'];
$stock_quantity      = $row_product['stock_quantity'];

/* FIX IMAGE PATH */
$product_image = $row_product['product_image'];
if (strpos($product_image, 'images/') === 0) {
    $product_image = '../70150549_BackEnd/' . $product_image;
} else {
    $product_image = '../70150549_BackEnd/images/' . $product_image;
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $product_name; ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <link rel="icon" href="images/amzaon_icon.png">
</head>

<body>

    <!-- Detail Section -->
    <div class="details-container">

        <!-- Product Image -->
        <div class="image-section">
            <img
                id="productImage"
                src="<?php echo $product_image; ?>"
                alt="<?php echo $product_name; ?>">
        </div>

        <!-- Product Info -->
        <div class="info-section">

            <h2 id="productName"><?php echo $product_name; ?></h2>

            <p class="category">Category: <?php echo $category_name; ?></p>

            <p id="productPrice" class="price">
                Rs. <?php echo $product_price; ?>
            </p>

            <p id="productDescription" class="description">
                <?php echo $product_description; ?>
            </p>

            <!-- Stock Status -->
            <?php if ($stock_quantity > 0) { ?>
                <p style="color: green;">
                    In Stock (<?php echo $stock_quantity; ?> available)
                </p>
            <?php } else { ?>
                <p style="color: red;">Out of Stock</p>
            <?php } ?>

            <?php if (isset($_GET['added']) && $_GET['added'] == 1) { ?>
                <p style="color: green; font-weight: bold;">
                    ✓ Product added to cart successfully!
                </p>
            <?php } ?>

            <!-- Add to Cart Form -->
            <?php if ($stock_quantity > 0) { ?>

                <form action="70150549_cart.php" method="post">

                    <input type="hidden"
                        name="product_id"
                        value="<?php echo $product_id; ?>">

                    <div>
                        <input
                            type="number"
                            name="product_quantity"
                            id="product_quantity"
                            placeholder="Quantity"
                            min="1"
                            max="<?php echo $stock_quantity; ?>"
                            value="1"
                            required>
                    </div>

                    <button
                        id="add_to_cart_btn"
                        class="cart-btn"
                        type="submit"
                        name="add_to_cart">
                        Add to Cart
                    </button>

                </form>

            <?php } else { ?>

                <button class="cart-btn" disabled style="background: grey;">
                    Out of Stock
                </button>

            <?php } ?>

        </div>

    </div>

</body>

</html>

<?php include("includes/footer.php"); ?>