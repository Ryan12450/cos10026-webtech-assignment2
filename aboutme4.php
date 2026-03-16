<?php
    // Page-specific variables
    $pageTitle = 'Member Profile - Brew & Go. Coffee';
    $pageDescription = 'Brew & Go. Coffee - Member Profile. View and manage your membership details.';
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
            $bannerTitle = "Member Profile";
            $bannerDescription = "Get to know the team";
            $bannerAlt = "Coffee Profile Banner";
            
            // Include the banner
            include 'includes/banner.inc';
        ?>

        <!-- == Profile Section == -->
        <section class="profile-section">
            <div class="profile-container">
                <!-- = Basic Information = -->
                <header>
                    <h2 class="profile-name">Darren Chong Yue Yang</h2>
                    <p class="student-id">102777526</p>
                    <p class="course-info">Bachelor of Computer Science</p>
                </header>
                <!-- = End Basic Information = -->

                <!-- = Social Links = -->
                <nav class="social-links">
                    <a href="https://github.com/confuseion" class="social-link" title="GitHub" target="_blank">
                        <i class="fab fa-github"></i>
                    </a>
                    <a href="https://www.linkedin.com/in/darren-chong-072327217/" class="social-link" title="LinkedIn" target="_blank">
                        <i class="fab fa-linkedin"></i>
                    </a>
                    <a href="https://www.instagram.com/darrernn/" class="social-link" title="Instagram" target="_blank">
                        <i class="fab fa-instagram"></i>
                    </a>
                </nav>
                <!-- = End Social Links = -->

                <!-- Separator -->
                <?php include 'includes/intro_separator.inc'; ?>
                <!-- End Separator -->

                <!-- = Profile Image (Flip Card) = -->
                <figure class="profile-image-container">
                    <div class="profile-image-inner">
                        <div class="profile-image">
                            <img src="images/profile/darren1.png" alt="Profile Photo" class="profile-img">
                        </div>
                        <div class="profile-image-back">
                            <img src="images/profile/darren2.jpg" alt="Profile Photo" class="profile-img">
                        </div>
                    </div>
                </figure>
                <!-- = End Profile Image = -->

                <!-- = Personal Information Table = -->
                <div class="profile-info-table-container">
                    <table class="member-details-table">
                        <tr>
                            <th colspan="2">Personal Information</th>
                        </tr>
                        <tr>
                            <td>Demographic Information</td>
                            <td>
                                1st Year 2nd Semester<br>
                                Malaysian Chinese<br>
                            </td>
                        </tr>
                        <tr>
                            <td>Hometown</td>
                            <td>Kuching, Sarawak</td>
                        </tr>
                        <tr>
                            <td>Greatest Achievement</td>
                            <td> Silver award Kangaroo Math Competition</td>
                        </tr>
                        <tr>
                            <th colspan="2">Favorites</th>
                        </tr>
                        <tr>
                            <td>Books</td>
                            <td>Rick Riordan Books (Percy Jackson etc.)<br>
                            </td>
                        </tr>
                        <tr>
                            <td>Music</td>
                            <td>Jenny, Just the Girl - The Click Five<br>
                                Classic, Thank You, How Can i Forget - MKTO <br>
                                Stereo Hearts, Cupid's Chokehold - Gym Class Heroes <br>
                                My Love, Flying Without Wings, I Lay My Love on You - Westlife <br>
                                Paint My Love, 25 Minutes, Sleeping Child - Michael Learns to Rock <br>
                                Suzume, Sparkle, Nandemomaiya, Grand Escape, 愛にできることはまだあるかい - RADWIMPS <br>
                                Something Just Like This, Viva La Vida, A Sky Full of Stars - Coldplay
                            </td>
                        </tr>
                        <tr>
                            <td>Movies</td>
                            <td>Deadpool & Wolverine
                            </td>
                        </tr>
                        <tr>
                            <td>Games</td>
                            <td> Marvel Rivals<br>
                                Apex Legends<br>
                                Skyrim<br>
                            </td>
                        </tr>
                    </table>
                </div>
                <!-- = End Personal Information Table = -->

                <!-- = Contact Button = -->
                <div class="email-container">
                    <a href="mailto:102777526@students.swinburne.edu.my" class="email-btn">Contact Me</a>
                </div>
                <!-- = End Contact Button = -->
            </div>
        </section>
        <!-- == End Profile Section == -->
    </main>
    <!-- ==== End Main Content ==== -->

<?php
    // Include the scroll to top button
    include 'includes/scroll_top.inc';
    
    // Include the footer
    include 'includes/footer.inc';
?>