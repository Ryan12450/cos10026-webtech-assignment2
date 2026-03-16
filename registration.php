<?php
    // Page-specific variables
    $pageTitle = 'Membership Registration - Brew & Go. Coffee';
    $pageDescription = 'Brew & Go. Coffee - Register for premium membership. Experience exclusive benefits and offers.';
    $loadingText = 'Roasted to Perfection, Poured with Passion.';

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
            $bannerTitle = "Membership";
            $bannerDescription = "Join our Community of Coffee Enthusiasts";
            $bannerAlt = "Coffee Registration Banner";
            
            // Include the banner
            include 'includes/banner.inc';
        ?>

        <!-- == Registration Section == -->
        <section class="registration-section">
            <div class="registration-container">
                <h2 class="section-title">Premium Membership</h2>
                
                <?php include 'includes/intro_separator.inc'; ?>
                
                <div class="registration-content">
                    <!-- = Membership Benefits Card = -->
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
                    <!-- = End Membership Benefits Card = -->

                    <!-- = Registration Form = -->
                    <form action="registration_process.php" method="POST" class="registration-form">
                        <h3 class="form-title">Membership Registration</h3>
                        <p class="form-subtitle">Join our coffee lover community</p>
                        
                        <fieldset>
                            <legend>Personal Information</legend>
                            <div class="form-group">
                                <div class="input-container">
                                    <input type="text" id="firstName" name="firstName" placeholder=" " 
                                           maxlength="25" pattern="[A-Za-z]+" title="Alphabetical characters only" required>
                                    <label for="firstName">First Name</label>
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <div class="input-container">
                                    <input type="text" id="lastName" name="lastName" placeholder=" " 
                                           maxlength="25" pattern="[A-Za-z]+" title="Alphabetical characters only" required>
                                    <label for="lastName">Last Name</label>
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <div class="input-container">
                                    <input type="email" id="email" name="email" placeholder=" " required>
                                    <label for="email">Email Address</label>
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <div class="input-container">
                                    <input type="tel" id="phone" name="phone" placeholder=" ">
                                    <label for="phone">Phone Number (Optional)</label>
                                </div>
                            </div>
                        </fieldset>
                        
                        <fieldset>
                            <legend>Account Details</legend>
                            <div class="form-group">
                                <div class="input-container">
                                    <input type="text" id="loginId" name="loginId" placeholder=" " required maxlength="10">
                                    <label for="loginId">Login ID</label>
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <div class="input-container">
                                    <input type="password" id="password" name="password" placeholder=" " 
                                           maxlength="25" pattern="[A-Za-z]{8,25}" title="Alphabetical characters only (8-25 characters)" required>
                                    <label for="password">Password</label>
                                </div>
                                <span class="password-info">Password must be 8-25 alphabetical characters (A-Z, a-z) only.</span>
                            </div>
                            
                            <div class="form-group">
                                <div class="input-container">
                                    <input type="password" id="confirmPassword" name="confirmPassword" placeholder=" " 
                                           maxlength="25" pattern="[A-Za-z]{8,25}" title="Alphabetical characters only (8-25 characters)" required>
                                    <label for="confirmPassword">Confirm Password</label>
                                </div>
                            </div>
                        </fieldset>
                        
                        <div class="form-checkbox benefits-title-spaced">
                            <input type="checkbox" id="terms" name="terms" required>
                            <label for="terms">I agree to the <a href="#termsPopup" class="terms-link">terms and conditions</a></label>
                        </div>
                        
                        <div class="form-actions">
                            <button type="submit" class="submit-btn">REGISTER NOW</button>
                            <button type="reset" class="reset-btn">CLEAR FORM</button>
                        </div>
                        
                        <div class="form-faq">
                            <h4 class="faq-title">Frequently Asked Questions</h4>
                            <div class="faq-item">
                                <h4 class="faq-question">How do I use my membership?</h4>
                                <p>Simply provide your Login ID when making a purchase at any of our locations to enjoy member benefits.</p>
                            </div>
                            <div class="faq-item">
                                <h4 class="faq-question">Can I transfer my credits to another member?</h4>
                                <p>No, credits are non-transferable and tied to your personal account.</p>
                            </div>
                        </div>
                        
                        <div class="form-help">
                            <p>Need help? <a href="https://api.whatsapp.com/send?phone=601116531886&text=Hello!%20%F0%9F%98%84" class="help-link" target="_blank">Contact our support team</a> for assistance.</p>
                            <p>Already a member? <a href="login.php" class="login-link">Log in here!</a></p>
                        </div>
                    </form>
                    <!-- = End Registration Form = -->
                </div>
            </div>
        </section>
        <!-- == End Registration Section == -->
    </main>
    <!-- ==== End Main Content ==== -->

    <!-- ==== Terms and Conditions Modal ==== -->
    <div class="terms-popup" id="termsPopup">
        <div class="terms-popup-content">
            <div class="terms-popup-header">
                <h3 class="terms-popup-title">Terms and Conditions</h3>
                <a href="#!" class="terms-popup-close" aria-label="Close popup">
                    <span aria-hidden="true">&times;</span>
                </a>
            </div>
            <div class="terms-popup-body">
                <h4>1. Membership Terms</h4>
                <p>Welcome to Brew & Go. Coffee's Membership Program. By registering for a membership, you agree to the following terms and conditions:</p>
                <ul>
                    <li>Membership is valid for one year from the date of registration.</li>
                    <li>Membership is personal and non-transferable.</li>
                    <li>Members must present their membership card or digital ID to avail of benefits.</li>
                    <li>Brew & Go. Coffee reserves the right to modify or terminate the membership program at any time.</li>
                </ul>
                
                <h4>2. Privacy Policy</h4>
                <p>We respect your privacy and are committed to protecting your personal data:</p>
                <ul>
                    <li>Personal information collected during registration will be used solely for membership purposes.</li>
                    <li>We will not share your information with third parties without your consent.</li>
                    <li>You may opt out of marketing communications at any time.</li>
                    <li>For more details, please refer to our complete Privacy Policy.</li>
                </ul>
                
                <h4>3. Benefits and Rewards</h4>
                <p>As a member, you are entitled to the following benefits:</p>
                <ul>
                    <li>10% discount on all purchases at our locations.</li>
                    <li>Free signature drink on your birthday (valid within 7 days of birth date).</li>
                    <li>Early access to seasonal items and limited editions.</li>
                    <li>Invitations to members-only tastings and events.</li>
                    <li>Loyalty points with every purchase that can be redeemed for rewards.</li>
                </ul>
                
                <h4>4. Account Security</h4>
                <p>You are responsible for maintaining the confidentiality of your account information:</p>
                <ul>
                    <li>Keep your login credentials secure and do not share them with others.</li>
                    <li>Notify us immediately if you suspect unauthorized access to your account.</li>
                    <li>Brew & Go. Coffee is not responsible for any unauthorized use of your account.</li>
                </ul>
                
                <h4>5. Termination</h4>
                <p>Brew & Go. Coffee reserves the right to terminate membership if:</p>
                <ul>
                    <li>False information is provided during registration.</li>
                    <li>Membership benefits are misused or abused.</li>
                    <li>Terms and conditions are violated.</li>
                    <li>Inappropriate behavior is displayed at our establishments.</li>
                </ul>
            </div>
            <div class="terms-popup-footer">
                <label for="terms" class="terms-popup-accept">
                    <a href="#">I Accept</a>
                </label>
            </div>
        </div>
    </div>
    <!-- ==== End Terms Modal ==== -->

<?php
    // Include the scroll to top button
    include 'includes/scroll_top.inc';
    
    // Include the footer
    include 'includes/footer.inc';
?>