<?php
    session_start();
    
    // Include authentication utilities
    require_once 'includes/auth.inc.php';
    
    // Require admin login
    require_admin('login.php');

    require_once 'db_conn.php';
    $pageTitle = 'Job Applications - Admin View';
    $pageDescription = 'Brew & Go. Coffee - Admin view for job applications';
    $loadingText = 'Loading Applications...';
    $customCSS = '<link rel="stylesheet" href="styles/style.css">';
    
    if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
        $id = mysqli_real_escape_string($conn, $_GET['id']);
        $delete_sql = "DELETE FROM job_applications WHERE id = '$id'";
        mysqli_query($conn, $delete_sql);
        header("Location: view_job.php?deleted=true");
        exit();
    }
    
    // Handle POST method for deletion as well
    if (isset($_POST['action']) && $_POST['action'] == 'delete' && isset($_POST['id'])) {
        $id = mysqli_real_escape_string($conn, $_POST['id']);
        $delete_sql = "DELETE FROM job_applications WHERE id = '$id'";
        mysqli_query($conn, $delete_sql);
        header("Location: view_job.php?deleted=true");
        exit();
    }
    
    if (isset($_GET['action']) && $_GET['action'] == 'update_status' && isset($_GET['id']) && isset($_GET['status'])) {
        $id = mysqli_real_escape_string($conn, $_GET['id']);
        $status = mysqli_real_escape_string($conn, $_GET['status']);
        
        $update_sql = "UPDATE job_applications SET status = '$status' WHERE id = '$id'";
        
        if (mysqli_query($conn, $update_sql)) {
            header("Location: view_job.php?updated=true");
            exit();
        } else {
            $error_message = "Error updating application status: " . mysqli_error($conn);
        }
    }

    $single_application = null;
    if (isset($_GET['action']) && $_GET['action'] == 'view' && isset($_GET['id'])) {
        $id = mysqli_real_escape_string($conn, $_GET['id']);
        $view_sql = "SELECT * FROM job_applications WHERE id = '$id'";
        $view_result = mysqli_query($conn, $view_sql);
        
        if (mysqli_num_rows($view_result) > 0) {
            $single_application = mysqli_fetch_assoc($view_result);
        }
    }

    $sort_column = isset($_GET['sort']) ? $_GET['sort'] : 'submission_date';
    $sort_order = isset($_GET['order']) ? $_GET['order'] : 'DESC';
    
    $valid_columns = ['id', 'first_name', 'last_name', 'email', 'application_date', 'status'];
    if (!in_array($sort_column, $valid_columns)) {
        $sort_column = 'application_date';
    }
    
    $valid_orders = ['ASC', 'DESC'];
    if (!in_array($sort_order, $valid_orders)) {
        $sort_order = 'DESC';
    }
    
    function getSortUrl($column, $currentSort, $currentOrder) {
        $newOrder = ($column === $currentSort && $currentOrder === 'ASC') ? 'DESC' : 'ASC';
        return "?sort=$column&order=$newOrder";
    }
    
    function getSortIcon($column, $currentSort, $currentOrder) {
        if ($column !== $currentSort) {
            return '<i class="fas fa-sort"></i>';
        }
        return ($currentOrder === 'ASC') ? '<i class="fas fa-sort-up"></i>' : '<i class="fas fa-sort-down"></i>';
    }
    
    $sql = "SELECT * FROM job_applications ORDER BY $sort_column $sort_order";
    $result = mysqli_query($conn, $sql);
    
    include 'includes/header.inc';
?>

