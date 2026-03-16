<?php
    // Check if admin is logged in
    session_start();
    if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
        // Redirect to login page if not an admin
        header("Location: login.php");
        exit();
    }

    // Page-specific variables
    $pageTitle = 'Edit User - Brew & Go. Coffee';
    $pageDescription = 'Brew & Go. Coffee - Edit user details in the system.';
    $loadingText = 'Updating User Details.';

    // Include the database connection
    require_once 'db_conn.php';
    
    // Check if id is provided
    if (!isset($_GET['id']) || empty($_GET['id'])) {
        $_SESSION['user_message'] = "User ID is required.";
        header("Location: user_management.php");
        exit();
    }
    
    $id = $_GET['id'];
    
    // Fetch user details
    $sql = "SELECT * FROM user WHERE id = $id";
    $result = mysqli_query($conn, $sql);
    
    if (mysqli_num_rows($result) == 0) {
        $_SESSION['user_message'] = "User not found.";
        header("Location: user_management.php");
        exit();
    }
    
    $user = mysqli_fetch_assoc($result);
    
    // Include the header
    include 'includes/header.inc';
?>

    <!-- ==== Main Content ==== -->
    <main>
        <section class="admin-section">
            <div class="admin-container">
                <h2 class="section-title">Edit User</h2>
                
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
                            <input type="hidden" name="action" value="update">
                            <input type="hidden" name="id" value="<?php echo $user['id']; ?>">
                            
                            <div class="form-group">
                                <label for="firstName">First Name:</label>
                                <input type="text" id="firstName" name="firstName" maxlength="25" value="<?php echo htmlspecialchars($user['firstName']); ?>" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="lastName">Last Name:</label>
                                <input type="text" id="lastName" name="lastName" maxlength="25" value="<?php echo htmlspecialchars($user['lastName']); ?>" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="email">Email:</label>
                                <input type="email" id="email" name="email" maxlength="100" value="<?php echo htmlspecialchars($user['email']); ?>" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="phone">Phone:</label>
                                <input type="text" id="phone" name="phone" maxlength="10" value="<?php echo htmlspecialchars($user['phone']); ?>">
                            </div>
                            
                            <div class="form-group">
                                <label for="loginId">Login ID:</label>
                                <input type="text" id="loginId" name="loginId" maxlength="10" 
                                       pattern="[A-Za-z]+" title="Alphabetical characters only (max 10 characters)" 
                                       value="<?php echo htmlspecialchars($user['loginId']); ?>" required>
                                <small>Alphabetical characters only (max 10 characters)</small>
                            </div>
                            
                            <div class="form-group">
                                <label for="password">Password:</label>
                                <input type="password" id="password" name="password" maxlength="25" 
                                       pattern="[A-Za-z]+" title="Alphabetical characters only" 
                                       value="<?php echo htmlspecialchars($user['password']); ?>" required>
                                <small>Alphabetical characters only</small>
                            </div>
                              <div class="form-group">
                                <label for="credit_balance">Credit Balance (RM):</label>
                                <input type="number" id="credit_balance" name="credit_balance" min="0" step="0.01" 
                                       value="<?php echo htmlspecialchars($user['credit_balance']); ?>">
                            </div>
                              <!-- Adding a hidden input for terms instead of checkbox since admin editing doesn't require explicit agreement -->
                            <input type="hidden" name="terms" value="1">
                              <div class="form-actions">
                                <button type="submit" class="admin-btn admin-btn-success">Update User</button>
                                <a href="user_management.php" class="admin-btn admin-btn-secondary">Cancel</a>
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