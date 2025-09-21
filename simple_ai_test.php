<?php
/**
 * Simple AI Test
 */

require_once __DIR__ . '/config/google_cloud.php';

echo "🧪 TESTING AI DIRECTLY\n";
echo "=====================\n";

$ai = new GoogleCloudAI();

// Test the AI course generation method
echo "Testing AI course generation...\n";
$courses = $ai->generateAICourses('React Frontend Developer');

echo "Courses returned: " . count($courses) . "\n";
foreach ($courses as $course) {
    echo "- " . ($course['title'] ?? 'No title') . "\n";
}

echo "\n✅ Test complete\n";
?>