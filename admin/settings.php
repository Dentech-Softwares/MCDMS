<?php
session_start();
if (!isset($_SESSION['user_id']) || !in_array($_SESSION['user_role'], ['admin', 'super_admin'])) {
    header('Location: ../auth/login.php');
    exit;
}

require_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['update_prices'])) {
        $buying_price = $_POST['buying_price'];
        $selling_price = $_POST['selling_price'];

        $stmt = $pdo->prepare("UPDATE settings SET buying_price = ?, selling_price = ? WHERE id = 1");
        $stmt->execute([$buying_price, $selling_price]);
        $success = 'Prices updated successfully.';
    }
}

// Get settings
$settings = $pdo->query("SELECT * FROM settings WHERE id = 1")->fetch();

$page_title = 'Settings';
$current_page = 'settings';
include '../includes/header.php';
?>

<div class="content">
    <div class="card">
        <h2>Price Settings</h2>
        <form method="POST">
            <?php if (isset($success)): ?>
                <div class="success-message"><?php echo $success; ?></div>
            <?php endif; ?>
            <div class="form-group">
                <label for="buying_price">Buying Price (KES per litre)</label>
                <input type="number" id="buying_price" name="buying_price" step="0.01" value="<?php echo $settings['buying_price']; ?>" required>
            </div>
            <div class="form-group">
                <label for="selling_price">Selling Price (KES per litre)</label>
                <input type="number" id="selling_price" name="selling_price" step="0.01" value="<?php echo $settings['selling_price']; ?>" required>
            </div>
            <button type="submit" name="update_prices" class="btn">Update Prices</button>
        </form>
    </div>

    <div class="card">
        <h2>System Information</h2>
        <p><strong>Total Dairies:</strong> <?php echo $pdo->query("SELECT COUNT(*) FROM dairies")->fetchColumn(); ?></p>
        <p><strong>Total Farmers:</strong> <?php echo $pdo->query("SELECT COUNT(*) FROM farmers")->fetchColumn(); ?></p>
        <p><strong>Total Milk Collected Today:</strong> <?php echo number_format($pdo->query("SELECT SUM(litres) FROM milk_collections WHERE DATE(date) = CURDATE()")->fetchColumn() ?? 0, 2); ?> L</p>
        <p><strong>Total Revenue Today:</strong> KES <?php echo number_format($pdo->query("SELECT SUM(total_amount) FROM milk_sales WHERE DATE(date) = CURDATE()")->fetchColumn() ?? 0, 2); ?></p>
    </div>
</div>

<?php include '../includes/footer.php'; ?>