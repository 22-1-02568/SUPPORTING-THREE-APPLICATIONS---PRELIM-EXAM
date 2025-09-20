<?php
date_default_timezone_set('Asia/Manila');

require_once 'classloader.php';

$user = new User();
$course = new Course();
$student = new Student();
$excuseLetter = new ExcuseLetter();

// Check if user is logged in and is admin
if (!$user->isLoggedIn() || !$user->isAdmin()) {
    header('Location: login.php');
    exit();
}

$message = '';
$error = '';

// Handle excuse letter approval/rejection
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'update_status') {
        $letter_id = $_POST['letter_id'] ?? 0;
        $status = $_POST['status'] ?? '';
        $admin_remarks = $_POST['admin_remarks'] ?? '';
        
        if (empty($letter_id) || empty($status) || !in_array($status, ['approved', 'rejected'])) {
            $error = 'Invalid request.';
        } else {
            if ($excuseLetter->updateExcuseLetterStatus($letter_id, $status, $admin_remarks)) {
                $message = 'Excuse letter has been ' . $status . '.';
            } else {
                $error = 'Failed to update excuse letter status.';
            }
        }
    }
}

// Get filters
$course_id = $_GET['course_id'] ?? '';
$status = $_GET['status'] ?? '';

// Get all courses for filter dropdown
$courses = $course->getAllCourses();

