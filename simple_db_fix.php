<?php
// Simple database fix script
echo "Fixing assessments table..." . PHP_EOL;

try {
    // Database connection
    $host = 'localhost';
    $dbname = 'career_advisor';
    $username = 'root';
    $password = '';
    
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "Connected to database successfully" . PHP_EOL;
    
    // Add missing columns
    $columns = [
        "ALTER TABLE assessments ADD COLUMN experience_level VARCHAR(50)",
        "ALTER TABLE assessments ADD COLUMN career_interests TEXT",
        "ALTER TABLE assessments ADD COLUMN career_goals TEXT", 
        "ALTER TABLE assessments ADD COLUMN strengths TEXT",
        "ALTER TABLE assessments ADD COLUMN work_style VARCHAR(50)"
    ];
    
    foreach($columns as $sql) {
        try {
            $pdo->exec($sql);
            echo "Added column: " . substr($sql, strpos($sql, 'ADD COLUMN') + 11) . PHP_EOL;
        } catch(PDOException $e) {
            if(strpos($e->getMessage(), 'Duplicate column') !== false) {
                echo "Column already exists: " . substr($sql, strpos($sql, 'ADD COLUMN') + 11) . PHP_EOL;
            } else {
                echo "Error: " . $e->getMessage() . PHP_EOL;
            }
        }
    }
    
    // Verify structure
    echo PHP_EOL . "Final table structure:" . PHP_EOL;
    $stmt = $pdo->query('DESCRIBE assessments');
    while($row = $stmt->fetch()) {
        echo "- " . $row['Field'] . PHP_EOL;
    }
    
    echo PHP_EOL . "Database fix completed!" . PHP_EOL;
    
} catch(Exception $e) {
    echo "Error: " . $e->getMessage() . PHP_EOL;
}
?>