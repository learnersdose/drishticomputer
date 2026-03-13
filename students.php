<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit();
}

$page_title = "Manage Students - DCTI Admin";
include 'db.php';

$message = '';
$message_type = '';

// Get user info for filtering
$user_role = $_SESSION['user']['role'];
$username = $_SESSION['user']['username'];

// Check if user is franchise - they can only edit/delete their own students
$can_edit_all = ($user_role === 'superadmin' || $user_role === 'admin');

// Handle delete action
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    
    // Check permission - franchise can only delete their own students
    if (!$can_edit_all) {
        $check = mysqli_query($conn, "SELECT admitted_by FROM students WHERE id = $id");
        if ($row = mysqli_fetch_assoc($check)) {
            if ($row['admitted_by'] != $username) {
                $message = 'You can only delete your own students!';
                $message_type = 'danger';
                unset($_GET['delete']);
            }
        }
    }
    
    if (!isset($message) || $message_type !== 'danger') {
        // Get photo path to delete file
        $result = mysqli_query($conn, "SELECT photo FROM students WHERE id = $id");
        if ($row = mysqli_fetch_assoc($result)) {
            if ($row['photo'] && file_exists($row['photo'])) {
                unlink($row['photo']);
            }
        }
        mysqli_query($conn, "DELETE FROM students WHERE id = $id");
        $message = 'Student deleted successfully!';
        $message_type = 'success';
    }
}

// Handle update action
if (isset($_POST['update_student'])) {
    $id = intval($_POST['id']);
    
    // Check permission - franchise can only update their own students
    if (!$can_edit_all) {
        $check = mysqli_query($conn, "SELECT admitted_by FROM students WHERE id = $id");
        if ($row = mysqli_fetch_assoc($check)) {
            if ($row['admitted_by'] != $username) {
                $message = 'You can only edit your own students!';
                $message_type = 'danger';
                unset($_POST['update_student']);
            }
        }
    }
    
    if (isset($_POST['update_student'])) {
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
        
        // Handle photo upload
        $photo_update = '';
        if (isset($_FILES['photo']) && $_FILES['photo']['error'] == 0) {
            $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
            $file_type = $_FILES['photo']['type'];
            
            if (in_array($file_type, $allowed_types)) {
                // Delete old photo
                $result = mysqli_query($conn, "SELECT photo FROM students WHERE id = $id");
                if ($row = mysqli_fetch_assoc($result)) {
                    if ($row['photo'] && file_exists($row['photo'])) {
                        unlink($row['photo']);
                    }
                }
                
                $file_ext = pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION);
                $photo_filename = $enrollment_no . '_' . time() . '.' . $file_ext;
                $photo_path = 'uploads/students/' . $photo_filename;
                
                if (move_uploaded_file($_FILES['photo']['tmp_name'], $photo_path)) {
                    $photo_update = ", photo = '$photo_path'";
                }
            }
        }
        
        $stmt = mysqli_prepare($conn, "UPDATE students SET enrollment_no=?, name=?, father_name=?, mother_name=?, dob=?, gender=?, course=?, batch_time=?, mobile=?, address=?, admission_date=?, fees=? WHERE id=?");
        mysqli_stmt_bind_param($stmt, "sssssssssssdi", $enrollment_no, $name, $father_name, $mother_name, $dob, $gender, $course, $batch_time, $mobile, $address, $admission_date, $fees, $id);
        
        if (mysqli_stmt_execute($stmt)) {
            // Update photo if uploaded
            if ($photo_update) {
                mysqli_query($conn, "UPDATE students SET photo = '$photo_path' WHERE id = $id");
            }
            $message = 'Student updated successfully!';
            $message_type = 'success';
        } else {
            $message = 'Error updating student.';
            $message_type = 'danger';
        }
    }
}

// Get search query
$search = isset($_GET['search']) ? $_GET['search'] : '';
$course_filter = isset($_GET['course']) ? $_GET['course'] : '';

// Build query with franchise filter
$query = "SELECT * FROM students WHERE 1=1";

// Add franchise filter for franchise users (data isolation)
if ($user_role === 'franchise' && isset($_SESSION['franchise_id'])) {
    $franchise_id = $_SESSION['franchise_id'];
    $query .= " AND franchise_id = $franchise_id";
}

if ($search) {
    $query .= " AND (name LIKE '%$search%' OR mobile LIKE '%$search%' OR father_name LIKE '%$search%')";
}
if ($course_filter) {
    $query .= " AND course = '$course_filter'";
}
$query .= " ORDER BY created_at DESC";

$students = mysqli_query($conn, $query);

