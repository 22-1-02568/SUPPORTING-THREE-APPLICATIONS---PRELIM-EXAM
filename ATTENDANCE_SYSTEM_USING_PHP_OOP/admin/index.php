<?php
date_default_timezone_set('Asia/Manila');

require_once 'classloader.php';

$user = new User();
$course = new Course();
$student = new Student();
$attendance = new Attendance();

// Check if user is logged in and is admin
if (!$user->isLoggedIn() || !$user->isAdmin()) {
    header('Location: login.php');
    exit();
}

// Handle course operations
$message = '';
$error = '';
$edit_course = null;

// Check if editing a course
if (isset($_GET['edit']) && is_numeric($_GET['edit'])) {
    $edit_course = $course->getCourseById($_GET['edit']);
    if (!$edit_course) {
        $error = 'Course not found.';
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'add_course':
                $course_code = trim($_POST['course_code'] ?? '');
                $course_name = trim($_POST['course_name'] ?? '');
                $description = trim($_POST['description'] ?? '');
                
                if (empty($course_code) || empty($course_name)) {
                    $error = 'Course code and name are required.';
                } elseif ($course->courseCodeExists($course_code)) {
                    $error = 'Course code already exists.';
                } else {
                    if ($course->createCourse($course_code, $course_name, $description)) {
                        $message = 'Course added successfully!';
                    } else {
                        $error = 'Failed to add course.';
                    }
                }
                break;
                
            case 'edit_course':
                $course_id = intval($_POST['course_id'] ?? 0);
                $course_code = trim($_POST['course_code'] ?? '');
                $course_name = trim($_POST['course_name'] ?? '');
                $description = trim($_POST['description'] ?? '');
                
                if (empty($course_code) || empty($course_name)) {
                    $error = 'Course code and name are required.';
                } else {
                    // Check if course code exists for other courses
                    $existing_course = $course->getCourseByCode($course_code);
                    if ($existing_course && $existing_course['course_id'] != $course_id) {
                        $error = 'Course code already exists for another course.';
                    } else {
                        if ($course->updateCourse($course_id, $course_code, $course_name, $description)) {
                            $message = 'Course updated successfully!';
                            $edit_course = null; // Clear edit mode
                        } else {
                            $error = 'Failed to update course.';
                        }
                    }
                }
                break;
        }
    }
}

