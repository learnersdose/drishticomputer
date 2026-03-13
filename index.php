<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Drishti Computer Technology Institute - Home</title>
      <!-- favicon -->
    <link rel="icon" href="includes/favicon.ico" type="image/x-icon">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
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
                <li><a href="index.php" class="nav-link active">Home</a></li>
                <li><a href="about.php" class="nav-link">About</a></li>
                <li><a href="courses.php" class="nav-link">Courses</a></li>
                <li class="nav-dropdown">
                    <a href="#" class="nav-link">Student <i class="fas fa-chevron-down"></i></a>
                    <ul class="dropdown-menu">
<li><a href="verify.php" class="dropdown-link"><i class="fas fa-check-circle"></i> Certificate Verification</a></li>
                        <li><a href="student_download_certificate.php" class="dropdown-link"><i class="fas fa-download"></i> Download Certificate</a></li>
                    </ul>
                </li>
                <li><a href="contact.php" class="nav-link">Contact</a></li>
                <li><a href="login.php" class="nav-link btn-login">Login</a></li>
            </ul>
        </div>
    </nav>

    <!-- Carousel Section -->
    <?php
    include 'db.php';
    $carousel_images = mysqli_query($conn, "SELECT * FROM carousel_images WHERE is_active = 'yes' ORDER BY display_order ASC");
    $has_carousel = mysqli_num_rows($carousel_images) > 0;
    ?>
    
    <?php if ($has_carousel): ?>
    <div id="homeCarousel" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-indicators">
            <?php 
            $indicators = [];
            $slide_index = 0;
            while ($img = mysqli_fetch_assoc($carousel_images)) {
                $indicators[] = $img;
                echo '<button type="button" data-bs-target="#homeCarousel" data-bs-slide-to="' . $slide_index . '" ' . ($slide_index == 0 ? 'class="active" aria-current="true"' : '') . ' aria-label="Slide ' . ($slide_index + 1) . '"></button>';
                $slide_index++;
            }
            ?>
        </div>
        <div class="carousel-inner">
            <?php 
            $slide_index = 0;
            foreach ($indicators as $img): 
            ?>
                <div class="carousel-item <?php echo $slide_index == 0 ? 'active' : ''; ?>" data-bs-interval="5000">
                    <img src="<?php echo $img['image_path']; ?>" class="d-block w-100 carousel-img" alt="<?php echo htmlspecialchars($img['title']); ?>">
                    <div class="carousel-caption d-none d-md-block">
                        <?php if (!empty($img['title'])): ?>
                            <h2 class="carousel-title"><?php echo htmlspecialchars($img['title']); ?></h2>
                        <?php endif; ?>
                        <?php if (!empty($img['description'])): ?>
                            <p class="carousel-desc"><?php echo htmlspecialchars($img['description']); ?></p>
                        <?php endif; ?>
                        <?php if (!empty($img['link_url'])): ?>
                            <a href="<?php echo htmlspecialchars($img['link_url']); ?>" class="btn btn-primary carousel-btn">Learn More</a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php 
            $slide_index++;
            endforeach; 
            ?>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#homeCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#homeCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>
    <?php else: ?>
    <!-- Hero Section (Fallback when no carousel images) -->
    <section class="hero">
        <div class="hero-content">
            <h1>Welcome to Drishti Computer Technology Institute</h1>
            <p>Empowering your digital future with quality computer education. Join us and transform your career in the world of technology.</p>
            <a href="courses.php" class="hero-btn">Explore Our Courses</a>
        </div>
    </section>
    <?php endif; ?>

    <!-- Features Section -->
    <section class="container">
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon blue">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-info">
                    <h3>1000+</h3>
                    <p>Students Enrolled</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon green">
                    <i class="fas fa-graduation-cap"></i>
                </div>
                <div class="stat-info">
                    <h3>500+</h3>
                    <p>Students Placed</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon orange">
                    <i class="fas fa-book"></i>
                </div>
                <div class="stat-info">
                    <h3>8+</h3>
                    <p>Professional Courses</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon purple">
                    <i class="fas fa-award"></i>
                </div>
                <div class="stat-info">
                    <h3>15+</h3>
                    <p>Years Experience</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Popular Courses -->
    <section class="container">
        <div class="page-header">
            <h1>Popular Courses</h1>
        </div>
        <div class="courses-grid">
            <div class="course-card">
                <div class="course-header">
                    <h3><i class="fas fa-laptop"></i> ADCA</h3>
                    <p>Advanced Diploma in Computer Application</p>
                </div>
                <div class="course-body">
                    <div class="course-info">
                        <span><i class="far fa-clock"></i> 18 Months</span>
                        <span><i class="fas fa-rupee-sign"></i> ₹15,000</span>
                    </div>
                    <p class="course-description">Comprehensive computer application course covering all aspects of computer operations, programming, and software usage.</p>
                </div>
            </div>
            <div class="course-card">
                <div class="course-header">
                    <h3><i class="fas fa-file-alt"></i> DCA</h3>
                    <p>Diploma in Computer Application</p>
                </div>
                <div class="course-body">
                    <div class="course-info">
                        <span><i class="far fa-clock"></i> 12 Months</span>
                        <span><i class="fas fa-rupee-sign"></i> ₹10,000</span>
                    </div>
                    <p class="course-description">Foundation course in computer applications with practical training on various software packages.</p>
                </div>
            </div>
            <div class="course-card">
                <div class="course-header">
                    <h3><i class="fas fa-calculator"></i> Tally Prime</h3>
                    <p>Accounting Software Course</p>
                </div>
                <div class="course-body">
                    <div class="course-info">
                        <span><i class="far fa-clock"></i> 3 Months</span>
                        <span><i class="fas fa-rupee-sign"></i> ₹4,000</span>
                    </div>
                    <p class="course-description">Learn accounting with Tally Prime, the most popular accounting software in India.</p>
                </div>
            </div>
        </div>
        <div style="text-align: center; margin-top: 2rem;">
            <a href="courses.php" class="btn btn-primary">View All Courses</a>
        </div>
    </section>

    <!-- Why Choose Us -->
    <section class="container">
        <div class="about-section">
            <h2>Why Choose Drishti Computer Technology Institute?</h2>
            <p>At Drishti Computer Technology Institute, we are committed to providing quality computer education that prepares students for the ever-evolving technology industry. Our experienced faculty, state-of-the-art infrastructure, and practical approach to learning ensure that our students are well-prepared for their careers.</p>
            <div class="facilities-grid">
                <div class="facility-card">
                    <div class="facility-icon">
                        <i class="fas fa-desktop"></i>
                    </div>
                    <h3>Computer Lab</h3>
                    <p>Well-equipped computer labs with latest hardware and software</p>
                </div>
                <div class="facility-card">
                    <div class="facility-icon">
                        <i class="fas fa-chalkboard-teacher"></i>
                    </div>
                    <h3>Expert Faculty</h3>
                    <p>Experienced and certified instructors with industry knowledge</p>
                </div>
                <div class="facility-card">
                    <div class="facility-icon">
                        <i class="fas fa-certificate"></i>
                    </div>
                    <h3>Certification</h3>
                    <p>Professional certificates recognized by industries</p>
                </div>
                <div class="facility-card">
                    <div class="facility-icon">
                        <i class="fas fa-handshake"></i>
                    </div>
                    <h3>Placement Support</h3>
                    <p>Career guidance and placement assistance</p>
                </div>
            </div>
        </div>
    </section>

    <!-- WhatsApp Float Button -->
    <a href="https://wa.me/919389945343" class="whatsapp-float" target="_blank" title="Chat on WhatsApp">
        <i class="fab fa-whatsapp"></i>
    </a>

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
                <p><i class="fas fa-phone"></i> +91 9389945343 </p>
                <p><i class="fas fa-envelope"></i> drishticti@gmail.com</p>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2024 Drishti Computer Technology Institute. All Rights Reserved.</p>
        </div>
    </footer>

    <script src="js/main.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function toggleMenu() {
            const navMenu = document.querySelector('.nav-menu');
            navMenu.classList.toggle('active');
        }
    </script>
</body>
</html>
