<?php
session_start();
if (!isset($_SESSION['user'])) {
    http_response_code(401);
    exit('Unauthorized');
}

include 'db.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

$result = mysqli_query($conn, "SELECT * FROM students WHERE id = $id");
$student = mysqli_fetch_assoc($result);

if ($student):
?>
<form action="update_student.php" method="POST">
    <input type="hidden" name="id" value="<?php echo $student['id']; ?>">
    
    <div class="row">
        <div class="col-md-6 mb-3">
            <label class="form-label">Student Name</label>
            <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($student['name']); ?>" required>
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label">Father's Name</label>
            <input type="text" name="father_name" class="form-control" value="<?php echo htmlspecialchars($student['father_name']); ?>">
        </div>
    </div>
    
    <div class="row">
        <div class="col-md-6 mb-3">
            <label class="form-label">Course</label>
            <select name="course" class="form-select" required>
                <?php $courses = ['CCC', 'BCC', 'DCA', 'ADCA', 'Tally Prime', 'MS Office', 'Web Development', 'Graphic Design']; ?>
                <?php foreach ($courses as $course): ?>
                    <option value="<?php echo $course; ?>" <?php echo ($student['course'] == $course) ? 'selected'; ?>>
                        <?php echo $course; ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label">Mobile Number</label>
            <input type="text" name="mobile" class="form-control" value="<?php echo htmlspecialchars($student['mobile']); ?>">
        </div>
    </div>
    
    <div class="mb-3">
        <label class="form-label">Address</label>
        <textarea name="address" class="form-control" rows="2"><?php echo htmlspecialchars($student['address']); ?></textarea>
    </div>
    
    <div class="row">
        <div class="col-md-6 mb-3">
            <label class="form-label">Admission Date</label>
            <input type="date" name="admission_date" class="form-control" value="<?php echo $student['admission_date']; ?>">
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label">Total Fees (₹)</label>
            <input type="number" name="fees" class="form-control" value="<?php echo $student['fees']; ?>">
        </div>
    </div>
    
    <div class="text-end">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-primary">Update Student</button>
    </div>
</form>
<?php else: ?>
<p class="text-danger">Student not found.</p>
<?php endif; ?>
