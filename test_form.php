<?php
/**
 * Test Form Submission Script
 */

echo "=== Testing Contact Form Database ===\n\n";

// Database connection
$conn = mysqli_connect("localhost", "root", "", "drishti_portal");

if (!$conn) {
    echo "Trying alternative database...\n";
    $conn = mysqli_connect("localhost", "root", "", "dcti_db");
}

if (!$conn) {
    echo "ERROR: Cannot connect to database\n";
    exit;
}

echo "Connected to database successfully!\n\n";

// Create table if not exists
$sql = "CREATE TABLE IF NOT EXISTS contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    message TEXT NOT NULL,
    status ENUM('new', 'read', 'replied') DEFAULT 'new',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if (mysqli_query($conn, $sql)) {
    echo "Table created/verified successfully!\n\n";
} else {
    echo "Table error: " . mysqli_error($conn) . "\n\n";
}

// Insert test message
$name = "Test User";
$email = "test@example.com";
$phone = "1234567890";
$message = "This is a test message from the automated test.";

$stmt = $conn->prepare("INSERT INTO contact_messages (name, email, phone, message, created_at) VALUES (?, ?, ?, ?, NOW())");
$stmt->bind_param("ssss", $name, $email, $phone, $message);

if ($stmt->execute()) {
    echo "✅ Test message saved successfully!\n";
    echo "Insert ID: " . $stmt->insert_id . "\n\n";
} else {
    echo "❌ Error saving message: " . $stmt->error . "\n\n";
}

// Display all messages
$result = mysqli_query($conn, "SELECT * FROM contact_messages ORDER BY id DESC LIMIT 5");
echo "=== Recent Messages ===\n";
while ($row = mysqli_fetch_assoc($result)) {
    echo "ID: " . $row['id'] . " | " . $row['name'] . " | " . $row['email'] . " | " . $row['created_at'] . "\n";
}

mysqli_close($conn);
echo "\n=== Test Complete ===\n";
?>
