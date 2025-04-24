<?php
    // Set page-specific variables for includes
    $pageTitle = "Enhancements - Brew & Go. Coffee";
    $pageDescription = "Brew & Go. Coffee - Web enhancements and special features implemented on our website.";
    $loadingText = "Loading Enhancements...";
    
    // Banner variables
    $bannerImage = "images/coffee-banner.jpg";
    $bannerTitle = "Enhancements";
    $bannerDescription = "Advanced techniques used in our website";
    $bannerAlt = "Coffee Enhancements Banner";
    
    // Include the header
    include 'includes/header.inc';
    
    // Include the navigation
    include 'includes/nav.inc';
?>

    <!-- ==== Main Content ==== -->
    <main>
        <!-- Include the banner -->
        <?php include 'includes/banner.inc'; ?>

        <!-- == Enhancements Section == -->
        <section class="enhancements-section">
            <div class="enhancement-container">
                <h2 class="section-title">Special Website Features</h2>
                
                <?php include 'includes/intro_separator.inc'; ?>
                
                <p class="enhancement-intro">
                    The following advanced web techniques have been implemented to enhance both the aesthetic appeal and functional 
                    capabilities of our website, providing a more engaging user experience.
                </p>
                
                <!-- Enhancement 1 -->
                <div class="enhancement-card">
                    <h3 class="enhancement-title">Custom Coffee Bean Cursor</h3>
                    <div class="enhancement-content">
                        <div class="enhancement-details">
                            <h4>How it Enhances Beyond Basic Requirements</h4>
                            <p>
                                This feature replaces the standard cursor with a custom coffee bean shape, creating a unique brand experience 
                                that reinforces the coffee theme throughout the entire website. This goes beyond basic cursor styling by 
                                implementing a completely custom cursor using a PNG image with transparency.
                            </p>
                            
                            <h4>Implementation Code</h4>
                            <div class="code-block">
                                <pre><code>:root {
    --cursor-bean: url('../images/bean_cursor.png') 8 8, auto;
}

* {
    cursor: var(--cursor-bean);
}

.form-checkbox input[type="checkbox"],
.submit-btn,
.reset-btn,
.terms-link,
.email-btn {
    cursor: var(--cursor-bean);
}</code></pre>
                            </div>
                            
                            <h4>Source/Reference</h4>
                            <p>
                                Technique adapted from CSS-Tricks: <a href="https://css-tricks.com/using-css-cursors/" target="_blank">https://css-tricks.com/using-css-cursors/</a>
                            </p>
                            
                            <h4>View Implementation</h4>
                            <p>
                                <a href="index.html#body" class="enhancement-link" target="_blank">View on Home Page <i class="fas fa-external-link-alt"></i></a>
                                <span class="location-note">This enhancement applies to the entire website - hover your cursor anywhere and notice the custom coffee bean cursor.</span>
                            </p>
                        </div>
                    </div>
                </div>
                
                <!-- Enhancement 2 -->
                <div class="enhancement-card">
                    <h3 class="enhancement-title">Advanced Dropdown Navigation Menu</h3>
                    <div class="enhancement-content">
                        <div class="enhancement-details">
                            <h4>How it Enhances Beyond Basic Requirements</h4>
                            <p>
                                Our dropdown menu implements advanced CSS techniques including sequential fade-in animations for menu items 
                                and a decorative pointer triangle using the CSS ::before pseudo-element. This creates a professional, polished 
                                navigation experience beyond simple dropdown functionality.
                            </p>
                            
                            <h4>Implementation Code</h4>
                            <div class="code-block">
                                <pre><code>.dropdown-content {
    position: absolute;
    top: 100%;
    left: 50%;
    min-width: 220px;
    padding: 0.6rem 0;
    background-color: rgba(30, 25, 22, 0.95);
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3);
    border-radius: 3px;
    border: 1px solid rgba(204, 173, 145, 0.15);
    transform: translateY(15px) translateX(-50%);
    visibility: hidden;
    opacity: 0;
    transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
    z-index: 100;
}

.dropdown-content::before {
    content: '';
    position: absolute;
    top: -4px;
    left: 50%;
    transform: translateX(-50%) rotate(45deg);
    width: 8px;
    height: 8px;
    background-color: rgba(30, 25, 22, 0.95);
    border-top: 1px solid rgba(204, 173, 145, 0.15);
    border-left: 1px solid rgba(204, 173, 145, 0.15);
    z-index: 101;
}

.dropdown:hover .dropdown-content {
    visibility: visible;
    opacity: 1;
    transform: translateY(5px) translateX(-50%);
    pointer-events: auto;
}

.dropdown-content li {
    list-style: none;
    opacity: 0;
    transition: var(--transition-default);
}

.dropdown:hover .dropdown-content li {
    opacity: 1;
}

