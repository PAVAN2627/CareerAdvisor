<?php
// Debug what data is being sent to AI
session_start();
require_once 'config/database.php';
require_once 'models/User.php';
require_once 'models/Assessment.php';

if (isset($_SESSION['user_id'])) {
    $user = new User();
    $assessment = new Assessment();
    
    $user_data = $user->getUserById($_SESSION['user_id']);
    $assessment_data = $assessment->getUserAssessment($_SESSION['user_id']);
    
    echo "<h3>User Data Being Sent to AI:</h3>";
    echo "<pre>";
    print_r($user_data);
    echo "</pre>";
    
    echo "<h3>Assessment Data Being Sent to AI:</h3>";
    echo "<pre>";
    print_r($assessment_data);
    echo "</pre>";
    
    if ($assessment_data) {
        $technical_data = json_decode($assessment_data['technical_skills'], true);
        echo "<h3>Parsed Technical Data:</h3>";
        echo "<pre>";
        print_r($technical_data);
        echo "</pre>";
    }
}
?>