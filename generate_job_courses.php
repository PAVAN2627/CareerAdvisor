<?php
function generateJobCourses($job_title) {
    $job_lower = strtolower($job_title);
    
    // MERN Stack courses
    if (stripos($job_lower, 'mern') !== false) {
        return [
            ['MERN Stack Complete Course', 'Full stack development with MongoDB, Express, React, Node.js', 'YouTube', 'https://www.youtube.com/watch?v=ngc9gnGgUdA', '6 hours'],
            ['React.js Complete Guide', 'Modern React development', 'YouTube', 'https://www.youtube.com/watch?v=bMknfKXIFA8', '12 hours'],
            ['Node.js Tutorial', 'Server-side JavaScript', 'YouTube', 'https://www.youtube.com/watch?v=TlB_eWDSMt4', '8 hours'],
            ['MongoDB Documentation', 'NoSQL database fundamentals', 'Website', 'https://docs.mongodb.com/manual/tutorial/', '1 week'],
            ['Express.js Guide', 'Web framework for Node.js', 'Website', 'https://expressjs.com/en/starter/installing.html', '3 days']
        ];
    }
    
    // Frontend Developer courses
    if (stripos($job_lower, 'frontend') !== false || stripos($job_lower, 'react') !== false) {
        return [
            ['HTML & CSS Fundamentals', 'Web development basics', 'Website', 'https://developer.mozilla.org/en-US/docs/Learn/HTML', '2 weeks'],
            ['JavaScript Complete Course', 'Modern JavaScript programming', 'YouTube', 'https://www.youtube.com/watch?v=hdI2bqOjy3c', '1.5 hours'],
            ['React.js Tutorial', 'Building modern web apps', 'YouTube', 'https://www.youtube.com/watch?v=bMknfKXIFA8', '12 hours'],
            ['Bootstrap Framework', 'Responsive web design', 'YouTube', 'https://www.youtube.com/watch?v=-qfEOE4vtxE', '2 hours']
        ];
    }
    
    // Backend Developer courses
    if (stripos($job_lower, 'backend') !== false || stripos($job_lower, 'flask') !== false || stripos($job_lower, 'python') !== false) {
        return [
            ['Python Programming Basics', 'Python fundamentals', 'Website', 'https://www.python.org/about/gettingstarted/', '2 weeks'],
            ['Flask Web Framework', 'Build web apps with Flask', 'YouTube', 'https://www.youtube.com/watch?v=Z1RJmh_OqeA', '4 hours'],
            ['REST API Development', 'Create REST APIs', 'YouTube', 'https://www.youtube.com/watch?v=GMppyAPbLYk', '3 hours'],
            ['Database Design', 'SQL and database concepts', 'YouTube', 'https://www.youtube.com/watch?v=HXV3zeQKqGY', '4 hours']
        ];
    }
    
    // Default courses
    return [
        ['Programming Fundamentals', 'Basic programming concepts', 'Website', 'https://www.codecademy.com/learn', '2 weeks'],
        ['Web Development Basics', 'Introduction to web development', 'YouTube', 'https://www.youtube.com/watch?v=UB1O30fR-EE', '4 hours'],
        ['Database Fundamentals', 'SQL and database concepts', 'YouTube', 'https://www.youtube.com/watch?v=HXV3zeQKqGY', '4 hours'],
        ['Software Engineering', 'Best practices and methodologies', 'YouTube', 'https://www.youtube.com/watch?v=O753uuutqH8', '3 hours']
    ];
}
?>