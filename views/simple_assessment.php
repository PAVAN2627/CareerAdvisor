<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    $_SESSION['user_id'] = 1; // For testing
    $_SESSION['user_name'] = 'Test User';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Simple Skills Assessment - Career Advisor</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="dashboard.php">Career Advisor</a>
            <div class="navbar-nav ms-auto">
                <span class="navbar-text me-3">Welcome, <?php echo $_SESSION['user_name']; ?></span>
                <a class="nav-link" href="../controllers/AuthController.php?action=logout">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h4>🎯 Quick Skills Assessment</h4>
                        <p class="mb-0">Get personalized career recommendations based on your skills</p>
                    </div>
                    <div class="card-body">
                        
                        <?php if (isset($_GET['success'])): ?>
                            <div class="alert alert-success">
                                ✅ Assessment completed successfully! 
                                <a href="recommendations.php" class="btn btn-sm btn-primary ms-2">View Recommendations</a>
                            </div>
                        <?php endif; ?>
                        
                        <?php if (isset($_GET['error'])): ?>
                            <div class="alert alert-danger">
                                ❌ Error: <?php echo htmlspecialchars($_GET['error']); ?>
                            </div>
                        <?php endif; ?>

                        <form action="simple_assessment_handler.php" method="POST">
                            
                            <div class="mb-3">
                                <label class="form-label"><strong>💻 Technical Skills</strong></label>
                                <input type="text" class="form-control" name="technical_skills" 
                                       placeholder="e.g., Python, JavaScript, React, Node.js, HTML, CSS, SQL" 
                                       required>
                                <div class="form-text">List the programming languages, frameworks, and technologies you know</div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label"><strong>📈 Experience Level</strong></label>
                                <select class="form-control" name="experience_level" required>
                                    <option value="">Select your experience level</option>
                                    <option value="beginner">Beginner (0-1 years)</option>
                                    <option value="intermediate">Intermediate (1-3 years)</option>
                                    <option value="advanced">Advanced (3+ years)</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label"><strong>🎯 Career Interests</strong></label>
                                <input type="text" class="form-control" name="career_interests" 
                                       placeholder="e.g., Web development, Mobile apps, Data analysis, Game development" 
                                       required>
                                <div class="form-text">What type of work interests you most?</div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label"><strong>🚀 Career Goals</strong></label>
                                <input type="text" class="form-control" name="career_goals" 
                                       placeholder="e.g., Become a full-stack developer, Work at a tech startup" 
                                       required>
                                <div class="form-text">What do you want to achieve in your career?</div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label"><strong>💪 Key Strengths</strong></label>
                                <input type="text" class="form-control" name="strengths" 
                                       placeholder="e.g., Problem solving, Quick learner, Team player, Attention to detail" 
                                       required>
                                <div class="form-text">What are your strongest professional qualities?</div>
                            </div>

                            <div class="mb-4">
                                <label class="form-label"><strong>🏢 Preferred Work Style</strong></label>
                                <select class="form-control" name="work_style">
                                    <option value="remote">Remote</option>
                                    <option value="onsite">Onsite</option>
                                    <option value="hybrid" selected>Hybrid</option>
                                </select>
                            </div>

                            <button type="submit" class="btn btn-primary btn-lg w-100">
                                🎯 Get My Career Recommendations
                            </button>
                        </form>
                        
                        <div class="mt-3 text-center">
                            <small class="text-muted">
                                This assessment will generate personalized job recommendations using AI
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>