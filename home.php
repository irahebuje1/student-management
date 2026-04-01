<?php
include 'db.php';

// Get total students
$result = $conn->query("SELECT COUNT(*) AS total FROM students");
$data = $result->fetch_assoc();
$totalStudents = $data['total'];

// Get active students
$activeResult = $conn->query("SELECT COUNT(*) AS total FROM students WHERE status = 'Active'");
$activeData = $activeResult->fetch_assoc();
$activeStudents = $activeData['total'];

// Get graduated students
$graduatedResult = $conn->query("SELECT COUNT(*) AS total FROM students WHERE status = 'Graduated'");
$graduatedData = $graduatedResult->fetch_assoc();
$graduatedStudents = $graduatedData['total'];

// Get recent students
$recentResult = $conn->query("SELECT * FROM students ORDER BY created_at DESC LIMIT 5");

// Get course distribution
$courseResult = $conn->query("SELECT course, COUNT(*) as count FROM students GROUP BY course ORDER BY count DESC LIMIT 5");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Student Management System</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

<div class="container">
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-header">
            <i class="fas fa-graduation-cap"></i>
            <h2>SMS</h2>
        </div>
        <nav class="sidebar-nav">
            <a href="home.php" class="nav-link active">
                <i class="fas fa-home"></i>
                <span>Dashboard</span>
            </a>
            <a href="index.php" class="nav-link">
                <i class="fas fa-users"></i>
                <span>Students</span>
            </a>
            <a href="add.php" class="nav-link">
                <i class="fas fa-user-plus"></i>
                <span>Add Student</span>
            </a>
        </nav>
        <div class="sidebar-footer">
            <p>Student Management</p>
            <p class="version">v1.0</p>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main">
        <!-- Header -->
        <div class="header">
            <div class="header-left">
                <h1><i class="fas fa-home"></i> Dashboard</h1>
                <p>Welcome to the Student Management System</p>
            </div>
            <div class="header-right">
                <a href="add.php" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Add New Student
                </a>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="stats-cards">
            <div class="stat-card">
                <div class="stat-icon blue">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-info">
                    <h3><?php echo $totalStudents; ?></h3>
                    <p>Total Students</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon green">
                    <i class="fas fa-user-check"></i>
                </div>
                <div class="stat-info">
                    <h3><?php echo $activeStudents; ?></h3>
                    <p>Active Students</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon purple">
                    <i class="fas fa-graduation-cap"></i>
                </div>
                <div class="stat-info">
                    <h3><?php echo $graduatedStudents; ?></h3>
                    <p>Graduated</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon orange">
                    <i class="fas fa-book"></i>
                </div>
                <div class="stat-info">
                    <h3><?php echo $courseResult->num_rows; ?></h3>
                    <p>Courses</p>
                </div>
            </div>
        </div>

        <!-- Welcome Section -->
        <div class="card">
            <div class="card-header">
                <h3><i class="fas fa-hand-wave"></i> Welcome!</h3>
            </div>
            <div class="card-body">
                <div class="welcome">
                    <h2>Welcome to Student Management System 👋</h2>
                    <p>This system helps you manage students easily. You can add, edit, delete, and search for students.</p>
                    <div style="display: flex; gap: 15px; justify-content: center; margin-top: 20px;">
                        <a href="index.php" class="btn btn-primary">
                            <i class="fas fa-users"></i> View All Students
                        </a>
                        <a href="add.php" class="btn btn-secondary">
                            <i class="fas fa-user-plus"></i> Add New Student
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Students & Course Distribution -->
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(400px, 1fr)); gap: 20px;">
            <!-- Recent Students -->
            <div class="card">
                <div class="card-header">
                    <h3><i class="fas fa-clock"></i> Recent Students</h3>
                    <a href="index.php" class="btn btn-sm btn-secondary">View All</a>
                </div>
                <div class="card-body">
                    <?php if ($recentResult->num_rows > 0): ?>
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Course</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while($row = $recentResult->fetch_assoc()): ?>
                                        <tr>
                                            <td>
                                                <div class="student-name">
                                                    <div class="avatar">
                                                        <?php echo strtoupper(substr($row['name'], 0, 1)); ?>
                                                    </div>
                                                    <?php echo escape($row['name']); ?>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="badge badge-course">
                                                    <?php echo escape($row['course']); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <span class="badge badge-<?php echo strtolower($row['status']); ?>">
                                                    <?php echo escape($row['status']); ?>
                                                </span>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="empty-state">
                            <i class="fas fa-users-slash"></i>
                            <h3>No Students Yet</h3>
                            <p>Start by adding your first student.</p>
                            <a href="add.php" class="btn btn-primary">
                                <i class="fas fa-plus"></i> Add Student
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Course Distribution -->
            <div class="card">
                <div class="card-header">
                    <h3><i class="fas fa-chart-pie"></i> Course Distribution</h3>
                </div>
                <div class="card-body">
                    <?php if ($courseResult->num_rows > 0): ?>
                        <div class="course-list">
                            <?php while($row = $courseResult->fetch_assoc()): ?>
                                <div class="course-item">
                                    <div class="course-info">
                                        <span class="course-name"><?php echo escape($row['course']); ?></span>
                                        <span class="course-count"><?php echo $row['count']; ?> students</span>
                                    </div>
                                    <div class="course-bar">
                                        <div class="course-progress" style="width: <?php echo ($row['count'] / $totalStudents) * 100; ?>%"></div>
                                    </div>
                                </div>
                            <?php endwhile; ?>
                        </div>
                    <?php else: ?>
                        <div class="empty-state">
                            <i class="fas fa-chart-bar"></i>
                            <h3>No Data Available</h3>
                            <p>Add students to see course distribution.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="card">
            <div class="card-header">
                <h3><i class="fas fa-bolt"></i> Quick Actions</h3>
            </div>
            <div class="card-body">
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px;">
                    <a href="add.php" class="quick-action">
                        <div class="quick-action-icon blue">
                            <i class="fas fa-user-plus"></i>
                        </div>
                        <div class="quick-action-text">
                            <h4>Add Student</h4>
                            <p>Create a new student record</p>
                        </div>
                    </a>
                    <a href="index.php" class="quick-action">
                        <div class="quick-action-icon green">
                            <i class="fas fa-list"></i>
                        </div>
                        <div class="quick-action-text">
                            <h4>View Students</h4>
                            <p>Browse all students</p>
                        </div>
                    </a>
                    <a href="index.php?search=" class="quick-action">
                        <div class="quick-action-icon orange">
                            <i class="fas fa-search"></i>
                        </div>
                        <div class="quick-action-text">
                            <h4>Search</h4>
                            <p>Find specific students</p>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Additional styles for dashboard */