.dropdown:hover .dropdown-content li:nth-child(1) { transition-delay: 0.1s; }
.dropdown:hover .dropdown-content li:nth-child(2) { transition-delay: 0.15s; }
.dropdown:hover .dropdown-content li:nth-child(3) { transition-delay: 0.2s; }
.dropdown:hover .dropdown-content li:nth-child(4) { transition-delay: 0.25s; }</code></pre>
                            </div>
                            
                            <h4>Source/Reference</h4>
                            <p>
                                Technique adapted from: <a href="https://tympanus.net/codrops/2013/08/13/multi-level-push-menu/" target="_blank">https://tympanus.net/codrops/2013/08/13/multi-level-push-menu/</a>
                            </p>
                            
                            <h4>View Implementation</h4>
                            <p>
                                <a href="index.html#nav-menu" class="enhancement-link" target="_blank">View in Navigation Bar <i class="fas fa-external-link-alt"></i></a>
                                <span class="location-note">Located in the navigation bar at the top of every page. Hover over the "Menu" or "Activities" options to see the dropdown animation and triangle pointer.</span>
                            </p>
                        </div>
                    </div>
                </div>
                
                <!-- Enhancement 3 -->
                <div class="enhancement-card">
                    <h3 class="enhancement-title">Floating Label Form Field Animation</h3>
                    <div class="enhancement-content">
                        <div class="enhancement-details">
                            <h4>How it Enhances Beyond Basic Requirements</h4>
                            <p>
                                This enhancement creates a sophisticated form interaction where labels smoothly float upward when fields are focused 
                                or filled. This improves form usability by maintaining context while freeing up space, all done with pure CSS without 
                                JavaScript.
                            </p>
                            
                            <h4>Implementation Code</h4>
                            <div class="code-block">
                                <pre><code>.input-container {
    position: relative;
    margin-bottom: 12px;
}

.input-container input {
    width: 100%;
    padding: 16px 18px;
    border: 1px solid rgba(191, 146, 86, 0.3);
    border-radius: 8px;
    font-size: 1.1rem;
    color: var(--primary-color);
    background-color: #f9f8f6;
    transition: all 0.3s ease;
    outline: none;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.03);
}

.input-container label {
    position: absolute;
    top: 50%;
    left: 18px;
    transform: translateY(-50%);
    font-size: 1.1rem;
    color: #8a7968;
    pointer-events: none;
    transition: all 0.3s ease;
    background-color: transparent;
    padding: 0 4px;
}

.input-container input:focus,
.input-container input:not(:placeholder-shown) {
    border-color: var(--accent-color);
    box-shadow: 0 0 8px rgba(191, 146, 86, 0.15);
    padding-top: 22px;
    padding-bottom: 10px;
}

.input-container input:focus + label,
.input-container input:not(:placeholder-shown) + label {
    top: 0;
    left: 10px;
    transform: translateY(-50%);
    font-size: 0.65rem;
    color: var(--accent-color);
    background-color: #f9f8f6;
    font-weight: 500;
}</code></pre>
                            </div>
                            
                            <h4>Source/Reference</h4>
                            <p>
                                Technique inspired by Material Design: <a href="https://material.io/components/text-fields" target="_blank">https://material.io/components/text-fields</a>
                            </p>
                            
                            <h4>View Implementation</h4>
                            <p>
                                <a href="registration.html#registration-form" class="enhancement-link" target="_blank">View on Registration Form <i class="fas fa-external-link-alt"></i></a>
                                <span class="location-note">On the registration page form fields - click into any input field and observe how the label floats upward as you type.</span>
                            </p>
                        </div>
                    </div>
                </div>
                
                <!-- Enhancement 4 -->
                <div class="enhancement-card">
                    <h3 class="enhancement-title">Coffee Facts Sliding Animation</h3>
                    <div class="enhancement-content">
                        <div class="enhancement-details">
                            <h4>How it Enhances Beyond Basic Requirements</h4>
                            <p>
                                We've implemented a sliding animation for the Coffee Facts section where fact groups appear with a smooth 
                                transition as users scroll through the content. This creates an engaging, interactive experience using 
                                pure CSS transitions and transforms without relying on JavaScript.
                            </p>
                            
                            <h4>Implementation Code</h4>
                            <div class="code-block">
                                <pre><code>.fact-group {
    position: absolute;
    width: calc(100% - 60px);
    left: 30px;
    padding: 5px 0;
    opacity: 0;
    visibility: hidden;
    animation: slide-groups 24s infinite;
    transition: opacity 0.8s ease, transform 0.8s ease;
}

.fact-group:nth-child(1) { 
    animation-delay: 0s;
    animation-fill-mode: forwards;
}
.fact-group:nth-child(2) { 
    animation-delay: 8s;
    animation-fill-mode: forwards;
}
.fact-group:nth-child(3) { 
    animation-delay: 16s;
    animation-fill-mode: forwards;
}

