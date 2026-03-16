<?php
require_once('db_conn.php');

// Select the database
if (!mysqli_select_db($conn, $dbname)) {
    die("Database selection failed: " . mysqli_error($conn));
}

// Check if table exists already
$table_exists = mysqli_query($conn, "SHOW TABLES LIKE 'job_applications'");
$exists = mysqli_num_rows($table_exists) > 0;

// Create job_applications table if it doesn't exist
$sql = "CREATE TABLE IF NOT EXISTS job_applications (
    id INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
    user_id INT(11) NOT NULL,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    street_address VARCHAR(100) NOT NULL,
    city VARCHAR(50) NOT NULL,
    state VARCHAR(50) NOT NULL,
    postcode VARCHAR(10) NOT NULL,
    cv_file VARCHAR(255) NOT NULL,
    cv_content LONGBLOB,
    cv_type VARCHAR(100) NOT NULL,
    photo_file VARCHAR(255) NOT NULL,
    photo_content LONGBLOB,
    photo_type VARCHAR(100) NOT NULL,
    status VARCHAR(20) DEFAULT 'New',
    application_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if (mysqli_query($conn, $sql)) {
    echo "Table job_applications created or already exists successfully<br>";
    
    // Ensure the necessary columns exist (for migration from older versions)
    if ($exists) {
        $column_check_cv = mysqli_query($conn, "SHOW COLUMNS FROM job_applications LIKE 'cv_content'");
        if (mysqli_num_rows($column_check_cv) == 0) {
            $add_cv_content = "ALTER TABLE job_applications ADD COLUMN cv_content LONGBLOB AFTER cv_file";
            if (mysqli_query($conn, $add_cv_content)) {
                echo "Added cv_content column successfully<br>";
            } else {
                echo "Error adding cv_content column: " . mysqli_error($conn) . "<br>";
            }
        }
        
        $column_check_photo = mysqli_query($conn, "SHOW COLUMNS FROM job_applications LIKE 'photo_content'");
        if (mysqli_num_rows($column_check_photo) == 0) {
            $add_photo_content = "ALTER TABLE job_applications ADD COLUMN photo_content LONGBLOB AFTER photo_file";
            if (mysqli_query($conn, $add_photo_content)) {
                echo "Added photo_content column successfully<br>";
            } else {
                echo "Error adding photo_content column: " . mysqli_error($conn) . "<br>";
            }
        }
        
        // Check for user_id column and update if needed
        $column_check_user_id = mysqli_query($conn, "SHOW COLUMNS FROM job_applications LIKE 'user_id'");
        if (mysqli_num_rows($column_check_user_id) == 0) {
            $add_user_id = "ALTER TABLE job_applications ADD COLUMN user_id INT(11) NOT NULL DEFAULT 1 AFTER id";
            if (mysqli_query($conn, $add_user_id)) {
                echo "Added user_id column successfully<br>";
            } else {
                echo "Error adding user_id column: " . mysqli_error($conn) . "<br>";
            }
        }
    }
    // Add a test record to check if inserts work
    $test_sql = "INSERT INTO job_applications (user_id, first_name, last_name, email, phone, street_address, city, state, postcode, cv_file, cv_content, cv_type, photo_file, photo_content, photo_type) 
                VALUES (1, 'Test', 'User', 'test@example.com', '1234567890', '123 Test St', 'Test City', 'Sarawak', '12345', 'test_cv.pdf', '', 'application/pdf', 'test_photo.jpg', '', 'image/jpeg')";
    
    if (mysqli_query($conn, $test_sql)) {
        echo "Test record inserted successfully<br>";
    } else {
        echo "Error inserting test record: " . mysqli_error($conn) . "<br>";
    }
} else {
    echo "Error creating table: " . mysqli_error($conn);
}

// Note: Connection will be closed by the calling script (setup_database.php)
?>
