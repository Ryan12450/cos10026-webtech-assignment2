<?php
/**
 * Anti-spam protection functions for the website
 * Tracks and blocks IPs that attempt to spam the enquiry form
 */

// Constants for spam protection
define('MAX_ATTEMPTS', 5); // Maximum number of attempts allowed
define('BLOCK_DURATION', 30 * 60); // Block duration in seconds (30 minutes)
define('ATTEMPT_WINDOW', 10 * 60); // Time window to count attempts (10 minutes)

/**
 * Check if an IP address is currently blocked
 * @return bool True if IP is blocked, false otherwise
 */
function is_ip_blocked() {
    global $conn;
    
    // Check if database connection is valid
    if (!isset($conn) || !$conn || $conn->connect_error) {
        return false;
    }
    
    try {
        $ip_address = get_client_ip();
        $current_time = date('Y-m-d H:i:s');
        
        // First check if the ip_block table exists
        $table_check = $conn->query("SHOW TABLES LIKE 'ip_block'");
        if ($table_check === false || $table_check->num_rows === 0) {
            // Table doesn't exist, create it
            $create_table = "CREATE TABLE IF NOT EXISTS ip_block (
                id INT AUTO_INCREMENT PRIMARY KEY,
                ip_address VARCHAR(45) NOT NULL,
                attempt_count INT NOT NULL DEFAULT 0,
                is_blocked TINYINT(1) NOT NULL DEFAULT 0,
                last_attempt DATETIME DEFAULT NULL,
                blocked_until DATETIME DEFAULT NULL,
                UNIQUE KEY unique_ip (ip_address)
            )";
            
            if ($conn->query($create_table) === FALSE) {
                return false;
            }
        }
        
        // Use a direct query instead of prepared statement if there are issues
        $escaped_ip = $conn->real_escape_string($ip_address);
        $result = $conn->query("SELECT is_blocked, blocked_until FROM ip_block WHERE ip_address = '$escaped_ip' LIMIT 1");
        
        if ($result === false) {
            return false;
        }
        
        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $is_blocked = $row['is_blocked'];
            $blocked_until = $row['blocked_until'];
            
            if ($is_blocked && $blocked_until > $current_time) {
                $remaining_time = strtotime($blocked_until) - strtotime($current_time);
                $minutes = ceil($remaining_time / 60);
                return $minutes;
            } else if ($is_blocked) {
                unblock_ip($ip_address);
                return false;
            }
        }
        
        return false;
    } catch (Exception $e) {
        // Handle any exceptions
        return false;
    }
}

/**
 * Unblock an IP address
 * @param string $ip_address The IP address to unblock
 */
function unblock_ip($ip_address) {
    global $conn;
    
    if (!isset($conn) || !$conn || $conn->connect_error) {
        return;
    }
    
    try {
        $escaped_ip = $conn->real_escape_string($ip_address);
        $conn->query("UPDATE ip_block SET is_blocked = 0, attempt_count = 0, blocked_until = NULL WHERE ip_address = '$escaped_ip'");
    } catch (Exception $e) {
        // Handle exception
    }
}

/**
 * Record an attempt from the current IP
 * @return bool True if the IP should be blocked, false otherwise
 */
function record_attempt() {
    global $conn;
    
    if (!isset($conn) || !$conn || $conn->connect_error) {
        return false;
    }
    
    try {
        $ip_address = get_client_ip();
        $current_time = date('Y-m-d H:i:s');
        $cutoff_time = date('Y-m-d H:i:s', strtotime("-" . ATTEMPT_WINDOW . " seconds"));
        
        $escaped_ip = $conn->real_escape_string($ip_address);
        $result = $conn->query("SELECT id, attempt_count, last_attempt FROM ip_block WHERE ip_address = '$escaped_ip' LIMIT 1");
        
        if ($result === false) {
            return false;
        }
        
        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $id = $row['id'];
            $attempt_count = $row['attempt_count'];
            $last_attempt = $row['last_attempt'];
            
            if ($last_attempt < $cutoff_time) {
                $attempt_count = 0;
            }
            
            $attempt_count++;
            
            $escaped_time = $conn->real_escape_string($current_time);
            $update_result = $conn->query("UPDATE ip_block SET attempt_count = $attempt_count, last_attempt = '$escaped_time' WHERE id = $id");
            
            if ($update_result === false) {
                return false;
            }
            
            if ($attempt_count >= MAX_ATTEMPTS) {
                block_ip($ip_address);
                return true;
            }
        } else {
            $escaped_time = $conn->real_escape_string($current_time);
            $insert_result = $conn->query("INSERT INTO ip_block (ip_address, attempt_count, last_attempt) VALUES ('$escaped_ip', 1, '$escaped_time')");
            
            if ($insert_result === false) {
                return false;
            }
        }
        
        return false;
    } catch (Exception $e) {
        return false;
    }
}

/**
 * Block an IP address
 * @param string $ip_address The IP address to block
 */
function block_ip($ip_address) {
    global $conn;
    
    if (!isset($conn) || !$conn || $conn->connect_error) {
        return;
    }
    
    try {
        $blocked_until = date('Y-m-d H:i:s', strtotime("+" . BLOCK_DURATION . " seconds"));
        
        $escaped_ip = $conn->real_escape_string($ip_address);
        $escaped_time = $conn->real_escape_string($blocked_until);
        
        $conn->query("UPDATE ip_block SET is_blocked = 1, blocked_until = '$escaped_time' WHERE ip_address = '$escaped_ip'");
    } catch (Exception $e) {
        // Handle exception
    }
}

/**
 * Get the client's IP address
 * @return string The client's IP address
 */
function get_client_ip() {
    // Check for shared internet/ISP IP
    if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
        return $_SERVER['HTTP_CLIENT_IP'];
    }
    
    // Check for IPs passing through proxies
    if (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        // Can include multiple IPs separated by comma, use the first one
        $ip_list = explode(',', $_SERVER['HTTP_X_FORWARDED_FOR']);
        return trim($ip_list[0]);
    }
    
    return $_SERVER['REMOTE_ADDR'];
}
?> 