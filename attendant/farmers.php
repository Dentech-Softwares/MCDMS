<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'attendant') {
    header('Location: ../auth/login.php');
    exit;
}

if (!isset($_SESSION['dairy_id']) || empty($_SESSION['dairy_id'])) {
    die("Error: No dairy assigned to your account. Please contact the administrator.");
}

$dairy_id = $_SESSION['dairy_id'];
require_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['add_farmer'])) {
        $national_id = trim($_POST['national_id']);
        $name = trim($_POST['name']);
        $phone = trim($_POST['phone']);

        if (empty($national_id) || empty($name)) {
            $error = 'Please enter national ID and full name.';
        } else {
            // Check if national_id exists
            $stmt = $pdo->prepare("SELECT id FROM farmers WHERE national_id = ?");
            $stmt->execute([$national_id]);
            if ($stmt->fetch()) {
                $error = 'National ID already exists.';
            } else {
                // Get next farmer number for this dairy
                $stmt = $pdo->prepare("SELECT MAX(CAST(farmer_number AS UNSIGNED)) FROM farmers WHERE dairy_id = ?");
                $stmt->execute([$dairy_id]);
                $max_num = $stmt->fetchColumn() ?? 0;
                $next_num = str_pad($max_num + 1, 3, '0', STR_PAD_LEFT);

                $stmt = $pdo->prepare("INSERT INTO farmers (national_id, name, phone, dairy_id, farmer_number) VALUES (?, ?, ?, ?, ?)");
                $stmt->execute([$national_id, $name, $phone, $dairy_id, $next_num]);
                $success = 'Farmer added successfully.';
            }
        }
    } elseif (isset($_POST['edit_farmer'])) {
        $id = $_POST['id'];
        $national_id = trim($_POST['national_id']);
        $name = trim($_POST['name']);
        $phone = trim($_POST['phone']);

        if (empty($national_id) || empty($name)) {
            $error = 'Please enter national ID and full name.';
        } else {
            // Check if national_id exists for other farmers
            $stmt = $pdo->prepare("SELECT id FROM farmers WHERE national_id = ? AND id != ?");
            $stmt->execute([$national_id, $id]);
            if ($stmt->fetch()) {
                $error = 'National ID already exists.';
            } else {
                $stmt = $pdo->prepare("UPDATE farmers SET national_id = ?, name = ?, phone = ? WHERE id = ? AND dairy_id = ?");
                $stmt->execute([$national_id, $name, $phone, $id, $dairy_id]);
                $success = 'Farmer updated successfully.';
            }
        }
    }
}

// Get farmers
$stmt = $pdo->prepare("SELECT * FROM farmers WHERE dairy_id = ? ORDER BY CAST(farmer_number AS UNSIGNED) ASC");
$stmt->execute([$dairy_id]);
$farmers = $stmt->fetchAll();

$page_title = 'Farmers Management';
$current_page = 'farmers';
include '../includes/header.php';
?>

<div class="content">
    <div class="card">
        <h2>Add New Farmer</h2>
        <form method="POST">
            <?php if (isset($error)): ?>
                <div class="error-message"><?php echo $error; ?></div>
            <?php endif; ?>
            <?php if (isset($success)): ?>
                <div class="success-message"><?php echo $success; ?></div>
            <?php endif; ?>
            <div class="form-group">
                <label for="name">Full Name</label>
                <input type="text" id="name" name="name" required>
            </div>
            <div class="form-group">
                <label for="phone">Phone (Optional)</label>
                <input type="text" id="phone" name="phone">
            </div>
            <div class="form-group">
                <label for="national_id">National ID</label>
                <input type="text" id="national_id" name="national_id" required>
            </div>
            <button type="submit" name="add_farmer" class="btn">Add Farmer</button>
        </form>
    </div>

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
                        <th>National ID</th>
                        <th>Full Name</th>
                        <th>Phone</th>
                        <th>Total Milk Supplied</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $counter = 1;
                    foreach ($farmers as $farmer): 
                    ?>
                        <tr>
                            <td><?php echo $counter++; ?></td>
                            <td><strong><?php echo htmlspecialchars($farmer['farmer_number'] ?? 'N/A'); ?></strong></td>
                            <td><?php echo htmlspecialchars($farmer['national_id'] ?? 'N/A'); ?></td>
                            <td><?php echo htmlspecialchars($farmer['name']); ?></td>
                            <td><?php echo htmlspecialchars($farmer['phone'] ?? 'N/A'); ?></td>
                            <td>
                                <?php
                                $stmt = $pdo->prepare("SELECT SUM(litres) FROM milk_collections WHERE farmer_id = ?");
                                $stmt->execute([$farmer['id']]);
                                $total = $stmt->fetchColumn() ?? 0;
                                echo number_format($total, 2) . ' L';
                                ?>
                            </td>
                            <td>
                                <button onclick="editFarmer(<?php echo $farmer['id']; ?>, '<?php echo addslashes($farmer['national_id'] ?? ''); ?>', '<?php echo addslashes($farmer['name']); ?>', '<?php echo addslashes($farmer['phone'] ?? ''); ?>')" class="btn btn-secondary">Edit</button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Edit Modal -->
<div id="edit-modal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1001;">
    <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); background: white; padding: 20px; border-radius: 8px; width: 400px;">
        <h3>Edit Farmer</h3>
        <form method="POST" id="edit-form">
            <input type="hidden" name="id" id="edit-id">
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="name" id="edit-name" required>
            </div>
            <div class="form-group">
                <label>Phone</label>
                <input type="text" name="phone" id="edit-phone">
            </div>
            <div class="form-group">
                <label>National ID</label>
                <input type="text" name="national_id" id="edit-national-id" required>
            </div>
            <button type="submit" name="edit_farmer" class="btn">Update</button>
            <button type="button" onclick="closeModal()" class="btn btn-secondary">Cancel</button>
        </form>
    </div>
</div>

<script>
function editFarmer(id, nationalId, name, phone) {
    document.getElementById('edit-id').value = id;
    document.getElementById('edit-national-id').value = nationalId;
    document.getElementById('edit-name').value = name;
    document.getElementById('edit-phone').value = phone;
    document.getElementById('edit-modal').style.display = 'block';
}

function closeModal() {
    document.getElementById('edit-modal').style.display = 'none';
}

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