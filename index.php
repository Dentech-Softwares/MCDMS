<?php
session_start();
require_once 'config/db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Murang'a Dairy - Milk Cooling Plant Management System</title>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body class="modern-home">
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
        $total_farmers = $pdo->query("SELECT COUNT(*) FROM farmers")->fetchColumn() ?? 0;
        $total_records = $pdo->query("SELECT COUNT(*) FROM milk_collections")->fetchColumn() ?? 0;
    } catch (Exception $e) {
        $total_farmers = 0;
        $total_records = 0;
    }
    ?>

    <!-- Top Navigation -->
    <header class="top-nav">
        <div class="nav-container">
            <div class="nav-brand">
                <i class="fas fa-glass-whiskey" style="font-size: 2rem;"></i>
                <span>Murang'a Dairies</span>
            </div>
            <div class="nav-buttons">
                <a href="auth/login.php" class="nav-btn btn-signin">Sign In</a>
                <a href="auth/register.php" class="nav-btn btn-register">Register</a>
            </div>
        </div>
    </header>

    <!-- Hero Section -->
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
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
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
            </div>
        </div>
    </section>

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
