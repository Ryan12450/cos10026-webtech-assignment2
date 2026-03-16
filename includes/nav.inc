<!-- ==== Navigation Bar ==== -->
<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>
<nav class="navbar">
    <div class="logo">
        <a href="index.php">
            <img src="images/logo.png" alt="Brew & Go Coffee">
        </a>
    </div>
    
    <ul class="nav-links">
        <li class="dropdown">
            <a href="#" <?php echo (strpos($_SERVER['PHP_SELF'], 'product') !== false) ? 'class="active"' : ''; ?>>Menu</a>
            <ul class="dropdown-content">
                <li><a href="product1.php" <?php echo ($_SERVER['PHP_SELF'] == '/product1.php') ? 'class="active"' : ''; ?>>Basic Brew</a></li>
                <li><a href="product2.php" <?php echo ($_SERVER['PHP_SELF'] == '/product2.php') ? 'class="active"' : ''; ?>>Artisan Brew</a></li>
                <li><a href="product3.php" <?php echo ($_SERVER['PHP_SELF'] == '/product3.php') ? 'class="active"' : ''; ?>>Non-Coffee</a></li>
                <li><a href="product4.php" <?php echo ($_SERVER['PHP_SELF'] == '/product4.php') ? 'class="active"' : ''; ?>>Hot Beverages</a></li>
            </ul>
        </li>
        <li class="dropdown">
            <a href="#" <?php echo (strpos($_SERVER['PHP_SELF'], 'activities') !== false || strpos($_SERVER['PHP_SELF'], 'coming_soon.php') !== false) ? 'class="active"' : ''; ?>>Activities</a>
            <ul class="dropdown-content">
                <li><a href="past_activities.php" <?php echo ($_SERVER['PHP_SELF'] == '/past_activities.php') ? 'class="active"' : ''; ?>>Past Activities</a></li>
                <li><a href="current_activities.php" <?php echo ($_SERVER['PHP_SELF'] == '/current_activities.php') ? 'class="active"' : ''; ?>>Current Activities</a></li>
                <li><a href="coming_soon.php" <?php echo ($_SERVER['PHP_SELF'] == '/coming_soon.php') ? 'class="active"' : ''; ?>>Coming Soon</a></li>
            </ul>
        </li>
        <li><a href="joinus.php" <?php echo ($_SERVER['PHP_SELF'] == '/joinus.php') ? 'class="active"' : ''; ?>>Join Us</a></li>
        <li><a href="enquiry.php" <?php echo ($_SERVER['PHP_SELF'] == '/enquiry.php') ? 'class="active"' : ''; ?>>Enquiry</a></li>
        <li><a href="registration.php" <?php echo ($_SERVER['PHP_SELF'] == '/registration.php') ? 'class="active"' : ''; ?>>Membership</a></li>
        <li class="search">
            <a href="search_results.php" <?php echo ($_SERVER['PHP_SELF'] == '/search_results.php') ? 'class="active"' : ''; ?>>
                <i class="fas fa-search"></i>
            </a>
        </li>
        <li class="cart">
            <a href="cart.php" <?php echo ($_SERVER['PHP_SELF'] == '/cart.php') ? 'class="active"' : ''; ?>>
                <i class="fas fa-shopping-cart"></i>
                <?php
                $cartCount = isset($_SESSION['cart']) ? array_sum(array_column($_SESSION['cart'], 'quantity')) : 0;
                if ($cartCount > 0) {
                    echo '<span class="cart-count">' . $cartCount . '</span>';
                }
                ?>
            </a>
        </li>
        <li class="login">
            <?php if (isset($_SESSION['user_loginId'])): ?>
                <div class="user-dropdown">
                    <a href="#">
                        <img src="images/login_logo.png" alt="User">
                        <?php echo $_SESSION['user_loginId']; ?>
                    </a>
                    <ul class="user-dropdown-content">
                        <li><a href="user_credits.php" <?php echo ($_SERVER['PHP_SELF'] == '/user_credits.php') ? 'class="active"' : ''; ?>>
                            <i class="fas fa-wallet"></i> My Credits
                        </a></li>
                        <li><a href="logout.php">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </a></li>
                    </ul>
                </div>
            <?php else: ?>
                <a href="login.php" <?php echo ($_SERVER['PHP_SELF'] == '/login.php') ? 'class="active"' : ''; ?>>
                    <img src="images/login_logo.png" alt="Login">
                    Login
                </a>
            <?php endif; ?>
        </li>
    </ul>
</nav>
<!-- ==== End Navigation Bar ==== -->