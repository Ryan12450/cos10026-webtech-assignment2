<?php
    // Page-specific variables
    $pageTitle = 'Shopping Cart - Brew & Go. Coffee';
    $pageDescription = 'View and manage your shopping cart at Brew & Go. Coffee';
    $loadingText = 'Preparing Your Order...';
    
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

    // Initialize cart if it doesn't exist
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
?>

    <!-- ==== Main Content ==== -->
    <main>
        <?php
            // Banner variables
            $bannerImage = "images/product1_home.jpg";
            $bannerTitle = "Your Shopping Cart";
            $bannerDescription = "Review your selected items and proceed to checkout";
            $bannerAlt = "Shopping Cart Banner";
            
            // Include the banner
            include 'includes/banner.inc';
        ?>

        <div class="cart-container">
            <div class="cart-header">
                <h2>Shopping Cart</h2>
                <?php if (!empty($_SESSION['cart'])): ?>
                <form action="cart_handler.php" method="post">
                    <input type="hidden" name="action" value="clear">
                    <button type="submit" class="remove-btn">Clear Cart</button>
                </form>
                <?php endif; ?>
            </div>

            <?php if (empty($_SESSION['cart'])): ?>
                <div class="empty-cart">
                    <p>Your cart is empty</p>
                    <a href="product1.php" class="continue-shopping">Continue Shopping</a>
                </div>
            <?php else: ?>
                <div class="cart-items">
                    <?php 
                    $total = 0;
                    foreach ($_SESSION['cart'] as $cart_item_key => $item): 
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
                            <div class="cart-item-actions">
                                <form action="cart_handler.php" method="post" class="quantity-control">
                                    <input type="hidden" name="action" value="update">
                                    <input type="hidden" name="cart_item_key" value="<?php echo $cart_item_key; ?>">
                                    <button type="submit" name="quantity_action" value="decrease" class="quantity-btn decrease">-</button>
                                    <input type="number" name="quantity" class="quantity-input" value="<?php echo $item['quantity']; ?>" min="1" max="10" readonly>
                                    <button type="submit" name="quantity_action" value="increase" class="quantity-btn increase">+</button>
                                </form>
                                <form action="cart_handler.php" method="post">
                                    <input type="hidden" name="action" value="remove">
                                    <input type="hidden" name="cart_item_key" value="<?php echo $cart_item_key; ?>">
                                    <button type="submit" class="remove-btn">Remove</button>
                                </form>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="cart-summary">
                    <div class="cart-total">
                        <span>Total</span>
                        <span>RM<?php echo number_format($total, 2); ?></span>
                    </div>
                    <form action="checkout.php" method="post">
                        <button type="submit" class="checkout-btn">Proceed to Checkout</button>
                    </form>
                </div>
            <?php endif; ?>
        </div>
    </main>

<?php
    // Include the footer
    include 'includes/footer.inc';
?> 