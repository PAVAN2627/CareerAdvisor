<?php
echo "=== AI Recommendations Table Check ===" . PHP_EOL;

try {
    $pdo = new PDO("mysql:host=localhost;dbname=career_advisor", 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "Database connected successfully" . PHP_EOL . PHP_EOL;
    
    // Check if ai_recommendations table exists
    $stmt = $pdo->query("SHOW TABLES LIKE 'ai_recommendations'");
    if (!$stmt->fetch()) {
        echo "❌ ai_recommendations table does not exist!" . PHP_EOL;
        echo "Creating ai_recommendations table..." . PHP_EOL;
        
        $createTable = "CREATE TABLE ai_recommendations (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NOT NULL,
            career_title VARCHAR(255) DEFAULT 'AI-Generated Role',
            career_description TEXT,
            confidence_score DECIMAL(3,2) DEFAULT 0.75,
            reasoning TEXT,
            skill_gaps JSON,
            recommended_courses JSON,
            salary_range VARCHAR(100),
            industry VARCHAR(100),
            experience_level VARCHAR(50) DEFAULT 'Mid',
            market_demand VARCHAR(50) DEFAULT 'Medium',
            growth_prospects TEXT,
            ai_model VARCHAR(50) DEFAULT 'gemini-1.5-flash',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(id)
        )";
        
        $pdo->exec($createTable);
        echo "✅ ai_recommendations table created!" . PHP_EOL;
    } else {
        echo "✓ ai_recommendations table exists" . PHP_EOL;
        
        // Check columns
        $stmt = $pdo->query('SHOW COLUMNS FROM ai_recommendations');
        $existingColumns = [];
        while($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $existingColumns[] = $row['Field'];
        }
        
        echo "Current columns: " . implode(', ', $existingColumns) . PHP_EOL . PHP_EOL;
        
        // Required columns for the new structure
        $requiredColumns = [
            'career_title' => 'VARCHAR(255) DEFAULT \'AI-Generated Role\'',
            'career_description' => 'TEXT',
            'confidence_score' => 'DECIMAL(3,2) DEFAULT 0.75',
            'reasoning' => 'TEXT',
            'skill_gaps' => 'JSON',
            'recommended_courses' => 'JSON',
            'salary_range' => 'VARCHAR(100)',
            'industry' => 'VARCHAR(100)',
            'experience_level' => 'VARCHAR(50) DEFAULT \'Mid\'',
            'market_demand' => 'VARCHAR(50) DEFAULT \'Medium\'',
            'growth_prospects' => 'TEXT',
            'ai_model' => 'VARCHAR(50) DEFAULT \'gemini-1.5-flash\'',
            'created_at' => 'TIMESTAMP DEFAULT CURRENT_TIMESTAMP'
        ];
        
        // Add missing columns
        foreach($requiredColumns as $columnName => $columnDef) {
            if (!in_array($columnName, $existingColumns)) {
                try {
                    $sql = "ALTER TABLE ai_recommendations ADD COLUMN `$columnName` $columnDef";
                    $pdo->exec($sql);
                    echo "✅ Added column: $columnName" . PHP_EOL;
                } catch(PDOException $e) {
                    echo "❌ Error adding $columnName: " . $e->getMessage() . PHP_EOL;
                }
            }
        }
    }
    
    echo PHP_EOL . "🎉 ai_recommendations table is ready!" . PHP_EOL;
    
} catch(Exception $e) {
    echo "❌ Error: " . $e->getMessage() . PHP_EOL;
}
?>
<!DOCTYPE html>
<html>
<head><title>AI Recommendations Table Ready</title></head>
<body>
<h2>AI Recommendations Table Setup Complete!</h2>
<p><a href="debug_ai_full.php">Run Full AI Debug</a></p>
<p><a href="views/simple_assessment.php">Test Assessment Form</a></p>
</body>
</html>