@keyframes slide-groups {
    0% {
        opacity: 0;
        visibility: visible;
        transform: translateX(-30px);
    }
    5% {
        opacity: 1;
        visibility: visible;
        transform: translateX(0);
    }
    28% {
        opacity: 1;
        visibility: visible;
        transform: translateX(0);
    }
    33% {
        opacity: 0;
        visibility: hidden;
        transform: translateX(30px);
    }
}</code></pre>
                            </div>
                            
                            <h4>Source/Reference</h4>
                            <p>
                                Based on techniques from: <a href="https://developer.mozilla.org/en-US/docs/Web/CSS/CSS_animations/Using_CSS_animations" target="_blank">https://developer.mozilla.org/en-US/docs/Web/CSS/CSS_animations/Using_CSS_animations</a>
                            </p>
                            
                            <h4>View Implementation</h4>
                            <p>
                                <a href="past_activities.html#coffee-facts-section" class="enhancement-link" target="_blank">View on Past Activities Page <i class="fas fa-external-link-alt"></i></a>
                                <span class="location-note">On the Past Activities page - scroll down to the "Fun Coffee Facts" section where each fact group slides in from alternating sides as you scroll through the content. Notice facts about The Coffee Belt, Decaf Still Has Caffeine, and Coffee's Role in the Enlightenment.</span>
                            </p>
                        </div>
                    </div>
                </div>
                
                <!-- Enhancement 5 -->
                <div class="enhancement-card">
                    <h3 class="enhancement-title">Image Caption Overlay Animation</h3>
                    <div class="enhancement-content">
                        <div class="enhancement-details">
                            <h4>How it Enhances Beyond Basic Requirements</h4>
                            <p>
                                Our product images feature elegant caption overlays that appear with sophisticated transform and opacity 
                                animations on hover. This creates a professional e-commerce experience while demonstrating advanced CSS 
                                transitions and transforms.
                            </p>
                            
                            <h4>Implementation Code</h4>
                            <div class="code-block">
                                <pre><code>.item-image {
    position: relative;
    height: 220px;
    overflow: hidden;
    border-radius: 8px;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
    transition: all 0.3s ease;
}

.item-image figcaption {
    position: absolute;
    bottom: -50px;
    left: 0;
    width: 100%;
    padding: 12px;
    background-color: rgba(49, 39, 29, 0.85);
    color: #fff;
    text-align: center;
    font-size: 0.95rem;
    transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    opacity: 0;
    transform: translateY(10px);
}

.item-image:hover figcaption {
    opacity: 1;
    bottom: 0;
    transform: translateY(0);
}

.item-image:hover img {
    transform: scale(1.08);
    filter: brightness(0.85);
}</code></pre>
                            </div>
                            
                            <h4>Source/Reference</h4>
                            <p>
                                Based on technique from: <a href="https://tympanus.net/codrops/2013/06/18/caption-hover-effects/" target="_blank">https://tympanus.net/codrops/2013/06/18/caption-hover-effects/</a>
                            </p>
                            
                            <h4>View Implementation</h4>
                            <p>
                                <a href="product1.html#product-gallery" class="enhancement-link" target="_blank">View on Product Pages <i class="fas fa-external-link-alt"></i></a>
                                <span class="location-note">Found on all product pages - hover over any product image to see the caption overlay animation that slides up with product details.</span>
                            </p>
                        </div>
                    </div>
                </div>
                
                <!-- Enhancement 6 -->
                <div class="enhancement-card">
                    <h3 class="enhancement-title">CSS Animations with @keyframes</h3>
                    <div class="enhancement-content">
                        <div class="enhancement-details">
                            <h4>How it Enhances Beyond Basic Requirements</h4>
                            <p>
                                Throughout the site, we've implemented various custom animations using the CSS @keyframes rule, 
                                demonstrating advanced animation techniques beyond simple transitions to create engaging visual elements.
                            </p>
                            
                            <h4>Implementation Code</h4>
                            <div class="code-block">
                                <pre><code>@keyframes pulse {
    0% { transform: scale(0.95); opacity: 0.8; }
    50% { transform: scale(1.05); opacity: 1; }
    100% { transform: scale(0.95); opacity: 0.8; }
}

@keyframes fadeUp {
    0% { opacity: 0; transform: translateY(30px); }
    100% { opacity: 1; transform: translateY(0); }
}

@keyframes slide-groups {
    0% {
        opacity: 0;
        visibility: visible;
        transform: translateX(-30px);
    }
    5% {
        opacity: 1;
        visibility: visible;
        transform: translateX(0);
    }
    28% {
        opacity: 1;
        visibility: visible;
        transform: translateX(0);
    }
    33% {
        opacity: 0;
        visibility: hidden;
        transform: translateX(30px);
    }
}</code></pre>
                            </div>
                            
                            <h4>Source/Reference</h4>
                            <p>
                                Based on techniques from: <a href="https://developer.mozilla.org/en-US/docs/Web/CSS/CSS_animations/Using_CSS_animations" target="_blank">MDN Web Docs - Using CSS Animations</a>
                            </p>
                            
                            <h4>View Implementation</h4>
                            <p>
                                <a href="index.html#hero-section" class="enhancement-link" target="_blank">View on Homepage Elements <i class="fas fa-external-link-alt"></i></a>
                                <span class="location-note">These animations can be seen throughout the website: the pulse animation on notification dots, fadeUp animations on content sections as you scroll down the homepage, and slide-groups animation in the Coffee Facts section on the Past Activities page.</span>
                            </p>
                        </div>
                    </div>
                </div>
                
                <!-- Enhancement 7 -->
                <div class="enhancement-card">
                    <h3 class="enhancement-title">Shining Button Effect</h3>
                    <div class="enhancement-content">
                        <div class="enhancement-details">
                            <h4>How it Enhances Beyond Basic Requirements</h4>
                            <p>
                                Our "Be Part of Our Events" CTA features a complex shining animation that traverses across the button and its section, 
                                using advanced positioning, pseudo-elements, and skew transforms to create a premium interactive element.
                            </p>
                            
                            <h4>Implementation Code</h4>
                            <div class="code-block">
                                <pre><code>.activities-cta {
    background: linear-gradient(135deg, #a16e53, #ccad91);
    border-radius: 8px;
    padding: 40px;
    text-align: center;
    color: #fff;
    position: relative;
    overflow: hidden;
    box-shadow: 0 15px 30px rgba(161, 110, 83, 0.2);
}

.activities-cta::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(to right, rgba(255, 255, 255, 0.1), rgba(255, 255, 255, 0));
    transform: skewX(-30deg) translateX(-100%);
    transition: transform 0.6s ease;
}

