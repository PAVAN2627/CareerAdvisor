<?php
/**
 * Course Progress Model
 * Handles course progress tracking and statistics
 */

require_once __DIR__ . '/../config/database.php';

class CourseProgress {
    private $conn;
    
    public function __construct() {
        $database = new Database();
        $this->conn = $database->connect();
    }
    
    /**
     * Get course progress for a specific job
     */
    public function getJobProgress($user_id, $job_title) {
        $query = "SELECT 
                    COUNT(*) as total_courses,
                    SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed_courses,
                    SUM(CASE WHEN status = 'in_progress' THEN 1 ELSE 0 END) as in_progress_courses,
                    AVG(CASE WHEN status = 'completed' THEN progress_percentage ELSE NULL END) as avg_progress
                  FROM job_courses 
                  WHERE user_id = ? AND job_title = ?";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$user_id, $job_title]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    /**
     * Get all courses for a job with their status
     */
    public function getJobCourses($user_id, $job_title) {
        $query = "SELECT * FROM job_courses 
                  WHERE user_id = ? AND job_title = ? 
                  ORDER BY created_at ASC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$user_id, $job_title]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    /**
     * Get overall progress across all jobs
     */
    public function getOverallProgress($user_id) {
        $query = "SELECT 
                    job_title,
                    COUNT(*) as total_courses,
                    SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed_courses,
                    ROUND((SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) / COUNT(*)) * 100, 1) as completion_percentage
                  FROM job_courses 
                  WHERE user_id = ? 
                  GROUP BY job_title
                  ORDER BY completion_percentage DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$user_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    /**
     * Get recently started courses
     */
    public function getRecentCourses($user_id, $limit = 5) {
        $query = "SELECT * FROM job_courses 
                  WHERE user_id = ? AND started_at IS NOT NULL
                  ORDER BY started_at DESC 
                  LIMIT ?";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$user_id, $limit]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    /**
     * Get completed courses count for achievements
     */
    public function getCompletedCoursesCount($user_id) {
        $query = "SELECT COUNT(*) as count FROM job_courses 
                  WHERE user_id = ? AND status = 'completed'";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$user_id]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['count'];
    }
    
    /**
     * Add a new course to track
     */
    public function addCourse($user_id, $job_title, $course_title, $course_url, $course_type = 'YouTube', $duration = '2 hours') {
        // Check if course already exists
        $check_query = "SELECT id FROM job_courses 
                       WHERE user_id = ? AND job_title = ? AND course_title = ?";
        $check_stmt = $this->conn->prepare($check_query);
        $check_stmt->execute([$user_id, $job_title, $course_title]);
        
        if ($check_stmt->fetch()) {
            return false; // Course already exists
        }
        
        $insert_query = "INSERT INTO job_courses 
                        (user_id, job_title, course_title, course_url, course_type, duration, status) 
                        VALUES (?, ?, ?, ?, ?, ?, 'not_started')";
        
        $stmt = $this->conn->prepare($insert_query);
        return $stmt->execute([$user_id, $job_title, $course_title, $course_url, $course_type, $duration]);
    }
    
    /**
     * Update course progress
     */
    public function updateProgress($user_id, $course_title, $job_title, $progress_percentage) {
        $status = 'in_progress';
        if ($progress_percentage >= 100) {
            $status = 'completed';
        }
        
        $query = "UPDATE job_courses SET 
                  progress_percentage = ?, 
                  status = ?,
                  completed_at = CASE WHEN ? >= 100 THEN NOW() ELSE completed_at END
                  WHERE user_id = ? AND course_title = ? AND job_title = ?";
        
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([$progress_percentage, $status, $progress_percentage, $user_id, $course_title, $job_title]);
    }
    
    /**
     * Get learning streak (consecutive days with course activity)
     */
    public function getLearningStreak($user_id) {
        $query = "SELECT DISTINCT DATE(COALESCE(started_at, completed_at)) as activity_date
                  FROM job_courses 
                  WHERE user_id = ? AND (started_at IS NOT NULL OR completed_at IS NOT NULL)
                  ORDER BY activity_date DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$user_id]);
        $dates = $stmt->fetchAll(PDO::FETCH_COLUMN);
        
        if (empty($dates)) {
            return 0;
        }
        
        $streak = 0;
        $current_date = new DateTime();
        
        foreach ($dates as $date) {
            $activity_date = new DateTime($date);
            $diff = $current_date->diff($activity_date)->days;
            
            if ($diff == $streak) {
                $streak++;
                $current_date = $activity_date;
            } else {
                break;
            }
        }
        
        return $streak;
    }
}
?>