<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit();
}

$page_title = "Expense Reports - DCTI Admin";
include 'db.php';

// Get user info for filtering
$user_role = $_SESSION['user']['role'];
$username = $_SESSION['user']['username'];

// Handle delete - only allow franchise to delete their own expenses
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    
    // Check permission - franchise can only delete their own expenses
    if ($user_role === 'franchise') {
        $check = mysqli_query($conn, "SELECT paid_by FROM expenses WHERE id = $id");
        if ($row = mysqli_fetch_assoc($check)) {
            if ($row['paid_by'] != $username) {
                $_SESSION['message'] = 'You can only delete your own expense records!';
                $_SESSION['message_type'] = 'danger';
                header('Location: expense_reports.php');
                exit();
            }
        }
    }
    
    mysqli_query($conn, "DELETE FROM expenses WHERE id = $id");
    $_SESSION['message'] = 'Expense deleted successfully!';
    $_SESSION['message_type'] = 'success';
    header('Location: expense_reports.php');
    exit();
}

// Get filter values
$type_filter = isset($_GET['type']) ? $_GET['type'] : '';
$date_from = isset($_GET['date_from']) ? $_GET['date_from'] : '';
$date_to = isset($_GET['date_to']) ? $_GET['date_to'] : '';

// Build query with franchise filter
$query = "SELECT * FROM expenses WHERE 1=1";

// Add franchise filter - franchise users only see their own expenses
if ($user_role === 'franchise') {
    $query .= " AND paid_by = '$username'";
}

if ($type_filter) {
    $query .= " AND expense_type = '$type_filter'";
}
if ($date_from) {
    $query .= " AND expense_date >= '$date_from'";
}
if ($date_to) {
    $query .= " AND expense_date <= '$date_to'";
}
$query .= " ORDER BY expense_date DESC";

$expenses = mysqli_query($conn, $query);

// Get totals with franchise filter
$total_query = "SELECT COALESCE(SUM(amount), 0) as total FROM expenses WHERE 1=1";
if ($user_role === 'franchise') {
    $total_query .= " AND paid_by = '$username'";
}
if ($type_filter) {
    $total_query .= " AND expense_type = '$type_filter'";
}
if ($date_from) {
    $total_query .= " AND expense_date >= '$date_from'";
}
if ($date_to) {
    $total_query .= " AND expense_date <= '$date_to'";
}

$result = mysqli_query($conn, $total_query);
$row = mysqli_fetch_assoc($result);
$total_expenses = $row['total'];

// Count rows
$num_expenses = mysqli_num_rows($expenses);

$expense_types = ['Rent', 'Electricity', 'Internet', 'Salary', 'Stationery', 'Maintenance', 'Marketing', 'Transport', 'Miscellaneous'];

// Handle update
if (isset($_POST['update_expense'])) {
    $id = intval($_POST['id']);
    $expense_type = $_POST['expense_type'];
    $amount = floatval($_POST['amount']);
    $expense_date = $_POST['expense_date'];
    $description = $_POST['description'];
    
    $stmt = mysqli_prepare($conn, "UPDATE expenses SET expense_type=?, amount=?, expense_date=?, description=? WHERE id=?");
    mysqli_stmt_bind_param($stmt, "sdssi", $expense_type, $amount, $expense_date, $description, $id);
    mysqli_stmt_execute($stmt);
    
    header('Location: expense_reports.php');
    exit();
}
?>

<?php include 'includes/header.php'; ?>
<?php include 'includes/sidebar.php'; ?>

