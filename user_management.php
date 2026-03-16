<?php
    // Check if admin is logged in
    session_start();
    if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
        // Redirect to login page if not an admin
        header("Location: login.php");
        exit();
    }

    // Page-specific variables
    $pageTitle = 'User Management - Brew & Go. Coffee';
    $pageDescription = 'Brew & Go. Coffee - Admin user management system.';
    $loadingText = 'Managing System Users.';

    // Include the database connection
    require_once 'db_conn.php';
    
    // Include the header
    include 'includes/header.inc';
?>

    <!-- ==== Main Content ==== -->
    <main>
        <section class="admin-section">
            <div class="admin-container">
                <h2 class="section-title">User Management</h2>
                
                <div class="admin-welcome">
                    <h3>Welcome, <?php echo htmlspecialchars($_SESSION['admin_username']); ?>!</h3>
                    <p>Here you can manage users of the system.</p>
                </div>
                
                <div class="admin-actions">
                    <a href="admin_dashboard.php" class="admin-btn"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>
                    <a href="create_user.php" class="admin-btn admin-btn-success"><i class="fas fa-user-plus"></i> Create New User</a>
                </div>
                
                <?php
                // Check for success/error messages
                if (isset($_SESSION['user_message'])) {
                    echo '<div class="admin-message ' . (strpos($_SESSION['user_message'], 'successfully') !== false ? 'success' : 'error') . '">' . $_SESSION['user_message'] . '</div>';
                    unset($_SESSION['user_message']);
                }
                ?>
                
                <div class="admin-content">
                    <div class="admin-table-container">
                        <table class="admin-table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Login ID</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                    <th>Credit Balance</th>
                                    <th>Registration Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $sql = "SELECT * FROM user ORDER BY id DESC";
                                $result = mysqli_query($conn, $sql);
                                
                                if (mysqli_num_rows($result) > 0) {
                                    while ($row = mysqli_fetch_assoc($result)) {
                                        echo "<tr>";
                                        echo "<td>" . $row['id'] . "</td>";
                                        echo "<td>" . htmlspecialchars($row['loginId']) . "</td>";
                                        echo "<td>" . htmlspecialchars($row['firstName']) . " " . htmlspecialchars($row['lastName']) . "</td>";
                                        echo "<td>" . htmlspecialchars($row['email']) . "</td>";
                                        echo "<td>" . htmlspecialchars($row['phone']) . "</td>";
                                        echo "<td>RM " . htmlspecialchars($row['credit_balance']) . "</td>";
                                        echo "<td>" . htmlspecialchars($row['registration_date']) . "</td>";
                                        echo "<td class='action-buttons'>";
                                        echo "<a href='edit_user.php?id=" . $row['id'] . "' class='edit-btn' title=''><i class='fas fa-edit'></i> Edit</a>";
                                        echo "<form method='post' action='delete_user.php' class='inline-form'>
                                            <input type='hidden' name='id' value='" . $row['id'] . "'>
                                            <button type='submit' class='delete-btn' title=''><i class='fas fa-trash'></i> Delete</button>
                                        </form>";
                                        echo "</td>";
                                        echo "</tr>";
                                    }
                                } else {
                                    echo "<tr><td colspan='8' class='no-data'>No users found</td></tr>";
                                }
                                ?>
                            </tbody>
                        </table>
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