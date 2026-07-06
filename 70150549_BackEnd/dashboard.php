<?php

include("database.php");

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

/* Total Sales */
$sales_query = "SELECT IFNULL(SUM(total_amount),0) AS total_sales FROM orders";
$sales_result = mysqli_query($conn, $sales_query);
$sales_data = mysqli_fetch_assoc($sales_result);

/* Total Orders */
$order_query = "SELECT COUNT(order_id) AS total_orders FROM orders";
$order_result = mysqli_query($conn, $order_query);
$order_data = mysqli_fetch_assoc($order_result);

/* Total Categories */
$category_query = "SELECT COUNT(category_id) AS total_categories FROM categories";
$category_result = mysqli_query($conn, $category_query);
$category_data = mysqli_fetch_assoc($category_result);

/* Total Products */
$product_query = "SELECT COUNT(product_id) AS total_products FROM products";
$product_result = mysqli_query($conn, $product_query);
$product_data = mysqli_fetch_assoc($product_result);

/* Total Customers */
$customer_query = "SELECT COUNT(user_id) AS total_customers FROM users";
$customer_result = mysqli_query($conn, $customer_query);
$customer_data = mysqli_fetch_assoc($customer_result);


/* Low Stock Products */
$stock_query = "SELECT COUNT(product_id) AS low_stock
                FROM products
                WHERE stock_quantity < 20";
$stock_result = mysqli_query($conn, $stock_query);
$stock_data = mysqli_fetch_assoc($stock_result);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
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

    <!-- Main Dashboard -->
   <div class="dashboard_main_cards">

    <div class="dashboard_card">
        <h3>Total Sales</h3>
        <p>Rs. <?php echo $sales_data['total_sales']; ?></p>
    </div>

    <div class="dashboard_card">
        <h3>Total Orders</h3>
        <p><?php echo $order_data['total_orders']; ?></p>
    </div>

    <div class="dashboard_card">
        <h3>Categories</h3>
        <p><?php echo $category_data['total_categories']; ?></p>
    </div>

    <div class="dashboard_card">
        <h3>Products</h3>
        <p><?php echo $product_data['total_products']; ?></p>
    </div>

    <div class="dashboard_card">
        <h3>Customers</h3>
        <p><?php echo $customer_data['total_customers']; ?></p>
    </div>

    <div class="dashboard_card">
        <h3>Low Stock</h3>
        <p><?php echo $stock_data['low_stock']; ?></p>
    </div>

</div>

        <br><br>

        <h2>Recent Orders</h2>

<table border="1" cellpadding="10" cellspacing="0">

    <tr>
        <th>Order ID</th>
        <th>Customer Name</th>
        <th>User ID</th>
        <th>Order Date</th>
        <th>Status</th>
        <th>Total Amount</th>
    </tr>

    <?php

    $recent_orders = "SELECT * FROM orders ORDER BY order_id DESC";

    $recent_result = mysqli_query($conn, $recent_orders);

    while ($row = mysqli_fetch_assoc($recent_result)) {

    ?>

        <tr>
            <td><?php echo $row['order_id']; ?></td>
            <td><?php echo $row['full_name']; ?></td>
            <td><?php echo $row['user_id']; ?></td>
            <td><?php echo $row['order_date']; ?></td>
            <td><?php echo $row['order_status']; ?></td>
            <td>Rs. <?php echo $row['total_amount']; ?></td>
        </tr>

    <?php } ?>

</table>

    </div>

</body>

</html>