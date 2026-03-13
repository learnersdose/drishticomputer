<?php
include 'db.php';

if (!isset($_GET['id'])) {
    die('Student ID not provided.');
}

$student_id = intval($_GET['id']);

// Get student certificate
$result = mysqli_query($conn, "SELECT * FROM students WHERE id = $student_id");
$student = mysqli_fetch_assoc($result);

if (!$student) {
    die('Student not found.');
}

if (empty($student['certificate_file']) || !file_exists($student['certificate_file'])) {
    die('Certificate not found. Please contact the institute.');
}

// Get file extension
$file_ext = pathinfo($student['certificate_file'], PATHINFO_EXTENSION);

// Set headers for download
header('Content-Description: File Transfer');
header('Content-Type: application/octet-stream');
header('Content-Disposition: attachment; filename="'.$student['name'].'_certificate.'.$file_ext.'"');
header('Expires: 0');
header('Cache-Control: must-revalidate');
header('Pragma: public');
header('Content-Length: ' . filesize($student['certificate_file']));

readfile($student['certificate_file']);
exit;