<!-- Edit Modal -->
<div class="modal fade" id="editModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Expense</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" id="editForm">
                <div class="modal-body">
                    <input type="hidden" name="id" id="edit_id">
                    <div class="mb-3">
                        <label class="form-label">Expense Type</label>
                        <select name="expense_type" id="edit_type" class="form-select" required>
                            <?php foreach ($expense_types as $type): ?>
                                <option value="<?php echo $type; ?>"><?php echo $type; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Amount (₹)</label>
                        <input type="number" name="amount" id="edit_amount" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Date</label>
                        <input type="date" name="expense_date" id="edit_date" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" id="edit_description" class="form-control" rows="2"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="update_expense" class="btn btn-primary">Update</button>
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
            <i class="fas fa-receipt me-2 text-danger"></i>
            Expense Reports
        </h2>
        <button class="btn btn-danger" onclick="window.print()">
            <i class="fas fa-print me-2"></i>Print
        </button>
    </div>

    <!-- Summary Cards -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card card-custom stat-card red">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="mb-1 opacity-75">Total Expenses</p>
                        <div class="stat-number">₹<?php echo number_format($total_expenses, 0); ?></div>
                    </div>
                    <div class="stat-icon">
                        <i class="fas fa-minus-circle"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-custom stat-card blue">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="mb-1 opacity-75">Total Transactions</p>
                        <div class="stat-number"><?php echo $num_expenses; ?></div>
                    </div>
                    <div class="stat-icon">
                        <i class="fas fa-list"></i>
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
                    <select name="type" class="form-select">
                        <option value="">All Types</option>
                        <option value="Rent" <?php echo ($type_filter == 'Rent') ? 'selected' : ''; ?>>Rent</option>
                        <option value="Electricity" <?php echo ($type_filter == 'Electricity') ? 'selected' : ''; ?>>Electricity</option>
                        <option value="Internet" <?php echo ($type_filter == 'Internet') ? 'selected' : ''; ?>>Internet</option>
                        <option value="Salary" <?php echo ($type_filter == 'Salary') ? 'selected' : ''; ?>>Salary</option>
                        <option value="Stationery" <?php echo ($type_filter == 'Stationery') ? 'selected' : ''; ?>>Stationery</option>
                        <option value="Maintenance" <?php echo ($type_filter == 'Maintenance') ? 'selected' : ''; ?>>Maintenance</option>
                    </select>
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

    <!-- Expenses Table -->
    <div class="card card-custom">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Type</th>
                            <th>Amount</th>
                            <th>Date</th>
                            <th>Description</th>
                            <th>Paid By</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($num_expenses > 0): ?>
                            <?php while ($expense = mysqli_fetch_assoc($expenses)): ?>
                                <tr>
                                    <td><?php echo $expense['id']; ?></td>
                                    <td>
                                        <span class="badge bg-danger badge-custom">
                                            <?php echo htmlspecialchars($expense['expense_type']); ?>
                                        </span>
                                    </td>
                                    <td class="text-danger fw-bold">₹<?php echo number_format($expense['amount'], 0); ?></td>
                                    <td><?php echo date('d M Y', strtotime($expense['expense_date'])); ?></td>
                                    <td><?php echo htmlspecialchars($expense['description'] ?? '-'); ?></td>
                                    <td><?php echo htmlspecialchars($expense['paid_by']); ?></td>
                                    <td>
                                        <button class="btn btn-sm btn-primary" onclick="editExpense(<?php echo $expense['id']; ?>, '<?php echo $expense['expense_type']; ?>', <?php echo $expense['amount']; ?>, '<?php echo $expense['expense_date']; ?>', '<?php echo addslashes($expense['description'] ?? ''); ?>')">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <a href="expense_reports.php?delete=<?php echo $expense['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this expense?')">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">
                                    No expense records found.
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
function editExpense(id, type, amount, date, description) {
    document.getElementById('edit_id').value = id;
    document.getElementById('edit_type').value = type;
    document.getElementById('edit_amount').value = amount;
    document.getElementById('edit_date').value = date;
    document.getElementById('edit_description').value = description;
    
    var modal = new bootstrap.Modal(document.getElementById('editModal'));
    modal.show();
}
</script>

<?php include 'includes/footer.php'; ?>
