<?php
include 'db.php';

$pass = password_hash("admin123", PASSWORD_DEFAULT);

mysqli_query($conn, "INSERT INTO users (username,password,role)
VALUES('admin','$pass','superadmin')");

echo "Admin created";
?>