.activities-cta:hover::before {
    transform: skewX(-30deg) translateX(100%);
}

.cta-button {
    display: inline-block;
    padding: 14px 30px;
    background-color: #fff;
    color: #a16e53;
    font-family: var(--font-primary);
    font-size: 0.9rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 1px;
    text-decoration: none;
    border-radius: 6px;
    transition: all 0.3s ease;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
}

.cta-button:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
    color: #31271d;
}</code></pre>
                            </div>
                            
                            <h4>Source/Reference</h4>
                            <p>
                                Adapted from: <a href="https://www.w3schools.com/howto/howto_css_animate_buttons.asp" target="_blank">W3Schools - How To Animate Buttons with CSS</a>
                            </p>
                            
                            <h4>View Implementation</h4>
                            <p>
                                <a href="coming_soon.html#shining-cta" class="enhancement-link" target="_blank">View on Coming Soon Page <i class="fas fa-external-link-alt"></i></a>
                                <span class="location-note">On the Coming Soon page - look for the "Be Part of Our Events" button and CTA section which has a shining effect that traverses across it when you hover over the area.</span>
                            </p>
                        </div>
                    </div>
                </div>
                
                <!-- Enhancement 8 -->
                <div class="enhancement-card">
                    <h3 class="enhancement-title">Terms and Conditions Popup</h3>
                    <div class="enhancement-content">
                        <div class="enhancement-details">
                            <h4>How it Enhances Beyond Basic Requirements</h4>
                            <p>
                                We've implemented a sophisticated modal popup for terms and conditions with entrance animations 
                                and detailed styling. This creates a professional user experience for important legal information, 
                                using advanced CSS techniques.
                            </p>
                            
                            <h4>Implementation Code</h4>
                            <div class="code-block">
                                <pre><code>.terms-popup {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.7);
    display: none;
    justify-content: center;
    align-items: center;
    z-index: 2000;
    opacity: 0;
    transition: opacity 0.3s ease;
}

.terms-popup:target {
    display: flex;
    opacity: 1;
}

.terms-popup-content {
    background: #fff;
    width: 90%;
    max-width: 600px;
    max-height: 80vh;
    border-radius: 8px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
    overflow: hidden;
    position: relative;
    transform: translateY(20px);
    transition: transform 0.4s ease;
    border: 1px solid rgba(191, 146, 86, 0.2);
}

.terms-popup:target .terms-popup-content {
    transform: translateY(0);
}</code></pre>
                            </div>
                            
                            <h4>Source/Reference</h4>
                            <p>
                                Based on technique from: <a href="https://www.w3schools.com/howto/howto_css_modals.asp" target="_blank">https://www.w3schools.com/howto/howto_css_modals.asp</a>
                            </p>
                            
                            <h4>View Implementation</h4>
                            <p>
                                <a href="registration.php" class="enhancement-link" target="_blank">View on Registration Page <i class="fas fa-external-link-alt"></i></a>
                                <span class="location-note">On the Registration page - scroll down to the form and click the "Terms & Conditions" link to see the animated popup modal.</span>
                            </p>
                        </div>
                    </div>
                </div>
                
                <!-- Enhancement 9 -->
                <div class="enhancement-card">
                    <h3 class="enhancement-title">Interactive Story Section Images</h3>
                    <div class="enhancement-content">
                        <div class="enhancement-details">
                            <h4>How it Enhances Beyond Basic Requirements</h4>
                            <p>
                                In our "Our Story" section on the index page, images feature complex hover effects with rotation, elevation, 
                                and scale transformations. This creates an interactive storytelling experience that goes beyond static imagery.
                            </p>
                            
                            <h4>Implementation Code</h4>
                            <div class="code-block">
                                <pre><code>.intro-image {
    position: absolute;
    width: 75%;
    height: 380px;
    overflow: hidden;
    box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
    border: 5px solid #fff;
    transition: box-shadow 0.8s ease, transform 0.5s ease;
    z-index: 1;
}

.intro-image-left {
    top: 0;
    left: 0;
    z-index: 2;
    transform: rotate(-1deg);
}

.intro-image-right {
    bottom: 0;
    right: 0;
    z-index: 1;
    transform: rotate(1deg);
}

.intro-image:hover {
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
    transform: translateY(-5px) rotate(0deg);
    z-index: 3;
}

