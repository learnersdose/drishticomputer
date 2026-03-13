<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "dcti_db";

// First connect without database to create it if needed
$conn = mysqli_connect($host, $user, $pass);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Create database if not exists
mysqli_query($conn, "CREATE DATABASE IF NOT EXISTS $db");

// Select the database
mysqli_select_db($conn, $db);

// Create users table
$sql = "CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'superadmin') DEFAULT 'admin',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
mysqli_query($conn, $sql);

// Create students table
$sql = "CREATE TABLE IF NOT EXISTS students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    enrollment_no VARCHAR(50),
    name VARCHAR(100) NOT NULL,
    father_name VARCHAR(100),
    mother_name VARCHAR(100),
    dob DATE,
    gender VARCHAR(20),
    course VARCHAR(100) NOT NULL,
    batch_time VARCHAR(50),
    mobile VARCHAR(15),
    address TEXT,
    admission_date DATE,
    fees DECIMAL(10,2),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    admitted_by VARCHAR(50)
)";
mysqli_query($conn, $sql);

// Add new columns if they don't exist (for existing databases)
$check_col = mysqli_query($conn, "SHOW COLUMNS FROM students LIKE 'enrollment_no'");
if (mysqli_num_rows($check_col) == 0) {
    mysqli_query($conn, "ALTER TABLE students ADD enrollment_no VARCHAR(50) AFTER id");
}
$check_col = mysqli_query($conn, "SHOW COLUMNS FROM students LIKE 'mother_name'");
if (mysqli_num_rows($check_col) == 0) {
    mysqli_query($conn, "ALTER TABLE students ADD mother_name VARCHAR(100) AFTER father_name");
}
$check_col = mysqli_query($conn, "SHOW COLUMNS FROM students LIKE 'dob'");
if (mysqli_num_rows($check_col) == 0) {
    mysqli_query($conn, "ALTER TABLE students ADD dob DATE AFTER mother_name");
}
$check_col = mysqli_query($conn, "SHOW COLUMNS FROM students LIKE 'gender'");
if (mysqli_num_rows($check_col) == 0) {
    mysqli_query($conn, "ALTER TABLE students ADD gender VARCHAR(20) AFTER dob");
}
$check_col = mysqli_query($conn, "SHOW COLUMNS FROM students LIKE 'batch_time'");
if (mysqli_num_rows($check_col) == 0) {
    mysqli_query($conn, "ALTER TABLE students ADD batch_time VARCHAR(50) AFTER course");
}

// Add franchise_id column for data isolation
$check_col = mysqli_query($conn, "SHOW COLUMNS FROM students LIKE 'franchise_id'");
if (mysqli_num_rows($check_col) == 0) {
    mysqli_query($conn, "ALTER TABLE students ADD franchise_id INT DEFAULT 1 AFTER admitted_by");
}

// Create payments table
$sql = "CREATE TABLE IF NOT EXISTS payments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    student_name VARCHAR(100),
    amount DECIMAL(10,2) NOT NULL,
    payment_date DATE NOT NULL,
    payment_mode VARCHAR(50),
    remark TEXT,
    received_by VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
mysqli_query($conn, $sql);

// Create expenses table
$sql = "CREATE TABLE IF NOT EXISTS expenses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    expense_type VARCHAR(100) NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    expense_date DATE NOT NULL,
    description TEXT,
    paid_by VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
mysqli_query($conn, $sql);

// Create contact_messages table
$sql = "CREATE TABLE IF NOT EXISTS contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status ENUM('unread', 'read') DEFAULT 'unread'
)";
mysqli_query($conn, $sql);

// Insert default admin user if not exists (using hashed password)
$check_admin = mysqli_query($conn, "SELECT id FROM users WHERE username='admin'");
if (mysqli_num_rows($check_admin) == 0) {
    $hashed_password = password_hash('admin123', PASSWORD_DEFAULT);
    mysqli_query($conn, "INSERT INTO users (username, password, role) VALUES ('admin', '$hashed_password', 'superadmin')");
    
    $staff_password = password_hash('staff123', PASSWORD_DEFAULT);
    mysqli_query($conn, "INSERT INTO users (username, password, role) VALUES ('staff', '$staff_password', 'admin')");
}
?>
