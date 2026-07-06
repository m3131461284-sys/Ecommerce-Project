<?php

include("includes/database.php");
include("includes/header.php");

/* SEARCH VARIABLES */
$search = "";
$category = "";

/* GET SEARCH */
if (isset($_GET['search'])) {
    $search = $_GET['search'];
}

/* GET CATEGORY */
if (isset($_GET['category'])) {
    $category = $_GET['category'];
}

/* PRODUCT QUERY */
$get_products = "SELECT products.*, categories.category_name 
                 FROM products 
                 INNER JOIN categories 
                 ON products.category_id = categories.category_id
                 WHERE product_id != ''";

/* SEARCH BY PRODUCT NAME */
if ($search != "") {
    $get_products .= " AND product_name LIKE '%$search%'";
}

/* FILTER BY CATEGORY */
if ($category != "") {
    $get_products .= " AND categories.category_name = '$category'";
}

$get_products .= " ORDER BY product_id ASC";

$run_products = mysqli_query($conn, $get_products);

/* FETCH ALL CATEGORIES FOR FILTER DROPDOWN */
$get_categories = "SELECT * FROM categories ORDER BY category_name ASC";
$run_categories = mysqli_query($conn, $get_categories);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <link rel="icon" href="images/amzaon_icon.png">
</head>
<body>

    <!-- Search and Filter Bar -->
    <div class="search-bar" style="padding: 20px; text-align: center;">

        <form method="GET" action="70150549_product.php">

            <input
                type="text"
                name="search"
                placeholder="Search products..."
                value="<?php echo $search; ?>"
                style="padding: 8px; width: 250px;">

            <select name="category" style="padding: 8px;">
                <option value="">All Categories</option>
                <?php while ($cat = mysqli_fetch_assoc($run_categories)) { ?>
                    <option value="<?php echo $cat['category_name']; ?>"
                        <?php if ($category == $cat['category_name']) echo "selected"; ?>>
                        <?php echo $cat['category_name']; ?>
                    </option>
                <?php } ?>
            </select>

            <button type="submit" style="padding: 8px 15px;">Search</button>

            <?php if ($search != "" || $category != "") { ?>
                <a href="70150549_product.php" style="padding: 8px 15px;">Clear</a>
            <?php } ?>

        </form>

    </div>

    <!-- Products -->
    <div class="shop-section">

        <?php

        $count = 0;

        while ($row = mysqli_fetch_array($run_products)) {

            $product_id    = $row['product_id'];
            $product_name  = $row['product_name'];
            $product_price = $row['product_price'];
            $category_name = $row['category_name'];

            // Fix image path
            $product_image = $row['product_image'];
            if (strpos($product_image, 'images/') === 0) {
                $product_image = '../70150549_BackEnd/' . $product_image;
            } else {
                $product_image = '../70150549_BackEnd/images/' . $product_image;
            }

            $count++;
        ?>

            <div class="box">
                <div class="box-content">

                    <h2><?php echo $product_name; ?></h2>

                    <div class="box-image"
                        style="background-image: url('<?php echo $product_image; ?>');">
                    </div>

                    <p><?php echo $category_name; ?></p>
                    <p>Rs. <?php echo $product_price; ?></p>

                    <a href="70150549_product_detail.php?id=<?php echo $product_id; ?>">
                        See Detail
                    </a>

                </div>
            </div>

        <?php } ?>

        <?php if ($count == 0) { ?>
            <p style="text-align:center; padding: 40px;">
                No products found.
            </p>
        <?php } ?>

    </div>

</body>
</html>

<?php include("includes/footer.php"); ?>