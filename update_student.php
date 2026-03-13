<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit();
}

include 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = intval($_POST['id']);
    $name = $_POST['name'];
    $father_name = $_POST['father_name'];
    $course = $_POST['course'];
    $mobile = $_POST['mobile'];
    $address = $_POST['address'];
    $admission_date = $_POST['admission_date'];
    $fees = $_POST['fees'];
    
    $stmt = mysqli_prepare($conn, "UPDATE students SET name=?, father_name=?, course=?, mobile=?, address=?, admission_date=?, fees=? WHERE id=?");
    mysqli_stmt_bind_param($stmt, "ssssssdi", $name, $father_name, $course, $mobile, $address, $admission_date, $fees, $id);
    
    if (mysqli_stmt_execute($stmt)) {
        header('Location: students.php?success=1');
    } else {
        header('Location: students.php?error=1');
    }
    exit();
} else {
    header('Location: students.php');
    exit();
}
?>
