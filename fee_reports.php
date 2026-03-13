<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit();
}

$page_title = "Fee Reports - DCTI Admin";
include 'db.php';

// Get user info for filtering
$user_role = $_SESSION['user']['role'];
$username = $_SESSION['user']['username'];

// Handle delete - only allow franchise to delete their own payments
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    
    // Check permission - franchise can only delete their own payments
    if ($user_role === 'franchise') {
        $check = mysqli_query($conn, "SELECT received_by FROM payments WHERE id = $id");
        if ($row = mysqli_fetch_assoc($check)) {
            if ($row['received_by'] != $username) {
                $_SESSION['message'] = 'You can only delete your own payment records!';
                $_SESSION['message_type'] = 'danger';
                header('Location: fee_reports.php');
                exit();
            }
        }
    }
    
    mysqli_query($conn, "DELETE FROM payments WHERE id = $id");
    $_SESSION['message'] = 'Payment deleted successfully!';
    $_SESSION['message_type'] = 'success';
    header('Location: fee_reports.php');
    exit();
}

// Get filter values
$student_filter = isset($_GET['student']) ? $_GET['student'] : '';
$date_from = isset($_GET['date_from']) ? $_GET['date_from'] : '';
$date_to = isset($_GET['date_to']) ? $_GET['date_to'] : '';

// Build query with franchise filter
$query = "SELECT * FROM payments WHERE 1=1";

// Add franchise filter - franchise users only see their own payments
if ($user_role === 'franchise') {
    $query .= " AND received_by = '$username'";
}

if ($student_filter) {
    $query .= " AND (student_name LIKE '%$student_filter%' OR student_id = '$student_filter')";
}
if ($date_from) {
    $query .= " AND payment_date >= '$date_from'";
}
if ($date_to) {
    $query .= " AND payment_date <= '$date_to'";
}
$query .= " ORDER BY payment_date DESC";

$payments = mysqli_query($conn, $query);

// Get totals with franchise filter
$total_query = "SELECT COALESCE(SUM(amount), 0) as total FROM payments WHERE 1=1";
if ($user_role === 'franchise') {
    $total_query .= " AND received_by = '$username'";
}
if ($student_filter) {
    $total_query .= " AND (student_name LIKE '%$student_filter%' OR student_id = '$student_filter')";
}
if ($date_from) {
    $total_query .= " AND payment_date >= '$date_from'";
}
if ($date_to) {
    $total_query .= " AND payment_date <= '$date_to'";
}

$result = mysqli_query($conn, $total_query);
$row = mysqli_fetch_assoc($result);
$total_collected = $row['total'];

// Count rows
$num_payments = mysqli_num_rows($payments);

// Get all students for dropdown
$students_result = mysqli_query($conn, "SELECT id, name FROM students ORDER BY name");

// Handle update
if (isset($_POST['update_payment'])) {
    $id = intval($_POST['id']);
    $student_id = intval($_POST['student_id']);
    $amount = floatval($_POST['amount']);
    $payment_date = $_POST['payment_date'];
    $payment_mode = $_POST['payment_mode'];
    $remark = $_POST['remark'];
    
    // Get student name
    $result = mysqli_query($conn, "SELECT name FROM students WHERE id = $student_id");
    $student = mysqli_fetch_assoc($result);
    $student_name = $student['name'];
    
    $stmt = mysqli_prepare($conn, "UPDATE payments SET student_id=?, student_name=?, amount=?, payment_date=?, payment_mode=?, remark=? WHERE id=?");
    mysqli_stmt_bind_param($stmt, "isdsssi", $student_id, $student_name, $amount, $payment_date, $payment_mode, $remark, $id);
    mysqli_stmt_execute($stmt);
    
    header('Location: fee_reports.php');
    exit();
}

$payment_modes = ['Cash', 'UPI', 'Online', 'Card', 'Cheque'];
?>

<?php include 'includes/header.php'; ?>
<?php include 'includes/sidebar.php'; ?>

<!-- Edit Modal -->
<div class="modal fade" id="editModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Payment</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" id="editForm">
                <div class="modal-body">
                    <input type="hidden" name="id" id="edit_id">
                    <div class="mb-3">
                        <label class="form-label">Student</label>
                        <select name="student_id" id="edit_student_id" class="form-select" required>
                            <?php 
                            $students_result = mysqli_query($conn, "SELECT id, name FROM students ORDER BY name");
                            while ($student = mysqli_fetch_assoc($students_result)): ?>
                                <option value="<?php echo $student['id']; ?>"><?php echo htmlspecialchars($student['name']); ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Amount (₹)</label>
                        <input type="number" name="amount" id="edit_amount" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Payment Date</label>
                        <input type="date" name="payment_date" id="edit_date" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Payment Mode</label>
                        <select name="payment_mode" id="edit_mode" class="form-select" required>
                            <?php foreach ($payment_modes as $mode): ?>
                                <option value="<?php echo $mode; ?>"><?php echo $mode; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Remark</label>
                        <textarea name="remark" id="edit_remark" class="form-control" rows="2"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="update_payment" class="btn btn-primary">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Alert Messages -->
