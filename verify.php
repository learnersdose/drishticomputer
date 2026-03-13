<?php
/**
 * Certificate Verification Page
 * Public page to verify certificates using unique certificate_id
 */

include 'db.php';

$message = '';
$message_type = '';
$certificate = null;

// Process verification
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $certificate_id = trim($_POST['certificate_id'] ?? '');
    
    if (empty($certificate_id)) {
        $message = 'Please enter a certificate ID.';
        $message_type = 'error';
    } else {
        // Use prepared statement for security
        $stmt = mysqli_prepare($conn, "SELECT * FROM students WHERE certificate_id = ?");
        mysqli_stmt_bind_param($stmt, "s", $certificate_id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        
        if (mysqli_num_rows($result) > 0) {
            $certificate = mysqli_fetch_assoc($result);
            $message = 'Certificate Verified Successfully!';
            $message_type = 'success';
        } else {
            $message = 'Invalid Certificate ID. Certificate not found.';
            $message_type = 'error';
        }
    }
}

// Also handle verification via URL parameter (from QR code)
if (isset($_GET['id']) && !empty($_GET['id'])) {
    $certificate_id = trim($_GET['id']);
    
    $stmt = mysqli_prepare($conn, "SELECT * FROM students WHERE certificate_id = ?");
    mysqli_stmt_bind_param($stmt, "s", $certificate_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    
    if (mysqli_num_rows($result) > 0) {
        $certificate = mysqli_fetch_assoc($result);
        $message = 'Certificate Verified Successfully!';
        $message_type = 'success';
    } else {
        $message = 'Invalid Certificate ID. Certificate not found.';
        $message_type = 'error';
    }
}

// Generate QR code URL for verified certificate
$qr_code_url = '';
if ($certificate && !empty($certificate['certificate_id'])) {
    $verify_url = "https://" . $_SERVER['HTTP_HOST'] . "/verify.php?id=" . $certificate['certificate_id'];
    $qr_code_url = "https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=" . urlencode($verify_url);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify Certificate - Drishti Computer Technology Institute</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .verify-container {
            max-width: 700px;
            margin: 2rem auto;
            padding: 2rem;
        }
        .verify-card {
            background: white;
            border-radius: 16px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        .verify-header {
            text-align: center;
            padding: 2rem;
            background: linear-gradient(135deg, #1e3a8a, #3b82f6);
            color: white;
        }
        .verify-header h1 {
            margin-bottom: 0.5rem;
        }
        .verify-icon {
            width: 100px;
            height: 100px;
            background: rgba(255,255,255,0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            font-size: 3rem;
        }
        .verified-badge {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: #10b981;
            color: white;
            padding: 12px 24px;
            border-radius: 30px;
            font-weight: 600;
            font-size: 1.1rem;
            margin-top: 1rem;
        }
        .invalid-badge {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: #ef4444;
            color: white;
            padding: 12px 24px;
            border-radius: 30px;
            font-weight: 600;
            font-size: 1.1rem;
            margin-top: 1rem;
        }
        .cert-details {
            padding: 2rem;
        }
        .detail-row {
            display: flex;
            justify-content: space-between;
            padding: 1rem 0;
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
            color: #1e3a8a;
            font-weight: 500;
        }
        .cert-id-box {
            background: #f3f4f6;
            padding: 1rem;
            border-radius: 8px;
            text-align: center;
            margin-top: 1rem;
        }
        .cert-id-box code {
            font-size: 1.2rem;
            color: #1e3a8a;
            font-weight: bold;
            letter-spacing: 1px;
        }
        .qr-section {
            text-align: center;
            padding: 1.5rem;
            background: #f9fafb;
            border-radius: 8px;
            margin-top: 1rem;
        }
        .qr-section img {
            border: 5px solid white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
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
                        <li><a href="verify.php" class="dropdown-link"><i class="fas fa-check-circle"></i> Certificate Verification</a></li>
                        <li><a href="download_certificate.php" class="dropdown-link"><i class="fas fa-download"></i> Download Certificate</a></li>
                    </ul>
                </li>
                <li><a href="contact.php" class="nav-link">Contact</a></li>
                <li><a href="login.php" class="nav-link btn-login">Login</a></li>
            </ul>
        </div>
    </nav>

    <!-- Page Header -->
    <section class="hero" style="min-height: 25vh;">
        <div class="hero-content">
            <h1>Certificate Verification</h1>
            <p>Verify the authenticity of certificates using unique ID</p>
        </div>
    </section>

    <!-- Verification Section -->
    <section class="container">
        <div class="verify-container">
            <div class="verify-card">
                <div class="verify-header">
                    <div class="verify-icon">
                        <i class="fas fa-certificate"></i>
                    </div>
                    <h1>Verify Certificate</h1>
                    <p>Enter the unique certificate ID to verify authenticity</p>
                </div>

                <!-- Alert Messages -->
                <?php if ($message): ?>
                    <div style="padding: 1.5rem 1.5rem 0;">
                        <div class="alert alert-<?php echo $message_type; ?>" style="border-radius: 8px;">
                            <i class="fas fa-<?php echo $message_type == 'success' ? 'check-circle' : 'exclamation-circle'; ?> me-2"></i>
                            <?php echo $message; ?>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Verification Form (shown if no certificate found) -->
                <?php if (!$certificate): ?>
                    <div class="cert-details">
                        <form method="POST">
                            <div class="mb-4">
                                <label class="form-label fw-bold">Certificate ID *</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-id-card"></i></span>
                                    <input type="text" name="certificate_id" class="form-control form-control-lg" 
                                           placeholder="Enter Certificate ID (e.g., CERT-ABC123...)" 
                                           value="<?php echo htmlspecialchars($_POST['certificate_id'] ?? ''); ?>" required>
                                </div>
                                <small class="text-muted">Certificate ID looks like: CERT-8A7F2B1C...</small>
                            </div>
                            <button type="submit" class="btn btn-primary btn-lg w-100">
                                <i class="fas fa-search me-2"></i>Verify Certificate
                            </button>
                        </form>
                        
                        <div class="text-center mt-4">
                            <p class="text-muted mb-2">Or scan QR code on the certificate</p>
                            <img src="https://api.qrserver.com/v1/create-qr-code/?size=100x100&data=<?php echo urlencode('https://' . $_SERVER['HTTP_HOST'] . '/verify.php'); ?>" alt="QR Code">
                        </div>
                    </div>
                <?php else: ?>
                    <!-- Certificate Details (shown when verified) -->
                    <div class="cert-details">
                        <div class="verified-badge">
                            <i class="fas fa-check-circle"></i> Certificate Verified
                        </div>
                        
                        <div class="cert-id-box">
                            <small class="text-muted d-block mb-1">Certificate ID</small>
                            <code><?php echo htmlspecialchars($certificate['certificate_id']); ?></code>
                        </div>
                        
                        <div class="detail-row">
                            <span class="detail-label">Student Name</span>
                            <span class="detail-value"><?php echo htmlspecialchars($certificate['name']); ?></span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">Father's Name</span>
                            <span class="detail-value"><?php echo htmlspecialchars($certificate['father_name'] ?? 'N/A'); ?></span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">Course</span>
                            <span class="detail-value"><?php echo htmlspecialchars($certificate['course']); ?></span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">Grade</span>
                            <span class="detail-value"><?php echo htmlspecialchars($certificate['grade'] ?? 'A'); ?></span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">Course Duration</span>
                            <span class="detail-value">
                                <?php 
                                $from = !empty($certificate['from_date']) ? date('M Y', strtotime($certificate['from_date'])) : 'N/A';
                                $to = !empty($certificate['to_date']) ? date('M Y', strtotime($certificate['to_date'])) : 'N/A';
                                echo $from . ' - ' . $to;
                                ?>
                            </span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">Study Center</span>
                            <span class="detail-value"><?php echo htmlspecialchars($certificate['study_center'] ?? 'Drishti Computer Technology Institute'); ?></span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">Enrollment No.</span>
                            <span class="detail-value"><?php echo htmlspecialchars($certificate['enrollment_no'] ?? 'N/A'); ?></span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">Admission Date</span>
                            <span class="detail-value"><?php echo !empty($certificate['admission_date']) ? date('d M Y', strtotime($certificate['admission_date'])) : 'N/A'; ?></span>
                        </div>
                        
                        <!-- QR Code Section -->
                        <?php if ($qr_code_url): ?>
                            <div class="qr-section">
                                <img src="<?php echo $qr_code_url; ?>" alt="Verification QR Code">
                                <p class="mb-0 mt-2 text-muted">Scan this QR to verify online</p>
                            </div>
                        <?php endif; ?>
                        
                        <!-- Action Buttons -->
                        <div class="d-grid gap-2 mt-4">
                            <a href="download_certificate.php?enrollment=<?php echo urlencode($certificate['enrollment_no'] ?? ''); ?>&dob=<?php echo urlencode($certificate['dob'] ?? ''); ?>" class="btn btn-success btn-lg">
                                <i class="fas fa-download me-2"></i>Download Certificate
                            </a>
                            <a href="verify.php" class="btn btn-outline-secondary">
                                <i class="fas fa-search me-2"></i>Verify Another Certificate
                            </a>
                        </div>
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
