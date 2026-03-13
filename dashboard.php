<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit();
}

$page_title = "Dashboard - DCTI Admin";

// Include database connection
include 'db.php';

// Get user role and filter data accordingly
$user_role = $_SESSION['user']['role'];
$username = $_SESSION['user']['username'];

// Get statistics from database
$total_students = 0;
$total_fees = 0;
$total_expenses = 0;
$recent_students = [];
$course_counts = [];

// Build WHERE clause based on role
$students_filter = "";
$payments_filter = "";
$expenses_filter = "";

if ($user_role === 'franchise' && isset($_SESSION['franchise_id'])) {
    // Franchise users only see their own data using franchise_id
    $franchise_id = $_SESSION['franchise_id'];
    $students_filter = "WHERE franchise_id = $franchise_id";
    $payments_filter = "JOIN students s ON p.student_id = s.id WHERE s.franchise_id = $franchise_id";
    $expenses_filter = "WHERE franchise_id = $franchise_id";
}

// Check if connection is working
if ($conn) {
    // Get total students count
    $result1 = mysqli_query($conn, "SELECT COUNT(*) as total FROM students $students_filter");
    if ($result1 && $row1 = mysqli_fetch_assoc($result1)) {
        $total_students = $row1['total'];
    }

    // Get total fees collected
    $result2 = mysqli_query($conn, "SELECT COALESCE(SUM(amount), 0) as total FROM payments $payments_filter");
    if ($result2 && $row2 = mysqli_fetch_assoc($result2)) {
        $total_fees = $row2['total'];
    }

    // Get total expenses
    $result3 = mysqli_query($conn, "SELECT COALESCE(SUM(amount), 0) as total FROM expenses $expenses_filter");
    if ($result3 && $row3 = mysqli_fetch_assoc($result3)) {
        $total_expenses = $row3['total'];
    }

    // Calculate net profit
    $net_profit = $total_fees - $total_expenses;

    // Get recent admissions (last 5)
    $result4 = mysqli_query($conn, "SELECT * FROM students $students_filter ORDER BY created_at DESC LIMIT 5");
    if ($result4) {
        while ($row4 = mysqli_fetch_assoc($result4)) {
            $recent_students[] = $row4;
        }
    }

    // Get course-wise student count
    $result5 = mysqli_query($conn, "SELECT course, COUNT(*) as count FROM students $students_filter GROUP BY course");
    if ($result5) {
        while ($row5 = mysqli_fetch_assoc($result5)) {
            $course_counts[] = $row5;
        }
    }
} else {
    die("Database connection failed. Please import the SQL file.");
}
?>

<?php include 'includes/header.php'; ?>

<!-- Page Header -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0">
        <i class="fas fa-tachometer-alt me-2 text-primary"></i>
        Dashboard
    </h2>
    <span class="text-muted">
        Welcome, <strong><?php echo $_SESSION['user']['username']; ?></strong>
    </span>
</div>

<!-- Statistics Cards -->
<div class="row mb-4">
    <!-- Total Students -->
    <div class="col-md-6 col-lg-3 mb-3">
        <div class="card-custom stat-card blue">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="mb-1 opacity-75">Total Students</p>
                    <div class="stat-number"><?php echo $total_students; ?></div>
                </div>
                <div class="stat-icon">
                    <i class="fas fa-users"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Total Fees Collected -->
    <div class="col-md-6 col-lg-3 mb-3">
        <div class="card-custom stat-card green">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="mb-1 opacity-75">Total Fees Collected</p>
                    <div class="stat-number">₹<?php echo number_format($total_fees, 0); ?></div>
                </div>
                <div class="stat-icon">
                    <i class="fas fa-money-bill-wave"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Total Expenses -->
    <div class="col-md-6 col-lg-3 mb-3">
        <div class="card-custom stat-card red">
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

    <!-- Net Profit -->
    <div class="col-md-6 col-lg-3 mb-3">
        <div class="card-custom stat-card <?php echo $net_profit >= 0 ? 'purple' : 'red'; ?>">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="mb-1 opacity-75">Net Profit</p>
                    <div class="stat-number">₹<?php echo number_format($net_profit, 0); ?></div>
                </div>
                <div class="stat-icon">
                    <i class="fas fa-chart-line"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Charts and Tables Row -->
