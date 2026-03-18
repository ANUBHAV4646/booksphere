<?php
/**
 * Authentication API
 * Handles user login, signup, and session management
 */

// Start session FIRST before any headers are sent
require_once __DIR__ . '/db_config.php';

header('Content-Type: application/json');

// CORS headers - allow same-origin requests with credentials
$origin = isset($_SERVER['HTTP_ORIGIN']) ? $_SERVER['HTTP_ORIGIN'] : 'http://localhost';
header('Access-Control-Allow-Origin: ' . $origin);
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
header('Access-Control-Allow-Credentials: true');

// Handle preflight requests
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

$pdo = getDBConnection();

if (!$pdo) {
    http_response_code(500);
    echo json_encode(['error' => 'Database connection failed']);
    exit();
}

// Get the action from query parameter or POST body
$action = $_GET['action'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    $action = $action ?: ($input['action'] ?? '');
}

switch ($action) {
    case 'login':
        handleLogin($pdo, $input ?? []);
        break;
    
    case 'signup':
        handleSignup($pdo, $input ?? []);
        break;
    
    case 'logout':
        handleLogout();
        break;
    
    case 'check':
        handleCheckAuth();
        break;
    
    case 'user':
        handleGetUser();
        break;
    
    default:
        http_response_code(400);
        echo json_encode(['error' => 'Invalid action']);
}

/**
 * Handle user login
 */
function handleLogin($pdo, $input) {
    $email = trim($input['email'] ?? '');
    $password = $input['password'] ?? '';
    
    if (empty($email) || empty($password)) {
        http_response_code(400);
        echo json_encode(['error' => 'Email and password are required']);
        return;
    }
    
    try {
        $stmt = $pdo->prepare("SELECT id, username, email, password, full_name FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        
        if (!$user || !password_verify($password, $user['password'])) {
            http_response_code(401);
            echo json_encode(['error' => 'Invalid email or password']);
            return;
        }
        
        // Set PHP session - CRITICAL: Must happen before any headers
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['full_name'] = $user['full_name'];
        
        // Store session in database for tracking
        $sessionToken = bin2hex(random_bytes(32));
        $expiresAt = date('Y-m-d H:i:s', strtotime('+7 days'));
        
        // Delete old sessions for this user (optional: keep last 5)
        $pdo->prepare("DELETE FROM user_sessions WHERE user_id = ? AND expires_at < NOW()")->execute([$user['id']]);
        
        // Insert new session
        $stmt = $pdo->prepare("INSERT INTO user_sessions (user_id, session_token, expires_at) VALUES (?, ?, ?)");
        $stmt->execute([$user['id'], $sessionToken, $expiresAt]);
        
        echo json_encode([
            'success' => true,
            'loggedIn' => true,
            'user' => [
                'id' => $user['id'],
                'username' => $user['username'],
                'email' => $user['email'],
                'full_name' => $user['full_name']
            ],
            'sessionToken' => $sessionToken,
            'sessionId' => session_id()
        ]);
        
    } catch (PDOException $e) {
        error_log("Login error: " . $e->getMessage());
        http_response_code(500);
        echo json_encode(['error' => 'Login failed: ' . $e->getMessage()]);
    }
}

/**
 * Handle user signup
 */
function handleSignup($pdo, $input) {
    $username = trim($input['username'] ?? '');
    $email = trim($input['email'] ?? '');
    $password = $input['password'] ?? '';
    $fullName = trim($input['fullName'] ?? '');
    
    // Validation
    if (empty($username) || empty($email) || empty($password)) {
        http_response_code(400);
        echo json_encode(['error' => 'Username, email, and password are required']);
        return;
    }
    
    if (strlen($password) < 6) {
        http_response_code(400);
        echo json_encode(['error' => 'Password must be at least 6 characters']);
        return;
    }
    
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid email format']);
        return;
    }
    
    try {
        // Check if email or username already exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ? OR username = ?");
        $stmt->execute([$email, $username]);
        
        if ($stmt->fetch()) {
            http_response_code(409);
            echo json_encode(['error' => 'Email or username already exists']);
            return;
        }
        
        // Hash password and insert user
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        
        $stmt = $pdo->prepare("
            INSERT INTO users (username, email, password, full_name) 
            VALUES (?, ?, ?, ?)
        ");
        $stmt->execute([$username, $email, $hashedPassword, $fullName]);
        
        $userId = $pdo->lastInsertId();
        
        // Auto login after signup - set PHP session
        $_SESSION['user_id'] = $userId;
        $_SESSION['username'] = $username;
        $_SESSION['email'] = $email;
        $_SESSION['full_name'] = $fullName;
        
        // Store session in database for tracking
        $sessionToken = bin2hex(random_bytes(32));
        $expiresAt = date('Y-m-d H:i:s', strtotime('+7 days'));
        
        $stmt = $pdo->prepare("INSERT INTO user_sessions (user_id, session_token, expires_at) VALUES (?, ?, ?)");
        $stmt->execute([$userId, $sessionToken, $expiresAt]);
        
        echo json_encode([
            'success' => true,
            'user' => [
                'id' => $userId,
                'username' => $username,
                'email' => $email,
                'fullName' => $fullName
            ],
            'sessionToken' => $sessionToken
        ]);
        
    } catch (PDOException $e) {
        error_log("Signup error: " . $e->getMessage());
        http_response_code(500);
        echo json_encode(['error' => 'Signup failed']);
    }
}

/**
 * Handle logout
 */
function handleLogout() {
    // Delete session from database if user is logged in
    if (isLoggedIn()) {
        $pdo = getDBConnection();
        if ($pdo) {
            $pdo->prepare("DELETE FROM user_sessions WHERE user_id = ?")->execute([getCurrentUserId()]);
        }
    }
    session_destroy();
    echo json_encode(['success' => true, 'message' => 'Logged out']);
}

/**
 * Check if user is authenticated
 */
function handleCheckAuth() {
    if (isLoggedIn()) {
        $user = getCurrentUser();
        echo json_encode([
            'success' => true,
            'loggedIn' => true,
            'userId' => getCurrentUserId(),
            'user' => $user
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'loggedIn' => false
        ]);
    }
}

/**
 * Get current user info
 */
function handleGetUser() {
    $user = getCurrentUser();
    
    if ($user) {
        echo json_encode([
            'success' => true,
            'user' => $user
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'loggedIn' => false
        ]);
    }
}
