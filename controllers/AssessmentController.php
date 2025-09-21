<?php
session_start();
require_once __DIR__ . '/../models/Assessment.php';
require_once __DIR__ . '/../models/AIRecommendation.php';
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../config/database.php';

class AssessmentController {
    private $assessment;
    private $aiRecommendation;
    private $user;

    public function __construct() {
        $this->assessment = new Assessment();
        $this->aiRecommendation = new AIRecommendation();
        $this->user = new User();
    }

    public function submitAssessment() {
        if ($_POST && isset($_SESSION['user_id'])) {
            $user_id = $_SESSION['user_id'];
            $aptitude_score = $_POST['aptitude_score'];
            $personality_type = $_POST['personality_type'];
            
            // Collect comprehensive career data
            $technical_data = [
                'age' => $_POST['age'] ?? '',
                'education_level' => $_POST['education_level'] ?? '',
                'experience_years' => $_POST['experience_years'] ?? '',
                'previous_roles' => $_POST['previous_roles'] ?? '',
                'technical_skills' => $_POST['technical_skills'] ?? '',
                'areas_of_interest' => $_POST['areas_of_interest'] ?? '',
                'preferred_role' => $_POST['preferred_role'] ?? '',
                'preferred_location' => $_POST['preferred_location'] ?? '',
                'salary_range' => $_POST['salary_range'] ?? '',
                'short_term_goal' => $_POST['short_term_goal'] ?? '',
                'long_term_goal' => $_POST['long_term_goal'] ?? '',
                'work_style' => $_POST['work_style'] ?? '',
                'work_mode' => $_POST['work_mode'] ?? '',
                'learning_willingness' => $_POST['learning_willingness'] ?? '',
                'additional_notes' => $_POST['additional_notes'] ?? ''
            ];
            
            $soft_skills = [];

            // Check if user already has an assessment - if yes, update it
            $existing_assessment = $this->assessment->getUserAssessment($user_id);
            
            if ($existing_assessment) {
                // Update existing assessment
                $success = $this->assessment->updateAssessment($user_id, $aptitude_score, $personality_type, json_encode($technical_data), $soft_skills);
            } else {
                // Create new assessment
                $success = $this->assessment->saveAssessment($user_id, $aptitude_score, $personality_type, json_encode($technical_data), $soft_skills);
            }
            
            if ($success) {
                // Clear old AI recommendations and generate new ones
                $this->clearOldRecommendations($user_id);
                $this->generateRecommendations($user_id);
                header('Location: ../views/recommendations.php');
            } else {
                header('Location: ../views/assessment.php?error=1');
            }
        }
    }

    private function clearOldRecommendations($user_id) {
        try {
            $database = new Database();
            $conn = $database->connect();
            $query = "DELETE FROM ai_recommendations WHERE user_id = ?";
            $stmt = $conn->prepare($query);
            $stmt->execute([$user_id]);
        } catch (Exception $e) {
            error_log('Clear recommendations error: ' . $e->getMessage());
        }
    }
    
    private function generateRecommendations($user_id) {
        try {
            $user_data = $this->user->getUserById($user_id);
            $assessment_data = $this->assessment->getUserAssessment($user_id);
            
            if ($user_data && $assessment_data) {
                $recommendations = $this->aiRecommendation->callVertexAI($user_data, $assessment_data);
                
                if ($recommendations && is_array($recommendations) && count($recommendations) > 0) {
                    foreach ($recommendations as $rec) {
                        $this->aiRecommendation->saveRecommendation($user_id, $rec);
                    }
                } else {
                    // Fallback: Create recommendations based on skills
                    $this->createFallbackRecommendations($user_id, $assessment_data);
                }
            }
        } catch (Exception $e) {
            error_log('Recommendation generation error: ' . $e->getMessage());
            // Create fallback recommendations on error
            $this->createFallbackRecommendations($user_id, $assessment_data ?? null);
        }
    }
    
    private function createFallbackRecommendations($user_id, $assessment_data) {
        $skills = '';
        if ($assessment_data && isset($assessment_data['technical_skills'])) {
            $technical_data = json_decode($assessment_data['technical_skills'], true);
            $skills = strtolower($technical_data['technical_skills'] ?? '');
        }
        
        $recommendations = [];
        
        // Python-based roles
        if (stripos($skills, 'python') !== false) {
            $recommendations[] = ['Python Full Stack Developer', 0.85, 'Strong match with Python skills for full-stack development'];
            if (stripos($skills, 'django') !== false || stripos($skills, 'flask') !== false) {
                $recommendations[] = ['Django Web Developer', 0.80, 'Excellent fit for Python web framework development'];
            } else {
                $recommendations[] = ['Python Backend Developer', 0.80, 'Perfect for server-side Python development'];
            }
        }
        
        // JavaScript/Frontend roles
        if (stripos($skills, 'javascript') !== false || stripos($skills, 'react') !== false) {
            if (stripos($skills, 'react') !== false) {
                $recommendations[] = ['React Frontend Developer', 0.85, 'Excellent match with React and JavaScript skills'];
            } else {
                $recommendations[] = ['Frontend JavaScript Developer', 0.75, 'Good match with JavaScript frontend skills'];
            }
        }
        
        // Full Stack combinations
        if (stripos($skills, 'node') !== false || (stripos($skills, 'javascript') !== false && stripos($skills, 'python') !== false)) {
            $recommendations[] = ['MERN Stack Developer', 0.80, 'Great fit for modern full-stack development'];
        }
        
        // Java-based roles
        if (stripos($skills, 'java') !== false) {
            $recommendations[] = ['Java Backend Developer', 0.75, 'Strong match with Java programming skills'];
        }
        
        // Web development roles
        if (stripos($skills, 'html') !== false || stripos($skills, 'css') !== false) {
            $recommendations[] = ['Frontend Web Developer', 0.70, 'Good foundation in web technologies'];
        }
        
        // Ensure we have at least 4 recommendations
        if (count($recommendations) < 4) {
            $recommendations[] = ['Junior Software Developer', 0.65, 'Entry-level position to build programming skills'];
            $recommendations[] = ['Web Development Trainee', 0.60, 'Gain practical experience in web development'];
            $recommendations[] = ['Software Engineer Intern', 0.55, 'Learn industry practices through internship'];
        }
        
        // Ensure exactly 5 recommendations
        while (count($recommendations) < 5) {
            $recommendations[] = ['Technology Trainee', 0.50, 'Build foundational tech skills'];
        }
        $recommendations = array_slice($recommendations, 0, 5);
        
        foreach ($recommendations as $index => $rec) {
            $recommendation_data = [
                'career_title' => $rec[0],
                'career_description' => 'Develop applications and systems using modern technologies',
                'confidence_score' => $rec[1],
                'reasoning' => $rec[2],
                'skill_gaps' => ['Framework Knowledge', 'Professional Experience'],
                'recommended_courses' => [],
                'salary_range' => '5-10 LPA',
                'industry' => 'Technology',
                'experience_level' => 'Entry',
                'market_demand' => 'High',
                'growth_prospects' => 'Excellent growth opportunities in tech'
            ];
            $this->aiRecommendation->saveRecommendation($user_id, $recommendation_data);
        }
    }
}

// Handle requests
if (isset($_GET['action'])) {
    $controller = new AssessmentController();
    switch ($_GET['action']) {
        case 'submit':
            $controller->submitAssessment();
            break;
    }
}
?>