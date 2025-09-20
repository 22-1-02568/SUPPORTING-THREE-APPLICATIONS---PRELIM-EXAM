<?php
require_once 'classloader.php';

$user = new User();

// Redirect if already logged in
if ($user->isLoggedIn()) {
    if ($user->isStudent()) {
        header('Location: index.php');
    } else {
        header('Location: ../admin/index.php');
    }
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $error = 'Email and password are required.';
    } else {
        if ($user->loginUser($email, $password)) {
            // Check if user is a student
            if ($user->isStudent()) {
                header('Location: index.php');
                exit();
            } else {
                $user->logout();
                $error = 'Access denied. This login is for students only.';
            }
        } else {
            $error = 'Invalid email or password.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Login - Smart Attendance System</title>
    <link rel="stylesheet" href="../modern-styles.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <div class="auth-container">
        <div class="auth-card fade-in">
            <div class="auth-header">
                <h2><i class="fas fa-user-graduate text-primary"></i> Student Login</h2>
                <p>Access your student dashboard and attendance records</p>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-triangle"></i>
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <form method="POST">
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
                           placeholder="Enter your password"
                           required>
                </div>

                <div class="form-group">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-sign-in-alt"></i> Sign In as Student
                    </button>
                </div>
            </form>

            <div class="text-center mt-3">
                <div class="d-flex justify-between align-center">
                    <a href="register.php" class="btn btn-outline btn-sm">
                        <i class="fas fa-user-plus"></i> Create Student Account
                    </a>
                    <a href="../admin/login.php" class="btn btn-danger btn-sm">
                        <i class="fas fa-user-shield"></i> Admin Login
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
