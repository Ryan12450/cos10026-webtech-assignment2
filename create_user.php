<?php
    // Check if admin is logged in
    session_start();
    if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
        // Redirect to login page if not an admin
        header("Location: login.php");
        exit();
    }

    // Page-specific variables
    $pageTitle = 'Create User - Brew & Go. Coffee';
    $pageDescription = 'Brew & Go. Coffee - Create a new user in the system.';
    $loadingText = 'Creating New User.';

    // Include the database connection
    require_once 'db_conn.php';
    
    // Include the header
    include 'includes/header.inc';
?>

    <!-- ==== Main Content ==== -->
    <main>
        <section class="admin-section">
            <div class="admin-container">
                <h2 class="section-title">Create New User</h2>
                
                <div class="admin-actions">
                    <a href="user_management.php" class="admin-btn"><i class="fas fa-arrow-left"></i> Back to User Management</a>
                </div>
                
                <?php
                // Check for error messages
                if (isset($_SESSION['user_error'])) {
                    echo '<div class="admin-message error">' . $_SESSION['user_error'] . '</div>';
                    unset($_SESSION['user_error']);
                }
                ?>
                
                <div class="admin-content">
                    <div class="admin-form-container">
                        <form action="user_process.php" method="post" class="admin-form">
                            <input type="hidden" name="action" value="create">
                            
                            <div class="form-group">
                                <label for="firstName">First Name:</label>
                                <input type="text" id="firstName" name="firstName" maxlength="25" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="lastName">Last Name:</label>
                                <input type="text" id="lastName" name="lastName" maxlength="25" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="email">Email:</label>
                                <input type="email" id="email" name="email" maxlength="100" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="phone">Phone:</label>
                                <input type="text" id="phone" name="phone" maxlength="10" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="loginId">Login ID:</label>
                                <input type="text" id="loginId" name="loginId" maxlength="10" 
                                       pattern="[A-Za-z]+" title="Alphabetical characters only (max 10 characters)" required>
                                <small>Alphabetical characters only (max 10 characters)</small>
                            </div>
                            
                            <div class="form-group">
                                <label for="password">Password:</label>
                                <input type="password" id="password" name="password" maxlength="25" 
                                       pattern="[A-Za-z]+" title="Alphabetical characters only" required>
                                <small>Alphabetical characters only</small>
                            </div>                            
                            <div class="form-group">
                                <label for="credit_balance">Credit Balance (RM):</label>
                                <input type="number" id="credit_balance" name="credit_balance" min="0" step="0.01" value="0.00">
                            </div>
                            
                            <!-- Adding a hidden input for terms instead of checkbox since admin creation doesn't require explicit agreement -->
                            <input type="hidden" name="terms" value="1">
                            
                            <div class="form-actions">
                                <button type="submit" class="admin-btn admin-btn-success">Create User</button>
                                <button type="reset" class="admin-btn admin-btn-secondary">Reset Form</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </section>
    </main>
    <!-- ==== End Main Content ==== -->



<?php
    // Include the footer
    include 'includes/footer.inc';
?> 