<?php
include("includes/database.php");
include("includes/header.php");

/* FETCH PRODUCTS */
$get_products = "SELECT * FROM products 
                 WHERE product_id != '' 
                 ORDER BY product_id ASC";
$run_products = mysqli_query($conn, $get_products);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Amazon</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="style.css">
    <link rel="icon" href="images/amzaon_icon.png">
</head>
<body>

    <!-- Hero Section -->
    <div class="hero-sec">
        <div class="hero-msg">
            <p>
                You are on amazon.com. You can also shop on Amazon Pakistan for millions of products with fast local delivery.
                <a href="https://www.amazon.com/">Click here to go to amazon.com</a>
            </p>
        </div>
    </div>

    <div class="shop-section">

        <?php while ($row = mysqli_fetch_array($run_products)) {

            $product_id    = $row['product_id'];
            $product_name  = $row['product_name'];
            $product_price = $row['product_price'];

            // Fix image path — handle both formats
            $product_image = $row['product_image'];
            if (strpos($product_image, 'images/') === 0) {
                // Already has images/ prefix, point to backend folder
                $product_image = '../70150549_BackEnd/' . $product_image;
            } else {
                // No prefix, point directly to backend images folder
                $product_image = '../70150549_BackEnd/images/' . $product_image;
            }
        ?>

            <div class="box">
                <div class="box-content">

                    <h2><?php echo $product_name; ?></h2>

                    <div class="box-image"
                        style="background-image: url('<?php echo $product_image; ?>');">
                    </div>

                    <p>Rs. <?php echo $product_price; ?></p>

                    <a href="70150549_product_detail.php?id=<?php echo $product_id; ?>">
                        See Detail
                    </a>

                </div>
            </div>

        <?php } ?>

    </div>

</body>
</html>

<?php include("includes/footer.php"); ?>