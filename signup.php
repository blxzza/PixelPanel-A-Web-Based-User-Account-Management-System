<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Signup</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<div class="container vh-100 d-flex justify-content-center align-items-center">
    <div class="card p-4 auth-card signup">

        <div class="logo-wrapper">
            <img src="assets/img/Logo.png" alt="Logo" class="logo">
        </div>

        <h4 class="text-center mb-3">Sign Up</h4>

        <form action="signup_validate.php" method="POST">

            <!-- Firstname & Lastname -->
            <div class="row">
                <div class="col-6">
                    <div class="input-wrapper">
                        <i class="bi bi-person input-icon"></i>
                        <input type="text" name="firstname" class="form-control" placeholder="First name" required>
                    </div>
                </div>

                <div class="col-6">
                    <div class="input-wrapper">
                        <i class="bi bi-person input-icon"></i>
                        <input type="text" name="lastname" class="form-control" placeholder="Last name" required>
                    </div>
                </div>
            </div>

            <!-- Username -->
            <div class="input-wrapper mt-1">
                <i class="bi bi-person-badge input-icon"></i>
                <input type="text" name="username" class="form-control" placeholder="Username" required>
            </div>

            <!-- Email -->
            <div class="input-wrapper mt-1">
                <i class="bi bi-card-text input-icon"></i>
                <input type="email" name="email" class="form-control" placeholder="Email" required>
            </div>

            <!-- Password -->
            <div class="input-wrapper mt-1">
                <i class="bi bi-lock input-icon"></i>
                <input type="password" name="password" class="form-control" placeholder="Password" required>
            </div>

            <!-- Confirm Password -->
            <div class="input-wrapper mt-1">
                <i class="bi bi-lock-fill input-icon"></i>
                <input type="password" name="confirm_password" class="form-control" placeholder="Confirm password" required>
            </div>

            <button type="submit" class="btn btn-pink w-100 mt-3">Sign Up</button>
        </form>

        <p class="text-center mt-3">
            Already have an account? 
            <a href="login.php" class="text-decoration-none">Login</a>
        </p>

    </div>
</div>

</body>
</html>