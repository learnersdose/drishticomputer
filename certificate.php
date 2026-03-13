<?php
/**
 * Certificate Generation Page
 * Generates certificates with background image, QR code, and student details
 */

session_start();
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit();
}

$page_title = "Generate Certificate - DCTI Admin";
include 'db.php';

// Include QR code library (using external API for simplicity)
function generateQRCode($data, $size = 100) {
    return "https://api.qrserver.com/v1/create-qr-code/?size={$size}x{$size}&data=" . urlencode($data);
}

function generateCertificateId() {
    return 'CERT-' . strtoupper(bin2hex(random_bytes(8)));
}

// Create required columns in students table
$required_columns = [
    'grade' => 'VARCHAR(20) DEFAULT NULL',
    'from_date' => 'DATE DEFAULT NULL',
    'to_date' => 'DATE DEFAULT NULL',
    'study_center' => 'VARCHAR(200) DEFAULT NULL',
    'certificate_id' => 'VARCHAR(50) DEFAULT NULL'
];

foreach ($required_columns as $col => $def) {
    $check = mysqli_query($conn, "SHOW COLUMNS FROM students LIKE '$col'");
    if (mysqli_num_rows($check) == 0) {
        mysqli_query($conn, "ALTER TABLE students ADD COLUMN $col $def");
    }
}

// Ensure certificate_settings table exists
$result = mysqli_query($conn, "SHOW TABLES LIKE 'certificate_settings'");
if (mysqli_num_rows($result) == 0) {
    // Run the SQL to create tables
    $sql_content = file_get_contents('sql/certificate_settings.sql');
    mysqli_multi_query($conn, $sql_content);
    mysqli_next_result($conn);
}

// Fetch certificate settings
$settings = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM certificate_settings WHERE id = 1"));

// Fix image paths - convert relative paths to absolute paths
if (!empty($settings['background_image'])) {
    // If path starts with ../, convert to absolute path
    if (strpos($settings['background_image'], '../') === 0) {
        $settings['background_image'] = substr($settings['background_image'], 3);
    }
}
if (!empty($settings['photo_image'])) {
    if (strpos($settings['photo_image'], '../') === 0) {
        $settings['photo_image'] = substr($settings['photo_image'], 3);
    }
}
if (!empty($settings['logo_image'])) {
    if (strpos($settings['logo_image'], '../') === 0) {
        $settings['logo_image'] = substr($settings['logo_image'], 3);
    }
}
if (!empty($settings['signature_image'])) {
    if (strpos($settings['signature_image'], '../') === 0) {
        $settings['signature_image'] = substr($settings['signature_image'], 3);
    }
}

$positions = [];
$pos_result = mysqli_query($conn, "SELECT * FROM certificate_positions WHERE is_visible = 'yes' ORDER BY display_order");
while ($row = mysqli_fetch_assoc($pos_result)) {
    $positions[$row['field_name']] = $row;
}

// Get user info
$user_role = $_SESSION['user']['role'];
$username = $_SESSION['user']['username'];

// Handle form submission - Generate Certificate
$message = '';
$message_type = '';
$generated_cert = null;

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['generate_certificate'])) {
    $student_id = intval($_POST['student_id']);
    
    // Get student data
    $student_result = mysqli_query($conn, "SELECT * FROM students WHERE id = $student_id");
    if ($student = mysqli_fetch_assoc($student_result)) {
        
        // Check if certificate already exists
        if (empty($student['certificate_id'])) {
            // Generate new certificate ID
            $cert_id = generateCertificateId();
            
            // Update student with certificate ID and details
            $grade = mysqli_real_escape_string($conn, $_POST['grade'] ?? 'A');
            $from_date = $_POST['from_date'] ?? date('Y-01-01');
            $to_date = $_POST['to_date'] ?? date('Y-12-31');
            $study_center = mysqli_real_escape_string($conn, $_POST['study_center'] ?? $settings['institute_name']);
            
            $update_sql = "UPDATE students SET 
                certificate_id = '$cert_id',
                grade = '$grade',
                from_date = '$from_date',
                to_date = '$to_date',
                study_center = '$study_center'
                WHERE id = $student_id";
            
            mysqli_query($conn, $update_sql);
            $student['certificate_id'] = $cert_id;
            $student['grade'] = $grade;
            $student['from_date'] = $from_date;
            $student['to_date'] = $to_date;
            $student['study_center'] = $study_center;
        }
        
        $generated_cert = $student;
        $message = 'Certificate generated successfully!';
        $message_type = 'success';
    } else {
        $message = 'Student not found.';
        $message_type = 'danger';
    }
}

