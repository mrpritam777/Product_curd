<?php
session_start();
include("../config/dbcon.php");

if(isset($_POST['change_password'])){

    $id=$_SESSION['id'];

    $current=$_POST['current_password'];
    $new=$_POST['new_password'];
    $confirm=$_POST['confirm_password'];

    $query=mysqli_query($conn,"SELECT password FROM users WHERE id='$id'");
    $row=mysqli_fetch_assoc($query);

    if(!password_verify($current,$row['password'])){
        echo "<script>
        alert('Current Password is Wrong');
        window.location='../change_password.php';
        </script>";
        exit();
    }

    if($new!=$confirm){
        echo "<script>
        alert('New Password and Confirm Password do not match');
        window.location='../change_password.php';
        </script>";
        exit();
    }

    $newPassword=password_hash($new,PASSWORD_DEFAULT);

    $update=mysqli_query($conn,"UPDATE users SET password='$newPassword' WHERE id='$id'");

    if($update){

        echo "<script>
        alert('Password Changed Successfully');
        window.location='../profile.php';
        </script>";

    }else{

        echo "<script>
        alert('Something Went Wrong');
        window.location='../change_password.php';
        </script>";

    }

}
?>