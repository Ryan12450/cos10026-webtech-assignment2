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
                    <h2 class="profile-name">Cheok Zhi Hong</h2>
                    <p class="student-id">104383323</p>
                    <p class="course-info">Bachelor of Computer Science</p>
                </header>
                <!-- = End Basic Information = -->

                <!-- = Social Links = -->
                <nav class="social-links">
                    <a href="https://github.com/Ryan12450" class="social-link" title="GitHub" target="_blank">
                        <i class="fab fa-github"></i>
                    </a>
                    <a href="https://www.linkedin.com/in/zhi-hong-cheok-188570287" class="social-link" title="LinkedIn" target="_blank">
                        <i class="fab fa-linkedin"></i>
                    </a>
                    <a href="https://www.instagram.com/cheok.z.h/profilecard/?igsh=MWIwMzlycjJmczFidQ==" class="social-link" title="Instagram" target="_blank">
                        <i class="fab fa-instagram"></i>
                    </a>
                </nav>
                <!-- = End Social Links = -->

                <?php include 'includes/intro_separator.inc'; ?>

                <!-- = Profile Image (Flip Card) = -->
                <figure class="profile-image-container">
                    <div class="profile-image-inner">
                        <div class="profile-image">
                            <img src="images/profile/zhihong1.png" alt="Profile Photo" class="profile-img">
                        </div>
                        <div class="profile-image-back">
                            <img src="images/profile/zhihong2.jpg" alt="Profile Photo" class="profile-img">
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
                            <td>Seremban, Negeri Sembilan</td>
                        </tr>
                        <tr>
                            <td>Greatest Achievement</td>
                            <td>SPM 10A</td>
                        </tr>
                        <tr>
                            <th colspan="2">Favorites</th>
                        </tr>
                        <tr>
                            <td>Books</td>
                            <td>Harry Potter and the Philosopher's Stone,<br>
                                Harry Potter and the Chamber of Secrets,<br>
                                Harry Potter and the Prisoner of Azkaban,<br>
                                Harry Potter and the Goblet of Fire,<br>
                                Harry Potter and the Order of the Phoenix,<br>
                                Harry Potter and the Half-Blood Prince,<br>
                                Harry Potter and the Deathly Hallows<br>
                            </td>
                        </tr>
                        <tr>
                            <td>Music</td>
                            <td>Pop, <br>
                                J-Pop, <br>
                                K-Pop<br>
                            </td>
                        </tr>
                        <tr>
                            <td>Movies</td>
                            <td>Spirited Away, <br>
                                My Neighbor Totoro, <br>
                                Howl's Moving Castle, <br>
                                Your Name, <br>
                                Ponyo<br>
                            </td>
                        </tr>
                        <tr>
                            <td>Games</td>
                            <td>Resident Evil 6, <br>
                                Mobile Legends Bang Bang<br>
                            </td>
                        </tr>
                    </table>
                </div>
                <!-- = End Personal Information Table = -->

                <!-- = Contact Button = -->
                <div class="email-container">
                    <a href="mailto:104383323@students.swinburne.edu.my" class="email-btn">Contact Me</a>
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