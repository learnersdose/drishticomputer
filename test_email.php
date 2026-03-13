<?php
// Test email sending script
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h2>Email Test Script</h2>";

require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/Exception.php';

$mail = new PHPMailer\PHPMailer\PHPMailer(true);

try {
    // SMTP settings
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'drishticti@gmail.com';
    $mail->Password = 'qhkcbxnzujstazco';
    $mail->SMTPSecure = PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = 587;
    $mail->SMTPDebug = 2;
    
    // Recipients
    $mail->setFrom('drishticti@gmail.com', 'DCTI Test');
    $mail->addAddress('drishticti@gmail.com');
    
    // Content
    $mail->isHTML(true);
    $mail->Subject = 'Test Email from DCTI';
    $mail->Body = '<h1>Test Email</h1><p>This is a test email from DCTI website.</p>';
    $mail->AltBody = 'Test Email - This is a test email from DCTI website.';
    
    echo "<p>Attempting to send email...</p>";
    
    if($mail->send()) {
        echo "<p style='color: green;'>Email sent successfully!</p>";
    } else {
        echo "<p style='color: red;'>Email failed: " . $mail->ErrorInfo . "</p>";
    }
    
} catch (Exception $e) {
    echo "<p style='color: red;'>Error: " . $e->getMessage() . "</p>";
}
?>