<main>
    <section class="admin-section">
        <div class="admin-container">
            <h2 class="section-title">Job Applications</h2>
            
            <div class="admin-controls">
                <div class="admin-breadcrumb">
                    <a href="admin_dashboard.php">Dashboard</a> &rsaquo; Job Applications
                </div>
                
                <div class="admin-actions">
                    <a href="admin_dashboard.php" class="admin-btn"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>
                </div>
            </div>
            
            <?php if (isset($_GET['deleted']) && $_GET['deleted'] == 'true'): ?>
                <div class="admin-alert admin-alert-success">
                    Application has been deleted successfully.
                </div>
            <?php endif; ?>
            
            <?php if (isset($_GET['updated']) && $_GET['updated'] == 'true'): ?>
                <div class="admin-alert admin-alert-success">
                    Application status has been updated successfully.
                </div>
            <?php endif; ?>
            
            <?php if (isset($error_message)): ?>
                <div class="admin-alert admin-alert-error">
                    <?php echo $error_message; ?>
                </div>
            <?php endif; ?>
            
            <?php if ($single_application): ?>
                <div class="enquiry-detail-container">
                    <h3>Application Details</h3>
                    <div class="enquiry-detail-header">
                        <div class="admin-badge"><?php echo (isset($single_application['first_name']) ? $single_application['first_name'] : (isset($single_application['firstName']) ? $single_application['firstName'] : '')) . ' ' . (isset($single_application['last_name']) ? $single_application['last_name'] : (isset($single_application['lastName']) ? $single_application['lastName'] : '')); ?></div>
                        <div class="admin-status-badge status-<?php echo isset($single_application['status']) ? strtolower($single_application['status']) : 'pending'; ?>">
                            <?php echo isset($single_application['status']) ? $single_application['status'] : 'Pending'; ?>
                        </div>
                    </div>
                    
                    <div class="enquiry-date">Submitted on <?php echo isset($single_application['application_date']) ? date('d M Y, g:i a', strtotime($single_application['application_date'])) : 'N/A'; ?></div>
                    
                    <div class="detail-table-container">
                        <table class="detail-table">
                            <tr>
                                <th>Full Name:</th>
                                <td><?php echo (isset($single_application['firstName']) ? $single_application['firstName'] : (isset($single_application['first_name']) ? $single_application['first_name'] : '')) . ' ' . (isset($single_application['lastName']) ? $single_application['lastName'] : (isset($single_application['last_name']) ? $single_application['last_name'] : '')); ?></td>
                            </tr>
                            <tr>
                                <th>Email:</th>
                                <td><a href="mailto:<?php echo $single_application['email']; ?>"><?php echo $single_application['email']; ?></a></td>
                            </tr>
                            <tr>
                                <th>Phone:</th>
                                <td><?php echo isset($single_application['phone']) ? $single_application['phone'] : ''; ?></td>
                            </tr>
                            <tr>
                                <th>Address:</th>
                                <td><?php 
                                    $address = '';
                                    if(isset($single_application['streetAddress'])) $address .= $single_application['streetAddress'];
                                    if(isset($single_application['city'])) $address .= ($address ? ', ' : '') . $single_application['city'];
                                    if(isset($single_application['state'])) $address .= ($address ? ', ' : '') . $single_application['state'];
                                    if(isset($single_application['postcode'])) $address .= ($address ? ' ' : '') . $single_application['postcode'];
                                    echo $address;
                                ?></td>
                            </tr>
                        </table>
                    </div>
                    
                    <div class="admin-status-section">
                        <h4>Update Application Status</h4>
                        <div class="admin-status-buttons">
                            <a href="view_job.php?action=update_status&id=<?php echo $single_application['id']; ?>&status=Pending" class="admin-status-btn status-pending">Mark as Pending</a>
                            <a href="view_job.php?action=update_status&id=<?php echo $single_application['id']; ?>&status=Interviewed" class="admin-status-btn status-interviewed">Mark as Interviewed</a>
                            <a href="view_job.php?action=update_status&id=<?php echo $single_application['id']; ?>&status=Rejected" class="admin-status-btn status-rejected">Mark as Rejected</a>
                            <a href="view_job.php?action=update_status&id=<?php echo $single_application['id']; ?>&status=Hired" class="admin-status-btn status-hired">Mark as Hired</a>
                        </div>
                    </div>
                    
                    <div class="admin-file-section">
                        <h4>Attached Files</h4>
                        <div class="admin-file-buttons">
                            <?php if (!empty($single_application['cv_file'])): ?>
                                <a href="get_file.php?id=<?php echo $single_application['id']; ?>&type=cv" class="admin-file-btn" target="_blank">
                                    <i class="fas fa-file-pdf"></i> View CV
                                </a>
                                <a href="get_file.php?id=<?php echo $single_application['id']; ?>&type=cv&download=1" class="admin-file-btn" target="_blank">
                                    <i class="fas fa-download"></i> Download CV
                                </a>
                            <?php endif; ?>
                            
                            <?php if (!empty($single_application['photo_file'])): ?>
                                <a href="get_file.php?id=<?php echo $single_application['id']; ?>&type=photo<?php echo (isset($_GET['debug']) ? '&debug=1' : ''); ?>" class="admin-file-btn" target="_blank">
                                    <i class="fas fa-image"></i> View Photo
                                </a>
                                <a href="get_file.php?id=<?php echo $single_application['id']; ?>&type=photo&download=1<?php echo (isset($_GET['debug']) ? '&debug=1' : ''); ?>" class="admin-file-btn" target="_blank">
                                    <i class="fas fa-download"></i> Download Photo
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <div class="detail-actions">
                        <a href="mailto:<?php echo $single_application['email']; ?>" class="admin-btn"><i class="fas fa-envelope"></i> Contact</a>
                        <form method="post" action="view_job.php" class="inline-form">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?php echo $single_application['id']; ?>">
                            <button type="submit" class="admin-btn admin-btn-danger"><i class="fas fa-trash"></i> Delete</button>
                        </form>
                        <a href="view_job.php" class="admin-btn"><i class="fas fa-list"></i> Back to Applications List</a>
                    </div>
                </div>
            <?php else: ?>
                <?php
                $today = date("Y-m-d");
                $recent_sql = "SELECT COUNT(*) as count FROM job_applications WHERE DATE(application_date) = '$today'";
                $recent_result = mysqli_query($conn, $recent_sql);
                $recent_data = mysqli_fetch_assoc($recent_result);
                
                $position_sql = "SELECT first_name, COUNT(*) as count FROM job_applications GROUP BY first_name ORDER BY count DESC LIMIT 1";
                $position_result = mysqli_query($conn, $position_sql);
                $position_data = null;
                if ($position_result && mysqli_num_rows($position_result) > 0) {
                    $position_data = mysqli_fetch_assoc($position_result);
                }
                ?>
                
                <div class="admin-stats-cards">
                    <div class="admin-stat-card">
                        <div class="admin-stat-value"><?php echo mysqli_num_rows($result); ?></div>
                        <div class="admin-stat-label">Total Applications</div>
                    </div>
                    
                    <div class="admin-stat-card">
                        <div class="admin-stat-value"><?php echo $recent_data['count']; ?></div>
                        <div class="admin-stat-label">New Today</div>
                    </div>
                    
                    <div class="admin-stat-card">
                        <div class="admin-stat-value"><?php echo !empty($position_data) ? $position_data['first_name'] : 'N/A'; ?></div>
                        <div class="admin-stat-label">Top Applicant Name</div>
                    </div>
                </div>
                
                <?php if (mysqli_num_rows($result) > 0): ?>
                    <div class="admin-table-container">
                        <table class="admin-table">
                            <thead>
                                <tr>
                                    <th class="sortable">
                                        <a href="<?php echo getSortUrl('id', $sort_column, $sort_order); ?>">
                                            ID <?php echo getSortIcon('id', $sort_column, $sort_order); ?>
                                        </a>
                                    </th>
                                    <th class="sortable">
                                        <a href="<?php echo getSortUrl('first_name', $sort_column, $sort_order); ?>">
                                            Name <?php echo getSortIcon('first_name', $sort_column, $sort_order); ?>
                                        </a>
                                    </th>
                                    <th class="sortable">
                                        <a href="<?php echo getSortUrl('email', $sort_column, $sort_order); ?>">
                                            Email <?php echo getSortIcon('email', $sort_column, $sort_order); ?>
                                        </a>
                                    </th>
                                    <th class="sortable">
                                        <a href="<?php echo getSortUrl('application_date', $sort_column, $sort_order); ?>">
                                            Date Applied <?php echo getSortIcon('application_date', $sort_column, $sort_order); ?>
                                        </a>
                                    </th>
                                    <th class="sortable">
                                        <a href="<?php echo getSortUrl('status', $sort_column, $sort_order); ?>">
                                            Status <?php echo getSortIcon('status', $sort_column, $sort_order); ?>
                                        </a>
                                    </th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                                    <tr>
                                        <td><?php echo $row['id']; ?></td>
                                        <td><?php echo (isset($row['first_name']) ? $row['first_name'] : (isset($row['firstName']) ? $row['firstName'] : '')) . ' ' . (isset($row['last_name']) ? $row['last_name'] : (isset($row['lastName']) ? $row['lastName'] : '')); ?></td>
                                        <td><a href="mailto:<?php echo $row['email']; ?>"><?php echo $row['email']; ?></a></td>
                                        <td><?php echo date('d M Y', strtotime($row['application_date'])); ?></td>
                                        <td>
                                            <span class="admin-status-badge status-<?php echo isset($row['status']) ? strtolower($row['status']) : 'pending'; ?>">
                                                <?php echo isset($row['status']) ? $row['status'] : 'Pending'; ?>
                                            </span>
                                        </td>
                                        <td>
                                            <div class="admin-action-buttons">
                                                <a href="view_job.php?action=view&id=<?php echo $row['id']; ?>" class="admin-action-btn admin-view-btn"><i class="fas fa-eye"></i></a>
                                                <form method="post" action="view_job.php" class="inline-form">
                                                    <input type="hidden" name="action" value="delete">
                                                    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                                    <button type="submit" class="admin-action-btn admin-delete-btn"><i class="fas fa-trash"></i></button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table> 
                    </div>
                <?php else: ?>
                    <div class="admin-no-data">
                        <i class="fas fa-file-alt"></i>
                        <p>No applications found.</p>
                    </div>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </section>
</main>

<?php include 'includes/footer.inc'; ?>