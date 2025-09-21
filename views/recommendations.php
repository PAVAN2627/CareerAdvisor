<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

require_once '../models/AIRecommendation.php';
$aiRec = new AIRecommendation();
$recommendations = $aiRec->getUserRecommendations($_SESSION['user_id']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Career Recommendations - Career Advisor</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body { background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%); }
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
            background: rgba(255,255,255,0.95);
            backdrop-filter: blur(10px);
        }
        .card:hover { transform: translateY(-5px); }
        .card-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 15px 15px 0 0 !important;
        }
        .badge {
            font-size: 0.9rem;
            padding: 8px 12px;
        }
        .course-item {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            border: 1px solid rgba(102, 126, 234, 0.2);
            transition: all 0.3s ease;
        }
        .course-item:hover {
            background: linear-gradient(135deg, #e3f2fd 0%, #f3e5f5 100%);
            transform: translateX(5px);
        }
        .btn-danger { background: linear-gradient(135deg, #ff416c 0%, #ff4b2b 100%); border: none; }
        .btn-primary { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none; }
        .btn-success { background: linear-gradient(135deg, #56ab2f 0%, #a8e6cf 100%); border: none; }
        .btn-outline-secondary { border-color: #667eea; color: #667eea; }
        .btn-outline-secondary:hover { background: #667eea; }
    </style>
</head>
<body>
    <?php include '../includes/navbar.php'; ?>

    <div class="container mt-4">
        <div class="text-center mb-4">
            <h2 class="display-5 fw-bold" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">
                <i class="fas fa-lightbulb me-2"></i>AI-Powered Career Recommendations
            </h2>
            <p class="lead text-muted">Personalized career paths based on your skills and interests</p>
        </div>
        
        <?php if (empty($recommendations)): ?>
        <div class="card text-center p-5">
            <div class="card-body">
                <i class="fas fa-clipboard-check fa-4x text-muted mb-4"></i>
                <h4 class="text-muted mb-3">No Recommendations Yet</h4>
                <p class="text-muted mb-4">Complete your skills assessment to receive personalized AI-powered career recommendations tailored to your profile.</p>
                <a href="assessment.php" class="btn btn-primary btn-lg px-4">
                    <i class="fas fa-rocket me-2"></i>Take Assessment Now
                </a>
            </div>
        </div>
        <?php else: ?>
        
        <div class="row">
            <?php foreach ($recommendations as $rec): ?>
            <div class="col-md-6 mb-4">
                <div class="card h-100">
                    <div class="card-header d-flex justify-content-between">
                        <h5 class="mb-0"><?php echo htmlspecialchars($rec['career_title']); ?></h5>
                        <span class="badge bg-success"><?php echo round($rec['confidence_score'] * 100); ?>% Match</span>
                    </div>
                    <div class="card-body">
                        <p class="card-text"><?php echo htmlspecialchars($rec['career_description']); ?></p>
                        
                        <div class="mb-3">
                            <h6>Why This Career Fits You:</h6>
                            <p class="text-muted"><?php echo htmlspecialchars($rec['reasoning']); ?></p>
                        </div>

                        <?php 
                        $skill_gaps = $rec['skill_gaps']; // Already decoded by model
                        if ($skill_gaps && is_array($skill_gaps)): ?>
                        <div class="mb-3">
                            <h6>Skills to Develop:</h6>
                            <div class="row">
                                <?php 
                                $chunks = array_chunk($skill_gaps, 2);
                                foreach ($chunks as $chunk): ?>
                                    <div class="col-12 mb-1">
                                        <?php foreach ($chunk as $skill): ?>
                                            <span class="badge bg-warning text-dark me-2"><?php echo htmlspecialchars($skill); ?></span>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <?php endif; ?>

                        <?php 
                        // Get courses from AI recommendation - NO FALLBACKS
                        $courses_from_rec = $rec['recommended_courses']; // Already decoded by model
                        $job_courses = [];
                        
                        if ($courses_from_rec && is_array($courses_from_rec) && !empty($courses_from_rec)) {
                            // Use ONLY AI-generated courses
                            foreach ($courses_from_rec as $course) {
                                if (is_array($course) && isset($course['title'])) {
                                    $job_courses[] = [
                                        'title' => $course['title'],
                                        'description' => $course['description'] ?? 'AI-recommended course for skill development',
                                        'course_type' => $course['type'] ?? 'YouTube',
                                        'course_url' => $course['url'] ?? '#',
                                        'duration' => $course['duration'] ?? '2-4 hours',
                                        'channel' => $course['provider'] ?? $course['channel'] ?? 'Educational'
                                    ];
                                }
                            }
                        }
                        
                        // If NO AI courses available, use CourseGenerator as fallback
                        if (empty($job_courses)) {
                            require_once '../includes/CourseGenerator.php';
                            $fallback_courses = getJobCoursesWithDetails($rec['career_title']);
                            
                            foreach ($fallback_courses as $course) {
                                $job_courses[] = [
                                    'title' => $course['title'],
                                    'description' => $course['description'],
                                    'course_type' => $course['type'],
                                    'course_url' => $course['url'],
                                    'duration' => $course['duration'],
                                    'channel' => $course['channel'] ?? 'Educational'
                                ];
                            }
                        }
                        
                        if ($job_courses): ?>
                        <div class="mb-3">
                            <h6><i class="fas fa-graduation-cap me-2"></i>Recommended Learning Path:</h6>
                            <div class="course-list">
                                <?php foreach ($job_courses as $index => $course): ?>
                                    <div class="course-item mb-2 p-2 border rounded" style="background-color: #f8f9fa;">
                                        <div class="d-flex justify-content-between align-items-start">
                                            <div class="flex-grow-1">
                                                <div class="d-flex align-items-center mb-1">
                                                    <span class="badge bg-secondary me-2"><?php echo $index + 1; ?></span>
                                                    <h6 class="mb-0 course-title">
                                                        <?php echo htmlspecialchars($course['title']); ?>
                                                    </h6>
                                                    <span class="badge bg-<?php echo $course['course_type'] == 'YouTube' ? 'danger' : 'primary'; ?> ms-2">
                                                        <i class="fas fa-<?php echo $course['course_type'] == 'YouTube' ? 'play' : 'book'; ?> me-1"></i>
                                                        <?php echo $course['course_type']; ?>
                                                    </span>
                                                </div>
                                                <p class="mb-1 text-muted small"><?php echo htmlspecialchars($course['description']); ?></p>
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <small class="text-muted">
                                                        <i class="fas fa-clock me-1"></i><?php echo $course['duration']; ?>
                                                        <?php if (isset($course['channel'])): ?>
                                                            • <i class="fas fa-user me-1"></i><?php echo htmlspecialchars($course['channel']); ?>
                                                        <?php endif; ?>
                                                    </small>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="mt-2">
                                            <a href="<?php echo htmlspecialchars($course['course_url']); ?>" 
                                               target="_blank" 
                                               class="btn btn-<?php echo $course['course_type'] == 'YouTube' ? 'danger' : 'primary'; ?> btn-sm w-100">
                                                <i class="fas fa-external-link-alt me-1"></i>
                                                <?php echo $course['course_type'] == 'YouTube' ? 'Watch Now' : 'Start Course'; ?>
                                            </a>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <?php else: ?>
                        <div class="mb-3">
                            <h6><i class="fas fa-graduation-cap me-2"></i>Recommended Courses:</h6>
                            <p class="text-muted">Click "View Full Path" to see personalized courses for this role.</p>
                        </div>
                        <?php endif; ?>
                    </div>
                    <div class="card-footer">
                        <a href="job_learning_path.php?job=<?php echo urlencode($rec['career_title']); ?>" class="btn btn-success btn-sm">
                            <i class="fas fa-route me-1"></i>View Full Path
                        </a>
                        <a href="progress.php" class="btn btn-primary btn-sm">Track Progress</a>
                        <a href="dashboard.php" class="btn btn-outline-secondary btn-sm">Dashboard</a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <div class="mt-4">
            <div class="card">
                <div class="card-header text-center">
                    <h5 class="mb-0"><i class="fas fa-route me-2"></i>Next Steps</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4 text-center">
                            <h6>🎯 Focus on Top Match</h6>
                            <p>Start with your highest confidence career path</p>
                        </div>
                        <div class="col-md-4 text-center">
                            <h6>📚 Begin Learning</h6>
                            <p>Enroll in recommended courses to bridge skill gaps</p>
                        </div>
                        <div class="col-md-4 text-center">
                            <h6>📈 Track Progress</h6>
                            <p>Monitor your skill development journey</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <script>




        // Add hover effects to course items
        document.querySelectorAll('.course-item').forEach(item => {
            item.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-2px)';
                this.style.boxShadow = '0 4px 8px rgba(0,0,0,0.1)';
            });
            
            item.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0)';
                this.style.boxShadow = 'none';
            });
        });
    </script>
</body>
</html>