<?php
    // Page-specific variables
    $pageTitle = 'Coming Soon - Brew & Go. Coffee';
    $pageDescription = 'Brew & Go. Coffee - Upcoming Activities. Discover our future coffee events, workshops, and community gatherings.';
    $loadingText = 'Brewed for Moments That Matter.';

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
            $bannerTitle = "Upcoming Activities";
            $bannerDescription = "Memorable Coffee Experiences";
            $bannerAlt = "Coming Soon Banner";
            
            // Include the banner
            include 'includes/banner.inc';
        ?>

        <!-- == Coming Soon Section == -->
        <section class="center-highlights-container">
            <h2 class="visually-hidden">Upcoming Activities Highlights</h2>
            <article class="activities-section centered-section">
                <h2 class="section-title text-center">Upcoming Events</h2>
                
                <?php include 'includes/intro_separator.inc'; ?>
                
                <div class="section-content">
                    <p class="section-intro text-center">Exciting experiences are on the horizon! Get ready for exclusive promotions, special gatherings, and limited-time offers designed just for our coffee-loving community. Stay tuned for more details!</p>
                    
                    <section class="events-highlight">
                        <h3 class="highlight-subtitle">Coming Soon</h3>
                        <ol class="events-ol">
                            <li>
                                <article class="event-item">
                                    <h4 class="event-title">No upcoming events yet</h4>
                                    <p class="event-description">There are no upcoming activities at the moment, but stay tuned for exciting events and exclusive promotions coming your way soon</p>
                                </article>
                            </li>
                        </ol>
                    </section>
                                        
                    <!-- Added Statistics Table -->
                    <?php include 'includes/statistics_table.inc'; ?>
                </div>
            </article>
        </section>
        <!-- == End Coming Soon Section == -->
        
        <section class="coffee-facts-section">
            <div class="activities-container dark-theme">
                <h2 class="section-title text-center coffee-facts-title">Fun <span>Coffee</span> Facts</h2>
                <article class="activities-content">
                    <h2>Coffee Knowledge and Resources</h2>
                    <!-- References Section -->
                    <section class="references-section">
                        <h3 class="visually-hidden">Coffee Facts and References</h3>
                        
                        <div class="events-dl">
                            <!-- First fact group -->
                            <fieldset class="fact-group">
                                <dl>
                                    <dt>Coffee's Origin</dt>
                                    <dd>Coffee was first discovered in Ethiopia, where legend says a goat herder named Kaldi noticed his goats becoming energetic after eating coffee cherries.</dd>
                                    
                                    <dt>World's Most Popular Drink</dt>
                                    <dd>Coffee is the second most consumed beverage in the world, right after water, with over 2.25 billion cups enjoyed daily.</dd>
                                    
                                    <dt>Espresso vs. Drip Coffee</dt>
                                    <dd>Despite its strong flavor, espresso contains less caffeine per serving than a standard cup of drip coffee due to its smaller volume.</dd>
                                </dl>
                            </fieldset>
                            
                            <!-- Second fact group -->
                            <fieldset class="fact-group">
                                <dl>
                                    <dt>The Coffee Belt</dt>
                                    <dd>All coffee is grown in a region known as the "Coffee Belt," which spans the equator across Central and South America, Africa, and Asia.</dd>
                                    
                                    <dt>Decaf Still Has Caffeine</dt>
                                    <dd>Decaffeinated coffee isn't completely caffeine-free—it still contains about 2-5 milligrams of caffeine per cup.</dd>
                                    
                                    <dt>Coffee's Role in the Enlightenment</dt>
                                    <dd>Coffeehouses in 17th-century Europe were known as "penny universities," where intellectuals gathered to discuss ideas over coffee.</dd>
                                </dl>
                            </fieldset>
                            
                            <!-- Third fact group -->
                            <fieldset class="fact-group">
                               <dl>
                                    <dt>Instant Coffee Invention</dt>
                                    <dd>Instant coffee was first created in 1901 by Japanese scientist Satori Kato and became popular during World War II for its convenience.</dd>
                                    
                                    <dt>Longest Coffee Break</dt>
                                    <dd>The record for the longest coffee break is 10 hours—set by a Swedish company encouraging employees to enjoy fika, their traditional coffee break.</dd>
                                    
                                    <dt>Coffee Bean Types</dt>
                                    <dd>There are two main types of coffee beans: Arabica and Robusta. Arabica is known for its smooth, complex flavor while Robusta has more caffeine.</dd>
                                </dl>
                            </fieldset>
                        </div>
                    </section>
                    
                    <!-- Call to Action -->
                    <section class="activities-cta" id="shining-cta">
                        <h3 class="cta-title">Be Part of Our Future Events</h3>
                        <p class="cta-text">Join our premium membership program to access exclusive coffee experiences and events.</p>
                        <a href="registration.php" class="cta-button">Become a Member</a>
                    </section>
                </article>
                
                <!-- Second Aside (Styled with 30% viewport width and right float) -->
                <?php include 'includes/activities_aside.inc'; ?>
            </div>
        </section>
    </main>
    <!-- ==== End Main Content ==== -->

<?php
    // Include the scroll to top button
    include 'includes/scroll_top.inc';
    
    // Include the footer
    include 'includes/footer.inc';
?>