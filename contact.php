<?php
/**
 * Contact Form with Gmail SMTP - Using Port 465 (SSL)
 */
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database connection
$conn = mysqli_connect("localhost", "root", "", "dcti_db");

if (!$conn) {
    $conn = mysqli_connect("localhost", "root", "", "drishti_portal");
}

if (!$conn) {
    die("Database connection failed");
}

// Create contact_messages table if not exists
$createTable = "CREATE TABLE IF NOT EXISTS contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    message TEXT NOT NULL,
    email_sent TINYINT(1) DEFAULT 0,
    status ENUM('new', 'read', 'replied') DEFAULT 'new',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
mysqli_query($conn, $createTable);

/**
 * Send Email via Gmail using SSL on port 465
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

/**
 * Save message to database
 */
function saveMessageToDatabase($conn, $name, $email, $phone, $message, $emailSent = false) {
    // Escape values to prevent SQL injection
    $name = mysqli_real_escape_string($conn, $name);
    $email = mysqli_real_escape_string($conn, $email);
    $phone = mysqli_real_escape_string($conn, $phone);
    $message = mysqli_real_escape_string($conn, $message);
    
    $sql = "INSERT INTO contact_messages (name, email, phone, message, email_sent) VALUES ('$name', '$email', '$phone', '$message', $emailSent)";
    return mysqli_query($conn, $sql);
}

$success = false;
$error = '';
$emailError = '';

