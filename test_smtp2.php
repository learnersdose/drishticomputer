<?php
/**
 * Simple SMTP Test
 */

$host = 'smtp.gmail.com';
$port = 587;
$username = 'drishticti@gmail.com';
$password = 'qhkcbxnzujstazco';

echo "Testing SMTP connection...\n";

$socket = @fsockopen('tls://' . $host, $port, $errno, $errstr, 30);

if (!$socket) {
    echo "ERROR: $errstr ($errno)\n";
    exit;
}

echo "Connected!\n";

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

// STARTTLS
fputs($socket, "STARTTLS\r\n");
$response = fgets($socket, 515);
echo "STARTTLS: $response\n";

// Enable crypto
if (!stream_socket_enable_crypto($socket, true, STREAM_CRYPTO_METHOD_TLS_CLIENT)) {
    echo "TLS FAILED\n";
    fclose($socket);
    exit;
}

echo "TLS OK\n";

// EHLO again
fputs($socket, "EHLO localhost\r\n");
while ($line = fgets($socket, 515)) {
    echo "EHLO: $line";
    if (substr($line, 3, 1) == ' ') break;
}

// AUTH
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
} else {
    echo "FAILED: $response\n";
}

fclose($socket);
?>
