<?php
/**
 * Course Tracking System
 * Track course progress and completion for job recommendations
 */

session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'error' => 'Not logged in']);
    exit;
}

require_once __DIR__ . '/config/database.php';

try {
    $database = new Database();
    $conn = $database->connect();
    
    $user_id = $_SESSION['user_id'];
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!$input || !isset($input['course_title']) || !isset($input['job_title'])) {
        echo json_encode(['success' => false, 'error' => 'Missing required data']);
        exit;
    }
    
    $course_title = $input['course_title'];
    $job_title = $input['job_title'];
    $course_url = $input['course_url'] ?? '';
    $course_type = $input['course_type'] ?? 'YouTube';
    $duration = $input['duration'] ?? '2 hours';
    
    // Check if course is already tracked
    $check_query = "SELECT id FROM job_courses WHERE user_id = ? AND course_title = ? AND job_title = ?";
    $check_stmt = $conn->prepare($check_query);
    $check_stmt->execute([$user_id, $course_title, $job_title]);
    
    if ($check_stmt->fetch()) {
        // Course already tracked, update started_at if not set
        $update_query = "UPDATE job_courses SET 
                        started_at = COALESCE(started_at, NOW()),
                        status = CASE WHEN status = 'not_started' THEN 'in_progress' ELSE status END
                        WHERE user_id = ? AND course_title = ? AND job_title = ?";
        $update_stmt = $conn->prepare($update_query);
        $update_stmt->execute([$user_id, $course_title, $job_title]);
    } else {
        // Insert new course tracking record
        $insert_query = "INSERT INTO job_courses 
                        (user_id, job_title, course_title, course_url, course_type, duration, status, started_at) 
                        VALUES (?, ?, ?, ?, ?, ?, 'in_progress', NOW())";
        $insert_stmt = $conn->prepare($insert_query);
        $insert_stmt->execute([$user_id, $job_title, $course_title, $course_url, $course_type, $duration]);
    }
    
    echo json_encode(['success' => true, 'message' => 'Course tracking started']);
    
} catch (Exception $e) {
    error_log('Course tracking error: ' . $e->getMessage());
    echo json_encode(['success' => false, 'error' => 'Database error']);
}
?>