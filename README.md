# Career & Skills Advisor Platform

A PHP-based web platform that helps Indian students discover career paths using AI-powered recommendations.

## Features

- 🎯 **Skill Assessment**: Comprehensive aptitude and personality tests
- 🤖 **AI Recommendations**: Google Cloud Vertex AI powered career suggestions
- 📚 **Learning Roadmaps**: Personalized course recommendations
- 📈 **Progress Tracking**: Monitor skill development
- 👥 **Multi-role Support**: Students, counselors, and admins

## Technology Stack

- **Backend**: PHP (Core PHP)
- **Database**: MySQL
- **Frontend**: HTML, CSS, JavaScript, Bootstrap 5
- **AI**: Google Cloud Vertex AI
- **Server**: Apache (XAMPP)

## Installation

### Prerequisites
- XAMPP/WAMP/LAMP stack
- PHP 7.4+
- MySQL 5.7+
- Google Cloud Account (for AI features)

### Setup Steps

1. **Clone/Download** the project to your XAMPP htdocs folder:
   ```
   c:\xampp\htdocs\CareerAdvisor\
   ```

2. **Database Setup**:
   - Start XAMPP (Apache + MySQL)
   - Open phpMyAdmin (http://localhost/phpmyadmin)
   - Import the database schema:
     ```sql
     -- Run the SQL commands from sql/schema.sql
     ```

3. **Configuration**:
   - Update database credentials in `config/database.php`
   - Configure Google Cloud settings in `config/google_cloud.php`

4. **Access the Application**:
   - Open: http://localhost/CareerAdvisor/views/index.php

## Project Structure

```
CareerAdvisor/
├── config/
│   ├── database.php          # Database configuration
│   └── google_cloud.php      # Google Cloud AI setup
├── models/
│   ├── User.php              # User authentication & profile
│   ├── Assessment.php        # Skills assessment logic
│   └── AIRecommendation.php  # AI recommendations
├── controllers/
│   ├── AuthController.php    # Login/register handling
│   └── AssessmentController.php # Assessment processing
├── views/
│   ├── index.php             # Landing page
│   ├── login.php             # User login
│   ├── register.php          # User registration
│   ├── dashboard.php         # Main dashboard
│   ├── assessment.php        # Skills assessment form
│   └── recommendations.php   # Career recommendations
├── assets/
│   └── css/style.css         # Custom styles
└── sql/
    └── schema.sql            # Database schema
```

## Usage Workflow

1. **Registration**: Students/counselors create accounts
2. **Assessment**: Complete skills and aptitude tests
3. **AI Analysis**: System generates career recommendations
4. **Roadmap**: View personalized learning paths
5. **Progress**: Track skill development over time

## Google Cloud Integration

### Setup Vertex AI:
1. Create Google Cloud Project
2. Enable Vertex AI API
3. Create service account with AI Platform permissions
4. Update credentials in `config/google_cloud.php`

### API Integration:
- The `GoogleCloudAI` class handles Vertex AI communication
- Modify `callVertexAIAPI()` method for production use
- Currently uses mock data for demonstration

## Database Schema

### Key Tables:
- `users`: Student/counselor profiles
- `assessments`: Skills and aptitude test results
- `career_paths`: Available career options
- `ai_recommendations`: AI-generated suggestions
- `user_progress`: Skill development tracking

## Customization

### Adding New Career Paths:
```sql
INSERT INTO career_paths (title, description, required_skills, salary_range) 
VALUES ('New Career', 'Description', 'Skill1,Skill2', '5-10 LPA');
```

### Modifying Assessment:
- Edit `views/assessment.php` for new questions
- Update scoring logic in JavaScript section
- Modify `AssessmentController.php` for processing

## Security Features

- Password hashing with PHP's `password_hash()`
- SQL injection prevention with prepared statements
- Session-based authentication
- Input validation and sanitization

## Future Enhancements

- [ ] Real-time chat with AI counselor
- [ ] Integration with job portals
- [ ] Mobile app development
- [ ] Advanced analytics dashboard
- [ ] Certification tracking
- [ ] Peer comparison features

## Support

For issues and questions:
1. Check the database connection in `config/database.php`
2. Verify XAMPP services are running
3. Review PHP error logs
4. Ensure proper file permissions

## License

This project is for educational purposes. Modify as needed for your requirements.