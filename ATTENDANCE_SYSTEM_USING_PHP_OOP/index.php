<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart Attendance System</title>
    <link rel="stylesheet" href="modern-styles.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <div class="container">
        <!-- Hero Section -->
        <div class="header fade-in">
            <h1><i class="fas fa-graduation-cap"></i> Smart Attendance System</h1>
            <p>Streamlined attendance management for students and administrators</p>
        </div>

        <!-- Main Cards -->
        <div class="dashboard-grid fade-in">
            <!-- Student Section -->
            <div class="card">
                <div class="card-header">
                    <h3><i class="fas fa-user-graduate text-primary"></i> Student Portal</h3>
                    <p>Access your attendance records and manage your academic progress</p>
                </div>
                <div class="d-flex gap-3">
                    <a href="student/login.php" class="btn btn-primary">
                        <i class="fas fa-sign-in-alt"></i> Student Login
                    </a>
                    <a href="student/register.php" class="btn btn-outline">
                        <i class="fas fa-user-plus"></i> Register
                    </a>
                </div>
                <div class="mt-3">
                    <div class="stats-card">
                        <div class="stats-number">
                            <i class="fas fa-chart-line text-success"></i>
                        </div>
                        <div class="stats-label">Track Your Progress</div>
                    </div>
                </div>
            </div>

            <!-- Admin Section -->
            <div class="card">
                <div class="card-header">
                    <h3><i class="fas fa-user-shield text-danger"></i> Admin Portal</h3>
                    <p>Manage courses, students, and attendance records</p>
                </div>
                <div class="d-flex gap-3">
                    <a href="admin/login.php" class="btn btn-danger">
                        <i class="fas fa-sign-in-alt"></i> Admin Login
                    </a>
                    <a href="admin/register.php" class="btn btn-outline">
                        <i class="fas fa-user-plus"></i> Register
                    </a>
                </div>
                <div class="mt-3">
                    <div class="stats-card">
                        <div class="stats-number">
                            <i class="fas fa-cogs text-warning"></i>
                        </div>
                        <div class="stats-label">System Management</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Features Section -->
        <div class="card fade-in">
            <div class="card-header">
                <h3><i class="fas fa-star"></i> System Features</h3>
                <p>Everything you need for efficient attendance management</p>
            </div>
            <div class="d-grid" style="grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem;">
                <div class="stats-card">
                    <div class="stats-number">
                        <i class="fas fa-clock text-primary"></i>
                    </div>
                    <div class="stats-label">Real-time Attendance</div>
                    <p class="text-muted">Track attendance instantly with our modern interface</p>
                </div>
                <div class="stats-card">
                    <div class="stats-number">
                        <i class="fas fa-chart-bar text-success"></i>
                    </div>
                    <div class="stats-label">Progress Reports</div>
                    <p class="text-muted">Generate detailed attendance reports and analytics</p>
                </div>
                <div class="stats-card">
                    <div class="stats-number">
                        <i class="fas fa-mobile-alt text-warning"></i>
                    </div>
                    <div class="stats-label">Mobile Friendly</div>
                    <p class="text-muted">Access the system from any device, anywhere</p>
                </div>
                <div class="stats-card">
                    <div class="stats-number">
                        <i class="fas fa-shield-alt text-danger"></i>
                    </div>
                    <div class="stats-label">Secure & Reliable</div>
                    <p class="text-muted">Your data is protected with enterprise-level security</p>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="text-center mt-4 mb-4">
            <p class="text-muted">
                <i class="fas fa-heart text-danger"></i>
                Built with modern web technologies for the best user experience
            </p>
        </div>
    </div>
</body>
</html>
