<?php
/**
 * Dynamic Course Generation System
 * Generates relevant courses with real YouTube/website links based on job titles
 */

class CourseGenerator {
    private $api_key;
    
    public function __construct() {
        // Use your Google API key for YouTube searches
        $this->api_key = 'AIzaSyB5MB9rpvdyfQY2rbWBqZ87xszeJfv9ip8';
    }
    
    /**
     * Generate courses for a specific job title
     */
    public function generateCoursesForJob($job_title) {
        $courses = [];
        
        // Get course topics based on job title
        $course_topics = $this->getTopicsForJob($job_title);
        
        foreach ($course_topics as $topic) {
            $course_data = $this->searchYouTubeCourse($topic);
            if ($course_data) {
                $courses[] = $course_data;
            }
        }
        
        // Add curated website courses
        $website_courses = $this->getCuratedWebsiteCourses($job_title);
        $courses = array_merge($courses, $website_courses);
        
        return array_slice($courses, 0, 8); // Return max 8 courses
    }
    
    /**
     * Get relevant course topics for a job title
     */
    private function getTopicsForJob($job_title) {
        $job_lower = strtolower($job_title);
        
        // Define course topics for different job roles
        $course_map = [
            // Full Stack Development
            'full stack' => [
                'Full Stack Web Development Tutorial',
                'MERN Stack Complete Course',
                'React.js for Beginners',
                'Node.js Backend Development',
                'MongoDB Database Tutorial'
            ],
            
            // Frontend Development
            'frontend' => [
                'Frontend Web Development',
                'HTML CSS JavaScript Tutorial',
                'React.js Complete Guide',
                'Responsive Web Design',
                'CSS Grid and Flexbox'
            ],
            
            // Backend Development
            'backend' => [
                'Backend Development Tutorial',
                'REST API Development',
                'Database Design Fundamentals',
                'Server Administration',
                'Authentication and Authorization'
            ],
            
            // Python Development
            'python' => [
                'Python Programming Complete Course',
                'Django Web Development',
                'Flask Tutorial for Beginners',
                'Python Data Structures',
                'Python Object Oriented Programming'
            ],
            
            // Java Development
            'java' => [
                'Java Programming Complete Course',
                'Spring Boot Tutorial',
                'Java Enterprise Development',
                'Java Collections Framework',
                'Java Multithreading'
            ],
            
            // Mobile Development
            'mobile' => [
                'Mobile App Development',
                'Android Development Tutorial',
                'iOS Development Course',
                'Cross Platform Development',
                'Mobile UI/UX Design'
            ],
            
            // Flutter Development
            'flutter' => [
                'Flutter Complete Course',
                'Dart Programming Language',
                'Flutter State Management',
                'Flutter Firebase Integration',
                'Flutter App Deployment'
            ],
            
            // Dart Development
            'dart' => [
                'Dart Programming Complete Course',
                'Dart Language Fundamentals',
                'Server-side Dart Development',
                'AngularDart Framework Tutorial',
                'Dart Async Programming'
            ],
            
            // Data Science
            'data science' => [
                'Data Science Complete Course',
                'Python for Data Science',
                'Machine Learning Tutorial',
                'Data Visualization with Python',
                'Pandas and NumPy Tutorial'
            ],
            
            // DevOps
            'devops' => [
                'DevOps Complete Course',
                'Docker Tutorial',
                'AWS Cloud Computing',
                'CI/CD Pipeline Tutorial',
                'Kubernetes for Beginners'
            ],
            
            // Web Development (general)
            'web' => [
                'Web Development Complete Course',
                'HTML CSS JavaScript',
                'Modern Web Development',
                'Web Development Bootcamp',
                'Progressive Web Apps'
            ]
        ];
        
        // Find matching course topics
        foreach ($course_map as $keyword => $topics) {
            if (strpos($job_lower, $keyword) !== false) {
                return $topics;
            }
        }
        
        // Default topics for software development
        return [
            'Programming Fundamentals',
            'Software Development Tutorial',
            'Problem Solving and Algorithms',
            'Version Control with Git',
            'Software Engineering Principles'
        ];
    }
    
    /**
     * Search YouTube for a specific course topic
     */
    private function searchYouTubeCourse($topic) {
        $search_query = urlencode($topic . ' tutorial 2024');
        $url = "https://www.googleapis.com/youtube/v3/search?part=snippet&q={$search_query}&type=video&maxResults=1&order=relevance&videoDuration=medium&key=" . $this->api_key;
        
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);
        $response = curl_exec($ch);
        
        if (curl_error($ch)) {
            curl_close($ch);
            return null;
        }
        
        curl_close($ch);
        $data = json_decode($response, true);
        
        if (isset($data['items']) && !empty($data['items'])) {
            $video = $data['items'][0];
            $video_id = $video['id']['videoId'];
            $title = $video['snippet']['title'];
            $channel = $video['snippet']['channelTitle'];
            $description = $video['snippet']['description'];
            
            return [
                'title' => $this->cleanTitle($title),
                'description' => $this->truncateDescription($description),
                'type' => 'YouTube',
                'url' => "https://www.youtube.com/watch?v={$video_id}",
                'duration' => $this->estimateDuration($title),
                'channel' => $channel
            ];
        }
        
