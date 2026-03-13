<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit();
}

$page_title = "Add Fee - DCTI Admin";
include 'db.php';

$message = '';
$sms_status = '';

// Get user info for filtering
$user_role = $_SESSION['user']['role'];
$username = $_SESSION['user']['username'];

// Build filter for students based on role
$students_filter = "";
if ($user_role === 'franchise' && isset($_SESSION['franchise_id'])) {
    // Franchise users can only see their own students using franchise_id
    $franchise_id = $_SESSION['franchise_id'];
    $students_filter = "WHERE franchise_id = $franchise_id";
}

// Get all students for dropdown (filtered by franchise)
$students_result = mysqli_query($conn, "SELECT id, name, course, mobile FROM students $students_filter ORDER BY name");

// Function to send SMS
function sendSMS($phone, $msg) {
    // Clean phone number
    $phone = preg_replace('/[^0-9]/', '', $phone);
    if (strlen($phone) == 10) {
        $phone = '91' . $phone;
    }
    
    // Using Fast2SMS API - Replace with your API key
    $api_key = '7YyzdAUacl3GMVBPwNJfsjXih6g8Kurx1DmSWtvT2nOoke9p0Q6iZABOrjUDTgLIHPnv38Qsf9atyVYC';
    
    $curl = curl_init();
    curl_setopt_array($curl, array(
        CURLOPT_URL => "https://www.fast2sms.com/dev/bulkV2?authorization=$api_key&message=" . urlencode($msg) . "&language=english&route=q&numbers=$phone",
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => "",
        CURLOPT_TIMEOUT => 30,
        CURLOPT_SSL_VERIFYHOST => 0,
        CURLOPT_SSL_VERIFYPEER => 0,
    ));
    $response = curl_exec($curl);
    $err = curl_error($curl);
    curl_close($curl);
    
    return $err ? ['success' => false, 'error' => $err] : ['success' => true];
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $student_id = intval($_POST['student_id']);
    $amount = floatval($_POST['amount']);
    $payment_date = $_POST['payment_date'];
    $payment_mode = $_POST['payment_mode'];
    $remark = $_POST['remark'];
    $send_sms = isset($_POST['send_sms']) ? true : false;
    $received_by = $_SESSION['user']['username'];
    
    // Get student details
    $result = mysqli_query($conn, "SELECT name, mobile, course FROM students WHERE id = $student_id");
    $student = mysqli_fetch_assoc($result);
    $student_name = $student['name'];
    $student_mobile = $student['mobile'];
    $student_course = $student['course'];
    
    $stmt = mysqli_prepare($conn, "INSERT INTO payments (student_id, student_name, amount, payment_date, payment_mode, remark, received_by) VALUES (?, ?, ?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "isdssss", $student_id, $student_name, $amount, $payment_date, $payment_mode, $remark, $received_by);
    
    if (mysqli_stmt_execute($stmt)) {
        // Send SMS if option checked
        if ($send_sms && !empty($student_mobile)) {
            $sms_msg = "Dear $student_name, Rs. $amount has been received for $student_course course at DCTI. Payment Mode: $payment_mode. Thank you!";
            
            // Show preview (uncomment below for actual SMS)
            // $sms_result = sendSMS($student_mobile, $sms_msg);
            $sms_status = '<div class="alert alert-info mt-2">
                <i class="fas fa-mobile-alt me-2"></i>
                <strong>SMS Preview - Would be sent to:</strong> ' . $student_mobile . '<br>
                <strong>Message:</strong> ' . $sms_msg . '
                <br><small class="text-muted">(Configure Fast2SMS API key in add_fee.php for actual delivery)</small>
            </div>';
        }
        
        $message = '<div class="alert alert-success">Fee payment recorded successfully!</div>';
    } else {
        $message = '<div class="alert alert-danger">Error recording payment.</div>';
    }
}

// Get stats for quick info (filtered by franchise)
$students_count_filter = $students_filter ? str_replace('WHERE', 'AND', $students_filter) : "";
$total_students_result = mysqli_query($conn, "SELECT COUNT(*) FROM students $students_filter");
$total_students = mysqli_fetch_row($total_students_result)[0];

$payments_filter_stats = "";
if ($user_role === 'franchise' && isset($_SESSION['franchise_id'])) {
    $franchise_id = $_SESSION['franchise_id'];
    $payments_filter_stats = "JOIN students s ON p.student_id = s.id WHERE s.franchise_id = $franchise_id";
}
$total_collected_result = mysqli_query($conn, "SELECT COALESCE(SUM(amount),0) FROM payments $payments_filter_stats");
$total_collected = mysqli_fetch_row($total_collected_result)[0];
?>

<?php include 'includes/header.php'; ?>
<?php include 'includes/sidebar.php'; ?>

<div class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">
            <i class="fas fa-money-bill-wave me-2 text-success"></i>
            Add Fee Payment
        </h2>
    </div>

    <?php echo $message; ?>

    <div class="row">
        <div class="col-lg-8">
            <div class="card card-custom">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0">Payment Details</h5>
                </div>
                <div class="card-body">
                    <form method="POST">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Select Student *</label>
                                <select name="student_id" class="form-select" required>
                                    <option value="">Choose Student</option>
                                    <?php while ($student = mysqli_fetch_assoc($students_result)): ?>
                                        <option value="<?php echo $student['id']; ?>">
                                            <?php echo htmlspecialchars($student['name'] . ' - ' . $student['course']); ?>
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Amount (₹) *</label>
                                <input type="number" name="amount" class="form-control" placeholder="Enter amount" required>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Payment Date *</label>
                                <input type="date" name="payment_date" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Payment Mode *</label>
                                <select name="payment_mode" class="form-select" required>
                                    <option value="Cash">Cash</option>
                                    <option value="UPI">UPI</option>
                                    <option value="Online">Online Transfer</option>
                                    <option value="Card">Debit/Credit Card</option>
                                    <option value="Cheque">Cheque</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Remark</label>
                            <textarea name="remark" class="form-control" rows="2" placeholder="Optional remark"></textarea>
                        </div>
                        
                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" id="send_sms" name="send_sms" value="1">
                            <label class="form-check-label" for="send_sms">
                                <i class="fas fa-sms me-1"></i> Send SMS to Student
                            </label>
                        </div>
                        
                        <?php if ($sms_status): ?>
                            <?php echo $sms_status; ?>
                        <?php endif; ?>
                        
                        <div class="text-end">
                            <button type="submit" class="btn btn-primary-custom text-white">
                                <i class="fas fa-save me-2"></i>Submit Payment
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="col-lg-4">
            <div class="card card-custom">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0">Quick Info</h5>
                </div>
                <div class="card-body">
                    <p class="text-muted mb-2">Total Students: <strong><?php echo $total_students; ?></strong></p>
                    <p class="text-muted mb-2">Total Collected: <strong>₹<?php echo number_format($total_collected); ?></strong></p>
                    <hr>
                    <small class="text-muted">Payment modes supported: Cash, UPI, Online Transfer, Card, Cheque</small>
                    <hr>
                    <small class="text-info"><i class="fas fa-info-circle"></i> Check "Send SMS" to notify student via SMS</small>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
