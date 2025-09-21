<?php
session_start();
require_once '../config/database.php';
require_once '../models/AIRecommendation.php';

echo "<!DOCTYPE html><html><head><title>Career Assessment Form</title></head><body>";
echo "<h2>🎯 Test Assessment Submission</h2>";

if ($_POST) {
    echo "<h3>Processing Your Assessment...</h3>";
    
    // Simulate user data
    $user_data = [
        'id' => 999,
        'name' => 'Test User',
        'email' => 'test@example.com'
    ];
    
    // Get assessment data
    $assessment_data = [
        'technical_skills' => $_POST['technical_skills'] ?? '',
        'strengths' => $_POST['strengths'] ?? '',
        'interests' => $_POST['interests'] ?? '',
        'goals' => $_POST['goals'] ?? '',
        'experience' => $_POST['experience'] ?? 'Beginner',
        'preferred_work' => $_POST['preferred_work'] ?? 'Remote',
        'industry_preference' => $_POST['industry_preference'] ?? 'Technology'
    ];
    
    echo "<div style='background: #f0f0f0; padding: 15px; margin: 10px 0;'>";
    echo "<strong>Your Input:</strong><br>";
    echo "Skills: " . htmlspecialchars($assessment_data['technical_skills']) . "<br>";
    echo "Experience: " . htmlspecialchars($assessment_data['experience']) . "<br>";
    echo "Interests: " . htmlspecialchars($assessment_data['interests']) . "<br>";
    echo "</div>";
    
    echo "<h3>🤖 Generating AI Recommendations...</h3>";
    
    try {
        $aiRecommendation = new AIRecommendation();
        
        // Generate AI recommendations directly using the assessment data
        $success = $aiRecommendation->generateRecommendations($user_data['id']);
        
        if ($success) {
            echo "<p style='color: green;'>✅ AI recommendations generated successfully!</p>";
            
            // Get the saved recommendations
            $recommendations = $aiRecommendation->getUserRecommendations($user_data['id']);
            
            if (empty($recommendations)) {
                echo "<div style='color: red; background: #ffe6e6; padding: 15px; border: 1px solid #ff6666;'>";
                echo "<strong>❌ NO RECOMMENDATIONS FOUND</strong><br>";
                echo "Recommendations were generated but not found in database.";
                echo "</div>";
            } else {
                echo "<div style='color: green; background: #e6ffe6; padding: 15px; border: 1px solid #66ff66;'>";
                echo "<strong>✅ SUCCESS: " . count($recommendations) . " recommendations found!</strong>";
                echo "</div>";
                
                foreach ($recommendations as $index => $rec) {
                    echo "<div style='border: 2px solid #ddd; padding: 20px; margin: 15px 0; background: white;'>";
                    echo "<h4 style='color: #333; margin-top: 0;'>🎯 Career Option " . ($index + 1) . "</h4>";
                    
                    echo "<table style='width: 100%; border-collapse: collapse;'>";
                    echo "<tr><td style='padding: 8px; border: 1px solid #ddd; background: #f8f8f8; font-weight: bold;'>Job Title</td>";
                    echo "<td style='padding: 8px; border: 1px solid #ddd;'>" . htmlspecialchars($rec['career_title'] ?? 'N/A') . "</td></tr>";
                    
                    echo "<tr><td style='padding: 8px; border: 1px solid #ddd; background: #f8f8f8; font-weight: bold;'>Description</td>";
                    echo "<td style='padding: 8px; border: 1px solid #ddd;'>" . htmlspecialchars($rec['career_description'] ?? 'N/A') . "</td></tr>";
                    
                    echo "<tr><td style='padding: 8px; border: 1px solid #ddd; background: #f8f8f8; font-weight: bold;'>Confidence Score</td>";
                    echo "<td style='padding: 8px; border: 1px solid #ddd;'>" . ($rec['confidence_score'] ?? 'N/A') . "</td></tr>";
                    
                    echo "<tr><td style='padding: 8px; border: 1px solid #ddd; background: #f8f8f8; font-weight: bold;'>Experience Level</td>";
                    echo "<td style='padding: 8px; border: 1px solid #ddd;'>" . htmlspecialchars($rec['experience_level'] ?? 'N/A') . "</td></tr>";
                    
                    echo "<tr><td style='padding: 8px; border: 1px solid #ddd; background: #f8f8f8; font-weight: bold;'>Industry</td>";
                    echo "<td style='padding: 8px; border: 1px solid #ddd;'>" . htmlspecialchars($rec['industry'] ?? 'N/A') . "</td></tr>";
                    
                    echo "<tr><td style='padding: 8px; border: 1px solid #ddd; background: #f8f8f8; font-weight: bold;'>Salary Range</td>";
                    echo "<td style='padding: 8px; border: 1px solid #ddd;'>" . htmlspecialchars($rec['salary_range'] ?? 'N/A') . "</td></tr>";
                    echo "</table>";
                    
                    $skill_gaps = json_decode($rec['skill_gaps'] ?? '[]', true);
                    if (!empty($skill_gaps)) {
                        echo "<h5>📈 Skills to Develop:</h5><ul>";
                        foreach ($skill_gaps as $skill) {
                            echo "<li>" . htmlspecialchars($skill) . "</li>";
                        }
                        echo "</ul>";
                    }
                    
                    $courses = json_decode($rec['recommended_courses'] ?? '[]', true);
                    if (!empty($courses)) {
                        echo "<h5>📚 Recommended Learning Resources:</h5>";
                        foreach ($courses as $course) {
                            echo "<div style='background: #f9f9f9; padding: 10px; margin: 5px 0; border-left: 4px solid #007cba;'>";
                            echo "<strong>" . htmlspecialchars($course['title'] ?? 'Unknown Course') . "</strong><br>";
                            if (!empty($course['url'])) {
                                echo "<a href='" . htmlspecialchars($course['url']) . "' target='_blank' style='color: #007cba;'>🔗 " . htmlspecialchars($course['url']) . "</a><br>";
                            }
                            echo "<small>";
                            echo "⏰ " . htmlspecialchars($course['duration'] ?? 'Unknown duration') . " | ";
                            echo "🏷️ " . htmlspecialchars($course['type'] ?? 'Unknown type') . " | ";
                            echo "👨‍💼 " . htmlspecialchars($course['provider'] ?? 'Unknown provider');
                            echo "</small>";
                            echo "</div>";
                        }
                    }
                    
                    echo "</div>";
                }
            }
        } else {
            echo "<div style='color: red; background: #ffe6e6; padding: 15px; border: 1px solid #ff6666;'>";
            echo "<strong>❌ AI RECOMMENDATION GENERATION FAILED</strong><br>";
            echo "The AI service may be unavailable or there may be a configuration issue.";
            echo "</div>";
        }
        
                echo "<div style='border: 2px solid #ddd; padding: 20px; margin: 15px 0; background: white;'>";
                echo "<h4 style='color: #333; margin-top: 0;'>🎯 Career Option " . ($index + 1) . "</h4>";
                
                echo "<table style='width: 100%; border-collapse: collapse;'>";
                echo "<tr><td style='padding: 8px; border: 1px solid #ddd; background: #f8f8f8; font-weight: bold;'>Job Title</td>";
                echo "<td style='padding: 8px; border: 1px solid #ddd;'>" . htmlspecialchars($rec['career_title'] ?? 'N/A') . "</td></tr>";
                
                echo "<tr><td style='padding: 8px; border: 1px solid #ddd; background: #f8f8f8; font-weight: bold;'>Description</td>";
                echo "<td style='padding: 8px; border: 1px solid #ddd;'>" . htmlspecialchars($rec['career_description'] ?? 'N/A') . "</td></tr>";
                
                echo "<tr><td style='padding: 8px; border: 1px solid #ddd; background: #f8f8f8; font-weight: bold;'>Confidence Score</td>";
                echo "<td style='padding: 8px; border: 1px solid #ddd;'>" . ($rec['confidence_score'] ?? 'N/A') . "</td></tr>";
                
                echo "<tr><td style='padding: 8px; border: 1px solid #ddd; background: #f8f8f8; font-weight: bold;'>Experience Level</td>";
                echo "<td style='padding: 8px; border: 1px solid #ddd;'>" . htmlspecialchars($rec['experience_level'] ?? 'N/A') . "</td></tr>";
                
                echo "<tr><td style='padding: 8px; border: 1px solid #ddd; background: #f8f8f8; font-weight: bold;'>Industry</td>";
                echo "<td style='padding: 8px; border: 1px solid #ddd;'>" . htmlspecialchars($rec['industry'] ?? 'N/A') . "</td></tr>";
                
                echo "<tr><td style='padding: 8px; border: 1px solid #ddd; background: #f8f8f8; font-weight: bold;'>Salary Range</td>";
                echo "<td style='padding: 8px; border: 1px solid #ddd;'>" . htmlspecialchars($rec['salary_range'] ?? 'N/A') . "</td></tr>";
                echo "</table>";
                
                if (!empty($rec['skill_gaps'])) {
                    echo "<h5>📈 Skills to Develop:</h5><ul>";
                    foreach ($rec['skill_gaps'] as $skill) {
                        echo "<li>" . htmlspecialchars($skill) . "</li>";
                    }
                    echo "</ul>";
                }
                
                if (!empty($rec['recommended_courses'])) {
                    echo "<h5>📚 Recommended Learning Resources:</h5>";
                    foreach ($rec['recommended_courses'] as $course) {
                        echo "<div style='background: #f9f9f9; padding: 10px; margin: 5px 0; border-left: 4px solid #007cba;'>";
                        echo "<strong>" . htmlspecialchars($course['title'] ?? 'Unknown Course') . "</strong><br>";
                        if (!empty($course['url'])) {
                            echo "<a href='" . htmlspecialchars($course['url']) . "' target='_blank' style='color: #007cba;'>🔗 " . htmlspecialchars($course['url']) . "</a><br>";
                        }
                        echo "<small>";
                        echo "⏰ " . htmlspecialchars($course['duration'] ?? 'Unknown duration') . " | ";
                        echo "🏷️ " . htmlspecialchars($course['type'] ?? 'Unknown type') . " | ";
                        echo "👨‍💼 " . htmlspecialchars($course['provider'] ?? 'Unknown provider');
                        echo "</small>";
                        echo "</div>";
                    }
                }
                
                echo "</div>";
            }
        }
        
    } catch (Exception $e) {
        echo "<div style='color: red; background: #ffe6e6; padding: 15px; border: 1px solid #ff6666;'>";
        echo "<strong>❌ EXCEPTION OCCURRED:</strong><br>";
        echo htmlspecialchars($e->getMessage());
        echo "</div>";
    }
    
} else {
    // Show the form
    echo "<p>Fill out this assessment to test the AI recommendation system:</p>";
    
    echo "<form method='POST' style='max-width: 600px;'>";
    
    echo "<div style='margin: 15px 0;'>";
    echo "<label style='display: block; font-weight: bold; margin-bottom: 5px;'>Technical Skills:</label>";
    echo "<input type='text' name='technical_skills' placeholder='e.g., Python, JavaScript, React, SQL' style='width: 100%; padding: 8px; border: 1px solid #ddd;' required>";
    echo "</div>";
    
    echo "<div style='margin: 15px 0;'>";
    echo "<label style='display: block; font-weight: bold; margin-bottom: 5px;'>Experience Level:</label>";
    echo "<select name='experience' style='width: 100%; padding: 8px; border: 1px solid #ddd;'>";
    echo "<option value='Beginner'>Beginner</option>";
    echo "<option value='Intermediate'>Intermediate</option>";
    echo "<option value='Advanced'>Advanced</option>";
    echo "</select>";
    echo "</div>";
    
    echo "<div style='margin: 15px 0;'>";
    echo "<label style='display: block; font-weight: bold; margin-bottom: 5px;'>Professional Interests:</label>";
    echo "<input type='text' name='interests' placeholder='e.g., Web development, data analysis, mobile apps' style='width: 100%; padding: 8px; border: 1px solid #ddd;' required>";
    echo "</div>";
    
    echo "<div style='margin: 15px 0;'>";
    echo "<label style='display: block; font-weight: bold; margin-bottom: 5px;'>Career Goals:</label>";
    echo "<input type='text' name='goals' placeholder='e.g., Build full-stack applications, work in fintech' style='width: 100%; padding: 8px; border: 1px solid #ddd;' required>";
    echo "</div>";
    
    echo "<div style='margin: 15px 0;'>";
    echo "<label style='display: block; font-weight: bold; margin-bottom: 5px;'>Key Strengths:</label>";
    echo "<input type='text' name='strengths' placeholder='e.g., Problem solving, quick learner, team player' style='width: 100%; padding: 8px; border: 1px solid #ddd;' required>";
    echo "</div>";
    
    echo "<button type='submit' style='background: #007cba; color: white; padding: 12px 25px; border: none; border-radius: 4px; font-size: 16px; cursor: pointer;'>🚀 Generate AI Career Recommendations</button>";
    
    echo "</form>";
}

echo "</body></html>";
?>