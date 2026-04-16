<?php
require_once 'config/db.php';

try {
    // 1. Alter table to add farmer_number
    $pdo->exec("ALTER TABLE farmers ADD COLUMN farmer_number VARCHAR(10) AFTER national_id");
    echo "Added farmer_number column to farmers table.\n";

    // 2. Populate existing farmers with numbers starting from 001 for each dairy
    $dairies = $pdo->query("SELECT id FROM dairies")->fetchAll(PDO::FETCH_COLUMN);

    foreach ($dairies as $dairy_id) {
        $farmers = $pdo->prepare("SELECT id FROM farmers WHERE dairy_id = ? ORDER BY id");
        $farmers->execute([$dairy_id]);
        $farmer_list = $farmers->fetchAll(PDO::FETCH_COLUMN);

        $number = 1;
        foreach ($farmer_list as $farmer_id) {
            $farmer_num = str_pad($number, 3, '0', STR_PAD_LEFT);
            $stmt = $pdo->prepare("UPDATE farmers SET farmer_number = ? WHERE id = ?");
            $stmt->execute([$farmer_num, $farmer_id]);
            $number++;
        }
        echo "Populated numbers for " . count($farmer_list) . " farmers in dairy ID $dairy_id.\n";
    }

    echo "Successfully updated all farmer numbers.\n";

} catch (Exception $e) {
    die("Error: " . $e->getMessage() . "\n");
}
?>
