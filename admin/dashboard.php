<?php
session_start();
if (!isset($_SESSION['user_id']) || !in_array($_SESSION['user_role'], ['admin', 'super_admin'])) {
    header('Location: ../auth/login.php');
    exit;
}

require_once '../config/db.php';

// Get statistics
$total_dairies = $pdo->query("SELECT COUNT(*) FROM dairies WHERE status = 'active'")->fetchColumn();
$total_milk_collected = $pdo->query("SELECT SUM(litres) FROM milk_collections WHERE DATE(date) = CURDATE()")->fetchColumn() ?? 0;
$total_milk_sold = $pdo->query("SELECT SUM(litres) FROM milk_sales WHERE DATE(date) = CURDATE()")->fetchColumn() ?? 0;

// Get prices for calculations
$settings = $pdo->query("SELECT buying_price, selling_price FROM settings WHERE id = 1")->fetch();
$buying_price = $settings['buying_price'] ?? 0;
$selling_price = $settings['selling_price'] ?? 0;

$estimated_cost = $total_milk_collected * $buying_price;

// Calculate profit (Revenue from sales - Cost of that sold milk)
$total_revenue = $pdo->query("SELECT SUM(total_amount) FROM milk_sales WHERE DATE(date) = CURDATE()")->fetchColumn() ?? 0;
$cost_of_sold_milk = $total_milk_sold * $buying_price;
$total_profit = $total_revenue - $cost_of_sold_milk;

$page_title = 'Dashboard';
$current_page = 'dashboard';
include '../includes/header.php';
?>

<div class="content">
    <div class="card-grid">
        <div class="stat-card">
            <div class="stat-icon icon-blue"><i class="fas fa-building"></i></div>
            <span class="stat-label">Total Dairies</span>
            <span class="stat-value"><?php echo number_format($total_dairies); ?></span>
        </div>
        <div class="stat-card">
            <div class="stat-icon icon-red"><i class="fas fa-glass-whiskey"></i></div>
            <span class="stat-label">Milk Collected</span>
            <span class="stat-value"><?php echo number_format($total_milk_collected, 2); ?> L</span>
        </div>
        <div class="stat-card">
            <div class="stat-icon icon-green"><i class="fas fa-hand-holding-usd"></i></div>
            <span class="stat-label">Estimated Cost</span>
            <span class="stat-value">KES <?php echo number_format($estimated_cost, 0); ?></span>
        </div>
        <div class="stat-card">
            <div class="stat-icon icon-orange"><i class="fas fa-chart-line"></i></div>
            <span class="stat-label">Total Profit</span>
            <span class="stat-value">KES <?php echo number_format($total_profit, 0); ?></span>
        </div>
    </div>

    <div class="action-grid">
        <a href="dairies.php" class="action-card">
            <div class="action-icon"><i class="fas fa-plus-circle"></i></div>
            <span class="action-label">Manage Dairies</span>
        </a>
        <a href="farmers.php" class="action-card">
            <div class="action-icon"><i class="fas fa-users-cog"></i></div>
            <span class="action-label">Manage Farmers</span>
        </a>
        <a href="milk_sales.php" class="action-card">
            <div class="action-icon"><i class="fas fa-truck"></i></div>
            <span class="action-label">Milk Sales</span>
        </a>
        <a href="reports.php" class="action-card">
            <div class="action-icon"><i class="fas fa-chart-line"></i></div>
            <span class="action-label">Reports</span>
        </a>
    </div>

    <div class="card">
        <h2 style="cursor: pointer;" onclick="window.toggleRecent()">Recent Activity <i class="fas fa-chevron-down" id="toggle-icon" style="font-size: 0.8em; color: var(--text-muted); transition: transform 0.3s; transform: rotate(180deg);"></i></h2>
        <div id="recent-activities" class="table-container hidden">
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Date</th>
                        <th>Activity</th>
                        <th>Farmer</th>
                        <th>Dairy</th>
                        <th>Litres</th>
                        <th>Amount</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $counter = 1;
                    // Get recent milk collections
                    $stmt = $pdo->query("SELECT mc.date, f.name as farmer, d.name as dairy, mc.litres FROM milk_collections mc JOIN farmers f ON mc.farmer_id = f.id JOIN dairies d ON mc.dairy_id = d.id ORDER BY mc.created_at ASC LIMIT 5");
                    while ($row = $stmt->fetch()) {
                        echo "<tr>
                                <td>" . $counter++ . "</td>
                                <td>{$row['date']}</td>
                                <td>Milk Collection</td>
                                <td>{$row['farmer']}</td>
                                <td>{$row['dairy']}</td>
                                <td>{$row['litres']} L</td>
                                <td>-</td>
                              </tr>";
                    }

                    // Get recent sales
                    $stmt = $pdo->query("SELECT ms.date, d.name as dairy, ms.litres, ms.total_amount FROM milk_sales ms JOIN dairies d ON ms.dairy_id = d.id ORDER BY ms.created_at ASC LIMIT 5");
                    while ($row = $stmt->fetch()) {
                        echo "<tr>
                                <td>" . $counter++ . "</td>
                                <td>{$row['date']}</td>
                                <td>Milk Sale</td>
                                <td>-</td>
                                <td>{$row['dairy']}</td>
                                <td>{$row['litres']} L</td>
                                <td>KES {$row['total_amount']}</td>
                              </tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>