<?php
    session_start();
    
    if (!isset($_SESSION['reset_user_id']) || !isset($_SESSION['reset_login_id'])) {
        header("Location: forgot_password.php");
        exit();
    }

    $pageTitle = 'Set New Password - Brew & Go. Coffee';
    $pageDescription = 'Brew & Go. Coffee - Set a new password for your account.';
    $loadingText = 'Crafted to Awaken Your Senses.';
    
    include 'includes/header.inc';
    include 'includes/nav.inc';
    include 'includes/loading_screen.inc';
?>

<main>
    <?php
        $bannerImage = "images/coffee-banner.jpg";
        $bannerTitle = "Set New Password";
        $bannerDescription = "Create a new password for your account";
        $bannerAlt = "Coffee Set New Password Banner";
        
        include 'includes/banner.inc';
    ?>

    <section class="registration-section">
        <div class="registration-container">
            <h2 class="section-title">Set New Password</h2>
            
            <?php include 'includes/intro_separator.inc'; ?>
            
            <div class="registration-content">
                <div class="benefits-card">
                    <h3 class="benefits-title">PASSWORD RESET INSTRUCTIONS</h3>
                    <div class="benefits-grid">
                        <div class="benefit-item">
                            <div class="benefit-icon">
                                <i class="fas fa-lock"></i>
                            </div>
                            <div class="benefit-details">
                                <p>Create a new password that you will remember.</p>
                            </div>
                        </div>
                        <div class="benefit-item">
                            <div class="benefit-icon">
                                <i class="fas fa-shield-alt"></i>
                            </div>
                            <div class="benefit-details">
                                <p>Password should be alphabetical characters only.</p>
                            </div>
                        </div>
                        <div class="benefit-item">
                            <div class="benefit-icon">
                                <i class="fas fa-sync-alt"></i>
                            </div>
                            <div class="benefit-details">
                                <p>After setting your new password, you'll be redirected to log in.</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <form class="login-form registration-form" action="reset_password.php" method="post">
                    <h3 class="form-title">Create New Password</h3>
                    <p class="login-subtitle">Enter your new password for the account: <strong><?php echo htmlspecialchars($_SESSION['reset_login_id']); ?></strong></p>
                    
                    <?php
                    if (isset($_SESSION['password_error'])) {
                        echo '<div class="login-error">' . $_SESSION['password_error'] . '</div>';
                        unset($_SESSION['password_error']);
                    }
                    ?>
                    
                    <div class="form-group">
                        <div class="input-container">
                            <input type="password" id="newPassword" name="newPassword" placeholder=" " 
                                   maxlength="25" pattern="[A-Za-z]+" title="Alphabetical characters only" required>
                            <label for="newPassword">New Password</label>
                        </div>
                        <span class="password-info">* Alphabetical characters only (max 25 characters)</span>
                    </div>
                    
                    <div class="form-group">
                        <div class="input-container">
                            <input type="password" id="confirmPassword" name="confirmPassword" placeholder=" " 
                                   maxlength="25" pattern="[A-Za-z]+" title="Alphabetical characters only" required>
                            <label for="confirmPassword">Confirm New Password</label>
                        </div>
                        <span class="password-info">* Re-enter the same password to confirm</span>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="submit-btn">SET NEW PASSWORD</button>
                        <a href="forgot_password.php" class="reset-btn">CANCEL</a>
                    </div>
                    
                    <div class="form-faq">
                        <h4 class="faq-title">Quick Help</h4>
                        <div class="faq-item">
                            <h5>Having trouble resetting your password?</h5>
                            <p>If you're encountering issues, please contact our customer support team for assistance.</p>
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