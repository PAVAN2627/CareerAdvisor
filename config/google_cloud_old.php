<?php
class GoogleCloudAI {
    private $project_id;
    private $location;
    private $api_key;

    public function __construct() {
        // Set your Google Cloud project details
        $this->project_id = 'careeradvisor-472811';
        $this->location = 'us-central1';
        $this->api_key = 'AIzaSyB5MB9rpvdyfQY2rbWBqZ87xszeJfv9ip8'; // Use service account JSON instead in production
    }

    public function generateCareerRecommendations($user_profile, $assessment_data) {
        $prompt = $this->buildPrompt($user_profile, $assessment_data);
        $aiResponse = $this->callVertexAI($prompt, $user_profile, $assessment_data);
        
        // Return the actual AI response
        return $aiResponse;
    }

    public function buildPrompt($user_profile, $assessment_data) {
        $technical_data = json_decode($assessment_data['technical_skills'], true);
        
        $prompt = "You are an expert career counselor for Indian professionals specializing in technology careers. Analyze this detailed profile and recommend exactly 5 highly specific career paths:\n\n";
        
        $prompt .= "=== CANDIDATE PROFILE ===\n";
        $prompt .= "Name: " . $user_profile['name'] . "\n";
        $prompt .= "Age: " . ($technical_data['age'] ?? 'Not specified') . "\n";
        $prompt .= "Education: " . ($technical_data['education_level'] ?? 'Not specified') . "\n";
        $prompt .= "Experience: " . ($technical_data['experience_years'] ?? '0') . " years\n";
        $prompt .= "Previous Roles: " . ($technical_data['previous_roles'] ?? 'Fresher') . "\n";
        
        // Parse the enhanced skills format
        $selected_skills = $technical_data['technical_skills'] ?? '';
        $additional_skills = $technical_data['additional_technical_skills'] ?? '';
        $all_skills = $selected_skills;
        if (!empty($additional_skills)) {
            $all_skills .= ', ' . $additional_skills;
        }
        
        $prompt .= "Technical Skills: " . $all_skills . "\n";
        $prompt .= "Areas of Interest: " . ($technical_data['areas_of_interest'] ?? 'General') . "\n";
        $prompt .= "Preferred Role: " . ($technical_data['preferred_role'] ?? 'Open') . "\n";
        $prompt .= "Preferred Location: " . ($technical_data['preferred_location'] ?? 'Flexible') . "\n";
        $prompt .= "Expected Salary: " . ($technical_data['salary_range'] ?? 'Market rate') . " LPA\n";
        $prompt .= "Short-term Goal: " . ($technical_data['short_term_goal'] ?? 'Career growth') . "\n";
        $prompt .= "Long-term Goal: " . ($technical_data['long_term_goal'] ?? 'Leadership role') . "\n";
        $prompt .= "Work Style: " . ($technical_data['work_style'] ?? 'Flexible') . "\n";
        $prompt .= "Work Mode: " . ($technical_data['work_mode'] ?? 'Hybrid') . "\n";
        $prompt .= "Learning Willingness: " . ($technical_data['learning_willingness'] ?? 'Yes') . "\n";
        
        if (!empty($technical_data['additional_notes'])) {
            $prompt .= "Additional Notes: " . $technical_data['additional_notes'] . "\n";
        }
        
        // Skill Analysis for better job matching
        $skillsLower = strtolower($all_skills);
        $hasAdvancedSkills = (
            strpos($skillsLower, 'advanced') !== false || 
            strpos($skillsLower, 'expert') !== false ||
            strpos($skillsLower, 'intermediate') !== false
        );
        
        $isFrontendDeveloper = (
            strpos($skillsLower, 'html') !== false && 
            strpos($skillsLower, 'css') !== false && 
            (strpos($skillsLower, 'javascript') !== false || strpos($skillsLower, 'react') !== false || strpos($skillsLower, 'angular') !== false)
        );
        
        $isBackendDeveloper = (
            strpos($skillsLower, 'python') !== false || 
            strpos($skillsLower, 'java') !== false || 
            strpos($skillsLower, 'node.js') !== false || 
            strpos($skillsLower, 'django') !== false ||
            strpos($skillsLower, 'flask') !== false ||
            strpos($skillsLower, 'spring') !== false
        );
        
        $isFullStackDeveloper = $isFrontendDeveloper && $isBackendDeveloper;
        
        $isMobileDeveloper = (
            strpos($skillsLower, 'flutter') !== false || 
            strpos($skillsLower, 'dart') !== false ||
            strpos($skillsLower, 'react native') !== false ||
            strpos($skillsLower, 'android') !== false ||
            strpos($skillsLower, 'kotlin') !== false ||
            strpos($skillsLower, 'swift') !== false
        );
        
        $isDataScientist = (
            strpos($skillsLower, 'python') !== false && 
            (strpos($skillsLower, 'machine learning') !== false || 
             strpos($skillsLower, 'data science') !== false ||
             strpos($skillsLower, 'pandas') !== false ||
             strpos($skillsLower, 'numpy') !== false)
        );
        
        $isDevOpsEngineer = (
            strpos($skillsLower, 'docker') !== false || 
            strpos($skillsLower, 'aws') !== false || 
            strpos($skillsLower, 'kubernetes') !== false ||
            strpos($skillsLower, 'jenkins') !== false
        );
        
        $prompt .= "\n=== ANALYSIS GUIDELINES ===\n";
        $prompt .= "SKILL ANALYSIS:\n";
        $prompt .= "- User has " . ($hasAdvancedSkills ? "ADVANCED" : "BASIC") . " skill level indicators\n";
        $prompt .= "- Frontend Skills: " . ($isFrontendDeveloper ? "YES" : "NO") . "\n";
        $prompt .= "- Backend Skills: " . ($isBackendDeveloper ? "YES" : "NO") . "\n";
        $prompt .= "- Full Stack Potential: " . ($isFullStackDeveloper ? "YES" : "NO") . "\n";
        $prompt .= "- Mobile Development: " . ($isMobileDeveloper ? "YES" : "NO") . "\n";
        $prompt .= "- Data Science Potential: " . ($isDataScientist ? "YES" : "NO") . "\n";
        $prompt .= "- DevOps Skills: " . ($isDevOpsEngineer ? "YES" : "NO") . "\n\n";
        
        $prompt .= "=== RECOMMENDATION RULES ===\n";
        $prompt .= "1. Generate SPECIFIC job titles based on EXACT skill combinations\n";
        $prompt .= "2. Create realistic match percentages based on skill completeness\n";
        $prompt .= "3. Focus on roles that match their experience level and goals\n";
        $prompt .= "4. Include salary-appropriate positions for their expectations\n";
        $prompt .= "5. Consider their preferred location and work mode\n\n";
        
        if ($isMobileDeveloper) {
            $prompt .= "⚠️ PRIORITY: User has MOBILE DEVELOPMENT skills - prioritize mobile app development roles\n";
        }
        if ($isFullStackDeveloper) {
            $prompt .= "⚠️ PRIORITY: User has FULL STACK skills - prioritize full-stack development roles\n";
        }
        if ($isDataScientist) {
            $prompt .= "⚠️ PRIORITY: User has DATA SCIENCE skills - prioritize data science/ML roles\n";
        }
        
        $prompt .= "\n=== OUTPUT FORMAT ===\n";
        $prompt .= "Return EXACTLY 5 career recommendations in this JSON format:\n";
        $prompt .= '[\n';
        $prompt .= '  {\n';
        $prompt .= '    "career_title": "Specific Job Title Based on Skills",\n';
        $prompt .= '    "confidence_score": 0.95,\n';
        $prompt .= '    "reasoning": "Detailed explanation of why this role matches their profile, skills, and goals",\n';
        $prompt .= '    "skill_gaps": ["Specific Skill 1", "Specific Skill 2", "Specific Skill 3"],\n';
        $prompt .= '    "courses": [\n';
        $prompt .= '      {"title": "Course Name", "type": "YouTube", "url": "https://example.com", "duration": "X hours"},\n';
        $prompt .= '      {"title": "Course Name", "type": "Website", "url": "https://example.com", "duration": "X hours"}\n';
        $prompt .= '    ]\n';
        $prompt .= '  }\n';
        $prompt .= ']\n\n';
        
        $prompt .= "=== CRITICAL REQUIREMENTS ===\n";
        $prompt .= "1. Match percentages must reflect realistic skill gaps (not inflated)\n";
        $prompt .= "2. Job titles must be specific to their tech stack (e.g., 'MERN Stack Developer', 'Flutter Mobile Developer')\n";
        $prompt .= "3. Include 2-4 specific, learnable skills in skill_gaps\n";
        $prompt .= "4. Provide 2-3 relevant courses with real YouTube/website URLs\n";
        $prompt .= "5. Reasoning must explain the match based on their actual skills and experience\n";
        $prompt .= "6. Consider salary expectations and experience level for role appropriateness\n\n";
        
        $prompt .= "ANALYZE THEIR SKILLS CAREFULLY AND RECOMMEND ROLES THEY CAN REALISTICALLY PURSUE!";
        
        return $prompt;
    }

