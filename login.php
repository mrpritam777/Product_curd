<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page</title>
    <!-- Bootstrap 5 CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container">

    <div class="row min-vh-100 justify-content-center align-items-center">
        <div class="col-12 col-sm-8 col-md-6 col-lg-4">
            

            <div class="card shadow-sm border-0 p-4 rounded-3">
                <div class="card-body">
                    <h3 class="card-title text-center mb-4 fw-bold text-dark">Welcome Back</h3>
                    
                    <form action="./auth/login_a.php" method="POST">

                        <div class="mb-3">
                            <label for="email" class="form-label text-secondary fs-7">Email Address</label>
                            <input type="email" class="form-control form-control-lg" id="email" name="email" placeholder="name@example.com" required>
                        </div>
                        

                        <div class="mb-3">
                            <label for="password" class="form-label text-secondary fs-7">Password</label>
                            <input type="password" class="form-control form-control-lg" id="password" name="password" placeholder="******" required>
                        </div>
                        

                        <div class="mb-4 d-flex justify-content-between align-items-center">
                            <div class="form-check">
                                <input type="checkbox" class="form-check-input" id="remember">
                                <label class="form-check-label small text-muted" for="remember">Remember me</label>
                            </div>
                            <a href="#" class="small text-decoration-none">Forgot Password?</a>
                        </div>
                        

                        <button type="submit" class="btn btn-dark btn-lg w-100 fw-semibold shadow-sm mb-3" name="login">Sign In</button>
                    </form>
                    

                    <div class="text-center mt-2">
                        <span class="small text-muted">Don't have an account? </span>
                        <a href="./register.php" class="small text-decoration-none fw-medium">Register</a>
                    </div>
                </div>
            </div>
            
        </div>
    </div>
</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>