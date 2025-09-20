<?php
require_once 'classloader.php';

$user = new User();
$user->logout();

// Redirect after 3 seconds
header('Refresh: 3; URL=login.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logging Out - Smart Attendance System</title>
    <link rel="stylesheet" href="../modern-styles.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <div class="auth-container">
        <div class="auth-card fade-in">
            <div class="text-center">
                <div class="mb-4">
                    <i class="fas fa-sign-out-alt text-primary" style="font-size: 4rem;"></i>
                </div>

                <h2 class="mb-3">Logging Out</h2>
                <p class="text-muted mb-4">You have been successfully logged out from the student portal.</p>

                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i>
                    <strong>Logout Successful!</strong>
                </div>

                <p class="text-sm text-muted">
                    <i class="fas fa-clock"></i>
                    Redirecting to login page in 3 seconds...
                </p>

                <div class="mt-4">
                    <a href="login.php" class="btn btn-primary">
                        <i class="fas fa-sign-in-alt"></i> Go to Login
                    </a>
                </div>

                <div class="mt-3">
                    <a href="../index.php" class="text-muted">
                        <i class="fas fa-home"></i> Back to Home
                    </a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
