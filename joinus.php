<?php
    // Page-specific variables
    $pageTitle = 'Join Us - Brew & Go. Coffee';
    $pageDescription = 'Brew & Go. Coffee - Join our team. Explore career opportunities at our coffee shop.';
    $loadingText = 'Life Begins After Coffee.';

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
            $bannerTitle = "Join Us";
            $bannerDescription = "Craft Your Future in Coffee Excellence";
            $bannerAlt = "Coffee Join Us Banner";
            
            // Include the banner
            include 'includes/banner.inc';
        ?>

        <!-- == Join Us Section == -->
        <section class="registration-section">
            <div class="registration-container">
                <h2 class="section-title">Career Opportunities</h2>
                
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
                        <div class="map-container">
                            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3988.418380771068!2d110.36333687422162!3d1.517848461014375!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x31fba7003da964cb%3A0xf8d14c19ed1634a4!2sBrew%20and%20Go!5e0!3m2!1sen!2smy!4v1742229415250!5m2!1sen!2smy" height="300" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                        </div>
                        
                        <div class="testimonial-box" id="testimonial-box">
                            <!-- Decorative elements -->
                            <div class="testimonial-quotes-overlay">
                                <i class="fas fa-quote-left testimonial-quote-left"></i>
                                <i class="fas fa-quote-right testimonial-quote-right"></i>
                            </div>
                            
                            <div class="testimonial-content">
                                <p class="testimonial-text">
                                    "From a part-time barista to store manager, Brew &amp; Go has given me incredible growth opportunities. The supportive environment and focus on personal development sets us apart."
                                </p>
                                <div class="testimonial-author">— Michael Lee, Store Manager</div>
                            </div>
                        </div>
                    </div>
                    <!-- = End Contact Information Card = -->

                    <!-- = Application Form = -->
                    <form class="login-form registration-form" action="mailto:104383323@students.swinburne.edu.my" method="post" enctype="text/plain">
                        <h3 class="form-title">Application Form</h3>
                        <p class="form-subtitle">Join our passionate team of coffee enthusiasts</p>
                        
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
                            <div class="file-upload-container">
                                <label for="cv" class="file-upload-label">
                                    <i class="fas fa-file-pdf file-upload-icon"></i>
                                    Upload CV (PDF/DOC only)
                                </label>
                                <div class="custom-file-upload">
                                    <input type="file" id="cv" name="cv" accept=".pdf, .doc, .docx" required class="file-input">
                                    <label for="cv" class="file-label">
                                        <i class="fas fa-upload"></i>
                                        <span>Choose File</span>
                                    </label>
                                    <span class="file-name">No file chosen</span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <div class="file-upload-container">
                                <label for="photo" class="file-upload-label">
                                    <i class="fas fa-image file-upload-icon"></i>
                                    Upload Photo (Max 200KB, Image only)
                                </label>
                                <div class="custom-file-upload">
                                    <input type="file" id="photo" name="photo" accept="image/*" required class="file-input">
                                    <label for="photo" class="file-label">
                                        <i class="fas fa-upload"></i>
                                        <span>Choose File</span>
                                    </label>
                                    <span class="file-name">No file chosen</span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-actions">
                            <button type="submit" class="submit-btn">SUBMIT</button>
                            <button type="reset" class="reset-btn">CLEAR FORM</button>
                        </div>
                    </form>
                    <!-- = End Application Form = -->
                </div>
            </div>
        </section>
        <!-- == End Join Us Section == -->
    </main>
    <!-- ==== End Main Content ==== -->

<?php
    // Include the scroll to top button
    include 'includes/scroll_top.inc';
    
    // Include the footer
    include 'includes/footer.inc';
?>