.intro-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 1.4s cubic-bezier(0.165, 0.84, 0.44, 1);
}</code></pre>
                            </div>
                            
                            <h4>Source/Reference</h4>
                            <p>
                                Based on technique from: <a href="https://tympanus.net/codrops/2011/11/02/original-hover-effects-with-css3/" target="_blank">https://tympanus.net/codrops/2011/11/02/original-hover-effects-with-css3/</a>
                            </p>
                            
                            <h4>View Implementation</h4>
                            <p>
                                <a href="index.html#introduction" class="enhancement-link" target="_blank">View in Our Story Section <i class="fas fa-external-link-alt"></i></a>
                                <span class="location-note">On the homepage - scroll down to the "Our Story" section and hover over the two images to see the rotation, elevation, and shadow effects.</span>
                            </p>
                        </div>
                    </div>
                </div>
                
                <!-- Enhancement 10 -->
                <div class="enhancement-card">
                    <h3 class="enhancement-title">Custom Font Integration</h3>
                    <div class="enhancement-content">
                        <div class="enhancement-details">
                            <h4>How it Enhances Beyond Basic Requirements</h4>
                            <p>
                                We've implemented multiple custom fonts via @font-face with proper fallbacks, ensuring a consistent brand 
                                identity across all browsers while optimizing performance with different font formats.
                            </p>
                            
                            <h4>Implementation Code</h4>
                            <div class="code-block">
                                <pre><code>@font-face {
    font-family: 'Poppins';
    src: url('../fonts/Poppins-Regular.ttf') format('truetype');
}

@font-face {
    font-family: 'Amandine';
    src: url('../font/fonnts.com-Amandine_Regular.otf') format('opentype');
    font-weight: normal;
    font-style: normal;
}

@font-face {
    font-family: 'Amandine Bold';
    src: url('../font/fonnts.com-Amandine_Bold.otf') format('opentype');
    font-weight: bold;
    font-style: normal;
}

:root {
    --font-primary: 'Poppins', sans-serif;
    --font-decorative: 'Amandine', cursive;
    --font-decorative-bold: 'Amandine Bold', 'Amandine', cursive;
}</code></pre>
                            </div>
                            
                            <h4>Source/Reference</h4>
                            <p>
                                Based on best practices from: <a href="https://css-tricks.com/snippets/css/using-font-face-in-css/" target="_blank">https://css-tricks.com/snippets/css/using-font-face-in-css/</a>
                            </p>
                            
                            <h4>View Implementation</h4>
                            <p>
                                <a href="index.html#intro-title" class="enhancement-link" target="_blank">View Custom Fonts in Headings <i class="fas fa-external-link-alt"></i></a>
                                <span class="location-note">Applied throughout the site - particularly noticeable in headings like "Our Story" and other section titles that use the custom Amandine fonts, while body text uses the Poppins font.</span>
                            </p>
                        </div>
                    </div>
                </div>
                
                <!-- Enhancement 11 -->
                <div class="enhancement-card">
                    <h3 class="enhancement-title">Responsive Design for iPad Pro</h3>
                    <div class="enhancement-content">
                        <div class="enhancement-details">
                            <h4>How it Enhances Beyond Basic Requirements</h4>
                            <p>
                                Our website features a dedicated responsive design for iPad Pro (1024x1366), ensuring optimal layout and usability on large tablets. This goes beyond standard breakpoints by providing tailored adjustments for navigation, banners, content grids, forms, and more, specifically for iPad Pro users.
                            </p>
                            <h4>Implementation Code</h4>
                            <div class="code-block">
                                <pre><code>/* iPad Pro Responsive Design (1024 x 1366) */
@media only screen and (min-width: 1024px) and (max-width: 1366px) and (orientation: portrait), 
       only screen and (min-width: 1024px) and (max-width: 1366px) and (orientation: landscape) {
    .navbar { padding: 0 25px; }
    .nav-links { gap: 15px; }
    .nav-links a { font-size: 0.95rem; padding: 0.45rem 0.45rem; }
    .dropdown-content { min-width: 200px; }
    .banner-title { font-size: 3.5rem; }
    .banner-description { font-size: 1.2rem; }
    .intro-container { gap: 80px; padding: 0 40px; }
    .news-container, .promotion-container, .registration-container { width: 95%; }
    .menu-items { grid-template-columns: repeat(3, 1fr); gap: 30px; }
    .item-image { height: 200px; }
    .menu-content { padding: 0 30px; }
    .registration-content { gap: 30px; width: 95%; }
    .benefits-card, .registration-form { min-width: 400px; padding: 40px; }
    .input-container input { padding: 14px 16px; }
    .event-item { padding: 25px; padding-left: 65px; }
    .gallery-grid { grid-template-columns: repeat(2, 1fr); gap: 25px; }
    .gallery-figure .figure-frame { height: 250px; }
    .promotion-card { width: 60%; }
    .promotion-details { padding: 35px 40px; }
    .promotion-main { font-size: 1.4rem; }
    .profile-container { width: 80%; }
    .profile-image-container { width: 220px; height: 220px; }
    .member-details-table { width: 90%; }
    .styled-aside { width: 35vw !important; }
    .info-layout-container { flex-direction: column; }
    .quick-access-aside { width: 100%; float: none; margin-bottom: 30px; }
    .menu-aside { padding: 40px; margin: 60px auto; }
    .enhancement-container { max-width: 900px; }
    .footer-container { gap: 20px; }
    .footer-section { width: 300px; }
    .lightbox img { max-width: 85vw; max-height: 85vh; }
    .elegant-locations { padding: 30px 40px; max-width: 480px; }
    .location-heading { font-size: 1.8rem; margin-bottom: 25px; }
    .elegant-pin { width: 32px; height: 32px; margin-right: 16px; font-size: 1.1rem; }
    .location-name { font-size: 1.1rem; }
    .location-address, .location-hours { font-size: 0.9rem; }
}
</code></pre>
                            </div>
                            <span class="note">This media query ensures the site layout and components are optimized for iPad Pro users, providing a tailored experience on large tablets.</span>
                            <h4>Source/Reference</h4>
                            <p>
                                Based on best practices from: <a href="https://developer.mozilla.org/en-US/docs/Web/CSS/CSS_media_queries/Using_media_queries" target="_blank">MDN Web Docs - Using Media Queries</a>
                            </p>
                            <h4>View Implementation</h4>
                            <p>
                                <a href="index.php" class="enhancement-link" target="_blank">View by Resizing Browser <i class="fas fa-external-link-alt"></i></a>
                                <span class="location-note">This applies to the entire website - resize your browser window to iPad Pro dimensions (1024x1366) in either orientation and observe how the layout, navigation, and content adapt specifically for large tablets.</span>
                            </p>
                        </div>
                    </div>
                </div>
                
                <!-- Enhancement 12 -->
                <div class="enhancement-card">
                    <h3 class="enhancement-title">Location Icon Animation</h3>
                    <div class="enhancement-content">
                        <div class="enhancement-details">
                            <h4>How it Enhances Beyond Basic Requirements</h4>
                            <p>
                                We've implemented a subtle but effective pulsing animation on location icons using CSS keyframes, 
                                which enhances user attention to physical locations without relying on JavaScript.
                            </p>
                            
                            <h4>Implementation Code</h4>
                            <div class="code-block">
                                <pre><code>.location-icon {
    width: 18px;
    height: 18px;
    margin-right: 12px;
    border: 1px solid var(--secondary-color);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
    overflow: hidden;
}

