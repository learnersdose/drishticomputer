<?php
/**
 * Test Contact Form Submission - sends actual email
 */
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'contact.php';

echo "=== Testing Contact Form Email ===\n\n";

// Simulate form submission
$_SERVER["REQUEST_METHOD"] = "POST";
$_POST = [
    'name' => 'Test User',
    'email' => 'testuser@gmail.com',
    'phone' => '9876543210',
    'message' => 'This is a test message from the automated test.'
];

// Call the email function directly
$to = 'drishticti@gmail.com';
$subject = 'New Contact Message from DCTI Website - Test User';
$body = "
<html>
<body style='font-family: Arial, sans-serif;'>
    <h2 style='color: #4f46e5;'>New Contact Message from DCTI Website</h2>
    <table style='border-collapse: collapse; width: 100%; max-width: 500px;'>
        <tr><td style='padding: 10px; border: 1px solid #ddd;'><strong>Name:</strong></td>
        <td style='padding: 10px; border: 1px solid #ddd;'>Test User</td></tr>
        <tr><td style='padding: 10px; border: 1px solid #ddd;'><strong>Email:</strong></td>
        <td style='padding: 10px; border: 1px solid #ddd;'>testuser@gmail.com</td></tr>
        <tr><td style='padding: 10px; border: 1px solid #ddd;'><strong>Phone:</strong></td>
        <td style='padding: 10px; border: 1px solid #ddd;'>9876543210</td></tr>
        <tr><td style='padding: 10px; border: 1px solid #ddd;'><strong>Message:</strong></td>
        <td style='padding: 10px; border: 1px solid #ddd;'>This is a test message from the automated test.</td></tr>
    </table>
</body>
</html>
";

$result = sendEmailGmailSSL($to, $subject, $body, 'drishticti@gmail.com', 'DCTI Website');

if ($result['success']) {
    echo "✅ SUCCESS: Email sent to drishticti@gmail.com!\n";
    echo "Please check your Gmail inbox (and spam folder).\n";
} else {
    echo "❌ FAILED: " . $result['error'] . "\n";
}

echo "\n=== Test Complete ===\n";
?>
