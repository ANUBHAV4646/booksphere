<?php
/**
 * Database Configuration for BookSphere
 * 
 * IMPORTANT: For production, use environment variables instead of hardcoded values
 * Update these settings based on your hosting provider
 */

// Start session first (before any output)
if (session_status() === PHP_SESSION_NONE) {
    // Configure session for AJAX requests with credentials
    session_set_cookie_params([
        'lifetime' => 0,  // Session cookie (expires when browser closes)
        'path' => '/',
        'domain' => '',   // Empty means current domain
        'secure' => false,  // Set to true if using HTTPS
        'httponly' => true, // Prevent JavaScript access for security
        'samesite' => 'Lax'  // Allow cross-origin same-site requests
    ]);
    session_start();
}

// Database credentials
define('DB_HOST', 'localhost');      // Usually 'localhost' or your hosting's MySQL host
define('DB_NAME', 'booksphere');     // Database name
define('DB_USER', 'root');           // Default XAMPP user (change for production!)
define('DB_PASS', '');               // Default XAMPP password is empty (change for production!)
define('DB_CHARSET', 'utf8mb4');

// Create database connection
function getDBConnection() {
    static $pdo = null;
    
    if ($pdo === null) {
        try {
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ];
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            // Log error in production, don't expose details
            error_log("Database connection failed: " . $e->getMessage());
            return null;
        }
    }
    
    return $pdo;
}

// Test connection
function testDBConnection() {
    $pdo = getDBConnection();
    return $pdo !== null;
}

// Session helper functions
function isLoggedIn() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

function getCurrentUserId() {
    return $_SESSION['user_id'] ?? null;
}

function getCurrentUser() {
    if (!isLoggedIn()) return null;
    
    $pdo = getDBConnection();
    if (!$pdo) return null;
    
    $stmt = $pdo->prepare("SELECT id, username, email, full_name, avatar_url FROM users WHERE id = ?");
    $stmt->execute([getCurrentUserId()]);
    return $stmt->fetch();
}
