<?php
// Add photo column to students table
include 'db.php';

$sql = "ALTER TABLE students ADD COLUMN photo VARCHAR(255) DEFAULT ''";

if (mysqli_query($conn, $sql)) {
    echo "Photo column added successfully!";
} else {
    echo "Error: " . mysqli_error($conn);
}
?>
