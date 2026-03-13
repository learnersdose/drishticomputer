<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit();
}

include 'db.php';

$id = intval($_GET['id']);
$result = mysqli_query($conn, "SELECT * FROM students WHERE id = $id");
$student = mysqli_fetch_assoc($result);

if (!$student) {
    die("Student not found");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admission Form - <?php echo htmlspecialchars($student['name']); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @media print {
            .no-print { display: none !important; }
            body { padding: 0; }
            .card { border: none !important; box-shadow: none !important; }
        }
        body {
            background: #f5f5f5;
            padding: 20px;
        }
        .admission-form {
            max-width: 800px;
            margin: 0 auto;
            background: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
        }
        .header-section {
            text-align: center;
            border-bottom: 2px solid #4f46e5;
            padding-bottom: 20px;
            margin-bottom: 25px;
        }
        .header-section h1 {
            color: #4f46e5;
            margin: 0;
        }
        .header-section p {
            color: #6b7280;
            margin: 5px 0 0;
        }
        .form-label {
            font-weight: 600;
            color: #374151;
            font-size: 14px;
        }
        .info-value {
            padding: 8px 12px;
            background: #f9fafb;
            border: 1px solid #e5e7eb;
            border-radius: 6px;
            min-height: 38px;
        }
        .photo-section {
            text-align: center;
            padding: 10px;
        }
        .student-photo {
            width: 150px;
            height: 150px;
            border-radius: 10px;
            object-fit: cover;
            border: 3px solid #4f46e5;
        }
        .photo-placeholder {
            width: 150px;
            height: 150px;
            border-radius: 10px;
            background: #e5e7eb;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 3px dashed #9ca3af;
        }
        .photo-placeholder i {
            font-size: 60px;
            color: #9ca3af;
        }
        .signature-section {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #e5e7eb;
            display: flex;
            justify-content: space-between;
        }
        .signature-box {
            text-align: center;
            width: 200px;
        }
        .signature-line {
            border-top: 1px solid #374151;
            margin-top: 40px;
            padding-top: 5px;
            font-size: 12px;
            color: #6b7280;
        }
        .stamp-box {
            border: 2px dashed #4f46e5;
            padding: 10px;
            border-radius: 5px;
            color: #4f46e5;
            font-size: 12px;
        }
        .status-badge {
            display: inline-block;
            padding: 4px 12px;
            background: #dbeafe;
            color: #1e40af;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        @media print {
            .admission-form { box-shadow: none; }
            body { background: #fff; }
        }
    </style>
</head>
<body>
    <div class="admission-form">
        <!-- Header -->
        <div class="header-section">
            <h1><i class="fas fa-graduation-cap me-2"></i>Drishti Computer Technology Institute</h1>
            <p>Near Bus Stand, Main Road | Phone: +91 9389945343</p>
            <p>Email: drishticti@gmail.com</p>
            <h4 class="mt-3">ADMISSION FORM</h4>
        </div>

        <div class="row">
            <!-- Student Photo -->
            <div class="col-md-3">
                <div class="photo-section">
                    <?php if ($student['photo'] && file_exists($student['photo'])): ?>
                        <img src="<?php echo $student['photo']; ?>" alt="Student Photo" class="student-photo">
                    <?php else: ?>
                        <div class="photo-placeholder">
                            <i class="fas fa-user"></i>
                        </div>
                    <?php endif; ?>
                    <div class="mt-2">
                        <span class="status-badge"><?php echo htmlspecialchars($student['course']); ?></span>
                    </div>
                </div>
            </div>

            <!-- Student Details -->
            <div class="col-md-9">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Enrollment Number</label>
                        <div class="info-value"><?php echo htmlspecialchars($student['enrollment_no'] ?? 'N/A'); ?></div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Admission Date</label>
                        <div class="info-value"><?php echo date('d F Y', strtotime($student['admission_date'])); ?></div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Student Name</label>
                        <div class="info-value"><strong><?php echo htmlspecialchars($student['name']); ?></strong></div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Gender</label>
                        <div class="info-value"><?php echo htmlspecialchars($student['gender'] ?? 'N/A'); ?></div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Father's Name</label>
                        <div class="info-value"><?php echo htmlspecialchars($student['father_name'] ?? 'N/A'); ?></div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Mother's Name</label>
                        <div class="info-value"><?php echo htmlspecialchars($student['mother_name'] ?? 'N/A'); ?></div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Date of Birth</label>
                        <div class="info-value"><?php echo $student['dob'] ? date('d F Y', strtotime($student['dob'])) : 'N/A'; ?></div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Mobile Number</label>
                        <div class="info-value"><?php echo htmlspecialchars($student['mobile'] ?? 'N/A'); ?></div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Course</label>
                        <div class="info-value"><strong><?php echo htmlspecialchars($student['course']); ?></strong></div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Batch Time</label>
                        <div class="info-value"><?php echo htmlspecialchars($student['batch_time'] ?? 'N/A'); ?></div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12 mb-3">
                        <label class="form-label">Address</label>
                        <div class="info-value"><?php echo htmlspecialchars($student['address'] ?? 'N/A'); ?></div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Total Fees (₹)</label>
                        <div class="info-value"><strong class="text-success">₹<?php echo number_format($student['fees'], 2); ?></strong></div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Admitted By</label>
                        <div class="info-value"><?php echo htmlspecialchars($student['admitted_by']); ?></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Signatures -->
        <div class="signature-section">
            <div class="signature-box">
                <div class="signature-line">Student Signature</div>
            </div>
            <div class="signature-box">
                <div class="stamp-box">
                    <i class="fas fa-check-circle me-1"></i> Verified
                </div>
                <div class="signature-line">Institute Seal & Signature</div>
            </div>
            <div class="signature-box">
                <div class="signature-line">Parent Signature</div>
            </div>
        </div>

        <!-- Print Button -->
        <div class="text-center mt-4 no-print">
            <button onclick="window.print()" class="btn btn-primary btn-lg">
                <i class="fas fa-print me-2"></i> Print Form
            </button>
            <a href="students.php" class="btn btn-secondary btn-lg ms-2">
                <i class="fas fa-arrow-left me-2"></i> Back
            </a>
        </div>

        <div class="text-center mt-3 text-muted" style="font-size: 12px;">
            <p>Form Generated on: <?php echo date('d F Y, h:i A'); ?> | ID: <?php echo $student['id']; ?></p>
        </div>
    </div>
</body>
</html>
