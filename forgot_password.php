<?php
    session_start();
    
    $pageTitle = 'Forgot Password - Brew & Go. Coffee';
    $pageDescription = 'Brew & Go. Coffee - Reset your password if you\'ve forgotten it.';
    $loadingText = 'Crafted to Awaken Your Senses.';
    
    include 'includes/header.inc';
    include 'includes/nav.inc';
    include 'includes/loading_screen.inc';
?>

<main>
    <?php
        $bannerImage = "images/coffee-banner.jpg";
        $bannerTitle = "Forgot Password";
        $bannerDescription = "Reset your account password";
        $bannerAlt = "Coffee Forgot Password Banner";
        
        include 'includes/banner.inc';
    ?>

    <section class="registration-section">
        <div class="registration-container">
            <h2 class="section-title">Forgot Password</h2>
            
            <?php include 'includes/intro_separator.inc'; ?>
            
            <div class="registration-content">
                <div class="benefits-card">
                    <h3 class="benefits-title">PASSWORD RECOVERY INSTRUCTIONS</h3>
                    <div class="benefits-grid">
                        <div class="benefit-item">
                            <div class="benefit-icon">
                                <i class="fas fa-envelope"></i>
                            </div>
                            <div class="benefit-details">
                                <p>Enter the email address and login ID associated with your account.</p>
                            </div>
                        </div>
                        <div class="benefit-item">
                            <div class="benefit-icon">
                                <i class="fas fa-user-check"></i>
                            </div>
                            <div class="benefit-details">
                                <p>We'll verify your information to ensure it matches our records.</p>
                            </div>
                        </div>
                        <div class="benefit-item">
                            <div class="benefit-icon">
                                <i class="fas fa-key"></i>
                            </div>
                            <div class="benefit-details">
                                <p>You'll then be able to set a new password for your account.</p>
                            </div>
                        </div>
                    </div>

                    <div class="testimonial">
                        <p>"I forgot my password and was able to reset it with just a few clicks. The process was simple and secure."</p>
                        <div class="testimonial-author">- Eleanor, Loyal Customer</div>
                    </div>
                </div>
                
                <form class="login-form registration-form" action="reset_password.php" method="post">
                    <h3 class="form-title">Reset Your Password</h3>
                    <p class="login-subtitle">Please enter your login ID below to reset your password.</p>
                    
                    <?php
                    if (isset($_SESSION['reset_message'])) {
                        echo '<div class="login-error">' . $_SESSION['reset_message'] . '</div>';
                        unset($_SESSION['reset_message']);
                    }
                    ?>
                    
                    <div class="form-group">
                        <div class="input-container">
                            <input type="text" id="loginId" name="loginId" placeholder=" " required>
                            <label for="loginId">Login ID</label>
                        </div>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="submit-btn">RESET PASSWORD</button>
                        <a href="login.php" class="secondary-button">BACK TO LOGIN</a>
                    </div>
                    
                    <div class="form-faq">
                        <h4 class="faq-title">Quick Help</h4>
                        <div class="faq-item">
                            <h5>Don't remember your Login ID?</h5>
                            <p>If you can't recall your Login ID, please contact our customer support team for assistance.</p>
                        </div>
                    </div>
                    
                    <div class="form-help">
                        <p>Need assistance? <a href="https://api.whatsapp.com/send?phone=601116531886&text=Hello!%20%F0%9F%98%84" class="help-link" target="_blank">Contact our support team</a> for help.</p>
                    </div>
                </form>
            </div>
        </div>
    </section>
</main>

<?php
    include 'includes/scroll_top.inc';
    include 'includes/footer.inc';
?>