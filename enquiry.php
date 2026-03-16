<?php
    // Page-specific variables
    $pageTitle = 'Enquiry - Brew & Go. Coffee';
    $pageDescription = 'Brew & Go. Coffee - Contact us for enquiries. Get in touch with our team for any questions or feedback.';
    $loadingText = 'Where Every Sip Tells a Story.';

    // Include the header
    include 'includes/header.inc';

    // Include the navigation
    include 'includes/nav.inc';

    // Include the loading screen
    include 'includes/loading_screen.inc';
    
    // Include database connection
    require_once 'includes/database.inc';
    
    // Include anti-spam functions
    require_once 'includes/anti_spam.inc.php';
    
    // Check if user's IP is blocked
    $block_time = is_ip_blocked();
?>

    <!-- ==== Main Content ==== -->
    <main>
        <?php
            // Banner variables
            $bannerImage = "images/coffee-banner.jpg";
            $bannerTitle = "Contact Us";
            $bannerDescription = "Have questions? We're here to help!";
            $bannerAlt = "Coffee Enquiry Banner";
            
            // Include the banner
            include 'includes/banner.inc';
        ?>

        <!-- == Enquiry Section == -->
        <section class="registration-section">
            <div class="registration-container">
                <h2 class="section-title">Get in Touch</h2>
                
                <?php include 'includes/intro_separator.inc'; ?>
                
                <div class="registration-content">
                    <!-- = Contact Information Card = -->
                    <div class="benefits-card">
                        <h3 class="benefits-title">CONTACT US</h3>
                        <div class="benefits-grid">
                            <div class="benefit-item">
                                <div class="benefit-icon">
                                    <i class="fas fa-phone"></i>
                                </div>
                                <div class="benefit-details">
                                    <h4>Phone</h4>
                                    <p>+60 16-808 0427</p>
                                </div>
                            </div>
                            <div class="benefit-item">
                                <div class="benefit-icon">
                                    <i class="fas fa-envelope"></i>
                                </div>
                                <div class="benefit-details">
                                    <h4>Email</h4>
                                    <p>brewngo.coffee@gmail.com</p>
                                </div>
                            </div>
                            <div class="benefit-item">
                                <div class="benefit-icon">
                                    <i class="fas fa-map-marker-alt"></i>
                                </div>
                                <div class="benefit-details">
                                    <h4>Locations</h4>
                                    <p>Main Entrance of One Jaya Mall (9am - 6pm)<br>
                                    Plaza Merdeka L1 (10am - 10pm)<br>
                                    Kuching, Sarawak</p>
                                </div>
                            </div>
                            <div class="benefit-item">
                                <div class="benefit-icon">
                                    <i class="fab fa-instagram"></i>
                                </div>
                                <div class="benefit-details">
                                    <h4>Social Media</h4>
                                    <p>Instagram: @brewandgo.coffee<br>
                                    Facebook: Brew & Go. Coffee</p>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Google Map -->
                        <div class="map-container" id="map-container">
                            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3988.418380771068!2d110.36333687422162!3d1.517848461014375!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x31fba7003da964cb%3A0xf8d14c19ed1634a4!2sBrew%20and%20Go!5e0!3m2!1sen!2smy!4v1742229415250!5m2!1sen!2smy" height="300" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                        </div>
                        
                        <div class="enquiry-info">
                            <h4><i class="fas fa-info-circle"></i> Enquiry Information</h4>
                            <p>We aim to respond to all enquiries within 24 hours during business days. For urgent matters, please contact us directly by phone.</p>
                            <ul>
                                <li><i class="fas fa-check-circle"></i> Membership enquiries: Learn about our premium membership benefits</li>
                                <li><i class="fas fa-check-circle"></i> Product enquiries: Information about our coffee beans, brewing methods, and merchandise</li>
                                <li><i class="fas fa-check-circle"></i> Pop-up Market activities: Details about our upcoming events and collaborations</li>
                            </ul>
                        </div>
                    </div>
                    <!-- = End Contact Information Card = -->

                    <?php if ($block_time !== false): ?>
                    <div class="blocked-message">
                        <div class="error-message">
                            <i class="fas fa-ban"></i>
                            <h3>Access Temporarily Restricted</h3>
                            <p>We've detected unusual activity from your IP address. To protect our services from spam, access to the enquiry form has been temporarily restricted.</p>
                            <p>Please try again in <strong><?php echo $block_time; ?> minute<?php echo $block_time > 1 ? 's' : ''; ?></strong>.</p>
                            <p>If you believe this is an error, please contact us directly via phone or email.</p>
                        </div>
                    </div>
                    <?php else: ?>
                    <!-- = Enquiry Form = -->
                    <form action="enquiry_process.php" method="POST" class="registration-form">
                        <h3 class="form-title">Enquiry Form</h3>
                        <p class="form-subtitle">Ask us anything about our coffee or services</p>
                        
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
                                <input type="tel" id="phone" name="phone" placeholder=" " 
                                       pattern="\d{10}" maxlength="10" required>
                                <label for="phone">Phone Number (+60)</label>
                            </div>
                        </div>
                        
                        <fieldset class="address-fieldset">
                            <legend>Address Details</legend>
                            
                            <div class="form-group">
                                <div class="input-container">
                                    <input type="text" id="streetAddress" name="streetAddress" placeholder=" " 
                                           maxlength="40" required>
                                    <label for="streetAddress">Street Address</label>
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <div class="input-container">
                                    <input type="text" id="city" name="city" placeholder=" " 
                                           maxlength="20" required>
                                    <label for="city">City/Town</label>
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <div class="input-container">
                                    <select id="state" name="state" class="state-select" required>
                                        <option value="" disabled selected>State</option>
                                        <option value="Johor">Johor</option>
                                        <option value="Kedah">Kedah</option>
                                        <option value="Kelantan">Kelantan</option>
                                        <option value="Melaka">Melaka</option>
                                        <option value="Negeri Sembilan">Negeri Sembilan</option>
                                        <option value="Pahang">Pahang</option>
                                        <option value="Penang">Penang</option>
                                        <option value="Perak">Perak</option>
                                        <option value="Perlis">Perlis</option>
                                        <option value="Sabah">Sabah</option>
                                        <option value="Sarawak">Sarawak</option>
                                        <option value="Selangor">Selangor</option>
                                        <option value="Terengganu">Terengganu</option>
                                        <option value="WP Kuala Lumpur">WP Kuala Lumpur</option>
                                        <option value="WP Labuan">WP Labuan</option>
                                        <option value="WP Putrajaya">WP Putrajaya</option>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <div class="input-container">
                                    <input type="text" id="postcode" name="postcode" placeholder=" " 
                                           pattern="\d{5}" required>
                                    <label for="postcode">Postcode (5 digits)</label>
                                </div>
                            </div>
                        </fieldset>
                        
                        <div class="form-group">
                            <div class="input-container">
                                <select id="enquiryType" name="enquiryType" class="enquiry-select" required>
                                    <option value="" disabled selected>Select Enquiry Type</option>
                                    <option value="Membership">Membership</option>
                                    <option value="Products">Products</option>
                                    <option value="Pop-up Market">Pop-up Market activities</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <div class="message-container">
                                <label for="message" class="message-label">Your Message</label>
                                <textarea id="message" name="message" placeholder="Please provide details about your enquiry..." required></textarea>
                            </div>
                        </div>
                        
                        <div class="form-actions">
                            <button type="submit" class="submit-btn">SUBMIT ENQUIRY</button>
                            <button type="reset" class="reset-btn">CLEAR FORM</button>
                        </div>
                    </form>
                    <!-- = End Enquiry Form = -->
                    <?php endif; ?>
                </div>
            </div>
        </section>
        <!-- == End Enquiry Section == -->
    </main>
    <!-- ==== End Main Content ==== -->

<?php
    // Include the scroll to top button
    include 'includes/scroll_top.inc';
    
    // Include the footer
    include 'includes/footer.inc';
?>