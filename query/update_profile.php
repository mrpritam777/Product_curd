<?php
session_start();
include("../config/dbcon.php");

if (isset($_POST['update_profile'])) {

    $id = $_POST['id'];
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $mobile = trim($_POST['mobile']);

    
    $old = mysqli_query($conn, "SELECT image FROM users WHERE id='$id'");
    $oldData = mysqli_fetch_assoc($old);

    $image = $oldData['image'];

    
    if (!empty($_FILES['image']['name'])) {

        $newImage = time() . "_" . $_FILES['image']['name'];
        $tmpImage = $_FILES['image']['tmp_name'];

        move_uploaded_file($tmpImage, "../uploads/users/" . $newImage);

        
        if (!empty($oldData['image']) && file_exists("../uploads/users/" . $oldData['image'])) {
            unlink("../uploads/users/" . $oldData['image']);
        }

        $image = $newImage;
    }

    $sql = "UPDATE users SET
            name='$name',
            email='$email',
            mobile='$mobile',
            image='$image'
            WHERE id='$id'";

    if (mysqli_query($conn, $sql)) {

        // Session Update
        $_SESSION['name'] = $name;
        $_SESSION['image'] = $image;

        header("Location: ../profile.php");
        exit();

    } else {

        echo "Update Failed";

    }

}
?>