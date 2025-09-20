<?php
require_once 'classloader.php';

$user = new User();

// Redirect if already logged in
if ($user->isLoggedIn()) {
    if ($user->isAdmin()) {
        header('Location: index.php');
    } else {
        header('Location: ../student/index.php');
    }
    exit();
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    // Validation
    if (empty($username) || empty($email) || empty($password)) {
        $error = 'All fields are required.';
    } elseif ($password !== $confirm_password) {
        $error = 'Passwords do not match.';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters long.';
    } elseif ($user->usernameExists($username)) {
        $error = 'Username already exists.';
    } elseif ($user->emailExists($email)) {
        $error = 'Email already exists.';
    } else {
        // Register admin
        if ($user->registerUser($username, $email, $password, 'admin')) {
            $success = 'Admin registration successful! You can now login.';
        } else {
            $error = 'Registration failed. Please try again.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Registration - Smart Attendance System</title>
    <link rel="stylesheet" href="../modern-styles.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <div class="auth-container">
        <div class="auth-card fade-in">
            <div class="auth-header">
                <h2><i class="fas fa-user-plus text-danger"></i> Admin Registration</h2>
                <p>Create your administrator account</p>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-triangle"></i>
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i>
                    <?php echo htmlspecialchars($success); ?>
                </div>
            <?php endif; ?>

            <form method="POST">
                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-user text-primary"></i> Username
                    </label>
                    <input type="text"
                           name="username"
                           class="form-input"
                           value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>"
                           placeholder="Choose a username"
                           required>
                </div>

                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-envelope text-primary"></i> Email Address
                    </label>
                    <input type="email"
                           name="email"
                           class="form-input"
                           value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"
                           placeholder="Enter your email address"
                           required>
                </div>

                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-lock text-primary"></i> Password
                    </label>
                    <input type="password"
                           name="password"
                           class="form-input"
                           placeholder="Create a password (min 6 characters)"
                           required>
                </div>

                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-lock text-primary"></i> Confirm Password
                    </label>
                    <input type="password"
                           name="confirm_password"
                           class="form-input"
                           placeholder="Confirm your password"
                           required>
                </div>

                <div class="form-group">
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-user-plus"></i> Create Admin Account
                    </button>
                </div>
            </form>

            <div class="text-center mt-3">
                <div class="d-flex justify-between align-center">
                    <a href="login.php" class="btn btn-outline btn-sm">
                        <i class="fas fa-sign-in-alt"></i> Already have an account?
                    </a>
                    <a href="../student/register.php" class="btn btn-primary btn-sm">
                        <i class="fas fa-user-graduate"></i> Student Registration
                    </a>
                </div>
            </div>

            <div class="text-center mt-3">
                <a href="../index.php" class="text-muted">
                    <i class="fas fa-arrow-left"></i> Back to Home
                </a>
            </div>
        </div>
    </div>
</body>
</html>