// Get unique courses for filter
$courses = [];
$result = mysqli_query($conn, "SELECT DISTINCT course FROM students ORDER BY course");
while ($row = mysqli_fetch_assoc($result)) {
    $courses[] = $row['course'];
}

// Get student for editing if edit_id is set
$edit_student = null;
if (isset($_GET['edit_id'])) {
    $edit_id = intval($_GET['edit_id']);
    $result = mysqli_query($conn, "SELECT * FROM students WHERE id = $edit_id");
    $edit_student = mysqli_fetch_assoc($result);
}

// All courses list for dropdown
$all_courses = ['CCC', 'BCC', 'DCA', 'ADCA', 'Tally Prime', 'MS Office', 'Web Development', 'Graphic Design', 'Python', 'Java', 'Digital Marketing'];
?>

<?php include 'includes/header.php'; ?>

<!-- Page Header -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0">
        <i class="fas fa-users me-2 text-primary"></i>
        Manage Students
    </h2>
    <a href="admission.php" class="btn btn-primary-custom text-white">
        <i class="fas fa-plus me-2"></i>Add Student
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

<!-- Search and Filter -->
<div class="card card-custom mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-5">
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-search"></i></span>
                    <input type="text" name="search" class="form-control" 
                           placeholder="Search by name, mobile, father name..." 
                           value="<?php echo htmlspecialchars($search); ?>">
                </div>
            </div>
            <div class="col-md-4">
                <select name="course" class="form-select">
                    <option value="">All Courses</option>
                    <?php foreach ($courses as $c): ?>
                        <option value="<?php echo $c; ?>" 
                                <?php echo ($course_filter == $c) ? 'selected' : ''; ?>>
                            <?php echo $c; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary-custom w-100">
                    <i class="fas fa-filter me-2"></i>Filter
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Student Form (shown when editing) -->
<?php if ($edit_student): ?>
<div class="card card-custom mb-4 border-warning">
    <div class="card-header bg-warning bg-opacity-10 py-3">
        <h5 class="mb-0"><i class="fas fa-edit me-2"></i>Edit Student - <?php echo htmlspecialchars($edit_student['name']); ?></h5>
    </div>
    <div class="card-body">
        <form method="POST" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?php echo $edit_student['id']; ?>">
            
            <!-- Photo Upload -->
            <div class="row mb-4">
                <div class="col-md-12">
                    <div class="photo-upload-container text-center">
                        <div class="photo-preview" id="editPhotoPreview">
                            <?php if ($edit_student['photo'] && file_exists($edit_student['photo'])): ?>
                                <img src="<?php echo $edit_student['photo']; ?>" alt="Student Photo">
                            <?php else: ?>
                                <i class="fas fa-user fa-4x text-muted"></i>
                            <?php endif; ?>
                        </div>
                        <div class="mt-2">
                            <label class="btn btn-outline-primary btn-sm" for="editPhotoInput">
                                <i class="fas fa-camera me-1"></i> Change Photo
                            </label>
                            <input type="file" name="photo" id="editPhotoInput" accept="image/*" style="display: none;" onchange="previewEditPhoto(event)">
                            <span class="text-muted small">(JPG, PNG, GIF - Max 2MB)</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Enrollment Number</label>
                    <input type="text" name="enrollment_no" class="form-control" value="<?php echo htmlspecialchars($edit_student['enrollment_no'] ?? ''); ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Student Name *</label>
                    <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($edit_student['name']); ?>" required>
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Father's Name</label>
                    <input type="text" name="father_name" class="form-control" value="<?php echo htmlspecialchars($edit_student['father_name'] ?? ''); ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Mother's Name</label>
                    <input type="text" name="mother_name" class="form-control" value="<?php echo htmlspecialchars($edit_student['mother_name'] ?? ''); ?>">
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Date of Birth</label>
                    <input type="date" name="dob" class="form-control" value="<?php echo $edit_student['dob'] ?? ''; ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Gender</label>
                    <select name="gender" class="form-select">
                        <option value="">Select Gender</option>
                        <option value="Male" <?php echo ($edit_student['gender'] ?? '') == 'Male' ? 'selected' : ''; ?>>Male</option>
                        <option value="Female" <?php echo ($edit_student['gender'] ?? '') == 'Female' ? 'selected' : ''; ?>>Female</option>
                        <option value="Other" <?php echo ($edit_student['gender'] ?? '') == 'Other' ? 'selected' : ''; ?>>Other</option>
                    </select>
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Course *</label>
                    <select name="course" class="form-select" required>
                        <?php foreach ($all_courses as $c): ?>
                            <option value="<?php echo $c; ?>" <?php echo ($edit_student['course'] == $c) ? 'selected' : ''; ?>>
                                <?php echo $c; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Batch Time</label>
                    <input type="text" name="batch_time" class="form-control" value="<?php echo htmlspecialchars($edit_student['batch_time'] ?? ''); ?>">
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Mobile Number</label>
                    <input type="text" name="mobile" class="form-control" value="<?php echo htmlspecialchars($edit_student['mobile'] ?? ''); ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Admission Date</label>
                    <input type="date" name="admission_date" class="form-control" value="<?php echo $edit_student['admission_date']; ?>">
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Total Fees (₹)</label>
                    <input type="number" name="fees" class="form-control" value="<?php echo $edit_student['fees']; ?>">
                </div>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Address</label>
                <textarea name="address" class="form-control" rows="2"><?php echo htmlspecialchars($edit_student['address'] ?? ''); ?></textarea>
            </div>
            
            <div class="d-flex gap-2">
                <button type="submit" name="update_student" class="btn btn-success">
                    <i class="fas fa-save me-2"></i>Update Student
                </button>
                <a href="students.php" class="btn btn-secondary">
                    <i class="fas fa-times me-2"></i>Cancel
                </a>
            </div>
        </form>
    </div>
