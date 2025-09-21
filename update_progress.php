<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'error' => 'Not logged in']);
    exit;
}

require_once 'config/database.php';

try {
    $database = new Database();
    $conn = $database->connect();
    $user_id = $_SESSION['user_id'];
    
    // Check if user has any course data
    $check_query = "SELECT COUNT(*) as count FROM job_courses WHERE user_id = ?";
    $check_stmt = $conn->prepare($check_query);
    $check_stmt->execute([$user_id]);
    $has_data = $check_stmt->fetch()['count'] > 0;
    
    if (!$has_data) {
        // Create sample progress data based on user's recommendations
        $rec_query = "SELECT career_title FROM ai_recommendations WHERE user_id = ? LIMIT 3";
        $rec_stmt = $conn->prepare($rec_query);
        $rec_stmt->execute([$user_id]);
        $recommendations = $rec_stmt->fetchAll(PDO::FETCH_ASSOC);
        
        if (!empty($recommendations)) {
            foreach ($recommendations as $rec) {
                // Add some sample courses for each recommendation
                $sample_courses = [
                    'Introduction to ' . $rec['career_title'],
                    'Advanced ' . explode(' ', $rec['career_title'])[0] . ' Skills',
                    'Professional ' . $rec['career_title'] . ' Practices'
                ];
                
                foreach ($sample_courses as $course) {
                    $insert_query = "INSERT INTO job_courses (user_id, job_title, course_title, status, created_at) VALUES (?, ?, ?, 'not_started', NOW())";
                    $insert_stmt = $conn->prepare($insert_query);
                    $insert_stmt->execute([$user_id, $rec['career_title'], $course]);
                }
            }
        }
    }
    
    echo json_encode(['success' => true, 'message' => 'Progress updated']);
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
?>