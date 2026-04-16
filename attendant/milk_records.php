<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'attendant') {
    header('Location: ../auth/login.php');
    exit;
}

$dairy_id = $_SESSION['dairy_id'];
require_once '../config/db.php';

$page_title = 'Milk Records';
$current_page = 'milk_records';
include '../includes/header.php';
?>

<div class="content">
    <div class="card">
        <h2>Milk Collections</h2>
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Date</th>
                        <th>Farmer No.</th>
                        <th>Farmer Name</th>
                        <th>Litres</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $counter = 1;
                    $stmt = $pdo->prepare("SELECT mc.*, f.name, f.farmer_number FROM milk_collections mc JOIN farmers f ON mc.farmer_id = f.id WHERE mc.dairy_id = ? ORDER BY mc.date ASC, mc.created_at ASC");
                    $stmt->execute([$dairy_id]);
                    while ($row = $stmt->fetch()) {
                        echo "<tr>
                                <td>" . $counter++ . "</td>
                                <td>{$row['date']}</td>
                                <td><strong>" . htmlspecialchars($row['farmer_number'] ?? 'N/A') . "</strong></td>
                                <td>{$row['name']}</td>
                                <td>{$row['litres']} L</td>
                              </tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <h2>Milk Sales</h2>
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Date</th>
                        <th>Buyer</th>
                        <th>Litres</th>
                        <th>Price/L</th>
                        <th>Total Amount</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $counter = 1;
                    $stmt = $pdo->prepare("SELECT * FROM milk_sales WHERE dairy_id = ? ORDER BY date ASC, created_at ASC");
                    $stmt->execute([$dairy_id]);
                    while ($row = $stmt->fetch()) {
                        echo "<tr>
                                <td>" . $counter++ . "</td>
                                <td>{$row['date']}</td>
                                <td>{$row['buyer']}</td>
                                <td>{$row['litres']} L</td>
                                <td>KES {$row['price_per_litre']}</td>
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