<?php
session_start();
require_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $phone = trim($_POST['phone']);
    $password = $_POST['password'];

    // Validate input
    if (empty($phone) || empty($password)) {
        $error = 'Please fill in all fields.';
    } else {
        // Check if admin user
        $stmt = $pdo->prepare("SELECT * FROM users WHERE phone = ?");
        $stmt->execute([$phone]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['full_name'];
            $_SESSION['user_phone'] = $user['phone'];
            $_SESSION['user_role'] = $user['role'];
            header('Location: ../admin/dashboard.php');
            exit;
        }

        // Check if attendant
        $stmt = $pdo->prepare("SELECT * FROM attendants WHERE phone = ?");
        $stmt->execute([$phone]);
        $attendant = $stmt->fetch();

        if ($attendant && password_verify($password, $attendant['password'])) {
            $_SESSION['user_id'] = $attendant['id'];
            $_SESSION['user_name'] = $attendant['full_name'];
            $_SESSION['user_phone'] = $attendant['phone'];
            $_SESSION['user_role'] = 'attendant';
            $_SESSION['dairy_id'] = $attendant['dairy_id'];

            // Fetch dairy name
            $stmt = $pdo->prepare("SELECT name FROM dairies WHERE id = ?");
            $stmt->execute([$attendant['dairy_id']]);
            $_SESSION['dairy_name'] = $stmt->fetchColumn() ?? 'MCDMS';

            // Check if first login (password is default)
            if ($password === '123456') {
                $_SESSION['force_password_change'] = true;
            }

            header('Location: ../attendant/dashboard.php');
            exit;
        }

        $error = 'Invalid phone number or password.';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - MCDMS</title>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="login-body">
    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <h2><i class="fas fa-user-circle"></i> Murang'a County Dairy Monitoring System</h2>
                <p>Please login to continue</p>
            </div>
            <form method="POST" class="login-form">
                <?php if (isset($error)): ?>
                    <div class="error-message"><?php echo $error; ?></div>
                <?php endif; ?>
                <div class="form-group">
                    <label for="phone"><i class="fas fa-phone"></i> Phone Number</label>
                    <input type="text" id="phone" name="phone" required placeholder="Enter your phone number">
                </div>
                <div class="form-group">
                    <label for="password"><i class="fas fa-lock"></i> Password</label>
                    <input type="password" id="password" name="password" required placeholder="Enter your password">
                </div>
                <button type="submit" class="login-btn"><i class="fas fa-sign-in-alt"></i> Login</button>
            </form>
            <div class="login-footer">
                <p>Don't have an account? <a href="register.php">Register as Admin</a></p>
                <p><a href="../index.php" class="nav-btn"><i class="fas fa-home"></i> Home</a></p>
            </div>
        </div>
    </div>
</body>
</html>