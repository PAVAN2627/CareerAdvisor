<?php
echo "<h2>🔍 AI Communication Debug</h2>";

require_once 'config/google_cloud.php';

// Test with specific user skills
$test_user = [
    'id' => 999,
    'name' => 'Test User'
];

$test_assessment = [
    'technical_skills' => 'Python, JavaScript, React, Node.js, HTML, CSS',
    'experience' => 'Intermediate',
    'interests' => 'Full-stack web development',
    'goals' => 'Become a senior developer',
    'strengths' => 'Problem solving, quick learner'
];

echo "<h3>📋 Input Data:</h3>";
echo "<pre>" . print_r($test_assessment, true) . "</pre>";

$googleAI = new GoogleCloudAI();

echo "<h3>📝 AI Prompt Being Sent:</h3>";
$prompt = $googleAI->buildAdvancedPrompt($test_user, $test_assessment);
echo "<pre style='background: #f0f0f0; padding: 15px; border: 1px solid #ddd; max-height: 400px; overflow-y: auto;'>";
echo htmlspecialchars($prompt);
echo "</pre>";

echo "<h3>🤖 AI Response:</h3>";
try {
    $ai_response = $googleAI->generateCareerRecommendations($test_user, $test_assessment);
    
    if (empty($ai_response)) {
        echo "<p style='color: red;'>❌ AI returned empty response</p>";
    } else {
        echo "<p style='color: green;'>✅ AI returned " . count($ai_response) . " recommendations</p>";
        
        echo "<pre style='background: #e6ffe6; padding: 15px; border: 1px solid #66cc66; max-height: 400px; overflow-y: auto;'>";
        echo htmlspecialchars(print_r($ai_response, true));
        echo "</pre>";
        
        // Check if any have proper titles
        $proper_titles = 0;
        foreach ($ai_response as $rec) {
            if (isset($rec['career_title']) && $rec['career_title'] !== 'AI-Generated Role' && $rec['career_title'] !== 'ERROR: No Title Found') {
                $proper_titles++;
            }
        }
        
        echo "<p><strong>Proper Job Titles Found:</strong> {$proper_titles} out of " . count($ai_response) . "</p>";
        
        if ($proper_titles === 0) {
            echo "<div style='color: red; background: #ffe6e6; padding: 15px; border: 1px solid #ff6666;'>";
            echo "<strong>❌ ISSUE IDENTIFIED:</strong> All recommendations have generic titles instead of specific job roles based on user skills.";
            echo "</div>";
        }
    }
    
} catch (Exception $e) {
    echo "<p style='color: red;'>Exception: " . htmlspecialchars($e->getMessage()) . "</p>";
}

// Also check recent AI logs
echo "<h3>📊 Recent AI Generation Logs:</h3>";
try {
    require_once 'config/database.php';
    $database = new Database();
    $pdo = $database->connect();
    
    $stmt = $pdo->prepare("SELECT * FROM ai_generation_logs ORDER BY created_at DESC LIMIT 3");
    $stmt->execute();
    $logs = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if ($logs) {
        foreach ($logs as $log) {
            echo "<div style='border: 1px solid #ddd; padding: 10px; margin: 10px 0; background: #f9f9f9;'>";
            echo "<strong>Request Type:</strong> " . htmlspecialchars($log['request_type']) . "<br>";
            echo "<strong>Success:</strong> " . ($log['success'] ? 'YES' : 'NO') . "<br>";
            echo "<strong>Input Skills:</strong> " . htmlspecialchars($log['input_data']) . "<br>";
            if ($log['ai_response']) {
                echo "<strong>AI Response Sample:</strong><br>";
                echo "<pre style='background: #eee; padding: 5px; max-height: 150px; overflow-y: auto;'>";
                echo htmlspecialchars(substr($log['ai_response'], 0, 800)) . "...";
                echo "</pre>";
            }
            if ($log['error_message']) {
                echo "<strong style='color: red;'>Error:</strong> " . htmlspecialchars($log['error_message']) . "<br>";
            }
            echo "<strong>Time:</strong> " . $log['created_at'] . "<br>";
            echo "</div>";
        }
    } else {
        echo "<p>No AI logs found.</p>";
    }
    
} catch (Exception $e) {
    echo "<p style='color: red;'>Database error: " . htmlspecialchars($e->getMessage()) . "</p>";
}
?>