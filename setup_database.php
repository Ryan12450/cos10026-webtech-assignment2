<?php
require_once 'db_conn.php';

$sql_admin = "CREATE TABLE IF NOT EXISTS admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) COLLATE utf8_general_ci NOT NULL UNIQUE,
    password VARCHAR(255) COLLATE utf8_general_ci NOT NULL,
    last_login TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci";

$sql_user = "CREATE TABLE IF NOT EXISTS user (
    id INT AUTO_INCREMENT PRIMARY KEY,
    firstName VARCHAR(25) NOT NULL,
    lastName VARCHAR(25) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    phone VARCHAR(10),
    loginId VARCHAR(10) COLLATE utf8_general_ci NOT NULL UNIQUE,
    password VARCHAR(25) COLLATE utf8_general_ci NOT NULL,
    credit_balance DECIMAL(10,2) DEFAULT 0.00,
    terms TINYINT(1) DEFAULT 1,
    registration_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

$sql_enquiry = "CREATE TABLE IF NOT EXISTS enquiry (
    id INT AUTO_INCREMENT PRIMARY KEY,
    firstName VARCHAR(25) NOT NULL,
    lastName VARCHAR(25) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(10) NOT NULL,
    streetAddress VARCHAR(40) NOT NULL,
    city VARCHAR(20) NOT NULL,
    state VARCHAR(20) NOT NULL,
    postcode VARCHAR(5) NOT NULL,
    enquiryType VARCHAR(30) NOT NULL,
    message TEXT NOT NULL,
    submission_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

$sql_membership = "CREATE TABLE IF NOT EXISTS membership (
    id INT AUTO_INCREMENT PRIMARY KEY,
    firstName VARCHAR(25) NOT NULL,
    lastName VARCHAR(25) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    phone VARCHAR(10),
    loginId VARCHAR(10) COLLATE utf8_general_ci NOT NULL UNIQUE,
    password VARCHAR(25) COLLATE utf8_general_ci NOT NULL,
    credit_balance DECIMAL(10,2) DEFAULT 0.00,
    terms TINYINT(1) DEFAULT 1,
    registration_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

$sql_ip_block = "CREATE TABLE IF NOT EXISTS ip_block (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ip_address VARCHAR(45) NOT NULL,
    attempt_count INT DEFAULT 1,
    last_attempt TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    is_blocked TINYINT(1) DEFAULT 0,
    blocked_until TIMESTAMP NULL,
    INDEX (ip_address)
)";

// Drop joinus table if it exists
$sql_drop_joinus = "DROP TABLE IF EXISTS joinus";
if (mysqli_query($conn, $sql_drop_joinus)) {
    echo "Join Us table dropped successfully (if it existed)<br>";
} else {
    echo "Error dropping Join Us table: " . mysqli_error($conn) . "<br>";
}

if (mysqli_query($conn, $sql_admin)) {
    echo "Admin table created successfully<br>";
    
    $check_admin = "SELECT COUNT(*) FROM admin WHERE username='Admin'";
    $result = mysqli_query($conn, $check_admin);
    
    if ($result) {
        $row = mysqli_fetch_array($result);
        $admin_count = $row[0];
        
        if ($admin_count == 0) {
            $insert_admin = "INSERT INTO admin (username, password) VALUES ('Admin', 'Admin')";
            if (mysqli_query($conn, $insert_admin)) {
                echo "Admin user created successfully<br>";
            } else {
                echo "Error creating admin user: " . mysqli_error($conn) . "<br>";
            }
        }
    } else {
        echo "Error checking for admin user: " . mysqli_error($conn) . "<br>";
        $insert_admin = "INSERT INTO admin (username, password) VALUES ('Admin', 'Admin')";
        if (mysqli_query($conn, $insert_admin)) {
            echo "Admin user created successfully<br>";
        } else {
            echo "Error creating admin user: " . mysqli_error($conn) . "<br>";
        }
    }
} else {
    echo "Error creating admin table: " . mysqli_error($conn) . "<br>";
}

if (mysqli_query($conn, $sql_user)) {
    echo "User table created successfully<br>";
} else {
    echo "Error creating user table: " . mysqli_error($conn) . "<br>";
}

if (mysqli_query($conn, $sql_enquiry)) {
    echo "Enquiry table created successfully<br>";
} else {
    echo "Error creating enquiry table: " . mysqli_error($conn) . "<br>";
}

if (mysqli_query($conn, $sql_membership)) {
    echo "Membership table created successfully<br>";
} else {
    echo "Error creating membership table: " . mysqli_error($conn) . "<br>";
}

if (mysqli_query($conn, $sql_ip_block)) {
    echo "IP Block table created successfully<br>";
} else {
    echo "Error creating IP Block table: " . mysqli_error($conn) . "<br>";
}

// Include the job applications setup file
include_once 'setup_job_applications.php';

echo "Database setup complete!";

mysqli_close($conn);
?>