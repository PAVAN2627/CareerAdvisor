<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Skills Assessment - Career Advisor</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body { background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%); }
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            backdrop-filter: blur(10px);
            background: rgba(255,255,255,0.95);
        }
        .card-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 15px 15px 0 0 !important;
        }
        .skill-category h6 {
            padding: 8px 15px;
            border-radius: 20px;
            background: rgba(102, 126, 234, 0.1);
            display: inline-block;
            margin-bottom: 15px;
        }
        .skill-item {
            background: rgba(255,255,255,0.8);
            padding: 10px;
            border-radius: 10px;
            border: 1px solid rgba(102, 126, 234, 0.2);
        }
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 25px;
            padding: 12px 30px;
        }
        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }
    </style>
</head>
<body>
    <?php include '../includes/navbar.php'; ?>

    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header text-center">
                        <h4 class="mb-0"><i class="fas fa-clipboard-check me-2"></i>Skills & Aptitude Assessment</h4>
                        <p class="mb-0 mt-2 opacity-75">Help us understand your skills and career goals</p>
                    </div>
                    <div class="card-body">
                        <form action="../controllers/AssessmentController.php?action=submit" method="POST">
                            <div class="mb-4">
                                <h5>Personal Information</h5>
                                <div class="row">
                                    <div class="col-md-6">
                                        <label class="form-label">Age</label>
                                        <input type="number" class="form-control" name="age" min="16" max="65" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Highest Education Qualification</label>
                                        <select class="form-control" name="education_level" required>
                                            <option value="">Select Qualification</option>
                                            <option value="12th">12th Standard</option>
                                            <option value="diploma">Diploma</option>
                                            <option value="bachelor">Bachelor's Degree</option>
                                            <option value="master">Master's Degree</option>
                                            <option value="phd">PhD</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-4">
                                <h5>Work Experience</h5>
                                <div class="row">
                                    <div class="col-md-6">
                                        <label class="form-label">Years of Experience</label>
                                        <select class="form-control" name="experience_years" required>
                                            <option value="0">Fresher (0 years)</option>
                                            <option value="1">1-2 years</option>
                                            <option value="3">3-5 years</option>
                                            <option value="6">6-10 years</option>
                                            <option value="10">10+ years</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Previous/Current Roles</label>
                                        <input type="text" class="form-control" name="previous_roles" placeholder="e.g., Software Developer, Analyst">
                                    </div>
                                </div>
                            </div>

                            <div class="mb-4">
                                <h5>Technical Skills</h5>
                                <p class="text-muted">Select your technical skills and rate your proficiency level:</p>
                                
                                <!-- Programming Languages -->
                                <div class="skill-category mb-3">
                                    <h6 class="text-primary">Programming Languages</h6>
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="skill-item mb-2">
                                                <input type="checkbox" name="skills[]" value="Python" id="skill_python" class="skill-checkbox">
                                                <label for="skill_python" class="form-label">Python</label>
                                                <select class="form-control skill-level" name="skill_level_Python" disabled>
                                                    <option value="1">Beginner</option>
                                                    <option value="2">Intermediate</option>
                                                    <option value="3">Advanced</option>
                                                    <option value="4">Expert</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="skill-item mb-2">
                                                <input type="checkbox" name="skills[]" value="Java" id="skill_java" class="skill-checkbox">
                                                <label for="skill_java" class="form-label">Java</label>
                                                <select class="form-control skill-level" name="skill_level_Java" disabled>
                                                    <option value="1">Beginner</option>
                                                    <option value="2">Intermediate</option>
                                                    <option value="3">Advanced</option>
                                                    <option value="4">Expert</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="skill-item mb-2">
                                                <input type="checkbox" name="skills[]" value="JavaScript" id="skill_javascript" class="skill-checkbox">
                                                <label for="skill_javascript" class="form-label">JavaScript</label>
                                                <select class="form-control skill-level" name="skill_level_JavaScript" disabled>
                                                    <option value="1">Beginner</option>
                                                    <option value="2">Intermediate</option>
                                                    <option value="3">Advanced</option>
                                                    <option value="4">Expert</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="skill-item mb-2">
                                                <input type="checkbox" name="skills[]" value="C++" id="skill_cpp" class="skill-checkbox">
                                                <label for="skill_cpp" class="form-label">C++</label>
                                                <select class="form-control skill-level" name="skill_level_C++" disabled>
                                                    <option value="1">Beginner</option>
                                                    <option value="2">Intermediate</option>
                                                    <option value="3">Advanced</option>
                                                    <option value="4">Expert</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="skill-item mb-2">
                                                <input type="checkbox" name="skills[]" value="PHP" id="skill_php" class="skill-checkbox">
                                                <label for="skill_php" class="form-label">PHP</label>
                                                <select class="form-control skill-level" name="skill_level_PHP" disabled>
                                                    <option value="1">Beginner</option>
                                                    <option value="2">Intermediate</option>
                                                    <option value="3">Advanced</option>
                                                    <option value="4">Expert</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="skill-item mb-2">
                                                <input type="checkbox" name="skills[]" value="Dart" id="skill_dart" class="skill-checkbox">
                                                <label for="skill_dart" class="form-label">Dart</label>
                                                <select class="form-control skill-level" name="skill_level_Dart" disabled>
                                                    <option value="1">Beginner</option>
                                                    <option value="2">Intermediate</option>
                                                    <option value="3">Advanced</option>
                                                    <option value="4">Expert</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Web Technologies -->
                                <div class="skill-category mb-3">
                                    <h6 class="text-success">Web Technologies</h6>
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="skill-item mb-2">
                                                <input type="checkbox" name="skills[]" value="HTML" id="skill_html" class="skill-checkbox">
                                                <label for="skill_html" class="form-label">HTML</label>
                                                <select class="form-control skill-level" name="skill_level_HTML" disabled>
                                                    <option value="1">Beginner</option>
                                                    <option value="2">Intermediate</option>
                                                    <option value="3">Advanced</option>
                                                    <option value="4">Expert</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="skill-item mb-2">
                                                <input type="checkbox" name="skills[]" value="CSS" id="skill_css" class="skill-checkbox">
                                                <label for="skill_css" class="form-label">CSS</label>
                                                <select class="form-control skill-level" name="skill_level_CSS" disabled>
                                                    <option value="1">Beginner</option>
                                                    <option value="2">Intermediate</option>
                                                    <option value="3">Advanced</option>
                                                    <option value="4">Expert</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="skill-item mb-2">
                                                <input type="checkbox" name="skills[]" value="React" id="skill_react" class="skill-checkbox">
                                                <label for="skill_react" class="form-label">React.js</label>
                                                <select class="form-control skill-level" name="skill_level_React" disabled>
                                                    <option value="1">Beginner</option>
                                                    <option value="2">Intermediate</option>
                                                    <option value="3">Advanced</option>
                                                    <option value="4">Expert</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="skill-item mb-2">
                                                <input type="checkbox" name="skills[]" value="Angular" id="skill_angular" class="skill-checkbox">
                                                <label for="skill_angular" class="form-label">Angular</label>
                                                <select class="form-control skill-level" name="skill_level_Angular" disabled>
                                                    <option value="1">Beginner</option>
                                                    <option value="2">Intermediate</option>
                                                    <option value="3">Advanced</option>
                                                    <option value="4">Expert</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="skill-item mb-2">
                                                <input type="checkbox" name="skills[]" value="Vue" id="skill_vue" class="skill-checkbox">
                                                <label for="skill_vue" class="form-label">Vue.js</label>
                                                <select class="form-control skill-level" name="skill_level_Vue" disabled>
                                                    <option value="1">Beginner</option>
                                                    <option value="2">Intermediate</option>
                                                    <option value="3">Advanced</option>
                                                    <option value="4">Expert</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="skill-item mb-2">
                                                <input type="checkbox" name="skills[]" value="Bootstrap" id="skill_bootstrap" class="skill-checkbox">
                                                <label for="skill_bootstrap" class="form-label">Bootstrap</label>
                                                <select class="form-control skill-level" name="skill_level_Bootstrap" disabled>
                                                    <option value="1">Beginner</option>
                                                    <option value="2">Intermediate</option>
                                                    <option value="3">Advanced</option>
                                                    <option value="4">Expert</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Backend & Frameworks -->
                                <div class="skill-category mb-3">
                                    <h6 class="text-warning">Backend & Frameworks</h6>
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="skill-item mb-2">
                                                <input type="checkbox" name="skills[]" value="Django" id="skill_django" class="skill-checkbox">
                                                <label for="skill_django" class="form-label">Django</label>
                                                <select class="form-control skill-level" name="skill_level_Django" disabled>
                                                    <option value="1">Beginner</option>
                                                    <option value="2">Intermediate</option>
                                                    <option value="3">Advanced</option>
                                                    <option value="4">Expert</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="skill-item mb-2">
                                                <input type="checkbox" name="skills[]" value="Flask" id="skill_flask" class="skill-checkbox">
                                                <label for="skill_flask" class="form-label">Flask</label>
                                                <select class="form-control skill-level" name="skill_level_Flask" disabled>
                                                    <option value="1">Beginner</option>
                                                    <option value="2">Intermediate</option>
                                                    <option value="3">Advanced</option>
                                                    <option value="4">Expert</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="skill-item mb-2">
                                                <input type="checkbox" name="skills[]" value="Node.js" id="skill_nodejs" class="skill-checkbox">
                                                <label for="skill_nodejs" class="form-label">Node.js</label>
                                                <select class="form-control skill-level" name="skill_level_Node.js" disabled>
                                                    <option value="1">Beginner</option>
                                                    <option value="2">Intermediate</option>
                                                    <option value="3">Advanced</option>
                                                    <option value="4">Expert</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="skill-item mb-2">
                                                <input type="checkbox" name="skills[]" value="Spring Boot" id="skill_spring" class="skill-checkbox">
                                                <label for="skill_spring" class="form-label">Spring Boot</label>
                                                <select class="form-control skill-level" name="skill_level_Spring Boot" disabled>
                                                    <option value="1">Beginner</option>
                                                    <option value="2">Intermediate</option>
                                                    <option value="3">Advanced</option>
                                                    <option value="4">Expert</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="skill-item mb-2">
                                                <input type="checkbox" name="skills[]" value="Express.js" id="skill_express" class="skill-checkbox">
                                                <label for="skill_express" class="form-label">Express.js</label>
                                                <select class="form-control skill-level" name="skill_level_Express.js" disabled>
                                                    <option value="1">Beginner</option>
                                                    <option value="2">Intermediate</option>
                                                    <option value="3">Advanced</option>
                                                    <option value="4">Expert</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="skill-item mb-2">
                                                <input type="checkbox" name="skills[]" value="Flutter" id="skill_flutter" class="skill-checkbox">
                                                <label for="skill_flutter" class="form-label">Flutter</label>
                                                <select class="form-control skill-level" name="skill_level_Flutter" disabled>
                                                    <option value="1">Beginner</option>
                                                    <option value="2">Intermediate</option>
                                                    <option value="3">Advanced</option>
                                                    <option value="4">Expert</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Database Technologies -->
                                <div class="skill-category mb-3">
                                    <h6 class="text-info">Database Technologies</h6>
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="skill-item mb-2">
                                                <input type="checkbox" name="skills[]" value="MySQL" id="skill_mysql" class="skill-checkbox">
                                                <label for="skill_mysql" class="form-label">MySQL</label>
                                                <select class="form-control skill-level" name="skill_level_MySQL" disabled>
                                                    <option value="1">Beginner</option>
                                                    <option value="2">Intermediate</option>
                                                    <option value="3">Advanced</option>
                                                    <option value="4">Expert</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="skill-item mb-2">
                                                <input type="checkbox" name="skills[]" value="PostgreSQL" id="skill_postgres" class="skill-checkbox">
                                                <label for="skill_postgres" class="form-label">PostgreSQL</label>
                                                <select class="form-control skill-level" name="skill_level_PostgreSQL" disabled>
                                                    <option value="1">Beginner</option>
                                                    <option value="2">Intermediate</option>
                                                    <option value="3">Advanced</option>
                                                    <option value="4">Expert</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="skill-item mb-2">
                                                <input type="checkbox" name="skills[]" value="MongoDB" id="skill_mongodb" class="skill-checkbox">
                                                <label for="skill_mongodb" class="form-label">MongoDB</label>
                                                <select class="form-control skill-level" name="skill_level_MongoDB" disabled>
                                                    <option value="1">Beginner</option>
                                                    <option value="2">Intermediate</option>
                                                    <option value="3">Advanced</option>
                                                    <option value="4">Expert</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="skill-item mb-2">
                                                <input type="checkbox" name="skills[]" value="Oracle" id="skill_oracle" class="skill-checkbox">
                                                <label for="skill_oracle" class="form-label">Oracle</label>
                                                <select class="form-control skill-level" name="skill_level_Oracle" disabled>
                                                    <option value="1">Beginner</option>
                                                    <option value="2">Intermediate</option>
                                                    <option value="3">Advanced</option>
                                                    <option value="4">Expert</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Cloud & DevOps -->
                                <div class="skill-category mb-3">
                                    <h6 class="text-danger">Cloud & DevOps</h6>
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="skill-item mb-2">
                                                <input type="checkbox" name="skills[]" value="AWS" id="skill_aws" class="skill-checkbox">
                                                <label for="skill_aws" class="form-label">AWS</label>
                                                <select class="form-control skill-level" name="skill_level_AWS" disabled>
                                                    <option value="1">Beginner</option>
                                                    <option value="2">Intermediate</option>
                                                    <option value="3">Advanced</option>
                                                    <option value="4">Expert</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="skill-item mb-2">
                                                <input type="checkbox" name="skills[]" value="Docker" id="skill_docker" class="skill-checkbox">
                                                <label for="skill_docker" class="form-label">Docker</label>
                                                <select class="form-control skill-level" name="skill_level_Docker" disabled>
                                                    <option value="1">Beginner</option>
                                                    <option value="2">Intermediate</option>
                                                    <option value="3">Advanced</option>
                                                    <option value="4">Expert</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="skill-item mb-2">
                                                <input type="checkbox" name="skills[]" value="Git" id="skill_git" class="skill-checkbox">
                                                <label for="skill_git" class="form-label">Git</label>
                                                <select class="form-control skill-level" name="skill_level_Git" disabled>
                                                    <option value="1">Beginner</option>
                                                    <option value="2">Intermediate</option>
                                                    <option value="3">Advanced</option>
                                                    <option value="4">Expert</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Additional Skills -->
                                <div class="mb-3">
                                    <label class="form-label">Additional Skills (not listed above)</label>
                                    <textarea class="form-control" name="additional_technical_skills" rows="2" placeholder="List any other technical skills you have"></textarea>
                                </div>
                                
                                <!-- Hidden field to store combined skills -->
                                <input type="hidden" name="technical_skills" id="combined_skills">
                            </div>



                            <div class="mb-4">
                                <h5>Areas of Interest</h5>
                                <textarea class="form-control" name="areas_of_interest" rows="2" placeholder="e.g., Data Science, Web Development, AI/ML, Finance, Marketing" required></textarea>
                            </div>

                            <div class="mb-4">
                                <h5>Career Preferences</h5>
                                <div class="row">
                                    <div class="col-md-6">
                                        <label class="form-label">Preferred Job Role/Industry</label>
                                        <input type="text" class="form-control" name="preferred_role" placeholder="e.g., Software Engineer, Data Analyst" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Preferred Location</label>
                                        <select class="form-control" name="preferred_location" required>
                                            <option value="">Select Location</option>
                                            <option value="bangalore">Bangalore</option>
                                            <option value="mumbai">Mumbai</option>
                                            <option value="delhi">Delhi/NCR</option>
                                            <option value="hyderabad">Hyderabad</option>
                                            <option value="pune">Pune</option>
                                            <option value="chennai">Chennai</option>
                                            <option value="remote">Remote</option>
                                            <option value="flexible">Flexible</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-4">
                                <h5>Salary & Goals</h5>
                                <div class="row">
                                    <div class="col-md-4">
                                        <label class="form-label">Expected Salary Range (LPA)</label>
                                        <select class="form-control" name="salary_range" required>
                                            <option value="">Select Range</option>
                                            <option value="3-5">3-5 LPA</option>
                                            <option value="5-8">5-8 LPA</option>
                                            <option value="8-12">8-12 LPA</option>
                                            <option value="12-18">12-18 LPA</option>
                                            <option value="18+">18+ LPA</option>
                                        </select>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">Short-Term Goal (1-2 years)</label>
                                        <input type="text" class="form-control" name="short_term_goal" placeholder="e.g., Get promoted to Senior Developer" required>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">Long-Term Goal (5+ years)</label>
                                        <input type="text" class="form-control" name="long_term_goal" placeholder="e.g., Become Tech Lead" required>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-4">
                                <h5>Work Style Preferences</h5>
                                <div class="row">
                                    <div class="col-md-6">
                                        <label class="form-label">Work Style</label>
                                        <div>
                                            <input type="radio" name="work_style" value="team" id="ws1" required> <label for="ws1">Team Collaboration</label><br>
                                            <input type="radio" name="work_style" value="independent" id="ws2"> <label for="ws2">Independent Work</label><br>
                                            <input type="radio" name="work_style" value="mixed" id="ws3"> <label for="ws3">Both</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Work Mode</label>
                                        <div>
                                            <input type="radio" name="work_mode" value="office" id="wm1" required> <label for="wm1">Office</label><br>
                                            <input type="radio" name="work_mode" value="remote" id="wm2"> <label for="wm2">Remote</label><br>
                                            <input type="radio" name="work_mode" value="hybrid" id="wm3"> <label for="wm3">Hybrid</label>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-4">
                                <h5>Learning & Additional Info</h5>
                                <div class="row">
                                    <div class="col-md-6">
                                        <label class="form-label">Willingness to Learn New Skills</label>
                                        <select class="form-control" name="learning_willingness" required>
                                            <option value="">Select Option</option>
                                            <option value="yes">Yes, Very Eager</option>
                                            <option value="maybe">Maybe, Depends on Skill</option>
                                            <option value="no">Prefer Current Skills</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Additional Notes</label>
                                        <textarea class="form-control" name="additional_notes" rows="2" placeholder="Any other information you'd like to share"></textarea>
                                    </div>
                                </div>
                                <input type="hidden" name="personality_type" value="professional">
                            </div>



                            <input type="hidden" name="aptitude_score" value="75">
                            <button type="submit" class="btn btn-primary btn-lg w-100">Submit Assessment</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Enable/disable skill level dropdown when checkbox is checked/unchecked
        document.querySelectorAll('.skill-checkbox').forEach(checkbox => {
            checkbox.addEventListener('change', function() {
                const skillName = this.value;
                const levelSelect = document.querySelector(`select[name="skill_level_${skillName}"]`);
                if (levelSelect) {
                    levelSelect.disabled = !this.checked;
                    if (!this.checked) {
                        levelSelect.selectedIndex = 0;
                    }
                }
            });
        });

        document.querySelector('form').addEventListener('submit', function(e) {
            // Combine selected skills into technical_skills field
            const selectedSkills = [];
            const additionalSkills = document.querySelector('textarea[name="additional_technical_skills"]').value;
            
            document.querySelectorAll('.skill-checkbox:checked').forEach(checkbox => {
                const skillName = checkbox.value;
                const levelSelect = document.querySelector(`select[name="skill_level_${skillName}"]`);
                const level = levelSelect ? levelSelect.options[levelSelect.selectedIndex].text : 'Beginner';
                selectedSkills.push(`${skillName} (${level})`);
            });
            
            if (additionalSkills.trim()) {
                selectedSkills.push(additionalSkills.trim());
            }
            
            document.getElementById('combined_skills').value = selectedSkills.join(', ');
            
            // Calculate aptitude score
            let score = 50; // Base score
            
            // Add points based on experience
            const experience = parseInt(document.querySelector('select[name="experience_years"]')?.value || 0);
            score += Math.min(experience * 10, 30);
            
            // Add points for education
            const education = document.querySelector('select[name="education_level"]')?.value;
            if (education === 'master' || education === 'phd') score += 20;
            else if (education === 'bachelor') score += 15;
            else if (education === 'diploma') score += 10;
            
            // Add points for number of skills
            const skillCount = document.querySelectorAll('.skill-checkbox:checked').length;
            score += Math.min(skillCount * 2, 20);
            
            document.querySelector('input[name="aptitude_score"]').value = Math.min(score, 100);
        });
    </script>
</body>
</html>