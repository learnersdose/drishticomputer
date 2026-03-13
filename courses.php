<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Courses - Drishti Computer Technology Institute</title>
      <!-- favicon -->
    <link rel="icon" href="includes/favicon.ico" type="image/x-icon">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="nav-container">
            <a href="index.php" class="logo">
                <div class="logo-icon">DCTI</div>
                Drishti Computer Technology Institute
            </a>
            <div class="menu-toggle" onclick="toggleMenu()">
                <span></span>
                <span></span>
                <span></span>
            </div>
            <ul class="nav-menu">
                <li><a href="index.php" class="nav-link">Home</a></li>
                <li><a href="about.php" class="nav-link">About</a></li>
                <li><a href="courses.php" class="nav-link active">Courses</a></li>
                <li class="nav-dropdown">
                    <a href="#" class="nav-link">Student <i class="fas fa-chevron-down"></i></a>
                    <ul class="dropdown-menu">
                        <li><a href="verify_certificate.php" class="dropdown-link"><i class="fas fa-check-circle"></i> Certificate Verification</a></li>
                        <li><a href="student_download_certificate.php" class="dropdown-link"><i class="fas fa-download"></i> Download Certificate</a></li>
                    </ul>
                </li>
                <li><a href="contact.php" class="nav-link">Contact</a></li>
                <li><a href="login.php" class="nav-link btn-login">Login</a></li>
            </ul>
        </div>
    </nav>

    <!-- Page Header -->
    <section class="hero" style="min-height: 40vh;">
        <div class="hero-content">
            <h1>Our Courses</h1>
            <p>Choose from our wide range of professional computer courses</p>
        </div>
    </section>

    <!-- Courses Section -->
    <section class="container">
        <!-- Course Filter -->
        <div class="course-filter">
            <button class="filter-btn active" data-filter="all">All Courses</button>
            <button class="filter-btn" data-filter="short">Short Term</button>
            <button class="filter-btn" data-filter="diploma">Diploma</button>
            <button class="filter-btn" data-filter="certificate">Certificate</button>
        </div>

        <!-- Courses Grid -->
        <div class="courses-grid">
            <!-- ADCA -->
            <div class="course-card" data-course="adca" data-category="diploma">
                <div class="course-header">
                    <h3><i class="fas fa-laptop"></i> ADCA</h3>
                    <p>Advanced Diploma in Computer Application</p>
                </div>
                <div class="course-body">
                    <div class="course-info">
                        <span><i class="far fa-clock"></i> 18 Months</span>
                        <span><i class="fas fa-book"></i> Advanced</span>
                    </div>
                    <p class="course-description">Comprehensive computer application course covering advanced topics in programming, database management, web development, and software applications.</p>
                    <div class="course-fees">
                        <span>Total Fees:</span>
                        <span class="amount">₹15,000</span>
                    </div>
                </div>
            </div>

            <!-- DCA -->
            <div class="course-card" data-course="dca" data-category="diploma">
                <div class="course-header">
                    <h3><i class="fas fa-file-alt"></i> DCA</h3>
                    <p>Diploma in Computer Application</p>
                </div>
                <div class="course-body">
                    <div class="course-info">
                        <span><i class="far fa-clock"></i> 12 Months</span>
                        <span><i class="fas fa-book"></i> Intermediate</span>
                    </div>
                    <p class="course-description">Foundation course in computer applications. Learn MS Office, internet basics, programming fundamentals, and basic accounting software.</p>
                    <div class="course-fees">
                        <span>Total Fees:</span>
                        <span class="amount">₹10,000</span>
                    </div>
                </div>
            </div>

            <!-- BCC -->
            <div class="course-card" data-course="bcc" data-category="certificate">
                <div class="course-header">
                    <h3><i class="fas fa-desktop"></i> BCC</h3>
                    <p>Basic Computer Course</p>
                </div>
                <div class="course-body">
                    <div class="course-info">
                        <span><i class="far fa-clock"></i> 6 Months</span>
                        <span><i class="fas fa-book"></i> Beginner</span>
                    </div>
                    <p class="course-description">Learn computer fundamentals, MS Office, internet usage, and basic typing. Designed for beginners.</p>
                    <div class="course-fees">
                        <span>Total Fees:</span>
                        <span class="amount">₹5,000</span>
                    </div>
                </div>
            </div>

            <!-- CCC -->
            <div class="course-card" data-course="ccc" data-category="certificate">
                <div class="course-header">
                    <h3><i class="fas fa-id-card"></i> CCC</h3>
                    <p>Certificate in Computer Concepts</p>
                </div>
                <div class="course-body">
                    <div class="course-info">
                        <span><i class="far fa-clock"></i> 3 Months</span>
                        <span><i class="fas fa-book"></i> Beginner</span>
                    </div>
                    <p class="course-description">Government recognized certificate course covering basic computer concepts, MS Office, and internet basics.</p>
                    <div class="course-fees">
                        <span>Total Fees:</span>
                        <span class="amount">₹3,000</span>
                    </div>
                </div>
            </div>

            <!-- Tally Prime -->
            <div class="course-card" data-course="tally" data-category="short">
                <div class="course-header">
                    <h3><i class="fas fa-calculator"></i> Tally Prime</h3>
                    <p>Accounting Software Course</p>
                </div>
                <div class="course-body">
                    <div class="course-info">
                        <span><i class="far fa-clock"></i> 3 Months</span>
                        <span><i class="fas fa-book"></i> Intermediate</span>
                    </div>
                    <p class="course-description">Master accounting with Tally Prime. Learn GST, payroll, inventory management, and financial reporting.</p>
                    <div class="course-fees">
                        <span>Total Fees:</span>
                        <span class="amount">₹4,000</span>
                    </div>
                </div>
            </div>

            <!-- MS Office -->
            <div class="course-card" data-course="msoffice" data-category="short">
                <div class="course-header">
                    <h3><i class="fas fa-file-word"></i> MS Office</h3>
                    <p>Microsoft Office Suite</p>
                </div>
                <div class="course-body">
                    <div class="course-info">
                        <span><i class="far fa-clock"></i> 2 Months</span>
                        <span><i class="fas fa-book"></i> Beginner</span>
                    </div>
                    <p class="course-description">Complete MS Office training including Word, Excel, PowerPoint, and Outlook.</p>
                    <div class="course-fees">
                        <span>Total Fees:</span>
                        <span class="amount">₹2,500</span>
                    </div>
                </div>
            </div>

            <!-- Web Development -->
            <div class="course-card" data-course="webdev" data-category="diploma">
                <div class="course-header">
                    <h3><i class="fas fa-code"></i> Web Development</h3>
                    <p>Full Stack Web Development</p>
                </div>
                <div class="course-body">
                    <div class="course-info">
                        <span><i class="far fa-clock"></i> 6 Months</span>
                        <span><i class="fas fa-book"></i> Advanced</span>
                    </div>
                    <p class="course-description">Learn HTML, CSS, JavaScript, PHP, and MySQL. Build dynamic websites and web applications.</p>
                    <div class="course-fees">
                        <span>Total Fees:</span>
                        <span class="amount">₹8,000</span>
                    </div>
                </div>
            </div>

            <!-- Graphic Design -->
            <div class="course-card" data-course="graphics" data-category="short">
                <div class="course-header">
                    <h3><i class="fas fa-paint-brush"></i> Graphic Design</h3>
                    <p>Professional Graphic Design</p>
                </div>
                <div class="course-body">
                    <div class="course-info">
                        <span><i class="far fa-clock"></i> 4 Months</span>
                        <span><i class="fas fa-book"></i> Intermediate</span>
                    </div>
                    <p class="course-description">Master Photoshop, CorelDRAW, and Illustrator. Create stunning logos, banners, and digital artwork.</p>
                    <div class="course-fees">
                        <span>Total Fees:</span>
                        <span class="amount">₹6,000</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Course Inquiry -->
        <div class="about-section" style="margin-top: 3rem;">
            <h2>Enroll Now</h2>
            <p>Ready to start your journey in computer education? Contact us today for enrollment information.</p>
            <div style="margin-top: 1.5rem;">
                <a href="contact.php" class="btn btn-primary">Contact Us</a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-content">
            <div class="footer-section">
                <h3>About DCTI</h3>
                <p>Drishti Computer Technology Institute is dedicated to providing quality computer education.</p>
            </div>
            <div class="footer-section">
                <h3>Quick Links</h3>
                <a href="index.php">Home</a>
                <a href="about.php">About Us</a>
                <a href="courses.php">Courses</a>
                <a href="contact.php">Contact</a>
            </div>
            <div class="footer-section">
                <h3>Contact Us</h3>
                <p><i class="fas fa-map-marker-alt"></i> Drishti Computer Technology Institute</p>
                <p><i class="fas fa-phone"></i> +91 9389945343</p>
                <p><i class="fas fa-envelope"></i> drishticti@gmail.com</p>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2024 Drishti Computer Technology Institute. All Rights Reserved.</p>
        </div>
    </footer>

    <script src="js/main.js"></script>
    <script>
        function toggleMenu() {
            const navMenu = document.querySelector('.nav-menu');
            navMenu.classList.toggle('active');
        }
    </script>
</body>
</html>
