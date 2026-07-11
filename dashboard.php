<?php
session_start();
include("config/dbcon.php");

if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit();
}

// Total Products
$product = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM products"));

// Total Categories
$category = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(DISTINCT category) AS total FROM products"));

// Total Stock
$stock = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(quantity) AS total FROM products"));

// Total Inventory Value
$value = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(price * quantity) AS total FROM products"));
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

</head>

<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">

        <div class="container">

            <a class="navbar-brand fw-bold" href="dashboard.php">
                Product Management
            </a>

            <div class="ms-auto d-flex align-items-center">

               <div>
                    <a href="/profile.php" class="text-decoration-none d-flex align-items-center">
                        <img src="uploads/users/<?= $_SESSION['image'] ?>" class="rounded-circle me-3" height="30" width="30" alt="Admin Profile">
                        <span class="text-white me-3"><?= $_SESSION['name']; ?></span>
                    </a>
                </div>

                <a href="logout.php" class="btn btn-danger btn-sm">
                    Logout
                </a>

            </div>

        </div>

    </nav>

    <div class="container mt-4">

        <div class="row g-4">

            <div class="col-md-3">
                <div class="card text-bg-primary shadow">
                    <div class="card-body text-center">
                        <i class="bi bi-box-seam fs-1"></i>
                        <h5 class="mt-2">Total Products</h5>
                        <h2><?= $product['total']; ?></h2>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card text-bg-success shadow">
                    <div class="card-body text-center">
                        <i class="bi bi-tags fs-1"></i>
                        <h5 class="mt-2">Categories</h5>
                        <h2><?= $category['total']; ?></h2>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card text-bg-warning shadow">
                    <div class="card-body text-center">
                        <i class="bi bi-stack fs-1"></i>
                        <h5 class="mt-2">Total Stock</h5>
                        <h2><?= $stock['total'] ?? 0; ?></h2>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card text-bg-danger shadow">
                    <div class="card-body text-center">
                        <i class="bi bi-currency-rupee fs-1"></i>
                        <h5 class="mt-2">Inventory Value</h5>
                        <h2>₹<?= $value['total'] ?? 0; ?></h2>
                    </div>
                </div>
            </div>

        </div>

        <div class="row mt-4">

            <div class="col-md-3">
                <a href="list.php" class="btn btn-primary w-100 py-3">
                    <i class="bi bi-card-list"></i><br>
                    Product List
                </a>
            </div>

            <div class="col-md-3">
                <a href="add.php" class="btn btn-success w-100 py-3">
                    <i class="bi bi-plus-circle"></i><br>
                    Add Product
                </a>
            </div>

            <div class="col-md-3">
                <a href="profile.php" class="btn btn-warning w-100 py-3">
                    <i class="bi bi-person"></i><br>
                    My Profile
                </a>
            </div>

            <div class="col-md-3">
                <a href="change_password.php" class="btn btn-info w-100 py-3">
                    <i class="bi bi-key"></i><br>
                    Change Password
                </a>
            </div>

        </div>
        <hr class="my-5">

        <div class="card shadow">

            <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">

                <h4 class="mb-0">
                    Recent Products
                </h4>

                <a href="list.php" class="btn btn-light btn-sm">
                    View All
                </a>

            </div>

            <div class="card-body">

                <div class="table-responsive">

                    <table class="table table-bordered table-hover align-middle text-center">

                        <thead class="table-primary">

                            <tr>
                                <th>#</th>
                                <th>Image</th>
                                <th>Name</th>
                                <th>Category</th>
                                <th>Size</th>
                                <th>Price</th>
                                <th>Qty</th>
                                <th>Action</th>
                            </tr>

                        </thead>

                        <tbody>

                            <?php

                            $query = mysqli_query($conn, "SELECT * FROM products ORDER BY id DESC LIMIT 5");

                            if (mysqli_num_rows($query) > 0) {

                                $sl = 1;

                                while ($row = mysqli_fetch_assoc($query)) {

                            ?>

                                    <tr>

                                        <td><?= $sl++; ?></td>

                                        <td>

                                            <img src="uploads/products/<?= $row['image']; ?>"
                                                width="60"
                                                height="60"
                                                class="rounded border">

                                        </td>

                                        <td><?= $row['product_name']; ?></td>

                                        <td><?= $row['category']; ?></td>

                                        <td><?= $row['size']; ?></td>

                                        <td>₹<?= $row['price']; ?></td>

                                        <td><?= $row['quantity']; ?></td>

                                        <td>

                                            <a href="view.php?id=<?= $row['id']; ?>" class="btn btn-info btn-sm">
                                                View
                                            </a>

                                            <a href="edit.php?id=<?= $row['id']; ?>" class="btn btn-warning btn-sm">
                                                Edit
                                            </a>

                                            <a href="query/delete.php?id=<?= $row['id']; ?>"
                                                class="btn btn-danger btn-sm"
                                                onclick="return confirm('Delete this product?')">
                                                Delete
                                            </a>

                                        </td>

                                    </tr>

                                <?php

                                }
                            } else {

                                ?>

                                <tr>

                                    <td colspan="8">
                                        No Product Found
                                    </td>

                                </tr>

                            <?php } ?>

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>