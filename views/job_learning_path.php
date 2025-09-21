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
$job_title = $_GET['job'] ?? 'Flask Backend Developer';

// Generate courses dynamically based on job title
require_once '../includes/CourseGenerator.php';
$generated_courses = getJobCoursesWithDetails($job_title);

// Convert to expected format
$courses = [];
foreach ($generated_courses as $index => $course) {
    $courses[] = [
        'id' => $index + 1,
        'title' => $course['title'],
        'description' => $course['description'],
        'course_type' => $course['type'],
        'course_url' => $course['url'],
        'duration' => $course['duration'],
        'channel' => $course['channel'] ?? 'Educational',
        'order_index' => $index + 1
    ];
}

// Get job roles for this career
$query = "SELECT * FROM job_roles WHERE title LIKE ? ORDER BY experience_level";
$stmt = $conn->prepare($query);
$stmt->execute(['%' . explode(' ', $job_title)[0] . '%']);
$job_roles = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get completed courses for this user and job
$completed_query = "SELECT course_title FROM job_courses WHERE user_id = ? AND job_title = ? AND status = 'completed'";
$completed_stmt = $conn->prepare($completed_query);
$completed_stmt->execute([$user_id, $job_title]);
$completed_course_titles = $completed_stmt->fetchAll(PDO::FETCH_COLUMN);

// Calculate progress
$total_courses = count($courses);
$completed_courses = count($completed_course_titles);
$overall_progress = $total_courses > 0 ? ($completed_courses / $total_courses) * 100 : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($job_title); ?> - Learning Path</title>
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
                <h2><i class="fas fa-briefcase me-2"></i><?php echo htmlspecialchars($job_title); ?> Learning Path</h2>
                <p class="text-muted">Complete roadmap to become a successful <?php echo htmlspecialchars($job_title); ?></p>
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
                        <h5><i class="fas fa-graduation-cap me-2"></i>Required Courses & Videos</h5>
                        <small class="text-muted">Curated specifically for <?php echo htmlspecialchars($job_title); ?></small>
                    </div>
                    <div class="card-body">
                        <?php if (empty($courses)): ?>
                            <div class="text-center py-4">
                                <i class="fas fa-book fa-3x text-muted mb-3"></i>
                                <p>No specific courses found for this job role.</p>
                                <a href="learning_path.php?path_id=1" class="btn btn-primary">View General Learning Path</a>
                            </div>
                        <?php else: ?>
                            <?php foreach ($courses as $index => $course): ?>
                                <div class="course-item mb-3 p-3 border rounded">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div class="flex-grow-1">
                                            <div class="d-flex align-items-center mb-2">
                                                <span class="badge bg-primary me-2"><?php echo $index + 1; ?></span>
                                                <h6 class="mb-0">
                                                    <i class="fas fa-<?php echo $course['course_type'] == 'YouTube' ? 'play' : 'book'; ?> me-2 text-<?php echo $course['course_type'] == 'YouTube' ? 'danger' : 'primary'; ?>"></i>
                                                    <?php echo htmlspecialchars($course['title']); ?>
                                                </h6>
                                                <span class="badge bg-<?php echo $course['course_type'] == 'YouTube' ? 'danger' : 'info'; ?> ms-2">
                                                    <?php echo $course['course_type']; ?>
                                                </span>
                                            </div>
                                            <p class="text-muted mb-2"><?php echo htmlspecialchars($course['description']); ?></p>
                                            <small class="text-muted">
                                                <i class="fas fa-clock me-1"></i><?php echo $course['duration']; ?>
                                                <?php if (isset($course['channel'])): ?>
                                                    • <i class="fas fa-user me-1"></i><?php echo htmlspecialchars($course['channel']); ?>
                                                <?php endif; ?>
                                            </small>
                                        </div>
                                    </div>
                                    
                                    <div class="mt-3">
                                        <?php $is_completed = in_array($course['title'], $completed_course_titles); ?>
                                        <div class="btn-group w-100" role="group">
                                            <a href="<?php echo htmlspecialchars($course['course_url']); ?>" 
                                               target="_blank" 
                                               class="btn btn-<?php echo $course['course_type'] == 'YouTube' ? 'danger' : 'primary'; ?>"
                                               onclick="trackJobCourse('<?php echo addslashes($course['title']); ?>', '<?php echo addslashes($course['course_url']); ?>', '<?php echo addslashes($job_title); ?>', '<?php echo addslashes($course['course_type']); ?>', '<?php echo addslashes($course['duration']); ?>')">
                                                <i class="fas fa-external-link-alt me-1"></i>
                                                <?php echo $course['course_type'] == 'YouTube' ? 'Watch Video' : 'Start Course'; ?>
                                            </a>
                                            <button class="btn btn-<?php echo $is_completed ? 'outline-success' : 'success'; ?>" 
                                                    onclick="markJobCourseComplete('<?php echo addslashes($course['title']); ?>', '<?php echo addslashes($job_title); ?>')">
                                                <i class="fas fa-<?php echo $is_completed ? 'check-circle' : 'check'; ?> me-1"></i>
                                                <?php echo $is_completed ? 'Completed!' : 'Mark Complete'; ?>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Job Roles & Career Info -->
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        <h5><i class="fas fa-briefcase me-2"></i>Career Progression</h5>
                    </div>
                    <div class="card-body">
                        <?php if (empty($job_roles)): ?>
                            <p class="text-muted">No specific career progression found.</p>
                        <?php else: ?>
                            <?php foreach ($job_roles as $job): ?>
                                <div class="job-role mb-3 p-3 border rounded">
                                    <h6 class="mb-1"><?php echo htmlspecialchars($job['title']); ?></h6>
                                    <p class="text-muted small mb-2"><?php echo htmlspecialchars($job['description']); ?></p>
                                    <div class="d-flex justify-content-between mb-2">
                                        <span class="badge bg-<?php echo $job['experience_level'] == 'Entry' ? 'success' : ($job['experience_level'] == 'Mid' ? 'warning' : 'danger'); ?>">
                                            <?php echo $job['experience_level']; ?> Level
                                        </span>
                                        <span class="text-success fw-bold"><?php echo $job['salary_range']; ?></span>
                                    </div>
                                    <div class="mt-2">
                                        <small class="text-muted">
                                            <strong>Required Skills:</strong><br>
                                            <?php echo htmlspecialchars($job['required_skills']); ?>
                                        </small>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Progress Summary -->
                <div class="card mt-3">
                    <div class="card-header">
                        <h5><i class="fas fa-chart-line me-2"></i>Learning Progress</h5>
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
                            <i class="fas fa-chart-pie me-1"></i>View Detailed Progress
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function trackJobCourse(title, url, jobTitle, courseType, duration) {
            fetch('../simple_track_course.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ 
                    course_title: title, 
                    course_url: url, 
                    job_title: jobTitle,
                    course_type: courseType || 'YouTube',
                    duration: duration || '2 hours'
                })
            });
        }

        function markJobCourseComplete(title, jobTitle) {
            fetch('../fix_course_completion.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ 
                    course_title: title, 
                    job_title: jobTitle 
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                } else {
                    alert('Failed to mark course as complete');
                }
            });
        }
    </script>
</body>
</html>