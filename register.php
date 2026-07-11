
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Page</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container">

    <div class="row min-vh-100 justify-content-center align-items-center my-5">
        <div class="col-12 col-sm-10 col-md-8 col-lg-5">
            
            <div class="card shadow-sm border-0 p-4 rounded-3">
                <div class="card-body">
                    <h3 class="card-title text-center mb-4 fw-bold text-dark">Create Account</h3>
                    
                    <form action="./auth/register_a.php" method="POST" enctype="multipart/form-data">
            
                        <div class="mb-3">
                            <label for="fullName" class="form-label text-secondary fs-7">Full Name</label>
                            <input type="text" class="form-control form-control-lg" id="name" name="name" placeholder="Pritam Kundu" required>
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label text-secondary fs-7">Email Address</label>
                            <input type="email" class="form-control form-control-lg" id="email" name="email" placeholder="name@example.com" required>
                        </div>
                       
                        <div class="mb-3">
                            <label for="mobile" class="form-label text-secondary fs-7">Mobile Number</label>
                            <input type="tel" class="form-control form-control-lg" id="mobile" name="mobile" placeholder="7797124464" required>
                        </div>
                       
                        <div class="mb-3">
                            <label for="password" class="form-label text-secondary fs-7">Password</label>
                            <input type="password" class="form-control form-control-lg" id="password" name="password" placeholder="Minimum 6 characters" required>
                        </div>


                        <div class="mb-3">
                            <label for="confirmPassword" class="form-label text-secondary fs-7">Confirm Password</label>
                            <input type="password" class="form-control form-control-lg" id="confirmPassword" name="confirm_password" placeholder="Repeat your password" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label text-secondary fs-7">Profile Image</label>
                            <input type="file" name="image" class="form-control">
                        </div>


                        <div class="mb-4 form-check">
                            <input type="checkbox" class="form-check-input" id="terms" required>
                            <label class="form-check-label small text-muted" for="terms">
                                I agree to the <a href="#" class="text-decoration-none">Terms & Conditions</a>
                            </label>
                        </div>

                        <button type="submit" class="btn btn-dark btn-lg w-100 fw-semibold shadow-sm mb-3" name="register">Sign Up</button>
                    </form>
                    

                    <div class="text-center mt-2">
                        <span class="small text-muted">Already have an account? </span>
                        <a href="./login.php" class="small text-decoration-none fw-medium">Login</a>
                    </div>
                </div>
            </div>
            
        </div>
    </div>
</div>

<!-- Bootstrap 5 JS Bundle CDN -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>