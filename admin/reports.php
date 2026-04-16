<?php
session_start();
if (!isset($_SESSION['user_id']) || !in_array($_SESSION['user_role'], ['admin', 'super_admin'])) {
    header('Location: ../auth/login.php');
    exit;
}

require_once '../config/db.php';

// Default to today's report
$period = $_GET['period'] ?? 'daily';
$date = $_GET['date'] ?? date('Y-m-d');

switch ($period) {
    case 'weekly':
        $start_date = date('Y-m-d', strtotime('monday this week', strtotime($date)));
        $end_date = date('Y-m-d', strtotime('sunday this week', strtotime($date)));
        break;
    case 'monthly':
        $start_date = date('Y-m-01', strtotime($date));
        $end_date = date('Y-m-t', strtotime($date));
        break;
    default: // daily
        $start_date = $end_date = $date;
}

// Get collections
$stmt = $pdo->prepare("SELECT SUM(litres) FROM milk_collections WHERE date BETWEEN ? AND ?");
$stmt->execute([$start_date, $end_date]);
$total_collections = $stmt->fetchColumn() ?? 0;

// Get sales
$stmt = $pdo->prepare("SELECT SUM(litres), SUM(total_amount) FROM milk_sales WHERE date BETWEEN ? AND ?");
$stmt->execute([$start_date, $end_date]);
$sales = $stmt->fetch();
$total_sales_litres = $sales[0] ?? 0;
$total_sales_amount = $sales[1] ?? 0;

// Get settings for prices
$settings = $pdo->query("SELECT * FROM settings WHERE id = 1")->fetch();
$buying_price = $settings['buying_price'];
$selling_price = $settings['selling_price'];

// Calculate profit (sales revenue - buying cost for sold milk)
$profit = $total_sales_amount - ($total_sales_litres * $buying_price);

$page_title = 'Reports';
$current_page = 'reports';
include '../includes/header.php';
?>

<div class="content">
    <div class="card">
        <h2>Generate Reports</h2>
        <form method="GET" style="display: flex; gap: 10px; align-items: end;">
            <div class="form-group" style="margin: 0;">
                <label for="period">Period</label>
                <select id="period" name="period">
                    <option value="daily" <?php echo $period == 'daily' ? 'selected' : ''; ?>>Daily</option>
                    <option value="weekly" <?php echo $period == 'weekly' ? 'selected' : ''; ?>>Weekly</option>
                    <option value="monthly" <?php echo $period == 'monthly' ? 'selected' : ''; ?>>Monthly</option>
                </select>
            </div>
            <div class="form-group" style="margin: 0;">
                <label for="date">Date</label>
                <input type="date" id="date" name="date" value="<?php echo $date; ?>">
            </div>
            <button type="submit" class="btn">Generate Report</button>
        </form>
    </div>

    <div class="card">
        <h2><?php echo ucfirst($period); ?> Report (<?php echo $start_date == $end_date ? $start_date : $start_date . ' to ' . $end_date; ?>)</h2>
        <div class="card-grid">
            <div class="stat-card">
                <h3><?php echo number_format($total_collections, 2); ?> L</h3>
                <p>Milk Collected</p>
            </div>
            <div class="stat-card">
                <h3><?php echo number_format($total_sales_litres, 2); ?> L</h3>
                <p>Milk Sold</p>
            </div>
            <div class="stat-card">
                <h3>KES <?php echo number_format($total_sales_amount, 2); ?></h3>
                <p>Sales Revenue</p>
            </div>
            <div class="stat-card">
                <h3>KES <?php echo number_format($profit, 2); ?></h3>
                <p>Profit</p>
            </div>
        </div>
    </div>

    <div class="card">
        <h2>Detailed Collections</h2>
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Farmer No.</th>
                        <th>Farmer Name</th>
                        <th>Litres</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $counter = 1;
                    $stmt = $pdo->prepare("SELECT mc.*, f.name, f.id as farmer_no FROM milk_collections mc LEFT JOIN farmers f ON mc.farmer_id = f.id WHERE mc.date BETWEEN ? AND ? ORDER BY mc.date ASC, mc.created_at ASC");
                    $stmt->execute([$start_date, $end_date]);
                    while ($row = $stmt->fetch()) {
                        echo "<tr>
                                <td>" . $counter++ . "</td>
                                <td><strong>" . ($row['farmer_no'] ? str_pad($row['farmer_no'], 3, '0', STR_PAD_LEFT) : '-') . "</strong></td>
                                <td>" . ($row['name'] ?? 'Unknown Farmer') . "</td>
                                <td>{$row['litres']} L</td>
                                <td>{$row['date']}</td>
                              </tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <h2>Detailed Sales</h2>
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Dairy</th>
                        <th>Buyer</th>
                        <th>Litres</th>
                        <th>Amount</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $counter = 1;
                    $stmt = $pdo->prepare("SELECT ms.*, d.name as dairy FROM milk_sales ms JOIN dairies d ON ms.dairy_id = d.id WHERE ms.date BETWEEN ? AND ? ORDER BY ms.date ASC, ms.created_at ASC");
                    $stmt->execute([$start_date, $end_date]);
                    while ($row = $stmt->fetch()) {
                        echo "<tr>
                                <td>" . $counter++ . "</td>
                                <td>{$row['dairy']}</td>
                                <td>{$row['buyer']}</td>
                                <td>{$row['litres']} L</td>
                                <td>KES {$row['total_amount']}</td>
                                <td>{$row['date']}</td>
                              </tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
        <p><em>Note: Export to PDF/CSV functionality would require additional libraries like TCPDF or PhpSpreadsheet.</em></p>
    </div>
</div>

<?php include '../includes/footer.php'; ?>