.location-icon::before {
    content: '';
    position: absolute;
    width: 100%;
    height: 100%;
    background: radial-gradient(circle at center, 
        rgba(204, 173, 145, 0.2) 0%,
        rgba(204, 173, 145, 0) 70%);
    opacity: 0.6;
}

.icon-dot {
    position: relative;
    display: block;
    width: 6px;
    height: 6px;
    background-color: var(--secondary-color);
    border-radius: 50%;
    box-shadow: 0 0 4px rgba(204, 173, 145, 0.5);
    animation: pulse 2s infinite ease-in-out;
}

@keyframes pulse {
    0% { transform: scale(0.95); opacity: 0.8; }
    50% { transform: scale(1.05); opacity: 1; }
    100% { transform: scale(0.95); opacity: 0.8; }
}</code></pre>
                            </div>
                            
                            <h4>Source/Reference</h4>
                            <p>
                                Adapted from: <a href="https://css-tricks.com/how-to-create-a-realistic-motion-blur-with-css-transitions/" target="_blank">https://css-tricks.com/how-to-create-a-realistic-motion-blur-with-css-transitions/</a>
                            </p>
                            
                            <h4>View Implementation</h4>
                            <p>
                                <a href="index.html#location-animation" class="enhancement-link" target="_blank">View on Home Page <i class="fas fa-external-link-alt"></i></a>
                                <span class="location-note">On the Home page - look for the promotion section where the location icon has a pulsing dot animation that indicates the availability of promotions at specific locations.</span>
                            </p>
                        </div>
                    </div>
                </div>
                
                <!-- Enhancement 13 -->
                <div class="enhancement-card">
                    <h3 class="enhancement-title">Advanced Testimonial Box</h3>
                    <div class="enhancement-content">
                        <div class="enhancement-details">
                            <h4>How it Enhances Beyond Basic Requirements</h4>
                            <p>
                                Our testimonials feature elegantly styled boxes with pseudo-element quote decorations and layered shadows. 
                                This creates a premium feel while demonstrating advanced CSS styling techniques.
                            </p>
                            
                            <h4>Implementation Code</h4>
                            <div class="code-block">
                                <pre><code>.testimonial-box {
    margin-top: 30px; 
    background-color: #f9f5f0; 
    border-radius: 8px; 
    padding: 30px; 
    position: relative; 
    box-shadow: 0 4px 15px rgba(0,0,0,0.08); 
    overflow: hidden;
}

.testimonial-quotes-overlay {
    position: absolute; 
    top: 0; 
    left: 0; 
    width: 100%; 
    height: 100%; 
    pointer-events: none; 
    opacity: 0.05;
}

.testimonial-quote-left {
    position: absolute; 
    top: 20px; 
    left: 20px; 
    font-size: 60px; 
    color: #000;
}

.testimonial-quote-right {
    position: absolute; 
    bottom: 20px; 
    right: 20px; 
    font-size: 60px; 
    color: #000;
}

.testimonial-content {
    position: relative;
}

.testimonial-text {
    font-style: italic; 
    color: #5a4a3f; 
    line-height: 1.6; 
    margin-bottom: 15px; 
    text-align: center;
}

