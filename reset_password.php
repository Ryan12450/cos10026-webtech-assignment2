<?php
session_start();
require_once 'db_conn.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['loginId'])) {
        $loginId = $_POST["loginId"];
        
        $user_query = "SELECT * FROM user WHERE loginId = '$loginId'";
        $user_result = mysqli_query($conn, $user_query);
        
        if (mysqli_num_rows($user_result) > 0) {
            $user_data = mysqli_fetch_assoc($user_result);
            $_SESSION['reset_user_id'] = $user_data['id'];
            $_SESSION['reset_login_id'] = $user_data['loginId'];
            
            header("Location: set_new_password.php");
            exit();
        } else {
            $_SESSION['reset_message'] = "No account found with that login ID. Please try again.";
            header("Location: forgot_password.php");
            exit();
        }
    } else if (isset($_POST['newPassword']) && isset($_POST['confirmPassword']) && isset($_SESSION['reset_user_id'])) {
        $user_id = $_SESSION['reset_user_id'];
        $newPassword = $_POST['newPassword'];
        $confirmPassword = $_POST['confirmPassword'];
        
        if ($newPassword !== $confirmPassword) {
            $_SESSION['password_error'] = "Passwords do not match. Please try again.";
            header("Location: set_new_password.php");
            exit();
        }
        
        $update_query = "UPDATE user SET password = '$newPassword' WHERE id = $user_id";
        if (mysqli_query($conn, $update_query)) {
            unset($_SESSION['reset_user_id']);
            unset($_SESSION['reset_login_id']);
            $_SESSION['reset_success'] = "Your password has been reset successfully. You can now login with your new password.";
            header("Location: login.php");
            exit();
        } else {
            $_SESSION['password_error'] = "Error resetting your password. Please try again.";
            header("Location: set_new_password.php");
            exit();
        }
    } else {
        header("Location: forgot_password.php");
        exit();
    }
} else {
    header("Location: forgot_password.php");
    exit();
}
?>