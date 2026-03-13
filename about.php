<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - Drishti Computer Technology Institute</title>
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
                <li><a href="about.php" class="nav-link active">About</a></li>
                <li><a href="courses.php" class="nav-link">Courses</a></li>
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
            <h1>About Drishti Computer Technology Institute</h1>
            <p>Empowering Students with Digital Skills Since 2010</p>
        </div>
    </section>

    <!-- About Section -->
    <section class="container">
        <div class="about-section">
            <h2>Who We Are</h2>
            <p>Drishti Computer Technology Institute is a leading educational institution dedicated to cultivating the next generation of tech professionals. Located in the heart of a thriving community, Drishti offers a comprehensive range of programs in software development, web development, data science, cybersecurity, and networking. Our hands-on curriculum, taught by experienced industry professionals, ensures students gain both theoretical knowledge and practical skills essential for success in the fast-evolving tech landscape.</p>
        </div>

        <!-- Mission & Vision -->
        <div class="stats-grid" style="margin-top: 2rem;">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-bullseye"></i> Our Mission</h3>
                </div>
                <p>To provide quality computer education that empowers students with the skills and knowledge needed to succeed in the digital age. We strive to make technology accessible to everyone and prepare our students for successful careers in the ever-evolving IT industry.</p>
            </div>
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-eye"></i> Our Vision</h3>
                </div>
                <p>To be the premier computer education institute in the region, known for excellence in technical education, innovation, and producing skilled professionals who contribute meaningfully to the technology sector.</p>
            </div>
        </div>

        <!-- Facilities -->
        <div class="about-section" style="margin-top: 2rem;">
            <h2>Our Facilities</h2>
            <div class="facilities-grid">
                <div class="facility-card">
                    <div class="facility-icon">
                        <i class="fas fa-desktop"></i>
                    </div>
                    <h3>Computer Lab</h3>
                    <p>Well-equipped computer labs with latest hardware and software. Each student gets hands-on experience with modern computers.</p>
                </div>
                <div class="facility-card">
                    <div class="facility-icon">
                        <i class="fas fa-wifi"></i>
                    </div>
                    <h3>High-Speed Internet</h3>
                    <p>High-speed broadband internet connectivity for research, online learning, and practical training.</p>
                </div>
                <div class="facility-card">
                    <div class="facility-icon">
                        <i class="fas fa-projector"></i>
                    </div>
                    <h3>Smart Classrooms</h3>
                    <p>Modern classrooms equipped with projectors and audio-visual aids for effective learning.</p>
                </div>
                <div class="facility-card">
                    <div class="facility-icon">
                        <i class="fas fa-book-reader"></i>
                    </div>
                    <h3>Library</h3>
                    <p>Well-stocked library with books, journals, and digital resources for comprehensive learning.</p>
                </div>
                <div class="facility-card">
                    <div class="facility-icon">
                        <i class="fas fa-certificate"></i>
                    </div>
                    <h3>Certification</h3>
                    <p>Professional certificates recognized by industries, enhancing career prospects of our students.</p>
                </div>
                <div class="facility-card">
                    <div class="facility-icon">
                        <i class="fas fa-user-tie"></i>
                    </div>
                    <h3>Placement Support</h3>
                    <p>Dedicated placement cell to help students secure jobs in reputed companies.</p>
                </div>
            </div>
        </div>

        <!-- Why Choose Us -->
        <div class="about-section" style="margin-top: 2rem;">
            <h2>Why Choose Drishti Computer Technology Institute?</h2>
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon blue">
                        <i class="fas fa-chalkboard-teacher"></i>
                    </div>
                    <div class="stat-info">
                        <h3>Expert Faculty</h3>
                        <p>Experienced instructors with industry knowledge</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon green">
                        <i class="fas fa-hands-on"></i>
                    </div>
                    <div class="stat-info">
                        <h3>Practical Training</h3>
                        <p>Hands-on learning with real-world projects</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon orange">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div class="stat-info">
                        <h3>Flexible Timing</h3>
                        <p>Convenient batch timings for all students</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon purple">
                        <i class="fas fa-rupee-sign"></i>
                    </div>
                    <div class="stat-info">
                        <h3>Affordable Fees</h3>
                        <p>Quality education at reasonable prices</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-content">
            <div class="footer-section">
                <h3>About DCTI</h3>
                <p>Drishti Computer Technology Institute is dedicated to providing quality computer education and empowering students with essential digital skills.</p>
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
