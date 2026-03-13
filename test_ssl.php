<?php
/**
 * Test Gmail SMTP with SSL (port 465)
 */

$host = 'ssl://smtp.gmail.com';
$port = 465;
$username = 'drishticti@gmail.com';
$password = 'vxoplhznbefvcplx';

echo "Testing SSL connection to Gmail on port 465...\n";

$socket = @fsockopen($host, $port, $errno, $errstr, 30);

if (!$socket) {
    echo "ERROR: $errstr ($errno)\n";
    exit;
}

echo "Connected via SSL!\n";

// Read greeting
$response = fgets($socket, 515);
echo "Greeting: $response\n";

// EHLO
fputs($socket, "EHLO localhost\r\n");
$response = fgets($socket, 515);
echo "EHLO: $response\n";

// Read rest
while ($line = fgets($socket, 515)) {
    echo "EHLO: $line";
    if (substr($line, 3, 1) == ' ') break;
}

// AUTH LOGIN
fputs($socket, "AUTH LOGIN\r\n");
$response = fgets($socket, 515);
echo "AUTH: $response\n";

fputs($socket, base64_encode($username) . "\r\n");
$response = fgets($socket, 515);
echo "User: $response\n";

fputs($socket, base64_encode($password) . "\r\n");
$response = fgets($socket, 515);
echo "Pass: $response\n";

if (substr($response, 0, 3) == '235') {
    echo "SUCCESS: Authenticated!\n";
    
    // Send test email
    fputs($socket, "MAIL FROM:<$username>\r\n");
    echo "MAIL: " . fgets($socket, 515);
    
    fputs($socket, "RCPT TO:<drishticti@gmail.com>\r\n");
    echo "RCPT: " . fgets($socket, 515);
    
    fputs($socket, "DATA\r\n");
    echo "DATA: " . fgets($socket, 515);
    
    $msg = "From: Test <$username>\r\n";
    $msg .= "To: drishticti@gmail.com\r\n";
    $msg .= "Subject: Test Email from DCTI\r\n";
    $msg .= "MIME-Version: 1.0\r\n";
    $msg .= "Content-Type: text/html; charset=UTF-8\r\n";
    $msg .= "\r\n";
    $msg .= "<h1>Test Email</h1><p>This is a test from DCTI website.</p>\r\n.\r\n";
    
    fputs($socket, $msg);
    echo "SEND: " . fgets($socket, 515);
    
} else {
    echo "FAILED: $response\n";
}

fputs($socket, "QUIT\r\n");
fclose($socket);

echo "\nDone.\n";
?>
