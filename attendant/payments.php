<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'attendant') {
    header('Location: ../auth/login.php');
    exit;
}

$dairy_id = $_SESSION['dairy_id'];
require_once '../config/db.php';

// Get buying price
$settings = $pdo->query("SELECT buying_price FROM settings WHERE id = 1")->fetch();
$buying_price = $settings['buying_price'];

// Get payments for farmers in this dairy
$stmt = $pdo->prepare("
    SELECT 
        f.id,
        f.name,
        f.farmer_number,
        COALESCE(SUM(mc.litres), 0) as total_litres,
        COALESCE(SUM(mc.litres), 0) * ? as total_amount
    FROM farmers f 
    LEFT JOIN milk_collections mc ON f.id = mc.farmer_id AND DATE(mc.date) = CURDATE()
    WHERE f.dairy_id = ?
    GROUP BY f.id, f.name, f.farmer_number
    ORDER BY CAST(f.farmer_number AS UNSIGNED) ASC
");
$stmt->execute([$buying_price, $dairy_id]);
$payments = $stmt->fetchAll();

$page_title = 'Payments';
$current_page = 'payments';
include '../includes/header.php';
?>

<div class="content">
    <div class="card">
        <h2>Today's Farmer Payments</h2>
        <p><strong>Buying Price:</strong> KES <?php echo number_format($buying_price, 2); ?> per litre</p>
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Farmer No.</th>
                        <th>Farmer Name</th>
                        <th>Total Litres Today</th>
                        <th>Amount Payable</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $counter = 1; ?>
                    <?php foreach ($payments as $payment): ?>
                        <tr>
                            <td><?php echo $counter++; ?></td>
                            <td><strong><?php echo htmlspecialchars($payment['farmer_number'] ?? 'N/A'); ?></strong></td>
                            <td><?php echo htmlspecialchars($payment['name']); ?></td>
                            <td><?php echo number_format($payment['total_litres'], 2); ?> L</td>
                            <td>KES <?php echo number_format($payment['total_amount'], 2); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>