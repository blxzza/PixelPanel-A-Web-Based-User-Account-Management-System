<!DOCTYPE html>
<head>
    <meta charset="UTF-8">
    <title>Login</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <link rel="stylesheet" href="css/style.css">
    
</head>
<body>

<div class="container vh-100 d-flex justify-content-center align-items-center">
    <div class="card p-4 auth-card">
  
        <div class="logo-wrapper">
            <img src="assets/img/Logo.png" alt="Logo" class="logo">
        </div>

            <h4 class="text-center mb-3">Login</h4>

        <form action = login_validate.php method = "POST" >
            
            <div class="input-wrapper">
                <i class="bi bi-person input-icon"></i>
                <input type="text" name="username" class="form-control" placeholder="Enter your username" required>
            </div>
            
                <div class="input-wrapper">
                <i class="bi bi-lock input-icon"></i>
                <input type="password" name="password" class="form-control" placeholder="Enter your password" required>
                </div>

            <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="rememberMe">
                    <label class="form-check-label" for="rememberMe">Remember Me</label>
                    </div>
                <a href="forgot-password.html" class="forgot-link">
    Forgot Password?
</a>

            </div>
            
            <button type="submit" class="btn btn-pink w-100">Login</button>
        </form>

        <p class="text-center mt-3">
            Don’t have an account? <a href="signup.php" class="text-decoration-none">Sign up</a>
        </p>

    </div>
</div>

</body>
</html>
