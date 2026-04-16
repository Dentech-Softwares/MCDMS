<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'attendant') {
    header('Location: ../auth/login.php');
    exit;
}

require_once '../config/db.php';

$force_change = isset($_SESSION['force_password_change']);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['change_password'])) {
        $current_password = $_POST['current_password'];
        $new_password = $_POST['new_password'];
        $confirm_password = $_POST['confirm_password'];

        if (empty($current_password) || empty($new_password) || empty($confirm_password)) {
            $error = 'Please fill in all fields.';
        } elseif ($new_password !== $confirm_password) {
            $error = 'New passwords do not match.';
        } elseif (strlen($new_password) < 6) {
            $error = 'New password must be at least 6 characters.';
        } else {
            // Verify current password
            $stmt = $pdo->prepare("SELECT password FROM attendants WHERE id = ?");
            $stmt->execute([$_SESSION['user_id']]);
            $attendant = $stmt->fetch();

            if (!password_verify($current_password, $attendant['password'])) {
                $error = 'Current password is incorrect.';
            } else {
                // Update password
                $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("UPDATE attendants SET password = ? WHERE id = ?");
                $stmt->execute([$hashed_password, $_SESSION['user_id']]);

                unset($_SESSION['force_password_change']);
                $success = 'Password changed successfully.';
            }
        }
    } elseif (isset($_POST['delete_account'])) {
        // Note: In real system, might want confirmation or admin approval
        $stmt = $pdo->prepare("DELETE FROM attendants WHERE id = ?");
        $stmt->execute([$_SESSION['user_id']]);
        session_destroy();
        header('Location: ../auth/login.php');
        exit;
    }
}

$page_title = 'Settings';
$current_page = 'settings';
include '../includes/header.php';
?>

<div class="content">
    <?php if ($force_change): ?>
        <div class="card">
            <div class="error-message">
                <strong>Security Notice:</strong> You must change your password before proceeding.
            </div>
        </div>
    <?php endif; ?>

    <div class="card">
        <h2>Change Password</h2>
        <form method="POST">
            <?php if (isset($error)): ?>
                <div class="error-message"><?php echo $error; ?></div>
            <?php endif; ?>
            <?php if (isset($success)): ?>
                <div class="success-message"><?php echo $success; ?></div>
            <?php endif; ?>
            <div class="form-group">
                <label for="current_password">Current Password</label>
                <input type="password" id="current_password" name="current_password" required>
            </div>
            <div class="form-group">
                <label for="new_password">New Password</label>
                <input type="password" id="new_password" name="new_password" required>
            </div>
            <div class="form-group">
                <label for="confirm_password">Confirm New Password</label>
                <input type="password" id="confirm_password" name="confirm_password" required>
            </div>
            <button type="submit" name="change_password" class="btn">Change Password</button>
        </form>
    </div>

    <div class="card">
        <h2>Account Management</h2>
        <p><strong>Warning:</strong> Deleting your account will remove all associated data and cannot be undone.</p>
        <form method="POST" onsubmit="return confirmDelete('Are you sure you want to delete your account? This action cannot be undone.')">
            <button type="submit" name="delete_account" class="btn btn-danger">Delete Account</button>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>