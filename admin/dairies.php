<?php
session_start();
if (!isset($_SESSION['user_id']) || !in_array($_SESSION['user_role'], ['admin', 'super_admin'])) {
    header('Location: ../auth/login.php');
    exit;
}

require_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['add_dairy'])) {
        $name = trim($_POST['name']);
        $location = trim($_POST['location']);
        $attendant_name = trim($_POST['attendant_name']);
        $attendant_phone = trim($_POST['attendant_phone']);

        if (empty($name) || empty($location) || empty($attendant_name) || empty($attendant_phone)) {
            $error = 'Please fill in all fields.';
        } else {
            // Check if attendant phone exists
            $stmt = $pdo->prepare("SELECT id FROM attendants WHERE phone = ?");
            $stmt->execute([$attendant_phone]);
            if ($stmt->fetch()) {
                $error = 'Attendant phone number already exists.';
            } else {
                // Insert attendant
                $hashed_password = password_hash('123456', PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("INSERT INTO attendants (full_name, phone, password) VALUES (?, ?, ?)");
                $stmt->execute([$attendant_name, $attendant_phone, $hashed_password]);
                $attendant_id = $pdo->lastInsertId();

                // Insert dairy
                $stmt = $pdo->prepare("INSERT INTO dairies (name, location, attendant_id) VALUES (?, ?, ?)");
                $stmt->execute([$name, $location, $attendant_id]);
                $dairy_id = $pdo->lastInsertId();

                // Update attendant with dairy_id
                $stmt = $pdo->prepare("UPDATE attendants SET dairy_id = ? WHERE id = ?");
                $stmt->execute([$dairy_id, $attendant_id]);

                $success = 'Dairy and attendant added successfully.';
            }
        }
} elseif (isset($_POST['edit_dairy'])) {
    $id = $_POST['id'];
    $name = trim($_POST['name']);
    $location = trim($_POST['location']);
    $status = $_POST['status'];

    $stmt = $pdo->prepare("UPDATE dairies SET name = ?, location = ?, status = ? WHERE id = ?");
    $stmt->execute([$name, $location, $status, $id]);
    $success = 'Dairy updated successfully.';
} elseif (isset($_POST['delete_id'])) {
    $id = $_POST['delete_id'];
    $stmt = $pdo->prepare("DELETE FROM dairies WHERE id = ?");
    $stmt->execute([$id]);
    $success = 'Dairy deleted successfully.';
}
}

// Get dairies
$stmt = $pdo->query("SELECT d.*, a.full_name as attendant_name FROM dairies d LEFT JOIN attendants a ON d.attendant_id = a.id ORDER BY d.id ASC");
$dairies = $stmt->fetchAll();

$page_title = 'Dairies Management';
$current_page = 'dairies';
include '../includes/header.php';
?>

<div class="content">
    <div class="card">
        <h2>Add New Dairy</h2>
        <form method="POST" onsubmit="return validateForm('add-dairy-form')">
            <?php if (isset($error)): ?>
                <div class="error-message"><?php echo $error; ?></div>
            <?php endif; ?>
            <?php if (isset($success)): ?>
                <div class="success-message"><?php echo $success; ?></div>
            <?php endif; ?>
            <div class="form-group">
                <label for="name">Dairy Name</label>
                <input type="text" id="name" name="name" required>
            </div>
            <div class="form-group">
                <label for="location">Location</label>
                <input type="text" id="location" name="location" required>
            </div>
            <div class="form-group">
                <label for="attendant_name">Attendant Name</label>
                <input type="text" id="attendant_name" name="attendant_name" required>
            </div>
            <div class="form-group">
                <label for="attendant_phone">Attendant Phone</label>
                <input type="text" id="attendant_phone" name="attendant_phone" required>
            </div>
            <button type="submit" name="add_dairy" class="btn">Add Dairy</button>
        </form>
    </div>

    <div class="card">
        <h2>All Dairies</h2>
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Name</th>
                        <th>Location</th>
                        <th>Attendant</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $counter = 1;
                    foreach ($dairies as $dairy): 
                    ?>
                        <tr>
                            <td><?php echo $counter++; ?></td>
                            <td><?php echo htmlspecialchars($dairy['name']); ?></td>
                            <td><?php echo htmlspecialchars($dairy['location']); ?></td>
                            <td><?php echo htmlspecialchars($dairy['attendant_name'] ?? 'Not Assigned'); ?></td>
                            <td><?php echo ucfirst($dairy['status']); ?></td>
                            <td>
                                <button onclick="editDairy(<?php echo $dairy['id']; ?>, '<?php echo addslashes($dairy['name']); ?>', '<?php echo addslashes($dairy['location']); ?>', '<?php echo $dairy['status']; ?>')" class="btn btn-secondary">Edit</button>
                                <form method="POST" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this dairy? This will delete all associated farmers, collections, sales, and payments.')">
                                    <input type="hidden" name="delete_id" value="<?php echo $dairy['id']; ?>">
                                    <button type="submit" class="btn btn-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Edit Modal (simplified) -->
<div id="edit-modal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1001;">
    <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); background: white; padding: 20px; border-radius: 8px; width: 400px;">
        <h3>Edit Dairy</h3>
        <form method="POST" id="edit-form">
            <input type="hidden" name="id" id="edit-id">
            <div class="form-group">
                <label>Name</label>
                <input type="text" name="name" id="edit-name" required>
            </div>
            <div class="form-group">
                <label>Location</label>
                <input type="text" name="location" id="edit-location" required>
            </div>
            <div class="form-group">
                <label>Status</label>
                <select name="status" id="edit-status">
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                </select>
            </div>
            <button type="submit" name="edit_dairy" class="btn">Update</button>
            <button type="button" onclick="closeModal()" class="btn btn-secondary">Cancel</button>
        </form>
    </div>
</div>

<script>
function editDairy(id, name, location, status) {
    document.getElementById('edit-id').value = id;
    document.getElementById('edit-name').value = name;
    document.getElementById('edit-location').value = location;
    document.getElementById('edit-status').value = status;
    document.getElementById('edit-modal').style.display = 'block';
}

function closeModal() {
    document.getElementById('edit-modal').style.display = 'none';
}
</script>

<?php include '../includes/footer.php'; ?>