<?php
require_once 'config/database.php';
$database = new Database();
$conn = $database->connect();

// Sample learning paths
$learning_paths = [
    [1, 'Web Development Fundamentals', 'Complete web development course from basics to advanced', 'Beginner', '3-4 months'],
    [1, 'Advanced Web Development', 'Advanced concepts and frameworks', 'Advanced', '2-3 months'],
    [2, 'Data Science Basics', 'Introduction to data science and analytics', 'Beginner', '4-5 months'],
    [3, 'Mobile App Development', 'Learn to build mobile applications', 'Intermediate', '3-4 months']
];

foreach ($learning_paths as $lp) {
    $query = "INSERT IGNORE INTO learning_paths (career_path_id, title, description, difficulty_level, estimated_duration) VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($query);
    $stmt->execute($lp);
}

// Sample courses
$courses = [
    // Web Development Fundamentals
    [1, 'HTML & CSS Basics', 'Learn the foundation of web development', 'Website', 'https://www.w3schools.com/html/', '2 weeks', 1],
    [1, 'HTML CSS Tutorial', 'Complete HTML CSS course', 'YouTube', 'https://www.youtube.com/watch?v=UB1O30fR-EE', '4 hours', 2],
    [1, 'JavaScript Fundamentals', 'Master JavaScript programming', 'Website', 'https://javascript.info/', '3 weeks', 3],
    [1, 'JavaScript Crash Course', 'Quick JavaScript tutorial', 'YouTube', 'https://www.youtube.com/watch?v=hdI2bqOjy3c', '1.5 hours', 4],
    [1, 'Bootstrap Framework', 'Responsive web design with Bootstrap', 'Website', 'https://getbootstrap.com/docs/', '1 week', 5],
    
    // Advanced Web Development
    [2, 'React.js Complete Course', 'Modern React development', 'YouTube', 'https://www.youtube.com/watch?v=bMknfKXIFA8', '12 hours', 1],
    [2, 'Node.js Backend Development', 'Server-side JavaScript', 'Website', 'https://nodejs.org/en/learn/', '4 weeks', 2],
    [2, 'MongoDB Database', 'NoSQL database management', 'YouTube', 'https://www.youtube.com/watch?v=ExcRbA7fy_A', '3 hours', 3],
    
    // Data Science Basics
    [3, 'Python for Data Science', 'Python programming for data analysis', 'Website', 'https://www.python.org/about/gettingstarted/', '4 weeks', 1],
    [3, 'Python Data Science Tutorial', 'Complete Python data science course', 'YouTube', 'https://www.youtube.com/watch?v=ua-CiDNNj30', '8 hours', 2],
    [3, 'Pandas & NumPy', 'Data manipulation libraries', 'YouTube', 'https://www.youtube.com/watch?v=vmEHCJofslg', '6 hours', 3],
    
    // Mobile App Development
    [4, 'Flutter Development', 'Cross-platform mobile apps', 'Website', 'https://flutter.dev/learn', '6 weeks', 1],
    [4, 'Flutter Complete Course', 'Build mobile apps with Flutter', 'YouTube', 'https://www.youtube.com/watch?v=VPvVD8t02U8', '10 hours', 2],
    [4, 'React Native Basics', 'Mobile apps with React Native', 'YouTube', 'https://www.youtube.com/watch?v=0-S5a0eXPoc', '8 hours', 3]
];

foreach ($courses as $course) {
    $query = "INSERT IGNORE INTO courses (learning_path_id, title, description, course_type, course_url, duration, order_index) VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($query);
    $stmt->execute($course);
}

// Sample job roles
$job_roles = [
    [1, 'Frontend Developer', 'Create user interfaces and web experiences', '3-6 LPA', 'Entry', 'HTML, CSS, JavaScript, React'],
    [1, 'Full Stack Developer', 'Handle both frontend and backend development', '6-12 LPA', 'Mid', 'HTML, CSS, JavaScript, Node.js, Database'],
    [1, 'Senior Web Developer', 'Lead web development projects', '12-20 LPA', 'Senior', 'Advanced JavaScript, Frameworks, Architecture'],
    
    [2, 'Data Analyst', 'Analyze data to derive business insights', '4-8 LPA', 'Entry', 'Python, SQL, Excel, Statistics'],
    [2, 'Data Scientist', 'Build predictive models and ML solutions', '8-15 LPA', 'Mid', 'Python, Machine Learning, Statistics, SQL'],
    [2, 'Senior Data Scientist', 'Lead data science initiatives', '15-25 LPA', 'Senior', 'Advanced ML, Deep Learning, Big Data'],
    
    [3, 'Mobile App Developer', 'Build mobile applications', '4-8 LPA', 'Entry', 'Flutter, React Native, Mobile UI/UX'],
    [3, 'Senior Mobile Developer', 'Lead mobile development teams', '10-18 LPA', 'Senior', 'Advanced Mobile Development, Architecture']
];

foreach ($job_roles as $job) {
    $query = "INSERT IGNORE INTO job_roles (career_path_id, title, description, salary_range, experience_level, skills_required) VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($query);
    $stmt->execute($job);
}

echo "Sample data populated successfully!";
?>