.course-list {
    display: flex;
    flex-direction: column;
    gap: 16px;
}

.course-item {
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.course-info {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.course-name {
    font-weight: 600;
    color: var(--dark-color);
}

.course-count {
    font-size: 13px;
    color: var(--secondary-color);
}

.course-bar {
    height: 8px;
    background: var(--light-color);
    border-radius: 4px;
    overflow: hidden;
}

.course-progress {
    height: 100%;
    background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
    border-radius: 4px;
    transition: width 0.5s ease;
}

.quick-action {
    display: flex;
    align-items: center;
    gap: 15px;
    padding: 20px;
    background: var(--light-color);
    border-radius: var(--radius);
    text-decoration: none;
    transition: var(--transition);
    border: 1px solid var(--border-color);
}

.quick-action:hover {
    background: white;
    box-shadow: var(--shadow-md);
    transform: translateY(-2px);
}

.quick-action-icon {
    width: 50px;
    height: 50px;
    border-radius: var(--radius);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
}

.quick-action-icon.blue {
    background: linear-gradient(135deg, #3b82f6 0%, #1e40af 100%);
    color: white;
}

.quick-action-icon.green {
    background: linear-gradient(135deg, #10b981 0%, #059669 100%);
    color: white;
}

.quick-action-icon.orange {
    background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
    color: white;
}

.quick-action-text h4 {
    font-size: 15px;
    color: var(--dark-color);
    margin-bottom: 4px;
}

.quick-action-text p {
    font-size: 13px;
    color: var(--secondary-color);
    margin: 0;
}
</style>

</body>
</html>
