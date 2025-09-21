<?php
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
    
    // Create course_tracking table if it doesn't exist
    $create_table = "CREATE TABLE IF NOT EXISTS course_tracking (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        course_title VARCHAR(255) NOT NULL,
        job_title VARCHAR(255) NOT NULL,
        clicked_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    $conn->exec($create_table);
    
    $input = json_decode(file_get_contents('php://input'), true);
    
    if ($input && isset($input['course_title']) && isset($input['job_title'])) {
        $query = "INSERT INTO course_tracking (user_id, course_title, job_title) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($query);
        $stmt->execute([$_SESSION['user_id'], $input['course_title'], $input['job_title']]);
    }
    
    echo json_encode(['success' => true]);
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
?>