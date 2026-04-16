<?php
session_start();
require_once 'config/db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
<<<<<<< HEAD
    <title>Murang'a Dairy - Milk Cooling Plant Management System</title>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body class="modern-home">
=======
    <title>Murang'a County Dairy Monitoring System</title>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
>>>>>>> 1fba6c8eba931eb17a14dc0d40b696d0a51a67b4
    <?php
    // Check if user is logged in
    if (isset($_SESSION['user_id'])) {
        if ($_SESSION['user_role'] == 'admin' || $_SESSION['user_role'] == 'super_admin') {
            header('Location: admin/dashboard.php');
            exit;
        } elseif ($_SESSION['user_role'] == 'attendant') {
            header('Location: attendant/dashboard.php');
            exit;
        }
    }

    // Get stats
    try {
<<<<<<< HEAD
        $total_farmers = $pdo->query("SELECT COUNT(*) FROM farmers")->fetchColumn() ?? 0;
        $total_records = $pdo->query("SELECT COUNT(*) FROM milk_collections")->fetchColumn() ?? 0;
    } catch (Exception $e) {
        $total_farmers = 0;
        $total_records = 0;
=======
        // AUTO-SEEDER: Uncomment the line below once to add 50 farmers per dairy, then comment it back.
        // include 'seed_farmers.php'; 
        
        $total_dairies = $pdo->query("SELECT COUNT(*) FROM dairies WHERE status = 'active'")->fetchColumn() ?? 0;
        $total_farmers = $pdo->query("SELECT COUNT(*) FROM farmers")->fetchColumn() ?? 0;
        $total_collections = $pdo->query("SELECT SUM(litres) FROM milk_collections WHERE DATE(date) = CURDATE()")->fetchColumn() ?? 0;
    } catch (Exception $e) {
        $total_dairies = $total_farmers = $total_collections = 0;
>>>>>>> 1fba6c8eba931eb17a14dc0d40b696d0a51a67b4
    }
    ?>

    <!-- Top Navigation -->
    <header class="top-nav">
        <div class="nav-container">
            <div class="nav-brand">
<<<<<<< HEAD
                <i class="fas fa-glass-whiskey" style="font-size: 2rem;"></i>
                <span>Murang'a Dairies</span>
            </div>
            <div class="nav-buttons">
                <a href="auth/login.php" class="nav-btn btn-signin">Sign In</a>
                <a href="auth/register.php" class="nav-btn btn-register">Register</a>
=======
                <i class="fas fa-cow"></i>
                Murang'a County Dairy Monitoring System
            </div>
            <div class="nav-buttons">
                <a href="auth/login.php?role=admin" class="nav-btn admin-btn">Admin Login</a>
                <a href="auth/login.php?role=attendant" class="nav-btn attendant-btn">Attendant Login</a>
>>>>>>> 1fba6c8eba931eb17a14dc0d40b696d0a51a67b4
            </div>
        </div>
    </header>

    <!-- Hero Section -->
<<<<<<< HEAD
    <section class="hero-modern">
        <div class="container">
            <div class="hero-content">
                <h1>Murang'a County Dairy Management System</h1>
                <p>Complete solution for milk cooling plants. Track collections, manage farmers, process payments & generate reports - all in one powerful platform.</p>
                <div class="hero-btns">
                    <a href="auth/login.php" class="btn btn-get-started">
                        🚀 Get Started
                    </a>
                    <a href="#features" class="btn btn-learn-more">Learn More</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats-modern">
        <div class="container">
            <p class="trusted-text">Trusted by hundreds of dairy businesses to manage their milk collection and payment operations efficiently.</p>
            <div class="stats-container">
                <div class="stat-item">
                    <h2><?php echo $total_farmers > 500 ? $total_farmers : '500+'; ?></h2>
                    <p>Active Farmers</p>
                </div>
                <div class="stat-item">
                    <h2><?php echo $total_records > 50000 ? number_format($total_records/1000, 0).'K+' : '50K+'; ?></h2>
                    <p>Monthly Records</p>
                </div>
                <div class="stat-item">
                    <h2>99.9%</h2>
                    <p>System Uptime</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="features-modern">
        <div class="container">
            <h2>Powerful Features</h2>
            <p class="subtitle">Everything you need to run your dairy business efficiently</p>
            
            <div class="features-grid-modern">
                <div class="feature-card-modern">
                    <div class="icon-box"><i class="fas fa-chart-bar"></i></div>
                    <h3>Real-time Dashboard</h3>
                    <p>Monitor daily collections, sales, farmer contributions and key metrics at a glance with live updates.</p>
                </div>
                <div class="feature-card-modern">
                    <div class="icon-box"><i class="fas fa-user-friends"></i></div>
                    <h3>Farmer Management</h3>
                    <p>Complete farmer profiles with contact details, delivery history and payment tracking per farmer.</p>
                </div>
                <div class="feature-card-modern">
                    <div class="icon-box"><i class="fas fa-file-invoice"></i></div>
                    <h3>Milk Records</h3>
                    <p>Record collections with liters, fat/SNF tests, quality grades and automatic price calculations.</p>
                </div>
                <div class="feature-card-modern">
                    <div class="icon-box"><i class="fas fa-money-bill-wave"></i></div>
                    <h3>Payment Processing</h3>
                    <p>Automated farmer payments based on quality & quantity. Track pending and completed payments.</p>
                </div>
                <div class="feature-card-modern">
                    <div class="icon-box"><i class="fas fa-file-alt"></i></div>
                    <h3>Detailed Reports</h3>
                    <p>Comprehensive reports on collections, payments, revenue summaries and export capabilities.</p>
                </div>
                <div class="feature-card-modern">
                    <div class="icon-box"><i class="fas fa-shield-alt"></i></div>
                    <h3>Role-based Access</h3>
                    <p>Secure multi-user system with separate admin and attendant roles and permissions.</p>
