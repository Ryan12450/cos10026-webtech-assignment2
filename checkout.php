<?php
    // Page-specific variables
    $pageTitle = 'Checkout - Brew & Go. Coffee';
    $pageDescription = 'Complete your order at Brew & Go. Coffee';
    $loadingText = 'Processing Your Order...';
    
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

    // Redirect to cart if it's empty
    if (empty($_SESSION['cart'])) {
        header('Location: cart.php');
        exit;
    }

    // Include database connection if not already included
    require_once 'db_conn.php';

    // Initialize variables
    $orderPlaced = false;
    $orderNumber = '';
    $errorMessage = '';
    $userCredits = 0;
    $isLoggedIn = isset($_SESSION['user_id']);

    // Get user credit balance if logged in
    if ($isLoggedIn) {
        $userId = $_SESSION['user_id'];
        $sql = "SELECT credit_balance FROM user WHERE id = ?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "i", $userId);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        
        if ($row = mysqli_fetch_assoc($result)) {
            $userCredits = $row['credit_balance'];
        }
    }

    // Calculate total from cart
    $total = 0;
    foreach ($_SESSION['cart'] as $item) {
        $itemTotal = $item['price'] * $item['quantity'];
        $total += $itemTotal;
    }

    // Process the checkout if form is submitted
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['place_order'])) {
        // For credit-only payment system
            if (!$isLoggedIn) {
            $errorMessage = "You must be logged in to place an order using credits.";
            } elseif ($userCredits < $total) {
            $errorMessage = "Insufficient credit balance. Please top up your credits.";
            } else {
                // Deduct credits from user account
                $newBalance = $userCredits - $total;
                $updateSql = "UPDATE user SET credit_balance = ? WHERE id = ?";
                $updateStmt = mysqli_prepare($conn, $updateSql);
                mysqli_stmt_bind_param($updateStmt, "di", $newBalance, $userId);
                
                if (mysqli_stmt_execute($updateStmt)) {
                    // Generate a random order number
                    $orderNumber = 'BG-' . date('Ymd') . '-' . rand(1000, 9999);
                    
                    // Empty the cart after successful order
                    $_SESSION['cart'] = [];
                    $orderPlaced = true;
                } else {
                    $errorMessage = "Error processing payment. Please try again.";
                }
        }
    }
?>

    <!-- Add credit system stylesheet -->
    <link rel="stylesheet" href="styles/credit.css">

    <!-- ==== Main Content ==== -->
    <main>
        <?php
            // Banner variables
            $bannerImage = "images/product1_home.jpg";
            $bannerTitle = $orderPlaced ? "Order Confirmed" : "Checkout";
            $bannerDescription = $orderPlaced ? "Thank you for your order!" : "Complete your order";
            $bannerAlt = "Checkout Banner";
            
            // Include the banner
            include 'includes/banner.inc';
        ?>

        <div class="cart-container">
            <?php if ($orderPlaced): ?>
                <section class="confirmation-section">
                    <div class="confirmation-content">
                        <div class="success-message">
                            <i class="fas fa-check-circle"></i>
                            <h2>Your Order is Confirmed!</h2>
                            <p>Thank you for your order. Your delicious coffee will be prepared shortly. You will receive an email with your order details.</p>
                        </div>
                        <div class="order-details">
                            <h3>Order Details</h3>
                            <div class="order-number"><?php echo $orderNumber; ?></div>
                            <?php if (isset($useCredits) && $useCredits): ?>
                                <div class="payment-info">
                                    <p>Payment Method: <strong>Credits</strong></p>
                                    <p>Amount Paid: <strong>RM<?php echo number_format($total, 2); ?></strong></p>
                                    <p>New Credit Balance: <strong>RM<?php echo number_format($newBalance, 2); ?></strong></p>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="next-steps">
                            <p>Your coffee will be ready for pickup in approximately 10-15 minutes.</p>
                            <p>Please check your email for your receipt and order confirmation.</p>
                        </div>
                        <div class="button-group">
                            <a href="product1.php" class="continue-shopping"><i class="fas fa-shopping-bag"></i> Continue Shopping</a>
                        </div>
                    </div>
                </section>
            <?php else: ?>
                <div class="checkout-form">
                    <h2>Order Summary</h2>
                    <div class="cart-items">
                        <?php 
                        $total = 0;
                        foreach ($_SESSION['cart'] as $item): 
                            $itemTotal = $item['price'] * $item['quantity'];
                            $total += $itemTotal;
                        ?>
                            <div class="cart-item">
                                <div class="cart-item-image">
                                    <img src="<?php echo $item['image']; ?>" alt="<?php echo $item['name']; ?>">
                                </div>
                                <div class="cart-item-details">
                                    <h3 class="cart-item-title"><?php echo $item['name']; ?></h3>
                                    <p class="cart-item-price">RM<?php echo number_format($item['price'], 2); ?> × <?php echo $item['quantity']; ?></p>
                                    <p class="cart-item-milk">Milk Option: <?php echo $item['milk_option']; ?></p>
                                    <p class="cart-item-subtotal">Subtotal: RM<?php echo number_format($itemTotal, 2); ?></p>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="cart-summary">
                        <div class="cart-total">
                            <span>Total</span>
                            <span>RM<?php echo number_format($total, 2); ?></span>
                        </div>
                    </div>

                    <?php if (!empty($errorMessage)): ?>
                        <div class="payment-error">
                            <?php echo $errorMessage; ?>
                        </div>
                    <?php endif; ?>

                    <form action="checkout.php" method="post">

                        <h2 class="payment-title">Payment Method</h2>

                        <?php if ($isLoggedIn): ?>
                            <div class="credit-payment-option">
                                <div class="credit-balance">
                                    Your Credit Balance: <strong>RM<?php echo number_format($userCredits, 2); ?></strong>
                                </div>
                                
                                <div class="payment-info">
                                    <p>You will be charged <strong>RM<?php echo number_format($total, 2); ?></strong> from your credits.</p>
                                        <?php if ($userCredits < $total): ?>
                                        <p class="insufficient">Insufficient Balance</p>
                                    <div class="topup-prompt">
                                        <a href="user_credits.php" class="topup-link">Top Up Credits</a>
                                    </div>
                                <?php endif; ?>
                            </div>
                            
                                <!-- Add hidden input to ensure we're using credits -->
                                <input type="hidden" name="use_credits" value="yes">
                            </div>
                        <?php else: ?>
                            <div class="login-prompt">
                                <p>You need to <a href="login.php">Login</a> or <a href="registration.php">Register</a> to place an order. All payments are processed using credits.</p>
                            </div>
                        <?php endif; ?>

                        <div class="form-actions">
                            <a href="cart.php" class="back-to-cart">Back to Cart</a>
                            <button type="submit" name="place_order" class="checkout-btn" <?php echo (!$isLoggedIn || $userCredits < $total) ? 'disabled' : ''; ?>>Place Order</button>
                        </div>
                    </form>
                </div>
            <?php endif; ?>
        </div>
    </main>

<?php
    // Include the footer
    include 'includes/footer.inc';
?> 