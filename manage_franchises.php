<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'superadmin') {
    header('Location: login.php');
    exit();
}

$page_title = "Manage Franchises - DCTI Admin";
include 'db.php';

$message = '';
$table_exists = false;

// Check if franchises table exists
$table_check = mysqli_query($conn, "SHOW TABLES LIKE 'franchises'");
$table_exists = mysqli_num_rows($table_check) > 0;

if (!$table_exists) {
    // Create the franchises table if it doesn't exist
$create_table = "CREATE TABLE IF NOT EXISTS franchises (
        id INT AUTO_INCREMENT PRIMARY KEY,
        franchise_name VARCHAR(100) NOT NULL,
        owner_name VARCHAR(100),
        mobile VARCHAR(15),
        email VARCHAR(100),
        address TEXT,
        city VARCHAR(50),
        contact_number VARCHAR(20),
        logo VARCHAR(255),
        theme_color VARCHAR(20) DEFAULT '#1e3a8a',
        secondary_color VARCHAR(20) DEFAULT '#3b826',
        franchise_code VARCHAR(20) UNIQUE,
        username VARCHAR(50) UNIQUE,
        password_hash VARCHAR(255),
        commission_rate DECIMAL(5,2) DEFAULT 10.00,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        is_active ENUM('active', 'inactive') DEFAULT 'active'
    )";
    
    if (mysqli_query($conn, $create_table)) {
        $table_exists = true;
        $message = '<div class="alert alert-info">Franchises table created. You can now add franchises.</div>';
    } else {
        $message = '<div class="alert alert-danger">Error creating franchises table.</div>';
    }
} else {
    // Check if branding columns exist, if not add them
    $col_check = mysqli_query($conn, "SHOW COLUMNS FROM franchises LIKE 'theme_color'");
    if (mysqli_num_rows($col_check) == 0) {
        mysqli_query($conn, "ALTER TABLE franchises ADD COLUMN logo VARCHAR(255) DEFAULT NULL");
        mysqli_query($conn, "ALTER TABLE franchises ADD COLUMN theme_color VARCHAR(20) DEFAULT '#1e3a8a'");
        mysqli_query($conn, "ALTER TABLE franchises ADD COLUMN secondary_color VARCHAR(20) DEFAULT '#3b82f6'");
        mysqli_query($conn, "ALTER TABLE franchises ADD COLUMN contact_number VARCHAR(20) DEFAULT NULL");
    }
}

// Handle add franchise
if (isset($_POST['add_franchise']) && $table_exists) {
    $franchise_name = trim($_POST['franchise_name']);
    $owner_name = trim($_POST['owner_name']);
    $mobile = trim($_POST['mobile']);
    $email = trim($_POST['email']);
    $address = trim($_POST['address']);
    $city = trim($_POST['city']);
    $theme_color = trim($_POST['theme_color']);
    $secondary_color = trim($_POST['secondary_color']);
    
    $stmt = mysqli_prepare($conn, "INSERT INTO franchises (franchise_name, owner_name, mobile, email, address, city, theme_color, secondary_color) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "ssssssss", $franchise_name, $owner_name, $mobile, $email, $address, $city, $theme_color, $secondary_color);
        
        if (mysqli_stmt_execute($stmt)) {
            $message = '<div class="alert alert-success">Franchise added successfully!</div>';
        } else {
            $message = '<div class="alert alert-danger">Error adding franchise.</div>';
        }
    } else {
        $message = '<div class="alert alert-danger">Error preparing statement.</div>';
    }
}

// Handle delete franchise
if (isset($_GET['delete']) && $table_exists) {
    $id = intval($_GET['delete']);
    mysqli_query($conn, "UPDATE users SET franchise_id = NULL WHERE franchise_id = $id");
    mysqli_query($conn, "DELETE FROM franchises WHERE id = $id");
    $message = '<div class="alert alert-success">Franchise deleted successfully!</div>';
}

// Handle toggle status
if (isset($_GET['toggle']) && $table_exists) {
    $id = intval($_GET['toggle']);
    $result = mysqli_query($conn, "SELECT is_active FROM franchises WHERE id = $id");
    if ($row = mysqli_fetch_assoc($result)) {
        $new_status = ($row['is_active'] == 'active') ? 'inactive' : 'active';
        mysqli_query($conn, "UPDATE franchises SET is_active = '$new_status' WHERE id = $id");
        $message = '<div class="alert alert-success">Franchise status updated!</div>';
    }
}

