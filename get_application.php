<?php
session_start();
if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
    header('HTTP/1.0 403 Forbidden');
    echo json_encode(["error" => "Unauthorized access"]);
    exit();
}

require_once 'db_conn.php';

if (isset($_GET['id'])) {    $id = mysqli_real_escape_string($conn, $_GET['id']);
    
    $sql = "SELECT * FROM job_applications WHERE id = '$id'";
    $result = mysqli_query($conn, $sql);
    
    if (mysqli_num_rows($result) > 0) {
        $data = mysqli_fetch_assoc($result);
        echo json_encode($data);
    } else {
        echo json_encode(["error" => "Application not found"]);
    }
} else {
    echo json_encode(["error" => "No ID provided"]);
}
?>