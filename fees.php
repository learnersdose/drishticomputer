<?php
session_start();
include 'db.php';
if (!isset($_SESSION['user'])) header('Location: index.php');

if (isset($_POST['submit'])) {
    $student = $_POST['student'];
    $amount = $_POST['amount'];
    $admin = $_SESSION['user']['username'];
    mysqli_query($conn, "INSERT INTO fees (student_name, amount, received_by) VALUES ('$student', '$amount', '$admin')");
    $msg = "Fee recorded.";
}
?>
<!DOCTYPE html>
<html>
<head><title>Add Fees</title>
<style>
    body { font-family: 'Segoe UI', sans-serif; background: #f1f5f9; padding: 40px; }
    .form-box { background: #ffffff; padding: 25px; max-width: 420px; margin: auto; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
    input, button { width: 100%; padding: 12px; margin: 10px 0; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 14px; }
    button { background: #0ea5e9; color: white; font-weight: bold; border: none; cursor: pointer; }
    button:hover { background: #0284c7; }
    a { display: inline-block; margin-top: 10px; color: #6366f1; text-decoration: none; }
</style>
</head>
<body>
<div class="form-box">
<h2>Fee Entry</h2>
<?php if (isset($msg)) echo "<p style='color:green;'>$msg</p>"; ?>
<form method="POST">
    <input type="text" name="student" placeholder="Student Name" required>
    <input type="number" name="amount" placeholder="Amount Paid" required>
    <button type="submit" name="submit">Submit</button>
</form>
<a href="dashboard.php">⬅️ Back</a>
</div>
</body>
</html>