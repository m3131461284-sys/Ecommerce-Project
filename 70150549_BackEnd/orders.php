<?php

include("database.php");

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

/* UPDATE ORDER STATUS */

if (isset($_POST['update_status'])) {

    $order_id = $_POST['order_id'];
    $status = $_POST['status'];

    $update = "UPDATE orders
           SET order_status = '$status'
           WHERE order_id = '$order_id'";

    mysqli_query($conn, $update);
}


/* FILTER */

$where = "";

if (isset($_GET['filter_status']) && $_GET['filter_status'] != "") {

    $filter_status = $_GET['filter_status'];

    $where = "WHERE orders.order_status='$filter_status'";
}


/* FETCH ORDERS */

$sql = "SELECT *
        FROM orders
        $where
        ORDER BY order_id ASC";

$result = mysqli_query($conn, $sql);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Order Management</title>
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

        <h1>Order Management</h1>

        <!-- Filter -->

        <form method="GET">

            <select name="filter_status" class="login-input">

                <option value="">All Orders</option>

                <option value="Pending">Pending</option>

                <option value="Processing">Processing</option>

                <option value="Shipped">Shipped</option>

                <option value="Delivered">Delivered</option>

            </select>

            <button type="submit" class="login-submit">
                Filter
            </button>

        </form>


        <!-- Orders Table -->

        <table border="1" cellpadding="10" cellspacing="0">

    <tr>
        <th>Order ID</th>
        <th>Customer Name</th>
        <th>User ID</th>
        <th>Email</th>
        <th>Total Amount</th>
        <th>Order Date</th>
        <th>Status</th>
        <th>Shipment</th>
        <th>Update Status</th>
    </tr>

    <?php while ($row = mysqli_fetch_assoc($result)) { ?>

        <tr>

            <td><?php echo $row['order_id']; ?></td>

            <td><?php echo $row['full_name']; ?></td>

            <td><?php echo $row['user_id']; ?></td>

            <td><?php echo $row['email']; ?></td>

            <td>Rs. <?php echo $row['total_amount']; ?></td>

            <td><?php echo $row['order_date']; ?></td>

            <td><?php echo $row['order_status']; ?></td>

            <td><?php echo $row['shipment_status']; ?></td>

            <td>

                <form method="POST">

                    <input
                        type="hidden"
                        name="order_id"
                        value="<?php echo $row['order_id']; ?>">

                    <select name="status">

                        <option value="Pending"
                            <?php if($row['order_status']=="Pending") echo "selected"; ?>>
                            Pending
                        </option>

                        <option value="Processing"
                            <?php if($row['order_status']=="Processing") echo "selected"; ?>>
                            Processing
                        </option>

                        <option value="Shipped"
                            <?php if($row['order_status']=="Shipped") echo "selected"; ?>>
                            Shipped
                        </option>

                        <option value="Delivered"
                            <?php if($row['order_status']=="Delivered") echo "selected"; ?>>
                            Delivered
                        </option>

                    </select>

                    <button
                        type="submit"
                        name="update_status">
                        Update
                    </button>

                </form>

            </td>

        </tr>

    <?php } ?>

</table>

    </div>

</body>

</html>