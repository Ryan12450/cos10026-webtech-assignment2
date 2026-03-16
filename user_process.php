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
    
    // Check if form was submitted
    if ($_SERVER["REQUEST_METHOD"] != "POST") {
        header("Location: user_management.php");
        exit();
    }
    
    // Get action type (create or update)
    $action = $_POST['action'];
    
    // Sanitize form data
    $firstName = sanitize_input($_POST['firstName']);
    $lastName = sanitize_input($_POST['lastName']);
    $email = sanitize_input($_POST['email']);
    $phone = sanitize_input($_POST['phone']);
    $loginId = sanitize_input($_POST['loginId']);
    $password = sanitize_input($_POST['password']);
    $credit_balance = sanitize_input($_POST['credit_balance']);
    $terms = isset($_POST['terms']) ? 1 : 0;
    
    // Validate form data
    if (empty($firstName) || empty($lastName) || empty($email) || empty($loginId) || empty($password)) {
        $_SESSION['user_error'] = "All required fields must be filled out.";
        if ($action == 'create') {
            header("Location: create_user.php");
        } else {
            header("Location: edit_user.php?id=" . $_POST['id']);
        }
        exit();
    }
    
    // Validate email format
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['user_error'] = "Invalid email format.";
        if ($action == 'create') {
            header("Location: create_user.php");
        } else {
            header("Location: edit_user.php?id=" . $_POST['id']);
        }
        exit();
    }
    
    // Validate loginId (alphabets only, max 10 chars)
    if (!preg_match("/^[a-zA-Z]{1,10}$/", $loginId)) {
        $_SESSION['user_error'] = "Login ID must contain only alphabetical characters (max 10 characters).";
        if ($action == 'create') {
            header("Location: create_user.php");
        } else {
            header("Location: edit_user.php?id=" . $_POST['id']);
        }
        exit();
    }
    
    // Validate password (alphabets only)
    if (!preg_match("/^[a-zA-Z]+$/", $password)) {
        $_SESSION['user_error'] = "Password must contain only alphabetical characters.";
        if ($action == 'create') {
            header("Location: create_user.php");
        } else {
            header("Location: edit_user.php?id=" . $_POST['id']);
        }
        exit();
    }
    
    if ($action == 'create') {
        // Check if the loginId already exists
        $check_sql = "SELECT id FROM user WHERE loginId = '$loginId'";
        $check_result = mysqli_query($conn, $check_sql);
        
        if (mysqli_num_rows($check_result) > 0) {
            $_SESSION['user_error'] = "Login ID already exists. Please choose a different one.";
            header("Location: create_user.php");
            exit();
        }
        
        // Check if the email already exists
        $check_sql = "SELECT id FROM user WHERE email = '$email'";
        $check_result = mysqli_query($conn, $check_sql);
        
        if (mysqli_num_rows($check_result) > 0) {
            $_SESSION['user_error'] = "Email already exists. Please use a different email address.";
            header("Location: create_user.php");
            exit();
        }
        
        // Insert new user
        $sql = "INSERT INTO user (firstName, lastName, email, phone, loginId, password, credit_balance, terms) 
                VALUES ('$firstName', '$lastName', '$email', '$phone', '$loginId', '$password', '$credit_balance', $terms)";
        
        if (mysqli_query($conn, $sql)) {
            $_SESSION['user_message'] = "User created successfully.";
            header("Location: user_management.php");
        } else {
            $_SESSION['user_error'] = "Error creating user: " . mysqli_error($conn);
            header("Location: create_user.php");
        }
    } elseif ($action == 'update') {
        // Get the user ID
        $id = $_POST['id'];
        
        // Check if the loginId already exists for another user
        $check_sql = "SELECT id FROM user WHERE loginId = '$loginId' AND id != $id";
        $check_result = mysqli_query($conn, $check_sql);
        
        if (mysqli_num_rows($check_result) > 0) {
            $_SESSION['user_error'] = "Login ID already exists. Please choose a different one.";
            header("Location: edit_user.php?id=$id");
            exit();
        }
        
        // Check if the email already exists for another user
        $check_sql = "SELECT id FROM user WHERE email = '$email' AND id != $id";
        $check_result = mysqli_query($conn, $check_sql);
        
        if (mysqli_num_rows($check_result) > 0) {
            $_SESSION['user_error'] = "Email already exists. Please use a different email address.";
            header("Location: edit_user.php?id=$id");
            exit();
        }
        
        // Update user
        $sql = "UPDATE user SET 
                firstName = '$firstName', 
                lastName = '$lastName', 
                email = '$email', 
                phone = '$phone', 
                loginId = '$loginId', 
                password = '$password', 
                credit_balance = '$credit_balance', 
                terms = $terms 
                WHERE id = $id";
        
        if (mysqli_query($conn, $sql)) {
            $_SESSION['user_message'] = "User updated successfully.";
            header("Location: user_management.php");
        } else {
            $_SESSION['user_error'] = "Error updating user: " . mysqli_error($conn);
            header("Location: edit_user.php?id=$id");
        }
    } else {
        // Invalid action
        header("Location: user_management.php");
    }
    
    exit();
?> 