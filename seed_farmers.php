<?php
require_once 'config/db.php';

// List of common names
$first_names = ['James', 'Mary', 'John', 'Patricia', 'Robert', 'Jennifer', 'Michael', 'Linda', 'William', 'Elizabeth', 'David', 'Barbara', 'Richard', 'Susan', 'Joseph', 'Jessica', 'Thomas', 'Sarah', 'Charles', 'Karen', 'Christopher', 'Nancy', 'Daniel', 'Lisa', 'Matthew', 'Betty', 'Anthony', 'Margaret', 'Mark', 'Sandra', 'Donald', 'Ashley', 'Steven', 'Kimberly', 'Paul', 'Emily', 'Andrew', 'Donna', 'Joshua', 'Michelle', 'Kenneth', 'Dorothy', 'Kevin', 'Carol', 'Brian', 'Amanda', 'George', 'Melissa', 'Edward', 'Deborah', 'Samuel', 'Kariuki', 'Maina', 'Kamau', 'Njoroge', 'Mwangi', 'Githinji', 'Wambui', 'Njeri', 'Wanjiru', 'Muthoni', 'Nyambura', 'Wanjiku', 'Wairimu', 'Achieng', 'Atieno', 'Adhiambo', 'Anyango', 'Awino', 'Akoth'];
$last_names = ['Kariuki', 'Maina', 'Kamau', 'Njoroge', 'Mwangi', 'Githinji', 'Muthoni', 'Nyambura', 'Wanjiku', 'Wairimu', 'Omondi', 'Otieno', 'Ochieng', 'Onyango', 'Odhiambo', 'Okoth', 'Kipkorir', 'Kipchumba', 'Kiprop', 'Kiptoo', 'Mutua', 'Musyoka', 'Mulei', 'Muasya', 'Mwangangi', 'Nthenge', 'Wambua', 'Kioko'];

// Kenyan phone prefixes
$prefixes = ['070', '071', '072', '079', '074', '011'];

try {
    // Get all dairies
    $stmt = $pdo->query("SELECT id, name FROM dairies");
    $dairies = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (empty($dairies)) {
        die("No dairies found in the database. Please add at least one dairy first.\n");
    }

    $inserted_count = 0;
    foreach ($dairies as $dairy) {
        echo "Adding farmers to {$dairy['name']}...\n";
        for ($i = 0; $i < 20; $i++) {
            $name = $first_names[array_rand($first_names)] . ' ' . $last_names[array_rand($last_names)];
            $phone = $prefixes[array_rand($prefixes)] . str_pad(mt_rand(0, 9999999), 7, '0', STR_PAD_LEFT);
            $national_id = mt_rand(10000000, 39999999);
            
            // Try inserting (handle duplicates just in case)
            try {
                $stmt = $pdo->prepare("INSERT INTO farmers (national_id, name, phone, dairy_id) VALUES (?, ?, ?, ?)");
                $stmt->execute([$national_id, $name, $phone, $dairy['id']]);
                $inserted_count++;
            } catch (PDOException $e) {
                // If duplicate national_id, just skip this one and try again
                if ($e->getCode() == 23000) {
                    $i--; // Retry this iteration
                    continue;
                }
                echo "Error inserting farmer: " . $e->getMessage() . "\n";
            }
        }
    }

    echo "Successfully added $inserted_count farmers across " . count($dairies) . " dairies.\n";

} catch (Exception $e) {
    die("Error: " . $e->getMessage() . "\n");
}
?>
