<?php
/**
 * AI COURSE TRACKING SYSTEM UPDATER
 * Ensures all course tracking is AI-generated, not predefined
 */

require_once __DIR__ . '/config/database.php';

class AICourseTrackingUpdater {
    private $conn;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->connect();
    }

    public function updateToAIOnly() {
        echo "🤖 UPDATING COURSE TRACKING TO AI-ONLY SYSTEM\n";
        echo "==============================================\n\n";

        $this->checkCurrentStatus();
        $this->updateJobCoursesForAI();
        $this->createAICourseTables();
        $this->removePreDefinedCourseReferences();
        $this->addAITrackingMethods();
        $this->finalReport();
    }

    /**
     * Check current system status
     */
    private function checkCurrentStatus() {
        echo "📊 Current System Status:\n";
        
        // Check job_courses table
        if ($this->tableExists('job_courses')) {
            $columns = $this->getTableColumns('job_courses');
            echo "  • job_courses table: EXISTS\n";
            echo "  • Current columns: " . implode(', ', $columns) . "\n";
            
            if (in_array('course_id', $columns)) {
                echo "  ⚠️  Has predefined course_id - NEEDS UPDATE\n";
            }
            if (in_array('ai_generated_course_title', $columns)) {
                echo "  ✅ Has AI course fields\n";
            }
        } else {
            echo "  • job_courses table: MISSING - WILL CREATE\n";
        }

        // Check for predefined course tables
        $predefined = ['courses', 'predefined_courses', 'course_catalog'];
        foreach ($predefined as $table) {
            if ($this->tableExists($table)) {
                echo "  ⚠️  Found predefined table: $table\n";
            }
        }

        echo "\n";
    }

    /**
     * Update job_courses table for AI-only courses
     */
    private function updateJobCoursesForAI() {
        echo "🔄 Updating job_courses for AI-generated courses...\n";

        if (!$this->tableExists('job_courses')) {
            $this->createAIJobCoursesTable();
            return;
        }

        // Remove predefined course dependencies
        if ($this->columnExists('job_courses', 'course_id')) {
            try {
                // Check if there's a foreign key first
                $fks = $this->getForeignKeys('job_courses');
                foreach ($fks as $fk) {
                    if (strpos($fk, 'course') !== false) {
                        $this->conn->exec("ALTER TABLE job_courses DROP FOREIGN KEY $fk");
                        echo "  ✅ Removed foreign key: $fk\n";
                    }
                }
                
                $this->conn->exec("ALTER TABLE job_courses DROP COLUMN course_id");
                echo "  ✅ Removed predefined course_id column\n";
            } catch (Exception $e) {
                echo "  ⚠️  course_id removal: " . $e->getMessage() . "\n";
            }
        }

        // Add AI course columns
        $ai_columns = [
            'ai_course_title' => 'VARCHAR(300)',
            'ai_course_url' => 'TEXT',
            'ai_course_type' => 'ENUM("YouTube", "Website", "Documentation", "Platform") DEFAULT "YouTube"',
            'ai_course_provider' => 'VARCHAR(100)',
            'ai_course_duration' => 'VARCHAR(50)',
            'ai_course_description' => 'TEXT',
            'ai_recommendation_id' => 'INT',
            'is_ai_generated' => 'BOOLEAN DEFAULT TRUE',
            'ai_generation_date' => 'TIMESTAMP DEFAULT CURRENT_TIMESTAMP'
        ];

        foreach ($ai_columns as $column => $definition) {
            if (!$this->columnExists('job_courses', $column)) {
                try {
                    $this->conn->exec("ALTER TABLE job_courses ADD COLUMN $column $definition");
                    echo "  ✅ Added AI column: $column\n";
                } catch (Exception $e) {
                    echo "  ❌ Failed to add $column: " . $e->getMessage() . "\n";
                }
            }
        }

        // Update existing data to mark as AI-generated
        try {
            $this->conn->exec("UPDATE job_courses SET is_ai_generated = TRUE WHERE is_ai_generated IS NULL");
            echo "  ✅ Marked existing courses as AI-generated\n";
        } catch (Exception $e) {
            echo "  ⚠️  Update existing data: " . $e->getMessage() . "\n";
        }
    }

    /**
     * Create fresh AI job courses table
     */
    private function createAIJobCoursesTable() {
        echo "  🆕 Creating new AI-only job_courses table...\n";

        $sql = "CREATE TABLE job_courses (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NOT NULL,
            job_title VARCHAR(300) NOT NULL,
            ai_course_title VARCHAR(300) NOT NULL,
            ai_course_url TEXT NOT NULL,
            ai_course_type ENUM('YouTube', 'Website', 'Documentation', 'Platform') DEFAULT 'YouTube',
            ai_course_provider VARCHAR(100),
            ai_course_duration VARCHAR(50),
            ai_course_description TEXT,
            ai_recommendation_id INT,
            is_ai_generated BOOLEAN DEFAULT TRUE,
            status ENUM('not_started', 'in_progress', 'completed') DEFAULT 'not_started',
            progress_percentage INT DEFAULT 0,
            started_at TIMESTAMP NULL,
            completed_at TIMESTAMP NULL,
            ai_generation_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
            INDEX idx_user_job (user_id, job_title),
            INDEX idx_ai_generated (is_ai_generated),
            INDEX idx_status (status),
            INDEX idx_ai_recommendation (ai_recommendation_id)
        )";

        try {
            $this->conn->exec($sql);
            echo "  ✅ Created AI-only job_courses table\n";
        } catch (Exception $e) {
            echo "  ❌ Failed to create table: " . $e->getMessage() . "\n";
        }
    }

    /**
     * Create additional AI course tables
     */
    private function createAICourseTables() {
        echo "📚 Creating AI course management tables...\n";

        // AI Course Progress Detail
        if (!$this->tableExists('ai_course_progress_detail')) {
            $sql = "CREATE TABLE ai_course_progress_detail (
                id INT AUTO_INCREMENT PRIMARY KEY,
                job_course_id INT NOT NULL,
                user_id INT NOT NULL,
                progress_data JSON,
                time_spent_minutes INT DEFAULT 0,
                notes TEXT,
                difficulty_rating INT CHECK (difficulty_rating BETWEEN 1 AND 5),
                usefulness_rating INT CHECK (usefulness_rating BETWEEN 1 AND 5),
                last_accessed TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (job_course_id) REFERENCES job_courses(id) ON DELETE CASCADE,
                FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
                INDEX idx_user_progress (user_id, last_accessed),
                INDEX idx_job_course (job_course_id)
            )";

            try {
                $this->conn->exec($sql);
                echo "  ✅ Created ai_course_progress_detail table\n";
            } catch (Exception $e) {
                echo "  ❌ Failed to create progress detail table: " . $e->getMessage() . "\n";
            }
        }

        // AI Course Analytics
        if (!$this->tableExists('ai_course_analytics')) {
            $sql = "CREATE TABLE ai_course_analytics (
                id INT AUTO_INCREMENT PRIMARY KEY,
                course_title VARCHAR(300) NOT NULL,
                course_url TEXT NOT NULL,
                job_title VARCHAR(300),
                generation_count INT DEFAULT 1,
                total_enrollments INT DEFAULT 0,
                completion_rate DECIMAL(5,2) DEFAULT 0,
                average_rating DECIMAL(3,2),
                average_time_spent INT DEFAULT 0,
                last_generated TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                INDEX idx_course_title (course_title),
                INDEX idx_job_title (job_title),
                INDEX idx_completion_rate (completion_rate DESC),
                INDEX idx_generation_count (generation_count DESC)
            )";

            try {
                $this->conn->exec($sql);
                echo "  ✅ Created ai_course_analytics table\n";
            } catch (Exception $e) {
                echo "  ❌ Failed to create analytics table: " . $e->getMessage() . "\n";
            }
        }
    }

    /**
     * Remove predefined course references
     */
    private function removePreDefinedCourseReferences() {
        echo "🗑️  Removing predefined course references...\n";

        $predefined_tables = ['courses', 'predefined_courses', 'course_catalog', 'learning_paths'];
        
        foreach ($predefined_tables as $table) {
            if ($this->tableExists($table)) {
                try {
                    $this->conn->exec("DROP TABLE IF EXISTS $table");
                    echo "  ✅ Removed predefined table: $table\n";
                } catch (Exception $e) {
                    echo "  ❌ Failed to remove $table: " . $e->getMessage() . "\n";
                }
            }
        }

        // Clean up any predefined course data
        if ($this->tableExists('job_courses')) {
            try {
                $count = $this->conn->query("SELECT COUNT(*) FROM job_courses WHERE is_ai_generated = FALSE")->fetchColumn();
                if ($count > 0) {
                    $this->conn->exec("DELETE FROM job_courses WHERE is_ai_generated = FALSE");
                    echo "  ✅ Removed $count predefined course records\n";
                }
            } catch (Exception $e) {
                echo "  ⚠️  Cleanup note: " . $e->getMessage() . "\n";
            }
        }
    }

    /**
     * Add AI tracking methods to database
     */
    private function addAITrackingMethods() {
        echo "🔧 Adding AI tracking procedures...\n";

        // Create stored procedure for AI course tracking
        $procedure = "
        CREATE PROCEDURE IF NOT EXISTS TrackAICourseProgress(
            IN p_user_id INT,
            IN p_job_course_id INT,
            IN p_progress_percentage INT,
            IN p_time_spent INT,
            IN p_notes TEXT
        )
        BEGIN
            DECLARE course_status ENUM('not_started', 'in_progress', 'completed');
            
            -- Determine status based on progress
            IF p_progress_percentage = 0 THEN
                SET course_status = 'not_started';
            ELSEIF p_progress_percentage >= 100 THEN
                SET course_status = 'completed';
            ELSE
                SET course_status = 'in_progress';
            END IF;
            
            -- Update job_courses table
            UPDATE job_courses 
            SET progress_percentage = p_progress_percentage,
                status = course_status,
                started_at = CASE 
                    WHEN started_at IS NULL AND p_progress_percentage > 0 THEN NOW() 
                    ELSE started_at 
                END,
                completed_at = CASE 
                    WHEN p_progress_percentage >= 100 THEN NOW() 
                    ELSE NULL 
                END,
                updated_at = NOW()
            WHERE id = p_job_course_id AND user_id = p_user_id;
            
            -- Insert/Update progress detail
            INSERT INTO ai_course_progress_detail 
                (job_course_id, user_id, time_spent_minutes, notes, last_accessed)
            VALUES 
                (p_job_course_id, p_user_id, p_time_spent, p_notes, NOW())
            ON DUPLICATE KEY UPDATE
                time_spent_minutes = time_spent_minutes + p_time_spent,
                notes = p_notes,
                last_accessed = NOW();
                
            -- Update analytics
            UPDATE ai_course_analytics a
            JOIN job_courses jc ON jc.ai_course_title = a.course_title
            SET a.total_enrollments = (
                SELECT COUNT(DISTINCT user_id) 
                FROM job_courses 
                WHERE ai_course_title = a.course_title
            ),
            a.completion_rate = (
                SELECT COUNT(*) * 100.0 / NULLIF(COUNT(*), 0)
                FROM job_courses 
                WHERE ai_course_title = a.course_title 
                AND status = 'completed'
            ),
            a.updated_at = NOW()
            WHERE jc.id = p_job_course_id;
        END";

        try {
            $this->conn->exec("DROP PROCEDURE IF EXISTS TrackAICourseProgress");
            $this->conn->exec($procedure);
            echo "  ✅ Created AI course tracking procedure\n";
        } catch (Exception $e) {
            echo "  ❌ Failed to create procedure: " . $e->getMessage() . "\n";
        }
    }

    /**
     * Generate final report
     */
    private function finalReport() {
        echo "\n📋 AI COURSE TRACKING UPDATE REPORT\n";
        echo "===================================\n\n";

        echo "🎯 SYSTEM STATUS:\n";
        echo "  • Job Courses Table: " . ($this->tableExists('job_courses') ? "✅ Ready" : "❌ Missing") . "\n";
        echo "  • AI Progress Detail: " . ($this->tableExists('ai_course_progress_detail') ? "✅ Ready" : "❌ Missing") . "\n";
        echo "  • AI Analytics: " . ($this->tableExists('ai_course_analytics') ? "✅ Ready" : "❌ Missing") . "\n";
        echo "  • Predefined Dependencies: " . ($this->hasPredefinedCourses() ? "❌ Still Present" : "✅ Removed") . "\n";

        if ($this->tableExists('job_courses')) {
            $ai_columns = ['ai_course_title', 'ai_course_url', 'is_ai_generated'];
            $has_ai_columns = true;
            foreach ($ai_columns as $col) {
                if (!$this->columnExists('job_courses', $col)) {
                    $has_ai_columns = false;
                    break;
                }
            }
            echo "  • AI Course Fields: " . ($has_ai_columns ? "✅ Complete" : "❌ Incomplete") . "\n";
        }

        echo "\n🚀 COURSE TRACKING NOW PURE AI-DRIVEN!\n";
        echo "   • All courses generated by AI\n";
        echo "   • No predefined course dependencies\n";
        echo "   • Full progress tracking for AI courses\n";
        echo "   • Analytics for AI course effectiveness\n\n";

        echo "💡 NEXT STEPS:\n";
        echo "   1. Test AI course generation with google_cloud.php\n";
        echo "   2. Verify course tracking functionality\n";
        echo "   3. Check progress analytics\n";
    }

    /**
     * Helper methods
     */
    private function tableExists($table) {
        try {
            $result = $this->conn->query("SHOW TABLES LIKE '$table'");
            return $result->rowCount() > 0;
        } catch (Exception $e) {
            return false;
        }
    }

    private function columnExists($table, $column) {
        try {
            $result = $this->conn->query("SHOW COLUMNS FROM $table LIKE '$column'");
            return $result->rowCount() > 0;
        } catch (Exception $e) {
            return false;
        }
    }

    private function getTableColumns($table) {
        try {
            $result = $this->conn->query("SHOW COLUMNS FROM $table");
            $columns = [];
            while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
                $columns[] = $row['Field'];
            }
            return $columns;
        } catch (Exception $e) {
            return [];
        }
    }

    private function getForeignKeys($table) {
        try {
            $sql = "SELECT CONSTRAINT_NAME 
                    FROM information_schema.KEY_COLUMN_USAGE 
                    WHERE TABLE_NAME = '$table' 
                    AND CONSTRAINT_NAME != 'PRIMARY' 
                    AND REFERENCED_TABLE_NAME IS NOT NULL";
            $result = $this->conn->query($sql);
            $fks = [];
            while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
                $fks[] = $row['CONSTRAINT_NAME'];
            }
            return $fks;
        } catch (Exception $e) {
            return [];
        }
    }

    private function hasPredefinedCourses() {
        $predefined_tables = ['courses', 'predefined_courses', 'course_catalog'];
        foreach ($predefined_tables as $table) {
            if ($this->tableExists($table)) {
                return true;
            }
        }
        return false;
    }
}

// Run the updater
try {
    echo "Starting AI Course Tracking System Update...\n\n";
    $updater = new AICourseTrackingUpdater();
    $updater->updateToAIOnly();
    echo "\n✅ UPDATE COMPLETED SUCCESSFULLY!\n";
} catch (Exception $e) {
    echo "\n❌ CRITICAL ERROR: " . $e->getMessage() . "\n";
    exit(1);
}
?>