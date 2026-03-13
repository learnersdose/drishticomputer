<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit();
}

// Check if user is franchise admin
$user_role = $_SESSION['user']['role'];
if ($user_role !== 'franchise') {
    header('Location: dashboard.php');
    exit();
}

$page_title = "Franchise Dashboard - DCTI";
include 'db.php';

// Get franchise info
$franchise_id = $_SESSION['franchise_id'] ?? 1;
$franchise_name = $_SESSION['franchise_name'] ?? 'Franchise';

// Get stats for this franchise only
$total_students = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM students WHERE franchise_id = $franchise_id"))['count'] ?? 0;

$total_fees = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(fees) as total FROM students WHERE franchise_id = $franchise_id"))['total'] ?? 0;

$total_payments = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(amount) as total FROM payments p 
    JOIN students s ON p.student_id = s.id 
    WHERE s.franchise_id = $franchise_id"))['total'] ?? 0;

$recent_students = mysqli_query($conn, "SELECT * FROM students WHERE franchise_id = $franchise_id ORDER BY created_at DESC LIMIT 5");

$recent_payments = mysqli_query($conn, "SELECT p.*, s.name as student_name FROM payments p 
    JOIN students s ON p.student_id = s.id 
    WHERE s.franchise_id = $franchise_id 
    ORDER BY p.payment_date DESC LIMIT 5");

// Get franchise details
$franchise_info = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM franchises WHERE id = $franchise_id"));
?>

<?php include 'includes/header.php'; ?>
<?php include 'includes/sidebar.php'; ?>

<style>
.dashboard-header {
    background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);
    color: white;
    padding: 20px;
    border-radius: 10px;
    margin-bottom: 20px;
}
.stat-card {
    border: none;
    border-radius: 10px;
    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    transition: transform 0.2s;
}
.stat-card:hover {
    transform: translateY(-5px);
}
.stat-icon {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
}
</style>

<div class="main-content">
    <!-- Dashboard Header -->
    <div class="dashboard-header">
        <h3><i class="fas fa-store me-2"></i><?php echo htmlspecialchars($franchise_name); ?></h3>
        <p class="mb-0">Welcome to your Franchise Dashboard</p>
    </div>

    <!-- Stats Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card stat-card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="mb-1">Total Students</h6>
                            <h2 class="mb-0"><?php echo $total_students; ?></h2>
                        </div>
                        <div class="stat-icon bg-white text-primary">
                            <i class="fas fa-users"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card stat-card bg-success text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="mb-1">Total Fees</h6>
                            <h2 class="mb-0">₹<?php echo number_format($total_fees, 0); ?></h2>
                        </div>
                        <div class="stat-icon bg-white text-success">
                            <i class="fas fa-rupee-sign"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card stat-card bg-info text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="mb-1">Collected</h6>
                            <h2 class="mb-0">₹<?php echo number_format($total_payments, 0); ?></h2>
                        </div>
                        <div class="stat-icon bg-white text-info">
                            <i class="fas fa-money-bill-wave"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card stat-card bg-warning text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="mb-1">Pending</h6>
                            <h2 class="mb-0">₹<?php echo number_format($total_fees - $total_payments, 0); ?></h2>
                        </div>
                        <div class="stat-icon bg-white text-warning">
                            <i class="fas fa-clock"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card card-custom">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0"><i class="fas fa-bolt me-2"></i>Quick Actions</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-2">
                            <a href="admission.php" class="btn btn-primary w-100 py-3">
                                <i class="fas fa-user-plus fa-2x d-block mb-2"></i>
                                New Admission
                            </a>
                        </div>
                        <div class="col-md-2">
                            <a href="students.php" class="btn btn-success w-100 py-3">
                                <i class="fas fa-users fa-2x d-block mb-2"></i>
                                View Students
                            </a>
                        </div>
                        <div class="col-md-2">
                            <a href="add_fee.php" class="btn btn-info w-100 py-3">
                                <i class="fas fa-money-bill fa-2x d-block mb-2"></i>
                                Add Fee
                            </a>
                        </div>
                        <div class="col-md-2">
                            <a href="fees.php" class="btn btn-warning w-100 py-3">
                                <i class="fas fa-list fa-2x d-block mb-2"></i>
                                Fee Reports
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Data -->
    <div class="row">
        <div class="col-md-6">
            <div class="card card-custom">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0"><i class="fas fa-user-plus me-2"></i>Recent Admissions</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Course</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($student = mysqli_fetch_assoc($recent_students)): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($student['name']); ?></td>
                                        <td><?php echo htmlspecialchars($student['course']); ?></td>
                                        <td><?php echo date('d M Y', strtotime($student['admission_date'])); ?></td>
                                    </tr>
                                <?php endwhile; ?>
                                <?php if (mysqli_num_rows($recent_students) == 0): ?>
                                    <tr>
                                        <td colspan="3" class="text-center text-muted py-3">No recent admissions</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="card card-custom">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0"><i class="fas fa-money-bill-wave me-2"></i>Recent Payments</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Student</th>
                                    <th>Amount</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($payment = mysqli_fetch_assoc($recent_payments)): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($payment['student_name']); ?></td>
                                        <td>₹<?php echo number_format($payment['amount'], 0); ?></td>
                                        <td><?php echo date('d M Y', strtotime($payment['payment_date'])); ?></td>
                                    </tr>
                                <?php endwhile; ?>
                                <?php if (mysqli_num_rows($recent_payments) == 0): ?>
                                    <tr>
                                        <td colspan="3" class="text-center text-muted py-3">No recent payments</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
