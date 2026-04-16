<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'attendant') {
    header('Location: ../auth/login.php');
    exit;
}

$dairy_id = $_SESSION['dairy_id'];
require_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $farmer_input = trim($_POST['farmer']);
    $litres = $_POST['litres'];
    $date = date('Y-m-d');

    if (empty($farmer_input) || empty($litres) || $litres <= 0) {
        $error = 'Please enter farmer name or number and valid litres.';
    } else {
        // Extract number if format is "Number - Name"
        $parts = explode(' - ', $farmer_input);
        $search_val = trim($parts[0]);
        
        // Find farmer by name or farmer_number
        $stmt = $pdo->prepare("SELECT id FROM farmers WHERE (name = ? OR farmer_number = ?) AND dairy_id = ?");
        $stmt->execute([$search_val, $search_val, $dairy_id]);
        $farmer = $stmt->fetch();
        if (!$farmer) {
            $error = 'Farmer not found.';
        } else {
            $farmer_id = $farmer['id'];
            $stmt = $pdo->prepare("INSERT INTO milk_collections (dairy_id, farmer_id, litres, date) VALUES (?, ?, ?, ?)");
            $stmt->execute([$dairy_id, $farmer_id, $litres, $date]);
            $success = 'Milk collection recorded successfully.';
        }
    }
}

// Get farmers for this dairy
$stmt = $pdo->prepare("SELECT id, name, farmer_number FROM farmers WHERE dairy_id = ? ORDER BY CAST(farmer_number AS UNSIGNED) ASC");
$stmt->execute([$dairy_id]);
$farmers = $stmt->fetchAll();

$page_title = 'Record Milk';
$current_page = 'record_milk';
include '../includes/header.php';
?>

<div class="content">
    <div class="card">
        <h2>Record Milk Collection</h2>
        <form method="POST">
            <?php if (isset($error)): ?>
                <div class="error-message"><?php echo $error; ?></div>
            <?php endif; ?>
            <?php if (isset($success)): ?>
                <div class="success-message"><?php echo $success; ?></div>
            <?php endif; ?>
            <div class="form-group">
                <label for="farmer">Farmer Name or No.</label>
                <div class="input-with-list">
                    <input type="text" id="farmer" name="farmer" list="farmers-list" required placeholder="Type farmer name or No.">
                    <datalist id="farmers-list">
                        <?php foreach ($farmers as $f): ?>
                            <option value="<?php echo htmlspecialchars($f['farmer_number'] . ' - ' . $f['name']); ?>"></option>
                        <?php endforeach; ?>
                    </datalist>
                </div>
            </div>
            <div class="form-group">
                <label for="litres">Litres</label>
                <input type="number" id="litres" name="litres" step="0.01" min="0.01" required>
            </div>
            <button type="submit" class="btn">Record Collection</button>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>