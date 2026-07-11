<?php
session_start();
include("../config/dbcon.php");

if (!isset($_SESSION['id'])) {
    header("Location: ../login.php");
    exit();
}

$id = $_SESSION['id'];

 
$query = mysqli_query($conn, "SELECT image FROM users WHERE id='$id'");
$user = mysqli_fetch_assoc($query);

if ($user) {

    // Image Delete
    if (!empty($user['image']) && file_exists("../uploads/users/" . $user['image'])) {
        unlink("../uploads/users/" . $user['image']);
    }

    // Database থেকে User Delete
    $delete = mysqli_query($conn, "DELETE FROM users WHERE id='$id'");

    if ($delete) {

        // Session Destroy
        session_unset();
        session_destroy();

        header("Location: ../login.php");
        exit();

    } else {

        echo "Delete Failed.";

    }

} else {

    echo "User Not Found.";

}
?>