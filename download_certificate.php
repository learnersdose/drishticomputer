<?php
session_start();
include 'db.php';

$message = '';
$message_type = '';
$student = null;

// Check if enrollment and dob are passed via URL
$enrollment_from_url = isset($_GET['enrollment']) ? trim($_GET['enrollment']) : '';
$dob_from_url = isset($_GET['dob']) ? trim($_GET['dob']) : '';

// Process verification form
if ($_SERVER['REQUEST_METHOD'] == 'POST' || ($enrollment_from_url && $dob_from_url)) {
    $enrollment_no = $enrollment_from_url ?: trim($_POST['enrollment_no'] ?? '');
    $dob = $dob_from_url ?: trim($_POST['dob'] ?? '');
    
    if (empty($enrollment_no) || empty($dob)) {
        $message = 'Please enter both enrollment number and date of birth.';
        $message_type = 'error';
    } else {
        // Search student by enrollment number and DOB
        $enrollment_no_esc = mysqli_real_escape_string($conn, $enrollment_no);
        $dob_esc = mysqli_real_escape_string($conn, $dob);
        $result = mysqli_query($conn, "SELECT * FROM students WHERE enrollment_no = '$enrollment_no_esc' AND dob = '$dob_esc'");
        
        if (mysqli_num_rows($result) > 0) {
            $student = mysqli_fetch_assoc($result);
            $message = 'Student found! You can now download the certificate.';
            $message_type = 'success';
        } else {
            $message = 'No student found with this enrollment number and date of birth.';
            $message_type = 'error';
        }
    }
}

