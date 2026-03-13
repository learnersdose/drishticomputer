<?php
/**
 * Test - Direct Email Function Call
 */

function sendEmailGmailSSL($to, $subject, $body, $fromEmail, $fromName) {
    $host = 'ssl://smtp.gmail.com';
    $port = 465;
    $username = 'drishticti@gmail.com';
    $password = 'vxoplhznbefvcplx'; // App Password
    
    $socket = @fsockopen($host, $port, $errno, $errstr, 30);
    
    if (!$socket) {
        return ['success' => false, 'error' => "Connection failed: $errstr ($errno)"];
    }
    
    // Read greeting
    $response = fgets($socket, 515);
    
    // EHLO
    fputs($socket, "EHLO localhost\r\n");
    while ($line = fgets($socket, 515)) {
        if (substr($line, 3, 1) == ' ') break;
    }
    
    // AUTH LOGIN
    fputs($socket, "AUTH LOGIN\r\n");
    fgets($socket, 515);
    
    fputs($socket, base64_encode($username) . "\r\n");
    fgets($socket, 515);
    
    fputs($socket, base64_encode($password) . "\r\n");
    $response = fgets($socket, 515);
    
    if (substr($response, 0, 3) != '235') {
        fclose($socket);
        return ['success' => false, 'error' => 'Authentication failed'];
    }
    
    // MAIL FROM
    fputs($socket, "MAIL FROM:<$fromEmail>\r\n");
    fgets($socket, 515);
    
    // RCPT TO
    fputs($socket, "RCPT TO:<$to>\r\n");
    fgets($socket, 515);
    
    // DATA
    fputs($socket, "DATA\r\n");
    fgets($socket, 515);
    
    $emailContent = "From: $fromName <$fromEmail>\r\n";
    $emailContent .= "To: $to\r\n";
    $emailContent .= "Subject: $subject\r\n";
    $emailContent .= "MIME-Version: 1.0\r\n";
    $emailContent .= "Content-Type: text/html; charset=UTF-8\r\n";
    $emailContent .= "\r\n";
    $emailContent .= $body;
    $emailContent .= "\r\n.\r\n";
    
    fputs($socket, $emailContent);
    $response = fgets($socket, 515);
    
    fputs($socket, "QUIT\r\n");
    fclose($socket);
    
    return (substr($response, 0, 3) == '250') 
        ? ['success' => true] 
        : ['success' => false, 'error' => 'Send failed: ' . $response];
}

// Test
echo "=== Sending Test Email ===\n\n";

$to = 'drishticti@gmail.com';
$subject = 'Test Email from DCTI Website';
$body = "<h1>Test Email</h1><p>This is a test from the DCTI contact form system.</p>";

$result = sendEmailGmailSSL($to, $subject, $body, 'drishticti@gmail.com', 'DCTI Website');

if ($result['success']) {
    echo "✅ SUCCESS! Email sent to $to\n";
    echo "Please check your Gmail inbox (and spam folder).\n";
} else {
    echo "❌ FAILED: " . $result['error'] . "\n";
}

echo "\n=== Test Complete ===\n";
?>
