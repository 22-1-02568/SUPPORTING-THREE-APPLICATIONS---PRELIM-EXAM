<?php
session_start();
require_once 'classloader.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration - School Newspaper</title>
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
                <h2>Student Registration</h2>
                <p>Join our school newspaper community and start sharing your stories</p>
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
                        <i class="fas fa-user"></i> Username
                    </label>
                    <input type="text" class="form-input" name="username" placeholder="Choose a unique username" required>
                </div>

                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-envelope"></i> Email Address
                    </label>
                    <input type="email" class="form-input" name="email" placeholder="Enter your school email" required>
                </div>

                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-lock"></i> Password
                    </label>
                    <input type="password" class="form-input" name="password" placeholder="Create a secure password" required>
                </div>

                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-lock"></i> Confirm Password
                    </label>
                    <input type="password" class="form-input" name="confirm_password" placeholder="Confirm your password" required>
                </div>

                <div class="d-flex justify-between align-center mt-4">
                    <button type="submit" class="btn btn-primary" name="insertNewUserBtn">
                        <i class="fas fa-user-plus"></i> Create Student Account
                    </button>
                    <a href="login.php" class="btn btn-outline">
                        <i class="fas fa-sign-in-alt"></i> Back to Login
                    </a>
                </div>
            </form>

            <div class="text-center mt-4">
                <p class="text-muted">
                    <i class="fas fa-info-circle"></i>
                    Already have an account?
                    <a href="login.php" class="text-primary">
                        <i class="fas fa-sign-in-alt"></i> Login here
                    </a>
                </p>
                <p class="text-muted">
                    <i class="fas fa-newspaper"></i>
                    Join our community of student writers and contribute to the school newspaper!
                </p>
            </div>
        </div>
    </div>
</body>
</html>
