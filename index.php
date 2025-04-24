<?php
    // Page-specific variables
    $pageTitle = 'Brew & Go. Coffee - Premium Coffee Experience in Kuching';
    $pageDescription = 'Brew & Go. Coffee - Experience the finest coffee in Kuching. We offer a variety of artisanal coffee, tea, and non-coffee beverages.';
    $loadingText = 'Espresso Yourself Daily!';
    
    // Include the header
    include 'includes/header.inc';
    
    // Include the navigation
    include 'includes/nav.inc';

    // Include the loading screen
    include 'includes/loading_screen.inc';
?>

    <!-- ==== Main Content ==== -->
    <main>
        <!-- == Hero Section with Image Slider == -->
        <section class="slider-container" id="hero-section">
            <div class="slider">
                <input type="radio" id="slide1" checked>
                <div class="slides">
                    <div class="slide">
                        <img src="images/main_slider1.jpg" alt="Coffee Shop Interior">
                        <div class="slide-overlay"></div>
                        <div class="slide-content">
                            <span class="established">Est. 2021</span>
                            <h2>Welcome to<br><span class="bold">Brew &amp; Go.</span></h2>
                            <p>Experience the finest coffee in Kuching</p>
                            <a href="product1.php" class="luxury-btn">Explore Our Menu</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- == End Hero Section == -->

        <!-- == Introduction Section == -->
        <section class="introduction" id="introduction">
            <div class="intro-container">
                <div class="intro-content">
                    <h2 class="intro-title" id="intro-title">Our <span>Story</span></h2>
                    <?php include 'includes/intro_separator.inc'; ?>
                    <p class="intro-text">
                        Born from a passion for exceptional coffee, Brew &amp; Go. began as a humble home-based venture in 2023, crafting beverages that speak to the soul of Kuching.
                    </p>
                    <p class="intro-text">
                        Our dedication to quality and artisanal approach quickly resonated with coffee enthusiasts, leading to our first kiosk at One Jaya Mall in early 2024. The journey continued with our second location at Plaza Merdeka Shopping Centre, marking another milestone in our commitment to bringing refined coffee experiences to the community.
                    </p>
                    <p class="intro-text">
                        Beyond our signature coffee selections, we offer a curated range of non-coffee alternatives including matcha and chocolate creations, each prepared with the same meticulous attention to detail that defines our brand.
                    </p>
                </div>
                <div class="intro-images-container">
                    <div class="intro-image intro-image-left">
                        <img src="images/introduction.jpg" alt="Our Coffee Shop Interior">
                    </div>
                    <div class="intro-image intro-image-right">
                        <img src="images/introduction2.jpg" alt="Our Coffee Kiosk">
                    </div>
                </div>
            </div>
        </section>
        <!-- == End Introduction Section == -->

        <!-- == Promotion Section == -->
        <section class="promotion-section">
            <div class="promotion-container">
                <div class="promotion-content">
                    <h2 class="promotion-title">Latest <span>Promotion</span></h2>
                    
                    <?php include 'includes/intro_separator.inc'; ?>
                    
                    <div class="promotion-wrapper">
                        <div class="promotion-card">
                            <div class="promotion-details">
                                <h3 class="promotion-subtitle">EXCLUSIVE REWARDS</h3>
                                
                                <div class="promotion-message">
                                    <p class="promotion-main">
                                        <span class="text-normal">Get</span> 
                                        <span class="highlight">1 FREE DRINKS</span> 
                                        <span class="text-normal">and</span> 
                                        <span class="highlight">RM10 VOUCHER</span>
                                    </p>
                                    <p class="promotion-condition">
                                        if you topup with a <span class="condition-highlight">minimum of RM50!</span>
                                    </p>
                                </div>
                                
                                <div class="promotion-location" id="location-animation">
                                    <div class="location-icon">
                                        <span class="icon-dot"></span>
                                    </div>
                                    <p>Only available at our Plaza Merdeka outlet</p>
                                </div>
                                <div class="promotion-validity">
                                    <span class="validity-label">Valid during:</span>
                                    <span class="validity-date">March 2025 only</span>
                                </div>
                            </div>
                        </div>
                        <div class="coffee-image">
                            <img src="images/coffee.png" alt="Coffee Cup Illustration">
                            <!-- Image inspired by: https://www.freepik.com/premium-vector/continuous-one-line-drawing-cup-coffee-minimalist-design-minimalism-style_20096401.htm#fromView=image_search&page=1&position=14&uuid=d4549288-470e-4dcd-b98c-32db14db3158&query=Coffee+Cup+Outline -->
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- == End Promotion Section == -->

        <!-- == Latest News Section == -->
        <section class="news-section">
            <div class="news-container">
                <h2 class="news-title">Latest <span>News</span></h2>
                
                <?php include 'includes/intro_separator.inc'; ?>
                
                <div class="news-grid">
                    <article class="news-item">
                        <div class="news-image">
                            <img src="images/news1.jpg" alt="GrabFood Delivery">
                            <div class="news-date">
                                <span class="news-month">MAR</span>
                                <span class="news-day">7</span>
                                <span class="news-year">2025</span>
                            </div>
                        </div>
                        <div class="news-content">
                            <h3 class="news-item-title">Skip the Queue - Order via GrabFood!</h3>
                            <p class="news-text">Beat the traffic and enjoy your favorite Brew & Go beverages delivered straight to your doorstep! We've partnered with GrabFood to bring you a seamless ordering experience. Check out our exclusive GrabFood promotions including bundle deals and special discounts. Plus, GrabFood members get additional perks on selected items!</p>
                        </div>
                    </article>
                    
                    <article class="news-item">
                        <div class="news-image">
                            <img src="images/news2.jpg" alt="Pistachio Latte">
                            <div class="news-date">
                                <span class="news-month">FEB</span>
                                <span class="news-day">26</span>
                                <span class="news-year">2025</span>
                            </div>
                        </div>
                        <div class="news-content">
                            <h3 class="news-item-title">
                                <span class="icon" role="img" aria-label="Crown">👑</span> 
                                Pistachio Latte - Our Best Seller!
                            </h3>
                            <p class="news-text">Experience the luxurious taste of our signature Pistachio Latte, crafted with real pistachio for an authentic flavor profile. This customer favorite delivers a perfectly balanced creamy and nutty vibe that keeps coffee enthusiasts coming back for more. Available hot or iced at all our locations!</p>
                        </div>
                    </article>
                    
                    <article class="news-item">
                        <div class="news-image">
                            <img src="images/news3.jpg" alt="Brew & Go 2.0 at Plaza Merdeka">
                            <div class="news-date">
                                <span class="news-month">FEB</span>
                                <span class="news-day">22</span>
                                <span class="news-year">2025</span>
                            </div>
                        </div>
                        <div class="news-content">
                            <h3 class="news-item-title">
                                Brew & Go 2.0 is now brewing at Plaza Merdeka! 
                                <span class="icon" role="img" aria-label="Hearts">♥️♥️</span>
                            </h3>
                            <p class="news-text">We're thrilled to announce the grand opening of our newest location at Plaza Merdeka! Visit Brew & Go 2.0 to experience our expanded menu, enhanced seating area, and the same exceptional coffee you've come to love. Come celebrate with us and enjoy special opening promotions available exclusively at our new location.</p>
                        </div>
                    </article>
                </div>
                
                <div class="location-container">
                    <div class="elegant-locations">
                        <h3 class="location-heading">Our Locations</h3>
                        <div class="location-item">
                            <span class="elegant-pin"><i class="fas fa-map-marker-alt"></i></span>
                            <div class="location-details">
                                <a href="#location1-lightbox" class="location-name">One Jaya Mall</a>
                                <span class="location-address">Main Entrance</span>
                                <span class="location-hours">9am - 6pm daily</span>
                            </div>
                        </div>
                        <div class="location-item">
                            <span class="elegant-pin"><i class="fas fa-map-marker-alt"></i></span>
                            <div class="location-details">
                                <a href="#location2-lightbox" class="location-name">Plaza Merdeka</a>
                                <span class="location-address">Level 1, Shopping Centre</span>
                                <span class="location-hours">10am - 10pm daily</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- == End News Section == -->
    </main>
    <!-- ==== End Main Content ==== -->

    <!-- ==== Lightboxes for Location Images ==== -->
    <?php
    // One Jaya Mall Location Lightbox
    $lightbox_id = "location1-lightbox";
    $image_src = "images/location1.jpg";
    $alt_text = "One Jaya Mall location interior view";
    include 'includes/lightbox.inc';
    
    // Plaza Merdeka Location Lightbox
    $lightbox_id = "location2-lightbox";
    $image_src = "images/location2.jpg";
    $alt_text = "Plaza Merdeka Location";
    include 'includes/lightbox.inc';
    ?>
    <!-- ==== End Lightboxes ==== -->
    
<?php
    // Include the scroll to top button
    include 'includes/scroll_top.inc';
    
    // Include the footer
    include 'includes/footer.inc';
?>
