<?php
// Enable strict mysqli error reporting to throw exceptions
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$pageTitle = 'Job Application Confirmation - Brew & Go. Coffee';
$pageDescription = 'Thank you for your job application - Brew & Go. Coffee';
$loadingText = 'Life Begins After Coffee.';

// Start session for file upload status
session_start();

// Include authentication utilities
require_once 'includes/auth.inc.php';

// Check if user is logged in
require_login('login.php');

// Include the header
include 'includes/header.inc';

// Include the navigation
include 'includes/nav.inc';

// Include the loading screen
include 'includes/loading_screen.inc';

require_once('db_conn.php');

// Select the database
if (!mysqli_select_db($conn, $dbname)) {
    die("Database selection failed: " . mysqli_error($conn));
}

$errors = [];
$success = false;

function getUploadErrorMessage($errorCode) {
    switch ($errorCode) {
        case UPLOAD_ERR_INI_SIZE:
            return "The uploaded file exceeds the upload_max_filesize directive in php.ini";
        case UPLOAD_ERR_FORM_SIZE:
            return "The uploaded file exceeds the MAX_FILE_SIZE directive in the HTML form";
        case UPLOAD_ERR_PARTIAL:
            return "The uploaded file was only partially uploaded";
        case UPLOAD_ERR_NO_FILE:
            return "No file was uploaded";
        case UPLOAD_ERR_NO_TMP_DIR:
            return "Missing a temporary folder";
        case UPLOAD_ERR_CANT_WRITE:
            return "Failed to write file to disk";
        case UPLOAD_ERR_EXTENSION:
            return "A PHP extension stopped the file upload";
        default:
            return "Unknown upload error";
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $firstName = trim($_POST["firstName"] ?? "");
    $lastName = trim($_POST["lastName"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $streetAddress = trim($_POST["streetAddress"] ?? "");
    $city = trim($_POST["city"] ?? "");
    $state = trim($_POST["state"] ?? "");
    $postcode = trim($_POST["postcode"] ?? "");
    
    // Get file information
    $cv = isset($_FILES["cv"]) ? $_FILES["cv"] : null;
    $photo = isset($_FILES["photo"]) ? $_FILES["photo"] : null;
    
    // Process CV file
    $cv_filename = "";
    $cv_content = "";
    $cv_type = "";
    if ($cv && isset($cv["error"]) && $cv["error"] == 0) {
        // Get file extension
        $fileExtension = strtolower(pathinfo($cv["name"], PATHINFO_EXTENSION));
        
        // Check file extension
        $allowedExtensions = ["pdf", "doc", "docx"];
        if (!in_array($fileExtension, $allowedExtensions)) {
            $errors[] = "Only PDF and Word documents (.pdf, .doc, .docx) are allowed for CV";
        } else {
            // Store file information for database
            $cv_filename = basename($cv["name"]);
            $cv_type = $cv["type"];
            
            // Read the file content
            $cv_content = file_get_contents($cv["tmp_name"]);
            if ($cv_content === false) {
                $errors[] = "Failed to read CV file content";
                $cv_filename = "";
                $cv_type = "";
                $cv_content = "";
            }
        }
    } else if (isset($cv["error"]) && $cv["error"] != 4) { // Error code 4 means no file was uploaded
        $errors[] = "Error uploading CV: " . getUploadErrorMessage($cv["error"]);
    } else {
        $errors[] = "CV file is required";
    }
    
    // Process photo file
    $photo_filename = "";
    $photo_content = "";
    $photo_type = "";
    if ($photo && isset($photo["error"]) && $photo["error"] == 0) {
        // Get file extension
        $fileExtension = strtolower(pathinfo($photo["name"], PATHINFO_EXTENSION));
        
        // Check file extension and size
        $allowedExtensions = ["jpg", "jpeg", "png", "gif"];
        if (!in_array($fileExtension, $allowedExtensions)) {
            $errors[] = "Only image files (.jpg, .jpeg, .png, .gif) are allowed for Photo";
        } else if ($photo["size"] > 1048576) { // 1MB in bytes
            $errors[] = "Photo must be less than 1MB";
        } else {
            // Store file information for database
            $photo_filename = basename($photo["name"]);
            $photo_type = $photo["type"];
            
            // Read the file content
            $photo_content = file_get_contents($photo["tmp_name"]);
            if ($photo_content === false) {
                $errors[] = "Failed to read photo file content";
                $photo_filename = "";
                $photo_type = "";
                $photo_content = "";
            }
        }
    } else if (isset($photo["error"]) && $photo["error"] != 4) { // Error code 4 means no file was uploaded
        $errors[] = "Error uploading Photo: " . getUploadErrorMessage($photo["error"]);
    } else {
        $errors[] = "Photo file is required";
    }
    
    // If no errors, process the application
    if (empty($errors) && !empty($cv_filename) && !empty($photo_filename)) {
        try {
            // Make sure we have a database connection
            if (!$conn) {
                // This will now throw an exception if mysqli_report is active and connection failed earlier
                // but good to keep a manual check if connection is passed around.
                throw new Exception("Database connection is not available");
            }
            
            // First, verify the job_applications table exists
            $checkTable = mysqli_query($conn, "SHOW TABLES LIKE 'job_applications'");
            if (!$checkTable) {
                throw new Exception("Failed to check if table exists: " . mysqli_error($conn));
            }
            
            if (mysqli_num_rows($checkTable) === 0) {
                // Create the table if it doesn't exist - using BLOBs to store file content
                $createTableSQL = "CREATE TABLE IF NOT EXISTS job_applications (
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
                    cv_type VARCHAR(100) NOT NULL,
                    cv_content MEDIUMBLOB NOT NULL,
                    photo_file VARCHAR(255) NOT NULL,
                    photo_type VARCHAR(100) NOT NULL,
                    photo_content MEDIUMBLOB NOT NULL,
                    status VARCHAR(20) DEFAULT 'New',
                    application_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                )";
                if (!mysqli_query($conn, $createTableSQL)) {
                    throw new Exception("Failed to create applications table: " . mysqli_error($conn));
                }
            } else {
                // Check if the table needs to be altered to add BLOB columns
                $checkColumns = mysqli_query($conn, "SHOW COLUMNS FROM job_applications LIKE 'cv_content'");
                if (mysqli_num_rows($checkColumns) === 0) {
                    // Add the BLOB columns and drop the path columns if they exist
                    $alterTableSQL = "ALTER TABLE job_applications 
                                      ADD COLUMN cv_content MEDIUMBLOB NOT NULL AFTER cv_type,
                                      ADD COLUMN photo_content MEDIUMBLOB NOT NULL AFTER photo_type";
                    if (!mysqli_query($conn, $alterTableSQL)) {
                        throw new Exception("Failed to update table structure: " . mysqli_error($conn));
                    }
                    
                    // Check if path columns exist and drop them
                    $checkPathColumns = mysqli_query($conn, "SHOW COLUMNS FROM job_applications LIKE 'cv_path'");
                    if (mysqli_num_rows($checkPathColumns) > 0) {
                        $dropPathColumnsSQL = "ALTER TABLE job_applications 
                                               DROP COLUMN cv_path,
                                               DROP COLUMN photo_path";
                        if (!mysqli_query($conn, $dropPathColumnsSQL)) {
                            throw new Exception("Failed to drop path columns: " . mysqli_error($conn));
                        }
                    }
                }
            }
            
            // Get the current logged in user's ID
            $user_id = $_SESSION['user_id'];
            
            // Insert the application data with file content as BLOBs
            $stmt = mysqli_prepare($conn, "INSERT INTO job_applications 
                                          (user_id, first_name, last_name, email, phone, street_address, 
                                           city, state, postcode, cv_file, cv_type, cv_content, 
                                           photo_file, photo_type, photo_content, status) 
                                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'New')");
            
            if (!$stmt) {
                throw new Exception("Failed to prepare statement: " . mysqli_error($conn));
            }
            
            mysqli_stmt_bind_param($stmt, 'issssssssssssss', 
                $user_id, $firstName, $lastName, $email, $phone, 
                $streetAddress, $city, $state, $postcode, 
                $cv_filename, $cv_type, $cv_content,
                $photo_filename, $photo_type, $photo_content
            );
            
            if (mysqli_stmt_execute($stmt)) {
                $success = true;
                $application_id = mysqli_insert_id($conn);
            } else {
                throw new Exception("Failed to save application: " . mysqli_stmt_error($stmt));
            }
            
            mysqli_stmt_close($stmt);
            
        } catch (Exception $e) {
            $errors[] = $e->getMessage();
            // No need to clean up files as they are stored in the database
        }
    } else if (empty($errors)) {
        // If no other errors but files are missing
        if (empty($cv_filename)) {
            $errors[] = "CV upload is required";
        }
        if (empty($photo_filename)) {
            $errors[] = "Photo upload is required";
        }
    }
}
?>

<!-- ==== Main Content ==== -->
<main>
    <?php
        // Banner variables
        $bannerImage = "images/coffee-banner.jpg";
        $bannerTitle = "Application Status";
        $bannerDescription = "Your Coffee Career Journey";
        $bannerAlt = "Coffee Application Status Banner";
        
        // Include the banner
        include 'includes/banner.inc';
    ?>

    <!-- == Confirmation Section == -->
    <section class="registration-section">
        <div class="registration-container">
            <h2 class="section-title">Application Status</h2>
            
            <?php include 'includes/intro_separator.inc'; ?>
            
            <div class="registration-content">
                <?php if ($success): ?>
                    <div class="benefits-card">
                        <div class="success-message">
                            <i class="fas fa-check-circle"></i>
                            <h3 class="benefits-title">Thank You for Your Application!</h3>
                            <p>Your job application has been successfully submitted. Our HR team will review your application and contact you soon.</p>
                            <div class="application-details">
                                <h3>Application Details:</h3>
                                <div>
                                    <p><strong>Name:</strong> <?php echo htmlspecialchars($firstName . ' ' . $lastName); ?></p>
                                    <p><strong>Email:</strong> <?php echo htmlspecialchars($email); ?></p>
                                    <p><strong>Phone:</strong> <?php echo htmlspecialchars($phone); ?></p>
                                    <p><strong>Address:</strong> <?php echo htmlspecialchars($streetAddress . ', ' . $city . ', ' . $state . ' ' . $postcode); ?></p>
                                    <p><strong>Files Submitted:</strong><br>CV: <?php echo htmlspecialchars($cv_filename); ?><br>Photo: <?php echo htmlspecialchars($photo_filename); ?></p>
                                </div>
                            </div>
                            <div class="button-group">
                                <a href="index.php" class="cta-button">Return to Home</a>
                            </div>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="benefits-card">
                        <div class="error-message">
                            <i class="fas fa-exclamation-triangle"></i>
                            <h3 class="benefits-title">Oops! Something Went Wrong</h3>
                            <?php if (!empty($errors)): ?>
                                <div class="error-list">
                                    <?php foreach ($errors as $error): ?>
                                        <div class="error-item"><?php echo htmlspecialchars($error); ?></div>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                            <div class="button-group">
                                <a href="joinus.php" class="cta-button">Try Again</a>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>
    <!-- == End Confirmation Section == -->
</main>
<!-- ==== End Main Content ==== -->

<?php
    // Include the scroll to top button
    include 'includes/scroll_top.inc';
    
    // Include the footer
    include 'includes/footer.inc';
?>
