<?php

include("database.php");

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}


/* ADD PRODUCT */
if (isset($_POST['add_product'])) {

    $category_id = $_POST['category_id'];
    $product_name = $_POST['product_name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $stock_quantity = $_POST['stock_quantity'];

    $image_name = $_FILES['product_image']['name'];
    $temp_name = $_FILES['product_image']['tmp_name'];

    move_uploaded_file($temp_name, "images/$image_name");

    $insert = "INSERT INTO products
(category_id, product_name, product_description, product_price, stock_quantity, product_image)
VALUES
('$category_id', '$product_name', '$description', '$price', '$stock_quantity', '$image_name')";

    mysqli_query($conn, $insert);
}

/* DELETE PRODUCT */

/* DELETE PRODUCT */

if (isset($_GET['delete'])) {

    $delete_id = $_GET['delete'];


    /* DELETE RELATED ORDER ITEMS */

    $delete_order_items = "DELETE FROM order_items
                           WHERE product_id='$delete_id'";

    mysqli_query($conn, $delete_order_items);


    /* DELETE PRODUCT */

    $delete_product = "DELETE FROM products
                       WHERE product_id='$delete_id'";

    mysqli_query($conn, $delete_product);


    header("Location: products.php");
    exit();
}


/* EDIT PRODUCT */

$edit_data = null;

if (isset($_GET['edit'])) {

    $edit_id = $_GET['edit'];

    $edit_query = "SELECT * FROM products
                   WHERE product_id='$edit_id'";

    $edit_result = mysqli_query($conn, $edit_query);

    $edit_data = mysqli_fetch_assoc($edit_result);
}


/* UPDATE PRODUCT */

if (isset($_POST['update_product'])) {

    $product_id = $_POST['product_id'];

    $category_id = $_POST['category_id'];
    $product_name = $_POST['product_name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $stock_quantity = $_POST['stock_quantity'];

    $image_name = $_FILES['product_image']['name'];

    if ($image_name != "") {

        $temp_name = $_FILES['product_image']['tmp_name'];

        move_uploaded_file($temp_name, "images/$image_name");

        $update = "UPDATE products SET
category_id='$category_id',
product_name='$product_name',
product_description='$description',
product_price='$price',
stock_quantity='$stock_quantity',
product_image='$image_name'
WHERE product_id='$product_id'";
    } else {

        $update = "UPDATE products SET
category_id='$category_id',
product_name='$product_name',
product_description='$description',
product_price='$price',
stock_quantity='$stock_quantity'
WHERE product_id='$product_id'";
    }

    mysqli_query($conn, $update);

    header("Location: products.php");
    exit();
}


/* FETCH PRODUCTS */

$sql = "SELECT products.*, categories.category_name
        FROM products
        INNER JOIN categories
        ON products.category_id = categories.category_id
        ORDER BY products.product_id ASC";

$result = mysqli_query($conn, $sql);


/* FETCH CATEGORIES */

$category_query = "SELECT * FROM categories";

$category_result = mysqli_query($conn, $category_query);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Product Management</title>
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

        <h1>Product Management</h1>


        <!-- Product Form -->

        <form method="POST" enctype="multipart/form-data">

            <?php if ($edit_data) { ?>

                <input type="hidden" name="product_id" value="<?php echo $edit_data['product_id']; ?>">

            <?php } ?>


            <!-- Category -->

            <select name="category_id" class="login-input" required>

                <option value="">Select Category</option>

                <?php while ($cat = mysqli_fetch_assoc($category_result)) { ?>

                    <option
                        value="<?php echo $cat['category_id']; ?>"

                        <?php
                        if ($edit_data && $edit_data['category_id'] == $cat['category_id']) {
                            echo "selected";
                        }
                        ?>>
                        <?php echo $cat['category_name']; ?>
                    </option>

                <?php } ?>

            </select>


            <!-- Product Name -->

            <input type="text" name="product_name" class="login-input" placeholder="Product Name" required
                value="<?php
                        if ($edit_data) {
                            echo $edit_data['product_name'];
                        }
                        ?>">


            <!-- Description -->

            <textarea name="description" class="login-input" placeholder="Description"><?php
                                                                                        if ($edit_data) {
                                                                                            echo $edit_data['product_description'];;
                                                                                        }
                                                                                        ?></textarea>


            <!-- Price -->

            <input
                type="number"
                name="price"
                class="login-input"
                placeholder="Price"
                required

                value="<?php
                        if ($edit_data) {
                            echo $edit_data['product_price'];;
                        }
                        ?>">


            <!-- Stock -->

            <input
                type="number"
                name="stock_quantity"
                class="login-input"
                placeholder="Stock Quantity"
                required

                value="<?php
                        if ($edit_data) {
                            echo $edit_data['stock_quantity'];
                        }
                        ?>">


            <!-- Image -->

            <input
                type="file"
                name="product_image"
                class="login-input">


            <?php if ($edit_data) { ?>

                <button
                    type="submit"
                    name="update_product"
                    class="login-submit">
                    Update Product
                </button>

            <?php } else { ?>

                <button
                    type="submit"
                    name="add_product"
                    class="login-submit">
                    Add Product
                </button>

            <?php } ?>

        </form>


        <!-- Products Table -->

        <table>

            <tr>

                <th>ID</th>
                <th>Image</th>
                <th>Product</th>
                <th>Category</th>
                <th>Price</th>
                <th>Stock</th>
                <th>Actions</th>

            </tr>

            <?php while ($row = mysqli_fetch_assoc($result)) { ?>

                <tr>

                    <td><?php echo $row['product_id']; ?></td>

                    <td>
                        <img src="images/<?php echo $row['product_image']; ?>" width="70" height="70">
                    </td>

                    <td><?php echo $row['product_name']; ?></td>

                    <td><?php echo $row['category_name']; ?></td>

                    <td>Rs. <?php echo $row['product_price']; ?></td>

                    <td>

                        <?php echo $row['stock_quantity']; ?>

                        <?php
                        if ($row['stock_quantity'] <= 5) {
                            echo "<br><span style='color:red;'>Low Stock</span>";
                        }
                        ?>

                    </td>


                    <td>

                        <a href="products.php?edit=<?php echo $row['product_id']; ?>">
                            Edit
                        </a>

                        |

                        <a
                            href="products.php?delete=<?php echo $row['product_id']; ?>"
                            onclick="return confirm('Delete this product?')">
                            Delete
                        </a>

                    </td>

                </tr>

            <?php } ?>

        </table>

    </div>

</body>

</html>