<div class="row">
    <!-- Course-wise Students -->
    <div class="col-lg-6 mb-4">
        <div class="card card-custom">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0">
                    <i class="fas fa-chart-pie me-2 text-primary"></i>
                    Students by Course
                </h5>
            </div>
            <div class="card-body">
                <?php if (count($course_counts) > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Course</th>
                                    <th class="text-end">Students</th>
                                    <th class="text-end">Percentage</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($course_counts as $course): ?>
                                    <?php $percentage = ($course['count'] / $total_students) * 100; ?>
                                    <tr>
                                        <td>
                                            <span class="badge bg-primary badge-custom">
                                                <?php echo htmlspecialchars($course['course']); ?>
                                            </span>
                                        </td>
                                        <td class="text-end fw-bold"><?php echo $course['count']; ?></td>
                                        <td class="text-end">
                                            <div class="progress" style="height: 20px;">
                                                <div class="progress-bar bg-success" role="progressbar" 
                                                     style="width: <?php echo $percentage; ?>%">
                                                    <?php echo round($percentage); ?>%
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <p class="text-muted text-center py-4">No students enrolled yet.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Recent Admissions -->
    <div class="col-lg-6 mb-4">
        <div class="card card-custom">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-user-plus me-2 text-success"></i>
                    Recent Admissions
                </h5>
                <a href="students.php" class="btn btn-sm btn-primary-custom">View All</a>
            </div>
            <div class="card-body p-0">
                <?php if (count($recent_students) > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Course</th>
                                    <th>Fees</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recent_students as $student): ?>
                                    <tr>
                                        <td>
                                            <div class="fw-bold"><?php echo htmlspecialchars($student['name']); ?></div>
                                            <small class="text-muted"><?php echo htmlspecialchars($student['mobile'] ?? 'N/A'); ?></small>
                                        </td>
                                        <td>
                                            <span class="badge bg-info badge-custom">
                                                <?php echo htmlspecialchars($student['course']); ?>
                                            </span>
                                        </td>
                                        <td>₹<?php echo number_format($student['fees'], 0); ?></td>
                                        <td><?php echo date('d M Y', strtotime($student['admission_date'])); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <p class="text-muted text-center py-4">No recent admissions.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="row">
    <div class="col-12">
        <div class="card card-custom">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0">
                    <i class="fas fa-bolt me-2 text-warning"></i>
                    Quick Actions
                </h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6 col-lg-3">
                        <a href="admission.php" class="btn btn-outline-primary w-100 py-3">
                            <i class="fas fa-user-plus fa-lg mb-2 d-block"></i>
                            Add New Student
                        </a>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <a href="add_fee.php" class="btn btn-outline-success w-100 py-3">
                            <i class="fas fa-money-bill-wave fa-lg mb-2 d-block"></i>
                            Add Fee Payment
                        </a>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <a href="add_expense.php" class="btn btn-outline-danger w-100 py-3">
                            <i class="fas fa-minus-circle fa-lg mb-2 d-block"></i>
                            Add Expense
                        </a>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <a href="students.php" class="btn btn-outline-info w-100 py-3">
                            <i class="fas fa-search fa-lg mb-2 d-block"></i>
                            Search Student
                        </a>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <a href="upload_certificate.php" class="btn btn-outline-purple w-100 py-3">
                            <i class="fas fa-file-upload fa-lg mb-2 d-block"></i>
                            Upload Certificate
                        </a>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <a href="admin/carousel_settings.php" class="btn btn-outline-warning w-100 py-3">
                            <i class="fas fa-images fa-lg mb-2 d-block"></i>
                            Carousel Settings
                        </a>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <a href="admin/certificate_settings.php" class="btn btn-outline-secondary w-100 py-3">
                            <i class="fas fa-certificate fa-lg mb-2 d-block"></i>
                            Certificate Settings
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
