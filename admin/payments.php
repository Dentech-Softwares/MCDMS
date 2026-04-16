<?php
session_start();
if (!isset($_SESSION['user_id']) || !in_array($_SESSION['user_role'], ['admin', 'super_admin'])) {
    header('Location: ../auth/login.php');
    exit;
}

require_once '../config/db.php';

// Get buying price
$settings = $pdo->query("SELECT * FROM settings WHERE id = 1")->fetch();
$buying_price = $settings['buying_price'] ?? 25.00;

// Get payments data
$stmt = $pdo->query("
    SELECT 
        d.id, 
        d.name as dairy_name,
        COALESCE(SUM(mc.litres), 0) as total_litres,
        COALESCE(SUM(mc.litres), 0) * $buying_price as amount_payable
    FROM dairies d 
    LEFT JOIN milk_collections mc ON d.id = mc.dairy_id AND DATE(mc.date) = CURDATE()
    GROUP BY d.id, d.name
    ORDER BY d.name
");
$payments = $stmt->fetchAll();

$page_title = 'Payments';
$current_page = 'payments';
include '../includes/header.php';
?>

<div class="content">
    <div class="card">
        <h2>Today's Payments</h2>
        <p><strong>Buying Price:</strong> KES <?php echo number_format($buying_price, 2); ?> per litre</p>
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Dairy</th>
                        <th>Total Litres</th>
                        <th>Amount Payable</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $counter = 1; ?>
                    <?php foreach ($payments as $payment): ?>
                        <tr>
                            <td><?php echo $counter++; ?></td>
                            <td><?php echo htmlspecialchars($payment['dairy_name']); ?></td>
                            <td><?php echo number_format($payment['total_litres'], 2); ?> L</td>
                            <td>KES <?php echo number_format($payment['amount_payable'], 2); ?></td>
                            <td>
                                <button onclick="markPaid(<?php echo $payment['id']; ?>, <?php echo $payment['amount_payable']; ?>)" class="btn">Mark as Paid</button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
function markPaid(dairyId, amount) {
    if (confirm('Mark payment of KES ' + amount.toFixed(2) + ' as paid?')) {
        // Here you could add AJAX to mark as paid, for now just alert
        alert('Payment marked as paid. (Note: Actual implementation would save to database)');
    }
}
</script>

<?php include '../includes/footer.php'; ?>