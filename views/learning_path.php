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
$career_path_id = $_GET['path_id'] ?? 1;

// Get the specific learning path for Flask Backend Development
$flask_path_query = "SELECT id FROM learning_paths WHERE title LIKE '%Flask%' AND career_path_id = ? LIMIT 1";
$stmt = $conn->prepare($flask_path_query);
$stmt->execute([$career_path_id]);
$flask_path = $stmt->fetch(PDO::FETCH_ASSOC);

$learning_path_id = $flask_path ? $flask_path['id'] : null;

// If no Flask path found, get any path for this career
if (!$learning_path_id) {
    $query = "SELECT id FROM learning_paths WHERE career_path_id = ? LIMIT 1";
    $stmt = $conn->prepare($query);
    $stmt->execute([$career_path_id]);
    $path = $stmt->fetch(PDO::FETCH_ASSOC);
    $learning_path_id = $path ? $path['id'] : 1;
}

// Get learning path details
$query = "SELECT lp.*, cp.title as career_title FROM learning_paths lp 
          JOIN career_paths cp ON lp.career_path_id = cp.id 
          WHERE lp.id = ?";
$stmt = $conn->prepare($query);
$stmt->execute([$learning_path_id]);
$learning_paths = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get courses for this specific learning path
$query = "SELECT c.*, ucp.status, ucp.progress_percentage 
          FROM courses c 
          LEFT JOIN user_course_progress ucp ON c.id = ucp.course_id AND ucp.user_id = ?
          WHERE c.learning_path_id = ?
          ORDER BY c.order_index";
$stmt = $conn->prepare($query);
$stmt->execute([$user_id, $learning_path_id]);
$courses = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get job roles
$query = "SELECT * FROM job_roles WHERE career_path_id = ? ORDER BY experience_level";
$stmt = $conn->prepare($query);
$stmt->execute([$career_path_id]);
$job_roles = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Calculate overall progress
$total_courses = count($courses);
$completed_courses = count(array_filter($courses, function($c) { return $c['status'] == 'Completed'; }));
$overall_progress = $total_courses > 0 ? ($completed_courses / $total_courses) * 100 : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Learning Path - Career Advisor</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="dashboard.php">Career Advisor</a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="recommendations.php">Back to Recommendations</a>
                <a class="nav-link" href="../controllers/AuthController.php?action=logout">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="row">
            <div class="col-12">
                <h2><i class="fas fa-route me-2"></i>Learning Path</h2>
                <div class="progress mb-4">
                    <div class="progress-bar" style="width: <?php echo $overall_progress; ?>%">
                        <?php echo round($overall_progress); ?>% Complete
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Courses Section -->
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h5><i class="fas fa-graduation-cap me-2"></i>Courses & Resources</h5>
                    </div>
                    <div class="card-body">
                        <?php foreach ($courses as $index => $course): ?>
                            <div class="course-item mb-3 p-3 border rounded">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div class="flex-grow-1">
                                        <h6 class="mb-1">
                                            <i class="fas fa-<?php echo $course['course_type'] == 'YouTube' ? 'play' : 'book'; ?> me-2"></i>
                                            <?php echo htmlspecialchars($course['title']); ?>
                                            <span class="badge bg-<?php echo $course['course_type'] == 'YouTube' ? 'danger' : 'primary'; ?> ms-2">
                                                <?php echo $course['course_type']; ?>
                                            </span>
                                        </h6>
                                        <p class="text-muted mb-2"><?php echo htmlspecialchars($course['description']); ?></p>
                                        <small class="text-muted">
                                            <i class="fas fa-clock me-1"></i><?php echo $course['duration']; ?>
                                        </small>
                                    </div>
                                    <div class="ms-3">
                                        <?php if ($course['status'] == 'Completed'): ?>
                                            <span class="badge bg-success">Completed</span>
                                        <?php elseif ($course['status'] == 'In Progress'): ?>
                                            <span class="badge bg-warning">In Progress</span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary">Not Started</span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                
                                <div class="mt-2">
                                    <div class="progress mb-2" style="height: 5px;">
                                        <div class="progress-bar" style="width: <?php echo $course['progress_percentage'] ?? 0; ?>%"></div>
                                    </div>
                                    <div class="btn-group" role="group">
                                        <a href="<?php echo htmlspecialchars($course['course_url']); ?>" 
                                           target="_blank" 
                                           class="btn btn-sm btn-outline-primary"
                                           onclick="startCourse(<?php echo $course['id']; ?>)">
                                            <i class="fas fa-external-link-alt me-1"></i>Start Learning
                                        </a>
                                        <button class="btn btn-sm btn-success" 
                                                onclick="markComplete(<?php echo $course['id']; ?>)"
                                                <?php echo $course['status'] == 'Completed' ? 'disabled' : ''; ?>>
                                            <i class="fas fa-check me-1"></i>Mark Complete
                                        </button>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- Job Roles Section -->
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        <h5><i class="fas fa-briefcase me-2"></i>Career Opportunities</h5>
                    </div>
                    <div class="card-body">
                        <?php foreach ($job_roles as $job): ?>
                            <div class="job-role mb-3 p-3 border rounded">
                                <h6 class="mb-1"><?php echo htmlspecialchars($job['title']); ?></h6>
                                <p class="text-muted small mb-2"><?php echo htmlspecialchars($job['description']); ?></p>
                                <div class="d-flex justify-content-between">
                                    <span class="badge bg-info"><?php echo $job['experience_level']; ?></span>
                                    <span class="text-success fw-bold"><?php echo $job['salary_range']; ?></span>
                                </div>
                                <div class="mt-2">
                                    <small class="text-muted">
                                        <strong>Skills:</strong> <?php echo htmlspecialchars($job['skills_required']); ?>
                                    </small>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Progress Summary -->
                <div class="card mt-3">
                    <div class="card-header">
                        <h5><i class="fas fa-chart-pie me-2"></i>Progress Summary</h5>
                    </div>
                    <div class="card-body text-center">
                        <div class="mb-3">
                            <h3 class="text-primary"><?php echo $completed_courses; ?>/<?php echo $total_courses; ?></h3>
                            <p class="text-muted">Courses Completed</p>
                        </div>
                        <div class="progress mb-3">
                            <div class="progress-bar" style="width: <?php echo $overall_progress; ?>%">
                                <?php echo round($overall_progress); ?>%
                            </div>
                        </div>
                        <a href="progress.php" class="btn btn-primary btn-sm">
                            <i class="fas fa-chart-line me-1"></i>View Detailed Progress
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function startCourse(courseId) {
            fetch('../update_course_progress.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ course_id: courseId, action: 'start' })
            });
        }

        function markComplete(courseId) {
            fetch('../update_course_progress.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ course_id: courseId, action: 'complete' })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                }
            });
        }
    </script>
</body>
</html>