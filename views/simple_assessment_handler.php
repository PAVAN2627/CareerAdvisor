<?php
session_start();
require_once '../config/database.php';
require_once '../models/AIRecommendation.php';

// Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    $_SESSION['user_id'] = 1; // For testing
    $_SESSION['user_name'] = 'Test User';
}

$user_id = $_SESSION['user_id'];

if ($_POST) {
    try {
        $database = new Database();
        $pdo = $database->connect();
        
        // Debug: Log what we received
        error_log("POST data received: " . print_r($_POST, true));
        
        // Prepare assessment data
        $assessment_data = [
            'technical_skills' => $_POST['technical_skills'] ?? '',
            'experience_level' => $_POST['experience_level'] ?? 'beginner',
            'career_interests' => $_POST['career_interests'] ?? '',
            'career_goals' => $_POST['career_goals'] ?? '',
            'strengths' => $_POST['strengths'] ?? '',
            'work_style' => $_POST['work_style'] ?? 'remote'
        ];
        
        // Debug: Log processed data
        error_log("Assessment data processed: " . print_r($assessment_data, true));
        
        // Validate required fields
        if (empty($assessment_data['technical_skills']) || empty($assessment_data['career_interests'])) {
            $missing = [];
            if (empty($assessment_data['technical_skills'])) $missing[] = 'technical_skills';
            if (empty($assessment_data['career_interests'])) $missing[] = 'career_interests';
            throw new Exception("Please fill in all required fields. Missing: " . implode(', ', $missing));
        }
        
        // Save assessment to database
        $stmt = $pdo->prepare("INSERT INTO assessments (user_id, technical_skills, experience_level, career_interests, career_goals, strengths, work_style) VALUES (?, ?, ?, ?, ?, ?, ?) ON DUPLICATE KEY UPDATE technical_skills = VALUES(technical_skills), experience_level = VALUES(experience_level), career_interests = VALUES(career_interests), career_goals = VALUES(career_goals), strengths = VALUES(strengths), work_style = VALUES(work_style)");
        
        $save_success = $stmt->execute([
            $user_id,
            $assessment_data['technical_skills'],
            $assessment_data['experience_level'],
            $assessment_data['career_interests'],
            $assessment_data['career_goals'],
            $assessment_data['strengths'],
            $assessment_data['work_style']
        ]);
        
        if (!$save_success) {
            throw new Exception("Failed to save assessment");
        }
        
        // Clear any existing recommendations
        $stmt = $pdo->prepare("DELETE FROM ai_recommendations WHERE user_id = ?");
        $stmt->execute([$user_id]);
        
        // Generate AI recommendations
        $aiRecommendation = new AIRecommendation();
        
        try {
            $ai_success = $aiRecommendation->generateRecommendations($user_id);
            
            if ($ai_success) {
                // Check if recommendations were actually saved
                $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM ai_recommendations WHERE user_id = ?");
                $stmt->execute([$user_id]);
                $count = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
                
                if ($count > 0) {
                    // Success - redirect to recommendations
                    header("Location: simple_assessment.php?success=1");
                    exit;
                } else {
                    throw new Exception("AI recommendations were not saved to database. Generated: " . ($ai_success ? 'Yes' : 'No') . ", Count: $count");
                }
            } else {
                // Add detailed debugging
                error_log("AI generation failed for user_id: $user_id");
                error_log("Assessment data: " . print_r($assessment_data, true));
                
                // Try to get more specific error info
                $user = new User();
                $assessment = new Assessment();
                $user_data = $user->getUserById($user_id);
                $assessment_db_data = $assessment->getUserAssessment($user_id);
                
                error_log("User data: " . print_r($user_data, true));
                error_log("Assessment DB data: " . print_r($assessment_db_data, true));
                
                throw new Exception("AI recommendation generation failed. Check server logs for details. User: " . ($user_data ? 'Found' : 'Not found') . ", Assessment: " . ($assessment_db_data ? 'Found' : 'Not found'));
            }
        } catch (Exception $ai_error) {
            error_log("AI generation exception: " . $ai_error->getMessage());
            throw new Exception("AI system error: " . $ai_error->getMessage());
        }
        
    } catch (Exception $e) {
        error_log("Assessment submission error: " . $e->getMessage());
        header("Location: simple_assessment.php?error=" . urlencode($e->getMessage()));
        exit;
    }
} else {
    // No POST data - redirect back to form
    header("Location: simple_assessment.php");
    exit;
}
?>