        return null;
    }
    
    /**
     * Get curated website courses for specific job roles
     */
    private function getCuratedWebsiteCourses($job_title) {
        $job_lower = strtolower($job_title);
        $courses = [];
        
        // Add relevant platform courses
        if (strpos($job_lower, 'web') !== false || strpos($job_lower, 'frontend') !== false) {
            $courses[] = [
                'title' => 'FreeCodeCamp Web Development',
                'description' => 'Comprehensive web development curriculum',
                'type' => 'Website',
                'url' => 'https://www.freecodecamp.org/learn/responsive-web-design/',
                'duration' => '300 hours',
                'channel' => 'freeCodeCamp'
            ];
        }
        
        if (strpos($job_lower, 'python') !== false) {
            $courses[] = [
                'title' => 'Python.org Official Tutorial',
                'description' => 'Official Python documentation and tutorial',
                'type' => 'Website',
                'url' => 'https://docs.python.org/3/tutorial/',
                'duration' => '20 hours',
                'channel' => 'Python.org'
            ];
        }
        
        if (strpos($job_lower, 'data') !== false) {
            $courses[] = [
                'title' => 'Kaggle Learn Data Science',
                'description' => 'Free micro-courses in data science',
                'type' => 'Website',
                'url' => 'https://www.kaggle.com/learn',
                'duration' => '50 hours',
                'channel' => 'Kaggle'
            ];
        }
        
        if (strpos($job_lower, 'java') !== false) {
            $courses[] = [
                'title' => 'Oracle Java Documentation',
                'description' => 'Official Java tutorials and documentation',
                'type' => 'Website',
                'url' => 'https://docs.oracle.com/javase/tutorial/',
                'duration' => '40 hours',
                'channel' => 'Oracle'
            ];
        }
        
        if (strpos($job_lower, 'flutter') !== false) {
            $courses[] = [
                'title' => 'Flutter Official Documentation',
                'description' => 'Complete Flutter development guide',
                'type' => 'Website',
                'url' => 'https://flutter.dev/docs',
                'duration' => '30 hours',
                'channel' => 'Flutter.dev'
            ];
        }
        
        if (strpos($job_lower, 'dart') !== false) {
            $courses[] = [
                'title' => 'Dart Language Tour',
                'description' => 'Official Dart language documentation',
                'type' => 'Website',
                'url' => 'https://dart.dev/guides/language/language-tour',
                'duration' => '15 hours',
                'channel' => 'Dart.dev'
            ];
        }
        
        // Add CodeCademy course for general programming
        $courses[] = [
            'title' => 'Codecademy Programming Course',
            'description' => 'Interactive programming lessons',
            'type' => 'Website',
            'url' => 'https://www.codecademy.com/catalog/subject/web-development',
            'duration' => '40 hours',
            'channel' => 'Codecademy'
        ];
        
        return array_slice($courses, 0, 3); // Return max 3 website courses
    }
    
    /**
     * Clean video title for better readability
     */
    private function cleanTitle($title) {
        // Remove common YouTube spam words
        $spam_words = ['2024', '2023', '🔥', '💯', '✅', 'BEST', 'COMPLETE', 'FULL'];
        foreach ($spam_words as $word) {
            $title = str_ireplace($word, '', $title);
        }
        return trim($title);
    }
    
    /**
     * Truncate description to reasonable length
     */
    private function truncateDescription($description) {
        if (strlen($description) > 150) {
            return substr($description, 0, 147) . '...';
        }
        return $description;
    }
    
    /**
     * Estimate course duration based on title
     */
    private function estimateDuration($title) {
        $title_lower = strtolower($title);
        
        if (strpos($title_lower, 'complete') !== false || strpos($title_lower, 'full') !== false) {
            return '8-12 hours';
        } elseif (strpos($title_lower, 'crash') !== false) {
            return '1-2 hours';
        } elseif (strpos($title_lower, 'tutorial') !== false) {
            return '2-4 hours';
        } elseif (strpos($title_lower, 'beginner') !== false) {
            return '3-5 hours';
        } else {
            return '2-6 hours';
        }
    }
}

/**
 * Helper function to generate courses for a job title
 */
function generateJobCourses($job_title) {
    $generator = new CourseGenerator();
    $courses = $generator->generateCoursesForJob($job_title);
    
    // Convert to the format expected by the views
    $formatted_courses = [];
    foreach ($courses as $course) {
        $formatted_courses[] = [
            $course['title'],
            $course['description'],
            $course['type'],
            $course['url'],
            $course['duration']
        ];
    }
    
    return $formatted_courses;
}

/**
 * Get courses with full details (for API responses)
 */
function getJobCoursesWithDetails($job_title) {
    $generator = new CourseGenerator();
    return $generator->generateCoursesForJob($job_title);
}
?>