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

    <title>Edit Product</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

    <?php

    include("./config/dbcon.php");

    $id = $_GET['id'];

    $sql = "SELECT * FROM products WHERE id='$id'";
    $query = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($query);

    ?>


    <div class="container mt-5">

        <div class="card shadow">

            <div class="card-header bg-dark text-white">

                <h3>Edit Product</h3>

            </div>

            <div class="card-body">

                <form action="./query/update.php" method="POST" enctype="multipart/form-data">

                    <input type="hidden" name="id" value="<?= $row['id'] ?>">

                    <div class="row">

                        <div class="col-md-6 mb-3">

                            <label>Product ID</label>

                            <input type="text"
                                name="product_id"
                                class="form-control"
                                value="<?= $row['product_id'] ?>">

                        </div>

                        <?php
                        $size = explode(",", $row['size']);
                        ?>

                        <div class="col-md-6 mb-3">

                            <label class="form-label d-block">Size</label>

                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="size[]" value="Small"
                                    <?= in_array("Small", $size) ? "checked" : "" ?>>
                                <label class="form-check-label">Small</label>
                            </div>

                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="size[]" value="Medium"
                                    <?= in_array("Medium", $size) ? "checked" : "" ?>>
                                <label class="form-check-label">Medium</label>
                            </div>

                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="size[]" value="Large"
                                    <?= in_array("Large", $size) ? "checked" : "" ?>>
                                <label class="form-check-label">Large</label>
                            </div>

                        </div>

                        <div class="col-md-6 mb-3">

                            <label>Product Name</label>

                            <input type="text"
                                name="product_name"
                                class="form-control"
                                value="<?= $row['product_name'] ?>">

                        </div>

                        <div class="col-md-6 mb-3">

                            <label>Category</label>

                            <select name="category" class="form-control">
                                <option value="Electronics" <?= $row['category'] == 'Electronics' ? 'selected' : '' ?>>Electronics</option>
                                <option value="Clothing" <?= $row['category'] == 'Clothing' ? 'selected' : '' ?>>Clothing</option>
                                <option value="Home & Kitchen" <?= $row['category'] == 'Home & Kitchen' ? 'selected' : '' ?>>Home & Kitchen</option>
                            </select>

                        </div>

                        <div class="col-md-6 mb-3">

                            <label>Price</label>

                            <input type="number"
                                name="price"
                                class="form-control"
                                value="<?= $row['price'] ?>">

                        </div>

                        <div class="col-md-6 mb-3">

                            <label>Quantity</label>

                            <input type="number"
                                name="quantity"
                                class="form-control"
                                value="<?= $row['quantity'] ?>">

                        </div>

                        <div class="col-12 mb-3">

                            <label>Description</label>

                            <textarea
                                name="description"
                                rows="4"
                                class="form-control"><?= $row['description'] ?></textarea>

                        </div>

                        <div class="col-12 mb-3">

                            <label>Current Image</label><br>

                            <img src="uploads/products/<?= $row['image'] ?>"
                                width="100"
                                class="img-thumbnail mb-2">

                            <input type="file"
                                name="image"
                                class="form-control">

                        </div>

                    </div>

                    <button class="btn btn-primary" name="update_product">
                        Update Product
                    </button>

                    <a href="list.php"
                        class="btn btn-secondary">
                        Back
                    </a>

                </form>

            </div>

        </div>

    </div>

</body>

</html>