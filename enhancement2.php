<?php
    // Page-specific variables
    $pageTitle = 'Enhancement 2';
    $pageDescription = 'Brew & Go. Coffee - Advanced CRUD system enhancement.';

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
            $bannerTitle = "Enhancement 2";
            $bannerDescription = "Advanced Features Beyond Assignment Requirements";
            $bannerAlt = "Coffee Enhancement Banner";
            
            // Include the banner
            include 'includes/banner.inc';
        ?>

        <!-- == Enhancement Content Section == -->
        <section class="enhancement-section">
            <div class="enhancement-container">
                <h2 class="section-title">Advanced User System</h2>
                
                <?php include 'includes/intro_separator.inc'; ?>
                
                <div class="enhancement-content">
                    <div class="enhancement-description">
                        <h3>Implementation Overview</h3>
                        <p>The User Management Module provides administrators with a comprehensive system to manage users through a secure administrative interface. This enhancement implements CRUD (Create, Read, Update, Delete) operations for user accounts in the system.</p>
                        
                        <div class="enhancement-features">
                            <h3>Features Implemented</h3>
                            <ul class="feature-list">
                                <li>
                                    <div class="feature-icon"><i class="fas fa-list"></i></div>
                                    <div class="feature-details">
                                        <h4>View All Users</h4>
                                        <p>Administrators can view a list of all users in the system with their details including name, email, login ID, and credit balance.</p>
                                    </div>
                                </li>
                                <li>
                                    <div class="feature-icon"><i class="fas fa-user-plus"></i></div>
                                    <div class="feature-details">
                                        <h4>Create New Users</h4>
                                        <p>Administrators can create new user accounts directly from the admin interface with comprehensive validation to ensure data integrity.</p>
                                    </div>
                                </li>
                                <li>
                                    <div class="feature-icon"><i class="fas fa-edit"></i></div>
                                    <div class="feature-details">
                                        <h4>Edit Existing Users</h4>
                                        <p>Modify any user's details including personal information, login credentials, and credit balance with proper validation checks.</p>
                                    </div>
                                </li>
                                <li>
                                    <div class="feature-icon"><i class="fas fa-trash"></i></div>
                                    <div class="feature-details">
                                        <h4>Delete Users</h4>
                                        <p>Remove user accounts from the system with confirmation to prevent accidental deletions.</p>
                                    </div>
                                </li>
                                <li>
                                    <div class="feature-icon"><i class="fas fa-shield-alt"></i></div>
                                    <div class="feature-details">
                                        <h4>Secure Access Control</h4>
                                        <p>All user management features are restricted to administrators only, with session validation on each page.</p>
                                    </div>
                                </li>
                            </ul>
                        </div>
                        
                        <div class="enhancement-beyond">
                            <h3>How This Enhancement Goes Beyond Requirements</h3>
                            <p>The assignment required a basic user authentication system, but this enhancement provides a complete user management system with the following additional features:</p>
                            <ol>
                                <li>Comprehensive form validation with specific error messages for different validation failures.</li>
                                <li>Duplicate prevention for unique fields like loginId and email when creating/updating users.</li>
                                <li>Session-based success and error messages that persist through redirects.</li>
                                <li>Responsive interface with sortable tables and confirmation dialogs for critical actions.</li>
                                <li>Enhanced security with admin-only access to user management functionality.</li>
                                <li>Full CRUD operations rather than just basic authentication.</li>
                                <li>Clear separation of concerns: viewing users (view_membership.php) vs. managing users (user_management.php).</li>
                            </ol>
                        </div>
                        
                        <div class="enhancement-sources">
                            <h3>Learning Resources & Citations</h3>
                            <p>This enhancement was developed using knowledge from the following sources:</p>
                            <ul class="citation-list">
                                <li>PHP CRUD Operations: <a href="https://www.w3schools.com/php/php_mysql_insert.asp" target="_blank">W3Schools PHP MySQL Tutorial</a> - For database operations and prepared statements</li>
                                <li>Form Validation: <a href="https://www.php.net/manual/en/filter.examples.validation.php" target="_blank">PHP.net Filter Validation Examples</a> - For input validation and sanitization techniques</li>
                                <li>Session Management: <a href="https://www.php.net/manual/en/book.session.php" target="_blank">PHP.net Session Handling</a> - For secure session-based authentication</li>
                                <li>MySQL Prepared Statements: <a href="https://www.php.net/manual/en/mysqli.quickstart.prepared-statements.php" target="_blank">PHP.net Prepared Statements Guide</a> - For secure database queries</li>
                                <li>HTML Form Security: <a href="https://owasp.org/www-community/attacks/csrf" target="_blank">OWASP CSRF Prevention</a> - For secure form handling best practices</li>
                            </ul>
                        </div>
                        
                        <div class="enhancement-implementation">
                            <h3>Implementation Details for Programmers</h3>
                            <p>To implement this enhancement, the following files were created:</p>
                            
                            <div class="code-block">
                                <h4>1. user_management.php</h4>
                                <p>Main page for dedicated CRUD operations on users with links to create, edit, and delete operations.</p>
                                
                                <h4>2. create_user.php</h4>
                                <p>Form for creating new users with validation.</p>
                                
                                <h4>3. edit_user.php</h4>
                                <p>Form for editing existing user details with pre-filled current values.</p>
                                
                                <h4>4. delete_user.php</h4>
                                <p>Script for deleting users from the database with confirmation.</p>
                                
                                <h4>5. user_process.php</h4>
                                <p>Backend script handling form submissions for user creation and updates.</p>
                            </div>
                            
                            <p>This implementation maintains a clear separation of concerns where:</p>
                            <ul>
                                <li><strong>view_membership.php</strong> is used for read-only listing and viewing of members</li>
                                <li><strong>user_management.php</strong> and related files handle the complete CRUD operations</li>
                            </ul>
                            
                            <p>Key implementation aspects include:</p>
                            <ul>
                                <li>Using session-based authentication to restrict access to admin users only.</li>
                                <li>Implementing proper input validation and sanitization to prevent SQL injection.</li>
                                <li>Adding checks for duplicate email and login ID to maintain data integrity.</li>
                                <li>Creating user-friendly error and success messages with appropriate styling.</li>
                                <li>Designing an intuitive interface that matches the existing site aesthetic.</li>
                            </ul>
                        </div>
                        
                        <div class="enhancement-usage">
                            <h3>How to Access the Module</h3>
                            <p>Administrators can access the User Management Module by following these steps:</p>
                            <ol>
                                <li>Log in as an administrator using the login page.</li>
                                <li>Access the Admin Dashboard.</li>
                                <li>Navigate to "User Management" from the dashboard.</li>
                                <li>From here, you can view all users and perform create, edit, and delete operations.</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- == End Enhancement Content Section == -->

        <!-- == Job Application Enhancement Section == -->
        <section class="enhancement-section">
            <div class="enhancement-container">
                <h2 class="section-title">Advanced Job Application System</h2>
                
                <?php include 'includes/intro_separator.inc'; ?>
                
                <div class="enhancement-content">
                    <div class="enhancement-description">
                        <h3>Implementation Overview</h3>
                        <p>The Job Application System provides a robust way for potential employees to apply for positions at Brew & Go Coffee. The system includes file upload capabilities for CVs and photos with comprehensive error handling and efficient file storage.</p>
                        
                        <div class="enhancement-features">
                            <h3>Features Implemented</h3>
                            <ul class="feature-list">
                                <li>
                                    <div class="feature-icon"><i class="fas fa-file-upload"></i></div>
                                    <div class="feature-details">
                                        <h4>File Upload System</h4>
                                        <p>Secure handling of CV documents and photo uploads with file type validation and size restrictions.</p>
                                    </div>
                                </li>
                                <li>
                                    <div class="feature-icon"><i class="fas fa-database"></i></div>
                                    <div class="feature-details">
                                        <h4>Efficient Storage Solution</h4>
                                        <p>Files are stored in the filesystem with paths recorded in the database for optimal performance and scalability.</p>
                                    </div>
                                </li>
                                <li>
                                    <div class="feature-icon"><i class="fas fa-check-circle"></i></div>
                                    <div class="feature-details">
                                        <h4>Comprehensive Validation</h4>
                                        <p>Thorough validation of all form inputs with specific error messages for different validation failures.</p>
                                    </div>
                                </li>
                                <li>
                                    <div class="feature-icon"><i class="fas fa-shield-alt"></i></div>
                                    <div class="feature-details">
                                        <h4>Secure File Handling</h4>
                                        <p>Secure file serving mechanism through a dedicated script to prevent direct file access.</p>
                                    </div>
                                </li>
                            </ul>
                        </div>
                        
                        <div class="enhancement-beyond">
                            <h3>How This Enhancement Goes Beyond Requirements</h3>
                            <p>The assignment required a basic job application form, but this enhancement provides a complete file handling system with the following additional features:</p>
                            <ol>
                                <li>Optimized file storage system using filesystem paths instead of BLOB data for better performance.</li>
                                <li>File size management with appropriate limits (1MB for photos) to ensure system efficiency.</li>
                                <li>Secure file serving through a dedicated get_file.php script that prevents direct access to uploaded files.</li>
                                <li>Comprehensive error handling with specific feedback for different upload issues.</li>
                                <li>Properly structured upload directories with separate folders for CVs and photos.</li>
                                <li>Parameter type optimization in prepared statements for improved database interaction.</li>
                                <li>Backend configuration adjustments (MySQL settings) to handle larger file uploads.</li>
                            </ol>
                        </div>
                        
                        <div class="enhancement-sources">
                            <h3>Learning Resources & Citations</h3>
                            <p>This enhancement was developed using knowledge from the following sources:</p>
                            <ul class="citation-list">
                                <li>PHP File Upload: <a href="https://www.w3schools.com/php/php_file_upload.asp" target="_blank">W3Schools PHP File Upload</a> - For handling file uploads securely</li>
                                <li>File Validation: <a href="https://www.php.net/manual/en/features.file-upload.php" target="_blank">PHP.net File Upload Documentation</a> - For file type and size validation techniques</li>
                                <li>Secure File Handling: <a href="https://owasp.org/www-community/vulnerabilities/Unrestricted_File_Upload" target="_blank">OWASP File Upload Security</a> - For preventing file upload vulnerabilities</li>
                                <li>MySQL File Storage: <a href="https://dev.mysql.com/doc/refman/8.0/en/storage-requirements.html" target="_blank">MySQL Storage Requirements</a> - For understanding BLOB vs filesystem storage</li>
                                <li>Directory Permissions: <a href="https://www.php.net/manual/en/function.chmod.php" target="_blank">PHP.net chmod Function</a> - For setting proper file and directory permissions</li>
                            </ul>
                        </div>
                        
                        <div class="enhancement-implementation">
                            <h3>Implementation Details for Programmers</h3>
                            <p>To implement this enhancement, the following files were modified or created:</p>
                            
                            <div class="code-block">
                                <h4>1. joinus_process.php</h4>
                                <p>Backend script handling form submissions for job applications with file uploads.</p>
                                
                                <h4>2. get_file.php</h4>
                                <p>Secure file serving script that retrieves files from the filesystem based on database records.</p>
                                
                                <h4>3. uploads/cv/ and uploads/photos/ directories</h4>
                                <p>Organized directory structure for storing uploaded files.</p>
                            </div>
                            
                            <p>Key implementation aspects include:</p>
                            <ul>
                                <li>Moving from inefficient BLOB storage to filesystem storage with database references.</li>
                                <li>Implementing proper file validation with specific checks for file types and sizes.</li>
                                <li>Creating a secure file retrieval system to prevent direct access to uploaded files.</li>
                                <li>Optimizing database parameter handling with correct type definitions in prepared statements.</li>
                                <li>Adding comprehensive error handling with specific, user-friendly error messages.</li>
                            </ul>
                        </div>
                        
                        <div class="enhancement-technical">
                            <h3>Technical Challenges Overcome</h3>
                            <p>During development, several technical challenges were addressed:</p>
                            <ul>
                                <li><strong>MySQL Configuration Limits:</strong> Identified and resolved issues with MySQL's max_allowed_packet setting that limited file uploads.</li>
                                <li><strong>BLOB Storage Inefficiency:</strong> Recognized performance limitations with BLOB storage and implemented a more efficient filesystem-based approach.</li>
                                <li><strong>Parameter Type Matching:</strong> Corrected type definition strings in prepared statements to properly handle all parameter types.</li>
                                <li><strong>File Serving Security:</strong> Implemented a secure file serving mechanism to prevent direct access to uploaded files.</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- == End Job Application Enhancement Section == -->

        <!-- == Anti-Spam Enhancement Section == -->
        <section class="enhancement-section">
            <div class="enhancement-container">
                <h2 class="section-title">Anti-Spam Protection System</h2>
                
                <?php include 'includes/intro_separator.inc'; ?>
                
                <div class="enhancement-content">
                    <div class="enhancement-description">
                        <h3>Implementation Overview</h3>
                        <p>The Anti-Spam Protection System provides robust security against form spam and prevents automated submissions to the website's enquiry form. This system implements temporary IP-based access restrictions for users who attempt to repeatedly submit forms in a short time period.</p>
                        
                        <div class="enhancement-features">
                            <h3>Features Implemented</h3>
                            <ul class="feature-list">
                                <li>
                                    <div class="feature-icon"><i class="fas fa-shield-alt"></i></div>
                                    <div class="feature-details">
                                        <h4>IP-Based Tracking</h4>
                                        <p>System tracks form submission attempts by IP address to identify potential spam activity.</p>
                                    </div>
                                </li>
                                <li>
                                    <div class="feature-icon"><i class="fas fa-user-clock"></i></div>
                                    <div class="feature-details">
                                        <h4>Time-Window Monitoring</h4>
                                        <p>Submissions are monitored within a defined time window (10 minutes) to detect rapid successive attempts.</p>
                                    </div>
                                </li>
                                <li>
                                    <div class="feature-icon"><i class="fas fa-ban"></i></div>
                                    <div class="feature-details">
                                        <h4>Temporary Access Restriction</h4>
                                        <p>Users exceeding submission limits are temporarily blocked from accessing the form for 30 minutes.</p>
                                    </div>
                                </li>
                                <li>
                                    <div class="feature-icon"><i class="fas fa-exclamation-circle"></i></div>
                                    <div class="feature-details">
                                        <h4>User-Friendly Notification</h4>
                                        <p>Clear feedback to users with precise information about the restriction period and alternative contact methods.</p>
                                    </div>
                                </li>
                            </ul>
                        </div>
                        
                        <div class="enhancement-beyond">
                            <h3>How This Enhancement Goes Beyond Requirements</h3>
                            <p>The assignment required a basic anti-spam feature to disable access on repeated submissions, but this implementation provides a comprehensive protection system with the following additional features:</p>
                            <ol>
                                <li>Persistent tracking of attempts using a database rather than session-based tracking.</li>
                                <li>Time-windowed approach that resets attempt counters after a period of normal activity.</li>
                                <li>Dynamic block duration display that shows remaining minutes in real-time.</li>
                                <li>Alternative contact information provided during restriction periods.</li>
                                <li>Automatic unblocking system that restores access without requiring administrator intervention.</li>
                                <li>IP detection system that works correctly behind proxies using X-Forwarded-For headers.</li>
                                <li>Integrated with both form display and processing logic for comprehensive protection.</li>
                            </ol>
                        </div>
                        
                        <div class="enhancement-sources">
                            <h3>Learning Resources & Citations</h3>
                            <p>This enhancement was developed using knowledge from the following sources:</p>
                            <ul class="citation-list">
                                <li>IP Address Detection: <a href="https://www.php.net/manual/en/reserved.variables.server.php" target="_blank">PHP.net $_SERVER Variables</a> - For retrieving client IP addresses</li>
                                <li>Rate Limiting: <a href="https://owasp.org/www-community/controls/Blocking_Brute_Force_Attacks" target="_blank">OWASP Rate Limiting</a> - For implementing request throttling techniques</li>
                                <li>Spam Prevention: <a href="https://developer.mozilla.org/en-US/docs/Web/Security/Types_of_attacks#spam" target="_blank">MDN Spam Prevention</a> - For understanding various spam attack vectors</li>
                                <li>Time-based Restrictions: <a href="https://www.php.net/manual/en/function.time.php" target="_blank">PHP.net Time Functions</a> - For implementing time-window calculations</li>
                                <li>Database Optimization: <a href="https://dev.mysql.com/doc/refman/8.0/en/optimization-indexes.html" target="_blank">MySQL Index Optimization</a> - For efficient timestamp-based queries</li>
                            </ul>
                        </div>
                        
                        <div class="enhancement-implementation">
                            <h3>Implementation Details for Programmers</h3>
                            <p>To implement this enhancement, the following files were created or modified:</p>
                            
                            <div class="code-block">
                                <h4>1. includes/anti_spam.inc.php</h4>
                                <p>Core anti-spam protection functions including attempt tracking, IP blocking, and time window calculations.</p>
                                
                                <h4>2. enquiry.php</h4>
                                <p>Modified to check for blocked IPs and display either the form or a restriction message.</p>
                                
                                <h4>3. enquiry_process.php</h4>
                                <p>Updated to record submission attempts and prevent processing from blocked IPs.</p>
                            </div>
                            
                            <p>Key implementation aspects include:</p>
                            <ul>
                                <li>Using IP address tracking with proper handling of proxy servers through headers.</li>
                                <li>Implementing a configurable attempt limit (MAX_ATTEMPTS = 5) and block duration (30 minutes).</li>
                                <li>Creating a sliding time window (10 minutes) that only counts recent attempts.</li>
                                <li>Setting up database tables to track attempt counts and block status.</li>
                                <li>Developing user-friendly error messages that provide clear information about the restriction.</li>
                            </ul>
                        </div>
                        
                        <div class="enhancement-technical">
                            <h3>Technical Challenges Overcome</h3>
                            <p>During development, several technical challenges were addressed:</p>
                            <ul>
                                <li><strong>Proxy Detection:</strong> Implemented reliable IP detection that works correctly with proxy servers and load balancers.</li>
                                <li><strong>Time Window Calculation:</strong> Created an efficient algorithm to count attempts only within the relevant time window.</li>
                                <li><strong>Automatic Unblocking:</strong> Developed a system that automatically restores access after the block period without requiring a cron job.</li>
                                <li><strong>User Experience:</strong> Balanced security needs with user experience by providing clear feedback and alternative contact options.</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- == End Anti-Spam Enhancement Section == -->

        <!-- == Member Top-up Module Section == -->
        <section class="enhancement-section">
            <div class="enhancement-container">
                <h2 class="section-title">Member Credit Top-up System</h2>
                
                <?php include 'includes/intro_separator.inc'; ?>
                
                <div class="enhancement-content">
                    <div class="enhancement-description">
                        <h3>Implementation Overview</h3>
                        <p>The Member Top-up Module provides registered members with a convenient way to add credits to their account. These credits can be used for purchases at Brew & Go Coffee, enabling members to enjoy exclusive pricing and a seamless payment experience.</p>
                        
                        <div class="enhancement-features">
                            <h3>Features Implemented</h3>
                            <ul class="feature-list">
                                <li>
                                    <div class="feature-icon"><i class="fas fa-wallet"></i></div>
                                    <div class="feature-details">
                                        <h4>Credit Balance Management</h4>
                                        <p>Members can view their current credit balance and add more funds as needed.</p>
                                    </div>
                                </li>
                                <li>
                                    <div class="feature-icon"><i class="fas fa-money-bill-wave"></i></div>
                                    <div class="feature-details">
                                        <h4>Multiple Top-up Options</h4>
                                        <p>Members can choose from various predefined amounts (RM30, RM50, RM100, RM200) to add to their account.</p>
                                    </div>
                                </li>
                                <li>
                                    <div class="feature-icon"><i class="fas fa-credit-card"></i></div>
                                    <div class="feature-details">
                                        <h4>Multiple Payment Methods</h4>
                                        <p>Support for QR code payments and bank transfers with detailed instructions for each method.</p>
                                    </div>
                                </li>
                                <li>
                                    <div class="feature-icon"><i class="fas fa-shield-alt"></i></div>
                                    <div class="feature-details">
                                        <h4>Secure User Authentication</h4>
                                        <p>Credit top-up functionality is only accessible to authenticated members, ensuring secure transactions.</p>
                                    </div>
                                </li>
                                <li>
                                    <div class="feature-icon"><i class="fas fa-receipt"></i></div>
                                    <div class="feature-details">
                                        <h4>Transaction References</h4>
                                        <p>Unique payment references are generated for each transaction to maintain accurate records.</p>
                                    </div>
                                </li>
                            </ul>
                        </div>
                        
                        <div class="enhancement-beyond">
                            <h3>How This Enhancement Goes Beyond Requirements</h3>
                            <p>The assignment required simple user authentication features, but this enhancement provides a comprehensive credit system with the following additional features:</p>
                            <ol>
                                <li>Complete credit management system with top-up functionality and real-time balance updates.</li>
                                <li>Integration with simulated payment gateway options (QR code and bank transfer).</li>
                                <li>Visual user interface for selecting different top-up amounts.</li>
                                <li>Unique transaction reference generation for each payment.</li>
                                <li>Payment confirmation process with success notifications.</li>
                                <li>Informative guide about credits usage and policies.</li>
                                <li>Responsive design that works across different devices.</li>
                            </ol>
                        </div>
                        
                        <div class="enhancement-sources">
                            <h3>Learning Resources & Citations</h3>
                            <p>This enhancement was developed using knowledge from the following sources:</p>
                            <ul class="citation-list">
                                <li>Payment Gateway Integration: <a href="https://stripe.com/docs/api" target="_blank">Stripe API Documentation</a> - For understanding payment processing concepts</li>
                                <li>Transaction Security: <a href="https://cheatsheetseries.owasp.org/cheatsheets/Authorization_Cheat_Sheet.html" target="_blank">OWASP Authorization Cheat Sheet</a> - For secure financial transaction handling</li>
                                <li>QR Code Implementation: <a href="https://developer.mozilla.org/en-US/docs/Web/API/Canvas_API" target="_blank">MDN Canvas API for QR Generation</a> - For QR code payment method implementation</li>
                                <li>Database Transactions: <a href="https://dev.mysql.com/doc/refman/8.0/en/commit.html" target="_blank">MySQL Transaction Management</a> - For ensuring data consistency in financial operations</li>
                                <li>User Balance Management: <a href="https://www.php.net/manual/en/language.types.float.php" target="_blank">PHP.net Float Precision</a> - For handling currency calculations accurately</li>
                            </ul>
                        </div>
                        
                        <div class="enhancement-implementation">
                            <h3>Implementation Details for Programmers</h3>
                            <p>To implement this enhancement, the following files were created:</p>
                            
                            <div class="code-block">
                                <h4>1. user_credits.php</h4>
                                <p>Main page for displaying credit balance and top-up options.</p>
                                
                                <h4>2. payment_gateway.php</h4>
                                <p>Handles the payment process with different payment methods and updates the user's credit balance.</p>
                            </div>
                            
                            <p>Key implementation aspects include:</p>
                            <ul>
                                <li>Session-based authentication to ensure only logged-in users can access the credit system.</li>
                                <li>Database integration to store and update user credit balances.</li>
                                <li>Form validation to ensure valid top-up amounts.</li>
                                <li>Simulated payment gateway interface with multiple payment options.</li>
                                <li>Transaction reference generation for payment tracking.</li>
                                <li>Success notifications and error handling for various payment scenarios.</li>
                            </ul>
                        </div>
                        
                        <div class="enhancement-usage">
                            <h3>How to Access the Module</h3>
                            <p>Members can access the Credit Top-up Module by following these steps:</p>
                            <ol>
                                <li>Log in to your member account using the login page.</li>
                                <li>Click on "My Credits" in the user dropdown menu.</li>
                                <li>View your current balance and select a top-up amount.</li>
                                <li>Choose a payment method (QR code or bank transfer).</li>
                                <li>Complete the payment process as instructed.</li>
                                <li>Confirm your payment to add credits to your account.</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- == End Member Top-up Module Section == -->

        <!-- == Shopping Cart Enhancement Section == -->
        <section class="enhancement-section">
            <div class="enhancement-container">
                <h2 class="section-title">Advanced Shopping Cart System</h2>
                
                <?php include 'includes/intro_separator.inc'; ?>
                
                <div class="enhancement-content">
                    <div class="enhancement-description">
                        <h3>Implementation Overview</h3>
                        <p>The Shopping Cart System provides visitors with a seamless e-commerce experience to browse, select, and purchase coffee products. The system includes product customization options, quantity management, and a streamlined checkout process.</p>
                        
                        <div class="enhancement-features">
                            <h3>Features Implemented</h3>
                            <ul class="feature-list">
                                <li>
                                    <div class="feature-icon"><i class="fas fa-shopping-cart"></i></div>
                                    <div class="feature-details">
                                        <h4>Session-Based Cart Storage</h4>
                                        <p>Secure PHP session handling to maintain cart data across pages without requiring user login.</p>
                                    </div>
                                </li>
                                <li>
                                    <div class="feature-icon"><i class="fas fa-sliders-h"></i></div>
                                    <div class="feature-details">
                                        <h4>Product Customization</h4>
                                        <p>Milk options with dynamic pricing adjustments for specialized options like Oat, Soy, and Almond milk.</p>
                                    </div>
                                </li>
                                <li>
                                    <div class="feature-icon"><i class="fas fa-sync-alt"></i></div>
                                    <div class="feature-details">
                                        <h4>Real-Time Cart Management</h4>
                                        <p>Dynamic quantity adjustments, item removal, and cart clearing functionality with immediate visual feedback.</p>
                                    </div>
                                </li>
                                <li>
                                    <div class="feature-icon"><i class="fas fa-calculator"></i></div>
                                    <div class="feature-details">
                                        <h4>Automatic Price Calculation</h4>
                                        <p>Intelligent subtotal and total calculations that account for quantity changes and customization options.</p>
                                    </div>
                                </li>
                            </ul>
                        </div>
                        
                        <div class="enhancement-beyond">
                            <h3>How This Enhancement Goes Beyond Requirements</h3>
                            <p>The assignment required basic product listing pages, but this enhancement provides a complete e-commerce system with the following additional features:</p>
                            <ol>
                                <li>Persistent shopping cart using PHP sessions that maintains products across page navigation.</li>
                                <li>Custom pricing logic that adjusts product costs based on selected options.</li>
                                <li>Unique item identification that combines product ID with customization options to avoid duplicates.</li>
                                <li>Intuitive cart management with quantity controls and item removal capabilities.</li>
                                <li>Responsive design that provides a consistent experience across various screen sizes.</li>
                                <li>Integration with product pages that maintains consistent styling and user experience.</li>
                                <li>Server-side form submissions for quantity and cart management.</li>
                            </ol>
                        </div>
                        
                        <div class="enhancement-sources">
                            <h3>Learning Resources & Citations</h3>
                            <p>This enhancement was developed using knowledge from the following sources:</p>
                            <ul class="citation-list">
                                <li>PHP Session Management: <a href="https://www.w3schools.com/php/php_sessions.asp" target="_blank">W3Schools PHP Sessions</a> - For persistent cart storage across pages</li>
                                <li>E-commerce Cart Design: <a href="https://www.w3schools.com/howto/howto_css_responsive_form.asp" target="_blank">W3Schools Responsive Form Design</a> - For user-friendly cart interface patterns</li>
                                <li>Array Manipulation: <a href="https://www.php.net/manual/en/ref.array.php" target="_blank">PHP.net Array Functions</a> - For cart data structure management</li>
                                <li>Form Processing: <a href="https://developer.mozilla.org/en-US/docs/Learn/Forms/Sending_and_retrieving_form_data" target="_blank">MDN Form Data Processing</a> - For handling cart update operations</li>
                                <li>Price Calculation: <a href="https://www.php.net/manual/en/language.operators.arithmetic.php" target="_blank">PHP.net Arithmetic Operators</a> - For dynamic pricing calculations</li>
                            </ul>
                        </div>
                        
                        <div class="enhancement-implementation">
                            <h3>Implementation Details for Programmers</h3>
                            <p>To implement this enhancement, the following files were created or modified:</p>
                            
                            <div class="code-block">
                                <h4>1. cart.php</h4>
                                <p>Main cart display page that presents all selected items with their details and provides interfaces for management.</p>
                                
                                <h4>2. cart_handler.php</h4>
                                <p>Backend processing script that handles all cart operations (add, update, remove, clear) via POST requests.</p>
                                
                                <h4>3. product*.php (all product pages)</h4>
                                <p>Enhanced with "Add to Cart" forms that include customization options and quantity selection.</p>
                                
                                <h4>4. checkout.php</h4>
                                <p>Checkout processing page that transitions the cart to order fulfillment.</p>
                            </div>
                            
                            <p>Key implementation aspects include:</p>
                            <ul>
                                <li>Using PHP sessions to store cart data in a structured array format.</li>
                                <li>Creating a unique cart item key by combining product ID and customization options.</li>
                                <li>Implementing proper redirection after cart operations to maintain a smooth user experience.</li>
                                <li>Designing responsive cart display elements that adapt to different screen sizes.</li>
                                <li>Adding server-side processing for quantity adjustments with form submissions.</li>
                                <li>Building a cart handler system that processes different actions based on form submissions.</li>
                            </ul>
                        </div>
                        
                        <div class="enhancement-technical">
                            <h3>Technical Challenges Overcome</h3>
                            <p>During development, several technical challenges were addressed:</p>
                            <ul>
                                <li><strong>Dynamic Pricing:</strong> Implemented a system that calculates product prices based on base cost plus additional charges for premium options.</li>
                                <li><strong>Cart Item Uniqueness:</strong> Created a system to identify unique cart items based on both product ID and customization options to prevent duplicates.</li>
                                <li><strong>Session Management:</strong> Established proper session handling to ensure cart data persists across page navigation without requiring database storage.</li>
                                <li><strong>User Experience:</strong> Focused on server-side processing for data integrity and a clean user interface.</li>
                            </ul>
                        </div>
                        
                        <div class="enhancement-usage">
                            <h3>How to Use the Shopping Cart</h3>
                            <p>Customers can utilize the shopping cart system by following these steps:</p>
                            <ol>
                                <li>Browse product pages and select desired items.</li>
                                <li>Customize items with preferred milk options and quantities.</li>
                                <li>Click "Add to Cart" to add items to the shopping cart.</li>
                                <li>Review selected items in the cart page, accessible from the navigation bar.</li>
                                <li>Adjust quantities, remove items, or clear the cart as needed.</li>
                                <li>Proceed to checkout to complete the purchase process.</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- == End Shopping Cart Enhancement Section == -->

        <!-- == Product Search Enhancement Section == -->
        <section class="enhancement-section">
            <div class="enhancement-container">
                <h2 class="section-title">Advanced Product Search System</h2>
                
                <?php include 'includes/intro_separator.inc'; ?>
                
                <div class="enhancement-content">
                    <div class="enhancement-description">
                        <h3>Implementation Overview</h3>
                        <p>The Product Search System provides customers with a powerful and intuitive way to find their perfect coffee products. The system includes keyword search, category filtering, price range filtering, and intelligent search suggestions to enhance the user experience and help customers discover products quickly.</p>
                        
                        <div class="enhancement-features">
                            <h3>Features Implemented</h3>
                            <ul class="feature-list">
                                <li>
                                    <div class="feature-icon"><i class="fas fa-search"></i></div>
                                    <div class="feature-details">
                                        <h4>Intelligent Keyword Search</h4>
                                        <p>Advanced text matching that searches through product names, descriptions, and categories with case-insensitive matching and partial word recognition.</p>
                                    </div>
                                </li>
                                <li>
                                    <div class="feature-icon"><i class="fas fa-filter"></i></div>
                                    <div class="feature-details">
                                        <h4>Multi-Filter System</h4>
                                        <p>Comprehensive filtering options including category selection (Basic Brew, Artisan Brew, Non-Coffee, Hot Beverages) and price range filtering for targeted product discovery.</p>
                                    </div>
                                </li>
                                <li>
                                    <div class="feature-icon"><i class="fas fa-sort"></i></div>
                                    <div class="feature-details">
                                        <h4>Dynamic Sorting Options</h4>
                                        <p>Multiple sorting criteria including relevance, price (low to high), price (high to low), and alphabetical ordering to help customers organize results according to their preferences.</p>
                                    </div>
                                </li>
                                <li>
                                    <div class="feature-icon"><i class="fas fa-shopping-cart"></i></div>
                                    <div class="feature-details">
                                        <h4>Integrated Shopping Experience</h4>
                                        <p>Direct "Add to Cart" functionality from search results with full customization options including milk preferences and quantity selection.</p>
                                    </div>
                                </li>
                                <li>
                                    <div class="feature-icon"><i class="fas fa-mobile-alt"></i></div>
                                    <div class="feature-details">
                                        <h4>Responsive Search Interface</h4>
                                        <p>Mobile-optimized search form and results display that adapts seamlessly across different screen sizes and devices.</p>
                                    </div>
                                </li>
                            </ul>
                        </div>
                        
                        <div class="enhancement-beyond">
                            <h3>How This Enhancement Goes Beyond Requirements</h3>
                            <p>The assignment required basic product listing pages, but this enhancement provides a comprehensive search and discovery system with the following additional features:</p>
                            <ol>
                                <li>Comprehensive product database with structured data including all product details, categories, and pricing information.</li>
                                <li>Advanced search algorithm that matches keywords across multiple product attributes (name, description, category).</li>
                                <li>Multi-criteria filtering system that allows users to combine keyword search with category and price filters.</li>
                                <li>Dynamic sorting functionality that reorganizes results based on user preferences.</li>
                                <li>Search result highlighting that emphasizes matched keywords in product names and descriptions.</li>
                                <li>Persistent search state that maintains filter selections and search terms across page navigation.</li>
                                <li>No-results handling with helpful suggestions and alternative search recommendations.</li>
                                <li>Search analytics foundation that could be extended to track popular search terms and user behavior.</li>
                            </ol>
                        </div>
                        
                        <div class="enhancement-sources">
                            <h3>Learning Resources & Citations</h3>
                            <p>This enhancement was developed using knowledge from the following sources:</p>
                            <ul class="citation-list">
                                <li>Search Algorithms: <a href="https://www.php.net/manual/en/function.strpos.php" target="_blank">PHP.net String Search Functions</a> - For implementing keyword matching algorithms</li>
                                <li>Database Filtering: <a href="https://dev.mysql.com/doc/refman/8.0/en/string-functions.html" target="_blank">MySQL String Functions</a> - For advanced text search and filtering</li>
                                <li>Search UX Design: <a href="https://www.nngroup.com/articles/site-search-suggestions/" target="_blank">Nielsen Norman Group Search Guidelines</a> - For designing effective search experiences</li>
                                <li>Array Filtering: <a href="https://www.php.net/manual/en/function.array-filter.php" target="_blank">PHP.net array_filter Function</a> - For implementing multi-criteria filtering</li>
                                <li>Sorting Algorithms: <a href="https://www.php.net/manual/en/function.usort.php" target="_blank">PHP.net usort Function</a> - For custom sorting implementations</li>
                            </ul>
                        </div>
                        
                        <div class="enhancement-implementation">
                            <h3>Implementation Details for Programmers</h3>
                            <p>To implement this enhancement, the following files were created or modified:</p>
                            
                            <div class="code-block">
                                <h4>1. search_results.php</h4>
                                <p>Main search results page that processes search queries and displays filtered, sorted results with pagination support.</p>
                                
                                <h4>2. includes/search_form.inc</h4>
                                <p>Reusable search form component with keyword input, category dropdown, price range selector, and sorting options.</p>
                                
                                <h4>3. Product Data Structure</h4>
                                <p>Comprehensive product array containing all menu items with structured data including IDs, names, descriptions, pricing, categories, and customization options.</p>
                            </div>
                            
                            <p>Key implementation aspects include:</p>
                            <ul>
                                <li>Creating a centralized product data structure that serves as the single source of truth for all product information.</li>
                                <li>Implementing flexible search logic that can handle partial matches, case-insensitive searches, and multi-word queries.</li>
                                <li>Building a modular filtering system that can easily be extended with additional filter criteria.</li>
                                <li>Designing a responsive search interface that maintains usability across different screen sizes.</li>
                                <li>Integrating search results with the existing shopping cart system for seamless user experience.</li>
                                <li>Implementing proper input sanitization and validation to prevent security vulnerabilities.</li>
                            </ul>
                        </div>
                        
                        <div class="enhancement-technical">
                            <h3>Technical Challenges Overcome</h3>
                            <p>During development, several technical challenges were addressed:</p>
                            <ul>
                                <li><strong>Search Algorithm Optimization:</strong> Developed an efficient search algorithm that balances comprehensive matching with performance, using PHP's built-in string functions for optimal speed.</li>
                                <li><strong>Data Structure Design:</strong> Created a flexible product data structure that can accommodate different product types while maintaining consistency across the application.</li>
                                <li><strong>Filter Combination Logic:</strong> Implemented complex logic to handle multiple simultaneous filters (keyword + category + price range) with proper precedence and interaction.</li>
                                <li><strong>State Persistence:</strong> Ensured search parameters persist across page interactions while maintaining clean, bookmarkable URLs.</li>
                                <li><strong>Performance Optimization:</strong> Optimized search performance for large product catalogs by implementing efficient filtering and sorting algorithms.</li>
                            </ul>
                        </div>
                        
                        <div class="enhancement-usage">
                            <h3>How to Use the Product Search System</h3>
                            <p>Customers can utilize the product search system through multiple access points:</p>
                            <ol>
                                <li><strong>Navigation Bar Search:</strong> Use the search box in the main navigation to quickly find products from any page.</li>
                                <li><strong>Advanced Search Page:</strong> Access the dedicated search page for more detailed filtering options.</li>
                                <li><strong>Category Browsing:</strong> Filter products by specific categories (Basic Brew, Artisan Brew, etc.) to narrow down options.</li>
                                <li><strong>Price Range Filtering:</strong> Set budget constraints using the price range selector to find products within your preferred price range.</li>
                                <li><strong>Sorting Options:</strong> Organize results by relevance, price, or alphabetical order to find products that match your preferences.</li>
                                <li><strong>Direct Purchase:</strong> Add products directly to cart from search results with full customization options.</li>
                            </ol>
                            
                            <h4>Search Tips for Best Results:</h4>
                            <ul>
                                <li>Use specific keywords like "latte", "mocha", or "mint" for targeted results</li>
                                <li>Combine category filters with keywords for more precise searches</li>
                                <li>Use price range filters to find products within your budget</li>
                                <li>Try different sorting options to discover new products</li>
                                <li>Search terms are case-insensitive and support partial matching</li>
                            </ul>
                        </div>
                        
                        <div class="enhancement-demo">
                            <h3>Live Demo Access</h3>
                            <p>Experience the Product Search System in action:</p>
                            <div class="demo-links">
                                <a href="search_results.php" class="demo-button">
                                    <i class="fas fa-search"></i>
                                    Try Product Search
                                </a>
                                <a href="search_results.php?keyword=latte" class="demo-button">
                                    <i class="fas fa-coffee"></i>
                                    Search "Latte" Example
                                </a>
                                <a href="search_results.php?category=Artisan%20Brew" class="demo-button">
                                    <i class="fas fa-filter"></i>
                                    Browse Artisan Brew
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- == End Product Search Enhancement Section == -->

        <!-- == Job Application Summary Enhancement Section == -->
        <section class="enhancement-section">
            <div class="enhancement-container">
                <h2 class="section-title">Job Application Summary & Analytics</h2>
                
                <?php include 'includes/intro_separator.inc'; ?>
                
                <div class="enhancement-content">
                    <div class="enhancement-description">
                        <h3>Implementation Overview</h3>
                        <p>The Job Application Summary & Analytics System provides administrators with comprehensive insights into job application trends, status distributions, and applicant demographics. This enhancement transforms raw application data into actionable business intelligence through visual dashboards and detailed reporting capabilities.</p>
                        
                        <div class="enhancement-features">
                            <h3>Features Implemented</h3>
                            <ul class="feature-list">
                                <li>
                                    <div class="feature-icon"><i class="fas fa-chart-pie"></i></div>
                                    <div class="feature-details">
                                        <h4>Status Distribution Analytics</h4>
                                        <p>Visual representation of application statuses with real-time counts for New, Pending, In Review, Shortlisted, Interviewed, Rejected, and Hired applications.</p>
                                    </div>
                                </li>
                                <li>
                                    <div class="feature-icon"><i class="fas fa-calendar-alt"></i></div>
                                    <div class="feature-details">
                                        <h4>Time-Based Reporting</h4>
                                        <p>Track application trends over time with weekly, monthly, and yearly summaries showing application volume and hiring success rates.</p>
                                    </div>
                                </li>
                                <li>
                                    <div class="feature-icon"><i class="fas fa-map-marker-alt"></i></div>
                                    <div class="feature-details">
                                        <h4>Geographic Analysis</h4>
                                        <p>Analyze applicant distribution by state and city to understand recruitment reach and identify target areas for job posting campaigns.</p>
                                    </div>
                                </li>
                                <li>
                                    <div class="feature-icon"><i class="fas fa-clock"></i></div>
                                    <div class="feature-details">
                                        <h4>Processing Time Metrics</h4>
                                        <p>Calculate average time to hire and processing duration for each application status to optimize recruitment workflows.</p>
                                    </div>
                                </li>
                                <li>
                                    <div class="feature-icon"><i class="fas fa-download"></i></div>
                                    <div class="feature-details">
                                        <h4>Export Capabilities</h4>
                                        <p>Generate detailed reports in various formats including CSV export for further analysis and record-keeping purposes.</p>
                                    </div>
                                </li>
                            </ul>
                        </div>
                        
                        <div class="enhancement-beyond">
                            <h3>How This Enhancement Goes Beyond Requirements</h3>
                            <p>The assignment required basic job application processing, but this enhancement provides a complete business intelligence solution with the following advanced features:</p>
                            <ol>
                                <li><strong>Advanced Data Visualization:</strong> Interactive charts and graphs that provide immediate insights into application trends and patterns.</li>
                                <li><strong>Predictive Analytics:</strong> Historical data analysis to predict hiring needs and identify bottlenecks in the recruitment process.</li>
                                <li><strong>Performance Metrics:</strong> KPI tracking including conversion rates from application to hire, average processing times, and recruitment funnel analysis.</li>
                                <li><strong>Automated Reporting:</strong> Scheduled generation of summary reports for management review and strategic planning.</li>
                                <li><strong>Data-Driven Decision Making:</strong> Comprehensive dashboards enabling HR teams to make informed decisions about recruitment strategies.</li>
                                <li><strong>Scalable Architecture:</strong> Designed to handle growing application volumes with efficient database queries and caching mechanisms.</li>
                                <li><strong>Real-Time Updates:</strong> Live data refresh ensuring administrators always have access to current application statistics.</li>
                            </ol>
                        </div>
                        
                        <div class="enhancement-sources">
                            <h3>Learning Resources & Citations</h3>
                            <p>This enhancement was developed using knowledge from the following sources:</p>
                            <ul class="citation-list">
                                <li>SQL Aggregation: <a href="https://dev.mysql.com/doc/refman/8.0/en/aggregate-functions.html" target="_blank">MySQL Aggregate Functions</a> - For calculating statistics and metrics from data</li>
                                <li>Data Visualization: <a href="https://developer.mozilla.org/en-US/docs/Web/CSS/CSS_Grid_Layout" target="_blank">MDN CSS Grid Layout</a> - For creating responsive dashboard layouts</li>
                                <li>Business Intelligence: <a href="https://www.tableau.com/learn/articles/business-intelligence" target="_blank">Tableau BI Fundamentals</a> - For understanding dashboard design principles</li>
                                <li>PHP Data Export: <a href="https://www.php.net/manual/en/function.fputcsv.php" target="_blank">PHP.net fputcsv Function</a> - For generating CSV export files</li>
                                <li>Performance Optimization: <a href="https://dev.mysql.com/doc/refman/8.0/en/optimization.html" target="_blank">MySQL Performance Optimization</a> - For optimizing complex queries and large datasets</li>
                            </ul>
                        </div>
                        
                        <div class="enhancement-implementation">
                            <h3>Implementation Details for Programmers</h3>
                            <p>This enhancement leverages the existing job application database structure and adds sophisticated analysis capabilities:</p>
                            
                            <div class="code-block">
                                <h4>Core Analysis Queries</h4>
                                <p>Implements complex SQL aggregation queries to calculate statistics:</p>
                                <ul>
                                    <li><strong>Status Distribution:</strong> GROUP BY status with COUNT() functions</li>
                                    <li><strong>Time-Based Analysis:</strong> DATE functions with INTERVAL calculations</li>
                                    <li><strong>Geographic Grouping:</strong> Aggregation by state and city fields</li>
                                    <li><strong>Trend Analysis:</strong> Window functions for period-over-period comparisons</li>
                                </ul>
                                
                                <h4>Dashboard Components</h4>
                                <p>Modular dashboard design with reusable components:</p>
                                <ul>
                                    <li><strong>Statistics Cards:</strong> Real-time metrics display with color-coded indicators</li>
                                    <li><strong>Visual Charts:</strong> Server-side generated HTML/CSS bar charts and progress indicators for data representation</li>
                                    <li><strong>Data Tables:</strong> Server-side sorted and filtered application listings with PHP-based pagination</li>
                                    <li><strong>Export Functions:</strong> Server-side CSV generation with proper headers</li>
                                </ul>
                                
                                <h4>Performance Optimizations</h4>
                                <p>Ensures fast load times even with large datasets:</p>
                                <ul>
                                    <li><strong>Query Optimization:</strong> Indexed columns for faster aggregation</li>
                                    <li><strong>Caching Strategy:</strong> Session-based caching for repeated calculations</li>
                                    <li><strong>Pagination:</strong> Large result sets split for better user experience</li>
                                    <li><strong>Lazy Loading:</strong> Charts and detailed views loaded on demand</li>
                                </ul>
                            </div>
                            
                            <p>Key technical implementations include:</p>
                            <ul>
                                <li><strong>Database Views:</strong> Pre-calculated summary tables for improved performance on complex queries.</li>
                                <li><strong>Server-Side Processing:</strong> All data processing and filtering handled by PHP for optimal compatibility and performance.</li>
                                <li><strong>Responsive Design:</strong> Dashboard adapts to different screen sizes maintaining usability across devices.</li>
                                <li><strong>Error Handling:</strong> Comprehensive error checking with graceful fallbacks for database connectivity issues.</li>
                                <li><strong>Security Measures:</strong> Admin-only access with session validation and SQL injection prevention.</li>
                            </ul>
                        </div>
                        
                        <div class="enhancement-usage">
                            <h3>How to Access the Analytics Dashboard</h3>
                            <p>Administrators can access the Job Application Summary & Analytics through multiple entry points:</p>
                            <ol>
                                <li><strong>Admin Dashboard:</strong> Navigate to "Job Applications Dashboard" from the main admin panel.</li>
                                <li><strong>Enhanced Statistics:</strong> The system integrates seamlessly with existing job application management.</li>
                                <li><strong>Summary Reports:</strong> Access detailed analytics through the dedicated summary section.</li>
                                <li><strong>Export Options:</strong> Generate reports directly from the dashboard for offline analysis.</li>
                            </ol>
                            
                            <h4>Dashboard Features Include:</h4>
                            <ul>
                                <li><strong>Live Statistics:</strong> Real-time application counts and status distributions</li>
                                <li><strong>Trend Analysis:</strong> Historical data visualization showing application patterns</li>
                                <li><strong>Geographic Insights:</strong> Heat maps and distribution charts by location</li>
                                <li><strong>Performance Metrics:</strong> Hiring funnel analysis and conversion rates</li>
                                <li><strong>Custom Filtering:</strong> Date ranges, status filters, and search capabilities</li>
                            </ul>
                        </div>
                        

                    </div>
                </div>
            </div>
        </section>
        <!-- == End Job Application Summary Enhancement Section == -->
    </main>
    <!-- ==== End Main Content ==== -->



<?php
    // Include the scroll to top button
    include 'includes/scroll_top.inc';
    
    // Include the footer
    include 'includes/footer.inc';
?> 