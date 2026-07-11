<?php
include("../config/dbcon.php");

$id = $_GET['id'];

$select = "SELECT * FROM products WHERE id='$id'";
$result = mysqli_query($conn, $select);
$row = mysqli_fetch_assoc($result);

if ($row) {
    $image_path = "../uploads/products/" . $row['image'];
    if (file_exists($image_path)) {
        unlink($image_path);
    }
}

$sql = "DELETE FROM products WHERE id='$id'";

if (mysqli_query($conn, $sql)) {
    $_SESSION['message'] = "Product deleted successfully!";
    header("Location: ../list.php");
} else {
    echo "Error: " . mysqli_error($conn);
}
?>