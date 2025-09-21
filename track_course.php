<?php
session_start();
require_once 'config/database.php';

if (!isset($_SESSION['user_id']) || !isset($_GET['url']) || !isset($_GET['title'])) {
    die("Invalid request");
}

$database = new Database();
$conn = $database->connect();

// Log course click
$query = "INSERT INTO course_tracking (user_id, course_title, course_url, clicked_at) VALUES (?, ?, ?, NOW())";
$stmt = $conn->prepare($query);
$stmt->execute([$_SESSION['user_id'], $_GET['title'], $_GET['url']]);

// Auto-update progress when course is accessed
$skill_name = '';
if (stripos($_GET['title'], 'flutter') !== false) $skill_name = 'Flutter';
elseif (stripos($_GET['title'], 'java') !== false) $skill_name = 'Java';
elseif (stripos($_GET['title'], 'python') !== false) $skill_name = 'Python';
elseif (stripos($_GET['title'], 'react') !== false) $skill_name = 'React';
elseif (stripos($_GET['title'], 'javascript') !== false) $skill_name = 'JavaScript';

if ($skill_name) {
    // Update skill progress
    $query = "UPDATE user_progress SET progress_percentage = LEAST(100, progress_percentage + 5), courses_completed = courses_completed + 1, last_updated = NOW() WHERE user_id = ? AND skill_name = ?";
    $stmt = $conn->prepare($query);
    $stmt->execute([$_SESSION['user_id'], $skill_name]);
    
    // Add milestone for course completion
    $query = "INSERT INTO learning_milestones (user_id, milestone_title, milestone_type, points_earned) VALUES (?, ?, 'Course', 15)";
    $stmt = $conn->prepare($query);
    $stmt->execute([$_SESSION['user_id'], "Completed: " . $_GET['title']]);
}

// Redirect to actual course
header('Location: ' . $_GET['url']);
exit;
?>