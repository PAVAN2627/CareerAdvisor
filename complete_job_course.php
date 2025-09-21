<?php
/**
 * Mark Job Course as Complete
 * Updates course status to completed and tracks completion time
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
    
    // Update course status to completed
    $update_query = "UPDATE job_courses SET 
                    status = 'completed',
                    progress_percentage = 100,
                    completed_at = NOW()
                    WHERE user_id = ? AND course_title = ? AND job_title = ?";
    
    $stmt = $conn->prepare($update_query);
    $result = $stmt->execute([$user_id, $course_title, $job_title]);
    
    if ($result && $stmt->rowCount() > 0) {
        // Get updated progress for this job
        $progress_query = "SELECT 
                          COUNT(*) as total_courses,
                          SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed_courses
                          FROM job_courses 
                          WHERE user_id = ? AND job_title = ?";
        $progress_stmt = $conn->prepare($progress_query);
        $progress_stmt->execute([$user_id, $job_title]);
        $progress = $progress_stmt->fetch(PDO::FETCH_ASSOC);
        
        $completion_percentage = $progress['total_courses'] > 0 ? 
            ($progress['completed_courses'] / $progress['total_courses']) * 100 : 0;
        
        echo json_encode([
            'success' => true, 
            'message' => 'Course marked as completed!',
            'progress' => [
                'completed' => $progress['completed_courses'],
                'total' => $progress['total_courses'],
                'percentage' => round($completion_percentage, 1)
            ]
        ]);
    } else {
        // Course not found, try to insert it first
        $insert_query = "INSERT INTO job_courses 
                        (user_id, job_title, course_title, status, progress_percentage, started_at, completed_at) 
                        VALUES (?, ?, ?, 'completed', 100, NOW(), NOW())";
        $insert_stmt = $conn->prepare($insert_query);
        $insert_result = $insert_stmt->execute([$user_id, $job_title, $course_title]);
        
        if ($insert_result) {
            echo json_encode(['success' => true, 'message' => 'Course marked as completed!']);
        } else {
            echo json_encode(['success' => false, 'error' => 'Failed to update course']);
        }
    }
    
} catch (Exception $e) {
    error_log('Complete course error: ' . $e->getMessage());
    echo json_encode(['success' => false, 'error' => 'Database error: ' . $e->getMessage()]);
}
?>