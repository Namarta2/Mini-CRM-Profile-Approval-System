<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background:#f5f7fa;">

<div class="container vh-100 d-flex justify-content-center align-items-center">

    <div class="card shadow border-0 p-4" style="max-width:420px;width:100%;border-radius:15px;">

        <h2 class="text-center fw-bold mb-2">
            Welcome Back
        </h2>

        <p class="text-center text-muted mb-4">
            Login to your account
        </p>

        <form action="backend.php" method="POST">

            <div class="mb-3">
                <label class="form-label">Email Address</label>

                <input type="email" name="email" class="form-control" placeholder="Enter your email" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>

                <input type="password" name="password" class="form-control" placeholder="Enter password" required>
            </div>

            <div class="d-flex justify-content-between mb-3">

                <div class="form-check">

                    <input class="form-check-input" type="checkbox" id="remember">

                    <label class="form-check-label" for="remember">
                        Remember Me
                    </label>

                </div>

                <a href="#" class="text-decoration-none">
                    Forgot Password?
                </a>

            </div>

            <button class="btn btn-primary w-100 py-2" name="login">
                Login
            </button>

        </form>

        <hr>

        <p class="text-center mb-0">
            Don't have an account?

            <a href="signup.php" class="text-decoration-none fw-semibold">
                Sign Up
            </a>

        </p>

    </div>

</div>

</body>
</html>