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

// Get course ID from URL
$course_id = $_GET['course_id'] ?? '';
if (empty($course_id)) {
    header('Location: index.php');
    exit();
}

// Get course information
$courseInfo = $course->getCourseById($course_id);
if (!$courseInfo) {
    header('Location: index.php');
    exit();
}

// Get filters
$year_level = $_GET['year_level'] ?? '';

// Get students in this course
$students = $student->getAllStudents($course_id, $year_level);

// Get attendance records
$attendanceRecords = [];
if (!empty($year_level)) {
    $attendanceRecords = $attendance->getAttendanceByCourseAndYear($course_id, $year_level);
}

// Get unique year levels for this course
$yearLevels = [];
foreach ($students as $s) {
    if (!in_array($s['year_level'], $yearLevels)) {
        $yearLevels[] = $s['year_level'];
    }
}
sort($yearLevels);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Attendance - <?php echo htmlspecialchars($courseInfo['course_code']); ?> - Smart Attendance System</title>
    <link rel="stylesheet" href="../modern-styles.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <!-- Header -->
    <div class="header">
        <div class="container">
            <div class="d-flex justify-between align-center">
                <div>
                    <h1><i class="fas fa-chart-line"></i> Attendance Records</h1>
                    <p><?php echo htmlspecialchars($courseInfo['course_code'] . ' - ' . $courseInfo['course_name']); ?></p>
                    <?php if ($courseInfo['description']): ?>
                        <p class="text-sm text-muted"><?php echo htmlspecialchars($courseInfo['description']); ?></p>
                    <?php endif; ?>
                </div>
                <div class="d-flex align-center gap-3">
                    <a href="index.php" class="btn btn-outline">
                        <i class="fas fa-arrow-left"></i> Back to Dashboard
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="container">
        <!-- Filter Section -->
        <div class="card fade-in">
            <div class="card-header">
                <h3><i class="fas fa-filter text-primary"></i> Filter Attendance Records</h3>
                <p>Select year level to view attendance data</p>
            </div>

            <form method="GET">
                <input type="hidden" name="course_id" value="<?php echo htmlspecialchars($course_id); ?>">

                <div class="d-grid" style="grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1rem;">
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-calendar"></i> Year Level
                        </label>
                        <select name="year_level" class="form-input" required>
                            <option value="">Select Year Level</option>
                            <?php foreach ($yearLevels as $level): ?>
                                <option value="<?php echo $level; ?>" <?php echo ($year_level == $level) ? 'selected' : ''; ?>>
                                    <?php echo $level; ?> Year
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="d-flex gap-3">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-search"></i> View Attendance
                    </button>
                    <a href="?course_id=<?php echo htmlspecialchars($course_id); ?>" class="btn btn-outline">
                        <i class="fas fa-times"></i> Clear Filter
                    </a>
                </div>
            </form>
        </div>

        <?php if (!empty($year_level)): ?>
            <!-- Attendance Records -->
            <div class="card fade-in">
                <div class="card-header">
                    <h3><i class="fas fa-clock text-primary"></i> Attendance Records - Year <?php echo htmlspecialchars($year_level); ?></h3>
                    <p>Student attendance history and records</p>
                </div>

                <?php if (empty($attendanceRecords)): ?>
                    <div class="text-center py-4">
                        <i class="fas fa-calendar-times text-muted" style="font-size: 3rem;"></i>
                        <h4 class="text-muted">No attendance records found</h4>
                        <p class="text-muted">No attendance data available for this year level.</p>
                    </div>
                <?php else: ?>
                    <div class="table-container">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th><i class="fas fa-id-badge"></i> Student Number</th>
                                    <th><i class="fas fa-user"></i> Student Name</th>
                                    <th><i class="fas fa-calendar"></i> Date</th>
                                    <th><i class="fas fa-clock"></i> Time In</th>
                                    <th><i class="fas fa-info-circle"></i> Status</th>
                                    <th><i class="fas fa-comment"></i> Remarks</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($attendanceRecords as $record): ?>
                                    <tr class="<?php echo $record['is_late'] ? 'late' : 'ontime'; ?>">
                                        <td>
                                            <strong><?php echo htmlspecialchars($record['student_number']); ?></strong>
                                        </td>
                                        <td>
                                            <div>
                                                <strong><?php echo htmlspecialchars($record['first_name'] . ' ' . $record['last_name']); ?></strong>
                                            </div>
                                        </td>
                                        <td>
                                            <strong><?php echo date('M j, Y', strtotime($record['attendance_date'])); ?></strong>
                                        </td>
                                        <td>
                                            <div class="text-sm">
                                                <?php echo date('g:i A', strtotime($record['time_in'])); ?>
                                            </div>
                                        </td>
                                        <td>
                                            <?php if ($record['is_late']): ?>
                                                <span class="badge badge-danger">
                                                    <i class="fas fa-exclamation-triangle"></i> Late
                                                </span>
                                            <?php else: ?>
                                                <span class="badge badge-success">
                                                    <i class="fas fa-check"></i> On Time
                                                </span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <div class="text-sm">
                                                <?php echo htmlspecialchars($record['remarks'] ?: '-'); ?>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Students List -->
            <div class="card fade-in">
                <div class="card-header">
                    <h3><i class="fas fa-users text-primary"></i> All Students - Year <?php echo htmlspecialchars($year_level); ?></h3>
                    <p>Complete list of enrolled students and their attendance summary</p>
                </div>

                <?php
                $studentsInYear = array_filter($students, function($s) use ($year_level) {
                    return $s['year_level'] == $year_level;
                });
                ?>

                <div class="table-container">
                    <table class="table">
                        <thead>
                            <tr>
                                <th><i class="fas fa-id-badge"></i> Student Number</th>
                                <th><i class="fas fa-user"></i> Name</th>
                                <th><i class="fas fa-envelope"></i> Email</th>
                                <th><i class="fas fa-chart-bar"></i> Attendance Records</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($studentsInYear as $s): ?>
                                <?php
                                $studentAttendanceCount = count(array_filter($attendanceRecords, function($r) use ($s) {
                                    return $r['student_number'] == $s['student_number'];
                                }));
                                ?>
                                <tr>
                                    <td>
                                        <strong><?php echo htmlspecialchars($s['student_number']); ?></strong>
                                    </td>
                                    <td>
                                        <div>
                                            <strong><?php echo htmlspecialchars($s['first_name'] . ' ' . $s['last_name']); ?></strong>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="text-sm">
                                            <?php echo htmlspecialchars($s['email']); ?>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge badge-info">
                                            <?php echo $studentAttendanceCount; ?> records
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php else: ?>
            <div class="card fade-in">
                <div class="text-center py-4">
                    <i class="fas fa-search text-muted" style="font-size: 3rem;"></i>
                    <h4 class="text-muted">Select Year Level</h4>
                    <p class="text-muted">Please select a year level above to view attendance records and student information.</p>
                </div>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
