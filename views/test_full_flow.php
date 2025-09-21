<?php
echo "<!DOCTYPE html><html><head><title>Direct Career AI Test</title></head><body>";
echo "<h2>🎯 Direct AI Career Recommendation Test</h2>";

if ($_POST) {
    require_once '../config/database.php';
    require_once '../models/User.php';
    require_once '../models/Assessment.php';
    
    echo "<h3>Step 1: Saving Test Assessment...</h3>";
    
    // Create test user
    $user = new User();
    $test_user_id = 999; // Test user ID
    
    // Save assessment
    $assessment = new Assessment();
    $assessment_data = [
        'technical_skills' => $_POST['technical_skills'] ?? '',
        'strengths' => $_POST['strengths'] ?? '',
        'interests' => $_POST['interests'] ?? '',
        'goals' => $_POST['goals'] ?? '',
        'experience' => $_POST['experience'] ?? 'Beginner',
        'preferred_work' => $_POST['preferred_work'] ?? 'Remote',
        'industry_preference' => $_POST['industry_preference'] ?? 'Technology'
    ];
    
    // First, insert or update the user for testing
    try {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("INSERT INTO users (id, name, email, password) VALUES (?, ?, ?, ?) ON DUPLICATE KEY UPDATE name = VALUES(name)");
        $stmt->execute([$test_user_id, 'Test User', 'test@example.com', 'test123']);
        echo "<p>✅ Test user created/updated</p>";
    } catch (Exception $e) {
        echo "<p style='color: red;'>User creation error: " . $e->getMessage() . "</p>";
    }
    
    // Save assessment
    try {
        $save_result = $assessment->saveAssessment($test_user_id, $assessment_data);
        if ($save_result) {
            echo "<p>✅ Assessment saved successfully</p>";
        } else {
            echo "<p style='color: red;'>❌ Assessment save failed</p>";
        }
    } catch (Exception $e) {
        echo "<p style='color: red;'>Assessment error: " . $e->getMessage() . "</p>";
    }
    
    echo "<h3>Step 2: Generating AI Recommendations...</h3>";
    
    require_once '../models/AIRecommendation.php';
    $aiRecommendation = new AIRecommendation();
    
    try {
        $success = $aiRecommendation->generateRecommendations($test_user_id);
        
        if ($success) {
            echo "<p style='color: green;'>✅ AI recommendations generated!</p>";
            
            echo "<h3>Step 3: Retrieving Saved Recommendations...</h3>";
            $recommendations = $aiRecommendation->getUserRecommendations($test_user_id);
            
            if (empty($recommendations)) {
                echo "<p style='color: red;'>❌ No recommendations found in database</p>";
            } else {
                echo "<p style='color: green;'>✅ Found " . count($recommendations) . " recommendations!</p>";
                
                foreach ($recommendations as $i => $rec) {
                    echo "<div style='border: 1px solid #ddd; padding: 15px; margin: 10px 0; background: #f9f9f9;'>";
                    echo "<h4>Recommendation " . ($i + 1) . "</h4>";
                    echo "<strong>Title:</strong> " . htmlspecialchars($rec['career_title']) . "<br>";
                    echo "<strong>Description:</strong> " . htmlspecialchars($rec['career_description']) . "<br>";
                    echo "<strong>Confidence:</strong> " . $rec['confidence_score'] . "<br>";
                    echo "<strong>Industry:</strong> " . htmlspecialchars($rec['industry']) . "<br>";
                    echo "<strong>Experience Level:</strong> " . htmlspecialchars($rec['experience_level']) . "<br>";
                    echo "<strong>Salary Range:</strong> " . htmlspecialchars($rec['salary_range']) . "<br>";
                    
                    $skills = json_decode($rec['skill_gaps'], true);
                    if (!empty($skills)) {
                        echo "<strong>Skill Gaps:</strong> " . implode(', ', $skills) . "<br>";
                    }
                    
                    $courses = json_decode($rec['recommended_courses'], true);
                    if (!empty($courses)) {
                        echo "<strong>Courses:</strong><ul>";
                        foreach ($courses as $course) {
                            echo "<li>" . htmlspecialchars($course['title'] ?? 'Course') . "</li>";
                        }
                        echo "</ul>";
                    }
                    echo "</div>";
                }
            }
        } else {
            echo "<p style='color: red;'>❌ AI recommendation generation failed</p>";
        }
    } catch (Exception $e) {
        echo "<p style='color: red;'>AI Error: " . htmlspecialchars($e->getMessage()) . "</p>";
    }
    
} else {
    // Show form
    echo "<p>This will test the complete AI recommendation flow:</p>";
    echo "<form method='POST' style='max-width: 600px;'>";
    
    echo "<div style='margin: 10px 0;'>";
    echo "<label><strong>Technical Skills:</strong></label><br>";
    echo "<input type='text' name='technical_skills' value='Python, JavaScript, React, Node.js, SQL' style='width: 100%; padding: 8px;' required>";
    echo "</div>";
    
    echo "<div style='margin: 10px 0;'>";
    echo "<label><strong>Experience Level:</strong></label><br>";
    echo "<select name='experience' style='width: 100%; padding: 8px;'>";
    echo "<option value='Beginner'>Beginner</option>";
    echo "<option value='Intermediate' selected>Intermediate</option>";
    echo "<option value='Advanced'>Advanced</option>";
    echo "</select>";
    echo "</div>";
    
    echo "<div style='margin: 10px 0;'>";
    echo "<label><strong>Interests:</strong></label><br>";
    echo "<input type='text' name='interests' value='Full-stack development, building web applications' style='width: 100%; padding: 8px;' required>";
    echo "</div>";
    
    echo "<div style='margin: 10px 0;'>";
    echo "<label><strong>Career Goals:</strong></label><br>";
    echo "<input type='text' name='goals' value='Become a senior developer, work on innovative projects' style='width: 100%; padding: 8px;' required>";
    echo "</div>";
    
    echo "<div style='margin: 10px 0;'>";
    echo "<label><strong>Strengths:</strong></label><br>";
    echo "<input type='text' name='strengths' value='Problem solving, quick learner, attention to detail' style='width: 100%; padding: 8px;' required>";
    echo "</div>";
    
    echo "<button type='submit' style='background: #007cba; color: white; padding: 15px 30px; border: none; font-size: 16px; cursor: pointer;'>🚀 Test AI Recommendations</button>";
    echo "</form>";
}

echo "</body></html>";
?>