// Generate certificate if download is clicked
if (isset($_GET['download']) && isset($_GET['enrollment']) && isset($_GET['dob'])) {
    $enrollment = $_GET['enrollment'];
    $dob = $_GET['dob'];
    
    $enrollment_esc = mysqli_real_escape_string($conn, $enrollment);
    $dob_esc = mysqli_real_escape_string($conn, $dob);
    $result = mysqli_query($conn, "SELECT * FROM students WHERE enrollment_no = '$enrollment_esc' AND dob = '$dob_esc'");
    
    if (mysqli_num_rows($result) > 0) {
        $student = mysqli_fetch_assoc($result);
        
        // Generate HTML certificate
        $html = '<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Certificate - ' . htmlspecialchars($student['name']) . '</title>
    <style>
        @page { size: A4 landscape; margin: 0; }
        body { 
            margin: 0; 
            padding: 0; 
            font-family: "Times New Roman", serif;
        }
        .certificate {
            width: 1000px;
            height: 700px;
            background: white;
            border: 10px solid #1e3a8a;
            margin: 0 auto;
            position: relative;
            box-sizing: border-box;
        }
        .inner-border {
            border: 3px solid #d4af37;
            height: 100%;
            padding: 30px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
        }
        .header h1 {
            color: #1e3a8a;
            font-size: 36px;
            margin: 0;
            text-transform: uppercase;
        }
        .header h2 {
            color: #d4af37;
            font-size: 24px;
            margin: 10px 0;
            font-weight: normal;
        }
        .content {
            text-align: center;
        }
        .content p {
            font-size: 18px;
            margin: 10px 0;
        }
        .student-name {
            font-size: 32px;
            color: #1e3a8a;
            font-weight: bold;
            margin: 20px 0;
            border-bottom: 2px solid #d4af37;
            padding-bottom: 10px;
        }
        .course-name {
            font-size: 28px;
            color: #d4af37;
            font-weight: bold;
            margin: 20px 0;
        }
        .date-section {
            margin-top: 30px;
            display: flex;
            justify-content: space-around;
            width: 100%;
        }
        .signature {
            text-align: center;
        }
        .signature-line {
            border-top: 2px solid #333;
            width: 200px;
            margin: 50px auto 10px;
        }
        .enrollment {
            position: absolute;
            bottom: 20px;
            font-size: 14px;
            color: #666;
        }
        .verified-seal {
            position: absolute;
            top: 50%;
            right: 80px;
            width: 120px;
            height: 120px;
            border: 4px solid #10b981;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #10b981;
            font-weight: bold;
            font-size: 14px;
            transform: rotate(-15deg);
            opacity: 0.8;
        }
    </style>
</head>
<body>
    <div class="certificate">
        <div class="inner-border">
            <div class="header">
                <h1>Drishti Computer Technology Institute</h1>
                <h2>Certificate of Completion</h2>
            </div>
            <div class="content">
                <p>This is to certify that</p>
                <div class="student-name">' . htmlspecialchars($student['name']) . '</div>
                <p>Son/Daughter of <strong>' . htmlspecialchars($student['father_name'] ?? 'N/A') . '</strong></p>
                <p>has successfully completed the course</p>
                <div class="course-name">' . htmlspecialchars($student['course']) . '</div>
                <p>on <strong>' . date('d F Y', strtotime($student['admission_date'])) . '</strong></p>
            </div>
            <div class="date-section">
                <div class="signature">
                    <div class="signature-line"></div>
                    <p>Director Signature</p>
                </div>
                <div class="signature">
                    <div class="signature-line"></div>
                    <p>Student Signature</p>
                </div>
            </div>
            <div class="enrollment">Enrollment No: ' . htmlspecialchars($student['enrollment_no']) . '</div>
            <div class="verified-seal">VERIFIED</div>
        </div>
    </div>
    <script>window.print();</script>
</body>
</html>';
        
        echo $html;
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Download Certificate - Drishti Computer Technology Institute</title>
      <!-- favicon -->
    <link rel="icon" href="includes/favicon.ico" type="image/x-icon">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .download-container {
            max-width: 600px;
            margin: 2rem auto;
            padding: 2rem;
        }
        .download-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            padding: 2rem;
        }
        .download-header {
            text-align: center;
            margin-bottom: 2rem;
        }
        .download-icon {
            width: 80px;
            height: 80px;
            background: #d1fae5;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
            font-size: 2rem;
            color: #10b981;
        }
        .student-preview {
            background: #f9fafb;
            border-radius: 8px;
            padding: 1.5rem;
            margin-top: 1.5rem;
            text-align: center;
        }
        .student-preview h3 {
            color: #1e3a8a;
            margin-bottom: 0.5rem;
        }
        .download-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            background: #10b981;
            color: white;
            padding: 15px 30px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            margin-top: 1rem;
            transition: all 0.3s ease;
        }
        .download-btn:hover {
            background: #059669;
            transform: translateY(-2px);
        }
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
                        <li><a href="download_certificate.php" class="dropdown-link"><i class="fas fa-download"></i> Download Certificate</a></li>
                    </ul>
                </li>
                <li><a href="contact.php" class="nav-link">Contact</a></li>
                <li><a href="login.php" class="nav-link btn-login">Login</a></li>
            </ul>
        </div>
    </nav>

    <!-- Page Header -->
    <section class="hero" style="min-height: 30vh;">
        <div class="hero-content">
            <h1>Download Certificate</h1>
            <p>Download your course completion certificate</p>
        </div>
    </section>

    <!-- Download Form -->
    <section class="container">
        <div class="download-container">
            <div class="download-card">
                <div class="download-header">
                    <div class="download-icon">
                        <i class="fas fa-download"></i>
                    </div>
                    <h1>Download Your Certificate</h1>
                    <p class="text-muted">Enter your enrollment number and date of birth to download your certificate</p>
                </div>

                <?php if ($message): ?>
                    <div class="alert alert-<?php echo $message_type; ?>">
                        <i class="fas fa-<?php echo $message_type == 'success' ? 'check-circle' : 'exclamation-circle'; ?> me-2"></i>
                        <?php echo $message; ?>
                    </div>
                <?php endif; ?>

                <?php if (!$student): ?>
                    <form method="POST">
                        <div class="form-group">
                            <label class="form-label">Enrollment Number *</label>
                            <input type="text" name="enrollment_no" class="form-control" 
                                   placeholder="Enter your enrollment number" 
                                   value="<?php echo htmlspecialchars($_POST['enrollment_no'] ?? ''); ?>" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Date of Birth *</label>
                            <input type="date" name="dob" class="form-control" 
                                   value="<?php echo htmlspecialchars($_POST['dob'] ?? ''); ?>" required>
                        </div>
                        <button type="submit" class="btn btn-primary" style="width: 100%;">
                            <i class="fas fa-search me-2"></i> Search
                        </button>
                    </form>
                <?php else: ?>
                    <div class="student-preview">
                        <div class="download-icon" style="width: 60px; height: 60px; font-size: 1.5rem;">
                            <i class="fas fa-user"></i>
                        </div>
                        <h3><?php echo htmlspecialchars($student['name']); ?></h3>
                        <p><strong>Course:</strong> <?php echo htmlspecialchars($student['course']); ?></p>
                        <p><strong>Enrollment No:</strong> <?php echo htmlspecialchars($student['enrollment_no']); ?></p>
                        
                        <a href="download_certificate.php?download=1&enrollment=<?php echo urlencode($student['enrollment_no']); ?>&dob=<?php echo urlencode($student['dob']); ?>" class="download-btn" target="_blank">
                            <i class="fas fa-print"></i> Download / Print Certificate
                        </a>
                        
                        <br><br>
                        <a href="download_certificate.php" class="btn btn-secondary">
                            <i class="fas fa-search me-2"></i> Search Another
                        </a>
                    </div>
                <?php endif; ?>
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
