<?php
$conn = mysqli_connect("localhost", "root", "", "dcti_db");
$result = mysqli_query($conn, "SELECT * FROM contact_messages ORDER BY id DESC LIMIT 5");
echo "=== Recent Messages ===\n";
while ($row = mysqli_fetch_assoc($result)) {
    echo "ID: " . $row['id'] . " | Name: " . $row['name'] . " | Email: " . $row['email'] . " | Sent: " . ($row['email_sent'] ? 'YES' : 'NO') . " | Date: " . $row['created_at'] . "\n";
}
?>