=======
    <section class="hero">
        <div class="hero-content">
            <h1>Welcome to MCDMS</h1>
            <p>Empowering dairy farmers and administrators with real-time monitoring, efficient collection tracking, and seamless payment management in Murang'a County.</p>
            <div class="hero-actions">
                <a href="auth/login.php?role=admin" class="btn-primary">Admin Login</a>
                <a href="auth/login.php?role=attendant" class="btn-secondary">Attendant Login</a>
            </div>
        </div>
        <div class="hero-bg"></div>
    </section>

    <!-- Features Section -->
    <section class="features">
        <div class="container">
            <h2>Key Features</h2>
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-tachometer-alt"></i>
                    </div>
                    <h3>Real-time Dashboard</h3>
                    <p>Monitor milk collection, sales, and payments with live updates and comprehensive analytics.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <h3>Farmers Management</h3>
                    <p>Track farmer details, milk deliveries, and payment records efficiently.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-building"></i>
                    </div>
                    <h3>Dairy Oversight</h3>
                    <p>Manage multiple cooling dairies and their operations seamlessly.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-chart-bar"></i>
                    </div>
                    <h3>Comprehensive Reports</h3>
                    <p>Generate detailed reports for collection, sales, and profitability analysis.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-money-bill-wave"></i>
                    </div>
                    <h3>Payment Tracking</h3>
                    <p>Ensure fair and timely payments to farmers and buyers.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h3>Secure & Reliable</h3>
                    <p>Built with security best practices for data protection and integrity.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- System Overview Section -->
    <section class="overview">
        <div class="container">
            <h2>System Overview</h2>
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-number"><?php echo number_format($total_dairies); ?></div>
                    <div class="stat-label">Active Dairies</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><?php echo number_format($total_farmers); ?></div>
                    <div class="stat-label">Registered Farmers</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><?php echo number_format($total_collections, 1); ?>L</div>
                    <div class="stat-label">Milk Collected Today</div>
>>>>>>> 1fba6c8eba931eb17a14dc0d40b696d0a51a67b4
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
<<<<<<< HEAD
    <section class="about-modern">
        <div class="container">
            <div class="about-grid">
                <div class="about-text">
                    <h2>Built for Modern Dairy Plants</h2>
                    <p>Smart Dairy streamlines your daily operations, reduces manual work and provides valuable insights. Whether you manage a small cooperative or large cooling plant, our system scales to your needs.</p>
                    <p>Our platform ensures that every drop of milk is accounted for, and every farmer is paid accurately and on time, fostering trust and growth in your dairy community.</p>
                </div>
                <div class="about-image">
                    <img src="image cow.png" alt="Dairy Farming in Murang'a">
                </div>
=======
    <section class="about">
        <div class="container">
            <h2>About the System</h2>
            <div class="about-content">
                <p>The Murang'a County Dairy Monitoring System (MCDMS) is designed to streamline dairy operations in Murang'a County. It provides administrators and dairy attendants with powerful tools to manage milk collection from farmers, track sales to buyers, and ensure accurate payment calculations.</p>
                <p>Built with modern web technologies, the system ensures data integrity, security, and ease of use. Our platform supports real-time monitoring and reporting to help improve efficiency in the dairy sector.</p>
                <p>For any inquiries, contact the Murang'a County Agriculture Department.</p>
>>>>>>> 1fba6c8eba931eb17a14dc0d40b696d0a51a67b4
            </div>
        </div>
    </section>

<<<<<<< HEAD
    <!-- CTA Section -->
    <section class="cta-modern">
        <div class="container">
            <h2>Ready to Transform Your Dairy Operations?</h2>
            <a href="auth/register.php" class="btn-cta">Get Started Now</a><br><br><br>
            <p>&copy; 2026 Murang'a County Dairy Management System. All rights reserved.</p>
        </div>
    </section>

  

    <script src="<?php echo BASE_URL; ?>assets/js/script.js"></script>
</body>
</html>
=======
    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <p>&copy; 2026 Murang'a County Government. All rights reserved.</p>
        </div>
    </footer>

    <script src="<?php echo BASE_URL; ?>assets/js/script.js"></script>
</body>
</html>
>>>>>>> 1fba6c8eba931eb17a14dc0d40b696d0a51a67b4
