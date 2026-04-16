<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title ?? 'MCDMS'; ?></title>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <div class="wrapper">
        <?php if (isset($_SESSION['user_id'])): ?>
            <?php 
            // Fetch dairy name if not in session (for attendants)
            if ($_SESSION['user_role'] == 'attendant' && !isset($_SESSION['dairy_name'])) {
                require_once '../config/db.php';
                $stmt = $pdo->prepare("SELECT name FROM dairies WHERE id = ?");
                $stmt->execute([$_SESSION['dairy_id']]);
                $_SESSION['dairy_name'] = $stmt->fetchColumn() ?? 'MCDMS';
            }
            include 'sidebar.php'; 
            ?>
            <div class="main-content">
        <?php else: ?>
            <div class="main-content full-width">
        <?php endif; ?>
            <header class="header">
                <div class="header-left">
                    <h1><?php echo $page_title ?? 'Dashboard'; ?></h1>
                    <p>Welcome back, <?php echo $_SESSION['user_name'] ?? 'User'; ?></p>
                </div>
                <div class="header-right">
                    <div class="notification-bell">
                        <i class="far fa-bell"></i>
                        <div class="notification-dot"></div>
                    </div>
                    <div class="user-profile-container">
                        <div class="user-profile-dropdown" id="userProfileTrigger" onclick="window.toggleProfileDropdown(event)">
                            <div class="user-avatar">
                                <?php 
                                $names = explode(' ', $_SESSION['user_name'] ?? 'User');
                                $initials = '';
                                foreach ($names as $n) $initials .= strtoupper(substr($n, 0, 1));
                                echo substr($initials, 0, 2);
                                ?>
                            </div>
                            <div class="user-info">
                                <span class="name"><?php echo $_SESSION['user_name'] ?? 'User'; ?></span>
                                <span class="role"><?php echo ucfirst($_SESSION['user_role'] ?? 'User'); ?></span>
                            </div>
                            <i class="fas fa-chevron-down" style="font-size: 0.7em; color: var(--text-muted);"></i>
                        </div>
                        <div class="profile-dropdown-menu" id="profileDropdown">
                            <div class="dropdown-header">
                                <span class="full-name"><?php echo $_SESSION['user_name'] ?? 'User'; ?></span>
                                <span class="phone"><?php echo $_SESSION['user_phone'] ?? ''; ?></span>
                            </div>
                            <div class="dropdown-divider"></div>
                            <a href="../<?php echo $_SESSION['user_role'] == 'attendant' ? 'attendant' : 'admin'; ?>/settings.php" class="dropdown-item">
                                <i class="fas fa-cog"></i> Settings
                            </a>
                            <div class="dropdown-divider"></div>
                            <a href="../auth/logout.php" class="logout-link">
                                <i class="fas fa-sign-out-alt"></i> Logout
                            </a>
                        </div>
                    </div>
                </div>
            </header>