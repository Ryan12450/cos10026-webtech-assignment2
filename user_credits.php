<?php
    // Page-specific variables
    $pageTitle = 'My Credits - Brew & Go. Coffee';
    $pageDescription = 'Manage your credit balance at Brew & Go. Coffee';
    $loadingText = 'Loading Your Account...';
    
    // Include the header
    include 'includes/header.inc';
    
    // Include the navigation
    include 'includes/nav.inc';

    // Include the loading screen
    include 'includes/loading_screen.inc';

    // Start the session if not already started
    if (session_status() == PHP_SESSION_NONE) {
        session_start();
    }

    // Check if user is logged in
    if (!isset($_SESSION['user_id'])) {
        // Set redirect back to this page after login
        $_SESSION['login_redirect'] = 'user_credits.php';
        header('Location: login.php');
        exit;
    }

    // Include database connection
    require_once 'db_conn.php';

    // Get user information
    $userId = $_SESSION['user_id'];
    $sql = "SELECT firstName, lastName, credit_balance FROM user WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $userId);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    
    if ($row = mysqli_fetch_assoc($result)) {
        $firstName = $row['firstName'];
        $lastName = $row['lastName'];
        $creditBalance = $row['credit_balance'];
    } else {
        // If user not found, redirect to login
        header('Location: logout.php');
        exit;
    }
?>

    <!-- ==== Main Content ==== -->
    <main>
        <?php
            // Banner variables
            $bannerImage = "images/coffee-banner.jpg";
            $bannerTitle = "My Credits";
            $bannerDescription = "Manage your account balance";
            $bannerAlt = "Credits Banner";
            
            // Include the banner
            include 'includes/banner.inc';
        ?>

        <section class="credits-section">
            <div class="credits-container">
                <h2 class="section-title">Credit Balance</h2>
                
                <?php include 'includes/intro_separator.inc'; ?>
                
                <div class="credits-content">
                    <div class="credits-info">
                        <div class="credits-card">
                            <h3>Hello, <?php echo $firstName . ' ' . $lastName; ?>!</h3>
                            <div class="balance-display">
                                <div class="balance-label">Current Balance</div>
                                <div class="balance-amount">RM<?php echo number_format($creditBalance, 2); ?></div>
                            </div>
                            
                            <div class="credits-actions">
                                <h4>Top Up Your Credits</h4>
                                <form action="payment_gateway.php" method="get" class="topup-form">
                                    <div class="topup-options">
                                        <label class="topup-option">
                                            <input type="radio" name="amount" value="30" checked>
                                            <span class="option-card">
                                                <span class="option-amount">RM30</span>
                                            </span>
                                        </label>
                                        <label class="topup-option">
                                            <input type="radio" name="amount" value="50">
                                            <span class="option-card">
                                                <span class="option-amount">RM50</span>
                                            </span>
                                        </label>
                                        <label class="topup-option">
                                            <input type="radio" name="amount" value="100">
                                            <span class="option-card">
                                                <span class="option-amount">RM100</span>
                                            </span>
                                        </label>
                                        <label class="topup-option">
                                            <input type="radio" name="amount" value="200">
                                            <span class="option-card">
                                                <span class="option-amount">RM200</span>
                                            </span>
                                        </label>
                                    </div>
                                    <button type="submit" class="topup-btn">Proceed to Payment</button>
                                </form>
                            </div>
                        </div>
                        
                        <div class="credits-info-card">
                            <h3>About Your Credits</h3>
                            <ul class="credits-info-list">
                                <li><i class="fas fa-info-circle"></i> Credits can be used to purchase coffee and products.</li>
                                <li><i class="fas fa-info-circle"></i> Members enjoy exclusive pricing with credits.</li>
                                <li><i class="fas fa-info-circle"></i> Minimum top-up amount is RM30.</li>
                                <li><i class="fas fa-info-circle"></i> Credits do not expire and are non-refundable.</li>
                                <li><i class="fas fa-info-circle"></i> In case of insufficient balance, you'll need to top-up.</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

<?php
    // Include the scroll to top button
    include 'includes/scroll_top.inc';
    
    // Include the footer
    include 'includes/footer.inc';
?> 