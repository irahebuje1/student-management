<?php
include 'db.php';

// Check if ID is provided
if (!isset($_GET['id']) || empty($_GET['id'])) {
    setFlash("Invalid student ID", "danger");
    redirect("index.php");
}

$id = intval($_GET['id']);

// Fetch student data for confirmation
$stmt = $conn->prepare("SELECT * FROM students WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    setFlash("Student not found", "danger");
    redirect("index.php");
}

$student = $result->fetch_assoc();
$stmt->close();

// Process deletion
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['confirm_delete'])) {
    $stmt = $conn->prepare("DELETE FROM students WHERE id = ?");
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        setFlash("Student '{$student['name']}' deleted successfully!", "success");
        redirect("index.php");
    } else {
        setFlash("Error deleting student: " . $conn->error, "danger");
        redirect("index.php");
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Student - Student Management System</title>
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
                <h1><i class="fas fa-user-times"></i> Delete Student</h1>
                <p>Confirm student deletion</p>
            </div>
            <div class="header-right">
                <a href="index.php" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back to List
                </a>
            </div>
        </div>

        <!-- Confirmation Card -->
        <div class="card delete-confirmation">
            <div class="card-header danger">
                <h3><i class="fas fa-exclamation-triangle"></i> Confirm Deletion</h3>
            </div>
            <div class="card-body">
                <div class="delete-warning">
                    <div class="warning-icon">
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>
                    <h3>Are you sure you want to delete this student?</h3>
                    <p>This action cannot be undone. All data associated with this student will be permanently removed.</p>
                </div>

                <div class="student-details">
                    <h4><i class="fas fa-user"></i> Student Information</h4>
                    <div class="details-grid">
                        <div class="detail-item">
                            <label>ID:</label>
                            <span><?php echo escape($student['id']); ?></span>
                        </div>
                        <div class="detail-item">
                            <label>Name:</label>
                            <span><?php echo escape($student['name']); ?></span>
                        </div>
                        <div class="detail-item">
                            <label>Email:</label>
                            <span><?php echo escape($student['email']); ?></span>
                        </div>
                        <div class="detail-item">
                            <label>Age:</label>
                            <span><?php echo escape($student['age']); ?></span>
                        </div>
                        <div class="detail-item">
                            <label>Course:</label>
                            <span><?php echo escape($student['course']); ?></span>
                        </div>
                        <div class="detail-item">
                            <label>Status:</label>
                            <span class="badge badge-<?php echo strtolower($student['status']); ?>">
                                <?php echo escape($student['status']); ?>
                            </span>
                        </div>
                    </div>
                </div>

                <div class="delete-actions">
                    <form method="POST" action="delete.php?id=<?php echo $id; ?>">
                        <button type="submit" name="confirm_delete" class="btn btn-danger">
                            <i class="fas fa-trash"></i> Yes, Delete Student
                        </button>
                        <a href="index.php" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Cancel
                        </a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