.testimonial-author {
    text-align: center; 
    color: #bf9256; 
    font-weight: 500; 
    margin-top: 15px;
}</code></pre>
                            </div>
                            
                            <h4>Source/Reference</h4>
                            <p>
                                Inspired by: <a href="https://freefrontend.com/css-testimonials/" target="_blank">https://freefrontend.com/css-testimonials/</a>
                            </p>
                            
                            <h4>View Implementation</h4>
                            <p>
                                <a href="joinus.html#testimonial-box" class="enhancement-link" target="_blank">View on Join Us Page <i class="fas fa-external-link-alt"></i></a>
                                <span class="location-note">On the Join Us page - scroll down to find the testimonial box with the quote from Michael Lee, featuring decorative quote marks in the corners.</span>
                            </p>
                        </div>
                    </div>
                </div>
                
                <!-- Enhancement 14 -->
                <div class="enhancement-card">
                    <h3 class="enhancement-title">Scroll-to-Top Button</h3>
                    <div class="enhancement-content">
                        <div class="enhancement-details">
                            <h4>How it Enhances Beyond Basic Requirements</h4>
                            <p>
                                We've implemented a fixed-position scroll-to-top button with hover animations and smooth scrolling behavior
                                that enhances navigation on long pages. This feature uses pure CSS for animation and positioning, without
                                relying on JavaScript.
                            </p>
                            
                            <h4>Implementation Code</h4>
                            <div class="code-block">
                                <pre><code>/* Scroll-to-top button */
.scroll-top {
    position: fixed;
    bottom: 40px;
    right: 40px;
    z-index: 999;
    opacity: 0.85;
    transition: opacity 0.3s ease;
}

.scroll-top a {
    width: 50px;
    height: 50px;
    background: rgba(30, 25, 22, 0.85);
    border: 1px solid rgba(204, 173, 145, 0.3);
    border-radius: 50%;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
    text-decoration: none;
    transition: transform 0.3s ease, border-color 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
    overflow: hidden;
}

.scroll-top a:hover {
    transform: translateY(-5px);
    border-color: rgba(204, 173, 145, 0.6);
}

html {
    scroll-behavior: smooth;
}</code></pre>
                            </div>
                            
                            <h4>Source/Reference</h4>
                            <p>
                                Adapted from: <a href="https://www.w3schools.com/howto/howto_js_scroll_to_top.asp" target="_blank">https://www.w3schools.com/howto/howto_js_scroll_to_top.asp</a>
                            </p>
                            
                            <h4>View Implementation</h4>
                            <p>
                                <a href="index.html#top" class="enhancement-link" target="_blank">View Button at Bottom of Page <i class="fas fa-external-link-alt"></i></a>
                                <span class="location-note">Present on all pages - scroll down to the bottom of any page and look for the circular arrow button in the bottom right corner that smoothly returns you to the top.</span>
                            </p>
                        </div>
                    </div>
                </div>
                
                <!-- Enhancement 15 -->
                <div class="enhancement-card">
                    <h3 class="enhancement-title">Google Maps Integration</h3>
                    <div class="enhancement-content">
                        <div class="enhancement-details">
                            <h4>How it Enhances Beyond Basic Requirements</h4>
                            <p>
                                We've embedded an interactive Google Maps integration on the contact page, providing enhanced location information
                                for our coffee shop. The map is styled with custom CSS to match our website design, including rounded corners and
                                shadow effects.
                            </p>
                            
                            <h4>Implementation Code</h4>
                            <div class="code-block">
                                <pre><code>/* Google Maps integration */
.map-container {
    margin-top: 30px; 
    border-radius: 8px; 
    overflow: hidden;
}

.map-container iframe {
    width: 100%;
    height: 300px;
    border: 0;
}</code></pre>
                            </div>
                            
                            <h4>Source/Reference</h4>
                            <p>
                                Based on: <a href="https://developers.google.com/maps/documentation/embed/get-started" target="_blank">https://developers.google.com/maps/documentation/embed/get-started</a>
                            </p>
                            
                            <h4>View Implementation</h4>
                            <p>
                                <a href="enquiry.html#map-container" class="enhancement-link" target="_blank">View on Enquiry Page <i class="fas fa-external-link-alt"></i></a>
                                <span class="location-note">On the Enquiry page - scroll down to find the Google Maps embedded iframe showing our location with styled borders and shadow effects.</span>
                            </p>
                        </div>
                    </div>
                </div>
                
                <!-- Enhancement 16 - Additonal Information table -->
                <div class="enhancement-card">
                    <h3 class="enhancement-title">Additional Information Table</h3>
                    <div class="enhancement-content">
                        <div class="enhancement-details">
                            <h4>How it Enhances Beyond Basic Requirements</h4>
                            <p>
                                We've developed an interactive information table that highlights its borders when the corresponding quick access item is clicked, providing a visual cue to the relevant content.
                            </p>
                            
                            <h4>Implementation Code</h4>
                            <div class="code-block">
                                <pre><code>/* Additional Information Table*/
.info-layout-container {
    position: relative;
    max-width: 1200px;
    margin: 70px auto 100px; 
    display: flex;
    flex-direction: row;
    justify-content: space-between;
    gap: 30px;
}
                                    
.menu-aside-grid {
    flex: 1;
    padding: 40px;
    margin: 0;
    position: relative;
}
                                    
.info-container {
    margin-top: 30px;
}
                                    
.info-content {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    grid-template-rows: repeat(2, 1fr);
    gap: 20px;
    min-height: 400px;
}
                                    
.quick-access-aside {
    width: 280px;
    float: right;
    background-color: rgba(191, 146, 86, 0.05);
    border-radius: 10px;
    padding: 30px 20px;
    border-left: 3px solid var(--accent-color);
    position: relative;
    height: fit-content;
    align-self: flex-start;
}
                                    
