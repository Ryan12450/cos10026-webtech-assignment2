<?php
    session_start();
    if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
        header("Location: login.php");
        exit();
    }

    require_once 'db_conn.php';
    
    $pageTitle = 'Customer Enquiries - Admin View';
    $pageDescription = 'Brew & Go. Coffee - Admin view for customer enquiries';
    $loadingText = 'Loading Enquiries...';

    // Process deletion if requested
    if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
        $id = mysqli_real_escape_string($conn, $_GET['id']);
        $delete_sql = "DELETE FROM enquiry WHERE id = '$id'";
        mysqli_query($conn, $delete_sql);
        header("Location: view_enquiry.php?deleted=true");
        exit();
    }
    
    // Handle POST method for deletion as well
    if (isset($_POST['action']) && $_POST['action'] == 'delete' && isset($_POST['id'])) {
        $id = mysqli_real_escape_string($conn, $_POST['id']);
        $delete_sql = "DELETE FROM enquiry WHERE id = '$id'";
        mysqli_query($conn, $delete_sql);
        header("Location: view_enquiry.php?deleted=true");
        exit();
    }

    // View single enquiry if requested
    $single_enquiry = null;
    if (isset($_GET['action']) && $_GET['action'] == 'view' && isset($_GET['id'])) {
        $id = mysqli_real_escape_string($conn, $_GET['id']);
        $view_sql = "SELECT * FROM enquiry WHERE id = '$id'";
        $view_result = mysqli_query($conn, $view_sql);
        
        if (mysqli_num_rows($view_result) > 0) {
            $single_enquiry = mysqli_fetch_assoc($view_result);
        }
    }

    // Handle sorting
    $sort_column = isset($_GET['sort']) ? $_GET['sort'] : 'submission_date';
    $sort_order = isset($_GET['order']) ? $_GET['order'] : 'DESC';
    
    // Validate sorting parameters to prevent SQL injection
    $valid_columns = ['id', 'firstName', 'email', 'phone', 'enquiryType', 'submission_date'];
    if (!in_array($sort_column, $valid_columns)) {
        $sort_column = 'submission_date';
    }
    
    $valid_orders = ['ASC', 'DESC'];
    if (!in_array($sort_order, $valid_orders)) {
        $sort_order = 'DESC';
    }
    
    // Function to generate sort URL
    function getSortUrl($column, $currentSort, $currentOrder) {
        $newOrder = ($column === $currentSort && $currentOrder === 'ASC') ? 'DESC' : 'ASC';
        return "?sort=$column&order=$newOrder";
    }
    
    // Function to display sort icon
    function getSortIcon($column, $currentSort, $currentOrder) {
        if ($column !== $currentSort) {
            return '<i class="fas fa-sort"></i>';
        }
        return ($currentOrder === 'ASC') ? '<i class="fas fa-sort-up"></i>' : '<i class="fas fa-sort-down"></i>';
    }

    $sql = "SELECT * FROM enquiry ORDER BY $sort_column $sort_order";
    $result = mysqli_query($conn, $sql);
    
    $today = date("Y-m-d");
    $recent_sql = "SELECT COUNT(*) as count FROM enquiry WHERE DATE(submission_date) = '$today'";
    $recent_result = mysqli_query($conn, $recent_sql);
    $recent_data = mysqli_fetch_assoc($recent_result);
    
    $type_sql = "SELECT enquiryType, COUNT(*) as count FROM enquiry GROUP BY enquiryType ORDER BY count DESC LIMIT 1";
    $type_result = mysqli_query($conn, $type_sql);
    $type_data = mysqli_fetch_assoc($type_result);    include 'includes/header.inc';
?>

