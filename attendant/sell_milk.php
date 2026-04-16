<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'attendant') {
    header('Location: ../auth/login.php');
    exit;
}

$dairy_id = $_SESSION['dairy_id'];
require_once '../config/db.php';

// Get selling price from settings
$settings = $pdo->query("SELECT * FROM settings WHERE id = 1")->fetch();
$selling_price = $settings['selling_price'] ?? 30.00;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $litres = $_POST['litres'];
    $buyer = trim($_POST['buyer']);
    $date = date('Y-m-d');

    if (empty($litres) || empty($buyer) || $litres <= 0) {
        $error = 'Please fill in all fields with valid values.';
    } else {
        $total_amount = $litres * $selling_price;
        $stmt = $pdo->prepare("INSERT INTO milk_sales (dairy_id, buyer, litres, price_per_litre, total_amount, date) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$dairy_id, $buyer, $litres, $selling_price, $total_amount, $date]);
        $success = 'Milk sale recorded successfully.';
    }
}

$page_title = 'Record Milk Sale';
$current_page = 'sell_milk';
include '../includes/header.php';
?>

<div class="content">
    <div class="card">
        <h2>Record Milk Sale</h2>
        <form method="POST">
            <?php if (isset($error)): ?>
                <div class="error-message"><?php echo $error; ?></div>
            <?php endif; ?>
            <?php if (isset($success)): ?>
                <div class="success-message"><?php echo $success; ?></div>
            <?php endif; ?>
            <div class="form-group">
                <label for="litres">Litres</label>
                <input type="number" id="litres" name="litres" step="0.01" min="0.01" required>
            </div>
            <div class="form-group">
                <label for="buyer">Buyer</label>
                <input type="text" id="buyer" name="buyer" required placeholder="e.g., Brookside, KCC">
            </div>
            <div class="form-group">
                <label>Price per Litre</label>
                <div class="price-display">KES <?php echo number_format($selling_price, 2); ?> (set by admin)</div>
            </div>
            <button type="submit" class="btn">Record Sale</button>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>