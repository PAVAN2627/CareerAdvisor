<?php
require_once __DIR__ . '/../config/database.php';

class Assessment {
    private $conn;
    private $table = 'assessments';

    public function __construct() {
        $database = new Database();
        $this->conn = $database->connect();
    }

    public function saveAssessment($user_id, $aptitude_score, $personality_type, $technical_skills, $soft_skills) {
        $query = "INSERT INTO " . $this->table . " (user_id, aptitude_score, personality_type, technical_skills, soft_skills) VALUES (?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([$user_id, $aptitude_score, $personality_type, json_encode($technical_skills), json_encode($soft_skills)]);
    }

    public function getUserAssessment($user_id) {
        // Try to get the latest assessment with new column structure
        $query = "SELECT * FROM " . $this->table . " WHERE user_id = ? ORDER BY id DESC LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$user_id]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        // If no result with new structure, try with created_at column
        if (!$result) {
            $query = "SELECT * FROM " . $this->table . " WHERE user_id = ? ORDER BY created_at DESC LIMIT 1";
            $stmt = $this->conn->prepare($query);
            $stmt->execute([$user_id]);
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
        }
        
        return $result;
    }
    
    public function updateAssessment($user_id, $aptitude_score, $personality_type, $technical_skills, $soft_skills) {
        $query = "UPDATE " . $this->table . " SET aptitude_score = ?, personality_type = ?, technical_skills = ?, soft_skills = ?, completed_at = NOW() WHERE user_id = ?";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([$aptitude_score, $personality_type, $technical_skills, json_encode($soft_skills), $user_id]);
    }
}
?>