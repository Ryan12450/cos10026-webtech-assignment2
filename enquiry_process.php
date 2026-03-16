<?php
$pageTitle = 'Enquiry Confirmation - Brew & Go. Coffee';
$pageDescription = 'Thank you for your enquiry - Brew & Go. Coffee';
$loadingText = 'Every Cup Tells a Story.';

// Include the header
include 'includes/header.inc';

// Include the navigation
include 'includes/nav.inc';

// Include the loading screen
include 'includes/loading_screen.inc';

require_once('includes/database.inc');
require_once('includes/anti_spam.inc.php');

$errors = [];
$success = false;

// Check if the user's IP is blocked
$block_time = is_ip_blocked();
if ($block_time !== false) {
    $errors[] = "Your access has been temporarily restricted due to unusual activity. Please try again in $block_time minute" . ($block_time > 1 ? 's' : '') . ".";
} else if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $firstName = trim($_POST["firstName"] ?? "");
    $lastName = trim($_POST["lastName"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $streetAddress = trim($_POST["streetAddress"] ?? "");
    $city = trim($_POST["city"] ?? "");
    $state = trim($_POST["state"] ?? "");
    $postcode = trim($_POST["postcode"] ?? "");
    $enquiryType = trim($_POST["enquiryType"] ?? "");
    $message = trim($_POST["message"] ?? "");

    if (empty($firstName)) {
        $errors[] = "First name is required";
    } elseif (!preg_match("/^[a-zA-Z ]{1,30}$/", $firstName)) {
        $errors[] = "First name must contain only alphabets and be less than 30 characters";
    }

    if (empty($lastName)) {
        $errors[] = "Last name is required";
    } elseif (!preg_match("/^[a-zA-Z ]{1,30}$/", $lastName)) {
        $errors[] = "Last name must contain only alphabets and be less than 30 characters";
    }

    if (empty($email)) {
        $errors[] = "Email is required";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please enter a valid email address";
    }

    if (empty($phone)) {
        $errors[] = "Phone number is required";
    } elseif (!preg_match("/^[0-9]{10}$/", $phone)) {
        $errors[] = "Please enter a valid 10-digit phone number";
    }

    if (empty($streetAddress)) {
        $errors[] = "Street address is required";
    }

    if (empty($city)) {
        $errors[] = "City is required";
    }

    if (empty($state)) {
        $errors[] = "State is required";
    }

    if (empty($postcode)) {
        $errors[] = "Postcode is required";
    } elseif (!preg_match("/^[0-9]{5}$/", $postcode)) {
        $errors[] = "Please enter a valid 5-digit postcode";
    }

    if (empty($enquiryType)) {
        $errors[] = "Enquiry type is required";
    }

    if (empty($message)) {
        $errors[] = "Message is required";
    }

    // Record the submission attempt
    record_attempt();

    if (empty($errors)) {
        try {
            $stmt = $conn->prepare("INSERT INTO enquiry (firstName, lastName, email, phone, streetAddress, city, state, postcode, enquiryType, message) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("ssssssssss", $firstName, $lastName, $email, $phone, $streetAddress, $city, $state, $postcode, $enquiryType, $message);
            
            if ($stmt->execute()) {
                $success = true;
            } else {
                $errors[] = "Error: " . $stmt->error;
            }
            
            $stmt->close();
        } catch (Exception $e) {
            $errors[] = "An error occurred: " . $e->getMessage();
        }
    }
}
?>

<!-- ==== Main Content ==== -->
<main>
    <?php
        // Banner variables
        $bannerImage = "images/coffee-banner.jpg";
        $bannerTitle = "Enquiry Status";
        $bannerDescription = "We Value Your Questions";
        $bannerAlt = "Coffee Enquiry Status Banner";
        
        // Include the banner
        include 'includes/banner.inc';
    ?>

    <!-- == Confirmation Section == -->
    <section class="confirmation-section">
        <div class="container">
            <div class="confirmation-content">
                <?php if ($success): ?>
                    <div class="success-message">
                        <i class="fas fa-check-circle"></i>
                        <h2>Thank You for Your Enquiry!</h2>
                        <p>Your enquiry has been successfully submitted. Our team will contact you shortly.</p>
                        <div class="membership-details">
                            <h3>Enquiry Details:</h3>
                            <div class="details-list">
                                <p><strong>Name:</strong> <?php echo htmlspecialchars($firstName . ' ' . $lastName); ?></p>
                                <p><strong>Email:</strong> <?php echo htmlspecialchars($email); ?></p>
                                <p><strong>Phone:</strong> <?php echo htmlspecialchars($phone); ?></p>
                                <p><strong>Enquiry Type:</strong> <?php echo htmlspecialchars($enquiryType); ?></p>
                            </div>
                        </div>
                        <div class="button-group">
                            <a href="index.php" class="cta-button">Return to Home</a>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="error-message">
                        <i class="fas fa-exclamation-triangle"></i>
                        <h2>Oops! Something Went Wrong</h2>
                        <?php if (!empty($errors)): ?>
                            <div class="error-list">
                                <?php foreach ($errors as $error): ?>
                                    <div class="error-item"><?php echo htmlspecialchars($error); ?></div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                        <a href="enquiry.php" class="cta-button">Try Again</a>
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
