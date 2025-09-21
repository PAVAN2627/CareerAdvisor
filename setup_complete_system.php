<?php
require_once 'config/database.php';
$database = new Database();
$conn = $database->connect();

// Execute SQL to create tables
$sql = file_get_contents('setup_learning_system.sql');
$statements = explode(';', $sql);

foreach ($statements as $statement) {
    $statement = trim($statement);
    if (!empty($statement)) {
        try {
            $conn->exec($statement);
        } catch (Exception $e) {
            echo "Error: " . $e->getMessage() . "\n";
        }
    }
}

echo "Tables created successfully!\n";

// Now populate sample data
include 'populate_sample_data.php';
?>