    private function callVertexAI($prompt, $user_data = null, $assessment_data = null) {
        $start_time = microtime(true);
        
        // Call Gemini API for career recommendations
        $url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-1.5-flash:generateContent?key=" . $this->api_key;
        
        $data = [
            'contents' => [
                [
                    'parts' => [
                        ['text' => $prompt]
                    ]
                ]
            ],
            'generationConfig' => [
                'temperature' => 0.7,
                'topK' => 40,
                'topP' => 0.95,
                'maxOutputTokens' => 2048,
            ]
        ];

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);

        $response = curl_exec($ch);
        $processing_time = round((microtime(true) - $start_time) * 1000);
        
        if (curl_error($ch)) {
            $error = curl_error($ch);
            curl_close($ch);
            $this->logAIGeneration($user_data['id'] ?? 0, 'job_recommendations', 
                $assessment_data['technical_skills'] ?? '', '', $processing_time, false, $error);
            return $this->handleAIFailure();
        }
        
        curl_close($ch);
        $result = json_decode($response, true);
        
        // Use ONLY real Gemini AI response - NO FALLBACKS
        if (isset($result['candidates'][0]['content']['parts'][0]['text'])) {
            $ai_text = $result['candidates'][0]['content']['parts'][0]['text'];
            $this->logAIGeneration($user_data['id'] ?? 0, 'job_recommendations', 
                $assessment_data['technical_skills'] ?? '', $ai_text, $processing_time, true);
                
            $aiResponse = $this->parseAIResponse($ai_text);
            if (!empty($aiResponse)) {
                return $aiResponse;
            }
        }
        
