<?php

session_start();
include("../config/dbcon.php");

if (isset($_POST['register'])) {
  if($_POST['password']==$_POST['confirm_password']){
  $name=$_POST['name'];
  $email=$_POST['email'];
  $mobile=$_POST['mobile'];
  $password= password_hash($_POST['password'], PASSWORD_DEFAULT);
  $profile_image = $_FILES['image']['name'];
  $tmp_image = $_FILES['image']['tmp_name'];
  move_uploaded_file($tmp_image, "../uploads/users/$profile_image");
 
  
  $query="insert into users (name,email,mobile,password,image) values('$name','$email','$mobile','$password','$profile_image')";
  $sql=mysqli_query($conn,$query);

  if ($sql) {
    $_SESSION['success'] = "Signup successful. Please log in.";
    header('location:../login.php');
  }else{
    echo "<script>alert('something went wrong')</script>";

  }

}else{
    echo "<script>alert('password and confirm password do not match')</script>";

  }
}

?>