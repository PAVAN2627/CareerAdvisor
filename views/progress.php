<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

require_once '../config/database.php';
$database = new Database();
$conn = $database->connect();

// Get user progress data
$user_id = $_SESSION['user_id'];

// Get completed courses by job title (skills progress)
$query = "SELECT job_title as skill_name, 
                 COUNT(*) as total_courses,
                 SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed_courses,
                 ROUND((SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) / COUNT(*)) * 100) as progress_percentage,
                 'Intermediate' as current_level,
                 MAX(completed_at) as last_updated
          FROM job_courses 
          WHERE user_id = ? 
          GROUP BY job_title";
$stmt = $conn->prepare($query);
$stmt->execute([$user_id]);
$skills_progress = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get recent course activity
$query = "SELECT course_title, course_url, job_title, 
                 COALESCE(completed_at, created_at) as clicked_at
          FROM job_courses 
          WHERE user_id = ? 
          ORDER BY COALESCE(completed_at, created_at) DESC 
          LIMIT 10";
$stmt = $conn->prepare($query);
$stmt->execute([$user_id]);
$recent_courses = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get recent completed courses as milestones
$query = "SELECT course_title, job_title, completed_at FROM job_courses WHERE user_id = ? AND status = 'completed' ORDER BY completed_at DESC LIMIT 10";
$stmt = $conn->prepare($query);
$stmt->execute([$user_id]);
$completed_courses = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Calculate overall progress
$total_skills = count($skills_progress);
$avg_progress = $total_skills > 0 ? array_sum(array_column($skills_progress, 'progress_percentage')) / $total_skills : 0;
$total_courses = $total_skills > 0 ? array_sum(array_column($skills_progress, 'completed_courses')) : 0;
$total_points = count($completed_courses) * 25; // 25 points per completed course
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Learning Progress - Career Advisor</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body { background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%); }
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            transition: transform 0.3s ease;
        }
        .card:hover { transform: translateY(-5px); }
        .stat-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        .stat-card.success { background: linear-gradient(135deg, #56ab2f 0%, #a8e6cf 100%); }
        .stat-card.info { background: linear-gradient(135deg, #3ca55c 0%, #b5ac49 100%); }
        .stat-card.warning { background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); }
        .progress-ring {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            background: conic-gradient(#667eea 0deg, #667eea calc(var(--progress) * 3.6deg), #e9ecef calc(var(--progress) * 3.6deg));
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .progress-inner {
            width: 90px;
            height: 90px;
            background: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 1.2rem;
        }
    </style>
</head>
<body>
    <?php include '../includes/navbar.php'; ?>

    <div class="container mt-4">
        <div class="row">
            <div class="col-12">
                <h2><i class="fas fa-chart-line me-2"></i>Learning Progress Dashboard</h2>
            </div>
        </div>

        <!-- Progress Overview Cards -->
        <div class="row mb-4">
            <div class="col-md-3 mb-3">
                <div class="card stat-card text-center p-4">
                    <div class="progress-ring mx-auto mb-3" style="--progress: <?php echo round($avg_progress); ?>">
                        <div class="progress-inner">
                            <?php echo round($avg_progress); ?>%
                        </div>
                    </div>
                    <h6>Overall Progress</h6>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card stat-card success text-center p-4">
                    <i class="fas fa-graduation-cap fa-3x mb-3"></i>
                    <h3><?php echo $total_courses; ?></h3>
                    <h6>Courses Completed</h6>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card stat-card info text-center p-4">
                    <i class="fas fa-chart-line fa-3x mb-3"></i>
                    <h3><?php echo $total_skills; ?></h3>
                    <h6>Skills Tracked</h6>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card stat-card warning text-center p-4">
                    <i class="fas fa-trophy fa-3x mb-3"></i>
                    <h3><?php echo $total_points; ?></h3>
                    <h6>Points Earned</h6>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Skills Progress -->
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header bg-gradient" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="mb-0"><i class="fas fa-chart-bar me-2"></i>Skills Progress</h5>
                            <button class="btn btn-light btn-sm" onclick="updateProgress()">
                                <i class="fas fa-sync-alt"></i> Update
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <?php if (empty($skills_progress)): ?>
                            <div class="text-center py-4">
                                <i class="fas fa-chart-line fa-3x text-muted mb-3"></i>
                                <p>No skills tracked yet. Complete your assessment to start tracking progress!</p>
                                <a href="assessment.php" class="btn btn-primary">Take Assessment</a>
                            </div>
                        <?php else: ?>
                            <?php foreach ($skills_progress as $skill): ?>
                                <div class="mb-3">
                                    <div class="d-flex justify-content-between">
                                        <span><strong><?php echo htmlspecialchars($skill['skill_name']); ?></strong></span>
                                        <span class="badge bg-<?php echo $skill['current_level'] == 'Expert' ? 'success' : ($skill['current_level'] == 'Advanced' ? 'info' : 'warning'); ?>">
                                            <?php echo $skill['current_level']; ?>
                                        </span>
                                    </div>
                                    <div class="progress mt-1">
                                        <div class="progress-bar" role="progressbar" 
                                             style="width: <?php echo $skill['progress_percentage']; ?>%"
                                             aria-valuenow="<?php echo $skill['progress_percentage']; ?>" 
                                             aria-valuemin="0" aria-valuemax="100">
                                            <?php echo $skill['progress_percentage']; ?>%
                                        </div>
                                    </div>
                                    <small class="text-muted">
                                        <?php echo $skill['completed_courses']; ?>/<?php echo $skill['total_courses']; ?> courses completed • 
                                        <?php if ($skill['last_updated']): ?>
                                            Updated <?php echo date('M j, Y', strtotime($skill['last_updated'])); ?>
                                        <?php else: ?>
                                            No activity yet
                                        <?php endif; ?>
                                    </small>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Recent Activity -->
                <div class="card mt-4">
                    <div class="card-header bg-gradient" style="background: linear-gradient(135deg, #56ab2f 0%, #a8e6cf 100%); color: white;">
                        <h5 class="mb-0"><i class="fas fa-clock me-2"></i>Recent Learning Activity</h5>
                    </div>
                    <div class="card-body">
                        <?php if (empty($recent_courses)): ?>
                            <p class="text-muted">No recent activity. Start learning to see your progress!</p>
                        <?php else: ?>
                            <div class="list-group list-group-flush">
                                <?php foreach ($recent_courses as $course): ?>
                                    <div class="list-group-item d-flex justify-content-between align-items-center">
                                        <div>
                                            <i class="fas fa-play-circle text-primary me-2"></i>
                                            <strong><?php echo htmlspecialchars($course['course_title']); ?></strong>
                                            <br><small class="text-muted">
                                                <?php echo htmlspecialchars($course['job_title']); ?> • 
                                                <?php echo date('M j, Y g:i A', strtotime($course['clicked_at'])); ?>
                                            </small>
                                        </div>
                                        <?php if (!empty($course['course_url'])): ?>
                                            <a href="<?php echo htmlspecialchars($course['course_url']); ?>" target="_blank" class="btn btn-sm btn-outline-primary">
                                                <i class="fas fa-external-link-alt"></i>
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Milestones & Progress Chart -->
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header bg-gradient" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); color: white;">
                        <h5 class="mb-0"><i class="fas fa-trophy me-2"></i>Recent Milestones</h5>
                    </div>
                    <div class="card-body">
                        <?php if (empty($completed_courses)): ?>
                            <p class="text-muted">Complete courses to earn milestones!</p>
                        <?php else: ?>
                            <?php foreach ($completed_courses as $course): ?>
                                <div class="d-flex align-items-center mb-3">
                                    <div class="flex-shrink-0">
                                        <i class="fas fa-check-circle text-success fa-lg"></i>
                                    </div>
                                    <div class="flex-grow-1 ms-3">
                                        <h6 class="mb-0">Completed: <?php echo htmlspecialchars($course['course_title']); ?></h6>
                                        <small class="text-muted">
                                            <?php echo htmlspecialchars($course['job_title']); ?><br>
                                            Course • +25 points • <?php echo date('M j, Y', strtotime($course['completed_at'])); ?>
                                        </small>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Progress Chart -->
                <div class="card mt-4">
                    <div class="card-header bg-gradient" style="background: linear-gradient(135deg, #3ca55c 0%, #b5ac49 100%); color: white;">
                        <h5 class="mb-0"><i class="fas fa-chart-pie me-2"></i>Skills Distribution</h5>
                    </div>
                    <div class="card-body">
                        <canvas id="skillsChart" width="300" height="300"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Skills distribution chart
        <?php if (!empty($skills_progress)): ?>
        const ctx = document.getElementById('skillsChart').getContext('2d');
        const skillsChart = new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: [<?php echo "'" . implode("','", array_column($skills_progress, 'skill_name')) . "'"; ?>],
                datasets: [{
                    data: [<?php echo implode(',', array_column($skills_progress, 'progress_percentage')); ?>],
                    backgroundColor: ['#FF6384', '#36A2EB', '#FFCE56', '#4BC0C0', '#9966FF', '#FF9F40']
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });
        <?php endif; ?>

        // Update progress function
        function updateProgress() {
            fetch('../update_progress.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                } else {
                    alert('Failed to update progress');
                }
            });
        }

        // Auto-refresh every 30 seconds
        setInterval(() => {
            updateProgress();
        }, 30000);
    </script>
</body>
</html>