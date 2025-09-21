<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

require_once '../config/database.php';
$database = new Database();
$conn = $database->connect();

$user_id = $_SESSION['user_id'];

// Get user data
$user_query = "SELECT * FROM users WHERE id = ?";
$user_stmt = $conn->prepare($user_query);
$user_stmt->execute([$user_id]);
$user = $user_stmt->fetch(PDO::FETCH_ASSOC);

// Get AI recommendations count
$rec_query = "SELECT COUNT(*) as count FROM ai_recommendations WHERE user_id = ?";
$rec_stmt = $conn->prepare($rec_query);
$rec_stmt->execute([$user_id]);
$recommendations_count = $rec_stmt->fetch()['count'];

// Get completed courses
$course_query = "SELECT COUNT(*) as completed, COUNT(DISTINCT job_title) as job_paths FROM job_courses WHERE user_id = ? AND status = 'completed'";
$course_stmt = $conn->prepare($course_query);
$course_stmt->execute([$user_id]);
$course_stats = $course_stmt->fetch(PDO::FETCH_ASSOC);

// Get recent activity
$activity_query = "SELECT course_title, job_title, completed_at FROM job_courses WHERE user_id = ? AND status = 'completed' ORDER BY completed_at DESC LIMIT 5";
$activity_stmt = $conn->prepare($activity_query);
$activity_stmt->execute([$user_id]);
$recent_completions = $activity_stmt->fetchAll(PDO::FETCH_ASSOC);

// Get assessment status
$assessment_query = "SELECT COUNT(*) as count FROM assessments WHERE user_id = ?";
$assessment_stmt = $conn->prepare($assessment_query);
$assessment_stmt->execute([$user_id]);
$has_assessment = $assessment_stmt->fetch()['count'] > 0;