// Get excuse letters based on filters
$excuseLetters = [];
if (!empty($course_id)) {
    $excuseLetters = $excuseLetter->getExcuseLettersByCourse($course_id, $status ?: null);
} else {
    $excuseLetters = $excuseLetter->getExcuseLettersByStatus($status ?: null);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Excuse Letters - Smart Attendance System</title>
    <link rel="stylesheet" href="../modern-styles.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <!-- Header -->
    <div class="header">
        <div class="container">
            <div class="d-flex justify-between align-center">
                <div>
                    <h1><i class="fas fa-envelope-open-text"></i> Manage Excuse Letters</h1>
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
                <a href="index.php">
                    <i class="fas fa-home"></i> Dashboard
                </a>
                <a href="excuse_letters.php" class="active">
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

        <!-- Filter Section -->
        <div class="card fade-in">
            <div class="card-header">
                <h3><i class="fas fa-filter text-primary"></i> Filter Excuse Letters</h3>
                <p>Filter letters by course and status</p>
            </div>

            <form method="GET">
                <div class="d-grid" style="grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1rem;">
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-graduation-cap"></i> Course
                        </label>
                        <select name="course_id" class="form-input">
                            <option value="">All Courses</option>
                            <?php foreach ($courses as $c): ?>
                                <option value="<?php echo $c['course_id']; ?>" <?php echo ($course_id == $c['course_id']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($c['course_code'] . ' - ' . $c['course_name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-info-circle"></i> Status
                        </label>
                        <select name="status" class="form-input">
                            <option value="">All Statuses</option>
                            <option value="pending" <?php echo ($status === 'pending') ? 'selected' : ''; ?>>Pending</option>
                            <option value="approved" <?php echo ($status === 'approved') ? 'selected' : ''; ?>>Approved</option>
                            <option value="rejected" <?php echo ($status === 'rejected') ? 'selected' : ''; ?>>Rejected</option>
                        </select>
                    </div>
                </div>

                <div class="d-flex gap-3">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-search"></i> Apply Filters
                    </button>
                    <a href="excuse_letters.php" class="btn btn-outline">
                        <i class="fas fa-times"></i> Clear Filters
                    </a>
                </div>
            </form>
        </div>

        <!-- Excuse Letters List -->
        <div class="card fade-in">
            <div class="card-header">
                <h3><i class="fas fa-list text-primary"></i> Excuse Letters</h3>
                <p>Review and manage student excuse letter requests</p>
            </div>

            <?php if (empty($excuseLetters)): ?>
                <div class="text-center py-4">
                    <i class="fas fa-envelope-open text-muted" style="font-size: 3rem;"></i>
                    <h4 class="text-muted">No excuse letters found</h4>
                    <p class="text-muted">No letters match the selected filters.</p>
                </div>
            <?php else: ?>
                <div class="table-container">
                    <table class="table">
                        <thead>
                            <tr>
                                <th><i class="fas fa-user"></i> Student</th>
                                <th><i class="fas fa-graduation-cap"></i> Course</th>
                                <th><i class="fas fa-calendar"></i> Date of Absence</th>
                                <th><i class="fas fa-comment"></i> Reason</th>
                                <th><i class="fas fa-info-circle"></i> Status</th>
                                <th><i class="fas fa-clock"></i> Submitted On</th>
                                <th><i class="fas fa-cogs"></i> Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($excuseLetters as $letter): ?>
                                <tr class="<?php echo $letter['status']; ?>">
                                    <td>
                                        <div>
                                            <strong><?php echo htmlspecialchars($letter['first_name'] . ' ' . $letter['last_name']); ?></strong>
                                            <div class="text-sm text-muted">
                                                <i class="fas fa-id-badge"></i> <?php echo htmlspecialchars($letter['student_number']); ?>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge badge-info">
                                            <?php echo htmlspecialchars($letter['course_code']); ?>
                                        </span>
                                        <div class="text-sm text-muted">
                                            <?php echo htmlspecialchars($letter['course_name']); ?>
                                        </div>
                                    </td>
                                    <td>
                                        <strong><?php echo date('M j, Y', strtotime($letter['attendance_date'])); ?></strong>
                                    </td>
                                    <td>
                                        <div class="text-sm">
                                            <?php echo htmlspecialchars(substr($letter['reason'], 0, 50)) . (strlen($letter['reason']) > 50 ? '...' : ''); ?>
                                        </div>
                                    </td>
                                    <td>
                                        <?php if ($letter['status'] === 'pending'): ?>
                                            <span class="badge badge-warning">
                                                <i class="fas fa-clock"></i> Pending
                                            </span>
                                        <?php elseif ($letter['status'] === 'approved'): ?>
                                            <span class="badge badge-success">
                                                <i class="fas fa-check"></i> Approved
                                            </span>
                                        <?php else: ?>
                                            <span class="badge badge-danger">
                                                <i class="fas fa-times"></i> Rejected
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="text-sm">
                                            <?php echo date('M j, Y', strtotime($letter['created_at'])); ?>
                                        </div>
                                        <div class="text-xs text-muted">
                                            <?php echo date('g:i A', strtotime($letter['created_at'])); ?>
                                        </div>
                                    </td>
                                    <td>
                                        <?php if ($letter['status'] === 'pending'): ?>
                                            <div class="d-flex gap-2">
                                                <button onclick="openModal(<?php echo $letter['letter_id']; ?>, 'approved')" class="btn btn-success btn-sm">
                                                    <i class="fas fa-check"></i> Approve
                                                </button>
                                                <button onclick="openModal(<?php echo $letter['letter_id']; ?>, 'rejected')" class="btn btn-danger btn-sm">
                                                    <i class="fas fa-times"></i> Reject
                                                </button>
                                            </div>
                                        <?php else: ?>
                                            <div class="text-sm">
                                                <?php if ($letter['admin_remarks']): ?>
                                                    <strong>Remarks:</strong> <?php echo htmlspecialchars($letter['admin_remarks']); ?>
                                                <?php else: ?>
                                                    <span class="text-muted">No remarks</span>
                                                <?php endif; ?>
                                            </div>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Modal for Approval/Rejection -->
    <div id="statusModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 id="modalTitle"><i class="fas fa-edit"></i> Update Excuse Letter Status</h3>
                <button class="modal-close" onclick="closeModal()">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <form method="POST">
                <input type="hidden" name="action" value="update_status">
                <input type="hidden" id="letter_id" name="letter_id" value="">
                <input type="hidden" id="status" name="status" value="">

                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-comment"></i> Admin Remarks
                    </label>
                    <textarea name="admin_remarks"
                              class="form-textarea"
                              rows="4"
                              placeholder="Add any comments or notes about this decision..."></textarea>
                </div>

                <div class="d-flex gap-3">
                    <button type="submit" id="submitBtn" class="btn btn-primary">
                        <i class="fas fa-paper-plane"></i> Submit
                    </button>
                    <button type="button" onclick="closeModal()" class="btn btn-outline">
                        <i class="fas fa-times"></i> Cancel
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Modal functionality
        var modal = document.getElementById("statusModal");

        function openModal(letterId, status) {
            document.getElementById("letter_id").value = letterId;
            document.getElementById("status").value = status;
            document.getElementById("modalTitle").innerHTML = '<i class="fas fa-' + (status === 'approved' ? 'check' : 'times') + '"></i> ' + (status === 'approved' ? 'Approve' : 'Reject') + ' Excuse Letter';
            document.getElementById("submitBtn").innerHTML = '<i class="fas fa-paper-plane"></i> ' + (status === 'approved' ? 'Approve' : 'Reject');
            document.getElementById("submitBtn").className = 'btn btn-' + (status === 'approved' ? 'success' : 'danger');
            modal.style.display = "block";
        }

        function closeModal() {
            modal.style.display = "none";
        }

        // Close modal when clicking outside of it
        window.onclick = function(event) {
            if (event.target == modal) {
                closeModal();
            }
        }
    </script>
</body>
</html>