// Handle update franchise branding
if (isset($_POST['update_franchise']) && $table_exists) {
    $id = intval($_POST['id']);
    $franchise_name = trim($_POST['franchise_name']);
    $owner_name = trim($_POST['owner_name']);
    $mobile = trim($_POST['mobile']);
    $email = trim($_POST['email']);
    $address = trim($_POST['address']);
    $city = trim($_POST['city']);
    $contact_number = trim($_POST['contact_number']);
    $theme_color = trim($_POST['theme_color']);
    $secondary_color = trim($_POST['secondary_color']);
    
    $stmt = mysqli_prepare($conn, "UPDATE franchises SET franchise_name=?, owner_name=?, mobile=?, email=?, address=?, city=?, contact_number=?, theme_color=?, secondary_color=? WHERE id=?");
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "sssssssssi", $franchise_name, $owner_name, $mobile, $email, $address, $city, $contact_number, $theme_color, $secondary_color, $id);
        
        if (mysqli_stmt_execute($stmt)) {
            $message = '<div class="alert alert-success">Franchise updated successfully!</div>';
        } else {
            $message = '<div class="alert alert-danger">Error updating franchise.</div>';
        }
    }
}

// Get all franchises
$franchises = $table_exists ? mysqli_query($conn, "SELECT * FROM franchises ORDER BY created_at DESC") : null;
?>

<?php include 'includes/header.php'; ?>
<?php include 'includes/sidebar.php'; ?>

<div class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">
            <i class="fas fa-store me-2 text-warning"></i>
            Manage Franchises
        </h2>
    </div>

    <?php echo $message; ?>

    <div class="row">
        <!-- Add Franchise Form -->
        <div class="col-lg-4 mb-4">
            <div class="card card-custom">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0">Add New Franchise</h5>
                </div>
                <div class="card-body">
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Franchise Name *</label>
                            <input type="text" name="franchise_name" class="form-control" placeholder="e.g., DCTI Branch - Delhi" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Owner Name</label>
                            <input type="text" name="owner_name" class="form-control" placeholder="Owner/Manager name">
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Mobile Number</label>
                            <input type="text" name="mobile" class="form-control" placeholder="Contact number">
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" placeholder="Email address">
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">City</label>
                            <input type="text" name="city" class="form-control" placeholder="City">
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Address</label>
                            <textarea name="address" class="form-control" rows="2" placeholder="Full address"></textarea>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Theme Color</label>
                                <input type="color" name="theme_color" class="form-control" value="#1e3a8a">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Secondary Color</label>
                                <input type="color" name="secondary_color" class="form-control" value="#3b82f6">
                            </div>
                        </div>
                        
                        <button type="submit" name="add_franchise" class="btn btn-warning w-100">
                            <i class="fas fa-plus me-2"></i>Add Franchise
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Franchises List -->
        <div class="col-lg-8">
            <div class="card card-custom">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0">All Franchises</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Franchise Name</th>
                                    <th>Theme</th>
                                    <th>Owner</th>
                                    <th>Contact</th>
                                    <th>City</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($franchise = mysqli_fetch_assoc($franchises)): ?>
                                    <tr>
                                        <td><?php echo $franchise['id']; ?></td>
                                        <td>
                                            <div class="fw-bold"><?php echo htmlspecialchars($franchise['franchise_name']); ?></div>
                                        </td>
                                        <td>
                                            <div class="d-flex gap-1">
                                                <div style="width:20px; height:20px; border-radius:50%; background:<?php echo $franchise['theme_color'] ?? '#1e3a8a'; ?>;"></div>
                                                <div style="width:20px; height:20px; border-radius:50%; background:<?php echo $franchise['secondary_color'] ?? '#3b82f6'; ?>;"></div>
                                            </div>
                                        </td>
                                        <td><?php echo htmlspecialchars($franchise['owner_name'] ?? 'N/A'); ?></td>
                                        <td>
                                            <?php if (!empty($franchise['mobile'])): ?>
                                                <?php echo htmlspecialchars($franchise['mobile']); ?><br>
                                            <?php endif; ?>
                                            <?php if (!empty($franchise['email'])): ?>
                                                <small class="text-muted"><?php echo htmlspecialchars($franchise['email']); ?></small>
                                            <?php endif; ?>
                                        </td>
                                        <td><?php echo htmlspecialchars($franchise['city'] ?? 'N/A'); ?></td>
                                        <td>
                                            <?php if ($franchise['is_active'] == 'active'): ?>
                                                <span class="badge bg-success">Active</span>
                                            <?php else: ?>
                                                <span class="badge bg-secondary">Inactive</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <button type="button" class="btn btn-sm btn-primary" 
                                                    onclick="openEditModal(<?php echo $franchise['id']; ?>, '<?php echo htmlspecialchars($franchise['franchise_name']); ?>', '<?php echo htmlspecialchars($franchise['owner_name'] ?? ''); ?>', '<?php echo htmlspecialchars($franchise['mobile'] ?? ''); ?>', '<?php echo htmlspecialchars($franchise['email'] ?? ''); ?>', '<?php echo htmlspecialchars($franchise['address'] ?? ''); ?>', '<?php echo htmlspecialchars($franchise['city'] ?? ''); ?>', '<?php echo htmlspecialchars($franchise['contact_number'] ?? ''); ?>', '<?php echo $franchise['theme_color'] ?? '#1e3a8a'; ?>', '<?php echo $franchise['secondary_color'] ?? '#3b82f6'; ?>')"
                                                    title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <a href="manage_franchises.php?toggle=<?php echo $franchise['id']; ?>" 
                                               class="btn btn-sm btn-<?php echo $franchise['is_active'] == 'active' ? 'warning' : 'success'; ?>"
                                               title="<?php echo $franchise['is_active'] == 'active' ? 'Deactivate' : 'Activate'; ?>">
                                                <i class="fas fa-<?php echo $franchise['is_active'] == 'active' ? 'ban' : 'check'; ?>"></i>
                                            </a>
                                            <a href="manage_franchises.php?delete=<?php echo $franchise['id']; ?>" 
                                               class="btn btn-sm btn-danger"
                                               onclick="return confirm('Are you sure you want to delete this franchise?')"
                                               title="Delete">
                                                <i class="fas fa-trash"></i>
                                            </a>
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

