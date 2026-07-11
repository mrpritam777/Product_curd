<?php
session_start();
include "./config/dbcon.php";

if (!isset($_SESSION['id'])) {
    header("location:login.php");
    exit();
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">


    <nav class="navbar navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand fw-bold" href="./dashboard.php">Product Dashboard</a>

            <div>
                <a href="./profile.php" class="text-decoration-none">
                    <span class="text-white me-3">Welcome <?php echo $_SESSION['name']; ?></span>
                </a>
                <a href="./profile.php">
                    <img src="./uploads/users/<?php echo $_SESSION['image']; ?>" class="rounded-circle me-3" height="30" width="30" alt="Admin Profile">
                </a>
                <a href="./auth/logout.php" class="btn btn-danger btn-sm">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3>Product List</h3>

            <div class="d-flex">
                <form action="" method="GET" class="d-flex me-2">
                    <input type="text" name="search" class="form-control me-2" placeholder="Search..." value="<?php echo isset($_GET['search']) ? $_GET['search'] : ''; ?>">
                    <button type="submit" class="btn btn-primary">Search</button>
                </form>
                <a href="list.php" class="btn btn-secondary">Reset</a>
            </div>
            <a href="add.php" class="btn btn-primary">
                Add Product
            </a>
        </div>


        <div class="table-responsive">
            <table class="table table-bordered table-hover">

                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Product ID</th>
                        <th>Size</th>
                        <th>Name</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Description</th>
                        <th>Image</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    <?php
                    include("./config/dbcon.php");

                    $search = "";

                    if (isset($_GET['search']) && $_GET['search'] != "") {

                        $search = mysqli_real_escape_string($conn, $_GET['search']);

                        $sql = "SELECT * FROM products WHERE product_id LIKE '%$search%' OR product_name LIKE '%$search%' OR category LIKE '%$search%' OR size LIKE '%$search%'";
                    } else {

                        $sql = "SELECT * FROM products";
                    }

                    $query = mysqli_query($conn, $sql);

                    $index = 1;
                    ?>
                    <?php
                    if (mysqli_num_rows($query) > 0) {

                        while ($row = mysqli_fetch_assoc($query)) {
                    ?>

                            <tr>
                                <td><?= $index++ ?></td>
                                <td><?= $row['product_id'] ?></td>
                                <td><?= $row['size'] ?></td>
                                <td><?= $row['product_name'] ?></td>
                                <td><?= $row['category'] ?></td>
                                <td>₹<?= $row['price'] ?></td>
                                <td><?= $row['quantity'] ?></td>
                                <td><?= $row['description'] ?></td>
                                <td>
                                    <img src="uploads/products/<?= $row['image'] ?>" width="60">
                                </td>
                                <td>
                                    <a href="view.php?id=<?= $row['id'] ?>" class="btn btn-info btn-sm">View</a>
                                    <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                                    <a href="./query/delete.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm">Delete</a>
                                </td>
                            </tr>

                        <?php
                        }
                    } else {
                        ?>
                        <tr>
                            <td colspan="10" class="text-center text-danger">
                                No Product Found
                            </td>
                        </tr>
                    <?php
                    }
                    ?>

                </tbody>

            </table>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>