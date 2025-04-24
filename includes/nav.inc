<!-- ==== Navigation Bar ==== -->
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
        <li class="login">
            <a href="login.php" <?php echo ($_SERVER['PHP_SELF'] == '/login.php') ? 'class="active"' : ''; ?>>
                <img src="images/login_logo.png" alt="Login">
                Login
            </a>
        </li>
    </ul>
</nav>
<!-- ==== End Navigation Bar ==== --> 