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
                    <h2 class="profile-name">Hannah Lim Suk Yin</h2>
                    <p class="student-id">104383268</p>
                    <p class="course-info">Bachelor of Computer Science</p>
                </header>
                <!-- = End Basic Information = -->

                <!-- = Social Links = -->
                <nav class="social-links">
                    <a href="https://github.com/mimomimo10" class="social-link" title="GitHub" target="_blank">
                        <i class="fab fa-github"></i>
                    </a>
                    <a href="https://www.linkedin.com/in/hannah-lim-510347359" class="social-link" title="LinkedIn" target="_blank">
                        <i class="fab fa-linkedin"></i>
                    </a>
                    <a href="https://www.instagram.com/jagungpeng888/profilecard/?igsh=NXVjeXcya2V3MmZz" class="social-link" title="Instagram" target="_blank">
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
                            <img src="images/profile/hannah1.png" alt="Profile Photo" class="profile-img">
                        </div>
                        <div class="profile-image-back">
                            <img src="images/profile/hannah2.jpg" alt="Profile Photo" class="profile-img">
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
                            <td>None</td>
                        </tr>
                        <tr>
                            <th colspan="2">Favorites</th>
                        </tr>
                        <tr>
                            <td>Books</td>
                            <td>The Lunar Chronicles by Marissa Meyer,<br>
                                Yellowface by R.F.Kuang<br>
                            </td>
                        </tr>
                        <tr>
                            <td>Music</td>
                            <td>POP <br>
                                RnB
                            </td>
                        </tr>
                        <tr>
                            <td>Movies</td>
                            <td>Shrek, <br>
                                Charlotte's Web, <br>
                                Despicable Me, <br>
                                Grave of the Fireflies, <br>
                                The Help 2011<br>
                            </td>
                        </tr>
                        <tr>
                            <td>Games</td>
                            <td>It Takes Two, <br>
                                A Little to the Left<br>
                            </td>
                        </tr>
                    </table>
                </div>
                <!-- = End Personal Information Table = -->

                <!-- = Contact Button = -->
                <div class="email-container">
                    <a href="mailto:104383268@students.swinburne.edu.my" class="email-btn">Contact Me</a>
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