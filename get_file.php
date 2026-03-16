<?php
session_start();
// Check if user is admin
if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
    header('HTTP/1.0 403 Forbidden');
    exit('Unauthorized access');
}

// Include database connection
require_once 'db_conn.php';

// Enable debug mode if requested
$debug = isset($_GET['debug']) && $_GET['debug'] == '1';

// Check if id and type are provided
if (isset($_GET['id']) && isset($_GET['type'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);
    $type = mysqli_real_escape_string($conn, $_GET['type']);
    
    // Check if download option is specified
    $download = isset($_GET['download']) && $_GET['download'] == '1';
    
    // Validate type
    if ($type !== 'cv' && $type !== 'photo') {
        header('HTTP/1.0 400 Bad Request');
        exit('Invalid file type requested');
    }
    
    // Debug information
    if ($debug) {
        echo "<h1>Debug Info</h1>";
        echo "<p>Request Parameters: ID=$id, Type=$type" . ($download ? ", Download=yes" : "") . "</p>";
        echo "<p>PHP version: " . phpversion() . "</p>";
        echo "<p>MySQL version: " . mysqli_get_server_info($conn) . "</p>";
    }
    
    // First, verify record exists
    $check_sql = "SELECT id FROM job_applications WHERE id = ?";
    $check_stmt = mysqli_prepare($conn, $check_sql);
    
    if (!$check_stmt) {
        if ($debug) {
            echo "<p>Error preparing check statement: " . mysqli_error($conn) . "</p>";
            exit;
        } else {
            header('HTTP/1.0 500 Internal Server Error');
            exit("Database error");
        }
    }
    
    mysqli_stmt_bind_param($check_stmt, 'i', $id);
    mysqli_stmt_execute($check_stmt);
    mysqli_stmt_store_result($check_stmt);
    
    if (mysqli_stmt_num_rows($check_stmt) == 0) {
        if ($debug) {
            echo "<p>Record not found</p>";
            exit;
        } else {
            header('HTTP/1.0 404 Not Found');
            exit("Record not found");
        }
    }
    
    mysqli_stmt_close($check_stmt);
    
    
    
    // Build the query based on type - get file content from BLOB
    if ($type === 'cv') {
        $sql = "SELECT cv_content, cv_type, cv_file FROM job_applications WHERE id = ?";
        if ($debug) {
            echo "<p>Looking for CV file</p>";
        }
    } else { // photo
        $sql = "SELECT photo_content, photo_type, photo_file FROM job_applications WHERE id = ?";
        if ($debug) {
            echo "<p>Looking for Photo file</p>";
        }
    }
    
    if ($debug) {
        echo "<p>SQL: $sql</p>";
    }
    
    // Prepare and execute the query
    $stmt = mysqli_prepare($conn, $sql);
    
    if (!$stmt) {
        if ($debug) {
            echo "<p>Error preparing statement: " . mysqli_error($conn) . "</p>";
            exit;
        } else {
            header('HTTP/1.0 500 Internal Server Error');
            exit("Database error");
        }
    }
    
    mysqli_stmt_bind_param($stmt, 'i', $id);
    $execute_result = mysqli_stmt_execute($stmt);
    
    if (!$execute_result) {
        if ($debug) {
            echo "<p>Statement execution error: " . mysqli_stmt_error($stmt) . "</p>";
            exit;
        } else {
            header('HTTP/1.0 500 Internal Server Error');
            exit("Database error");
        }
    }
    
    if ($debug) {
        echo "<p>Statement executed successfully</p>";
    }
    
    // Bind the result variables - getting BLOB content directly
    mysqli_stmt_bind_result($stmt, $file_content, $mime_type, $filename);
    
    // Fetch the result
    if (mysqli_stmt_fetch($stmt)) {
        if ($debug) {
            echo "<p>File type: " . ($mime_type ?: "NULL") . "</p>";
            echo "<p>File name: " . ($filename ?: "NULL") . "</p>";
            echo "<p>Content size: " . (strlen($file_content) ?: "0") . " bytes</p>";
        }
        
        // Check if the file content exists
        if (!empty($file_content)) {
            if ($debug) {
                echo "<p>File content exists in database</p>";
                echo "<p>Content size: " . strlen($file_content) . " bytes</p>";
                
                // Show preview for images in debug mode
                if ($type === 'photo') {
                    echo "<p>Image preview:</p>";
                    echo "<img src='data:" . ($mime_type ?: 'image/jpeg') . ";base64," . base64_encode($file_content) . "' class='file-display-image'>";
                }
                
                                echo "<p>";                echo "<a href='get_file.php?id=$id&type=$type'>View file normally</a> | ";                echo "<a href='get_file.php?id=$id&type=$type&download=1'>Download file</a>";                echo "</p>";                exit;
            }
            
            // Serve the file directly from the database
            header("Content-Type: " . ($mime_type ?: 'application/octet-stream'));
            header("Content-Disposition: " . ($download ? "attachment; filename=\"" . ($filename ?: 'download') . "\"" : "inline; filename=\"" . ($filename ?: 'download') . "\""));
            header("Content-Length: " . strlen($file_content));
            echo $file_content;
            exit;
        } else {
            if ($debug) {
                echo "<p>File content is empty in the database</p>";
                
                // Show a row sample
                $sample_query = "SELECT * FROM job_applications WHERE id = $id";
                $sample_result = mysqli_query($conn, $sample_query);
                if ($sample_result) {
                    $sample_row = mysqli_fetch_assoc($sample_result);
                    echo "<h3>Row Data Preview</h3>";
                    echo "<table border='1'>";
                    foreach ($sample_row as $key => $value) {
                        if ($key != 'cv_content' && $key != 'photo_content') {
                            echo "<tr><th>$key</th><td>" . (is_null($value) ? "NULL" : htmlspecialchars($value)) . "</td></tr>";
                        }
                    }
                    echo "</table>";
                }
                exit;
            } else {
                header('HTTP/1.0 404 Not Found');
                exit('File content not found in database');
            }
        }
    } else {
        if ($debug) {
            echo "<p>Failed to fetch result</p>";
            exit;
        } else {
            header('HTTP/1.0 404 Not Found');
            exit('File information not found');
        }
    }
    
    mysqli_stmt_close($stmt);
} else {
    header('HTTP/1.0 400 Bad Request');
    exit('Missing required parameters');
}

// Close the database connection
mysqli_close($conn);
?>
