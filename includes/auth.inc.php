<?php
// Authentication utility functions

/**
 * Check if user is logged in
 * @return bool True if user is logged in, false otherwise
 */
function is_user_logged_in() {
    return isset($_SESSION['user_id']);
}

/**
 * Check if admin is logged in
 * @return bool True if admin is logged in, false otherwise
 */
function is_admin_logged_in() {
    return isset($_SESSION['is_admin']) && $_SESSION['is_admin'] === true;
}

/**
 * Require user login to access page
 * @param string $redirect_url The URL to redirect to if not logged in
 * @return void
 */
function require_login($redirect_url = 'login.php') {
    if (!is_user_logged_in()) {
        $_SESSION['login_redirect'] = $_SERVER['REQUEST_URI'];
        $_SESSION['login_message'] = "You must log in to access this page.";
        header("Location: $redirect_url");
        exit();
    }
}

/**
 * Require admin login to access page
 * @param string $redirect_url The URL to redirect to if not logged in as admin
 * @return void
 */
function require_admin($redirect_url = 'login.php') {
    if (!is_admin_logged_in()) {
        $_SESSION['login_redirect'] = $_SERVER['REQUEST_URI'];
        $_SESSION['login_message'] = "You must log in as an administrator to access this page.";
        header("Location: $redirect_url");
        exit();
    }
}
?>
