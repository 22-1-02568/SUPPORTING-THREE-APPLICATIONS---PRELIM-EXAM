<?php
date_default_timezone_set('Asia/Manila');

require_once 'classloader.php';

$user = new User();
$student = new Student();
$attendance = new Attendance();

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

// Handle attendance filing
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'file_attendance') {
    $today = date('Y-m-d');
    $currentTime = date('H:i:s');
    
    // Check if already filed attendance today
    if ($attendance->hasAttendanceForDate($studentInfo['student_id'], $today)) {
        $error = 'You have already filed your attendance for today.';
    } else {
        // Determine if late (after 8:00 AM)
        $isLate = $attendance->isLate($currentTime, '08:00:00');
        $remarks = $_POST['remarks'] ?? '';
        
        if ($attendance->recordAttendance($studentInfo['student_id'], $today, $currentTime, $isLate, $remarks)) {
            $message = 'Attendance filed successfully! ' . ($isLate ? 'Marked as late.' : 'On time.');
        } else {
            $error = 'Failed to file attendance. Please try again.';
        }
    }
}

// Get attendance history
$attendanceHistory = $attendance->getStudentAttendanceHistory($studentInfo['student_id'], 10);

// Check if already filed today
$today = date('Y-m-d');
$alreadyFiledToday = $attendance->hasAttendanceForDate($studentInfo['student_id'], $today);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard - Smart Attendance System</title>
    <link rel="stylesheet" href="../modern-styles.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <!-- Header -->
    <div class="header">
        <div class="container">
            <div class="d-flex justify-between align-center">
                <div>
                    <h1><i class="fas fa-user-graduate"></i> Student Dashboard</h1>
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
                <a href="index.php" class="active">
                    <i class="fas fa-home"></i> Dashboard
                </a>
                <a href="excuse_letter.php">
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

        <!-- File Attendance -->
        <div class="card fade-in">
            <div class="card-header">
                <h3><i class="fas fa-clock text-primary"></i> File Attendance</h3>
                <p>Record your attendance for today</p>
            </div>

            <div class="d-flex justify-between align-center mb-3">
                <div>
                    <p class="mb-1"><strong><i class="fas fa-calendar-day"></i> Today:</strong> <?php echo date('F j, Y'); ?></p>
                    <p class="mb-0"><strong><i class="fas fa-clock"></i> Current Time:</strong> <?php echo date('H:i:s'); ?></p>
                </div>

                <?php if ((int)date('H') >= 8): ?>
                    <div class="badge badge-warning">
                        <i class="fas fa-exclamation-triangle"></i> Late Filing
                    </div>
                <?php endif; ?>
            </div>

            <?php if ($alreadyFiledToday): ?>
                <div class="alert alert-info">
                    <i class="fas fa-check-circle"></i>
                    <strong>You have already filed your attendance for today.</strong>
                </div>
            <?php else: ?>
                <form method="POST">
                    <input type="hidden" name="action" value="file_attendance">

                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-comment"></i> Remarks (Optional)
                        </label>
                        <textarea name="remarks"
                                  class="form-textarea"
                                  rows="3"
                                  placeholder="Any additional notes or reasons..."></textarea>
                    </div>

                    <div class="d-flex gap-3">
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-paper-plane"></i> File Attendance Now
                        </button>
                    </div>
                </form>

                <?php if ((int)date('H') >= 8): ?>
                    <div class="alert alert-warning mt-3">
                        <i class="fas fa-info-circle"></i>
                        <strong>Note:</strong> Filing after 8:00 AM will be marked as late.
                    </div>
                <?php endif; ?>
            <?php endif; ?>
        </div>

        <!-- Attendance History -->
        <div class="card fade-in">
            <div class="card-header">
                <h3><i class="fas fa-history text-primary"></i> Recent Attendance History</h3>
                <p>Your attendance records from the past few days</p>
            </div>

            <?php if (empty($attendanceHistory)): ?>
                <div class="text-center py-4">
                    <i class="fas fa-calendar-times text-muted" style="font-size: 3rem;"></i>
                    <h4 class="text-muted">No attendance records found</h4>
                    <p class="text-muted">Your attendance history will appear here once you start filing attendance.</p>
                </div>
            <?php else: ?>
                <div class="table-container">
                    <table class="table">
                        <thead>
                            <tr>
                                <th><i class="fas fa-calendar"></i> Date</th>
                                <th><i class="fas fa-clock"></i> Time In</th>
                                <th><i class="fas fa-info-circle"></i> Status</th>
                                <th><i class="fas fa-comment"></i> Remarks</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($attendanceHistory as $record): ?>
                                <tr class="<?php echo $record['is_late'] ? 'late' : 'ontime'; ?>">
                                    <td>
                                        <strong><?php echo date('M j, Y', strtotime($record['attendance_date'])); ?></strong>
                                    </td>
                                    <td><?php echo date('g:i A', strtotime($record['time_in'])); ?></td>
                                    <td>
                                        <span class="badge <?php echo $record['is_late'] ? 'badge-danger' : 'badge-success'; ?>">
                                            <i class="fas fa-<?php echo $record['is_late'] ? 'exclamation-triangle' : 'check-circle'; ?>"></i>
                                            <?php echo $record['is_late'] ? 'Late' : 'On Time'; ?>
                                        </span>
                                    </td>
                                    <td><?php echo htmlspecialchars($record['remarks'] ?: '-'); ?></td>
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