        // Log failure and return error - NO MOCK DATA
        $this->logAIGeneration($user_data['id'] ?? 0, 'job_recommendations', 
            $assessment_data['technical_skills'] ?? '', json_encode($result), $processing_time, false, 
            'AI response parsing failed');
            
        return $this->handleAIFailure();
    }
    
    private function handleAIFailure() {
        // Return empty array - force user to retry instead of showing fake data
        return [];
    }
    
    private function logAIGeneration($user_id, $type, $input_skills, $ai_response, $processing_time, $success, $error = null) {
        try {
            require_once __DIR__ . '/../config/database.php';
            $database = new Database();
            $conn = $database->connect();
            
            $query = "INSERT INTO ai_generation_logs 
                      (user_id, request_type, input_skills, ai_response, processing_time_ms, success, error_message) 
                      VALUES (?, ?, ?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($query);
            $stmt->execute([$user_id, $type, $input_skills, $ai_response, $processing_time, $success, $error]);
        } catch (Exception $e) {
            error_log('Failed to log AI generation: ' . $e->getMessage());
        }
    }

    // Method to integrate with actual Vertex AI
    public function callVertexAIAPI($prompt) {
        $url = "https://{$this->location}-aiplatform.googleapis.com/v1/projects/{$this->project_id}/locations/{$this->location}/publishers/google/models/text-bison:predict";
        
        $data = [
            'instances' => [
                [
                    'prompt' => $prompt
                ]
            ],
            'parameters' => [
                'temperature' => 0.2,
                'maxOutputTokens' => 1024,
                'topP' => 0.8,
                'topK' => 40
            ]
        ];

        $headers = [
            'Authorization: Bearer ' . $this->getAccessToken(),
            'Content-Type: application/json'
        ];

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

        $response = curl_exec($ch);
        curl_close($ch);

        return json_decode($response, true);
    }

    private function parseAIResponse($aiText) {
        // Extract JSON from AI response (remove markdown formatting)
        $jsonStart = strpos($aiText, '[');
        $jsonEnd = strrpos($aiText, ']');
        
        if ($jsonStart !== false && $jsonEnd !== false) {
            $jsonStr = substr($aiText, $jsonStart, $jsonEnd - $jsonStart + 1);
            $parsed = json_decode($jsonStr, true);
            
            if ($parsed && is_array($parsed)) {
                // Convert AI format to our database format - PURE AI DATA
                $recommendations = [];
                foreach ($parsed as $index => $item) {
                    $recommendations[] = [
                        'career_path_id' => null, // No predefined career paths
                        'career_title' => $item['career_title'] ?? 'AI-Generated Role',
                        'career_description' => $item['description'] ?? $item['reasoning'] ?? 'AI-generated career description',
                        'confidence_score' => $item['confidence_score'] ?? 0.75,
                        'reasoning' => $item['reasoning'] ?? 'AI analysis based on user skills',
                        'skill_gaps' => $item['skill_gaps'] ?? [],
                        'recommended_courses' => $item['courses'] ?? [],
                        'salary_range' => $item['salary_range'] ?? 'Competitive',
                        'industry' => $item['industry'] ?? 'Technology',
                        'experience_level' => $item['experience_level'] ?? 'Mid',
                        'market_demand' => $item['market_demand'] ?? 'High',
                        'growth_prospects' => $item['growth_prospects'] ?? 'Positive outlook'
                    ];
                }
                return $recommendations;
            }
        }
        
        // Try alternative JSON extraction methods
        $patterns = [
            '/\{[^{}]*"career_title"[^{}]*\}/s',
            '/\[[^\[\]]*"career_title"[^\[\]]*\]/s'
        ];
        
        foreach ($patterns as $pattern) {
            if (preg_match_all($pattern, $aiText, $matches)) {
                $recommendations = [];
                foreach ($matches[0] as $index => $match) {
                    $item = json_decode($match, true);
                    if ($item && isset($item['career_title'])) {
                        $recommendations[] = [
                            'career_path_id' => null,
                            'career_title' => $item['career_title'],
                            'career_description' => $item['description'] ?? $item['reasoning'] ?? 'AI-generated role',
                            'confidence_score' => $item['confidence_score'] ?? 0.70,
                            'reasoning' => $item['reasoning'] ?? 'Based on skill analysis',
                            'skill_gaps' => $item['skill_gaps'] ?? ['Professional Development'],
                            'recommended_courses' => $item['courses'] ?? [],
                            'salary_range' => $item['salary_range'] ?? 'Market Rate',
                            'industry' => $item['industry'] ?? 'Technology',
                            'experience_level' => 'Mid',
                            'market_demand' => 'Medium',
                            'growth_prospects' => 'Growing field'
                        ];
                    }
                }
                if (!empty($recommendations)) {
                    return $recommendations;
                }
            }
        }
        
        // If all parsing fails, return empty array - NO FALLBACK DATA
        error_log('AI Response Parsing Failed: ' . substr($aiText, 0, 500));
        return [];
    }

    /**
     * Generate AI-powered course recommendations for a job title
     * This calls AI to generate courses, not predefined mappings
     */
    public function generateAICourses($job_title) {
        $prompt = "Generate 4-6 highly relevant online courses for someone wanting to become a {$job_title}. 

REQUIREMENTS:
- Include real YouTube video courses and official documentation/website courses
- Provide actual URLs that exist (YouTube, official docs, major platforms)
- Include course duration estimates
- Focus on most essential skills first
- Mix of free and premium resources

Return in this JSON format:
[
  {
    \"title\": \"Course Name\",
    \"description\": \"Brief course description\",
    \"type\": \"YouTube\" or \"Website\",
    \"url\": \"https://actual-url.com\",
    \"duration\": \"X hours\",
    \"provider\": \"Channel/Platform name\"
  }
]

Job Title: {$job_title}";

        $url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-1.5-flash:generateContent?key=" . $this->api_key;
        
        $data = [
            'contents' => [
                [
                    'parts' => [
                        ['text' => $prompt]
                    ]
                ]
            ]
        ];

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 20);

        $response = curl_exec($ch);
        curl_close($ch);
        
        $result = json_decode($response, true);
        
        if (isset($result['candidates'][0]['content']['parts'][0]['text'])) {
            $aiText = $result['candidates'][0]['content']['parts'][0]['text'];
            return $this->parseCoursesFromAI($aiText);
        }
        
        return []; // Return empty if AI fails - no fallback
    }
    
    private function parseCoursesFromAI($aiText) {
        $jsonStart = strpos($aiText, '[');
        $jsonEnd = strrpos($aiText, ']');
        
        if ($jsonStart !== false && $jsonEnd !== false) {
            $jsonStr = substr($aiText, $jsonStart, $jsonEnd - $jsonStart + 1);
            $parsed = json_decode($jsonStr, true);
            
            if ($parsed && is_array($parsed)) {
                return $parsed;
            }
        }
        
        return [];
    }

    private function logAIGeneration($user_id, $type, $input_skills, $ai_response, $processing_time, $success, $error = null) {
        try {
            require_once __DIR__ . '/../config/database.php';
            $database = new Database();
            $conn = $database->connect();
            
            $query = "INSERT INTO ai_generation_logs 
                      (user_id, request_type, input_skills, ai_response, processing_time_ms, success, error_message) 
                      VALUES (?, ?, ?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($query);
            $stmt->execute([$user_id, $type, $input_skills, $ai_response, $processing_time, $success, $error]);
        } catch (Exception $e) {
            error_log('Failed to log AI generation: ' . $e->getMessage());
        }
    }
}
            
            // Full Stack Developer with comprehensive skills
            elseif ($hasJava && $hasPython && $hasHTML && $hasCSS) {
                $recommendations[] = [
                    'career_path_id' => 1,
                    'career_title' => 'Full Stack Developer',
                    'confidence_score' => 0.98,
                    'reasoning' => 'Exceptional match - Complete full-stack skills: Java & Python backend, HTML/CSS frontend, Flask, Bootstrap, MySQL/Oracle databases.',
                    'skill_gaps' => ['React.js', 'Spring Boot', 'Docker'],
                    'recommended_courses' => [
                        'React.js Complete - https://www.youtube.com/watch?v=w7ejDZ8SWv8',
                        'Spring Boot Tutorial - https://www.youtube.com/watch?v=vtPkZShrvXQ',
                        'Docker Complete Course - https://www.youtube.com/watch?v=fqMOX6JJhGo'
                    ]
                ];
                
                $recommendations[] = [
                    'career_path_id' => 2,
                    'career_title' => 'Python Full Stack Developer',
                    'confidence_score' => 0.96,
                    'reasoning' => 'Perfect fit - Python + Flask + HTML/CSS + Bootstrap + REST APIs make you ideal for Python web development.',
                    'skill_gaps' => ['Django', 'PostgreSQL', 'Redis'],
                    'recommended_courses' => [
                        'Django Complete Course - https://www.youtube.com/watch?v=F5mRW0jo-U4',
                        'PostgreSQL Tutorial - https://www.youtube.com/watch?v=qw--VYLpxG4',
                        'Redis Crash Course - https://www.youtube.com/watch?v=Hbt56gFj998'
                    ]
                ];
                
                $recommendations[] = [
                    'career_path_id' => 3,
                    'career_title' => 'Java Enterprise Developer',
                    'confidence_score' => 0.94,
                    'reasoning' => 'Excellent match - Java + OOP + MySQL/Oracle + SDLC knowledge perfect for enterprise development.',
                    'skill_gaps' => ['Spring Framework', 'Microservices', 'Hibernate'],
                    'recommended_courses' => [
                        'Spring Boot Complete - https://www.youtube.com/watch?v=vtPkZShrvXQ',
                        'Microservices Tutorial - https://www.youtube.com/watch?v=y8IQb4ofjDo',
                        'Hibernate Tutorial - https://www.youtube.com/watch?v=JR7-EdxDSf0'
                    ]
                ];
                
                $recommendations[] = [
                    'career_path_id' => 4,
                    'career_title' => 'Software Engineer',
                    'confidence_score' => 0.92,
                    'reasoning' => 'Strong match - Multi-language skills (Java, Python, C++, PHP) + Git + SDLC make you versatile.',
                    'skill_gaps' => ['System Design', 'Cloud Platforms', 'Testing'],
                    'recommended_courses' => [
                        'System Design Course - https://www.youtube.com/watch?v=UzLMhqg3_Wc',
                        'AWS Complete Course - https://www.youtube.com/watch?v=ulprqHHWlng',
                        'Unit Testing Tutorial - https://www.youtube.com/watch?v=3PjdxjWK0F0'
                    ]
                ];
                
                $recommendations[] = [
                    'career_path_id' => 5,
                    'career_title' => 'Backend Developer',
                    'confidence_score' => 0.90,
                    'reasoning' => 'Great fit - Java, Python, PHP backend + MySQL/Oracle + REST APIs perfect for backend roles.',
                    'skill_gaps' => ['API Gateway', 'Message Queues', 'Caching'],
                    'recommended_courses' => [
                        'REST API Design - https://www.youtube.com/watch?v=rtWH70_MMHM',
                        'RabbitMQ Tutorial - https://www.youtube.com/watch?v=7rkeORD4jSw',
                        'Redis Complete Guide - https://www.youtube.com/watch?v=Hbt56gFj998'
                    ]
                ];
                
                return $recommendations;
            } elseif ($hasPython) {
                $recommendations[] = [
                    'career_path_id' => 1,
                    'career_title' => 'Python Developer',
                    'confidence_score' => 0.90,
                    'reasoning' => 'Excellent fit - Your Python skills are perfect for backend development and AI/ML.',
                    'skill_gaps' => ['Django', 'Flask Advanced', 'Machine Learning'],
                    'recommended_courses' => ['Django Complete', 'Python ML', 'Data Science']
                ];
            } elseif ($hasJava) {
                $recommendations[] = [
                    'career_path_id' => 1,
                    'career_title' => 'Java Developer',
                    'confidence_score' => 0.88,
                    'reasoning' => 'Strong match - Your Java skills are ideal for enterprise application development.',
                    'skill_gaps' => ['Spring Framework', 'Microservices', 'Hibernate'],
                    'recommended_courses' => ['Spring Boot', 'Java Enterprise', 'Microservices']
                ];
            } elseif ($hasHTML && !$hasCSS) {
                // Only HTML - beginner level
                $recommendations[] = [
                    'career_path_id' => 1,
                    'career_title' => 'Junior Web Developer',
                    'confidence_score' => 0.45,
                    'reasoning' => 'Basic match - HTML is a good start for web development, but you need CSS, JavaScript and more skills to be job-ready.',
                    'skill_gaps' => ['CSS Fundamentals', 'JavaScript Basics', 'Responsive Design', 'Git/GitHub'],
                    'recommended_courses' => [
                        'CSS Complete Course - https://www.youtube.com/watch?v=yfoY53QXEnI',
                        'JavaScript Fundamentals - https://www.youtube.com/watch?v=PkZNo7MFNFg',
                        'Responsive Web Design - https://www.youtube.com/watch?v=srvUrASNdxk',
                        'Git & GitHub Tutorial - https://www.youtube.com/watch?v=RGOj5yH7evk',
                        'Bootstrap Framework - https://www.youtube.com/watch?v=4sosXZsdy-s',
                        'Web Development Roadmap - https://www.youtube.com/watch?v=ysEN5RaKOlA'
                    ]
                ];
            } elseif ($hasHTML && $hasCSS) {
                // HTML + CSS - better foundation
                $recommendations[] = [
                    'career_path_id' => 1,
                    'career_title' => 'Frontend Developer Trainee',
                    'confidence_score' => 0.65,
                    'reasoning' => 'Good foundation - HTML + CSS gives you basic frontend skills, but JavaScript and frameworks are essential for employment.',
                    'skill_gaps' => ['JavaScript', 'React.js', 'Version Control', 'Build Tools'],
                    'recommended_courses' => [
                        'JavaScript Complete - https://www.youtube.com/watch?v=PkZNo7MFNFg',
                        'React.js Tutorial - https://www.youtube.com/watch?v=w7ejDZ8SWv8',
                        'Git & GitHub - https://www.youtube.com/watch?v=RGOj5yH7evk',
                        'Webpack Basics - https://www.youtube.com/watch?v=MpGLUVbqoYQ',
                        'CSS Grid & Flexbox - https://www.youtube.com/watch?v=jV8B24rSN5o',
                        'Frontend Interview Prep - https://www.youtube.com/watch?v=h3bTwCqX4ns'
                    ]
                ];
            }
            
            // Add a third recommendation based on interests
            if (count($recommendations) < 3) {
                $interest = strtolower($technical_data['areas_of_interest'] ?? '');
                if (strpos($interest, 'web') !== false) {
                    $recommendations[] = [
                        'career_path_id' => 3,
                        'career_title' => 'Web Developer',
                        'confidence_score' => 0.80,
                        'reasoning' => 'Your interest in web development aligns with current market demand.',
                        'skill_gaps' => ['JavaScript', 'Database Design', 'Version Control'],
                        'recommended_courses' => ['JavaScript', 'MySQL', 'Git/GitHub']
                    ];
                }
            }
            
            if (!empty($recommendations)) {
                return $recommendations;
            }
        }
        
        // Fallback recommendations
        return [
            [
                'career_path_id' => 1,
                'career_title' => 'Software Developer',
                'confidence_score' => 0.75,
                'reasoning' => 'General software development role suitable for building technical skills.',
                'skill_gaps' => ['Programming Languages', 'Problem Solving', 'Software Design'],
                'recommended_courses' => ['Programming Basics', 'Data Structures', 'Software Engineering']
            ]
        ];
    }

    public function getYouTubeCourses($topic) {
        // Get real-time market courses with clickable links
        $searchTerm = urlencode($topic . ' course tutorial 2024');
        $url = "https://www.googleapis.com/youtube/v3/search?part=snippet&q={$searchTerm}&type=video&maxResults=5&order=relevance&key=" . $this->api_key;
        
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $response = curl_exec($ch);
        curl_close($ch);
        
        $data = json_decode($response, true);
        $courses = [];
        
        if (isset($data['items'])) {
            foreach ($data['items'] as $item) {
                $videoId = $item['id']['videoId'];
                $title = $item['snippet']['title'];
                $channel = $item['snippet']['channelTitle'];
                $courses[] = [
                    'title' => $title,
                    'url' => "https://www.youtube.com/watch?v={$videoId}",
                    'channel' => $channel,
                    'clickable' => true
                ];
            }
        }
        
        // Fallback to curated courses if API fails
        if (empty($courses)) {
            $courses = $this->getCuratedCourses($topic);
        }
        
        return $courses;
    }
    
    public function generateCoursesFromAI($prompt, $job_title) {
        // Call Gemini API for course generation
        $url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-1.5-flash:generateContent?key=" . $this->api_key;
        
        $data = [
            'contents' => [
                [
                    'parts' => [
                        ['text' => $prompt]
                    ]
                ]
            ]
        ];

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

        $response = curl_exec($ch);
        curl_close($ch);
        
        $result = json_decode($response, true);
        
        if (isset($result['candidates'][0]['content']['parts'][0]['text'])) {
            $aiText = $result['candidates'][0]['content']['parts'][0]['text'];
            $courses = $this->parseCoursesFromAI($aiText, $job_title);
            if (!empty($courses)) {
                return $courses;
            }
        }
        
        // Fallback to curated courses
        return $this->getFallbackCourses($job_title);
    }
    
    private function parseCoursesFromAI($aiText, $job_title) {
        // Extract JSON from AI response
        $jsonStart = strpos($aiText, '[');
        $jsonEnd = strrpos($aiText, ']');
        
        if ($jsonStart !== false && $jsonEnd !== false) {
            $jsonStr = substr($aiText, $jsonStart, $jsonEnd - $jsonStart + 1);
            $parsed = json_decode($jsonStr, true);
            
            if ($parsed && is_array($parsed)) {
                return $parsed;
            }
        }
        
        // Fallback parsing
        return $this->getFallbackCourses($job_title);
    }
    
    private function getFallbackCourses($job_title) {
        $job_lower = strtolower($job_title);
        
        if (stripos($job_lower, 'mern') !== false) {
            return [
                ['title' => 'MERN Stack Complete Course', 'description' => 'Full stack development with MongoDB, Express, React, Node.js', 'type' => 'YouTube', 'url' => 'https://www.youtube.com/watch?v=ngc9gnGgUdA', 'duration' => '6 hours'],
                ['title' => 'React.js Complete Guide', 'description' => 'Modern React development', 'type' => 'YouTube', 'url' => 'https://www.youtube.com/watch?v=bMknfKXIFA8', 'duration' => '12 hours'],
                ['title' => 'Node.js Tutorial', 'description' => 'Server-side JavaScript', 'type' => 'YouTube', 'url' => 'https://www.youtube.com/watch?v=TlB_eWDSMt4', 'duration' => '8 hours'],
                ['title' => 'MongoDB Documentation', 'description' => 'NoSQL database fundamentals', 'type' => 'Website', 'url' => 'https://docs.mongodb.com/manual/tutorial/', 'duration' => '1 week']
            ];
        }
        
        // Default courses
        return [
            ['title' => 'Programming Fundamentals', 'description' => 'Basic programming concepts', 'type' => 'Website', 'url' => 'https://www.codecademy.com/learn', 'duration' => '2 weeks'],
            ['title' => 'Web Development Basics', 'description' => 'Introduction to web development', 'type' => 'YouTube', 'url' => 'https://www.youtube.com/watch?v=UB1O30fR-EE', 'duration' => '4 hours']
        ];
    }
    
    private function getCuratedCourses($topic) {
        $courseMap = [
            'Flutter Mobile App Developer' => [
                ['title' => 'Flutter Complete Course 2024', 'url' => 'https://www.youtube.com/watch?v=VPvVD8t02U8', 'channel' => 'Code with Andrea'],
                ['title' => 'Flutter Crash Course', 'url' => 'https://www.youtube.com/watch?v=x0uinJvhNxI', 'channel' => 'Traversy Media'],
                ['title' => 'Flutter Firebase Course', 'url' => 'https://www.youtube.com/watch?v=sfA3NWDBPZ4', 'channel' => 'Firebase']
            ],
            'Cross-Platform Mobile Developer' => [
                ['title' => 'React Native Complete Guide', 'url' => 'https://www.youtube.com/watch?v=0-S5a0eXPoc', 'channel' => 'Programming with Mosh'],
                ['title' => 'Flutter vs React Native', 'url' => 'https://www.youtube.com/watch?v=PKRXbLdWXZY', 'channel' => 'Fireship'],
                ['title' => 'Xamarin Tutorial', 'url' => 'https://www.youtube.com/watch?v=cvBq3t7x4Cc', 'channel' => 'Microsoft Developer']
            ],
            'Mobile UI/UX Developer' => [
                ['title' => 'Figma Complete Course', 'url' => 'https://www.youtube.com/watch?v=FTlczfEyHnk', 'channel' => 'DesignCourse'],
                ['title' => 'Mobile App Design', 'url' => 'https://www.youtube.com/watch?v=RFv53AxxQAo', 'channel' => 'AJ&Smart'],
                ['title' => 'Flutter UI Design', 'url' => 'https://www.youtube.com/watch?v=VFLVNCNHbr4', 'channel' => 'Flutter']
            ]
        ];
        
        return $courseMap[$topic] ?? [
            ['title' => 'Learn ' . $topic, 'url' => 'https://www.youtube.com/results?search_query=' . urlencode($topic), 'channel' => 'YouTube Search']
        ];
    }
}
?>