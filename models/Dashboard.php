<?php
require_once '../config/database.php';

class Dashboard {
    private $conn;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->connect();
    }

    public function getUserSnapshot($user_id) {
        $query = "SELECT u.*, 
                         (SELECT GROUP_CONCAT(career_title) FROM ai_recommendations WHERE user_id = ? LIMIT 3) as target_roles
                  FROM users u WHERE u.id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$user_id, $user_id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getSkillProfile($user_id) {
        $query = "SELECT * FROM skill_assessments WHERE user_id = ? ORDER BY assessed_rating DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$user_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getRoleMatchScores($user_id) {
        $query = "SELECT career_title, confidence_score, skill_gaps 
                  FROM ai_recommendations WHERE user_id = ? 
                  ORDER BY confidence_score DESC LIMIT 3";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$user_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getLearningRoadmap($user_id) {
        $query = "SELECT * FROM learning_roadmap WHERE user_id = ? ORDER BY priority ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$user_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getJobMarketData($location = 'Bangalore') {
        $query = "SELECT * FROM job_market_data WHERE location = ? ORDER BY demand_level DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$location]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getTodaysTasks($user_id) {
        $query = "SELECT * FROM user_tasks WHERE user_id = ? AND completed = FALSE 
                  ORDER BY deadline ASC LIMIT 5";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$user_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getUserProjects($user_id) {
        $query = "SELECT * FROM user_projects WHERE user_id = ? ORDER BY created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$user_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getResumeScore($user_id) {
        // Mock data - integrate with actual resume analysis
        return [
            'score' => rand(60, 90),
            'missing_keywords' => ['React', 'Node.js', 'AWS'],
            'suggestions' => ['Add more technical projects', 'Include quantified achievements']
        ];
    }

    public function initializeSampleData($user_id) {
        // Add sample skills
        $skills = [
            ['Python', 4, 3], ['JavaScript', 3, 4], ['SQL', 2, 3], ['React', 3, 2]
        ];
        
        foreach ($skills as $skill) {
            $query = "INSERT IGNORE INTO skill_assessments (user_id, skill_name, self_rating, assessed_rating, last_assessed) 
                      VALUES (?, ?, ?, ?, CURDATE())";
            $stmt = $this->conn->prepare($query);
            $stmt->execute([$user_id, $skill[0], $skill[1], $skill[2]]);
        }

        // Add sample roadmap
        $roadmap = [
            ['Advanced React', 1, 40], ['Node.js Backend', 2, 60], ['AWS Deployment', 3, 30]
        ];
        
        foreach ($roadmap as $item) {
            $query = "INSERT IGNORE INTO learning_roadmap (user_id, skill_name, priority, estimated_hours) 
                      VALUES (?, ?, ?, ?)";
            $stmt = $this->conn->prepare($query);
            $stmt->execute([$user_id, $item[0], $item[1], $item[2]]);
        }

        // Add sample tasks
        $tasks = [
            ['Complete React Tutorial', 'learning', date('Y-m-d', strtotime('+3 days'))],
            ['Build Portfolio Project', 'project', date('Y-m-d', strtotime('+1 week'))],
            ['Apply to 5 Internships', 'application', date('Y-m-d', strtotime('+2 weeks'))]
        ];
        
        foreach ($tasks as $task) {
            $query = "INSERT IGNORE INTO user_tasks (user_id, task_title, task_type, deadline) 
                      VALUES (?, ?, ?, ?)";
            $stmt = $this->conn->prepare($query);
            $stmt->execute([$user_id, $task[0], $task[1], $task[2]]);
        }
    }
}
?>