
if (isset($_POST['register'])) {
    if (empty($_POST['name']) || empty($_POST['email']) || empty($_POST['password']) || empty($_POST['password_confirm'])) {
        $_SESSION['error_message'] = "All fields are required. Please fill in all fields.";
        header("Location: ../register.php");
        exit;
    }
    $full_name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $password_confirm = $_POST['password_confirm'];
    $profile_image = 'image'; // Default profile image

    if ($password !== $password_confirm) {
        $_SESSION['error_message'] = "Passwords do not match. Please try again.";
        header("Location: ../register.php");
        exit;
    }
    // Check if the email already exists
    $check_query = "SELECT * FROM users WHERE email='$email'";
    $check_result = mysqli_query($conn, $check_query);

    if (mysqli_num_rows($check_result) > 0) {
        $_SESSION['error_message'] = "Email already exists. Please use a different email.";
        header("Location: ../register.php");
        exit;
    }

    // Hash the password before storing it
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Insert the new user into the database
    $insert_query = "INSERT INTO users (name, email, password, image) VALUES ('$full_name', '$email', '$hashed_password', '$profile_image')";
    
    if (mysqli_query($conn, $insert_query)) {
        $_SESSION['success'] = "Registration successful! You can now log in.";
        header("Location: ../login.php");
        exit;
    } else {
        $_SESSION['error_message'] = "Error: " . mysqli_error($conn);
        header("Location: ../register.php");
        exit;
    }
}