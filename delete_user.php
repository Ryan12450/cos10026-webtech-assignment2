<?php
    // Check if admin is logged in
    session_start();
    if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
        // Redirect to login page if not an admin
        header("Location: login.php");
        exit();
    }

    // Include the database connection
    require_once 'db_conn.php';
    
    // Check if id is provided (from POST form)
    if (!isset($_POST['id']) || empty($_POST['id'])) {
        $_SESSION['user_message'] = "User ID is required for deletion.";
        header("Location: user_management.php");
        exit();
    }
    
    $id = intval($_POST['id']); // Ensure it's an integer
    
    // Fetch user details before deletion (for confirmation message)
    $stmt = mysqli_prepare($conn, "SELECT CONCAT(firstName, ' ', lastName) as fullName FROM user WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    
    if (mysqli_num_rows($result) == 0) {
        $_SESSION['user_message'] = "User not found.";
        mysqli_stmt_close($stmt);
        header("Location: user_management.php");
        exit();
    }
    
    $user = mysqli_fetch_assoc($result);
    $fullName = $user['fullName'];
    mysqli_stmt_close($stmt);
    
    // Delete the user using prepared statement
    $stmt = mysqli_prepare($conn, "DELETE FROM user WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    
    if (mysqli_stmt_execute($stmt)) {
        $_SESSION['user_message'] = "User '$fullName' (ID: $id) has been successfully deleted.";
    } else {
        $_SESSION['user_message'] = "Error deleting user: " . mysqli_error($conn);
    }
    
    mysqli_stmt_close($stmt);
    
    // Redirect to user management page
    header("Location: user_management.php");
    exit();
?> 