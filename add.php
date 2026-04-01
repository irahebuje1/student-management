<?php
include 'db.php';

// Process form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get form data
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $age = intval($_POST['age']);
    $course = trim($_POST['course']);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);
    $status = $_POST['status'];

    // Validate required fields
    $errors = [];
    if (empty($name)) {
        $errors[] = "Name is required";
    }
    if (empty($email)) {
        $errors[] = "Email is required";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format";
    }
    if ($age < 1 || $age > 150) {
        $errors[] = "Age must be between 1 and 150";
    }
    if (empty($course)) {
        $errors[] = "Course is required";
    }

    // Check if email already exists
    if (empty($errors)) {
        $check = $conn->prepare("SELECT id FROM students WHERE email = ?");
        $check->bind_param("s", $email);
        $check->execute();
        $result = $check->get_result();
        if ($result->num_rows > 0) {
            $errors[] = "Email already exists";
        }
        $check->close();
    }

    // If no errors, insert the student
    if (empty($errors)) {
        $stmt = $conn->prepare("INSERT INTO students (name, email, age, course, phone, address, status) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssissss", $name, $email, $age, $course, $phone, $address, $status);
        
        if ($stmt->execute()) {
            setFlash("Student added successfully!", "success");
            redirect("index.php");
        } else {
            $errors[] = "Error adding student: " . $conn->error;
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Student - Student Management System</title>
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
            <a href="index.php" class="nav-link">
                <i class="fas fa-users"></i>
                <span>Students</span>
            </a>
            <a href="add.php" class="nav-link active">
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
                <h1><i class="fas fa-user-plus"></i> Add New Student</h1>
                <p>Fill in the form below to add a new student</p>
            </div>
            <div class="header-right">
                <a href="index.php" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back to List
                </a>
            </div>
        </div>

        <!-- Error Messages -->
        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle"></i>
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?php echo escape($error); ?></li>
                    <?php endforeach; ?>
                </ul>
                <button class="alert-close" onclick="this.parentElement.remove()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        <?php endif; ?>

        <!-- Form Card -->
        <div class="card">
            <div class="card-header">
                <h3><i class="fas fa-edit"></i> Student Information</h3>
            </div>
            <div class="card-body">
                <form method="POST" action="add.php" class="student-form">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="name">
                                <i class="fas fa-user"></i> Full Name <span class="required">*</span>
                            </label>
                            <input type="text" id="name" name="name" placeholder="Enter full name" 
                                   value="<?php echo isset($_POST['name']) ? escape($_POST['name']) : ''; ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="email">
                                <i class="fas fa-envelope"></i> Email Address <span class="required">*</span>
                            </label>
                            <input type="email" id="email" name="email" placeholder="Enter email address" 
                                   value="<?php echo isset($_POST['email']) ? escape($_POST['email']) : ''; ?>" required>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="age">
                                <i class="fas fa-birthday-cake"></i> Age <span class="required">*</span>
                            </label>
                            <input type="number" id="age" name="age" placeholder="Enter age" min="1" max="150"
                                   value="<?php echo isset($_POST['age']) ? escape($_POST['age']) : ''; ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="course">
                                <i class="fas fa-book"></i> Course <span class="required">*</span>
                            </label>
                            <select id="course" name="course" required>
                                <option value="">Select a course</option>
                                <option value="Computer Science" <?php echo (isset($_POST['course']) && $_POST['course'] == 'Computer Science') ? 'selected' : ''; ?>>Computer Science</option>
                                <option value="Mathematics" <?php echo (isset($_POST['course']) && $_POST['course'] == 'Mathematics') ? 'selected' : ''; ?>>Mathematics</option>
                                <option value="Physics" <?php echo (isset($_POST['course']) && $_POST['course'] == 'Physics') ? 'selected' : ''; ?>>Physics</option>
                                <option value="Chemistry" <?php echo (isset($_POST['course']) && $_POST['course'] == 'Chemistry') ? 'selected' : ''; ?>>Chemistry</option>
                                <option value="Biology" <?php echo (isset($_POST['course']) && $_POST['course'] == 'Biology') ? 'selected' : ''; ?>>Biology</option>
                                <option value="Engineering" <?php echo (isset($_POST['course']) && $_POST['course'] == 'Engineering') ? 'selected' : ''; ?>>Engineering</option>
                                <option value="Medicine" <?php echo (isset($_POST['course']) && $_POST['course'] == 'Medicine') ? 'selected' : ''; ?>>Medicine</option>
                                <option value="Business" <?php echo (isset($_POST['course']) && $_POST['course'] == 'Business') ? 'selected' : ''; ?>>Business</option>
                                <option value="Arts" <?php echo (isset($_POST['course']) && $_POST['course'] == 'Arts') ? 'selected' : ''; ?>>Arts</option>
                                <option value="Other" <?php echo (isset($_POST['course']) && $_POST['course'] == 'Other') ? 'selected' : ''; ?>>Other</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="phone">
                                <i class="fas fa-phone"></i> Phone Number
                            </label>
                            <input type="tel" id="phone" name="phone" placeholder="Enter phone number" 
                                   value="<?php echo isset($_POST['phone']) ? escape($_POST['phone']) : ''; ?>">
                        </div>
                        <div class="form-group">
                            <label for="status">
                                <i class="fas fa-toggle-on"></i> Status
                            </label>
                            <select id="status" name="status">
                                <option value="Active" <?php echo (isset($_POST['status']) && $_POST['status'] == 'Active') ? 'selected' : ''; ?>>Active</option>
                                <option value="Inactive" <?php echo (isset($_POST['status']) && $_POST['status'] == 'Inactive') ? 'selected' : ''; ?>>Inactive</option>
                                <option value="Graduated" <?php echo (isset($_POST['status']) && $_POST['status'] == 'Graduated') ? 'selected' : ''; ?>>Graduated</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group full-width">
                        <label for="address">
                            <i class="fas fa-map-marker-alt"></i> Address
                        </label>
                        <textarea id="address" name="address" rows="3" placeholder="Enter address"><?php echo isset($_POST['address']) ? escape($_POST['address']) : ''; ?></textarea>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Save Student
                        </button>
                        <button type="reset" class="btn btn-secondary">
                            <i class="fas fa-undo"></i> Reset Form
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

</body>
</html>
