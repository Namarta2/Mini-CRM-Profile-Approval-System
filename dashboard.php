<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background-color: #f5f7fa;">

    <div class="container vh-100 d-flex justify-content-center align-items-center">

        <div class="card shadow border-0 p-5 text-center" style="max-width: 550px; width: 100%; border-radius: 15px;">

            <!-- Welcome Icon -->
            <div class="mb-3">
                <span style="font-size: 60px;">🎉</span>
            </div>

            <h2 class="fw-bold mb-3">
                Welcome to the Company
            </h2>

            <p class="text-muted fs-5 mb-4">
                Hello,
                <strong>
                    <?php echo htmlspecialchars($_SESSION['user']); ?>
                </strong>
            </p>

            <div class="d-grid">
                <a href="logout.php" class="btn btn-danger py-2">
                    Logout
                </a>
            </div>

        </div>

    </div>

</body>
</html>