// Get courses with student counts
$courses = $course->getCoursesWithStudentCounts();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Smart Attendance System</title>
    <link rel="stylesheet" href="../modern-styles.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <!-- Header -->
    <div class="header">
        <div class="container">
            <div class="d-flex justify-between align-center">
                <div>
                    <h1><i class="fas fa-tachometer-alt"></i> Admin Dashboard</h1>
                    <p>Welcome back, Administrator</p>
                </div>
                <div class="d-flex align-center gap-3">
                    <a href="logout.php" class="btn btn-outline">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="container">
        <!-- Navigation -->
        <nav class="nav">
            <div class="nav-links">
                <a href="index.php" class="active">
                    <i class="fas fa-home"></i> Dashboard
                </a>
                <a href="excuse_letters.php">
                    <i class="fas fa-envelope-open-text"></i> Excuse Letters
                </a>
            </div>
        </nav>

        <!-- Alerts -->
        <?php if ($message): ?>
            <div class="alert alert-success fade-in">
                <i class="fas fa-check-circle"></i>
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="alert alert-error fade-in">
                <i class="fas fa-exclamation-triangle"></i>
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <!-- Course Management -->
        <div class="card fade-in">
            <div class="card-header">
                <h3>
                    <i class="fas fa-book text-primary"></i>
                    <?php echo $edit_course ? 'Edit Course' : 'Add New Course'; ?>
                </h3>
                <p>Manage courses and track student enrollment</p>
            </div>

            <form method="POST">
                <input type="hidden" name="action" value="<?php echo $edit_course ? 'edit_course' : 'add_course'; ?>">
                <?php if ($edit_course): ?>
                    <input type="hidden" name="course_id" value="<?php echo $edit_course['course_id']; ?>">
                <?php endif; ?>

                <div class="d-grid" style="grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1rem;">
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-code"></i> Course Code
                        </label>
                        <input type="text"
                               name="course_code"
                               class="form-input"
                               value="<?php echo $edit_course ? htmlspecialchars($edit_course['course_code']) : ''; ?>"
                               placeholder="e.g., CS101"
                               required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-graduation-cap"></i> Course Name
                        </label>
                        <input type="text"
                               name="course_name"
                               class="form-input"
                               value="<?php echo $edit_course ? htmlspecialchars($edit_course['course_name']) : ''; ?>"
                               placeholder="e.g., Introduction to Computer Science"
                               required>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-align-left"></i> Description
                    </label>
                    <textarea name="description"
                              class="form-textarea"
                              rows="3"
                              placeholder="Course description (optional)"><?php echo $edit_course ? htmlspecialchars($edit_course['description']) : ''; ?></textarea>
                </div>

                <div class="d-flex gap-3">
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-<?php echo $edit_course ? 'edit' : 'plus'; ?>"></i>
                        <?php echo $edit_course ? 'Update Course' : 'Add Course'; ?>
                    </button>
                    <?php if ($edit_course): ?>
                        <a href="index.php" class="btn btn-outline">
                            <i class="fas fa-times"></i> Cancel
                        </a>
                    <?php endif; ?>
                </div>
            </form>
        </div>

        <!-- Courses Overview -->
        <div class="card fade-in">
            <div class="card-header">
                <h3><i class="fas fa-list text-primary"></i> All Courses</h3>
                <p>Overview of all courses and student enrollment</p>
            </div>

            <?php if (empty($courses)): ?>
                <div class="text-center py-4">
                    <i class="fas fa-book-open text-muted" style="font-size: 3rem;"></i>
                    <h4 class="text-muted">No courses found</h4>
                    <p class="text-muted">Start by adding your first course above.</p>
                </div>
            <?php else: ?>
                <div class="table-container">
                    <table class="table">
                        <thead>
                            <tr>
                                <th><i class="fas fa-code"></i> Course Code</th>
                                <th><i class="fas fa-book"></i> Course Name</th>
                                <th><i class="fas fa-users"></i> Total Students</th>
                                <th><i class="fas fa-chart-bar"></i> Year Distribution</th>
                                <th><i class="fas fa-cogs"></i> Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($courses as $c): ?>
                                <tr>
                                    <td>
                                        <strong class="badge badge-info">
                                            <?php echo htmlspecialchars($c['course_code']); ?>
                                        </strong>
                                    </td>
                                    <td><?php echo htmlspecialchars($c['course_name']); ?></td>
                                    <td>
                                        <span class="badge badge-primary">
                                            <?php echo $c['total_students']; ?> students
                                        </span>
                                    </td>
                                    <td>
                                        <div class="d-flex gap-2 flex-wrap">
                                            <span class="badge badge-sm" style="background: rgba(34, 197, 94, 0.1); color: #16a34a;">
                                                1st: <?php echo $c['year1_count']; ?>
                                            </span>
                                            <span class="badge badge-sm" style="background: rgba(59, 130, 246, 0.1); color: #3b82f6;">
                                                2nd: <?php echo $c['year2_count']; ?>
                                            </span>
                                            <span class="badge badge-sm" style="background: rgba(245, 158, 11, 0.1); color: #d97706;">
                                                3rd: <?php echo $c['year3_count']; ?>
                                            </span>
                                            <span class="badge badge-sm" style="background: rgba(239, 68, 68, 0.1); color: #dc2626;">
                                                4th: <?php echo $c['year4_count']; ?>
                                            </span>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex gap-2">
                                            <a href="index.php?edit=<?php echo $c['course_id']; ?>"
                                               class="btn btn-warning btn-sm">
                                                <i class="fas fa-edit"></i> Edit
                                            </a>
                                            <a href="view_attendance.php?course_id=<?php echo $c['course_id']; ?>"
                                               class="btn btn-primary btn-sm">
                                                <i class="fas fa-eye"></i> View
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
