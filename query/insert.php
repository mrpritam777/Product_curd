<?php
include("../config/dbcon.php");

$product_id = $_POST['product_id'];
$size = implode(",", $_POST['size']);
$product_name = $_POST['product_name'];
$category = $_POST['category'];
$price = $_POST['price'];
$quantity = $_POST['quantity'];
$description = $_POST['description'];

$add_image = $_FILES['image']['name'];
$tmp_image = $_FILES['image']['tmp_name'];
move_uploaded_file($tmp_image, "../uploads/products/$add_image");

$sql = "INSERT INTO products (product_id, size, product_name, category, price, quantity, description, image) VALUES ('$product_id', '$size', '$product_name', '$category', '$price', '$quantity', '$description', '$add_image')";

if (mysqli_query($conn, $sql)) {
    $_SESSION['message'] = "Product added successfully!";
    header("Location: ../list.php");
} else {
    echo "Error: " . mysqli_error($conn);
}
?>