<?php

include("../config/dbcon.php");


if (isset($_POST['update_product'])) {
    $id = $_POST['id'];
    $product_id = $_POST['product_id'];
    $size = implode(",", $_POST['size']);
    $product_name = $_POST['product_name'];
    $category = $_POST['category'];
    $price = $_POST['price'];
    $quantity = $_POST['quantity'];
    $description = $_POST['description'];

    $add_image = $_FILES['image']['name'];
    $tmp_image = $_FILES['image']['tmp_name'];
    move_uploaded_file($tmp_image, "../uploads/products/".$add_image);


    $sql = "UPDATE products SET product_id='$product_id', size='$size', product_name='$product_name', category='$category', price='$price', quantity='$quantity', description='$description', image='$add_image' WHERE id='$id'"; 
    $query = mysqli_query($conn, $sql);

    if ($query) {
        $_SESSION['message'] = "Product updated successfully!";
        header("Location: ../list.php");
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
