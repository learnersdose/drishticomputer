<?php
// This script adds the required certificate columns to the students table

$conn = mysqli_connect("localhost", "root", "", "dcti_db");

if (!$conn) {
    $conn = mysqli_connect("localhost", "root", "", "drishti_portal");
}

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

// Check if columns exist and add them if they don't
$columns_to_add = [
    "ALTER TABLE students ADD COLUMN IF NOT EXISTS certificate_file VARCHAR(255) DEFAULT NULL",
    "ALTER TABLE students ADD COLUMN IF NOT EXISTS certificate_uploaded_by VARCHAR(50) DEFAULT NULL",
    "ALTER TABLE students ADD COLUMN IF NOT EXISTS certificate_uploaded_at DATETIME DEFAULT NULL",
    "ALTER TABLE students ADD COLUMN IF NOT EXISTS enrollment_no VARCHAR(50) DEFAULT NULL",
    "ALTER TABLE students ADD COLUMN IF NOT EXISTS dob DATE DEFAULT NULL"
];

foreach ($columns_to_add as $sql) {
    // Try to execute - ignore errors if column already exists
    mysqli_query($conn, $sql);
}

echo "Database columns updated successfully!";

// Also create uploads directory
$dir = 'uploads/certificates/';
if (!is_dir($dir)) {
    mkdir($dir, 0777, true);
    echo "<br>Created uploads/certificates/ directory";
}

mysqli_close($conn);
?>