</div>
<?php endif; ?>

<!-- Students Table -->
<div class="card card-custom">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Photo</th>
                        <th>Student Name</th>
                        <th>Father's Name</th>
                        <th>Course</th>
                        <th>Mobile</th>
                        <th>Fees</th>
                        <th>Admission Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($students) > 0): ?>
                        <?php while ($student = mysqli_fetch_assoc($students)): ?>
                            <tr>
                                <td>
                                    <?php if ($student['photo'] && file_exists($student['photo'])): ?>
                                        <img src="<?php echo $student['photo']; ?>" alt="Photo" class="student-photo-table">
                                    <?php else: ?>
                                        <div class="student-photo-placeholder">
                                            <i class="fas fa-user"></i>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="fw-bold"><?php echo htmlspecialchars($student['name']); ?></div>
                                    <small class="text-muted"><?php echo htmlspecialchars($student['address'] ?? ''); ?></small>
                                </td>
                                <td><?php echo htmlspecialchars($student['father_name'] ?? 'N/A'); ?></td>
                                <td>
                                    <span class="badge bg-primary badge-custom">
                                        <?php echo htmlspecialchars($student['course']); ?>
                                    </span>
                                </td>
                                <td><?php echo htmlspecialchars($student['mobile'] ?? 'N/A'); ?></td>
                                <td>₹<?php echo number_format($student['fees'], 0); ?></td>
                                <td><?php echo date('d M Y', strtotime($student['admission_date'])); ?></td>
                                <td>
                                    <a href="print_admission.php?id=<?php echo $student['id']; ?>" target="_blank" class="btn btn-sm btn-success" title="Print Admission Form">
                                        <i class="fas fa-print"></i>
                                    </a>
                                    <a href="students.php?edit_id=<?php echo $student['id']; ?>" class="btn btn-sm btn-info text-white" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <button class="btn btn-sm btn-danger" 
                                            onclick="deleteStudent(<?php echo $student['id']; ?>, '<?php echo htmlspecialchars($student['name']); ?>')" title="Delete">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="8" class="text-center py-4 text-muted">
                                <i class="fas fa-user-slash fa-3x mb-3 d-block"></i>
                                No students found.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
.student-photo-table {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    object-fit: cover;
    border: 2px solid #dee2e6;
}
.student-photo-placeholder {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: #e9ecef;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #adb5bd;
}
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

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title text-danger"><i class="fas fa-exclamation-triangle me-2"></i>Confirm Delete</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete <strong id="deleteStudentName"></strong>?</p>
                <p class="text-muted">This action cannot be undone.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <a href="#" id="confirmDeleteBtn" class="btn btn-danger">Delete</a>
            </div>
        </div>
    </div>
</div>

<script>
function deleteStudent(id, name) {
    document.getElementById('deleteStudentName').textContent = name;
    document.getElementById('confirmDeleteBtn').href = 'students.php?delete=' + id;
    var myModal = new bootstrap.Modal(document.getElementById('deleteModal'));
    myModal.show();
}

function previewEditPhoto(event) {
    var reader = new FileReader();
    reader.onload = function() {
        var output = document.getElementById('editPhotoPreview');
        output.innerHTML = '<img src="' + reader.result + '" alt="Student Photo">';
    }
    reader.readAsDataURL(event.target.files[0]);
}
</script>

<?php include 'includes/footer.php'; ?>
