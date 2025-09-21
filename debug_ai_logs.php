<?php
require_once 'config/database.php';

echo "<h2>🔍 AI Response Debug Analysis</h2>";

try {
    $database = new Database();
    $pdo = $database->connect();
    
    // Check recent AI generation logs
    echo "<h3>Recent AI Generation Logs:</h3>";
    $stmt = $pdo->prepare("SELECT * FROM ai_generation_logs ORDER BY created_at DESC LIMIT 5");
    $stmt->execute();
    $logs = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if ($logs) {
        foreach ($logs as $log) {
            echo "<div style='border: 1px solid #ddd; padding: 15px; margin: 10px 0; background: #f9f9f9;'>";
            echo "<h4>Log Entry (ID: {$log['id']})</h4>";
            echo "<strong>Type:</strong> " . htmlspecialchars($log['request_type']) . "<br>";
            echo "<strong>Success:</strong> " . ($log['success'] ? 'YES' : 'NO') . "<br>";
            echo "<strong>Processing Time:</strong> {$log['processing_time_ms']}ms<br>";
            echo "<strong>Input Skills:</strong> " . htmlspecialchars($log['input_data']) . "<br>";
            
            if ($log['error_message']) {
                echo "<strong style='color: red;'>Error:</strong> " . htmlspecialchars($log['error_message']) . "<br>";
            }
            
            if ($log['ai_response']) {
                echo "<strong>AI Response (first 500 chars):</strong><br>";
                echo "<pre style='background: #eee; padding: 10px; max-height: 200px; overflow-y: auto;'>" . 
                     htmlspecialchars(substr($log['ai_response'], 0, 500)) . "...</pre>";
            }
            echo "<strong>Created:</strong> " . $log['created_at'] . "<br>";
            echo "</div>";
        }
    } else {
        echo "<p>No AI generation logs found.</p>";
    }
    
    // Check recent recommendations
    echo "<h3>Recent AI Recommendations in Database:</h3>";
    $stmt = $pdo->prepare("SELECT * FROM ai_recommendations ORDER BY created_at DESC LIMIT 5");
    $stmt->execute();
    $recommendations = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if ($recommendations) {
        foreach ($recommendations as $rec) {
            echo "<div style='border: 1px solid #ddd; padding: 15px; margin: 10px 0; background: #f0f8ff;'>";
            echo "<h4>Recommendation (ID: {$rec['id']})</h4>";
            echo "<strong>User ID:</strong> {$rec['user_id']}<br>";
            echo "<strong>Career Title:</strong> " . htmlspecialchars($rec['career_title']) . "<br>";
            echo "<strong>Description:</strong> " . htmlspecialchars(substr($rec['career_description'], 0, 200)) . "...<br>";
            echo "<strong>Confidence:</strong> {$rec['confidence_score']}<br>";
            echo "<strong>Industry:</strong> " . htmlspecialchars($rec['industry']) . "<br>";
            echo "<strong>Experience Level:</strong> " . htmlspecialchars($rec['experience_level']) . "<br>";
            echo "<strong>Created:</strong> " . $rec['created_at'] . "<br>";
            echo "</div>";
        }
    } else {
        echo "<p>No AI recommendations found in database.</p>";
    }
    
} catch (Exception $e) {
    echo "<p style='color: red;'>Database Error: " . htmlspecialchars($e->getMessage()) . "</p>";
}

echo "<h3>System Information:</h3>";
echo "<p><strong>Current Time:</strong> " . date('Y-m-d H:i:s') . "</p>";
echo "<p><strong>PHP Version:</strong> " . phpversion() . "</p>";
?>