<?php
session_start();
require_once 'config/database.php';
require_once 'models/Assessment.php';

if (isset($_SESSION['user_id'])) {
    $assessment = new Assessment();
    $assessment_data = $assessment->getUserAssessment($_SESSION['user_id']);
    
    if ($assessment_data) {
        $technical_data = json_decode($assessment_data['technical_skills'], true);
        $skills = strtolower($technical_data['technical_skills'] ?? '');
        
        echo "<h3>Skills Detection Debug:</h3>";
        echo "<p><strong>Raw Skills:</strong> '" . ($technical_data['technical_skills'] ?? 'EMPTY') . "'</p>";
        echo "<p><strong>Lowercase Skills:</strong> '" . $skills . "'</p>";
        echo "<p><strong>HTML Detection:</strong> " . (strpos($skills, 'html') !== false ? 'YES ✅' : 'NO ❌') . "</p>";
        echo "<p><strong>Java Detection:</strong> " . (strpos($skills, 'java') !== false ? 'YES' : 'NO') . "</p>";
        echo "<p><strong>Python Detection:</strong> " . (strpos($skills, 'python') !== false ? 'YES' : 'NO') . "</p>";
        
        echo "<h3>Expected Recommendations:</h3>";
        if (strpos($skills, 'html') !== false) {
            echo "<p>✅ Should get: HTML Developer, Web Content Developer, Frontend Developer</p>";
        } else {
            echo "<p>❌ HTML not detected - will get generic Software Developer</p>";
        }
    }
}
?>