.quick-access-aside .nav-title {
    font-family: var(--font-decorative);
    font-size: 1.4rem;
    color: var(--primary-color);
    margin-bottom: 20px;
    text-align: center;
    padding-bottom: 10px;
    position: relative;
}
                                    
.quick-access-aside .nav-title::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 50%;
    transform: translateX(-50%);
    width: 40px;
    height: 2px;
    background-color: var(--accent-color);
}
                                    
#milk-options-tab:checked ~ .info-layout-container .quick-access-aside label[for="milk-options-tab"],
#extra-shot-tab:checked ~ .info-layout-container .quick-access-aside label[for="extra-shot-tab"],
#price-legend-tab:checked ~ .info-layout-container .quick-access-aside label[for="price-legend-tab"],
#currency-tab:checked ~ .info-layout-container .quick-access-aside label[for="currency-tab"] {
    background-color: var(--accent-color);
    color: #fff;
    box-shadow: 0 5px 15px rgba(191, 146, 86, 0.3);
    transform: translateY(-3px);
}
                                    
#milk-options-tab:checked ~ .info-layout-container .milk-options-panel,
#extra-shot-tab:checked ~ .info-layout-container .extra-shot-panel,
#price-legend-tab:checked ~ .info-layout-container .price-legend-panel,
#currency-tab:checked ~ .info-layout-container .currency-panel {
    opacity: 1;
    transform: scale(1);
    box-shadow: 0 12px 25px rgba(191, 146, 86, 0.15);
    border-color: var(--accent-color);
    animation: highlight 1s ease;
    z-index: 2;
}</code></pre>
                            </div>
                            
                            <h4>Source/Reference</h4>
                            <p>
                                Based on: <a href="https://youtu.be/nfxhzVPnwV8?si=a9wVdz4h9xOQyvVO" target="_blank">https://youtu.be/nfxhzVPnwV8?si=a9wVdz4h9xOQyvVO</a>
                            </p>
                            
                            <h4>View Implementation</h4>
                            <p>
                                <a href="product1.html#info-layout-container" class="enhancement-link" target="_blank">View on Product Page <i class="fas fa-external-link-alt"></i></a>
                                <span class="location-note">On the Product page - scroll down to find the Additional Information table with styled borders and shadow effects, when the quick access buttons are clicked the respective table will have popout effect.</span>
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Enhancement 17 - Flipcard Profile Image -->
                <div class="enhancement-card">
                    <h3 class="enhancement-title">3D Flipcard Profile Image</h3>
                    <div class="enhancement-content">
                        <div class="enhancement-details">
                            <h4>How it Enhances Beyond Basic Requirements</h4>
                            <p>
                                Our team profile pages feature an interactive 3D flipcard effect for profile images that reveals 
                                a secondary image when hovered. This creates an engaging user experience by utilizing CSS 3D 
                                transforms, perspective properties, and backface visibility to create a realistic flip animation 
                                without any JavaScript.
                            </p>
                            
                            <h4>Implementation Code</h4>
                            <div class="code-block">
                                <pre><code>.profile-image-container {
    margin: 0 auto 60px;
    width: 250px;
    height: 250px;
    perspective: 1000px;
    border-radius: 50%;
    background: none;
    border: none;
    position: relative;
}

.profile-image-inner {
    position: relative;
    width: 100%;
    height: 100%;
    text-align: center;
    transition: transform 0.8s;
    transform-style: preserve-3d;
    cursor: pointer;
}

.profile-image-container:hover .profile-image-inner {
    transform: rotateY(180deg);
}

.profile-image, .profile-image-back {
    position: absolute;
    width: 100%;
    height: 100%;
    backface-visibility: hidden;
    border-radius: 50%;
    overflow: hidden;
    border: 2px solid #31271d;
    background-color: #fff;
}

.profile-image {
    z-index: 2;
}

.profile-img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    border-radius: 50%;
}

.profile-image-back {
    transform: rotateY(180deg);
}</code></pre>
                            </div>
                            
                            <h4>Source/Reference</h4>
                            <p>
                                Based on techniques from: <a href="https://3dtransforms.desandro.com/card-flip" target="_blank">https://3dtransforms.desandro.com/card-flip</a>
                            </p>
                            
                            <h4>View Implementation</h4>
                            <p>
                                <a href="aboutme1.html#profile-image" class="enhancement-link" target="_blank">View on Team Profile Pages <i class="fas fa-external-link-alt"></i></a>
                                <span class="location-note">On the team profile pages - hover over the circular profile image of team members to see it flip and reveal a secondary image with a smooth 3D rotation effect.</span>
                            </p>
                        </div>
                    </div>
                </div>
                
                <div class="enhancement-note">
                    <p>All enhancements have been implemented without the use of JavaScript as per assignment requirements. 
                       Each enhancement demonstrates advanced CSS techniques that go beyond basic requirements while enhancing the user experience.
                       The implementation techniques are properly cited with their sources, and links to view them in action are provided.</p>
                </div>
            </div>
        </section>
        <!-- == End Enhancements Section == -->

        <!-- ==== Scroll to Top Button ==== -->
        <?php
        // Include the scroll to top button
        include 'includes/scroll_top.inc';
        
        // Include the footer
        include 'includes/footer.inc';
        ?>
    </main>
    <!-- ==== End Main Content ==== -->