<?php if (isset($_SESSION['message'])): ?>
    <div class="alert alert-<?php echo $_SESSION['message_type']; ?> alert-dismissible fade show" role="alert">
        <i class="fas fa-<?php echo $_SESSION['message_type'] == 'success' ? 'check-circle' : 'exclamation-circle'; ?> me-2"></i>
        <?php echo $_SESSION['message']; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php unset($_SESSION['message'], $_SESSION['message_type']); ?>
<?php endif; ?>

<div class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">
            <i class="fas fa-file-invoice-dollar me-2 text-success"></i>
            Fee Reports
        </h2>
        <button class="btn btn-success" onclick="window.print()">
            <i class="fas fa-print me-2"></i>Print
        </button>
    </div>

    <!-- Summary Cards -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card card-custom stat-card green">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="mb-1 opacity-75">Total Collected</p>
                        <div class="stat-number">₹<?php echo number_format($total_collected, 0); ?></div>
                    </div>
                    <div class="stat-icon">
                        <i class="fas fa-money-bill-wave"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-custom stat-card blue">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="mb-1 opacity-75">Total Transactions</p>
                        <div class="stat-number"><?php echo $num_payments; ?></div>
                    </div>
                    <div class="stat-icon">
                        <i class="fas fa-receipt"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="card card-custom mb-4">
        <div class="card-body">
            <form method="GET" class="row g-3">
                <div class="col-md-3">
                    <input type="text" name="student" class="form-control" placeholder="Student name or ID" value="<?php echo htmlspecialchars($student_filter); ?>">
                </div>
                <div class="col-md-3">
                    <input type="date" name="date_from" class="form-control" placeholder="From Date" value="<?php echo $date_from; ?>">
                </div>
                <div class="col-md-3">
                    <input type="date" name="date_to" class="form-control" placeholder="To Date" value="<?php echo $date_to; ?>">
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-primary-custom w-100">
                        <i class="fas fa-filter me-2"></i>Filter
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Payments Table -->
    <div class="card card-custom">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Student Name</th>
                            <th>Amount</th>
                            <th>Payment Date</th>
                            <th>Mode</th>
                            <th>Received By</th>
                            <th>Remark</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($num_payments > 0): ?>
                            <?php while ($payment = mysqli_fetch_assoc($payments)): ?>
                                <tr>
                                    <td><?php echo $payment['id']; ?></td>
                                    <td>
                                        <div class="fw-bold"><?php echo htmlspecialchars($payment['student_name']); ?></div>
                                    </td>
                                    <td class="text-success fw-bold">₹<?php echo number_format($payment['amount'], 0); ?></td>
                                    <td><?php echo date('d M Y', strtotime($payment['payment_date'])); ?></td>
                                    <td>
                                        <span class="badge bg-info badge-custom">
                                            <?php echo htmlspecialchars($payment['payment_mode']); ?>
                                        </span>
                                    </td>
                                    <td><?php echo htmlspecialchars($payment['received_by']); ?></td>
                                    <td><?php echo htmlspecialchars($payment['remark'] ?? '-'); ?></td>
                                    <td>
                                        <button class="btn btn-sm btn-primary" onclick="editPayment(<?php echo $payment['id']; ?>, <?php echo $payment['student_id']; ?>, <?php echo $payment['amount']; ?>, '<?php echo $payment['payment_date']; ?>', '<?php echo $payment['payment_mode']; ?>', '<?php echo addslashes($payment['remark'] ?? ''); ?>')">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <a href="fee_reports.php?delete=<?php echo $payment['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this payment?')">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="8" class="text-center py-4 text-muted">
                                    No payment records found.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
function editPayment(id, studentId, amount, date, mode, remark) {
    document.getElementById('edit_id').value = id;
    document.getElementById('edit_student_id').value = studentId;
    document.getElementById('edit_amount').value = amount;
    document.getElementById('edit_date').value = date;
    document.getElementById('edit_mode').value = mode;
    document.getElementById('edit_remark').value = remark;
    
    var modal = new bootstrap.Modal(document.getElementById('editModal'));
    modal.show();
}
</script>

<?php include 'includes/footer.php'; ?>
