<?php
session_start();
echo "<h2>🔍 Assessment Flow Debug</h2>";

require_once '../config/database.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    echo "<p style='color: red;'>❌ No user session found. You need to be logged in.</p>";
    echo "<p><a href='../views/login.php'>Go to Login</a></p>";
    
    // Create a test session for debugging
    $_SESSION['user_id'] = 1;
    $_SESSION['user_name'] = 'Test User';
    echo "<p style='color: blue;'>ℹ️ Created test session with user ID: 1</p>";
}

$user_id = $_SESSION['user_id'];
echo "<p><strong>Current User ID:</strong> {$user_id}</p>";

// Check database connections
echo "<h3>1. Database Connection Test</h3>";
try {
    $database = new Database();
    $pdo = $database->connect();
    echo "<p style='color: green;'>✅ Database connection successful</p>";
    
    // Check if user exists
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$user_id]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($user) {
        echo "<p style='color: green;'>✅ User found: " . htmlspecialchars($user['name']) . "</p>";
    } else {
        echo "<p style='color: red;'>❌ User not found in database</p>";
        
        // Create test user
        $stmt = $pdo->prepare("INSERT INTO users (id, name, email, password) VALUES (?, ?, ?, ?) ON DUPLICATE KEY UPDATE name = VALUES(name)");
        $stmt->execute([$user_id, 'Test User', 'test@example.com', 'test123']);
        echo "<p style='color: blue;'>ℹ️ Created test user</p>";
    }
    
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Database error: " . htmlspecialchars($e->getMessage()) . "</p>";
}

// Check existing assessments
echo "<h3>2. Existing Assessment Check</h3>";
try {
    $stmt = $pdo->prepare("SELECT * FROM assessments WHERE user_id = ? ORDER BY created_at DESC LIMIT 1");
    $stmt->execute([$user_id]);
    $assessment = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($assessment) {
        echo "<p style='color: green;'>✅ Assessment found for user</p>";
        echo "<div style='background: #f0f0f0; padding: 10px; margin: 10px 0;'>";
        echo "<strong>Assessment Data:</strong><br>";
        echo "Skills: " . htmlspecialchars($assessment['technical_skills']) . "<br>";
        echo "Experience: " . htmlspecialchars($assessment['experience']) . "<br>";
        echo "Interests: " . htmlspecialchars($assessment['interests']) . "<br>";
        echo "Created: " . $assessment['created_at'] . "<br>";
        echo "</div>";
    } else {
        echo "<p style='color: orange;'>⚠️ No assessment found for user</p>";
    }
    
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Assessment check error: " . htmlspecialchars($e->getMessage()) . "</p>";
}

// Check existing recommendations
echo "<h3>3. Existing Recommendations Check</h3>";
try {
    $stmt = $pdo->prepare("SELECT * FROM ai_recommendations WHERE user_id = ? ORDER BY created_at DESC");
    $stmt->execute([$user_id]);
    $recommendations = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if ($recommendations) {
        echo "<p style='color: green;'>✅ Found " . count($recommendations) . " recommendations</p>";
        
        foreach ($recommendations as $rec) {
            echo "<div style='border: 1px solid #ddd; padding: 10px; margin: 10px 0; background: #f9f9f9;'>";
            echo "<strong>Title:</strong> " . htmlspecialchars($rec['career_title']) . "<br>";
            echo "<strong>Confidence:</strong> " . $rec['confidence_score'] . "<br>";
            echo "<strong>Created:</strong> " . $rec['created_at'] . "<br>";
            echo "</div>";
        }
    } else {
        echo "<p style='color: orange;'>⚠️ No recommendations found for user</p>";
    }
    
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Recommendations check error: " . htmlspecialchars($e->getMessage()) . "</p>";
}

// Test assessment submission
echo "<h3>4. Test Assessment Submission</h3>";

