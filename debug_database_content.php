<?php
/**
 * Debug Database Content - Check what's actually stored
 */

require_once __DIR__ . '/config/database.php';

echo "🔍 DEBUGGING DATABASE CONTENT\n";
echo "============================\n\n";

try {
    $database = new Database();
    $conn = $database->connect();
    
    // Check the latest recommendations in the database
    echo "1. Checking ai_recommendations table...\n";
    $query = "SELECT id, user_id, career_title, career_description, confidence_score, 
                     salary_range, industry, created_at 
              FROM ai_recommendations 
              ORDER BY created_at DESC 
              LIMIT 5";
    
    $stmt = $conn->query($query);
    $recommendations = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if (!empty($recommendations)) {
        foreach ($recommendations as $rec) {
            echo "ID: {$rec['id']} | User: {$rec['user_id']}\n";
            echo "Title: '{$rec['career_title']}'\n";
            echo "Description: " . substr($rec['career_description'] ?? 'NULL', 0, 100) . "...\n";
            echo "Confidence: {$rec['confidence_score']}\n";
            echo "Salary: {$rec['salary_range']}\n";
            echo "Industry: {$rec['industry']}\n";
            echo "Created: {$rec['created_at']}\n";
            echo "---\n";
        }
    } else {
        echo "No recommendations found in database!\n";
    }
    
    // Check the AI generation logs
    echo "\n2. Checking AI generation logs...\n";
    $log_query = "SELECT success, processing_time_ms, error_message, 
                         LEFT(ai_response, 200) as response_preview,
                         created_at
                  FROM ai_generation_logs 
                  ORDER BY created_at DESC 
                  LIMIT 3";
    
    $log_stmt = $conn->query($log_query);
    $logs = $log_stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if (!empty($logs)) {
        foreach ($logs as $log) {
            echo "Success: " . ($log['success'] ? 'YES' : 'NO') . "\n";
            echo "Time: {$log['processing_time_ms']}ms\n";
            echo "Error: " . ($log['error_message'] ?? 'None') . "\n";
            echo "Response Preview: {$log['response_preview']}...\n";
            echo "Time: {$log['created_at']}\n";
            echo "---\n";
        }
    } else {
        echo "No AI logs found!\n";
    }
    
    // Test the current AI response parsing
    echo "\n3. Testing AI response parsing with sample data...\n";
    
    $sample_ai_response = '[
        {
            "career_title": "Machine Learning Engineer",
            "description": "Design and implement ML algorithms and systems for real-world applications",
            "confidence_score": 0.85,
            "reasoning": "Strong match based on your AI/ML interests and technical background",
            "skill_gaps": ["MLOps", "Advanced Statistics", "Production Deployment"],
            "salary_range": "8-15 LPA",
            "industry": "Technology",
            "experience_level": "Mid",
            "market_demand": "Very High",
            "growth_prospects": "Excellent growth opportunities in AI field",
            "courses": [
                {
                    "title": "Complete Machine Learning Course",
                    "type": "YouTube",
                    "url": "https://youtube.com/watch?v=test",
                    "duration": "20 hours",
                    "provider": "Tech Academy"
                }
            ]
        }
    ]';
    
    // Test the parsing function
    require_once __DIR__ . '/config/google_cloud.php';
    $ai = new GoogleCloudAI();
    
    // Use reflection to call private method for testing
    $reflection = new ReflectionClass($ai);
    $parseMethod = $reflection->getMethod('parseAIResponse');
    $parseMethod->setAccessible(true);
    
    $parsed_result = $parseMethod->invoke($ai, $sample_ai_response);
    
    echo "Parsed result count: " . count($parsed_result) . "\n";
    if (!empty($parsed_result)) {
        $first_rec = $parsed_result[0];
        echo "Parsed Title: '{$first_rec['career_title']}'\n";
        echo "Parsed Description: " . substr($first_rec['career_description'], 0, 50) . "...\n";
        echo "✅ Parsing is working correctly!\n";
    } else {
        echo "❌ Parsing failed!\n";
    }
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}

echo "\n🎯 DIAGNOSIS:\n";
echo "If you see 'AI-Generated Role' in the database, the AI response parsing is failing.\n";
echo "If you see proper titles like 'Machine Learning Engineer', the database is correct but the view has issues.\n";
?>