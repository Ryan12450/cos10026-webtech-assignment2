<?php
    // Page-specific variables
    $pageTitle = 'Acknowledgements - Brew & Go. Coffee';
    $pageDescription = 'Brew & Go. Coffee - Acknowledgements and references for resources used in the development of our website.';
    $loadingText = 'Espresso Yourself Daily!';

    // Include the header
    include 'includes/header.inc';

    // Include the navigation
    include 'includes/nav.inc';
?>


    <!-- ==== Main Content ==== -->
    <main>
        <?php
            // Banner variables
            $bannerImage = "images/coffee-banner.jpg";
            $bannerTitle = "Acknowledgement";
            $bannerDescription = "We extend our gratitude to all those who contributed";
            $bannerAlt = "Acknowledgements Banner";
            
            // Include the banner
            include 'includes/banner.inc';
        ?>

        <!-- == Acknowledgement Section == -->
        <section class="acknowledgement-section">
            <div class="attribution-heading">
                <h2 class="section-title">Resources</h2>
                
                <?php include 'includes/intro_separator.inc'; ?>
                
                <p class="ack-text">We would like to extend our gratitude to all the resources, platforms, and creators whose work has contributed to the development of the Brew & Go Coffee website. This page acknowledges all external resources, techniques, and inspirations used in our website's development.</p>
            </div>

            <!-- Image Gallery Grid -->
            <div class="gallery-ack-container">     
                <div class="gallery-ack-grid">
                    <div class="gallery-ack-item">
                        <img src="images/gallery1.jpg" alt="Gallery1">
                        <div class="gallery-ack-caption">(つ╥﹏╥)つ ☕</div>
                    </div>
                    <div class="gallery-ack-item">
                        <img src="images/gallery2.jpg" alt="Gallery">
                        <div class="gallery-ack-caption">⋆˚✿˖°☕︎ ⋆˚✿˖°</div>
                    </div>
                    <div class="gallery-ack-item">
                        <img src="images/gallery3.jpg" alt="Gallery">
                        <div class="gallery-ack-caption">⋆˚✿˖°☕︎ ⋆˚✿˖°</div>
                    </div>
                    <div class="gallery-ack-item">
                        <img src="images/gallery4.jpg" alt="Gallery">
                        <div class="gallery-ack-caption">૮₍ ˶ᵔ ꒳ ᵔ˶ ₎ა ͜☕♡</div>
                    </div>
                </div>
            </div>

            <div class="ack-container">
                <div class="ack-section">
                    <h2 class="ack-title">Brew &amp; Go Owned Content</h2>
                    <p class="ack-text">The following images and content were sourced directly from Brew &amp; Go Coffee's social media and are owned by the company:</p>
                    
                    <div class="ack-resource-section">
                        <h3 class="ack-subtitle">Brew &amp; Go Images &amp; Company Logo</h3>
                        <ul class="ack-list">
                            <li><strong>Menu & Shop Images</strong>
                                <p class="implementation-note">Used in: index.html, past_activities.html, current_activities.html, and all menu pages (product1.html, product2.html, product3.html, product4.html)</p>
                                <p>Source: <a href="https://www.facebook.com/people/Brew-Go-Coffee/61554234958482/" target="_blank">Brew & Go Coffee - Facebook</a> and <a href="https://www.instagram.com/brewngo.coffee" target="_blank">Brew & Go Coffee - Instagram</a></p>
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="ack-section">
                    <h2 class="ack-title">External Images &amp; Media</h2>
                    <p class="ack-text">The following images and media resources were sourced from external websites:</p>
                    
                    <div class="ack-resource-section">
                        <h3 class="ack-subtitle">Banner &amp; Coming Soon Images</h3>
                        <ul class="ack-list">
                            <li><strong>Pinterest and Unsplash</strong>
                                <p class="implementation-note">Used in: Banner image of every page except index.html, coming soon images in all menu pages</p>
                                <p>Source: <a href="https://www.pinterest.com/" target="_blank">Pinterest</a> and <a href="https://unsplash.com/" target="_blank">Unsplash</a></p>
                            </li>
                        </ul>
                    </div>
                        
                        <div class="ack-resource-section">
                            <h3 class="ack-subtitle">Latest Promotion Image</h3>
                            <ul class="ack-list">
                                <li><strong>Freepik</strong>
                                    <p class="implementation-note">Used in: Latest Promotion image on index.html</p>
                                    <p>Source: <a href="https://www.freepik.com/" target="_blank">Freepik</a></p>
                                </li>
                            </ul>
                        </div>
                    
                    <div class="ack-resource-section">
                        <h3 class="ack-subtitle">Cursor</h3>
                        <ul class="ack-list">
                            <li><strong>Custom Bean Cursor</strong>
                                <p class="implementation-note">Used in: Throughout the entire website</p>
                                <p>Source: <a href="https://icons8.com/" target="_blank">Icons8</a></p>
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="ack-section">
                    <h2 class="ack-title">Icons &amp; Typography</h2>
                    <div class="ack-resource-section">
                        <h3 class="ack-subtitle">Icon Libraries</h3>
                        <ul class="ack-list">
                            <li><strong>Icon Library</strong>
                                <p class="implementation-note">Used in: Navigation, footer, index, activity pages, join us, enquiry, membership, login and registration</p>
                                <p>Source: <a href="https://fontawesome.com/" target="_blank">Font Awesome</a></p>
                            </li>
                        </ul>
                    </div>
                    
                    <div class="ack-resource-section">
                        <h3 class="ack-subtitle">Fonts</h3>
                        <ul class="ack-list">
                            <li><strong>Poppins</strong>
                                <p class="implementation-note">Used in: Body text, paragraphs, navigation items, general content</p>
                                <p>Source: <a href="https://fonts.google.com/specimen/Poppins" target="_blank">Google Fonts</a></p>
                            </li>
                            <li><strong>Amandine</strong>
                                <p class="implementation-note">Used in: Main headings, section titles, decorative text elements</p>
                                <p>Source: <a href="https://www.fonnts.com/" target="_blank">Fonnts.com</a></p>
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="ack-section">
                    <h2 class="ack-title">Color Palette &amp; Visual Design</h2>
                    <div class="ack-resource-section">
                        <ul class="ack-list">
                            <li><strong>Website Color Scheme</strong>
                                <p class="implementation-note">Used in: All colors throughout the site (backgrounds, text, buttons, accents)</p>
                                <p>Source: <a href="https://coolors.co/" target="_blank">Coolors.co</a></p>
                            </li>
                            <li><strong>Gradient Effects</strong>
                                <p class="implementation-note">Used in: CTA buttons, section backgrounds, hover effects</p>
                                <p>Source: <a href="https://cssgradient.io/" target="_blank">CSS Gradient</a></p>
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="ack-section">
                    <h2 class="ack-title">Website Structure &amp; Layout</h2>
                    <div class="ack-resource-section">
                        <ul class="ack-list">
                            <li><strong>Navigation Bar</strong>
                                <p class="implementation-note">Used in: Top of every page</p>
                                <p>Source: <a href="https://www.w3schools.com/css/css_navbar.asp" target="_blank">W3Schools - CSS Navigation Bar</a></p>
                            </li>
                            <li><strong>Footer Layout</strong>
                                <p class="implementation-note">Used in: Bottom of all pages</p>
                                <p>Source: <a href="https://developer.mozilla.org/en-US/docs/Web/CSS/CSS_Grid_Layout/Basic_Concepts_of_Grid_Layout" target="_blank">MDN Web Docs - CSS Grid Layout</a></p>
                            </li>
                            <li><strong>Form Layout</strong>
                                <p class="implementation-note">Used in: Registration and Enquiry forms</p>
                                <p>Source: <a href="https://www.elegantthemes.com/blog/divi-resources/how-to-require-a-terms-and-conditions-agreement-on-your-contact-form" target="_blank">Web.dev - Learn Forms</a></p>
                            </li>
                            <li><strong>Product Menu Layout</strong>
                                <p class="implementation-note">Used in: All menu pages (Basic Brew, Artisan Brew, Non-Coffee, Hot Beverages)</p>
                                <p>Source: <a href="https://mahamfathy.github.io/Restaurant-Menu/" target="_blank">W3Schools - Product Cards</a></p>
                            </li>
                            <li><strong>Homepage Hero Section</strong>
                                <p class="implementation-note">Used in: Main banner area on homepage</p>
                                <p>Source: <a href="https://onepagelove.com/tag/coffee" target="_blank">One Page Love - Coffee Templates</a></p>
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="ack-section">
                    <h2 class="ack-title">Navigation &amp; Form Components</h2>
                    <div class="ack-resource-section">
                        <ul class="ack-list">
                            <li><strong>Advanced Dropdown Navigation Menu</strong>
                                <p class="implementation-note">Used in: "Menu" and "Activities" dropdowns</p>
                                <p>Source: <a href="https://tympanus.net/codrops/2013/08/13/multi-level-push-menu/" target="_blank">Codrops - Multi-Level Push Menu</a></p>
                            </li>
                            <li><strong>Floating Label Form Field Animation</strong>
                                <p class="implementation-note">Used in: All input fields on registration and enquiry forms</p>
                                <p>Source: <a href="https://material.io/components/text-fields" target="_blank">Material Design</a></p>
                            </li>
                            <li><strong>CSS Animations with @keyframes</strong>
                                <p class="implementation-note">Used in: Pulse effect on notification dots, fadeUp animations on content sections</p>
                                <p>Source: <a href="https://developer.mozilla.org/en-US/docs/Web/CSS/CSS_animations/Using_CSS_animations" target="_blank">MDN Web Docs</a></p>
                            </li>
                            <li><strong>Image Caption Overlay Animation</strong>
                                <p class="implementation-note">Used in: All product images on menu pages</p>
                                <p>Source: <a href="https://tympanus.net/codrops/2013/06/18/caption-hover-effects/" target="_blank">Codrops - Caption Hover Effects</a></p>
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="ack-section">
                    <h2 class="ack-title">UI Components</h2>
                    <div class="ack-resource-section">
                        <ul class="ack-list">
                            <li><strong>Advanced Testimonial Box</strong>
                                <p class="implementation-note">Used in: Testimonial sections on Join Us page</p>
                                <p>Source: <a href="https://freefrontend.com/css-testimonials/" target="_blank">Free Frontend</a></p>
                            </li>
                            <li><strong>Scroll-to-Top Button</strong>
                                <p class="implementation-note">Used in: All pages, bottom right corner</p>
                                <p>Source: <a href="https://www.w3schools.com/howto/howto_js_scroll_to_top.asp" target="_blank">W3Schools</a></p>
                            </li>
                            <li><strong>Google Maps Integration</strong>
                                <p class="implementation-note">Used in: Join Us and Enquiry page to display coffee shop location</p>
                                <p>Source: <a href="https://developers.google.com/maps/documentation/embed/get-started" target="_blank">Google Maps Platform</a></p>
                            </li>
                            <li><strong>3D Flipcard Profile Image</strong>
                                <p class="implementation-note">Used in: Team member profile images on team profile pages</p>
                                <p>Source: <a href="https://3dtransforms.desandro.com/card-flip" target="_blank">Desandro</a></p>
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="ack-section">
                    <h2 class="ack-title">Responsive Design</h2>
                    <div class="ack-resource-section">
                        <ul class="ack-list">
                            <li><strong>Responsive Layout Techniques</strong>
                                <p class="implementation-note">Used in: Entire website for different screen sizes</p>
                                <p>Source: <a href="https://developer.mozilla.org/en-US/docs/Web/CSS/CSS_media_queries/Using_media_queries" target="_blank">MDN Web Docs</a></p>
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="ack-section">
                    <h2 class="ack-title">Special Effects</h2>
                    <div class="ack-resource-section">
                        <ul class="ack-list">
                            <li><strong>Shining Button Effect</strong>
                                <p class="implementation-note">Used in: "Be Part of Our Events" button on Coming Soon page</p>
                                <p>Source: <a href="https://www.w3schools.com/howto/howto_css_animate_buttons.asp" target="_blank">W3Schools</a></p>
                            </li>
                            <li><strong>Terms and Conditions Popup</strong>
                                <p class="implementation-note">Used in: Terms & Conditions popup on Registration page</p>
                                <p>Source: <a href="https://www.w3schools.com/howto/howto_css_modals.asp" target="_blank">W3Schools</a></p>
                            </li>
                            <li><strong>Interactive Story Section Images</strong>
                                <p class="implementation-note">Used in: "Our Story" section on homepage</p>
                                <p>Source: <a href="https://tympanus.net/codrops/2011/11/02/original-hover-effects-with-css3/" target="_blank">Codrops</a></p>
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="ack-section">
                    <h2 class="ack-title">Loading Page Animation</h2>
                    <div class="ack-resource-section">
                        <ul class="ack-list">
                            <li><strong>Unique Loading Page Animation</strong>
                                <p class="implementation-note">Used in: Entire website when the user refresh</p>
                                <p>Source: <a href="https://app.lottiefiles.com/animation/043d1e69-ce29-4b9c-b150-96995712148b?channel=web&source=public-animation&panel=download&from=download" target="_blank">Animation - LottieFiles Paltform</a></p>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- = Acknowledgement Footer = -->
                <div class="ack-footer">
                    <p>&copy; 2025 Brew &amp; Go. Coffee | All Rights Reserved</p>
                </div>
                <!-- = End Acknowledgement Footer = -->
            </div>
        </section>
        <!-- == End Acknowledgement Section == -->
    </main>
    <!-- ==== End Main Content ==== -->

<?php
    // Include the scroll to top button
    include 'includes/scroll_top.inc';
    
    // Include the footer
    include 'includes/footer.inc';
?>