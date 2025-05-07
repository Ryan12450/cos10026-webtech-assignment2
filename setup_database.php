<?php
require_once 'db_conn.php';

$sql_admin = "CREATE TABLE IF NOT EXISTS admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) COLLATE utf8_general_ci NOT NULL UNIQUE,
    password VARCHAR(255) COLLATE utf8_general_ci NOT NULL,
    last_login TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci";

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

$sql_joinus = "CREATE TABLE IF NOT EXISTS joinus (
    id INT AUTO_INCREMENT PRIMARY KEY,
    firstName VARCHAR(25) NOT NULL,
    lastName VARCHAR(25) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(10) NOT NULL,
    streetAddress VARCHAR(40) NOT NULL,
    city VARCHAR(20) NOT NULL,
    state VARCHAR(20) NOT NULL,
    postcode VARCHAR(5) NOT NULL,
    cv_filename VARCHAR(255),
    photo_filename VARCHAR(255),
    application_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

$sql_membership = "CREATE TABLE IF NOT EXISTS membership (
    id INT AUTO_INCREMENT PRIMARY KEY,
    loginId VARCHAR(10) COLLATE utf8_general_ci NOT NULL UNIQUE,
    password VARCHAR(25) COLLATE utf8_general_ci NOT NULL,
    firstName VARCHAR(25) NOT NULL,
    lastName VARCHAR(25) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    phone VARCHAR(10),
    credit_balance DECIMAL(10,2) DEFAULT 0.00,
    registration_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if (mysqli_query($conn, $sql_admin)) {
    echo "Admin table created successfully<br>";
    
    $check_admin = "SELECT * FROM admin WHERE username='admin' COLLATE utf8_general_ci";
    $result = mysqli_query($conn, $check_admin);
    
    if (mysqli_num_rows($result) == 0) {
        $insert_admin = "INSERT INTO admin (username, password) VALUES ('admin', 'admin')";
        if (mysqli_query($conn, $insert_admin)) {
            echo "Admin user created successfully<br>";
        } else {
            echo "Error creating admin user: " . mysqli_error($conn) . "<br>";
        }
    }
} else {
    echo "Error creating admin table: " . mysqli_error($conn) . "<br>";
}

if (mysqli_query($conn, $sql_enquiry)) {
    echo "Enquiry table created successfully<br>";
} else {
    echo "Error creating enquiry table: " . mysqli_error($conn) . "<br>";
}

if (mysqli_query($conn, $sql_joinus)) {
    echo "Join Us table created successfully<br>";
} else {
    echo "Error creating join us table: " . mysqli_error($conn) . "<br>";
}

if (mysqli_query($conn, $sql_membership)) {
    echo "Membership table created successfully<br>";
} else {
    echo "Error creating membership table: " . mysqli_error($conn) . "<br>";
}

echo "Database setup complete!";

mysqli_close($conn);
?>