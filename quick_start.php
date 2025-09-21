<?php
session_start();

// For testing purposes, auto-login as test user
if (!isset($_SESSION['user_id'])) {
    require_once '../config/database.php';
    
    try {
        $database = new Database();
        $pdo = $database->connect();
        
        // Create/update test user
        $stmt = $pdo->prepare("INSERT INTO users (id, name, email, password) VALUES (1, 'Test User', 'test@example.com', 'test123') ON DUPLICATE KEY UPDATE name = VALUES(name)");
        $stmt->execute();
        
        // Auto-login
        $_SESSION['user_id'] = 1;
        $_SESSION['user_name'] = 'Test User';
        $_SESSION['user_email'] = 'test@example.com';
        
    } catch (Exception $e) {
        error_log("Auto-login failed: " . $e->getMessage());
    }
}

// Redirect to simple assessment
header("Location: views/simple_assessment.php");
exit;
?>