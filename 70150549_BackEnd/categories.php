<?php

include("database.php");

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}


/* ADD CATEGORY */

if (isset($_POST['add_category'])) {

    $category_name = mysqli_real_escape_string(
        $conn,
        $_POST['category_name']
    );

    if (!empty($category_name)) {

        $insert = "INSERT INTO categories (category_name)
                   VALUES ('$category_name')";

        mysqli_query($conn, $insert);

        header("Location: categories.php");
        exit();
    }
}


/* DELETE CATEGORY */

if (isset($_GET['delete'])) {

    $delete_id = (int)$_GET['delete'];

    $delete = "DELETE FROM categories
               WHERE category_id='$delete_id'";

    mysqli_query($conn, $delete);

    header("Location: categories.php");
    exit();
}


/* FETCH EDIT DATA */

$edit_data = null;

if (isset($_GET['edit'])) {

    $edit_id = (int)$_GET['edit'];

    $edit_query = "SELECT *
                   FROM categories
                   WHERE category_id='$edit_id'";

    $edit_result = mysqli_query($conn, $edit_query);

    if ($edit_result) {
        $edit_data = mysqli_fetch_assoc($edit_result);
    }
}


/* UPDATE CATEGORY */

if (isset($_POST['update_category'])) {

    $category_id = (int)$_POST['category_id'];

    $category_name = mysqli_real_escape_string(
        $conn,
        $_POST['category_name']
    );

    $update = "UPDATE categories
               SET category_name='$category_name'
               WHERE category_id='$category_id'";

    mysqli_query($conn, $update);

    header("Location: categories.php");
    exit();
}


/* FETCH ALL CATEGORIES */

$categories = "SELECT *
               FROM categories
               ORDER BY category_id ASC";

$result = mysqli_query($conn, $categories);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <title>Category Management</title>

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

        <h1>Category Management</h1>

        <!-- Add / Edit Form -->

        <form method="POST">

            <?php if ($edit_data) { ?>

                <input
                    type="hidden"
                    name="category_id"
                    value="<?php echo $edit_data['category_id']; ?>">

            <?php } ?>

            <input
                type="text"
                name="category_name"
                class="login-input"
                placeholder="Category Name"
                required
                value="<?php echo $edit_data ? $edit_data['category_name'] : ''; ?>">

            <?php if ($edit_data) { ?>

                <button
                    type="submit"
                    name="update_category"
                    class="login-submit">

                    Update Category

                </button>

            <?php } else { ?>

                <button
                    type="submit"
                    name="add_category"
                    class="login-submit">

                    Add Category

                </button>

            <?php } ?>

        </form>

        <br>

        <!-- Categories Table -->

        <table border="1" cellpadding="10" cellspacing="0" width="100%">

            <tr>
                <th>ID</th>
                <th>Category Name</th>
                <th>Actions</th>
            </tr>

            <?php while ($row = mysqli_fetch_assoc($result)) { ?>

                <tr>

                    <td>
                        <?php echo $row['category_id']; ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($row['category_name']); ?>
                    </td>

                    <td>

                        <a href="categories.php?edit=<?php echo $row['category_id']; ?>">
                            Edit
                        </a>

                        |

                        <a
                            href="categories.php?delete=<?php echo $row['category_id']; ?>"
                            onclick="return confirm('Are you sure you want to delete this category?');">

                            Delete

                        </a>

                    </td>

                </tr>

            <?php } ?>

        </table>

    </div>

</body>

</html>