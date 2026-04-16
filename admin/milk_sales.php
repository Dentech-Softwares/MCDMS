<?php
session_start();
if (!isset($_SESSION['user_id']) || !in_array($_SESSION['user_role'], ['admin', 'super_admin'])) {
    header('Location: ../auth/login.php');
    exit;
}

require_once '../config/db.php';

// Get milk sales
$stmt = $pdo->query("SELECT ms.*, d.name as dairy_name FROM milk_sales ms JOIN dairies d ON ms.dairy_id = d.id ORDER BY ms.date ASC, ms.created_at ASC");
$sales = $stmt->fetchAll();

// Get settings for profit calculation
$settings = $pdo->query("SELECT buying_price FROM settings WHERE id = 1")->fetch();
$buying_price = $settings['buying_price'] ?? 0;

// Calculate totals for today
$today = date('Y-m-d');
$today_sales_stmt = $pdo->prepare("SELECT SUM(litres) as total_litres, SUM(total_amount) as total_revenue FROM milk_sales WHERE date = ?");
$today_sales_stmt->execute([$today]);
$today_data = $today_sales_stmt->fetch();

$today_litres = $today_data['total_litres'] ?? 0;
$today_revenue = $today_data['total_revenue'] ?? 0;
$today_cost = $today_litres * $buying_price;
$today_profit = $today_revenue - $today_cost;

$page_title = 'Milk Sales';
$current_page = 'milk_sales';
include '../includes/header.php';
?>

<div class="content">
    <div class="card-grid">
        <div class="stat-card">
            <div class="stat-icon icon-blue"><i class="fas fa-truck-loading"></i></div>
            <span class="stat-label">Total Sold Today</span>
            <span class="stat-value"><?php echo number_format($today_litres, 2); ?> L</span>
        </div>
        <div class="stat-card">
            <div class="stat-icon icon-orange"><i class="fas fa-coins"></i></div>
            <span class="stat-label">Revenue Today</span>
            <span class="stat-value">KES <?php echo number_format($today_revenue, 2); ?></span>
        </div>
        <div class="stat-card">
            <div class="stat-icon icon-green"><i class="fas fa-chart-line"></i></div>
            <span class="stat-label">Profit Today</span>
            <span class="stat-value">KES <?php echo number_format($today_profit, 2); ?></span>
        </div>
    </div>

    <div class="card">
        <div class="card-header-flex">
            <h2>Milk Sales Records</h2>
            <div class="search-box">
                <i class="fas fa-search"></i>
                <input type="text" id="tableSearch" placeholder="Search by buyer, dairy or date...">
            </div>
        </div>
        <div class="table-container">
            <table id="salesTable">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Date</th>
                        <th>Dairy Name</th>
                        <th>Buyer</th>
                        <th>Litres Sold</th>
                        <th>Total Amount</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $counter = 1; ?>
                    <?php foreach ($sales as $sale): ?>
                        <tr>
                            <td><?php echo $counter++; ?></td>
                            <td><?php echo $sale['date']; ?></td>
                            <td><?php echo htmlspecialchars($sale['dairy_name']); ?></td>
                            <td><?php echo htmlspecialchars($sale['buyer']); ?></td>
                            <td><?php echo number_format($sale['litres'], 2); ?> L</td>
                            <td>KES <?php echo number_format($sale['total_amount'], 2); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
document.getElementById('tableSearch').addEventListener('keyup', function() {
    const filter = this.value.toLowerCase();
    const rows = document.querySelectorAll('#salesTable tbody tr');
    
    rows.forEach(row => {
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(filter) ? '' : 'none';
    });
});
</script>

<?php include '../includes/footer.php'; ?>