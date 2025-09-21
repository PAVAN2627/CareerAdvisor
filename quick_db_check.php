<?php
/**
 * Simple Database Check
 */

require_once __DIR__ . '/config/database.php';

$database = new Database();
$conn = $database->connect();

echo "=== LATEST AI RECOMMENDATIONS ===\n";

$query = "SELECT career_title, confidence_score, created_at FROM ai_recommendations ORDER BY created_at DESC LIMIT 5";
$result = $conn->query($query);

while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
    echo "Title: " . $row['career_title'] . "\n";
    echo "Confidence: " . $row['confidence_score'] . "\n";
    echo "Date: " . $row['created_at'] . "\n";
    echo "---\n";
}

echo "\n=== AI LOGS ===\n";

$log_query = "SELECT success, error_message, LEFT(ai_response, 300) as preview FROM ai_generation_logs ORDER BY created_at DESC LIMIT 2";
$log_result = $conn->query($log_query);

while ($log = $log_result->fetch(PDO::FETCH_ASSOC)) {
    echo "Success: " . ($log['success'] ? 'YES' : 'NO') . "\n";
    echo "Error: " . ($log['error_message'] ?? 'None') . "\n";
    echo "Response: " . $log['preview'] . "\n";
    echo "---\n";
}
?>