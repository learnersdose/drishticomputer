<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit();
}

$page_title = "New Admission - DCTI Admin";
include 'db.php';

$message = '';

// Create uploads directory if not exists
$upload_dir = 'uploads/students/';
if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0777, true);
}

$courses_list = [
    'CCC' => 3000,
    'BCC' => 5000,
    'DCA' => 10000,
    'ADCA' => 15000,
    'Tally Prime' => 4000,
    'MS Office' => 2500,
    'Web Development' => 8000,
    'Graphic Design' => 6000,
    'Python' => 12000,
    'Java' => 12000,
    'Digital Marketing' => 8000
];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $enrollment_no = trim($_POST['enrollment_no']);
    $name = trim($_POST['name']);
    $father_name = trim($_POST['father_name']);
    $mother_name = trim($_POST['mother_name']);
    $dob = $_POST['dob'];
    $gender = $_POST['gender'];
    $course = $_POST['course'];
    $batch_time = trim($_POST['batch_time']);
    $mobile = trim($_POST['mobile']);
    $address = trim($_POST['address']);
    $admission_date = $_POST['admission_date'];
    $fees = floatval($_POST['fees']);
    $admitted_by = $_SESSION['user']['username'];
    
    // Get franchise_id from session (for franchise admin) or default to 1 (HQ)
    $franchise_id = isset($_SESSION['franchise_id']) ? $_SESSION['franchise_id'] : 1;
    
    // Handle photo upload
    $photo = '';
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] == 0) {
        $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        $file_type = $_FILES['photo']['type'];
        
        if (in_array($file_type, $allowed_types)) {
            $file_ext = pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION);
            $photo_filename = $enrollment_no . '_' . time() . '.' . $file_ext;
            $photo_path = $upload_dir . $photo_filename;
            
            if (move_uploaded_file($_FILES['photo']['tmp_name'], $photo_path)) {
                $photo = $photo_path;
            }
        }
    }
    
    $stmt = mysqli_prepare($conn, "INSERT INTO students (enrollment_no, name, father_name, mother_name, dob, gender, course, batch_time, mobile, address, admission_date, fees, admitted_by, photo, franchise_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "sssssssssssdssi", $enrollment_no, $name, $father_name, $mother_name, $dob, $gender, $course, $batch_time, $mobile, $address, $admission_date, $fees, $admitted_by, $photo, $franchise_id);
    
    if (mysqli_stmt_execute($stmt)) {
        $message = '<div class="alert alert-success"><i class="fas fa-check-circle me-2"></i>Student admitted successfully!</div>';
    } else {
        $message = '<div class="alert alert-danger"><i class="fas fa-exclamation-circle me-2"></i>Error admitting student.</div>';
    }
}
?>

<?php include 'includes/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0">
        <i class="fas fa-user-plus me-2 text-success"></i>
        New Admission
    </h2>
    <a href="students.php" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left me-2"></i>Back
    </a>
</div>

<?php echo $message; ?>

<div class="row">
    <div class="col-lg-8">
        <div class="card card-custom">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0"><i class="fas fa-user-graduate me-2"></i>Student Information</h5>
            </div>
            <div class="card-body">
                <form method="POST" enctype="multipart/form-data">
                    <!-- Photo Upload Section -->
                    <div class="row mb-4">
                        <div class="col-md-12">
                            <div class="photo-upload-container text-center">
                                <div class="photo-preview" id="photoPreview">
                                    <i class="fas fa-user fa-4x text-muted"></i>
                                </div>
                                <div class="mt-2">
                                    <label class="btn btn-outline-primary btn-sm" for="photoInput">
                                        <i class="fas fa-camera me-1"></i> Upload Photo
                                    </label>
                                    <input type="file" name="photo" id="photoInput" accept="image/*" style="display: none;" onchange="previewPhoto(event)">
                                    <span class="text-muted small">(JPG, PNG, GIF - Max 2MB)</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Enrollment Number *</label>
                            <input type="text" name="enrollment_no" class="form-control" placeholder="Enter enrollment number" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Student Name *</label>
                            <input type="text" name="name" class="form-control" placeholder="Enter student name" required>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Father's Name</label>
                            <input type="text" name="father_name" class="form-control" placeholder="Enter father's name">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Mother's Name</label>
                            <input type="text" name="mother_name" class="form-control" placeholder="Enter mother's name">
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Date of Birth</label>
                            <input type="date" name="dob" class="form-control">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Gender</label>
                            <select name="gender" class="form-select">
                                <option value="">Select Gender</option>
                                <option value="Male">Male</option>
                                <option value="Female">Female</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Course *</label>
                            <select name="course" class="form-select" id="courseSelect" required onchange="updateFees()">
                                <option value="">Select Course</option>
                                <?php foreach ($courses_list as $course => $fee): ?>
                                    <option value="<?php echo $course; ?>" data-fee="<?php echo $fee; ?>">
                                        <?php echo $course; ?> - ₹<?php echo number_format($fee); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Batch Time</label>
                            <input type="text" name="batch_time" class="form-control" placeholder="e.g., Morning 10:00 AM">
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Mobile Number *</label>
                            <input type="text" name="mobile" class="form-control" placeholder="Enter mobile number" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Admission Date *</label>
                            <input type="date" name="admission_date" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Total Fees (₹) *</label>
                            <input type="number" name="fees" id="feesInput" class="form-control" placeholder="Enter total fees" required>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Address</label>
                        <textarea name="address" class="form-control" rows="2" placeholder="Enter address"></textarea>
                    </div>
                    
                    <div class="text-end">
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-save me-2"></i>Submit Admission
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="card card-custom">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0"><i class="fas fa-rupee-sign me-2"></i>Course Fees</h5>
            </div>
            <div class="card-body p-0">
                <table class="table table-sm mb-0">
                    <thead>
                        <tr>
                            <th>Course</th>
                            <th class="text-end">Fees</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($courses_list as $course => $fee): ?>
                            <tr>
                                <td><?php echo $course; ?></td>
                                <td class="text-end">₹<?php echo number_format($fee); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<style>
.photo-upload-container {
    padding: 20px;
    background: #f8f9fa;
    border-radius: 10px;
    border: 2px dashed #dee2e6;
}
.photo-preview {
    width: 120px;
    height: 120px;
    border-radius: 50%;
    background: #e9ecef;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    border: 3px solid #dee2e6;
}
.photo-preview img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}
</style>

<script>
function updateFees() {
    var select = document.getElementById('courseSelect');
    var selectedOption = select.options[select.selectedIndex];
    var fee = selectedOption.getAttribute('data-fee');
    if (fee) {
        document.getElementById('feesInput').value = fee;
    }
}

function previewPhoto(event) {
    var reader = new FileReader();
    reader.onload = function() {
        var output = document.getElementById('photoPreview');
        output.innerHTML = '<img src="' + reader.result + '" alt="Student Photo">';
    }
    reader.readAsDataURL(event.target.files[0]);
}
</script>

<?php include 'includes/footer.php'; ?>