if ($_POST) {
    echo "<p>Processing test assessment submission...</p>";
    
    try {
        require_once '../models/Assessment.php';
        require_once '../models/AIRecommendation.php';
        
        $assessment = new Assessment();
        
        $assessment_data = [
            'technical_skills' => $_POST['technical_skills'],
            'strengths' => $_POST['strengths'] ?? 'Problem solving',
            'interests' => $_POST['interests'],
            'goals' => $_POST['goals'],
            'experience' => $_POST['experience'],
            'preferred_work' => 'Remote',
            'industry_preference' => 'Technology'
        ];
        
        echo "<p>💾 Saving assessment...</p>";
        
        // Use the correct saveAssessment signature
        $save_result = $assessment->saveAssessment(
            $user_id,
            85, // aptitude_score
            'ISTJ', // personality_type  
            $assessment_data['technical_skills'],
            $assessment_data['strengths'] // soft_skills
        );
        
        if ($save_result) {
            echo "<p style='color: green;'>✅ Assessment saved successfully</p>";
            
            echo "<p>🤖 Generating AI recommendations...</p>";
            $aiRecommendation = new AIRecommendation();
            $ai_success = $aiRecommendation->generateRecommendations($user_id);
            
            if ($ai_success) {
                echo "<p style='color: green;'>✅ AI recommendations generated</p>";
                
                // Check if recommendations were saved
                $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM ai_recommendations WHERE user_id = ?");
                $stmt->execute([$user_id]);
                $count = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
                
                echo "<p style='color: green;'>✅ {$count} recommendations saved to database</p>";
                
                if ($count > 0) {
                    echo "<p><a href='../views/recommendations.php' style='background: #007cba; color: white; padding: 10px 20px; text-decoration: none;'>View Recommendations</a></p>";
                }
                
            } else {
                echo "<p style='color: red;'>❌ AI recommendation generation failed</p>";
            }
            
        } else {
            echo "<p style='color: red;'>❌ Assessment save failed</p>";
        }
        
    } catch (Exception $e) {
        echo "<p style='color: red;'>❌ Exception during test: " . htmlspecialchars($e->getMessage()) . "</p>";
    }
    
} else {
    echo "<p>Submit a test assessment to check the complete flow:</p>";
    
    echo "<form method='POST' style='max-width: 500px;'>";
    echo "<div style='margin: 10px 0;'>";
    echo "<label><strong>Technical Skills:</strong></label><br>";
    echo "<input type='text' name='technical_skills' value='Python, JavaScript, React, Node.js, HTML, CSS' style='width: 100%; padding: 8px;' required>";
    echo "</div>";
    
    echo "<div style='margin: 10px 0;'>";
    echo "<label><strong>Experience:</strong></label><br>";
    echo "<select name='experience' style='width: 100%; padding: 8px;'>";
    echo "<option value='Beginner'>Beginner</option>";
    echo "<option value='Intermediate' selected>Intermediate</option>";
    echo "<option value='Advanced'>Advanced</option>";
    echo "</select>";
    echo "</div>";
    
    echo "<div style='margin: 10px 0;'>";
    echo "<label><strong>Interests:</strong></label><br>";
    echo "<input type='text' name='interests' value='Full-stack web development, building user interfaces' style='width: 100%; padding: 8px;' required>";
    echo "</div>";
    
    echo "<div style='margin: 10px 0;'>";
    echo "<label><strong>Goals:</strong></label><br>";
    echo "<input type='text' name='goals' value='Become a senior full-stack developer' style='width: 100%; padding: 8px;' required>";
    echo "</div>";
    
    echo "<button type='submit' style='background: #007cba; color: white; padding: 15px 30px; border: none; font-size: 16px; cursor: pointer;'>🧪 Test Complete Flow</button>";
    echo "</form>";
}

echo "<h3>5. Quick Links</h3>";
echo "<p><a href='../views/assessment.php'>Assessment Page</a> | ";
echo "<a href='../views/recommendations.php'>Recommendations Page</a> | ";
echo "<a href='../views/login.php'>Login Page</a></p>";
?>