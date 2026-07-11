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
    <title>Add Product</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container mt-5">

        <div class="card shadow">

            <div class="card-header bg-dark text-white">
                <h3>Add Product</h3>
            </div>

            <div class="card-body">

                <form action="query/insert.php" method="POST" enctype="multipart/form-data">

                    <div class="row">

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Product ID</label>
                            <input type="text" name="product_id" class="form-control">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label d-block">Size</label>

                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="size[]" value="Small" id="small">
                                <label class="form-check-label" for="small">
                                    Small
                                </label>
                            </div>

                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="size[]" value="Medium" id="medium">
                                <label class="form-check-label" for="medium">
                                    Medium
                                </label>
                            </div>

                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="size[]" value="Large" id="large">
                                <label class="form-check-label" for="large">
                                    Large
                                </label>
                            </div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Product Name</label>
                            <input type="text" name="product_name" class="form-control">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Category</label>

                            <select name="category" class="form-select">
                                <option>Select Category</option>
                                <option>Electronics</option>
                                <option>Fashion</option>
                                <option>Furniture</option>
                                <option>Sports</option>
                            </select>

                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Price</label>
                            <input type="number" name="price" class="form-control">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Quantity</label>
                            <input type="number" name="quantity" class="form-control">
                        </div>

                        <div class="col-12 mb-3">
                            <label class="form-label">Description</label>
                            <textarea name="description" rows="4" class="form-control"></textarea>
                        </div>

                        <div class="col-12 mb-3">
                            <label class="form-label">Product Image</label>
                            <input type="file" name="image" class="form-control">
                        </div>

                    </div>

                    <button class="btn btn-success" name="submit">
                        Save Product
                    </button>

                    <a href="list.php" class="btn btn-secondary">
                        Back
                    </a>

                </form>

            </div>

        </div>

    </div>

</body>

</html>