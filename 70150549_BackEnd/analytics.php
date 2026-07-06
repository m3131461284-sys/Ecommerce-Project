<?php

include("database.php");

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

/* TOTAL SALES */
$sales_query = "SELECT SUM(total_amount) AS total_sales FROM orders";
$sales_result = mysqli_query($conn, $sales_query);
$sales = mysqli_fetch_assoc($sales_result);

/* TOTAL ORDERS */
$order_query = "SELECT COUNT(order_id) AS total_orders FROM orders";
$order_result = mysqli_query($conn, $order_query);
$orders = mysqli_fetch_assoc($order_result);

/* TOTAL CUSTOMERS (FIXED) */
$customer_query = "SELECT COUNT(user_id) AS total_customers FROM users";
$customer_result = mysqli_query($conn, $customer_query);
$customers = mysqli_fetch_assoc($customer_result);

/* TOTAL PRODUCTS */
$product_query = "SELECT COUNT(product_id) AS total_products FROM products";
$product_result = mysqli_query($conn, $product_query);
$products = mysqli_fetch_assoc($product_result);

/* POPULAR PRODUCTS */
$popular_query = "
SELECT 
    products.product_name,
    SUM(order_items.quantity) AS total_sold
FROM order_items
INNER JOIN products 
ON order_items.product_id = products.product_id
GROUP BY order_items.product_id
ORDER BY total_sold DESC
LIMIT 5
";

$popular_result = mysqli_query($conn, $popular_query);

/* RECENT SALES (FIXED) */
$recent_sales = "
SELECT 
    orders.order_id,
    users.first_name AS customer_name,
    orders.total_amount,
    orders.order_date
FROM orders
INNER JOIN users 
ON orders.user_id = users.user_id
ORDER BY orders.order_id DESC
";

$recent_result = mysqli_query($conn, $recent_sales);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Analytics & Reports</title>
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

<div class="main_dashboard">

    <h1>Analytics & Reporting</h1>


    <!-- Cards -->

    <div class="dashboard_main_cards">

        <div class="dashboard_card">
            <h3>Total Sales</h3>
            <p>Rs. <?php echo $sales['total_sales']; ?></p>
        </div>

        <div class="dashboard_card">
            <h3>Total Orders</h3>
            <p><?php echo $orders['total_orders']; ?></p>
        </div>

        <div class="dashboard_card">
            <h3>Customers</h3>
            <p><?php echo $customers['total_customers']; ?></p>
        </div>

        <div class="dashboard_card">
            <h3>Products</h3>
            <p><?php echo $products['total_products']; ?></p>
        </div>

    </div>


    <br><br>


    <!-- Popular Products -->

    <h2>Popular Products</h2>

    <table>

        <tr>
            <th>Product Name</th>
            <th>Total Sold</th>
        </tr>

        <?php while($row = mysqli_fetch_assoc($popular_result)){ ?>

        <tr>

            <td><?php echo $row['product_name']; ?></td>

            <td><?php echo $row['total_sold']; ?></td>

        </tr>

        <?php } ?>

    </table>


    <br><br>


    <!-- Recent Sales -->

    <h2>Recent Sales Reports</h2>

    <table>

        <tr>

            <th>Order ID</th>
            <th>Customer</th>
            <th>Amount</th>
            <th>Date</th>

        </tr>

        <?php while($sale = mysqli_fetch_assoc($recent_result)){ ?>

        <tr>

            <td><?php echo $sale['order_id']; ?></td>

            <td><?php echo $sale['customer_name']; ?></td>

            <td>Rs. <?php echo $sale['total_amount']; ?></td>

            <td><?php echo $sale['order_date']; ?></td>

        </tr>

        <?php } ?>

    </table>

</div>

</body>
</html>