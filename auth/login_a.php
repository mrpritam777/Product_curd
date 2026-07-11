<?php
// Your login logic here
session_start();
include("../config/dbcon.php");

$error_message = "";
$success_message = "";

if (isset($_SESSION['error_message'])) {
    $error_message = $_SESSION['error_message'];
    unset($_SESSION['error_message']);
}

if (isset($_SESSION['success'])) {
    $success_message = $_SESSION['success'];
    unset($_SESSION['success']);
}

if (isset($_POST['login'])) {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if (empty($email) || empty($password)) {
        $_SESSION['error_message'] = "Please fill in all fields.";
        header("Location: ../login.php");
        exit();
    }


   $sql = "SELECT id, name, password, image FROM users WHERE email='$email' AND is_admin='user'";
    $result = mysqli_query($conn, $sql);
    $user = mysqli_fetch_assoc($result);

    if ($user && password_verify($password, $user['password'])) {
        // Secure session
        session_regenerate_id(true);

        $_SESSION['id'] = $user['id'];
        $_SESSION['name'] = $user['name'];
        $_SESSION['image'] = $user['image'];

        header("Location:../list.php");
        exit();

    } else {
        $_SESSION['error_message'] = "Invalid email or password.";
        header("Location:../login.php");
        exit();
    }
}
?>