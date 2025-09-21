<?php
echo "=== AI Recommendation Debug ===" . PHP_EOL;

require_once 'config/database.php';
require_once 'models/User.php';
require_once 'models/Assessment.php';
require_once 'models/AIRecommendation.php';

try {
    $user_id = 1; // Test user
    
    echo "1. Testing User Data Retrieval..." . PHP_EOL;
    $user = new User();
    $user_data = $user->getUserById($user_id);
    if ($user_data) {
        echo "✅ User data found: " . $user_data['name'] . " (" . $user_data['email'] . ")" . PHP_EOL;
    } else {
        echo "❌ No user data found for user_id: $user_id" . PHP_EOL;
    }
    
    echo PHP_EOL . "2. Testing Assessment Data Retrieval..." . PHP_EOL;
    $assessment = new Assessment();
    $assessment_data = $assessment->getUserAssessment($user_id);
    if ($assessment_data) {
        echo "✅ Assessment data found:" . PHP_EOL;
        foreach($assessment_data as $key => $value) {
            echo "   $key: " . (is_string($value) ? substr($value, 0, 50) . (strlen($value) > 50 ? '...' : '') : $value) . PHP_EOL;
        }
    } else {
        echo "❌ No assessment data found for user_id: $user_id" . PHP_EOL;
        
        // Check what's actually in the assessments table
        echo PHP_EOL . "   Checking assessments table directly..." . PHP_EOL;
        $database = new Database();
        $pdo = $database->connect();
        $stmt = $pdo->prepare("SELECT * FROM assessments WHERE user_id = ? ORDER BY id DESC LIMIT 1");
        $stmt->execute([$user_id]);
        $direct_data = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($direct_data) {
            echo "   ✅ Direct query found assessment:" . PHP_EOL;
            foreach($direct_data as $key => $value) {
                echo "      $key: " . (is_string($value) ? substr($value, 0, 50) . (strlen($value) > 50 ? '...' : '') : $value) . PHP_EOL;
            }
        } else {
            echo "   ❌ No assessments found in table for user_id: $user_id" . PHP_EOL;
        }
    }
    
    echo PHP_EOL . "3. Testing Google Cloud AI..." . PHP_EOL;
    require_once 'config/google_cloud.php';
    $googleAI = new GoogleCloudAI();
    
    // Test with sample data
    $test_user_data = ['name' => 'Test User', 'email' => 'test@example.com'];
    $test_assessment_data = [
        'technical_skills' => 'PHP, JavaScript, MySQL',
        'experience_level' => 'intermediate',
        'career_interests' => 'Web development',
        'career_goals' => 'Become a full-stack developer',
        'strengths' => 'Problem solving',
        'work_style' => 'hybrid'
    ];
    
    echo "   Testing AI with sample data..." . PHP_EOL;
    $ai_response = $googleAI->generateCareerRecommendations($test_user_data, $test_assessment_data);
    
    if ($ai_response) {
        echo "   ✅ AI response received:" . PHP_EOL;
        if (is_array($ai_response)) {
            echo "   📄 Number of recommendations: " . count($ai_response) . PHP_EOL;
            foreach($ai_response as $i => $rec) {
                echo "   Recommendation " . ($i+1) . ":" . PHP_EOL;
                echo "      Title: " . ($rec['career_title'] ?? 'Not found') . PHP_EOL;
                echo "      Description: " . substr($rec['career_description'] ?? 'Not found', 0, 100) . "..." . PHP_EOL;
            }
        } else {
            echo "   📄 AI Response (string): " . substr($ai_response, 0, 200) . "..." . PHP_EOL;
        }
    } else {
        echo "   ❌ No AI response received" . PHP_EOL;
    }
    
    echo PHP_EOL . "4. Testing Full Recommendation Generation..." . PHP_EOL;
    if ($assessment_data || $direct_data) {
        $aiRecommendation = new AIRecommendation();
        $result = $aiRecommendation->generateRecommendations($user_id);
        
        if ($result) {
            echo "✅ Recommendation generation successful!" . PHP_EOL;
            
            // Check what was saved
            $saved_recs = $aiRecommendation->getUserRecommendations($user_id);
            echo "📄 Saved recommendations: " . count($saved_recs) . PHP_EOL;
            foreach($saved_recs as $i => $rec) {
                echo "   " . ($i+1) . ". " . $rec['career_title'] . PHP_EOL;
            }
        } else {
            echo "❌ Recommendation generation failed!" . PHP_EOL;
        }
    } else {
        echo "⚠️  Skipping recommendation generation - no assessment data" . PHP_EOL;
    }
    
} catch(Exception $e) {
    echo "❌ Critical Error: " . $e->getMessage() . PHP_EOL;
    echo "📍 Stack trace: " . $e->getTraceAsString() . PHP_EOL;
}

echo PHP_EOL . "=== Debug Complete ===" . PHP_EOL;
?>
<!DOCTYPE html>
<html>
<head><title>AI Debug Completed</title></head>
<body>
<h2>AI Recommendation Debug Completed!</h2>
<p>Check the output above for detailed information.</p>
<p><a href="views/simple_assessment.php">Back to Assessment</a></p>
</body>
</html>