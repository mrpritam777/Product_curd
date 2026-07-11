<?php
session_start();
include("./config/dbcon.php");

if (!isset($_GET['id'])) {
    header("Location: list.php");
    exit();
}

$id = $_GET['id'];

$sql = "SELECT * FROM products WHERE id='$id'";
$query = mysqli_query($conn, $sql);

if (mysqli_num_rows($query) == 0) {
    echo "Product Not Found";
    exit();
}

$row = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Product</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow">

        <div class="card-header bg-dark text-white d-flex justify-content-between">
            <h3>View Product</h3>

            <a href="list.php" class="btn btn-light btn-sm">
                Back
            </a>
        </div>

        <div class="card-body">

            <div class="row">

                <div class="col-md-4 text-center">
                    <img src="uploads/products/<?= $row['image']; ?>"
                         class="img-fluid rounded border"
                         style="max-height:250px;">
                </div>

                <div class="col-md-8">

                    <table class="table table-bordered">

                        <tr>
                            <th width="30%">Product ID</th>
                            <td><?= $row['product_id']; ?></td>
                        </tr>

                        <tr>
                            <th>Product Name</th>
                            <td><?= $row['product_name']; ?></td>
                        </tr>

                        <tr>
                            <th>Size</th>
                            <td><?= $row['size']; ?></td>
                        </tr>

                        <tr>
                            <th>Category</th>
                            <td><?= $row['category']; ?></td>
                        </tr>

                        <tr>
                            <th>Price</th>
                            <td>₹<?= $row['price']; ?></td>
                        </tr>

                        <tr>
                            <th>Quantity</th>
                            <td><?= $row['quantity']; ?></td>
                        </tr>

                        <tr>
                            <th>Description</th>
                            <td><?= $row['description']; ?></td>
                        </tr>

                    </table>

                </div>

            </div>

        </div>

    </div>

</div>

</body>
</html>