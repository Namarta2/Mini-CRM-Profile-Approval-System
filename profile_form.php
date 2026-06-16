<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile Form</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background-color: #f5f7fa;">

    <div class="container vh-100 d-flex justify-content-center align-items-center">

        <div class="card shadow border-0 p-4" style="max-width: 500px; width: 100%; border-radius: 15px;">

            <h2 class="text-center fw-bold mb-2">
                Complete Your Profile
            </h2>

            <p class="text-center text-muted mb-4">
                Update your personal information
            </p>

            <form method="POST" action="backend.php">

                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Full Name
                    </label>

                    <input
                        type="text"
                        name="full_name"
                        class="form-control"
                        placeholder="Enter your full name"
                        required
                    >
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Phone Number
                    </label>

                    <input
                        type="text"
                        name="phone"
                        class="form-control"
                        placeholder="Enter your phone number"
                        required
                    >
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Bio
                    </label>

                    <textarea
                        name="bio"
                        class="form-control"
                        rows="4"
                        placeholder="Write something about yourself..."
                    ></textarea>
                </div>

                <button
                    type="submit"
                    name="submit"
                    class="btn btn-primary w-100 py-2">
                    Save Profile
                </button>

            </form>

        </div>

    </div>

</body>
</html>