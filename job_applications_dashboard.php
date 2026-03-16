<?php
    // Check if admin is logged in
    session_start();
    if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
        // Redirect to login page if not an admin
        header("Location: login.php");
        exit();
    }

    // Page-specific variables
    $pageTitle = 'Job Applications Dashboard - Brew & Go. Coffee';
    $pageDescription = 'Brew & Go. Coffee - Comprehensive job applications dashboard for admin management.';
    $loadingText = 'Loading Job Applications Dashboard...';

    // Include the database connection
    require_once 'db_conn.php';
    
    // Include the header
    include 'includes/header.inc';

    // Get status counts
    $statusStats = array();
    $statusSql = "SELECT status, COUNT(*) as count FROM job_applications GROUP BY status";
    $statusResult = mysqli_query($conn, $statusSql);
    
    // Initialize status counts
    $statusList = ['New', 'Pending', 'In Review', 'Shortlisted', 'Interviewed', 'Rejected', 'Hired'];
    foreach ($statusList as $status) {
        $statusStats[$status] = 0;
    }
    
    // Populate status counts from database
    while ($row = mysqli_fetch_assoc($statusResult)) {
        $statusStats[$row['status']] = $row['count'];
    }
    
    // Get total applications
    $totalSql = "SELECT COUNT(*) as total FROM job_applications";
    $totalResult = mysqli_query($conn, $totalSql);
    $totalRow = mysqli_fetch_assoc($totalResult);
    $totalApplications = $totalRow['total'];
    
    // Get recent applications (last 7 days)
    $recentSql = "SELECT COUNT(*) as recent FROM job_applications WHERE application_date >= DATE_SUB(NOW(), INTERVAL 7 DAY)";
    $recentResult = mysqli_query($conn, $recentSql);
    $recentRow = mysqli_fetch_assoc($recentResult);
    $recentApplications = $recentRow['recent'];
    
    // Get applications by status for the detailed view
    $detailsQuery = "SELECT id, first_name, last_name, email, phone, status, application_date 
                     FROM job_applications 
                     ORDER BY 
                        CASE status 
                            WHEN 'New' THEN 1
                            WHEN 'Pending' THEN 2
                            WHEN 'In Review' THEN 3
                            WHEN 'Shortlisted' THEN 4
                            WHEN 'Interviewed' THEN 5
                            WHEN 'Hired' THEN 6
                            WHEN 'Rejected' THEN 7
                            ELSE 8
                        END,
                        application_date DESC";
    $detailsResult = mysqli_query($conn, $detailsQuery);
?>

<main>
    <section class="job-dashboard-main">
        <div class="job-dashboard-container">
            <h2 class="section-title">Job Applications Dashboard</h2>
            
            <div class="admin-controls">
                <div class="admin-breadcrumb">
                    <a href="admin_dashboard.php">Dashboard</a> &rsaquo; Job Applications
                </div>
                
                <div class="admin-actions">
                    <a href="admin_dashboard.php" class="admin-btn"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>
                </div>
            </div>

            <!-- Stats Overview -->
            <div class="job-stats-overview">
                <div class="job-stat-card total">
                    <div class="job-stat-header">
                        <div>
                            <div class="job-stat-value"><?php echo $totalApplications; ?></div>
                            <div class="job-stat-label">Total Applications</div>
                        </div>
                        <div class="job-stat-icon">
                            <i class="fas fa-briefcase"></i>
                        </div>
                    </div>
                </div>

                <div class="job-stat-card recent">
                    <div class="job-stat-header">
                        <div>
                            <div class="job-stat-value"><?php echo $recentApplications; ?></div>
                            <div class="job-stat-label">New This Week</div>
                        </div>
                        <div class="job-stat-icon">
                            <i class="fas fa-calendar-week"></i>
                        </div>
                    </div>
                </div>

                <div class="job-stat-card pending">
                    <div class="job-stat-header">
                        <div>
                            <div class="job-stat-value"><?php echo $statusStats['Pending'] + $statusStats['New'] + $statusStats['In Review']; ?></div>
                            <div class="job-stat-label">Pending Review</div>
                        </div>
                        <div class="job-stat-icon">
                            <i class="fas fa-clock"></i>
                        </div>
                    </div>
                </div>

                <div class="job-stat-card completed">
                    <div class="job-stat-header">
                        <div>
                            <div class="job-stat-value"><?php echo $statusStats['Hired'] + $statusStats['Rejected']; ?></div>
                            <div class="job-stat-label">Completed Process</div>
                        </div>
                        <div class="job-stat-icon">
                            <i class="fas fa-check-circle"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Status Breakdown -->
            <div class="job-status-section">
                <div class="job-status-grid">
                    <div class="job-status-card pending">
                        <div class="job-status-count"><?php echo $statusStats['Pending']; ?></div>
                        <div class="job-status-label">Pending</div>
                    </div>
                    
                    <div class="job-status-card interviewed">
                        <div class="job-status-count"><?php echo $statusStats['Interviewed']; ?></div>
                        <div class="job-status-label">Interviewed</div>
                    </div>
                    
                    <div class="job-status-card rejected">
                        <div class="job-status-count"><?php echo $statusStats['Rejected']; ?></div>
                        <div class="job-status-label">Rejected</div>
                    </div>
                    
                    <div class="job-status-card hired">
                        <div class="job-status-count"><?php echo $statusStats['Hired']; ?></div>
                        <div class="job-status-label">Hired</div>
                    </div>
                </div>
            </div>

            <!-- Applications Table -->
            <div class="job-applications-table">
                <div class="job-table-header">
                    <h3 class="job-table-title">Recent Applications</h3>
                </div>

                <div class="job-table-wrapper">
                    <?php if (mysqli_num_rows($detailsResult) > 0): ?>
                        <table>
                            <thead>
                                <tr>
                                    <th>Applicant</th>
                                    <th>Contact</th>
                                    <th>Application Date</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($application = mysqli_fetch_assoc($detailsResult)): ?>
                                    <tr>
                                        <td>
                                            <div class="applicant-info">
                                                <div class="applicant-name">
                                                    <?php echo htmlspecialchars($application['first_name'] . ' ' . $application['last_name']); ?>
                                                </div>
                                                <div class="applicant-email">
                                                    <?php echo htmlspecialchars($application['email']); ?>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <?php echo htmlspecialchars($application['phone']); ?>
                                        </td>
                                        <td>
                                            <div class="application-date">
                                                <?php echo date('M d, Y', strtotime($application['application_date'])); ?>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="job-status-badge job-status-<?php echo strtolower(str_replace(' ', '-', $application['status'])); ?>">
                                                <?php echo htmlspecialchars($application['status']); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <a href="view_job.php?action=view&id=<?php echo $application['id']; ?>" 
                                               class="job-action-btn">
                                                <i class="fas fa-eye"></i> View
                                            </a>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    <?php else: ?>
                        <div class="job-no-applications">
                            <i class="fas fa-inbox"></i>
                            <h3>No Applications Found</h3>
                            <p>There are currently no job applications in the system.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>
</main>

<?php
    // Include the footer
    include 'includes/footer.inc';
?> 