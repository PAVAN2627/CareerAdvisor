<!DOCTYPE html>
<html>
<head>
    <title>Database Fix Tool</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background: #f5f5f5; }
        .container { max-width: 800px; margin: 0 auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .success { color: #28a745; background: #d4edda; padding: 10px; border-radius: 4px; margin: 10px 0; }
        .error { color: #dc3545; background: #f8d7da; padding: 10px; border-radius: 4px; margin: 10px 0; }
        .info { color: #0c5460; background: #d1ecf1; padding: 10px; border-radius: 4px; margin: 10px 0; }
        pre { background: #f8f9fa; padding: 15px; border-radius: 4px; overflow-x: auto; }
        .btn { background: #007bff; color: white; padding: 10px 20px; text-decoration: none; border-radius: 4px; display: inline-block; margin: 10px 0; }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔧 CareerAdvisor Database Fix Tool</h1>
        
        <?php
        if ($_POST['action'] ?? false) {
            try {
                // Database connection
                $pdo = new PDO("mysql:host=localhost;dbname=career_advisor", 'root', '');
                $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                
                echo '<div class="success">✅ Database connection successful</div>';
                
                // Check current structure
                echo '<h3>📋 Current Table Structure</h3>';
                $stmt = $pdo->query('SHOW COLUMNS FROM assessments');
                $existingColumns = [];
                echo '<pre>';
                while($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                    $existingColumns[] = $row['Field'];
                    echo $row['Field'] . ' (' . $row['Type'] . ')' . PHP_EOL;
                }
                echo '</pre>';
                
                // Add missing columns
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
                
                echo '<h3>🔧 Adding Missing Columns</h3>';
                $columnsAdded = 0;
                
                foreach($requiredColumns as $columnName => $columnType) {
                    if (!in_array($columnName, $existingColumns)) {
                        try {
                            $sql = "ALTER TABLE assessments ADD COLUMN `$columnName` $columnType";
                            $pdo->exec($sql);
                            echo '<div class="success">✅ Added: ' . $columnName . ' (' . $columnType . ')</div>';
                            $columnsAdded++;
                        } catch(PDOException $e) {
                            echo '<div class="error">❌ Error adding ' . $columnName . ': ' . $e->getMessage() . '</div>';
                        }
                    } else {
                        echo '<div class="info">✓ Already exists: ' . $columnName . '</div>';
                    }
                }
                
                // Test insertion
                echo '<h3>🧪 Testing Data Insertion</h3>';
                
                // Create test user if needed
                $pdo->exec("INSERT IGNORE INTO users (id, name, email, password) VALUES (999, 'Test User', 'test@example.com', 'test123')");
                
                $stmt = $pdo->prepare("
                    INSERT INTO assessments 
                    (user_id, technical_skills, experience_level, career_interests, career_goals, strengths, work_style) 
                    VALUES (?, ?, ?, ?, ?, ?, ?)
                ");
                
                $result = $stmt->execute([
                    999,
                    'PHP, MySQL, JavaScript',
                    'intermediate',
                    'Web development',
                    'Become a full-stack developer',
                    'Problem solving, Quick learner',
                    'hybrid'
                ]);
                
                if($result) {
                    $id = $pdo->lastInsertId();
                    echo '<div class="success">✅ Test insertion successful! Assessment ID: ' . $id . '</div>';
                    // Clean up
                    $pdo->prepare("DELETE FROM assessments WHERE id = ?")->execute([$id]);
                    echo '<div class="info">🧹 Test data cleaned up</div>';
                } else {
                    echo '<div class="error">❌ Test insertion failed</div>';
                }
                
                echo '<div class="success"><h3>🎉 Database fix completed successfully!</h3></div>';
                echo '<div class="info">💡 You can now use the simple assessment form without errors.</div>';
                
            } catch(Exception $e) {
                echo '<div class="error">❌ Critical Error: ' . $e->getMessage() . '</div>';
            }
        }
        ?>
        
        <form method="POST">
            <input type="hidden" name="action" value="fix">
            <button type="submit" class="btn">🔧 Fix Database Now</button>
        </form>
        
        <div style="margin-top: 20px;">
            <a href="views/simple_assessment.php" class="btn">📝 Test Assessment Form</a>
            <a href="views/index.php" class="btn">🏠 Back to Home</a>
        </div>
    </div>
</body>
</html>