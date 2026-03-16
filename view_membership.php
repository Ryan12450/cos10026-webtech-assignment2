<?php
    session_start();
    if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
        header("Location: login.php");
        exit();
    }

    require_once 'db_conn.php';
    
    $pageTitle = 'Members - Admin View';
    $pageDescription = 'Brew & Go. Coffee - Admin view for registered members';
    $loadingText = 'Loading Members...';

    // View single member if requested
    $single_member = null;
    if (isset($_GET['action']) && $_GET['action'] == 'view' && isset($_GET['id'])) {
        $id = mysqli_real_escape_string($conn, $_GET['id']);
        $view_sql = "SELECT * FROM user WHERE id = '$id'";
        $view_result = mysqli_query($conn, $view_sql);
        
        if (mysqli_num_rows($view_result) > 0) {
            $single_member = mysqli_fetch_assoc($view_result);
        }
    }

    // Handle sorting
    $sort_column = isset($_GET['sort']) ? $_GET['sort'] : 'registration_date';
    $sort_order = isset($_GET['order']) ? $_GET['order'] : 'DESC';
    
    // Validate sorting parameters to prevent SQL injection
    $valid_columns = ['id', 'firstName', 'loginId', 'email', 'credit_balance', 'registration_date'];
    if (!in_array($sort_column, $valid_columns)) {
        $sort_column = 'registration_date';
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

    $sql = "SELECT * FROM user ORDER BY $sort_column $sort_order";
    $result = mysqli_query($conn, $sql);    
    include 'includes/header.inc';
?>

<main>
    <section class="admin-section">
        <div class="admin-container">
            <h2 class="section-title">Registered Members</h2>
            
            <div class="admin-controls">
                <div class="admin-breadcrumb">
                    <a href="admin_dashboard.php">Dashboard</a> &rsaquo; Registered Members
                </div>
                
                <div class="admin-actions">
                    <a href="admin_dashboard.php" class="admin-btn"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>
                    <a href="user_management.php" class="admin-btn admin-btn-success"><i class="fas fa-user-cog"></i> Manage Users</a>
                </div>
            </div>
            
            <?php if ($single_member): ?>
                <div class="enquiry-detail-container">
                    <h3>Member Details</h3>
                    <div class="detail-table-container">
                        <table class="detail-table">
                            <tr>
                                <th>ID:</th>
                                <td><?php echo $single_member['id']; ?></td>
                            </tr>
                            <tr>
                                <th>Name:</th>
                                <td><?php echo $single_member['firstName'] . ' ' . $single_member['lastName']; ?></td>
                            </tr>
                            <tr>
                                <th>Email:</th>
                                <td><?php echo $single_member['email']; ?></td>
                            </tr>
                            <tr>
                                <th>Phone:</th>
                                <td><?php echo $single_member['phone']; ?></td>
                            </tr>
                            <tr>
                                <th>Login ID:</th>
                                <td><?php echo $single_member['loginId']; ?></td>
                            </tr>
                            <tr>
                                <th>Credit Balance:</th>
                                <td>RM <?php echo number_format($single_member['credit_balance'], 2); ?></td>
                            </tr>
                            <tr>
                                <th>Registration Date:</th>
                                <td><?php echo date('F j, Y g:i A', strtotime($single_member['registration_date'])); ?></td>
                            </tr>
                        </table>
                    </div>
                    
                    <div class="detail-actions">
                        <a href="view_membership.php" class="admin-btn"><i class="fas fa-arrow-left"></i> Back to Members</a>
                        <a href="user_management.php" class="admin-btn admin-btn-success"><i class="fas fa-user-cog"></i> Manage Users</a>
                    </div>
                </div>
            <?php else: ?>
                <div class="admin-table-container">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th><a href="<?php echo getSortUrl('id', $sort_column, $sort_order); ?>">ID <?php echo getSortIcon('id', $sort_column, $sort_order); ?></a></th>
                                <th><a href="<?php echo getSortUrl('firstName', $sort_column, $sort_order); ?>">Name <?php echo getSortIcon('firstName', $sort_column, $sort_order); ?></a></th>
                                <th><a href="<?php echo getSortUrl('loginId', $sort_column, $sort_order); ?>">Login ID <?php echo getSortIcon('loginId', $sort_column, $sort_order); ?></a></th>
                                <th><a href="<?php echo getSortUrl('email', $sort_column, $sort_order); ?>">Email <?php echo getSortIcon('email', $sort_column, $sort_order); ?></a></th>
                                <th>Phone</th>
                                <th><a href="<?php echo getSortUrl('credit_balance', $sort_column, $sort_order); ?>">Credit Balance <?php echo getSortIcon('credit_balance', $sort_column, $sort_order); ?></a></th>
                                <th><a href="<?php echo getSortUrl('registration_date', $sort_column, $sort_order); ?>">Registration Date <?php echo getSortIcon('registration_date', $sort_column, $sort_order); ?></a></th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (mysqli_num_rows($result) > 0): ?>
                                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                                    <tr>
                                        <td><?php echo $row['id']; ?></td>
                                        <td><?php echo $row['firstName'] . ' ' . $row['lastName']; ?></td>
                                        <td><?php echo $row['loginId']; ?></td>
                                        <td><?php echo $row['email']; ?></td>
                                        <td><?php echo $row['phone']; ?></td>
                                        <td>RM <?php echo number_format($row['credit_balance'], 2); ?></td>
                                        <td><?php echo date('M j, Y g:i A', strtotime($row['registration_date'])); ?></td>
                                        <td class="admin-actions-cell">
                                            <a href="?action=view&id=<?php echo $row['id']; ?>" class="table-btn table-btn-view" title="View Member"><i class="fas fa-eye"></i></a>
                                            <a href="user_management.php" class="table-btn table-btn-edit" title="Go to User Management"><i class="fas fa-user-cog"></i></a>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="8" class="no-results">No members found</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </section>
</main>



<?php include 'includes/footer.inc'; ?>