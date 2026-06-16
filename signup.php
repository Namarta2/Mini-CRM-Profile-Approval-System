<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background:#f5f7fa;">

<div class="container vh-100 d-flex justify-content-center align-items-center">

    <div class="card shadow border-0 p-4" style="max-width:450px;width:100%;border-radius:15px;">

        <h2 class="text-center fw-bold mb-2">
            Create Account
        </h2>

        <p class="text-center text-muted mb-4">
            Register to continue
        </p>

        <form action="backend.php" method="POST">

            <div class="mb-3">

                <label class="form-label"> Name </label>

                <input type="text" name="name" class="form-control" placeholder="Enter your full name" required>

            </div>

            <div class="mb-3">

                <label class="form-label">Email Address </label>

                <input type="email" name="email" class="form-control"placeholder="Enter your email" required>

            </div>

            <div class="mb-3">

                <label class="form-label">Password </label>

                <input type="password" name="password" class="form-control" placeholder="Create password" required>

            </div>

            <div class="mb-3">

                <label class="form-label">Confirm Password</label>

                <input type="password" name="confirm_password" class="form-control" placeholder="Confirm password" required>

            </div>

            <button class="btn btn-success w-100 py-2" name="register">
                Create Account
            </button>

        </form>

        <hr>

        <p class="text-center mb-0">

            Already have an account?

            <a href="index.php" class="text-decoration-none fw-semibold">
                Login
            </a>

        </p>

    </div>

</div>

</body>
</html>