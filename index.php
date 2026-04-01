<?php
include 'db.php';

// Get search parameter
$search = isset($_GET['search']) ? $_GET['search'] : '';

// Build query
if ($search) {
    $stmt = $conn->prepare("SELECT * FROM students WHERE name LIKE ? OR email LIKE ? OR course LIKE ? ORDER BY id DESC");
    $searchTerm = "%$search%";
    $stmt->bind_param("sss", $searchTerm, $searchTerm, $searchTerm);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $result = $conn->query("SELECT * FROM students ORDER BY id DESC");
}

// Get total students
$totalResult = $conn->query("SELECT COUNT(*) AS total FROM students");
$totalData = $totalResult->fetch_assoc();
$totalStudents = $totalData['total'];

// Get active students
$activeResult = $conn->query("SELECT COUNT(*) AS total FROM students WHERE status = 'Active'");
$activeData = $activeResult->fetch_assoc();
$activeStudents = $activeData['total'];

// Get flash message
$flash = getFlash();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Management System</title>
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
            <a href="home.php" class="nav-link">
                <i class="fas fa-home"></i>
                <span>Dashboard</span>
            </a>
            <a href="index.php" class="nav-link active">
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
                <h1><i class="fas fa-users"></i> Students</h1>
                <p>Manage all students in the system</p>
            </div>
            <div class="header-right">
                <a href="add.php" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Add New Student
                </a>
            </div>
        </div>

        <!-- Flash Message -->
        <?php if ($flash): ?>
            <div class="alert alert-<?php echo $flash['type']; ?>">
                <i class="fas fa-<?php echo $flash['type'] == 'success' ? 'check-circle' : 'exclamation-circle'; ?>"></i>
                <?php echo escape($flash['message']); ?>
                <button class="alert-close" onclick="this.parentElement.remove()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        <?php endif; ?>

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
                <div class="stat-icon orange">
                    <i class="fas fa-book"></i>
                </div>
                <div class="stat-info">
                    <h3><?php echo $result->num_rows; ?></h3>
                    <p>Showing</p>
                </div>
            </div>
        </div>

        <!-- Search and Filter -->
        <div class="card">
            <div class="card-header">
                <h3><i class="fas fa-list"></i> Student List</h3>
                <form method="GET" action="index.php" class="search-form">
                    <div class="search-box">
                        <i class="fas fa-search"></i>
                        <input type="text" name="search" placeholder="Search students..." value="<?php echo escape($search); ?>">
                        <?php if ($search): ?>
                            <a href="index.php" class="clear-search">
                                <i class="fas fa-times"></i>
                            </a>
                        <?php endif; ?>
                    </div>
                    <button type="submit" class="btn btn-secondary">
                        <i class="fas fa-search"></i> Search
                    </button>
                </form>
            </div>
            <div class="card-body">
                <?php if ($result->num_rows > 0): ?>
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th><i class="fas fa-hashtag"></i> ID</th>
                                    <th><i class="fas fa-user"></i> Name</th>
                                    <th><i class="fas fa-envelope"></i> Email</th>
                                    <th><i class="fas fa-birthday-cake"></i> Age</th>
                                    <th><i class="fas fa-book"></i> Course</th>
                                    <th><i class="fas fa-phone"></i> Phone</th>
                                    <th><i class="fas fa-toggle-on"></i> Status</th>
                                    <th><i class="fas fa-cogs"></i> Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while($row = $result->fetch_assoc()): ?>
                                    <tr>
                                        <td><?php echo escape($row['id']); ?></td>
                                        <td>
                                            <div class="student-name">
                                                <div class="avatar">
                                                    <?php echo strtoupper(substr($row['name'], 0, 1)); ?>
                                                </div>
                                                <?php echo escape($row['name']); ?>
                                            </div>
                                        </td>
                                        <td><?php echo escape($row['email']); ?></td>
                                        <td><?php echo escape($row['age']); ?></td>
                                        <td>
                                            <span class="badge badge-course">
                                                <?php echo escape($row['course']); ?>
                                            </span>
                                        </td>
                                        <td><?php echo escape($row['phone']); ?></td>
                                        <td>
                                            <span class="badge badge-<?php echo strtolower($row['status']); ?>">
                                                <?php echo escape($row['status']); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <div class="action-buttons">
                                                <a href="edit.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-edit" title="Edit">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <a href="delete.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-delete" title="Delete" onclick="return confirm('Are you sure you want to delete this student?');">
                                                    <i class="fas fa-trash"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="empty-state">
                        <i class="fas fa-users-slash"></i>
                        <h3>No Students Found</h3>
                        <p><?php echo $search ? 'No students match your search criteria.' : 'There are no students in the system yet.'; ?></p>
                        <?php if (!$search): ?>
                            <a href="add.php" class="btn btn-primary">
                                <i class="fas fa-plus"></i> Add Your First Student
                            </a>
                        <?php else: ?>
                            <a href="index.php" class="btn btn-secondary">
                                <i class="fas fa-times"></i> Clear Search
                            </a>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script>
// Auto-hide alerts after 5 seconds
setTimeout(function() {
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(function(alert) {
        alert.style.opacity = '0';
        setTimeout(function() {
            alert.remove();
        }, 300);
    });
}, 5000);
</script>

</body>
</html>
