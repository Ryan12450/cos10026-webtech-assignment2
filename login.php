<?php
    // Check for remember me cookie and redirect if valid
    session_start();
    
    // If user already has valid login cookies, auto-fill the form
    $savedLoginId = isset($_COOKIE['remember_user']) ? $_COOKIE['remember_user'] : '';
    
    // Page-specific variables
    $pageTitle = 'Member Login - Brew & Go. Coffee';
    $pageDescription = 'Brew & Go. Coffee - Login to your premium membership. Access exclusive benefits and offers.';
    $loadingText = 'Crafted to Awaken Your Senses.';
    
    // Check if already logged in
    if (isset($_SESSION['user_id'])) {
        // Redirect to homepage or intended destination if already logged in
        $redirect_url = isset($_SESSION['login_redirect']) ? $_SESSION['login_redirect'] : 'index.php';
        unset($_SESSION['login_redirect']);
        header("Location: $redirect_url");
        exit();
    }

    // Include the header
    include 'includes/header.inc';

    // Include the navigation
    include 'includes/nav.inc';

    // Include the loading screen
    include 'includes/loading_screen.inc';
?>

    <!-- ==== Main Content ==== -->
    <main>
        <?php
            // Banner variables
            $bannerImage = "images/coffee-banner.jpg";
            $bannerTitle = "Member Login";
            $bannerDescription = "Welcome back to our coffee community";
            $bannerAlt = "Coffee Login Banner";
            
            // Include the banner
            include 'includes/banner.inc';
        ?>

        <!-- == Login Section == -->
        <section class="registration-section">
            <div class="registration-container">
                <h2 class="section-title">Member Access</h2>
                
                <?php include 'includes/intro_separator.inc'; ?>
                
                <div class="registration-content">
                    <div class="benefits-card">
                        <h3 class="benefits-title">JOIN OUR MEMBERSHIP</h3>
                        <div class="benefits-grid">
                            <div class="benefit-item">
                                <div class="benefit-icon">
                                    <i class="fas fa-credit-card"></i>
                                </div>
                                <div class="benefit-details">
                                    <p>To become a member, you can choose to top-up RM30, RM50, RM100 or RM200.</p>
                                </div>
                            </div>
                            <div class="benefit-item">
                                <div class="benefit-icon">
                                    <i class="fas fa-wallet"></i>
                                </div>
                                <div class="benefit-details">
                                    <p>The money that you top-up will be stored as credits.</p>
                                </div>
                            </div>
                            <div class="benefit-item">
                                <div class="benefit-icon">
                                    <i class="fas fa-piggy-bank"></i>
                                </div>
                                <div class="benefit-details">
                                    <p>Remaining credit in your account cannot be withdrawn.</p>
                                </div>
                            </div>
                            <div class="benefit-item">
                                <div class="benefit-icon">
                                    <i class="fas fa-infinity"></i>
                                </div>
                                <div class="benefit-details">
                                    <p>Our membership is for lifetime.</p>
                                </div>
                            </div>
                            <div class="benefit-item">
                                <div class="benefit-icon">
                                    <i class="fas fa-exclamation-circle"></i>
                                </div>
                                <div class="benefit-details">
                                    <p>In an event of insufficient credit balance, a minimum top-up of RM30 is required to continue enjoying member price.</p>
                                </div>
                            </div>
                            <div class="benefit-item">
                                <div class="benefit-icon">
                                    <i class="fas fa-plus-circle"></i>
                                </div>
                                <div class="benefit-details">
                                    <p>Members can choose to top-up RM50, RM100, or RM200.</p>
                                </div>
                            </div>
                        </div>
                        
                        <h3 class="benefits-title benefits-title-spaced">MEMBERSHIP PERKS</h3>
                        <div class="benefits-grid">
                            <div class="benefit-item">
                                <div class="benefit-icon">
                                    <i class="fas fa-tag"></i>
                                </div>
                                <div class="benefit-details">
                                    <p>Members can enjoy exclusive member prices.</p>
                                </div>
                            </div>
                            <div class="benefit-item">
                                <div class="benefit-icon">
                                    <i class="fas fa-gift"></i>
                                </div>
                                <div class="benefit-details">
                                    <p>A more attractive lucky draw prizes awaits.</p>
                                </div>
                            </div>
                            <div class="benefit-item">
                                <div class="benefit-icon">
                                    <i class="fas fa-coffee"></i>
                                </div>
                                <div class="benefit-details">
                                    <p>Psstt: you may even get free drinks from us for FIVE DAYS STRAIGHT!!</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <form class="login-form registration-form" action="login_process.php" method="post">
                        <h3 class="form-title">Login to Your Account</h3>
                        <p class="login-subtitle">Welcome back! Please enter your credentials</p>
                        
                        <?php
                        if (isset($_SESSION['login_error'])) {
                            echo '<div class="login-error">' . $_SESSION['login_error'] . '</div>';
                            unset($_SESSION['login_error']);
                        }
                        if (isset($_SESSION['reset_success'])) {
                            echo '<div class="login-success">' . $_SESSION['reset_success'] . '</div>';
                            unset($_SESSION['reset_success']);
                        }
                        if (isset($_SESSION['login_message'])) {
                            echo '<div class="login-message">' . $_SESSION['login_message'] . '</div>';
                            unset($_SESSION['login_message']);
                        }
                        ?>
                        
                        <div class="form-group">
                            <div class="input-container">
                                <input type="text" id="loginId" name="loginId" placeholder=" " 
                                       maxlength="10" pattern="[A-Za-z]+" title="Alphabetical characters only (max 10 characters)" required
                                       value="<?php echo htmlspecialchars($savedLoginId); ?>">
                                <label for="loginId">Login ID</label>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <div class="input-container">
                                <input type="password" id="password" name="password" placeholder=" " 
                                       maxlength="25" pattern="[A-Za-z]+" title="Alphabetical characters only" required>
                                <label for="password">Password</label>
                            </div>
                            <a href="forgot_password.php" class="forgot-password">Forgot your password?</a>
                        </div>
                        
                        <div class="form-checkbox">
                            <input type="checkbox" id="remember" name="remember">
                            <label for="remember">Remember me</label>
                        </div>
                        
                        <div class="form-actions">
                            <button type="submit" class="submit-btn">LOG IN</button>
                            <button type="reset" class="reset-btn">CLEAR FORM</button>
                        </div>
                        
                        <div class="login-footer">
                            <p>Don't have an account? <a href="registration.php" class="register-link">Register now</a></p>
                        </div>
                        
                        <div class="form-faq">
                            <h4 class="faq-title">Quick Help</h4>
                            <div class="faq-item">
                                <h5>Forgot your Login ID?</h5>
                                <p>Please contact our customer service with your registered email address.</p>
                            </div>
                            <div class="faq-item">
                                <h5>Having trouble logging in?</h5>
                                <p>Make sure your Login ID and password are entered correctly. All fields are case-sensitive.</p>
                            </div>
                        </div>
                        
                        <div class="form-help">
                            <p>Need assistance? <a href="https://api.whatsapp.com/send?phone=601116531886&text=Hello!%20%F0%9F%98%84" class="help-link" target="_blank">Contact our support team</a> for help.</p>
                            <p>Check your current balance and transaction history after login!</p>
                        </div>
                    </form>
                </div>
            </div>
        </section>
        <!-- == End Login Section == -->
    </main>
    <!-- ==== End Main Content ==== -->

<?php
    // Include the scroll to top button
    include 'includes/scroll_top.inc';
    
    // Include the footer
    include 'includes/footer.inc';
?>