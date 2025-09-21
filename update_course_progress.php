<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Not authenticated']);
    exit;
}

require_once 'config/database.php';
$database = new Database();
$conn = $database->connect();

$input = json_decode(file_get_contents('php://input'), true);
$user_id = $_SESSION['user_id'];
$course_id = $input['course_id'];
$action = $input['action'];

try {
    if ($action == 'start') {
        // Update or insert progress as "In Progress"
        $query = "INSERT INTO user_course_progress (user_id, course_id, status, progress_percentage, started_at) 
                  VALUES (?, ?, 'In Progress', 10, NOW()) 
                  ON DUPLICATE KEY UPDATE status = 'In Progress', started_at = NOW(), progress_percentage = GREATEST(progress_percentage, 10)";
        $stmt = $conn->prepare($query);
        $stmt->execute([$user_id, $course_id]);
        
    } elseif ($action == 'complete') {
        // Mark as completed
        $query = "INSERT INTO user_course_progress (user_id, course_id, status, progress_percentage, started_at, completed_at) 
                  VALUES (?, ?, 'Completed', 100, NOW(), NOW()) 
                  ON DUPLICATE KEY UPDATE status = 'Completed', progress_percentage = 100, completed_at = NOW()";
        $stmt = $conn->prepare($query);
        $stmt->execute([$user_id, $course_id]);
        
        // Add milestone
        $query = "SELECT title FROM courses WHERE id = ?";
        $stmt = $conn->prepare($query);
        $stmt->execute([$course_id]);
        $course = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($course) {
            $query = "INSERT INTO learning_milestones (user_id, milestone_title, milestone_type, points_earned) 
                      VALUES (?, ?, 'Course', 20)";
            $stmt = $conn->prepare($query);
            $stmt->execute([$user_id, 'Completed: ' . $course['title']]);
        }
    }
    
    echo json_encode(['success' => true]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>