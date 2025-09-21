<?php
echo "=== Emergency Database Fix ===" . PHP_EOL;

try {
    $pdo = new PDO("mysql:host=localhost;dbname=career_advisor", 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "Database connected successfully" . PHP_EOL;
    
    // Get current columns
    $stmt = $pdo->query('SHOW COLUMNS FROM assessments');
    $existingColumns = [];
    while($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $existingColumns[] = $row['Field'];
    }
    
    echo "Current columns: " . implode(', ', $existingColumns) . PHP_EOL . PHP_EOL;
    
    // All required columns for the assessment handler
    $requiredColumns = [
        'experience_level' => 'VARCHAR(50)',
        'career_interests' => 'TEXT',
        'career_goals' => 'TEXT',
        'strengths' => 'TEXT',
        'work_style' => 'VARCHAR(50)',
        'interests' => 'TEXT',
        'goals' => 'TEXT',
        'experience' => 'VARCHAR(50)',
        'preferred_work' => 'VARCHAR(50)',
        'industry_preference' => 'VARCHAR(100)',
        'updated_at' => 'TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'
    ];
    
    $added = 0;
    foreach($requiredColumns as $columnName => $columnType) {
        if (!in_array($columnName, $existingColumns)) {
            try {
                $sql = "ALTER TABLE assessments ADD COLUMN `$columnName` $columnType";
                $pdo->exec($sql);
                echo "✅ Added: $columnName" . PHP_EOL;
                $added++;
            } catch(PDOException $e) {
                if(strpos($e->getMessage(), 'Duplicate column') !== false) {
                    echo "⚠️  Already exists: $columnName" . PHP_EOL;
                } else {
                    echo "❌ Error adding $columnName: " . $e->getMessage() . PHP_EOL;
                }
            }
        } else {
            echo "✓ Already exists: $columnName" . PHP_EOL;
        }
    }
    
    echo PHP_EOL . "Added $added new columns" . PHP_EOL;
    
    // Test the exact query from the handler
    echo PHP_EOL . "Testing handler query..." . PHP_EOL;
    
    $stmt = $pdo->prepare("INSERT INTO assessments (user_id, technical_skills, strengths, interests, goals, experience, preferred_work, industry_preference, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())");
    
    $result = $stmt->execute([
        999, // test user_id
        'PHP, JavaScript',
        'Problem solving',
        'Web development',
        'Become a developer',
        'intermediate',
        'remote',
        'Technology'
    ]);
    
    if($result) {
        $id = $pdo->lastInsertId();
        echo "✅ Handler query test successful! ID: $id" . PHP_EOL;
        // Clean up
        $pdo->prepare("DELETE FROM assessments WHERE id = ?")->execute([$id]);
        echo "🧹 Cleaned up test data" . PHP_EOL;
    }
    
    echo PHP_EOL . "🎉 Fix completed! Assessment form should work now." . PHP_EOL;
    
} catch(Exception $e) {
    echo "❌ Error: " . $e->getMessage() . PHP_EOL;
}
?>
<!DOCTYPE html>
<html>
<head><title>Database Fixed</title></head>
<body>
<h2>Database Fix Completed!</h2>
<p><a href="views/simple_assessment.php">Test Assessment Form</a></p>
<p><a href="views/index.php">Back to Home</a></p>
</body>
</html>