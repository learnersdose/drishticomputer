<?php
/**
 * Test SMTP Connection to Gmail
 */

function testGmailSMTP() {
    $host = 'smtp.gmail.com';
    $port = 587;
    $username = 'drishticti@gmail.com';
    $password = 'qhkcbxnzujstazco'; // App Password
    
    echo "Testing SMTP connection to Gmail...\n";
    echo "Host: $host\n";
    echo "Port: $port\n";
    echo "Username: $username\n\n";
    
    // Create socket connection
    $socket = @fsockopen('tls://' . $host, $port, $errno, $errstr, 30);
    
    if (!$socket) {
        echo "ERROR: Connection failed!\n";
        echo "Error number: $errno\n";
        echo "Error message: $errstr\n";
        return false;
    }
    
    echo "Connected successfully!\n\n";
    
    // Read greeting
    $response = fgets($socket, 515);
    echo "Greeting: $response\n";
    
    // EHLO
    fputs($socket, "EHLO " . gethostname() . "\r\n");
    $response = fgets($socket, 515);
    echo "EHLO Response: $response\n";
    
    // Read remaining EHLO responses
    while ($line = fgets($socket, 515)) {
        echo "EHLO: $line";
        if (substr($line, 3, 1) == ' ') break;
    }
    
    // STARTTLS
    fputs($socket, "STARTTLS\r\n");
    $response = fgets($socket, 515);
    echo "STARTTLS Response: $response\n";
    
    // Enable TLS
    if (!stream_socket_enable_crypto($socket, true, STREAM_CRYPTO_METHOD_TLS_CLIENT)) {
        echo "ERROR: Failed to enable TLS\n";
        fclose($socket);
        return false;
    }
    
    echo "TLS enabled successfully!\n\n";
    
    // EHLO again after TLS
    fputs($socket, "EHLO " . gethostname() . "\r\n");
    while ($line = fgets($socket, 515)) {
        echo "EHLO (after TLS): $line";
        if (substr($line, 3, 1) == ' ') break;
    }
    
    // AUTH LOGIN
    fputs($socket, "AUTH LOGIN\r\n");
    $response = fgets($socket, 515);
    echo "AUTH LOGIN Response: $response\n";
    
    // Username (base64 encoded)
    fputs($socket, base64_encode($username) . "\r\n");
    $response = fgets($socket, 515);
    echo "Username sent, Response: $response\n";
    
    // Password (base64 encoded)
    fputs($socket, base64_encode($password) . "\r\n");
    $response = fgets($socket, 515);
    echo "Password sent, Response: $response\n";
    
    if (substr($response, 0, 3) != '235') {
        echo "ERROR: Authentication failed!\n";
        fclose($socket);
        return false;
    }
    
    echo "\nAuthentication successful!\n";
    
    // QUIT
    fputs($socket, "QUIT\r\n");
    $response = fgets($socket, 515);
    echo "QUIT Response: $response\n";
    
    fclose($socket);
    
    echo "\n✓ All tests passed! SMTP is working correctly.\n";
    return true;
}

// Run test
testGmailSMTP();
?>
