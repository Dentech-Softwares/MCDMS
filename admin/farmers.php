<?php
session_start();
if (!isset($_SESSION['user_id']) || !in_array($_SESSION['user_role'], ['admin', 'super_admin'])) {
    header('Location: ../auth/login.php');
    exit;
}

require_once '../config/db.php';

// Get farmers
$stmt = $pdo->query("SELECT f.*, d.name as dairy_name FROM farmers f JOIN dairies d ON f.dairy_id = d.id ORDER BY d.name ASC, CAST(f.farmer_number AS UNSIGNED) ASC");
$farmers = $stmt->fetchAll();

$page_title = 'Farmers';
$current_page = 'farmers';
include '../includes/header.php';
?>

<div class="content">
    <div class="card">
        <div class="card-header-flex">
            <h2>All Farmers</h2>
            <div class="search-box">
                <i class="fas fa-search"></i>
                <input type="text" id="tableSearch" placeholder="Search farmers by any detail...">
            </div>
        </div>
        <div class="table-container">
            <table id="farmersTable">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Farmer No.</th>
                        <th>Name</th>
                        <th>Phone</th>
                        <th>Dairy</th>
                        <th>Total Milk Supplied</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $counter = 1;
                    foreach ($farmers as $farmer): 
                    ?>
                        <tr>
                            <td><?php echo $counter++; ?></td>
                            <td><strong><?php echo htmlspecialchars($farmer['farmer_number']); ?></strong></td>
                            <td><?php echo htmlspecialchars($farmer['name']); ?></td>
                            <td><?php echo htmlspecialchars($farmer['phone'] ?? 'N/A'); ?></td>
                            <td><?php echo htmlspecialchars($farmer['dairy_name']); ?></td>
                            <td>
                                <?php
                                $stmt = $pdo->prepare("SELECT SUM(litres) FROM milk_collections WHERE farmer_id = ?");
                                $stmt->execute([$farmer['id']]);
                                $total = $stmt->fetchColumn() ?? 0;
                                echo number_format($total, 2) . ' L';
                                ?>
                            </td>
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
    const rows = document.querySelectorAll('#farmersTable tbody tr');
    
    rows.forEach(row => {
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(filter) ? '' : 'none';
    });
});
</script>

<?php include '../includes/footer.php'; ?>