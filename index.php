<?php
session_start();
require_once 'config/db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Murang'a County Dairy Monitoring System</title>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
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
        // AUTO-SEEDER: Uncomment the line below once to add 50 farmers per dairy, then comment it back.
        // include 'seed_farmers.php'; 
        
        $total_dairies = $pdo->query("SELECT COUNT(*) FROM dairies WHERE status = 'active'")->fetchColumn() ?? 0;
        $total_farmers = $pdo->query("SELECT COUNT(*) FROM farmers")->fetchColumn() ?? 0;
        $total_collections = $pdo->query("SELECT SUM(litres) FROM milk_collections WHERE DATE(date) = CURDATE()")->fetchColumn() ?? 0;
    } catch (Exception $e) {
        $total_dairies = $total_farmers = $total_collections = 0;
    }
    ?>

    <!-- Top Navigation -->
    <header class="top-nav">
        <div class="nav-container">
            <div class="nav-brand">
                <i class="fas fa-cow"></i>
                Murang'a County Dairy Monitoring System
            </div>
            <div class="nav-buttons">
                <a href="auth/login.php?role=admin" class="nav-btn admin-btn">Admin Login</a>
                <a href="auth/login.php?role=attendant" class="nav-btn attendant-btn">Attendant Login</a>
            </div>
        </div>
    </header>

    <!-- Hero Section -->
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
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section class="about">
        <div class="container">
            <h2>About the System</h2>
            <div class="about-content">
                <p>The Murang'a County Dairy Monitoring System (MCDMS) is designed to streamline dairy operations in Murang'a County. It provides administrators and dairy attendants with powerful tools to manage milk collection from farmers, track sales to buyers, and ensure accurate payment calculations.</p>
                <p>Built with modern web technologies, the system ensures data integrity, security, and ease of use. Our platform supports real-time monitoring and reporting to help improve efficiency in the dairy sector.</p>
                <p>For any inquiries, contact the Murang'a County Agriculture Department.</p>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <p>&copy; 2026 Murang'a County Government. All rights reserved.</p>
        </div>
    </footer>

    <script src="<?php echo BASE_URL; ?>assets/js/script.js"></script>
</body>
</html>