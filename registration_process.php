<?php
session_start();
require_once 'db_conn.php';

// Defining constants
define('MIN_LOGIN_ID_LENGTH', 3);
define('MAX_LOGIN_ID_LENGTH', 10);
define('MIN_PASSWORD_LENGTH', 8);
define('MAX_PASSWORD_LENGTH', 25);

$pageTitle = 'Membership Registration Confirmation - Brew & Go. Coffee';
$pageDescription = 'Thank you for registering with Brew & Go. Coffee';
$loadingText = 'Every Cup Tells a Story.';

require_once('includes/header.inc');

// Include the navigation
include 'includes/nav.inc';

// Include the loading screen
include 'includes/loading_screen.inc';

$errors = [];
$success = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data
    $firstName = sanitize_input($_POST["firstName"]);
    $lastName = sanitize_input($_POST["lastName"]);
    $email = sanitize_input($_POST["email"]);
    $phone = sanitize_input($_POST["phone"]);
    $loginId = sanitize_input($_POST["loginId"]);
    $password = sanitize_input($_POST["password"]);
    $confirmPassword = isset($_POST["confirmPassword"]) ? sanitize_input($_POST["confirmPassword"]) : '';
    $terms = isset($_POST["terms"]) ? 1 : 0;
    
    // Debug: Log form data (remove in production)
    error_log("Registration attempt - First Name: $firstName, Last Name: $lastName, Email: $email, Login ID: $loginId");
    
    // Validate form data
    $errors = [];
    
    // Validate first name (only letters, max 25 characters)
    if (empty($firstName) || !preg_match("/^[a-zA-Z ]{1,25}$/", $firstName)) {
        $errors[] = "First name must contain only letters (maximum 25 characters).";
    }
    
    // Validate last name (only letters, max 25 characters)
    if (empty($lastName) || !preg_match("/^[a-zA-Z ]{1,25}$/", $lastName)) {
        $errors[] = "Last name must contain only letters (maximum 25 characters).";
    }
    
    // Validate email
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please enter a valid email address.";
    } else {
        // Check if email already exists
        $check_email = "SELECT * FROM user WHERE email = ?";
        $stmt = mysqli_prepare($conn, $check_email);
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        
        if (mysqli_num_rows($result) > 0) {
            $errors[] = "Email address is already registered.";
        }
    }
    
    // Validate phone number (optional, but if provided, must be 10 digits)
    if (!empty($phone) && !preg_match("/^[0-9]{10}$/", $phone)) {
        $errors[] = "Phone number must be exactly 10 digits.";
    }
    
    // Validate login ID (only letters, 3-10 characters)
    if (empty($loginId) || !preg_match("/^[a-zA-Z]{" . MIN_LOGIN_ID_LENGTH . "," . MAX_LOGIN_ID_LENGTH . "}$/", $loginId)) {
        $errors[] = "Login ID must contain only letters (between " . MIN_LOGIN_ID_LENGTH . " and " . MAX_LOGIN_ID_LENGTH . " characters).";
    } else {
        // Check if login ID already exists
        $check_loginId = "SELECT * FROM user WHERE loginId = ?";
        $stmt = mysqli_prepare($conn, $check_loginId);
        mysqli_stmt_bind_param($stmt, "s", $loginId);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        
        if (mysqli_num_rows($result) > 0) {
            $errors[] = "Login ID is already taken. Please choose another.";
        }
    }
    
    // Validate password (only letters, 3-25 characters)
    if (empty($password) || !preg_match("/^[a-zA-Z]{" . MIN_PASSWORD_LENGTH . "," . MAX_PASSWORD_LENGTH . "}$/", $password)) {
        $errors[] = "Password must contain only letters (between " . MIN_PASSWORD_LENGTH . " and " . MAX_PASSWORD_LENGTH . " characters).";
    }
    
    // Validate password confirmation
    if ($password !== $confirmPassword) {
        $errors[] = "Passwords do not match.";
    }
    
    // Check terms acceptance
    if (!$terms) {
        $errors[] = "You must accept the terms and conditions.";
    }
    
    // If there are validation errors, store them in session and redirect back to registration form
    if (!empty($errors)) {
        $_SESSION['registration_errors'] = $errors;
        $_SESSION['registration_form_data'] = [
            'firstName' => $firstName,
            'lastName' => $lastName,
            'email' => $email,
            'phone' => $phone,
            'loginId' => $loginId
        ];
        header("Location: registration.php");
        exit();
    }
    
    // If validation passes, insert new user into database
    $phone = empty($phone) ? NULL : $phone; // Handle empty phone number
    $insert_sql = "INSERT INTO user (firstName, lastName, email, phone, loginId, password, terms, registration_date) 
                   VALUES (?, ?, ?, ?, ?, ?, ?, NOW())";
    
    $stmt = mysqli_prepare($conn, $insert_sql);
    mysqli_stmt_bind_param($stmt, "ssssssi", $firstName, $lastName, $email, $phone, $loginId, $password, $terms);
    
    if (mysqli_stmt_execute($stmt)) {
        // Registration successful
        $new_user_id = mysqli_insert_id($conn);
        $success = true;
        
        // Debug: Log successful registration
        error_log("Registration successful for user: $loginId with ID: $new_user_id");
    } else {
        // If registration fails, store error and redirect back to registration form
        $error_message = "Registration failed: " . mysqli_error($conn);
        error_log("Registration failed for user $loginId: " . mysqli_error($conn));
        $_SESSION['registration_errors'] = [$error_message];
        header("Location: registration.php");
        exit();
    }
} else {
    // If not a POST request, redirect to registration form
    header("Location: registration.php");
    exit();
}
?>

