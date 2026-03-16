<?php
// Include database connection
require_once 'db_conn.php';

// Enable error reporting
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Flag to show debugging information
$debug = isset($_GET['debug']) && $_GET['debug'] == 1;

// Check if id and type are provided
if (isset($_GET['id']) && isset($_GET['type'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);
    $type = mysqli_real_escape_string($conn, $_GET['type']);
    
    // Validate type
    if ($type !== 'cv' && $type !== 'photo') {
        echo "Invalid file type requested";
        exit;
    }
    
    if ($debug) {
        echo "<h1>Debug Info</h1>";
        echo "<p>ID: $id</p>";
        echo "<p>Type: $type</p>";
    }
    
    // First, verify record exists
    $check_sql = "SELECT id FROM job_applications WHERE id = ?";
    $check_stmt = mysqli_prepare($conn, $check_sql);
    
    if (!$check_stmt) {
        if ($debug) {
            echo "<p>Error preparing check statement: " . mysqli_error($conn) . "</p>";
        } else {
            echo "Database error";
        }
        exit;
    }
    
    mysqli_stmt_bind_param($check_stmt, 'i', $id);
    mysqli_stmt_execute($check_stmt);
    mysqli_stmt_store_result($check_stmt);
    
    if (mysqli_stmt_num_rows($check_stmt) == 0) {
        echo "Record not found";
        exit;
    }
    
    mysqli_stmt_close($check_stmt);
      // Build the query based on type
    if ($type === 'cv') {
        $sql = "SELECT cv_content, cv_type, cv_file FROM job_applications WHERE id = ?";
    } else { // photo
        $sql = "SELECT photo_content, photo_type, photo_file FROM job_applications WHERE id = ?";
    }
    
    if ($debug) {
        echo "<p>SQL Query: $sql</p>";
    }
    
    // Prepare and execute the query
    $stmt = mysqli_prepare($conn, $sql);
    
    if (!$stmt) {
        if ($debug) {
            echo "<p>Error preparing statement: " . mysqli_error($conn) . "</p>";
        } else {
            echo "Database error";
        }
        exit;
    }
    
    mysqli_stmt_bind_param($stmt, 'i', $id);
    $execute_result = mysqli_stmt_execute($stmt);
    
    if (!$execute_result) {
        if ($debug) {
            echo "<p>Error executing statement: " . mysqli_stmt_error($stmt) . "</p>";
        } else {
            echo "Database error";
        }
        exit;
    }
    
    mysqli_stmt_store_result($stmt);
    
    if ($debug) {
        echo "<p>Number of rows found: " . mysqli_stmt_num_rows($stmt) . "</p>";
    }
    
    mysqli_stmt_bind_result($stmt, $content, $mime_type, $filename);
    $fetch_result = mysqli_stmt_fetch($stmt);
    
    if ($fetch_result) {
        // If there's content
        if ($content !== null) {
            $content_length = strlen($content);
            
            if ($debug) {
                echo "<p>File found: $filename</p>";
                echo "<p>MIME Type: $mime_type</p>";
                echo "<p>Content Length: $content_length bytes</p>";
                
                // Show table structure
                echo "<h2>Table Structure</h2>";
                $table_info = mysqli_query($conn, "DESCRIBE job_applications");
                echo "<table border='1'><tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th><th>Extra</th></tr>";
                while ($row = mysqli_fetch_assoc($table_info)) {
                    echo "<tr>";
                    foreach ($row as $key => $value) {
                        echo "<td>" . ($value === null ? "NULL" : htmlspecialchars($value)) . "</td>";
                    }
                    echo "</tr>";
                }
                echo "</table>";
                
                // Show a preview if it's a photo
                if ($type === 'photo' && $content_length > 0) {
                    echo "<h2>Image Preview</h2>";
                                            echo "<img src='data:$mime_type;base64," . base64_encode($content) . "' class='file-preview-image'>";
                }
                
                // Show hex dump for debugging
                echo "<h2>Content Preview (Hex)</h2>";
                echo "<pre>";
                $hex = bin2hex(substr($content, 0, 100));
                $formatted = "";
                for ($i = 0; $i < strlen($hex); $i += 2) {
                    $formatted .= substr($hex, $i, 2) . " ";
                    if (($i + 2) % 32 == 0) $formatted .= "\n";
                }
                echo $formatted;
                echo "</pre>";
            } else {
                // Set appropriate headers for file download
                header("Content-Type: $mime_type");
                header("Content-Disposition: inline; filename=\"$filename\"");
                header("Content-Length: $content_length");
                
                // Output the file content
                echo $content;
            }
        } else {
            if ($debug) {
                echo "<p>Content is NULL in database</p>";
                
                // Check if column exists
                $column_name = $type === 'cv' ? 'cv_content' : 'photo_content';
                $column_check = mysqli_query($conn, "SHOW COLUMNS FROM job_applications LIKE '$column_name'");
                if (mysqli_num_rows($column_check) > 0) {
                    $column_info = mysqli_fetch_assoc($column_check);
                    echo "<p>Column info: " . print_r($column_info, true) . "</p>";
                } else {
                    echo "<p>Column $column_name doesn't exist!</p>";
                }
            } else {
                echo "File content not available";
            }
        }
    } else {
        if ($debug) {
            echo "<p>Error fetching result: " . mysqli_stmt_error($stmt) . "</p>";
        } else {
            echo "File not found";
        }
    }
    
    mysqli_stmt_close($stmt);
} else {
    echo "Missing required parameters (id and type)";
}

// Close the database connection
mysqli_close($conn);
?> 