<?php
require_once 'config/database.php';

$database = new Database();
$conn = $database->connect();

$sql = "
CREATE TABLE IF NOT EXISTS course_tracking (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    course_title VARCHAR(255) NOT NULL,
    course_url TEXT NOT NULL,
    clicked_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS user_progress (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    skill_name VARCHAR(100) NOT NULL,
    current_level ENUM('Beginner', 'Intermediate', 'Advanced', 'Expert') DEFAULT 'Beginner',
    progress_percentage INT DEFAULT 0,
    courses_completed INT DEFAULT 0,
    last_updated TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    UNIQUE KEY unique_user_skill (user_id, skill_name)
);

CREATE TABLE IF NOT EXISTS learning_milestones (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    milestone_title VARCHAR(255) NOT NULL,
    milestone_type ENUM('Course', 'Project', 'Certification', 'Skill') NOT NULL,
    completed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    points_earned INT DEFAULT 10,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE INDEX IF NOT EXISTS idx_user_tracking ON course_tracking(user_id, clicked_at);
CREATE INDEX IF NOT EXISTS idx_user_progress ON user_progress(user_id, last_updated);
CREATE INDEX IF NOT EXISTS idx_milestones ON learning_milestones(user_id, completed_at);
";

try {
    $conn->exec($sql);
    echo "<p style='color: green;'>✅ Course tracking table created successfully!</p>";
    echo "<p><a href='views/recommendations.php'>View Recommendations</a></p>";
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Error: " . $e->getMessage() . "</p>";
}
?>