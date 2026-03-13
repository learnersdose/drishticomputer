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
            
            // Check if certificate is uploaded
            if (!empty($student['certificate_file']) && file_exists($student['certificate_file'])) {
                $message = 'Certificate found! You can now download your certificate.';
                $message_type = 'success';
            } else {
                $message = 'Your certificate has not been uploaded yet. Please contact the institute.';
                $message_type = 'error';
            }
        } else {
            $message = 'No student found with this enrollment number and date of birth.';
            $message_type = 'error';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Download Certificate - Drishti Computer Technology Institute</title>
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
        .download-header h1 {
            color: #2563eb;
            margin-bottom: 0.5rem;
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
        .download-icon.pending {
            background: #fef3c7;
            color: #f59e0b;
        }
        .download-icon.error {
            background: #fee2e2;
            color: #ef4444;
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
            border: none;
            cursor: pointer;
            font-size: 1rem;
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
                        <li><a href="student_download_certificate.php" class="dropdown-link"><i class="fas fa-download"></i> Download Certificate</a></li>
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
            <h1>Download Your Certificate</h1>
            <p>Download your uploaded course completion certificate</p>
        </div>
    </section>

    <!-- Download Form -->
    <section class="container">
        <div class="download-container">
            <div class="download-card">
                <div class="download-header">
                    <div class="download-icon <?php echo ($student && !empty($student['certificate_file'])) ? '' : ($message_type == 'error' ? 'error' : ''); ?>">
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
                <?php elseif (!empty($student['certificate_file']) && file_exists($student['certificate_file'])): ?>
                    <div class="student-preview">
                        <div class="download-icon">
                            <i class="fas fa-file-pdf"></i>
                        </div>
                        <h3><?php echo htmlspecialchars($student['name']); ?></h3>
                        <p><strong>Course:</strong> <?php echo htmlspecialchars($student['course']); ?></p>
                        <p><strong>Enrollment No:</strong> <?php echo htmlspecialchars($student['enrollment_no']); ?></p>
                        
                        <a href="download_uploaded_certificate.php?id=<?php echo $student['id']; ?>" class="download-btn" target="_blank">
                            <i class="fas fa-download"></i> Download Certificate
                        </a>
                        
                        <br><br>
                        <a href="student_download_certificate.php" class="btn btn-secondary">
                            <i class="fas fa-search me-2"></i> Search Another
                        </a>
                    </div>
                <?php else: ?>
                    <div class="student-preview">
                        <div class="download-icon pending">
                            <i class="fas fa-clock"></i>
                        </div>
                        <h3><?php echo htmlspecialchars($student['name']); ?></h3>
                        <p><strong>Course:</strong> <?php echo htmlspecialchars($student['course']); ?></p>
                        <p><strong>Enrollment No:</strong> <?php echo htmlspecialchars($student['enrollment_no']); ?></p>
                        
                        <div class="alert alert-warning mt-3">
                            <i class="fas fa-info-circle me-2"></i>
                            Your certificate has not been uploaded yet. Please contact the institute.
                        </div>
                        
                        <br>
                        <a href="contact.php" class="btn btn-primary">
                            <i class="fas fa-envelope me-2"></i> Contact Institute
                        </a>
                        
                        <br><br>
                        <a href="student_download_certificate.php" class="btn btn-secondary">
                            <i class="fas fa-search me-2"></i> Try Again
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
