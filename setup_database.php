<?php
// Database Setup Script for Student Management System
// Run this file once to create the database and table

$servername = "localhost";
$username = "root";
$password = "";

// Create connection
$conn = new mysqli($servername, $username, $password);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Create database
$sql = "CREATE DATABASE IF NOT EXISTS student_db";
if ($conn->query($sql) === TRUE) {
    echo "Database 'student_db' created successfully or already exists.<br>";
} else {
    echo "Error creating database: " . $conn->error . "<br>";
}

// Select the database
$conn->select_db("student_db");

// Create students table
$sql = "CREATE TABLE IF NOT EXISTS students (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE,
    age INT(3) NOT NULL,
    course VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    address TEXT,
    enrollment_date DATE DEFAULT CURRENT_DATE,
    status ENUM('Active', 'Inactive', 'Graduated') DEFAULT 'Active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
)";

if ($conn->query($sql) === TRUE) {
    echo "Table 'students' created successfully or already exists.<br>";
} else {
    echo "Error creating table: " . $conn->error . "<br>";
}

// Insert sample data
$sample_students = [
    ["John Doe", "john@example.com", 20, "Computer Science", "+1234567890", "123 Main St"],
    ["Jane Smith", "jane@example.com", 22, "Mathematics", "+1234567891", "456 Oak Ave"],
    ["Mike Johnson", "mike@example.com", 21, "Physics", "+1234567892", "789 Pine Rd"],
    ["Sarah Williams", "sarah@example.com", 19, "Biology", "+1234567893", "321 Elm St"],
    ["David Brown", "david@example.com", 23, "Chemistry", "+1234567894", "654 Maple Dr"]
];

foreach ($sample_students as $student) {
    // Check if student already exists
    $check = $conn->prepare("SELECT id FROM students WHERE email = ?");
    $check->bind_param("s", $student[1]);
    $check->execute();
    $result = $check->get_result();
    
    if ($result->num_rows == 0) {
        $stmt = $conn->prepare("INSERT INTO students (name, email, age, course, phone, address) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssisss", $student[0], $student[1], $student[2], $student[3], $student[4], $student[5]);
        $stmt->execute();
        echo "Sample student '{$student[0]}' added.<br>";
    }
    $check->close();
}

echo "<br><strong>Setup complete!</strong><br>";
echo "<a href='index.php'>Go to Student Management System</a>";

$conn->close();
?>