<!-- ==== Main Content ==== -->
<main>
    <?php
        // Banner variables
        $bannerImage = "images/coffee-banner.jpg";
        $bannerTitle = "Registration Status";
        $bannerDescription = "Welcome to Brew & Go. Coffee";
        $bannerAlt = "Coffee Registration Status Banner";
        
        // Include the banner
        include 'includes/banner.inc';
    ?>

    <section class="confirmation-section">
        <div class="container">
            <div class="confirmation-content">
                <?php if ($success): ?>
                    <div class="success-message">
                        <i class="fas fa-check-circle"></i>
                        <h2>Welcome to Brew & Go. Coffee Membership!</h2>
                        <p>Your registration has been successfully processed. You can now enjoy all the benefits of being a premium member.</p>
                        <div class="membership-details">
                            <h3>Your Membership Details:</h3>
                            <div class="details-list">
                                <div class="detail-item"><strong>Name:</strong> <?php echo htmlspecialchars($firstName . ' ' . $lastName); ?></div>
                                <div class="detail-item"><strong>Email:</strong> <?php echo htmlspecialchars($email); ?></div>
                                <div class="detail-item"><strong>Login ID:</strong> <?php echo htmlspecialchars($loginId); ?></div>
                            </div>
                        </div>
                        <div class="next-steps">
                            <h3>Next Steps:</h3>
                            <p>You can now log in to your account using your login ID and password.</p>
                        </div>
                        <div class="button-group">
                            <a href="login.php" class="cta-button cta-button-gradient">LOGIN</a>
                            <a href="index.php" class="secondary-button">Return to Home</a>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="error-message">
                        <i class="fas fa-exclamation-triangle"></i>
                        <h2>Registration Failed</h2>
                        <?php if (!empty($errors)): ?>
                            <div class="error-list">
                                <?php foreach ($errors as $error): ?>
                                    <div class="error-item"><?php echo htmlspecialchars($error); ?></div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                        <a href="registration.php" class="cta-button">Try Again</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>
</main>
<!-- ==== End Main Content ==== -->

<?php 
    // Include the scroll to top button
    include 'includes/scroll_top.inc';
    
    require_once('includes/footer.inc'); 
?>
