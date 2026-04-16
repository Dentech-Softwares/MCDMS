<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'attendant') {
    header('Location: ../auth/login.php');
    exit;
}

$dairy_id = $_SESSION['dairy_id'];
require_once '../config/db.php';

// Get settings
$settings = $pdo->query("SELECT * FROM settings WHERE id = 1")->fetch();
$buying_price = $settings['buying_price'];
$selling_price = $settings['selling_price'];

// Today's stats
$today = date('Y-m-d');

// Milk collected today
$stmt = $pdo->prepare("SELECT SUM(litres) FROM milk_collections WHERE dairy_id = ? AND date = ?");
$stmt->execute([$dairy_id, $today]);
$milk_collected = $stmt->fetchColumn() ?? 0;

// Farmers served today
$stmt = $pdo->prepare("SELECT COUNT(DISTINCT farmer_id) FROM milk_collections WHERE dairy_id = ? AND date = ?");
$stmt->execute([$dairy_id, $today]);
$farmers_served = $stmt->fetchColumn() ?? 0;

// Total registered farmers in this dairy
$stmt = $pdo->prepare("SELECT COUNT(*) FROM farmers WHERE dairy_id = ?");
$stmt->execute([$dairy_id]);
$total_registered_farmers = $stmt->fetchColumn() ?? 0;

// Total records today
$stmt = $pdo->prepare("SELECT COUNT(*) FROM milk_collections WHERE dairy_id = ? AND date = ?");
$stmt->execute([$dairy_id, $today]);
$total_records = $stmt->fetchColumn() ?? 0;

// Estimated buying cost
$buying_cost = $milk_collected * $buying_price;

// Milk sold today
$stmt = $pdo->prepare("SELECT SUM(litres), SUM(total_amount) FROM milk_sales WHERE dairy_id = ? AND date = ?");
$stmt->execute([$dairy_id, $today]);
$sales = $stmt->fetch();
$milk_sold = $sales[0] ?? 0;
$selling_revenue = $sales[1] ?? 0;

// Profit
$profit = $selling_revenue - ($milk_sold * $buying_price);

$page_title = 'Dashboard';
$current_page = 'dashboard';
include '../includes/header.php';
?>

<div class="content">
    <div class="card-grid">
        <div class="stat-card">
            <div class="stat-icon icon-green"><i class="far fa-calendar-check"></i></div>
            <span class="stat-label">Today's Collection</span>
            <span class="stat-value"><?php echo number_format($milk_collected, 2); ?> L</span>
            <span class="stat-trend">+0.0%</span>
        </div>
        <div class="stat-card">
            <div class="stat-icon icon-blue"><i class="fas fa-users"></i></div>
            <span class="stat-label">Farmers Served</span>
            <span class="stat-value"><?php echo $farmers_served; ?></span>
        </div>
        <div class="stat-card">
            <div class="stat-icon icon-green"><i class="fas fa-id-card"></i></div>
            <span class="stat-label">Registered Farmers</span>
            <span class="stat-value"><?php echo $total_registered_farmers; ?></span>
        </div>
        <div class="stat-card">
            <div class="stat-icon icon-orange"><i class="fas fa-coins"></i></div>
            <span class="stat-label">Estimated Payout</span>
            <span class="stat-value">KES <?php echo number_format($buying_cost, 0); ?></span>
        </div>
        <div class="stat-card">
            <div class="stat-icon icon-red"><i class="fas fa-wallet"></i></div>
            <span class="stat-label">Pending Payments</span>
            <span class="stat-value">KES 0</span>
        </div>
    </div>

    <div class="action-grid">
        <a href="record_milk.php" class="action-card">
            <div class="action-icon"><i class="fas fa-plus-circle"></i></div>
            <span class="action-label">Record Milk</span>
        </a>
        <a href="farmers.php" class="action-card">
            <div class="action-icon"><i class="fas fa-users-cog"></i></div>
            <span class="action-label">Manage Farmers</span>
        </a>
        <a href="payments.php" class="action-card">
            <div class="action-icon"><i class="fas fa-money-check-alt"></i></div>
            <span class="action-label">Payments</span>
        </a>
        <a href="reports.php" class="action-card">
            <div class="action-icon"><i class="fas fa-chart-bar"></i></div>
            <span class="action-label">Reports</span>
        </a>
    </div>

    <div class="card">
        <h2 style="cursor: pointer;" onclick="window.toggleRecent()">Today's Collections <span>(<?php echo $total_records; ?> records)</span> <i class="fas fa-chevron-down" id="toggle-icon" style="font-size: 0.8em; color: var(--text-muted); transition: transform 0.3s; transform: rotate(180deg);"></i></h2>
        <div id="recent-activities" class="table-container hidden">
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Farmer No.</th>
                        <th>Farmer Name</th>
                        <th>Litres</th>
                        <th>Time</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $counter = 1;
                    $stmt = $pdo->prepare("SELECT mc.litres, mc.created_at, f.name, f.farmer_number FROM milk_collections mc JOIN farmers f ON mc.farmer_id = f.id WHERE mc.dairy_id = ? AND mc.date = ? ORDER BY mc.created_at ASC");
                    $stmt->execute([$dairy_id, $today]);
                    while ($row = $stmt->fetch()) {
                        echo "<tr>
                                <td>" . $counter++ . "</td>
                                <td><strong>" . htmlspecialchars($row['farmer_number'] ?? 'N/A') . "</strong></td>
                                <td>{$row['name']}</td>
                                <td>{$row['litres']} L</td>
                                <td>" . date('H:i', strtotime($row['created_at'])) . "</td>
                              </tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>