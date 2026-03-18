<?php
/**
 * Wishlist API
 * Handles adding, viewing, and removing books from wishlist
 */

header('Content-Type: application/json');

// CORS headers - allow same-origin requests with credentials
$origin = isset($_SERVER['HTTP_ORIGIN']) ? $_SERVER['HTTP_ORIGIN'] : 'http://localhost';
header('Access-Control-Allow-Origin: ' . $origin);
header('Access-Control-Allow-Methods: GET, POST, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
header('Access-Control-Allow-Credentials: true');

require_once __DIR__ . '/db_config.php';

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

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        handleGetWishlist($pdo);
        break;
    
    case 'POST':
        handleAddToWishlist($pdo);
        break;
    
    case 'DELETE':
        handleRemoveFromWishlist($pdo);
        break;
    
    default:
        http_response_code(405);
        echo json_encode(['error' => 'Method not allowed']);
}

/**
 * Get user's wishlist
 */
function handleGetWishlist($pdo) {
    if (!isLoggedIn()) {
        echo json_encode([
            'success' => true,
            'wishlist' => [],
            'loggedIn' => false,
            'message' => 'Not logged in - using localStorage'
        ]);
        return;
    }
    
    $userId = getCurrentUserId();
    
    try {
        $stmt = $pdo->prepare("
            SELECT * FROM wishlist
            WHERE user_id = ?
            ORDER BY added_at DESC
        ");
        $stmt->execute([$userId]);
        $wishlist = $stmt->fetchAll();
        
        echo json_encode([
            'success' => true,
            'wishlist' => $wishlist,
            'loggedIn' => true,
            'count' => count($wishlist)
        ]);
        
    } catch (PDOException $e) {
        error_log("Get wishlist error: " . $e->getMessage());
        http_response_code(500);
        echo json_encode(['error' => 'Failed to retrieve wishlist']);
    }
}

/**
 * Add a book to wishlist
 */
function handleAddToWishlist($pdo) {
    if (!isLoggedIn()) {
        echo json_encode([
            'success' => false,
            'loggedIn' => false,
            'message' => 'Not logged in - save to localStorage instead'
        ]);
        return;
    }
    
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!$input || empty($input['book_id'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Book ID is required']);
        return;
    }
    
    $userId = getCurrentUserId();
    
    try {
        // Check if already in wishlist
        $stmt = $pdo->prepare("SELECT id FROM wishlist WHERE user_id = ? AND book_id = ?");
        $stmt->execute([$userId, $input['book_id']]);
        
        if ($stmt->fetch()) {
            echo json_encode([
                'success' => true,
                'message' => 'Book already in wishlist'
            ]);
            return;
        }
        
        // Add to wishlist
        $stmt = $pdo->prepare("
            INSERT INTO wishlist (user_id, book_id, book_title, book_author, book_thumbnail, book_rating)
            VALUES (?, ?, ?, ?, ?, ?)
        ");
        
        $stmt->execute([
            $userId,
            $input['book_id'],
            $input['book_title'] ?? 'Unknown Title',
            $input['book_author'] ?? null,
            $input['book_thumbnail'] ?? null,
            $input['book_rating'] ?? null
        ]);
        
        echo json_encode([
            'success' => true,
            'message' => 'Book added to wishlist'
        ]);
        
    } catch (PDOException $e) {
        error_log("Add to wishlist error: " . $e->getMessage());
        http_response_code(500);
        echo json_encode(['error' => 'Failed to add to wishlist']);
    }
}

/**
 * Remove a book from wishlist (or clear all)
 */
function handleRemoveFromWishlist($pdo) {
    if (!isLoggedIn()) {
        http_response_code(401);
        echo json_encode(['error' => 'Not logged in']);
        return;
    }
    
    $userId = getCurrentUserId();
    $action = $_GET['action'] ?? null;
    $bookId = $_GET['book_id'] ?? null;
    
    try {
        if ($action === 'clear') {
            // Clear all wishlist items for user
            $stmt = $pdo->prepare("DELETE FROM wishlist WHERE user_id = ?");
            $stmt->execute([$userId]);
            
            echo json_encode([
                'success' => true,
                'message' => 'Wishlist cleared'
            ]);
        } else if ($bookId) {
            // Remove specific book
            $stmt = $pdo->prepare("DELETE FROM wishlist WHERE user_id = ? AND book_id = ?");
            $stmt->execute([$userId, $bookId]);
            
            echo json_encode([
                'success' => true,
                'message' => 'Book removed from wishlist'
            ]);
        } else {
            http_response_code(400);
            echo json_encode(['error' => 'Book ID or action=clear is required']);
        }
        
    } catch (PDOException $e) {
        error_log("Remove from wishlist error: " . $e->getMessage());
        http_response_code(500);
        echo json_encode(['error' => 'Failed to remove from wishlist']);
    }
}
