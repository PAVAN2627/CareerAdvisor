<?php
session_start();
require_once 'config/database.php';

if (!isset($_SESSION['user_id'])) {
    die("Please login first");
}

$database = new Database();
$conn = $database->connect();

// Clear old recommendations for this user
$query = "DELETE FROM ai_recommendations WHERE user_id = ?";
$stmt = $conn->prepare($query);
$result = $stmt->execute([$_SESSION['user_id']]);

if ($result) {
    echo "<p style='color: green;'>✓ Cleared old recommendations successfully!</p>";
    echo "<p><a href='test_ai_recommendations.php'>Generate fresh recommendations</a></p>";
} else {
    echo "<p style='color: red;'>✗ Failed to clear recommendations</p>";
}
?>