<!-- Edit Franchise Modal -->
<div class="modal fade" id="editModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Franchise</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="id" id="edit_id">
                    
                    <div class="mb-3">
                        <label class="form-label">Franchise Name *</label>
                        <input type="text" name="franchise_name" id="edit_franchise_name" class="form-control" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Owner Name</label>
                        <input type="text" name="owner_name" id="edit_owner_name" class="form-control">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Mobile Number</label>
                        <input type="text" name="mobile" id="edit_mobile" class="form-control">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Contact Number</label>
                        <input type="text" name="contact_number" id="edit_contact_number" class="form-control">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" id="edit_email" class="form-control">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">City</label>
                        <input type="text" name="city" id="edit_city" class="form-control">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Address</label>
                        <textarea name="address" id="edit_address" class="form-control" rows="2"></textarea>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Theme Color</label>
                            <input type="color" name="theme_color" id="edit_theme_color" class="form-control" value="#1e3a8a">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Secondary Color</label>
                            <input type="color" name="secondary_color" id="edit_secondary_color" class="form-control" value="#3b82f6">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="update_franchise" class="btn btn-primary">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function openEditModal(id, franchise_name, owner_name, mobile, email, address, city, contact_number, theme_color, secondary_color) {
    document.getElementById('edit_id').value = id;
    document.getElementById('edit_franchise_name').value = franchise_name;
    document.getElementById('edit_owner_name').value = owner_name;
    document.getElementById('edit_mobile').value = mobile;
    document.getElementById('edit_email').value = email;
    document.getElementById('edit_address').value = address;
    document.getElementById('edit_city').value = city;
    document.getElementById('edit_contact_number').value = contact_number;
    document.getElementById('edit_theme_color').value = theme_color;
    document.getElementById('edit_secondary_color').value = secondary_color;
    
    var myModal = new bootstrap.Modal(document.getElementById('editModal'));
    myModal.show();
}
</script>

<?php include 'includes/footer.php'; ?>
