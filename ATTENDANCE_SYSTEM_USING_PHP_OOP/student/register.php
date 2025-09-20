<?php
require_once 'classloader.php';

$user = new User();
$student = new Student();
$course = new Course();

// Redirect if already logged in
if ($user->isLoggedIn()) {
    if ($user->isStudent()) {
        header('Location: index.php');
    } else {
        header('Location: ../admin/index.php');
    }
    exit();
}

$courses = $course->getAllCourses();
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $student_number = trim($_POST['student_number'] ?? '');
    $first_name = trim($_POST['first_name'] ?? '');
    $last_name = trim($_POST['last_name'] ?? '');
    $course_id = $_POST['course_id'] ?? '';
    $year_level = $_POST['year_level'] ?? '';

    // Validation
    if (empty($username) || empty($email) || empty($password) || empty($student_number) || 
        empty($first_name) || empty($last_name) || empty($course_id) || empty($year_level)) {
        $error = 'All fields are required.';
    } elseif ($password !== $confirm_password) {
        $error = 'Passwords do not match.';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters long.';
    } elseif ($user->usernameExists($username)) {
        $error = 'Username already exists.';
    } elseif ($user->emailExists($email)) {
        $error = 'Email already exists.';
    } elseif ($student->studentNumberExists($student_number)) {
        $error = 'Student number already exists.';
    } else {
        // Register student
        if ($student->registerStudent($username, $email, $password, $student_number, $first_name, $last_name, $course_id, $year_level)) {
            $success = 'Registration successful! You can now login.';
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
    <title>Student Registration - Smart Attendance System</title>
    <link rel="stylesheet" href="../modern-styles.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <div class="auth-container">
        <div class="auth-card fade-in">
            <div class="auth-header">
                <h2><i class="fas fa-user-graduate text-primary"></i> Student Registration</h2>
                <p>Create your student account</p>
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
                <div class="d-grid" style="grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1rem;">
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-user text-primary"></i> First Name
                        </label>
                        <input type="text"
                               name="first_name"
                               class="form-input"
                               value="<?php echo htmlspecialchars($_POST['first_name'] ?? ''); ?>"
                               placeholder="Enter your first name"
                               required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-user text-primary"></i> Last Name
                        </label>
                        <input type="text"
                               name="last_name"
                               class="form-input"
                               value="<?php echo htmlspecialchars($_POST['last_name'] ?? ''); ?>"
                               placeholder="Enter your last name"
                               required>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-id-badge text-primary"></i> Student Number
                    </label>
                    <input type="text"
                           name="student_number"
                           class="form-input"
                           value="<?php echo htmlspecialchars($_POST['student_number'] ?? ''); ?>"
                           placeholder="Enter your student number"
                           required>
                </div>

                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-user-circle text-primary"></i> Username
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

                <div class="d-grid" style="grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1rem;">
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-graduation-cap text-primary"></i> Course
                        </label>
                        <select name="course_id" class="form-input" required>
                            <option value="">Select Course</option>
                            <?php foreach ($courses as $c): ?>
                                <option value="<?php echo $c['course_id']; ?>"
                                        <?php echo (($_POST['course_id'] ?? '') == $c['course_id']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($c['course_code'] . ' - ' . $c['course_name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-calendar text-primary"></i> Year Level
                        </label>
                        <select name="year_level" class="form-input" required>
                            <option value="">Select Year</option>
                            <option value="1" <?php echo (($_POST['year_level'] ?? '') == '1') ? 'selected' : ''; ?>>1st Year</option>
                            <option value="2" <?php echo (($_POST['year_level'] ?? '') == '2') ? 'selected' : ''; ?>>2nd Year</option>
                            <option value="3" <?php echo (($_POST['year_level'] ?? '') == '3') ? 'selected' : ''; ?>>3rd Year</option>
                            <option value="4" <?php echo (($_POST['year_level'] ?? '') == '4') ? 'selected' : ''; ?>>4th Year</option>
                        </select>
                    </div>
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
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-user-plus"></i> Create Student Account
                    </button>
                </div>
            </form>

            <div class="text-center mt-3">
                <div class="d-flex justify-between align-center">
                    <a href="login.php" class="btn btn-outline btn-sm">
                        <i class="fas fa-sign-in-alt"></i> Already have an account?
                    </a>
                    <a href="../admin/register.php" class="btn btn-danger btn-sm">
                        <i class="fas fa-user-shield"></i> Admin Registration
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
