<?php
    // Check if admin is logged in
    session_start();
    if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
        // Redirect to login page if not an admin
        header("Location: login.php");
        exit();
    }

    // Page-specific variables
    $pageTitle = 'Admin Dashboard - Brew & Go. Coffee';
    $pageDescription = 'Brew & Go. Coffee - Admin dashboard for managing users and site content.';
    $loadingText = 'Welcome Back, Administrator.';

    // Include the database connection
    require_once 'db_conn.php';    // Include the header
    include 'includes/header.inc';
?>

    <!-- ==== Main Content ==== -->
    <main>
        <section class="admin-section">
            <div class="admin-container">
                <div class="dashboard-header">
                    <h2 class="section-title">Admin Dashboard</h2>
                    <a href="logout.php" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Logout</a>
                </div>
                
                <div class="admin-welcome">
                    <h3>Welcome, <?php echo htmlspecialchars($_SESSION['admin_username']); ?>!</h3>
                    <p>You are logged in as an administrator. Here you can manage users and site content.</p>
                </div>
                
                <div class="admin-content">
                    <div class="admin-card">
                        <div class="admin-card-header">
                            <h3><i class="fas fa-users"></i> User Management</h3>
                        </div>
                        <div class="admin-card-body">
                            <div class="admin-stats">
                                <div class="stat-item">
                                    <span class="stat-value">
                                        <?php 
                                        $sql = "SELECT COUNT(*) as count FROM user";
                                        $result = mysqli_query($conn, $sql);
                                        $row = mysqli_fetch_assoc($result);
                                        echo $row['count'];
                                        ?>
                                    </span>
                                    <span class="stat-label">Registered Users</span>
                                </div>
                                <div class="stat-item">
                                    <span class="stat-value">
                                        <?php 
                                        $today = date("Y-m-d");
                                        $sql = "SELECT COUNT(*) as count FROM user WHERE DATE(registration_date) = '$today'";
                                        $result = mysqli_query($conn, $sql);
                                        $row = mysqli_fetch_assoc($result);
                                        echo $row['count'];
                                        ?>
                                    </span>
                                    <span class="stat-label">New Today</span>
                                </div>
                            </div>
                            <div class="admin-actions">
                                <a href="view_membership.php" class="admin-btn"><i class="fas fa-eye"></i> View Members List</a>
                                <a href="user_management.php" class="admin-btn"><i class="fas fa-user-cog"></i> Manage Users (CRUD)</a>
                            </div>
                        </div>
                    </div>
                    
                    <div class="admin-card">
                        <div class="admin-card-header">
                            <h3><i class="fas fa-envelope"></i> Enquiries</h3>
                        </div>
                        <div class="admin-card-body">
                            <div class="admin-stats">
                                <div class="stat-item">
                                    <span class="stat-value">
                                        <?php 
                                        $sql = "SELECT COUNT(*) as count FROM enquiry";
                                        $result = mysqli_query($conn, $sql);
                                        $row = mysqli_fetch_assoc($result);
                                        echo $row['count'];
                                        ?>
                                    </span>
                                    <span class="stat-label">Total Enquiries</span>
                                </div>
                                <div class="stat-item">
                                    <span class="stat-value">
                                        <?php 
                                        $sql = "SELECT COUNT(*) as count FROM enquiry WHERE DATE(submission_date) = '$today'";
                                        $result = mysqli_query($conn, $sql);
                                        $row = mysqli_fetch_assoc($result);
                                        echo $row['count'];
                                        ?>
                                    </span>
                                    <span class="stat-label">New Today</span>
                                </div>
                            </div>
                            <div class="admin-actions">
                                <a href="view_enquiry.php" class="admin-btn"><i class="fas fa-envelope-open"></i> View All Enquiries</a>
                            </div>
                        </div>
                    </div>
                    
                    <div class="admin-card">
                        <div class="admin-card-header">
                            <h3><i class="fas fa-briefcase"></i> Job Applications</h3>
                        </div>
                        <div class="admin-card-body">
                            <div class="admin-stats">
                                <div class="stat-item">                                    <span class="stat-value">
                                        <?php 
                                        $sql = "SELECT COUNT(*) as count FROM job_applications";
                                        $result = mysqli_query($conn, $sql);
                                        $row = mysqli_fetch_assoc($result);
                                        echo $row['count'];
                                        ?>
                                    </span>
                                    <span class="stat-label">Total Applications</span>
                                </div>
                                <div class="stat-item">                                    <span class="stat-value">
                                        <?php 
                                        $sql = "SELECT COUNT(*) as count FROM job_applications WHERE DATE(application_date) = '$today'";
                                        $result = mysqli_query($conn, $sql);
                                        $row = mysqli_fetch_assoc($result);
                                        echo $row['count'];
                                        ?>
                                    </span>
                                    <span class="stat-label">New Today</span>
                                </div>
                            </div>
                            <div class="admin-actions">
                                <a href="job_applications_dashboard.php" class="admin-btn"><i class="fas fa-chart-bar"></i> Applications Dashboard</a>
                                <a href="view_job.php" class="admin-btn"><i class="fas fa-list"></i> View All Applications</a>
                            </div>
                        </div>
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