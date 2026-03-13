<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit();
}

$page_title = "Upload Certificate - DCTI Admin";
include 'db.php';

// First, ensure the required columns exist in the students table
$columns_check = mysqli_query($conn, "SHOW COLUMNS FROM students LIKE 'certificate_file'");
if (mysqli_num_rows($columns_check) == 0) {
    // Add columns if they don't exist
    mysqli_query($conn, "ALTER TABLE students ADD COLUMN certificate_file VARCHAR(255) DEFAULT NULL");
    mysqli_query($conn, "ALTER TABLE students ADD COLUMN certificate_uploaded_by VARCHAR(50) DEFAULT NULL");
    mysqli_query($conn, "ALTER TABLE students ADD COLUMN certificate_uploaded_at DATETIME DEFAULT NULL");
    mysqli_query($conn, "ALTER TABLE students ADD COLUMN enrollment_no VARCHAR(50) DEFAULT NULL");
    mysqli_query($conn, "ALTER TABLE students ADD COLUMN dob DATE DEFAULT NULL");
}

$message = '';
$message_type = '';

// Create certificates directory if not exists
$cert_dir = 'uploads/certificates/';
if (!is_dir($cert_dir)) {
    mkdir($cert_dir, 0777, true);
}

// Handle certificate upload
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['upload_certificate'])) {
    $student_id = intval($_POST['student_id']);
    
    if (empty($student_id)) {
        $message = 'Please select a student.';
        $message_type = 'error';
    } elseif (!isset($_FILES['certificate']) || $_FILES['certificate']['error'] != 0) {
        $message = 'Please select a certificate file to upload.';
        $message_type = 'error';
    } else {
        $file = $_FILES['certificate'];
        $allowed_types = ['application/pdf', 'image/jpeg', 'image/png', 'image/jpg'];
        
        if (!in_array($file['type'], $allowed_types)) {
            $message = 'Only PDF, JPG, and PNG files are allowed.';
            $message_type = 'error';
        } elseif ($file['size'] > 5 * 1024 * 1024) {
            $message = 'File size must be less than 5MB.';
            $message_type = 'error';
        } else {
            // Get student details
            $student_result = mysqli_query($conn, "SELECT * FROM students WHERE id = $student_id");
            if ($student = mysqli_fetch_assoc($student_result)) {
                // Delete old certificate if exists
                if (!empty($student['certificate_file']) && file_exists($student['certificate_file'])) {
                    unlink($student['certificate_file']);
                }
                
                // Generate unique filename
                $enrollment = $student['enrollment_no'] ?: 'STU'.$student_id;
                $file_ext = pathinfo($file['name'], PATHINFO_EXTENSION);
                $new_filename = $enrollment . '_certificate_' . time() . '.' . $file_ext;
                $target_path = $cert_dir . $new_filename;
                
                if (move_uploaded_file($file['tmp_name'], $target_path)) {
                    // Update database using simple query
                    $cert_file = mysqli_real_escape_string($conn, $target_path);
                    $uploaded_by = mysqli_real_escape_string($conn, $_SESSION['user']['username']);
                    $update_query = "UPDATE students SET certificate_file = '$cert_file', certificate_uploaded_by = '$uploaded_by', certificate_uploaded_at = NOW() WHERE id = $student_id";
                    
                    if (mysqli_query($conn, $update_query)) {
                        $message = 'Certificate uploaded successfully for ' . htmlspecialchars($student['name']) . '!';
                        $message_type = 'success';
                    } else {
                        $message = 'Error updating database: ' . mysqli_error($conn);
                        $message_type = 'error';
                    }
                } else {
                    $message = 'Error uploading file.';
                    $message_type = 'error';
                }
            } else {
                $message = 'Student not found.';
                $message_type = 'error';
            }
        }
    }
}

// Get user role for filtering
$user_role = $_SESSION['user']['role'];
$username = $_SESSION['user']['username'];

// Get search query
$search = isset($_GET['search']) ? $_GET['search'] : '';

// Build query - get students without certificates or all students
$show_all = isset($_GET['show_all']) && $_GET['show_all'] == '1';

$query = "SELECT * FROM students WHERE 1=1";

// Add franchise filter - franchise users only see their own students
if ($user_role === 'franchise') {
    $query .= " AND admitted_by = '$username'";
}

if ($search) {
    $query .= " AND (name LIKE '%$search%' OR enrollment_no LIKE '%$search%' OR mobile LIKE '%$search%')";
}
if (!$show_all) {
    $query .= " AND (certificate_file IS NULL OR certificate_file = '')";
}
$query .= " ORDER BY created_at DESC";

$students = mysqli_query($conn, $query);

// Get student for upload if student_id is set
$upload_student = null;
if (isset($_GET['student_id'])) {
    $student_id = intval($_GET['student_id']);
    $result = mysqli_query($conn, "SELECT * FROM students WHERE id = $student_id");
    $upload_student = mysqli_fetch_assoc($result);
}
?>

<?php include 'includes/header.php'; ?>

<!-- Page Header -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0">
        <i class="fas fa-file-upload me-2 text-primary"></i>
        Upload Certificates
    </h2>
    <a href="dashboard.php" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left me-2"></i>Back to Dashboard
    </a>
</div>

