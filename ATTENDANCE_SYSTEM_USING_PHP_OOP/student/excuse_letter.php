<?php
date_default_timezone_set('Asia/Manila');

require_once 'classloader.php';

$user = new User();
$student = new Student();
$excuseLetter = new ExcuseLetter();

// Check if user is logged in and is student
if (!$user->isLoggedIn() || !$user->isStudent()) {
    header('Location: login.php');
    exit();
}

// Get current student information
$currentUserId = $user->getCurrentUserId();
$studentInfo = $student->getStudentByUserId($currentUserId);

if (!$studentInfo) {
    $user->logout();
    header('Location: login.php');
    exit();
}

$message = '';
$error = '';

// Handle excuse letter submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'submit_excuse') {
    $attendance_date = $_POST['attendance_date'] ?? '';
    $reason = $_POST['reason'] ?? '';
    
    if (empty($attendance_date) || empty($reason)) {
        $error = 'Please provide both date and reason for your excuse letter.';
    } else {
        // Check if already submitted an excuse letter for this date
        if ($excuseLetter->hasExcuseLetterForDate($studentInfo['student_id'], $attendance_date)) {
            $error = 'You have already submitted an excuse letter for this date.';
        } else {
            if ($excuseLetter->submitExcuseLetter($studentInfo['student_id'], $attendance_date, $reason)) {
                $message = 'Excuse letter submitted successfully!';
            } else {
                $error = 'Failed to submit excuse letter. Please try again.';
            }
        }
    }
}

// Get excuse letter history
$excuseLetters = $excuseLetter->getExcuseLettersByStudentId($studentInfo['student_id']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Submit Excuse Letter - Smart Attendance System</title>
    <link rel="stylesheet" href="../modern-styles.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <!-- Header -->
    <div class="header">
        <div class="container">
            <div class="d-flex justify-between align-center">
                <div>
                    <h1><i class="fas fa-envelope-open-text"></i> Submit Excuse Letter</h1>
                    <p>Welcome back, <?php echo htmlspecialchars($studentInfo['first_name'] . ' ' . $studentInfo['last_name']); ?></p>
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
                <a href="excuse_letter.php" class="active">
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

        <!-- Student Information -->
        <div class="card fade-in">
            <div class="card-header">
                <h3><i class="fas fa-id-card text-primary"></i> Student Information</h3>
                <p>Your academic profile and details</p>
            </div>

            <div class="d-grid" style="grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1rem;">
                <div class="stats-card">
                    <div class="stats-number">
                        <i class="fas fa-id-badge text-primary"></i>
                    </div>
                    <div class="stats-label">Student Number</div>
                    <div class="text-lg font-semibold"><?php echo htmlspecialchars($studentInfo['student_number']); ?></div>
                </div>

                <div class="stats-card">
                    <div class="stats-number">
                        <i class="fas fa-graduation-cap text-success"></i>
                    </div>
                    <div class="stats-label">Course</div>
                    <div class="text-lg font-semibold"><?php echo htmlspecialchars($studentInfo['course_code']); ?></div>
                </div>

                <div class="stats-card">
                    <div class="stats-number">
                        <i class="fas fa-calendar text-warning"></i>
                    </div>
                    <div class="stats-label">Year Level</div>
                    <div class="text-lg font-semibold"><?php echo htmlspecialchars($studentInfo['year_level']); ?> Year</div>
                </div>
            </div>
        </div>

        <!-- Submit Excuse Letter -->
        <div class="card fade-in">
            <div class="card-header">
                <h3><i class="fas fa-paper-plane text-primary"></i> Submit New Excuse Letter</h3>
                <p>Request an excuse for an absence</p>
            </div>

            <form method="POST">
                <input type="hidden" name="action" value="submit_excuse">

                <div class="d-grid" style="grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1rem;">
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-calendar"></i> Date of Absence
                        </label>
                        <input type="date"
                               name="attendance_date"
                               class="form-input"
                               required
                               max="<?php echo date('Y-m-d'); ?>">
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-comment"></i> Reason for Absence
                    </label>
                    <textarea name="reason"
                              class="form-textarea"
                              rows="5"
                              required
                              placeholder="Please provide a detailed explanation for your absence..."></textarea>
                </div>

                <div class="d-flex gap-3">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-paper-plane"></i> Submit Excuse Letter
                    </button>
                </div>
            </form>
        </div>

        <!-- Excuse Letter History -->
        <div class="card fade-in">
            <div class="card-header">
                <h3><i class="fas fa-history text-primary"></i> Excuse Letter History</h3>
                <p>Track the status of your submitted excuse letters</p>
            </div>

            <?php if (empty($excuseLetters)): ?>
                <div class="text-center py-4">
                    <i class="fas fa-envelope-open text-muted" style="font-size: 3rem;"></i>
                    <h4 class="text-muted">No excuse letters submitted</h4>
                    <p class="text-muted">Your excuse letter history will appear here once you submit your first letter.</p>
                </div>
            <?php else: ?>
                <div class="table-container">
                    <table class="table">
                        <thead>
                            <tr>
                                <th><i class="fas fa-calendar"></i> Date of Absence</th>
                                <th><i class="fas fa-comment"></i> Reason</th>
                                <th><i class="fas fa-info-circle"></i> Status</th>
                                <th><i class="fas fa-comment-dots"></i> Admin Remarks</th>
                                <th><i class="fas fa-clock"></i> Submitted On</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($excuseLetters as $letter): ?>
                                <tr class="<?php echo $letter['status']; ?>">
                                    <td>
                                        <strong><?php echo date('M j, Y', strtotime($letter['attendance_date'])); ?></strong>
                                    </td>
                                    <td>
                                        <div class="text-sm">
                                            <?php echo htmlspecialchars(substr($letter['reason'], 0, 100)) . (strlen($letter['reason']) > 100 ? '...' : ''); ?>
                                        </div>
                                    </td>
                                    <td>
                                        <?php if ($letter['status'] === 'pending'): ?>
                                            <span class="badge badge-warning">
                                                <i class="fas fa-clock"></i> Pending Review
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
                                            <?php if ($letter['admin_remarks']): ?>
                                                <?php echo htmlspecialchars($letter['admin_remarks']); ?>
                                            <?php else: ?>
                                                <span class="text-muted">-</span>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="text-sm">
                                            <?php echo date('M j, Y', strtotime($letter['created_at'])); ?>
                                        </div>
                                        <div class="text-xs text-muted">
                                            <?php echo date('g:i A', strtotime($letter['created_at'])); ?>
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