// Get students for dropdown
$students_filter = "";
if ($user_role === 'franchise') {
    $students_filter = "AND admitted_by = '$username'";
}
$students_result = mysqli_query($conn, "SELECT id, name, enrollment_no, course, certificate_id FROM students WHERE 1=1 $students_filter ORDER BY name");

// Handle print request
if (isset($_GET['print']) && isset($_GET['student_id'])) {
    $student_id = intval($_GET['student_id']);
    $result = mysqli_query($conn, "SELECT * FROM students WHERE id = $student_id");
    if ($student = mysqli_fetch_assoc($result)) {
        // Start printing
        $cert_id = $student['certificate_id'] ?? '';
        $qr_url = generateQRCode("https://" . $_SERVER['HTTP_HOST'] . "/verify.php?id=" . $cert_id);
        
        ?>
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset="UTF-8">
            <title>Certificate - <?php echo htmlspecialchars($student['name']); ?></title>
            <style>
                @page { size: A4 landscape; margin: 0; }
                * { margin: 0; padding: 0; box-sizing: border-box; }
                body { font-family: 'Times New Roman', serif; }
                .certificate {
                    width: 1100px;
                    height: 800px;
                    position: relative;
                    margin: 0 auto;
                    overflow: hidden;
                }
                .certificate-bg {
                    position: absolute;
                    top: 0;
                    left: 0;
                    width: 100%;
                    height: 100%;
                    object-fit: cover;
                }
                .certificate-content {
                    position: absolute;
                    top: 0;
                    left: 0;
                    width: 100%;
                    height: 100%;
                    padding: 30px;
                }
                .field {
                    position: absolute;
                    transform: translateX(-50%);
                    text-align: center;
                    white-space: nowrap;
                }
                .text-center { text-align: center; }
                .text-bold { font-weight: bold; }
                .text-gold { color: #d4af37; }
                .text-blue { color: #1e3a8a; }
                .qr-code {
                    position: absolute;
                    width: 100px;
                    height: 100px;
                }
                .qr-code img {
                    width: 100%;
                    height: 100%;
                }
                @media print {
                    body { -webkit-print-color-adjust: exact; }
                }
            </style>
        </head>
        <body onload="window.print()">
            <div class="certificate">
                <?php if (!empty($settings['background_image']) && file_exists($settings['background_image'])): ?>
                    <img src="<?php echo $settings['background_image']; ?>" class="certificate-bg" alt="Background">
                <?php else: ?>
                    <div style="width:100%;height:100%;border:15px solid #1e3a8a;background:white;">
                        <div style="border:3px solid #d4af37;height:100%;padding:30px;">
                <?php endif; ?>
                
                <div class="certificate-content">
                    <?php foreach ($positions as $field => $pos): ?>
                        <?php 
                        $value = '';
                        switch($field) {
                            case 'institute_name': $value = $settings['institute_name']; break;
                            case 'title': $value = 'Certificate of Completion'; break;
                            case 'student_name': $value = $student['name']; break;
                            case 'father_name': $value = $student['father_name'] ?? ''; break;
                            case 'course_name': $value = $student['course']; break;
                            case 'grade': $value = 'Grade: ' . ($student['grade'] ?? 'A'); break;
                            case 'from_date': $value = 'From: ' . date('d M Y', strtotime($student['from_date'] ?? date('Y-01-01'))); break;
                            case 'to_date': $value = 'To: ' . date('d M Y', strtotime($student['to_date'] ?? date('Y-12-31'))); break;
                            case 'issue_date': $value = 'Issue Date: ' . date('d M Y'); break;
                            case 'study_center': $value = $student['study_center'] ?? $settings['institute_name']; break;
                            case 'enrollment_no': $value = 'Enrollment No: ' . ($student['enrollment_no'] ?? ''); break;
                        }
                        ?>
                        <div class="field" style="top: <?php echo $pos['position_top']; ?>; left: <?php echo $pos['position_left']; ?>; font-size: <?php echo $pos['font_size']; ?>px; color: <?php echo $pos['font_color']; ?>; font-family: <?php echo $pos['font_family']; ?>; font-weight: <?php echo $pos['font_weight']; ?>;">
                            <?php echo htmlspecialchars($value); ?>
                        </div>
                    <?php endforeach; ?>
                    
                    <!-- QR Code -->
                    <?php if (!empty($cert_id)): ?>
                        <div class="field" style="top: <?php echo $positions['qr_code']['position_top'] ?? '420px'; ?>; left: <?php echo $positions['qr_code']['position_left'] ?? '85%'; ?>;">
                            <img src="<?php echo $qr_url; ?>" alt="QR Code" style="width:100px;height:100px;">
                            <div style="font-size:10px;margin-top:5px;">Scan to Verify</div>
                        </div>
                    <?php endif; ?>
                    
                    <!-- Student Photo - use student specific photo or default from settings -->
                    <?php 
                    $photo_src = '';
                    if (!empty($student['photo']) && file_exists($student['photo'])) {
                        $photo_src = $student['photo'];
                    } elseif (!empty($settings['photo_image']) && file_exists($settings['photo_image'])) {
                        $photo_src = $settings['photo_image'];
                    }
                    if (!empty($photo_src)):
                    ?>
                        <div class="field" style="top: <?php echo $positions['student_photo']['position_top'] ?? '180px'; ?>; left: <?php echo $positions['student_photo']['position_left'] ?? '80%'; ?>;">
                            <img src="<?php echo $photo_src; ?>" alt="Student Photo" style="width:100px;height:120px;object-fit:cover;border:2px solid #d4af37;">
                        </div>
                    <?php endif; ?>
                </div>
                
                <?php if (empty($settings['background_image'])): ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </body>
        </html>
        <?php
        exit;
    }
}
?>

<?php include 'includes/header.php'; ?>
<?php include 'includes/sidebar.php'; ?>

<div class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">
            <i class="fas fa-certificate me-2 text-primary"></i>
            Generate Certificate
        </h2>
        <a href="admin/certificate_settings.php" class="btn btn-outline-primary">
            <i class="fas fa-cog me-2"></i>Certificate Settings
        </a>
    </div>

    <?php if ($message): ?>
        <div class="alert alert-<?php echo $message_type; ?> alert-dismissible fade show" role="alert">
            <i class="fas fa-<?php echo $message_type == 'success' ? 'check-circle' : 'exclamation-circle'; ?> me-2"></i>
            <?php echo $message; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if ($generated_cert): ?>
        <!-- Certificate Preview -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card card-custom border-success">
                    <div class="card-header bg-success bg-opacity-10 py-3">
                        <h5 class="mb-0">
                            <i class="fas fa-certificate me-2 text-success"></i>
                            Certificate Generated Successfully!
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <table class="table table-borderless">
                                    <tr>
                                        <td><strong>Certificate ID:</strong></td>
                                        <td><code><?php echo htmlspecialchars($generated_cert['certificate_id']); ?></code></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Student Name:</strong></td>
                                        <td><?php echo htmlspecialchars($generated_cert['name']); ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Course:</strong></td>
                                        <td><?php echo htmlspecialchars($generated_cert['course']); ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Enrollment No:</strong></td>
                                        <td><?php echo htmlspecialchars($generated_cert['enrollment_no'] ?? 'N/A'); ?></td>
                                    </tr>
                                </table>
                            </div>
                            <div class="col-md-6 text-end">
                                <a href="certificate.php?print=1&student_id=<?php echo $generated_cert['id']; ?>" class="btn btn-success btn-lg" target="_blank">
                                    <i class="fas fa-print me-2"></i>Print Certificate
                                </a>
                                <a href="certificate.php" class="btn btn-secondary">
                                    <i class="fas fa-plus me-2"></i>Generate Another
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php else: ?>
        <!-- Generate Form -->
        <div class="row">
            <div class="col-lg-8">
                <div class="card card-custom">
                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0"><i class="fas fa-user-graduate me-2"></i>Select Student & Generate</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label">Select Student *</label>
                                <select name="student_id" class="form-select" id="studentSelect" required onchange="updateStudentDetails()">
                                    <option value="">-- Select Student --</option>
                                    <?php while ($student = mysqli_fetch_assoc($students_result)): ?>
                                        <option value="<?php echo $student['id']; ?>" 
                                                data-name="<?php echo htmlspecialchars($student['name']); ?>"
                                                data-enrollment="<?php echo htmlspecialchars($student['enrollment_no'] ?? ''); ?>"
                                                data-course="<?php echo htmlspecialchars($student['course']); ?>"
                                                data-certid="<?php echo htmlspecialchars($student['certificate_id'] ?? ''); ?>">
                                            <?php echo htmlspecialchars($student['name'] . ' - ' . $student['course']); ?>
                                    <?php echo !empty($student['certificate_id']) ? ' ✓ Generated' : ''; ?>
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                            
                            <div id="studentDetails" style="display:none;">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Grade *</label>
                                        <select name="grade" class="form-select" required>
                                            <option value="A+">A+ (Excellent)</option>
                                            <option value="A" selected>A (Very Good)</option>
                                            <option value="B+">B+ (Good)</option>
                                            <option value="B">B (Above Average)</option>
                                            <option value="C">C (Average)</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Study Center</label>
                                        <input type="text" name="study_center" class="form-control" value="<?php echo htmlspecialchars($settings['institute_name'] ?? ''); ?>">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Course From Date *</label>
                                        <input type="date" name="from_date" class="form-control" value="<?php echo date('Y-01-01'); ?>" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Course To Date *</label>
                                        <input type="date" name="to_date" class="form-control" value="<?php echo date('Y-12-31'); ?>" required>
                                    </div>
                                </div>
                                
                                <div class="alert alert-info">
                                    <i class="fas fa-info-circle me-2"></i>
                                    <strong>Note:</strong> Each student gets a unique Certificate ID. Once generated, it cannot be changed.
                                </div>
                                
                                <button type="submit" name="generate_certificate" class="btn btn-primary btn-lg">
                                    <i class="fas fa-certificate me-2"></i>Generate Certificate
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4">
                <div class="card card-custom">
                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>Quick Info</h5>
                    </div>
                    <div class="card-body">
                        <p class="text-muted mb-2">
                            <i class="fas fa-image me-2"></i>
                            Background: 
                            <?php if (!empty($settings['background_image']) && file_exists($settings['background_image'])): ?>
                                <span class="badge bg-success">Uploaded</span>
                            <?php else: ?>
                                <span class="badge bg-warning">Default</span>
                            <?php endif; ?>
                        </p>
                        <p class="text-muted mb-2">
                            <i class="fas fa-cog me-2"></i>
                            Configure in: Certificate Settings
                        </p>
                        <hr>
                        <small class="text-muted">
                            Students can verify their certificates using the unique Certificate ID at: 
                            <strong>verify.php</strong>
                        </small>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<script>
function updateStudentDetails() {
    const select = document.getElementById('studentSelect');
    const details = document.getElementById('studentDetails');
    const option = select.options[select.selectedIndex];
    
    if (select.value) {
        details.style.display = 'block';
        const certId = option.getAttribute('data-certid');
        if (certId) {
            details.innerHTML = '<div class="alert alert-warning"><i class="fas fa-exclamation-triangle me-2"></i>This student already has a certificate (ID: ' + certId + '). A new certificate cannot be generated. <a href="certificate.php?print=1&student_id=' + select.value + '" class="btn btn-sm btn-success mt-2" target="_blank"><i class="fas fa-print me-1"></i>Print Existing Certificate</a></div>';
        }
    } else {
        details.style.display = 'none';
    }
}
</script>

<?php include 'includes/footer.php'; ?>
