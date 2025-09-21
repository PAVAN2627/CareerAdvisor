<?php
session_start();
require_once 'config/database.php';
require_once 'models/Assessment.php';

if (isset($_SESSION['user_id'])) {
    $assessment = new Assessment();
    $assessment_data = $assessment->getUserAssessment($_SESSION['user_id']);
    
    if ($assessment_data) {
        $technical_data = json_decode($assessment_data['technical_skills'], true);
        
        echo "<h3>What AI Actually Sees:</h3>";
        echo "<p><strong>Raw Technical Skills:</strong> '" . ($technical_data['technical_skills'] ?? 'EMPTY') . "'</p>";
        
        $skills = strtolower($technical_data['technical_skills'] ?? '');
        echo "<p><strong>Lowercase Skills:</strong> '" . $skills . "'</p>";
        
        echo "<h3>Flutter Detection:</h3>";
        echo "<p>Flutter Found: " . (strpos($skills, 'flutter') !== false ? 'YES ✅' : 'NO ❌') . "</p>";
        echo "<p>Dart Found: " . (strpos($skills, 'dart') !== false ? 'YES ✅' : 'NO ❌') . "</p>";
        
        if (strpos($skills, 'flutter') !== false) {
            echo "<p style='color: green;'>✅ Flutter detected - should get Mobile Developer roles</p>";
        } else {
            echo "<p style='color: red;'>❌ Flutter NOT detected - will get generic business roles</p>";
            echo "<p><strong>Problem:</strong> Your Flutter skills aren't being passed to the AI!</p>";
        }
    }
}
?>