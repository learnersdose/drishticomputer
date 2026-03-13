<?php
session_start();
include 'db.php';

$message = '';
$message_type = '';
$student = null;

// Process verification form
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $enrollment_no = trim($_POST['enrollment_no'] ?? '');
    $dob = trim($_POST['dob'] ?? '');
    
    if (empty($enrollment_no) || empty($dob)) {
        $message = 'Please enter both enrollment number and date of birth.';
        $message_type = 'error';
    } else {
        // Search student by enrollment number and DOB
        $enrollment_no = mysqli_real_escape_string($conn, $enrollment_no);
        $dob = mysqli_real_escape_string($conn, $dob);
        $result = mysqli_query($conn, "SELECT * FROM students WHERE enrollment_no = '$enrollment_no' AND dob = '$dob'");
        
        if (mysqli_num_rows($result) > 0) {
            $student = mysqli_fetch_assoc($result);
            $message = 'Certificate verified successfully!';
            $message_type = 'success';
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
    <title>Certificate Verification - Drishti Computer Technology Institute</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .verify-container {
            max-width: 600px;
            margin: 2rem auto;
            padding: 2rem;
        }
        .verify-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            padding: 2rem;
        }
        .verify-header {
            text-align: center;
            margin-bottom: 2rem;
        }
        .verify-header h1 {
            color: #2563eb;
            margin-bottom: 0.5rem;
        }
        .verify-icon {
            width: 80px;
            height: 80px;
            background: #dbeafe;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
            font-size: 2rem;
            color: #2563eb;
        }
        .student-details {
            background: #f9fafb;
            border-radius: 8px;
            padding: 1.5rem;
            margin-top: 1.5rem;
        }
        .detail-row {
            display: flex;
            justify-content: space-between;
            padding: 0.75rem 0;
            border-bottom: 1px solid #e5e7eb;
        }
        .detail-row:last-child {
            border-bottom: none;
        }
        .detail-label {
            font-weight: 600;
            color: #374151;
        }
        .detail-value {
            color: #6b7280;
        }
        .verified-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #d1fae5;
            color: #065f46;
            padding: 8px 16px;
            border-radius: 20px;
            font-weight: 600;
            margin-top: 1rem;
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
            <h1>Certificate Verification</h1>
            <p>Verify the authenticity of your certificate</p>
        </div>
    </section>

    <!-- Verification Form -->
    <section class="container">
        <div class="verify-container">
            <div class="verify-card">
                <div class="verify-header">
                    <div class="verify-icon">
                        <i class="fas fa-certificate"></i>
                    </div>
                    <h1>Verify Your Certificate</h1>
                    <p class="text-muted">Enter your enrollment number and date of birth to verify your certificate</p>
                </div>

                <?php if ($message): ?>
                    <div class="alert alert-<?php echo $message_type; ?>">
                        <i class="fas fa-<?php echo $message_type == 'success' ? 'check-circle' : 'exclamation-circle'; ?> me-2"></i>
                        <?php echo $message; ?>
                    </div>
                <?php endif; ?>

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
                        <i class="fas fa-search me-2"></i> Verify Certificate
                    </button>
                </form>

                <!-- Student Details (if found) -->
                <?php if ($student): ?>
                    <div class="student-details">
                        <div class="verified-badge">
                            <i class="fas fa-check-circle"></i> Verified Certificate
                        </div>
                        
                        <div class="detail-row">
                            <span class="detail-label">Student Name</span>
                            <span class="detail-value"><?php echo htmlspecialchars($student['name']); ?></span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">Father's Name</span>
                            <span class="detail-value"><?php echo htmlspecialchars($student['father_name'] ?? 'N/A'); ?></span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">Course</span>
                            <span class="detail-value"><?php echo htmlspecialchars($student['course']); ?></span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">Admission Date</span>
                            <span class="detail-value"><?php echo date('d M Y', strtotime($student['admission_date'])); ?></span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">Enrollment No.</span>
                            <span class="detail-value"><?php echo htmlspecialchars($student['enrollment_no']); ?></span>
                        </div>
                        
                        <a href="download_certificate.php?enrollment=<?php echo urlencode($student['enrollment_no']); ?>&dob=<?php echo urlencode($student['dob']); ?>" class="btn btn-success" style="width: 100%; margin-top: 1rem;">
                            <i class="fas fa-download me-2"></i> Download Certificate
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