// Calculate progress
$total_points = count($recent_completions) * 25;
$progress_percentage = min(($course_stats['completed'] / 10) * 100, 100); // Max 100% at 10 courses
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Career Advisor</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .card-hover:hover {
            transform: translateY(-5px);
            transition: all 0.3s ease;
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }
        .stat-card {
            border-radius: 15px;
            border: none;
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            color: white;
        }
        .stat-card.blue { background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); }
        .stat-card.green { background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%); }
        .stat-card.orange { background: linear-gradient(135deg, #fa709a 0%, #fee140 100%); }
        .nav-link.active { background-color: rgba(255,255,255,0.2) !important; }
    </style>
</head>
<body>
    <div class="container-fluid">
        <?php include '../includes/navbar.php'; ?>
        
        <div class="container-fluid mt-4">
            <div class="row">

            <div class="col-12">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">Dashboard</h1>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <div class="btn-group me-2">
                            <button type="button" class="btn btn-sm btn-outline-secondary" onclick="refreshData()">
                                <i class="fas fa-sync-alt"></i> Refresh
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Stats Cards -->
                <div class="row mb-4">
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card stat-card card-hover">
                            <div class="card-body text-center">
                                <i class="fas fa-lightbulb fa-2x mb-3"></i>
                                <h4><?php echo $recommendations_count; ?></h4>
                                <p>AI Recommendations</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card stat-card blue card-hover">
                            <div class="card-body text-center">
                                <i class="fas fa-graduation-cap fa-2x mb-3"></i>
                                <h4><?php echo $course_stats['completed']; ?></h4>
                                <p>Courses Completed</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card stat-card green card-hover">
                            <div class="card-body text-center">
                                <i class="fas fa-route fa-2x mb-3"></i>
                                <h4><?php echo $course_stats['job_paths']; ?></h4>
                                <p>Learning Paths</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card stat-card orange card-hover">
                            <div class="card-body text-center">
                                <i class="fas fa-trophy fa-2x mb-3"></i>
                                <h4><?php echo $total_points; ?></h4>
                                <p>Points Earned</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="row mb-4">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h5><i class="fas fa-rocket me-2"></i>Quick Actions</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <?php if (!$has_assessment): ?>
                                    <div class="col-md-3 mb-3">
                                        <a href="assessment.php" class="btn btn-primary btn-lg w-100">
                                            <i class="fas fa-clipboard-check d-block mb-2"></i>
                                            Take Assessment
                                        </a>
                                    </div>
                                    <?php endif; ?>
                                    <div class="col-md-3 mb-3">
                                        <a href="recommendations.php" class="btn btn-success btn-lg w-100">
                                            <i class="fas fa-lightbulb d-block mb-2"></i>
                                            View Recommendations
                                        </a>
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <a href="progress.php" class="btn btn-info btn-lg w-100">
                                            <i class="fas fa-chart-line d-block mb-2"></i>
                                            Track Progress
                                        </a>
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <button class="btn btn-warning btn-lg w-100" onclick="generateNewRecommendations()">
                                            <i class="fas fa-magic d-block mb-2"></i>
                                            Get New Ideas
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Progress Overview -->
                <div class="row">
                    <div class="col-md-8">
                        <div class="card">
                            <div class="card-header">
                                <h5><i class="fas fa-chart-bar me-2"></i>Learning Progress</h5>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <div class="d-flex justify-content-between">
                                        <span>Overall Progress</span>
                                        <span><?php echo round($progress_percentage); ?>%</span>
                                    </div>
                                    <div class="progress">
                                        <div class="progress-bar bg-success" style="width: <?php echo $progress_percentage; ?>%"></div>
                                    </div>
                                </div>
                                
                                <?php if ($recommendations_count > 0): ?>
                                <div class="mb-3">
                                    <div class="d-flex justify-content-between">
                                        <span>Recommendations Explored</span>
                                        <span><?php echo min($course_stats['job_paths'], $recommendations_count); ?>/<?php echo $recommendations_count; ?></span>
                                    </div>
                                    <div class="progress">
                                        <div class="progress-bar bg-info" style="width: <?php echo ($course_stats['job_paths'] / max($recommendations_count, 1)) * 100; ?>%"></div>
                                    </div>
                                </div>
                                <?php endif; ?>

                                <div class="text-center mt-4">
                                    <?php if ($course_stats['completed'] == 0): ?>
                                        <p class="text-muted">Start your learning journey by exploring career recommendations!</p>
                                        <a href="recommendations.php" class="btn btn-primary">Explore Careers</a>
                                    <?php else: ?>
                                        <p class="text-success">Great progress! Keep learning to unlock more opportunities.</p>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-header">
                                <h5><i class="fas fa-clock me-2"></i>Recent Activity</h5>
                            </div>
                            <div class="card-body">
                                <?php if (empty($recent_completions)): ?>
                                    <div class="text-center py-4">
                                        <i class="fas fa-book fa-2x text-muted mb-3"></i>
                                        <p class="text-muted">No completed courses yet</p>
                                        <small>Complete courses to see your activity here</small>
                                    </div>
                                <?php else: ?>
                                    <?php foreach ($recent_completions as $completion): ?>
                                        <div class="d-flex align-items-center mb-3">
                                            <div class="flex-shrink-0">
                                                <i class="fas fa-check-circle text-success"></i>
                                            </div>
                                            <div class="flex-grow-1 ms-3">
                                                <h6 class="mb-0"><?php echo htmlspecialchars($completion['course_title']); ?></h6>
                                                <small class="text-muted">
                                                    <?php echo htmlspecialchars($completion['job_title']); ?><br>
                                                    <?php echo date('M j, Y', strtotime($completion['completed_at'])); ?>
                                                </small>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                    <div class="text-center mt-3">
                                        <a href="progress.php" class="btn btn-sm btn-outline-primary">View All Activity</a>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function refreshData() {
            location.reload();
        }

        function generateNewRecommendations() {
            if (confirm('Generate new AI recommendations based on your current progress?')) {
                fetch('../controllers/AssessmentController.php?action=regenerate', {
                    method: 'POST'
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('New recommendations generated!');
                        location.reload();
                    } else {
                        alert('Please complete your assessment first.');
                        window.location.href = 'assessment.php';
                    }
                })
                .catch(() => {
                    window.location.href = 'recommendations.php';
                });
            }
        }

        // Auto-refresh every 5 minutes
        setInterval(refreshData, 300000);
    </script>
</body>
</html>