<!-- Alert Messages -->
<?php if ($message): ?>
    <div class="alert alert-<?php echo $message_type; ?> alert-dismissible fade show" role="alert">
        <i class="fas fa-<?php echo $message_type == 'success' ? 'check-circle' : 'exclamation-circle'; ?> me-2"></i>
        <?php echo $message; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<!-- Upload Form (shown when selecting a student) -->
<?php if ($upload_student): ?>
<div class="card card-custom mb-4 border-primary">
    <div class="card-header bg-primary bg-opacity-10 py-3">
        <h5 class="mb-0"><i class="fas fa-upload me-2"></i>Upload Certificate for - <?php echo htmlspecialchars($upload_student['name']); ?></h5>
    </div>
    <div class="card-body">
        <form method="POST" enctype="multipart/form-data">
            <input type="hidden" name="student_id" value="<?php echo $upload_student['id']; ?>">
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Student Name</label>
                    <input type="text" class="form-control" value="<?php echo htmlspecialchars($upload_student['name']); ?>" readonly>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Enrollment Number</label>
                    <input type="text" class="form-control" value="<?php echo htmlspecialchars($upload_student['enrollment_no'] ?? 'N/A'); ?>" readonly>
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Course</label>
                    <input type="text" class="form-control" value="<?php echo htmlspecialchars($upload_student['course']); ?>" readonly>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Admission Date</label>
                    <input type="text" class="form-control" value="<?php echo date('d M Y', strtotime($upload_student['admission_date'])); ?>" readonly>
                </div>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Upload Certificate * (PDF, JPG, PNG - Max 5MB)</label>
                <input type="file" name="certificate" class="form-control" accept=".pdf,.jpg,.jpeg,.png" required>
            </div>
            
            <?php if (!empty($upload_student['certificate_file'])): ?>
            <div class="alert alert-info">
                <i class="fas fa-info-circle me-2"></i>
                A certificate has already been uploaded. Uploading a new one will replace it.
            </div>
            <?php endif; ?>
            
            <div class="d-flex gap-2">
                <button type="submit" name="upload_certificate" class="btn btn-primary">
                    <i class="fas fa-upload me-2"></i>Upload Certificate
                </button>
                <a href="upload_certificate.php" class="btn btn-secondary">
                    <i class="fas fa-times me-2"></i>Cancel
                </a>
            </div>
        </form>
    </div>
</div>
<?php endif; ?>

<!-- Search and Filter -->
<div class="card card-custom mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-6">
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-search"></i></span>
                    <input type="text" name="search" class="form-control" 
                           placeholder="Search by name, enrollment, mobile..." 
                           value="<?php echo htmlspecialchars($search); ?>">
                </div>
            </div>
            <div class="col-md-4">
                <select name="show_all" class="form-select" onchange="this.form.submit()">
                    <option value="0">Students Without Certificates</option>
                    <option value="1" <?php echo $show_all ? 'selected' : ''; ?>>Show All Students</option>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary-custom w-100">
                    <i class="fas fa-filter me-2"></i>Filter
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Students Table -->
<div class="card card-custom">
    <div class="card-header bg-white py-3">
        <h5 class="mb-0">
            <i class="fas fa-users me-2"></i>
            <?php echo $show_all ? 'All Students' : 'Students Without Certificates'; ?>
        </h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Student Name</th>
                        <th>Enrollment No.</th>
                        <th>Course</th>
                        <th>Mobile</th>
                        <th>Admission Date</th>
                        <th>Certificate Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($students) > 0): ?>
                        <?php while ($student = mysqli_fetch_assoc($students)): ?>
                            <tr>
                                <td>
                                    <div class="fw-bold"><?php echo htmlspecialchars($student['name']); ?></div>
                                    <small class="text-muted"><?php echo htmlspecialchars($student['father_name'] ?? ''); ?></small>
                                </td>
                                <td><?php echo htmlspecialchars($student['enrollment_no'] ?? 'N/A'); ?></td>
                                <td>
                                    <span class="badge bg-primary badge-custom">
                                        <?php echo htmlspecialchars($student['course']); ?>
                                    </span>
                                </td>
                                <td><?php echo htmlspecialchars($student['mobile'] ?? 'N/A'); ?></td>
                                <td><?php echo date('d M Y', strtotime($student['admission_date'])); ?></td>
                                <td>
                                    <?php if (!empty($student['certificate_file']) && file_exists($student['certificate_file'])): ?>
                                        <span class="badge bg-success">
                                            <i class="fas fa-check-circle me-1"></i> Uploaded
                                        </span>
                                    <?php else: ?>
                                        <span class="badge bg-warning">
                                            <i class="fas fa-clock me-1"></i> Pending
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <a href="upload_certificate.php?student_id=<?php echo $student['id']; ?>" class="btn btn-sm btn-primary" title="Upload Certificate">
                                        <i class="fas fa-upload"></i>
                                    </a>
                                    <?php if (!empty($student['certificate_file']) && file_exists($student['certificate_file'])): ?>
                                        <a href="<?php echo $student['certificate_file']; ?>" target="_blank" class="btn btn-sm btn-success" title="View Certificate">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="download_uploaded_certificate.php?id=<?php echo $student['id']; ?>" class="btn btn-sm btn-info text-white" title="Download Certificate">
                                            <i class="fas fa-download"></i>
                                        </a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">
                                <i class="fas fa-check-circle fa-3x mb-3 d-block text-success"></i>
                                All students have certificates uploaded!
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
