<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'superadmin') {
    header('Location: login.php');
    exit();
}

$page_title = "Manage Admins - DCTI Admin";
include 'db.php';

$message = '';
$franchise_column_exists = false;

// Check if franchise_id column exists in users table
$col_check = mysqli_query($conn, "SHOW COLUMNS FROM users LIKE 'franchise_id'");
$franchise_column_exists = mysqli_num_rows($col_check) > 0;

// If column doesn't exist, add it
if (!$franchise_column_exists) {
    mysqli_query($conn, "ALTER TABLE users ADD COLUMN franchise_id INT NULL");
}

// Check if franchises table exists
$table_check = mysqli_query($conn, "SHOW TABLES LIKE 'franchises'");
$franchises_table_exists = mysqli_num_rows($table_check) > 0;

// Handle add admin
if (isset($_POST['add_admin'])) {
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];
    
    if ($franchise_column_exists && $franchises_table_exists) {
        $franchise_id = !empty($_POST['franchise_id']) ? intval($_POST['franchise_id']) : NULL;
        $stmt = mysqli_prepare($conn, "INSERT INTO users (username, password, role, franchise_id) VALUES (?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "sssi", $username, $password, $role, $franchise_id);
    } else {
        $stmt = mysqli_prepare($conn, "INSERT INTO users (username, password, role) VALUES (?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "sss", $username, $password, $role);
    }
    
    if ($stmt && mysqli_stmt_execute($stmt)) {
        $message = '<div class="alert alert-success">' . ucfirst($role) . ' added successfully!</div>';
    } else {
        $message = '<div class="alert alert-danger">Error adding user. Username may already exist.</div>';
    }
}

// Handle delete admin
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    if ($id != $_SESSION['user']['id']) {
        mysqli_query($conn, "DELETE FROM users WHERE id = $id");
        $message = '<div class="alert alert-success">User deleted successfully!</div>';
    }
}

// Get all admins
$admins = mysqli_query($conn, "SELECT * FROM users ORDER BY created_at DESC");

// Get all franchises for dropdown
$franchises = $franchises_table_exists ? mysqli_query($conn, "SELECT * FROM franchises WHERE is_active = 'active' ORDER BY franchise_name") : null;
?>

<?php include 'includes/header.php'; ?>
<?php include 'includes/sidebar.php'; ?>

<div class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">
            <i class="fas fa-user-cog me-2 text-primary"></i>
            Manage Admins
        </h2>
    </div>

    <?php echo $message; ?>

    <div class="row">
        <!-- Add Admin Form -->
        <div class="col-lg-4 mb-4">
            <div class="card card-custom">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0">Add New User</h5>
                </div>
                <div class="card-body">
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Username *</label>
                            <input type="text" name="username" class="form-control" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Password *</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Role *</label>
                            <select name="role" class="form-select" id="roleSelect" required onchange="toggleFranchiseSelect()">
                                <option value="admin">Admin</option>
                                <?php if ($franchises_table_exists): ?>
                                <option value="franchise">Franchise</option>
                                <?php endif; ?>
                                <option value="superadmin">Super Admin</option>
                            </select>
                        </div>
                        
                        <?php if ($franchises_table_exists && $franchises): ?>
                        <div class="mb-3" id="franchiseSelectDiv" style="display: none;">
                            <label class="form-label">Select Franchise *</label>
                            <select name="franchise_id" class="form-select">
                                <option value="">Select Franchise</option>
                                <?php while ($franchise = mysqli_fetch_assoc($franchises)): ?>
                                    <option value="<?php echo $franchise['id']; ?>">
                                        <?php echo htmlspecialchars($franchise['franchise_name']); ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                            <small class="text-muted">Create franchises first if not listed</small>
                        </div>
                        <?php endif; ?>
                        
                        <button type="submit" name="add_admin" class="btn btn-primary-custom w-100">
                            <i class="fas fa-plus me-2"></i>Add User
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Admins List -->
        <div class="col-lg-8">
            <div class="card card-custom">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0">All Users</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Username</th>
                                    <th>Role</th>
                                    <th>Franchise</th>
                                    <th>Created At</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $franchise_list = [];
                                if ($franchises_table_exists && $franchises) {
                                    mysqli_data_seek($franchises, 0);
                                    while ($f = mysqli_fetch_assoc($franchises)) {
                                        $franchise_list[$f['id']] = $f['franchise_name'];
                                    }
                                }
                                ?>
                                <?php while ($admin = mysqli_fetch_assoc($admins)): ?>
                                    <tr>
                                        <td><?php echo $admin['id']; ?></td>
                                        <td>
                                            <div class="fw-bold"><?php echo htmlspecialchars($admin['username']); ?></div>
                                            <?php if ($admin['id'] == $_SESSION['user']['id']): ?>
                                                <span class="badge bg-success">You</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if ($admin['role'] == 'superadmin'): ?>
                                                <span class="badge bg-danger badge-custom">Super Admin</span>
                                            <?php elseif ($admin['role'] == 'franchise'): ?>
                                                <span class="badge bg-warning text-dark badge-custom">Franchise</span>
                                            <?php else: ?>
                                                <span class="badge bg-primary badge-custom">Admin</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if (!empty($admin['franchise_id']) && isset($franchise_list[$admin['franchise_id']])): ?>
                                                <?php echo htmlspecialchars($franchise_list[$admin['franchise_id']]); ?>
                                            <?php else: ?>
                                                <span class="text-muted">Main Office</span>
                                            <?php endif; ?>
                                        </td>
                                        <td><?php echo date('d M Y', strtotime($admin['created_at'])); ?></td>
                                        <td>
                                            <?php if ($admin['id'] != $_SESSION['user']['id']): ?>
                                                <a href="manage_admins.php?delete=<?php echo $admin['id']; ?>" 
                                                   class="btn btn-sm btn-danger"
                                                   onclick="return confirm('Are you sure you want to delete this user?')">
                                                    <i class="fas fa-trash"></i>
                                                </a>
                                            <?php else: ?>
                                                <span class="text-muted">-</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function toggleFranchiseSelect() {
    var roleSelect = document.getElementById('roleSelect');
    var franchiseDiv = document.getElementById('franchiseSelectDiv');
    
    if (roleSelect && franchiseDiv) {
        if (roleSelect.value === 'franchise') {
            franchiseDiv.style.display = 'block';
        } else {
            franchiseDiv.style.display = 'none';
        }
    }
}
</script>

<?php include 'includes/footer.php'; ?>
