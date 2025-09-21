<?php
require_once __DIR__ . '/../config/database.php';

class AIRecommendation {
    private $conn;
    private $table = 'ai_recommendations';

    public function __construct() {
        $database = new Database();
        $this->conn = $database->connect();
    }

    public function saveRecommendation($user_id, $recommendation_data) {
        $query = "INSERT INTO " . $this->table . " 
                  (user_id, career_title, career_description, confidence_score, reasoning, 
                   skill_gaps, recommended_courses, salary_range, industry, experience_level, 
                   market_demand, growth_prospects, ai_model) 
                  VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([
            $user_id,
            $recommendation_data['career_title'] ?? 'AI-Generated Role',
            $recommendation_data['career_description'] ?? '',
            $recommendation_data['confidence_score'] ?? 0.75,
            $recommendation_data['reasoning'] ?? '',
            json_encode($recommendation_data['skill_gaps'] ?? []),
            json_encode($recommendation_data['recommended_courses'] ?? []),
            $recommendation_data['salary_range'] ?? '',
            $recommendation_data['industry'] ?? '',
            $recommendation_data['experience_level'] ?? 'Mid',
            $recommendation_data['market_demand'] ?? 'Medium',
            $recommendation_data['growth_prospects'] ?? '',
            $recommendation_data['ai_model'] ?? 'gemini-1.5-flash'
        ]);
    }

    public function getUserRecommendations($user_id) {
        $query = "SELECT r.*,
                         r.career_title,
                         r.career_description,
                         r.confidence_score,
                         r.reasoning,
                         r.skill_gaps,
                         r.recommended_courses,
                         r.salary_range,
                         r.industry,
                         r.experience_level,
                         r.market_demand,
                         r.growth_prospects,
                         r.created_at
                  FROM " . $this->table . " r 
                  WHERE r.user_id = ? 
                  ORDER BY r.confidence_score DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$user_id]);
        
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Decode JSON fields for easier use
        foreach ($results as &$result) {
            $result['skill_gaps'] = json_decode($result['skill_gaps'] ?? '[]', true);
            $result['recommended_courses'] = json_decode($result['recommended_courses'] ?? '[]', true);
        }
        
        return $results;
    }

    public function callVertexAI($user_data, $assessment_data) {
        require_once __DIR__ . '/../config/google_cloud.php';
        $googleAI = new GoogleCloudAI();
        return $googleAI->generateCareerRecommendations($user_data, $assessment_data);
    }

    public function generateRecommendations($user_id) {
        require_once __DIR__ . '/../models/User.php';
        require_once __DIR__ . '/../models/Assessment.php';
        
        $user = new User();
        $assessment = new Assessment();
        
        $user_data = $user->getUserById($user_id);
        $assessment_data = $assessment->getUserAssessment($user_id);
        
        if (!$assessment_data) {
            return false;
        }
        
        // Clear old recommendations first
        require_once __DIR__ . '/../config/database.php';
        $database = new Database();
        $conn = $database->connect();
        $query = "DELETE FROM ai_recommendations WHERE user_id = ?";
        $stmt = $conn->prepare($query);
        $stmt->execute([$user_id]);
        
        $ai_response = $this->callVertexAI($user_data, $assessment_data);
        
        if ($ai_response && is_array($ai_response)) {
            foreach ($ai_response as $rec) {
                // Prepare recommendation data for new schema
                $recommendation_data = [
                    'career_title' => $rec['career_title'] ?? 'ERROR: No Title Found',
                    'career_description' => $rec['career_description'] ?? '',
                    'confidence_score' => $rec['confidence_score'] ?? 0.75,
                    'reasoning' => $rec['reasoning'] ?? '',
                    'skill_gaps' => $rec['skill_gaps'] ?? [],
                    'recommended_courses' => $rec['recommended_courses'] ?? [],
                    'salary_range' => $rec['salary_range'] ?? '',
                    'industry' => $rec['industry'] ?? '',
                    'experience_level' => $rec['experience_level'] ?? 'Mid',
                    'market_demand' => $rec['market_demand'] ?? 'Medium',
                    'growth_prospects' => $rec['growth_prospects'] ?? '',
                    'ai_model' => 'gemini-1.5-flash'
                ];
                
                $this->saveRecommendation($user_id, $recommendation_data);
            }
            return true;
        }
        
        return false;
    }
}
?>