<?php
    // Page-specific variables
    $pageTitle = 'Payment Gateway - Brew & Go. Coffee';
    $pageDescription = 'Complete your payment to add credits';
    $loadingText = 'Preparing Payment Gateway...';
    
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

    // Check if amount is set
    if (!isset($_GET['amount'])) {
        header('Location: user_credits.php');
        exit;
    }

    // Get the amount from URL
    $amount = (float)$_GET['amount'];
    
    // Validate amount
    if (!in_array($amount, [30, 50, 100, 200])) {
        header('Location: user_credits.php');
        exit;
    }

    // Include database connection
    require_once 'db_conn.php';

    // Get user information
    $userId = $_SESSION['user_id'];
    $sql = "SELECT firstName, lastName FROM user WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $userId);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    
    if ($row = mysqli_fetch_assoc($result)) {
        $firstName = $row['firstName'];
        $lastName = $row['lastName'];
    } else {
        // If user not found, redirect to login
        header('Location: logout.php');
        exit;
    }

    // Generate a unique payment reference
    $paymentRef = 'BG' . time() . rand(1000, 9999);

    // Process payment if form is submitted
    $paymentMessage = '';
    $paymentSuccess = false;
    
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['payment-tab'])) {
        $paymentMethod = $_POST['payment-tab'];
        
        // In a real-world scenario, you would integrate with actual payment gateways
        // For this assignment, we'll simulate successful payment
        
        // Update credit balance
        $sql = "SELECT credit_balance FROM user WHERE id = ?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "i", $userId);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $row = mysqli_fetch_assoc($result);
        $currentBalance = $row['credit_balance'];
        
        $newBalance = $currentBalance + $amount;
        $updateSql = "UPDATE user SET credit_balance = ? WHERE id = ?";
        $updateStmt = mysqli_prepare($conn, $updateSql);
        mysqli_stmt_bind_param($updateStmt, "di", $newBalance, $userId);
        
        if (mysqli_stmt_execute($updateStmt)) {
            $paymentSuccess = true;
            $paymentMessage = "Payment successful! RM" . number_format($amount, 2) . " has been added to your account.";
        } else {
            $paymentMessage = "Error processing payment. Please try again.";
        }
    }
?>

    <!-- ==== Main Content ==== -->
    <main>
        <?php
            // Banner variables
            $bannerImage = "images/coffee-banner.jpg";
            $bannerTitle = "Payment Gateway";
            $bannerDescription = "Add credits to your account";
            $bannerAlt = "Payment Gateway Banner";
            
            // Include the banner
            include 'includes/banner.inc';
        ?>

        <section class="payment-section">
            <div class="payment-container">
                <h2 class="section-title">Complete Your Payment</h2>
                
                <?php include 'includes/intro_separator.inc'; ?>
                
                <div class="payment-content">
                    <?php if ($paymentSuccess): ?>
                        <div class="payment-success">
                            <div class="success-icon">
                                <i class="fas fa-check-circle"></i>
                            </div>
                            <h3>Payment Successful!</h3>
                            <p><?php echo $paymentMessage; ?></p>
                            <div class="payment-actions">
                                <a href="user_credits.php" class="back-btn">Back to My Credits</a>
                            </div>
                        </div>
                    <?php else: ?>
                        <?php if (!empty($paymentMessage)): ?>
                            <div class="payment-message"><?php echo $paymentMessage; ?></div>
                        <?php endif; ?>
                        
                        <div class="payment-summary">
                            <h3>Payment Summary</h3>
                            <div class="summary-details">
                                <div class="summary-row">
                                    <div class="summary-label">Amount:</div>
                                    <div class="summary-value">RM<?php echo number_format($amount, 2); ?></div>
                                </div>
                                <div class="summary-row">
                                    <div class="summary-label">Payment For:</div>
                                    <div class="summary-value">Credit Top-up</div>
                                </div>
                                <div class="summary-row">
                                    <div class="summary-label">Reference:</div>
                                    <div class="summary-value"><?php echo $paymentRef; ?></div>
                                </div>
                                <div class="summary-row">
                                    <div class="summary-label">Customer:</div>
                                    <div class="summary-value"><?php echo $firstName . ' ' . $lastName; ?></div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="payment-methods">
                            <h3>Choose Payment Method</h3>
                            <form action="payment_gateway.php?amount=<?php echo $amount; ?>" method="post" class="payment-form">
                                <div class="payment-tabs">
                                    <input type="radio" id="qr-radio" name="payment-tab" value="qr" checked class="payment-hidden-input">
                                    <input type="radio" id="bank-radio" name="payment-tab" value="bank" class="payment-hidden-input">
                                    
                                    <div class="tab-header">
                                        <label for="qr-radio" class="tab-btn">QR Payment</label>
                                        <label for="bank-radio" class="tab-btn">Bank Transfer</label>
                                    </div>
                                    
                                    <div class="tab-content">
                                        <div class="tab-pane qr-content">
                                            <div class="qr-container">
                                                <div class="qr-code">
                                                    <!-- QR code image -->
                                                    <img src="images/qr_code.jpeg" alt="Malaysia National QR Payment" class="qr-image">
                                                </div>
                                                <div class="qr-instructions">
                                                    <h4>How to Pay:</h4>
                                                    <ol>
                                                        <li>Open your banking app or e-wallet</li>
                                                        <li>Scan the QR code above</li>
                                                        <li>Enter amount: RM<?php echo number_format($amount, 2); ?></li>
                                                        <li>Include reference: <?php echo $paymentRef; ?></li>
                                                        <li>Confirm payment</li>
                                                        <li>Click "Confirm Payment" below</li>
                                                    </ol>
                                                </div>
                                                                                        </div>
                                        </div>
                                        
                                        <div class="tab-pane bank-content">
                                            <div class="bank-details">
                                                <div class="bank-info">
                                                    <h4>Bank Transfer Details</h4>
                                                    <div class="bank-row">
                                                        <div class="bank-label">Bank Name:</div>
                                                        <div class="bank-value">Brew & Go Bank</div>
                                                    </div>
                                                    <div class="bank-row">
                                                        <div class="bank-label">Account Number:</div>
                                                        <div class="bank-value">1234-5678-9012-3456</div>
                                                    </div>
                                                    <div class="bank-row">
                                                        <div class="bank-label">Account Name:</div>
                                                        <div class="bank-value">Brew & Go Coffee Sdn Bhd</div>
                                                    </div>
                                                    <div class="bank-row">
                                                        <div class="bank-label">Reference:</div>
                                                        <div class="bank-value"><?php echo $paymentRef; ?></div>
                                                    </div>
                                                    <div class="bank-row">
                                                        <div class="bank-label">Amount:</div>
                                                        <div class="bank-value">RM<?php echo number_format($amount, 2); ?></div>
                                                    </div>
                                                </div>
                                                <div class="bank-instructions">
                                                    <h4>How to Pay:</h4>
                                                    <ol>
                                                        <li>Log in to your online banking</li>
                                                        <li>Add the account details above</li>
                                                        <li>Transfer exact amount: RM<?php echo number_format($amount, 2); ?></li>
                                                        <li>Include reference: <?php echo $paymentRef; ?></li>
                                                        <li>Complete the transfer</li>
                                                        <li>Click "Confirm Payment" below</li>
                                                    </ol>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="payment-actions">
                                    <button type="submit" class="confirm-btn">Confirm Payment</button>
                                    <a href="user_credits.php" class="cancel-btn">Cancel</a>
                                </div>
                            </form>
                        </div>
                    <?php endif; ?>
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