<main>
    <section class="admin-section">
        <div class="admin-container">
            <h2 class="section-title">Customer Enquiries</h2>
            
            <div class="admin-controls">
                <div class="admin-breadcrumb">
                    <a href="admin_dashboard.php">Dashboard</a> &rsaquo; Customer Enquiries
                </div>
                
                <div class="admin-actions">
                    <a href="admin_dashboard.php" class="admin-btn"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>
                </div>
            </div>
            
            <?php if (isset($_GET['deleted']) && $_GET['deleted'] == 'true'): ?>
                <div class="admin-alert admin-alert-success">
                    Enquiry has been deleted successfully.
                </div>
            <?php endif; ?>
            
            <?php if ($single_enquiry): ?>
                <div class="enquiry-detail-container">
                    <h3>Enquiry Details</h3>
                    <div class="enquiry-detail-header">
                        <div class="enquiry-type-badge"><?php echo $single_enquiry['enquiryType']; ?></div>
                        <div class="enquiry-date"><?php echo date('d M Y, g:i a', strtotime($single_enquiry['submission_date'])); ?></div>
                    </div>
                    
                    <div class="detail-table-container">
                        <table class="detail-table">
                            <tr>
                                <th>Full Name:</th>
                                <td><?php echo $single_enquiry['firstName'] . ' ' . $single_enquiry['lastName']; ?></td>
                            </tr>
                            <tr>
                                <th>Email:</th>
                                <td><a href="mailto:<?php echo $single_enquiry['email']; ?>"><?php echo $single_enquiry['email']; ?></a></td>
                            </tr>
                            <tr>
                                <th>Phone:</th>
                                <td><?php echo $single_enquiry['phone']; ?></td>
                            </tr>
                            <tr>
                                <th>Address:</th>
                                <td><?php echo $single_enquiry['streetAddress'] . ', ' . $single_enquiry['city'] . ', ' . $single_enquiry['state'] . ' ' . $single_enquiry['postcode']; ?></td>
                            </tr>
                            <tr>
                                <th>Message:</th>
                                <td class="enquiry-message"><?php echo nl2br($single_enquiry['message']); ?></td>
                            </tr>
                        </table>
                    </div>
                    
                    <div class="detail-actions">
                        <a href="mailto:<?php echo $single_enquiry['email']; ?>" class="admin-btn"><i class="fas fa-reply"></i> Reply</a>
                        <form method="post" action="view_enquiry.php" class="inline-form">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?php echo $single_enquiry['id']; ?>">
                            <button type="submit" class="admin-btn admin-btn-danger"><i class="fas fa-trash"></i> Delete Enquiry</button>
                        </form>
                        <a href="view_enquiry.php" class="admin-btn"><i class="fas fa-list"></i> Back to Enquiries List</a>
                    </div>
                </div>
            <?php else: ?>
                <div class="admin-stats-cards">
                    <div class="admin-stat-card">
                        <div class="admin-stat-value"><?php echo mysqli_num_rows($result); ?></div>
                        <div class="admin-stat-label">Total Enquiries</div>
                    </div>
                    
                    <div class="admin-stat-card">
                        <div class="admin-stat-value"><?php echo $recent_data['count']; ?></div>
                        <div class="admin-stat-label">New Today</div>
                    </div>
                    
                    <div class="admin-stat-card">
                        <div class="admin-stat-value"><?php echo !empty($type_data) ? $type_data['enquiryType'] : 'N/A'; ?></div>
                        <div class="admin-stat-label">Top Enquiry Type</div>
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
                                        <a href="<?php echo getSortUrl('firstName', $sort_column, $sort_order); ?>">
                                            Name <?php echo getSortIcon('firstName', $sort_column, $sort_order); ?>
                                        </a>
                                    </th>
                                    <th class="sortable">
                                        <a href="<?php echo getSortUrl('email', $sort_column, $sort_order); ?>">
                                            Email <?php echo getSortIcon('email', $sort_column, $sort_order); ?>
                                        </a>
                                    </th>
                                    <th>Phone</th>
                                    <th class="sortable">
                                        <a href="<?php echo getSortUrl('enquiryType', $sort_column, $sort_order); ?>">
                                            Enquiry Type <?php echo getSortIcon('enquiryType', $sort_column, $sort_order); ?>
                                        </a>
                                    </th>
                                    <th class="sortable">
                                        <a href="<?php echo getSortUrl('submission_date', $sort_column, $sort_order); ?>">
                                            Date Submitted <?php echo getSortIcon('submission_date', $sort_column, $sort_order); ?>
                                        </a>
                                    </th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                                    <tr>
                                        <td><?php echo $row['id']; ?></td>
                                        <td><?php echo $row['firstName'] . ' ' . $row['lastName']; ?></td>
                                        <td><a href="mailto:<?php echo $row['email']; ?>"><?php echo $row['email']; ?></a></td>
                                        <td><?php echo $row['phone']; ?></td>
                                        <td><span class="admin-badge"><?php echo $row['enquiryType']; ?></span></td>
                                        <td><?php echo date('d M Y, g:i a', strtotime($row['submission_date'])); ?></td>
                                        <td>
                                            <div class="admin-action-buttons">
                                                <a href="view_enquiry.php?action=view&id=<?php echo $row['id']; ?>" class="admin-action-btn admin-view-btn"><i class="fas fa-eye"></i></a>
                                                <form method="post" action="view_enquiry.php" class="inline-form">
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
                        <i class="fas fa-envelope-open"></i>
                        <p>No enquiries found.</p>
                    </div>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </section>
</main>

<?php include 'includes/footer.inc'; ?>