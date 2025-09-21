# Career Advisor - Setup Guide

## Prerequisites
- XAMPP/WAMP/LAMP stack
- PHP 7.4 or higher
- MySQL 5.7 or higher
- Google Cloud Account (for AI features)

## Installation Steps

### 1. Clone the Repository
```bash
git clone https://github.com/PAVAN2627/CareerAdvisor.git
cd CareerAdvisor
```

### 2. Database Setup
1. Start XAMPP (Apache + MySQL)
2. Open phpMyAdmin: `http://localhost/phpmyadmin`
3. Import the database schema:
   ```sql
   -- Run the SQL commands from sql/database_schema.sql
   ```

### 3. Configuration Files
1. **Database Configuration:**
   ```bash
   cp config/database.example.php config/database.php
   ```
   Edit `config/database.php` with your database credentials:
   ```php
   private $host = 'localhost';
   private $db_name = 'career_advisor';
   private $username = 'your_username';
   private $password = 'your_password';
   ```

2. **Google Cloud AI Configuration:**
   ```bash
   cp config/google_cloud.example.php config/google_cloud.php
   ```
   Edit `config/google_cloud.php` with your Google AI credentials:
   ```php
   $this->project_id = 'your-project-id';
   $this->api_key = 'your-google-ai-api-key';
   ```

### 4. Google Cloud Setup
1. Create a Google Cloud Project
2. Enable the Vertex AI API
3. Get your API key from Google AI Studio
4. Update the credentials in `config/google_cloud.php`

### 5. File Permissions
Ensure the web server has read/write permissions to the project directory.

### 6. Access the Application
Open your browser and navigate to:
```
http://localhost/CareerAdvisor/views/index.php
```

## Default Login
After setup, you can register a new account or create a test user directly in the database.

## Troubleshooting
- Check Apache and MySQL are running in XAMPP
- Verify database connection in `config/database.php`
- Ensure Google AI API key is valid
- Check PHP error logs for detailed error messages

## Support
For issues and questions, please check the project documentation or create an issue on GitHub.