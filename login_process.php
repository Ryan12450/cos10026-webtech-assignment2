<?php
session_start();
require_once 'db_conn.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $loginId = $_POST["loginId"];
    $password = $_POST["password"];
    $remember = isset($_POST["remember"]) ? true : false;
    
    // First check if it's an admin login - using case insensitive comparison (COLLATE is already set in the table)
    $admin_query = "SELECT * FROM admin WHERE username = '$loginId'";
    $admin_result = mysqli_query($conn, $admin_query);
    
    if (mysqli_num_rows($admin_result) > 0) {
        $admin_data = mysqli_fetch_assoc($admin_result);
        
        // Verify password
        if ($password === $admin_data['password']) {
            // Set admin session
            $_SESSION['admin_id'] = $admin_data['id'];
            $_SESSION['admin_username'] = $admin_data['username'];
            $_SESSION['is_admin'] = true;
            
            // Set remember me cookie if selected
            if ($remember) {
                setcookie("remember_user", $loginId, time() + (30 * 24 * 60 * 60), "/"); // Cookie expires in 30 days
            } else {
                // Clear any existing remember me cookie
                if (isset($_COOKIE['remember_user'])) {
                    setcookie("remember_user", "", time() - 3600, "/");
                }
            }
            
            // Update last login time
            $update_login = "UPDATE admin SET last_login = NOW() WHERE id = " . $admin_data['id'];
            mysqli_query($conn, $update_login);
            
            // Redirect to admin dashboard
            header("Location: admin_dashboard.php");
            exit();
        } else {
            $_SESSION['login_error'] = "Invalid credentials. Please try again.";
            header("Location: login.php");
            exit();
        }
    }
    
    // If not admin, check for regular user
    $user_query = "SELECT * FROM user WHERE loginId = '$loginId'";
    $user_result = mysqli_query($conn, $user_query);
    
    if (mysqli_num_rows($user_result) > 0) {
        $user_data = mysqli_fetch_assoc($user_result);
        
        // Verify password
        if ($password === $user_data['password']) {
            // Set user session
            $_SESSION['user_id'] = $user_data['id'];
            $_SESSION['user_loginId'] = $user_data['loginId'];
            $_SESSION['user_firstName'] = $user_data['firstName'];
            $_SESSION['user_lastName'] = $user_data['lastName'];
            $_SESSION['is_admin'] = false;
            
            // Set remember me cookie if selected
            if ($remember) {
                setcookie("remember_user", $loginId, time() + (30 * 24 * 60 * 60), "/"); // Cookie expires in 30 days
            } else {
                // Clear any existing remember me cookie
                if (isset($_COOKIE['remember_user'])) {
                    setcookie("remember_user", "", time() - 3600, "/");
                }
            }
            
            // Redirect to homepage
            header("Location: index.php");
            exit();
        } else {
            $_SESSION['login_error'] = "Invalid credentials. Please try again.";
            header("Location: login.php");
            exit();
        }
    } else {
        $_SESSION['login_error'] = "Invalid credentials. Please try again.";
        header("Location: login.php");
        exit();
    }
} else {
    header("Location: login.php");
    exit();
}
?>