// Process contact form
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $message = trim($_POST['message'] ?? '');
    
    if (empty($name) || empty($email) || empty($message)) {
        $error = "Please fill in all required fields.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    } else {
        // Try to send email first using SSL
        $to = 'drishticti@gmail.com';
        $subject = 'New Contact Message from DCTI Website - ' . $name;
        
        $emailContent = "
            <html>
            <body style='font-family: Arial, sans-serif;'>
                <h2 style='color: #4f46e5;'>New Contact Message from DCTI Website</h2>
                <table style='border-collapse: collapse; width: 100%; max-width: 500px;'>
                    <tr><td style='padding: 10px; border: 1px solid #ddd;'><strong>Name:</strong></td>
                    <td style='padding: 10px; border: 1px solid #ddd;'>$name</td></tr>
                    <tr><td style='padding: 10px; border: 1px solid #ddd;'><strong>Email:</strong></td>
                    <td style='padding: 10px; border: 1px solid #ddd;'>$email</td></tr>
                    <tr><td style='padding: 10px; border: 1px solid #ddd;'><strong>Phone:</strong></td>
                    <td style='padding: 10px; border: 1px solid #ddd;'>" . ($phone ?: 'Not provided') . "</td></tr>
                    <tr><td style='padding: 10px; border: 1px solid #ddd;'><strong>Message:</strong></td>
                    <td style='padding: 10px; border: 1px solid #ddd;'>" . nl2br(htmlspecialchars($message)) . "</td></tr>
                </table>
            </body>
            </html>
        ";
        
        // Try SSL first (port 465)
        $emailResult = sendEmailGmailSSL($to, $subject, $emailContent, 'drishticti@gmail.com', 'DCTI Website');
        
        $emailSent = $emailResult['success'] ? 1 : 0;
        
        // Save to database with email status
        $saved = saveMessageToDatabase($conn, $name, $email, $phone, $message, $emailSent);
        
        if ($emailSent) {
            $success = true;
        } else {
            $emailError = "Note: " . $emailResult['error'] . ". Message has been saved. We will contact you soon.";
            $success = true;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - Drishti Computer Technology Institute</title>
      <!-- favicon -->
    <link rel="icon" href="includes/favicon.ico" type="image/x-icon">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .alert-error { background: #fee2e2; color: #dc2626; padding: 12px 16px; border-radius: 8px; margin-bottom: 20px; border-left: 4px solid #dc2626; }
        .alert-warning { background: #fef3c7; color: #d97706; padding: 12px 16px; border-radius: 8px; margin-bottom: 20px; border-left: 4px solid #d97706; }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="nav-container">
            <a href="index.php" class="logo">
                <div class="logo-icon">DCTI</div>
                Drishti Computer Technology Institute
            </a>
            <div class="menu-toggle" onclick="toggleMenu()">
                <span></span><span></span><span></span>
            </div>
            <ul class="nav-menu">
                <li><a href="index.php" class="nav-link">Home</a></li>
                <li><a href="about.php" class="nav-link">About</a></li>
                <li><a href="courses.php" class="nav-link">Courses</a></li>
                <li class="nav-dropdown">
                    <a href="#" class="nav-link">Student <i class="fas fa-chevron-down"></i></a>
                    <ul class="dropdown-menu">
                        <li><a href="verify_certificate.php" class="dropdown-link"><i class="fas fa-check-circle"></i> Certificate Verification</a></li>
                        <li><a href="student_download_certificate.php" class="dropdown-link"><i class="fas fa-download"></i> Download Certificate</a></li>
                    </ul>
                </li>
                <li><a href="contact.php" class="nav-link active">Contact</a></li>
                <li><a href="login.php" class="nav-link btn-login">Login</a></li>
            </ul>
        </div>
    </nav>

    <!-- Page Header -->
    <section class="hero" style="min-height: 40vh;">
        <div class="hero-content">
            <h1>Contact Us</h1>
            <p>We'd love to hear from you. Get in touch with us today.</p>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="container">
        <div class="contact-grid">
            <!-- Contact Information -->
            <div class="contact-info-card">
                <h3><i class="fas fa-info-circle"></i> Contact Information</h3>
                
                <div class="contact-item">
                    <div class="contact-icon"><i class="fas fa-map-marker-alt"></i></div>
                    <div class="contact-details">
                        <h4>Address</h4>
                        <p>Drishti Computer Technology Institute<br>Near Bus Stand, Main Road<br>[Your City], [Your State] - [PIN Code]</p>
                    </div>
                </div>

                <div class="contact-item">
                    <div class="contact-icon"><i class="fas fa-phone"></i></div>
                    <div class="contact-details">
                        <h4>Phone</h4>
                        <p>+91 9389945343<br>+91 9639836549</p>
                    </div>
                </div>

                <div class="contact-item">
                    <div class="contact-icon"><i class="fas fa-envelope"></i></div>
                    <div class="contact-details">
                        <h4>Email</h4>
                        <p>drishticti@gmail.com<br>ajaysikarwar010@gmail.com</p>
                    </div>
                </div>

                <div class="contact-item">
                    <div class="contact-icon"><i class="fas fa-clock"></i></div>
                    <div class="contact-details">
                        <h4>Office Hours</h4>
                        <p>Monday - Saturday: 8:00 AM - 6:00 PM<br>Sunday: Closed</p>
                    </div>
                </div>

                <div class="contact-item">
                    <div class="contact-icon"><i class="fas fa-share-alt"></i></div>
                    <div class="contact-details">
                        <h4>Follow Us</h4>
                        <p>
                            <a href="#"><i class="fab fa-facebook fa-lg"></i></a>
                            <a href="https://www.instagram.com/drishticti/" style="margin-left:10px;"><i class="fab fa-instagram fa-lg"></i></a>
                            <a href="https://www.youtube.com/@Drishticti" style="margin-left:10px;"><i class="fab fa-youtube fa-lg"></i></a>
                            <a href="#" style="margin-left:10px;"><i class="fab fa-whatsapp fa-lg"></i></a>
                        </p>
                    </div>
                </div>
            </div>

            <!-- Contact Form -->
            <div class="contact-form">
                <h3><i class="fas fa-envelope-open-text"></i> Send us a Message</h3>

                <?php if ($success): ?>
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle"></i> Thank you! Your message has been received. We will get back to you soon.
                    </div>
                    <?php if ($emailError): ?>
                        <div class="alert alert-warning">
                            <i class="fas fa-info-circle"></i> <?php echo htmlspecialchars($emailError); ?>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>

                <?php if ($error): ?>
                    <div class="alert alert-error">
                        <i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($error); ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="">
                    <div class="form-group">
                        <label class="form-label">Full Name *</label>
                        <input type="text" name="name" class="form-control" placeholder="Enter your full name" required value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Email Address *</label>
                        <input type="email" name="email" class="form-control" placeholder="Enter your email address" required value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Phone Number</label>
                        <input type="tel" name="phone" class="form-control" placeholder="Enter your phone number" value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Message *</label>
                        <textarea name="message" class="form-control" rows="5" placeholder="How can we help you?" required><?php echo htmlspecialchars($_POST['message'] ?? ''); ?></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary" style="width: 100%;">
                        <i class="fas fa-paper-plane"></i> Send Message
                    </button>
                </form>
            </div>
        </div>

        <!-- Map Section -->
        <div class="about-section" style="margin-top: 2rem;">
            <h2>Find Us on Map</h2>
         
                    
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2963.4578589652842!2d77.77908037451354!3d27.13735525040236!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x39738f93d97bbe69%3A0xcae1ad190301fbdc!2sDrishti%20Computer%20Technology%20Institute!5e1!3m2!1sen!2sin!4v1771770982277!5m2!1sen!2sin" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-content">
            <div class="footer-section">
                <h3>About DCTI</h3>
                <p>Drishti Computer Technology Institute is dedicated to providing quality computer education.</p>
            </div>
            <div class="footer-section">
                <h3>Quick Links</h3>
                <a href="index.php">Home</a>
                <a href="about.php">About Us</a>
                <a href="courses.php">Courses</a>
                <a href="contact.php">Contact</a>
            </div>
            <div class="footer-section">
                <h3>Contact Us</h3>
                <p><i class="fas fa-map-marker-alt"></i> Drishti Computer Technology Institute</p>
                <p><i class="fas fa-phone"></i> +91 9389945343</p>
                <p><i class="fas fa-envelope"></i> drishticti@gmail.com</p>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2024 Drishti Computer Technology Institute. All Rights Reserved.</p>
        </div>
    </footer>

    <script src="js/main.js"></script>
    <script>
        function toggleMenu() {
            document.querySelector('.nav-menu').classList.toggle('active');
        }
    </script>
</body>
</html>
