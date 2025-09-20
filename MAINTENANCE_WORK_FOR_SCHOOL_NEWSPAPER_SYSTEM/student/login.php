<?php
session_start();
require_once 'classloader.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Login - School Newspaper</title>
    <link rel="stylesheet" href="../modern-newspaper-styles.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <div class="auth-container">
        <div class="auth-card fade-in">
            <div class="auth-header">
                <div class="text-center mb-4">
                    <i class="fas fa-user-graduate text-primary" style="font-size: 4rem;"></i>
                </div>
                <h2>Student Login</h2>
                <p>Access your student portal to submit articles and contribute to the newspaper</p>
            </div>

            <?php
            if (isset($_SESSION['message']) && isset($_SESSION['status'])) {
                $alertClass = $_SESSION['status'] == "200" ? 'alert-success' : 'alert-error';
                echo "<div class='alert {$alertClass} mb-4'>";
                echo "<i class='fas fa-" . ($_SESSION['status'] == "200" ? "check-circle" : "exclamation-triangle") . "'></i>";
                echo $_SESSION['message'];
                echo "</div>";

                unset($_SESSION['message']);
                unset($_SESSION['status']);
            }
            ?>

            <form action="core/handleForms.php" method="POST">
                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-envelope"></i> Email Address
                    </label>
                    <input type="email" class="form-input" name="email" placeholder="Enter your email" required>
                </div>

                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-lock"></i> Password
                    </label>
                    <input type="password" class="form-input" name="password" placeholder="Enter your password" required>
                </div>

                <div class="d-flex justify-between align-center mt-4">
                    <button type="submit" class="btn btn-primary" name="loginUserBtn">
                        <i class="fas fa-sign-in-alt"></i> Login as Student
                    </button>
                    <a href="../index.php" class="btn btn-outline">
                        <i class="fas fa-home"></i> Back to Home
                    </a>
                </div>
            </form>

            <div class="text-center mt-4">
                <p class="text-muted">
                    Don't have an account?
                    <a href="register.php" class="text-primary">
                        <i class="fas fa-user-plus"></i> Register here
                    </a>
                </p>
                <p class="text-muted">
                    <i class="fas fa-info-circle"></i>
                    Login to submit articles, view shared content, and participate in our school newspaper community.
                </p>
            </div>
        </div>
    </div>
</body>
</html>
