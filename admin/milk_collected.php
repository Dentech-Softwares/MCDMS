<?php
session_start();
if (!isset($_SESSION['user_id']) || !in_array($_SESSION['user_role'], ['admin', 'super_admin'])) {
    header('Location: ../auth/login.php');
    exit;
}

require_once '../config/db.php';

// Get buying price
$settings = $pdo->query("SELECT buying_price FROM settings WHERE id = 1")->fetch();
$buying_price = $settings['buying_price'] ?? 0;

// Get milk collections summarized by dairy and date
$stmt = $pdo->query("SELECT d.name as dairy_name, mc.date, SUM(mc.litres) as total_litres FROM milk_collections mc JOIN dairies d ON mc.dairy_id = d.id GROUP BY d.id, mc.date ORDER BY mc.date DESC, d.name ASC");
$collections = $stmt->fetchAll();

$page_title = 'Milk Collected';
$current_page = 'milk_collected';
include '../includes/header.php';
?>

<div class="content">
    <div class="card">
        <div class="card-header-flex">
            <h2>Milk Collection Summary</h2>
            <div class="search-box">
                <i class="fas fa-search"></i>
                <input type="text" id="tableSearch" placeholder="Search by dairy or date...">
            </div>
        </div>
        <div class="table-container">
            <table id="collectionsTable">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Date</th>
                        <th>Dairy Name</th>
                        <th>Total Litres</th>
                        <th>Estimated Cost (KES)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $counter = 1; ?>
                    <?php foreach ($collections as $collection): 
                        $est_cost = $collection['total_litres'] * $buying_price;
                    ?>
                        <tr>
                            <td><?php echo $counter++; ?></td>
                            <td><?php echo $collection['date']; ?></td>
                            <td><strong><?php echo htmlspecialchars($collection['dairy_name']); ?></strong></td>
                            <td><?php echo number_format($collection['total_litres'], 2); ?> L</td>
                            <td>KES <?php echo number_format($est_cost, 2); ?></td>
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
    const rows = document.querySelectorAll('#collectionsTable tbody tr');
    
    rows.forEach(row => {
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(filter) ? '' : 'none';
    });
});
</script>

<?php include '../includes/footer.php'; ?>