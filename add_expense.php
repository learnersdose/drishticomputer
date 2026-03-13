<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit();
}

$page_title = "Add Expense - DCTI Admin";
include 'db.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $expense_type = $_POST['expense_type'];
    $amount = floatval($_POST['amount']);
    $expense_date = $_POST['expense_date'];
    $description = $_POST['description'];
    $paid_by = $_SESSION['user']['username'];
    
    $stmt = mysqli_prepare($conn, "INSERT INTO expenses (expense_type, amount, expense_date, description, paid_by) VALUES (?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "sdsss", $expense_type, $amount, $expense_date, $description, $paid_by);
    
    if (mysqli_stmt_execute($stmt)) {
        $message = '<div class="alert alert-success">Expense recorded successfully!</div>';
    } else {
        $message = '<div class="alert alert-danger">Error recording expense.</div>';
    }
}

// Get total expenses
$total_expenses = 0;
$result = mysqli_query($conn, "SELECT COALESCE(SUM(amount), 0) as total FROM expenses");
$row = mysqli_fetch_assoc($result);
$total_expenses = $row['total'];
?>

<?php include 'includes/header.php'; ?>
<?php include 'includes/sidebar.php'; ?>

<div class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">
            <i class="fas fa-minus-circle me-2 text-danger"></i>
            Add Expense
        </h2>
    </div>

    <?php echo $message; ?>

    <div class="row">
        <div class="col-lg-8">
            <div class="card card-custom">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0">Expense Details</h5>
                </div>
                <div class="card-body">
                    <form method="POST">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Expense Type *</label>
                                <select name="expense_type" class="form-select" required>
                                    <option value="">Select Type</option>
                                    <option value="Rent">Rent</option>
                                    <option value="Electricity">Electricity</option>
                                    <option value="Internet">Internet</option>
                                    <option value="Salary">Salary</option>
                                    <option value="Stationery">Stationery</option>
                                    <option value="Maintenance">Maintenance</option>
                                    <option value="Marketing">Marketing</option>
                                    <option value="Transport">Transport</option>
                                    <option value="Miscellaneous">Miscellaneous</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Amount (₹) *</label>
                                <input type="number" name="amount" class="form-control" placeholder="Enter amount" required>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Expense Date *</label>
                                <input type="date" name="expense_date" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea name="description" class="form-control" rows="2" placeholder="Optional description"></textarea>
                        </div>
                        
                        <div class="text-end">
                            <button type="submit" class="btn btn-danger">
                                <i class="fas fa-save me-2"></i>Submit Expense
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
                    <p class="text-muted mb-2">Total Expenses: <strong class="text-danger">₹<?php echo number_format($total_expenses); ?></strong></p>
                    <hr>
                    <small class="text-muted">Common expense types: Rent, Electricity, Internet, Salary, Stationery</small>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
