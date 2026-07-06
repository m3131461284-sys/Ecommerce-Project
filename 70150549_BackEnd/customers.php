<?php
include("database.php");

// if (!isset($_SESSION['admin_id'])) {
//     header("Location: login.php");
//     exit();
// }

/* DELETE USER */
if (isset($_GET['delete_id'])) {
    $delete_id = (int)$_GET['delete_id'];
    mysqli_query($conn, "DELETE FROM users WHERE user_id='$delete_id'");
    header("Location: customers.php");
    exit();
}


$search = "";
if (isset($_GET['search'])) {
    $search = mysqli_real_escape_string($conn, $_GET['search']);
}

$gender_filter = "";
if (isset($_GET['gender'])) {
    $gender_filter = $_GET['gender'];
}

$limit = 5;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$start = ($page - 1) * $limit;

$sql = "SELECT * FROM users WHERE first_name LIKE '%$search%'";

if ($gender_filter != "") {
    $sql .= " AND gender='$gender_filter'";
}

$sql .= " ORDER BY user_id DESC LIMIT $start, $limit";

$result = mysqli_query($conn, $sql);

$count_query = "SELECT * FROM users";
$count_result = mysqli_query($conn, $count_query);
$total_records = mysqli_num_rows($count_result);
$total_pages = ceil($total_records / $limit);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Customer Management</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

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

<div class="main_dashboard">

    <h1>Customer Management</h1>

    <form method="GET">
        <input type="text" name="search" placeholder="Search Customer" value="<?php echo $search; ?>">

        <select name="gender">
            <option value="">All Genders</option>
            <option value="Male">Male</option>
            <option value="Female">Female</option>
            <option value="Other">Other</option>
        </select>

        <button>Search</button>
    </form>

    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Gender</th>
            <th>Phone</th>
            <th>Address</th>
            <th>Action</th>
        </tr>

        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?php echo $row['user_id']; ?></td>
            <td><?php echo $row['first_name']; ?></td>
            <td><?php echo $row['email']; ?></td>
            <td><?php echo $row['gender']; ?></td>
            <td><?php echo $row['phone_number']; ?></td>
            <td><?php echo $row['address']; ?></td>
            <td>
                <a href="customers.php?delete_id=<?php echo $row['user_id']; ?>"
                   onclick="return confirm('Are you sure you want to delete <?php echo $row['first_name']; ?>?')"
                   style="color:red; font-weight:bold;">
                   Delete
                </a>
            </td>
        </tr>
        <?php } ?>
    </table>

    <div style="margin-top:20px;">
        <?php for ($i = 1; $i <= $total_pages; $i++) { ?>
            <a href="customers.php?page=<?php echo $i; ?>">
                <?php echo $i; ?>
            </a>
        <?php } ?>
    </div>

</div>

</body>
</html>