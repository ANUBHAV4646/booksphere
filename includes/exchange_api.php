<?php
/**
 * Book Exchange API
 * Handles listing, viewing, and requesting book exchanges
 */

header('Content-Type: application/json');

// CORS headers - allow same-origin requests with credentials
$origin = isset($_SERVER['HTTP_ORIGIN']) ? $_SERVER['HTTP_ORIGIN'] : 'http://localhost';
header('Access-Control-Allow-Origin: ' . $origin);
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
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
$action = $_GET['action'] ?? '';

switch ($method) {
    case 'GET':
        if ($action === 'my') {
            handleGetMyListings($pdo);
        } else {
            handleGetListings($pdo);
        }
        break;
    
    case 'POST':
        handleCreateListing($pdo);
        break;
    
    case 'PUT':
        handleUpdateListing($pdo);
        break;
    
    case 'DELETE':
        handleDeleteListing($pdo);
        break;
    
    default:
        http_response_code(405);
        echo json_encode(['error' => 'Method not allowed']);
}

/**
 * Get all available exchange listings
 */
function handleGetListings($pdo) {
    $status = $_GET['status'] ?? 'available';
    $limit = isset($_GET['limit']) ? min((int)$_GET['limit'], 100) : 50;
    
    try {
        $stmt = $pdo->prepare("
            SELECT e.*, u.username, u.full_name as user_name
            FROM book_exchanges e
            JOIN users u ON e.user_id = u.id
            WHERE e.status = ?
            ORDER BY e.created_at DESC
            LIMIT ?
        ");
        $stmt->execute([$status, $limit]);
        $listings = $stmt->fetchAll();
        
        echo json_encode([
            'success' => true,
            'listings' => $listings,
            'count' => count($listings)
        ]);
        
    } catch (PDOException $e) {
        error_log("Get listings error: " . $e->getMessage());
        http_response_code(500);
        echo json_encode(['error' => 'Failed to retrieve listings']);
    }
}

/**
 * Get current user's listings
 */
function handleGetMyListings($pdo) {
    if (!isLoggedIn()) {
        echo json_encode([
            'success' => true,
            'listings' => [],
            'loggedIn' => false
        ]);
        return;
    }
    
    $userId = getCurrentUserId();
    
    try {
        $stmt = $pdo->prepare("
            SELECT * FROM book_exchanges
            WHERE user_id = ?
            ORDER BY created_at DESC
        ");
        $stmt->execute([$userId]);
        $listings = $stmt->fetchAll();
        
        echo json_encode([
            'success' => true,
            'listings' => $listings,
            'loggedIn' => true
        ]);
        
    } catch (PDOException $e) {
        error_log("Get my listings error: " . $e->getMessage());
        http_response_code(500);
        echo json_encode(['error' => 'Failed to retrieve your listings']);
    }
}

/**
 * Create a new book exchange listing
 */
function handleCreateListing($pdo) {
    if (!isLoggedIn()) {
        http_response_code(401);
        echo json_encode(['error' => 'Please log in to list a book']);
        return;
    }
    
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!$input || empty($input['book_title'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Book title is required']);
        return;
    }
    
    $userId = getCurrentUserId();
    
    try {
        $stmt = $pdo->prepare("
            INSERT INTO book_exchanges (
                user_id, book_title, book_author, book_condition, 
                description, exchange_type, location, book_image
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ");
        
        $stmt->execute([
            $userId,
            $input['book_title'],
            $input['book_author'] ?? null,
            $input['book_condition'] ?? 'good',
            $input['description'] ?? null,
            $input['exchange_type'] ?? 'exchange',
            $input['location'] ?? null,
            $input['book_image'] ?? null
        ]);
        
        $listingId = $pdo->lastInsertId();
        
        echo json_encode([
            'success' => true,
            'message' => 'Book listed successfully',
            'listingId' => $listingId
        ]);
        
    } catch (PDOException $e) {
        error_log("Create listing error: " . $e->getMessage());
        http_response_code(500);
        echo json_encode(['error' => 'Failed to create listing']);
    }
}

/**
 * Update a listing status
 */
function handleUpdateListing($pdo) {
    if (!isLoggedIn()) {
        http_response_code(401);
        echo json_encode(['error' => 'Not logged in']);
        return;
    }
    
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!$input || !isset($input['id'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Listing ID is required']);
        return;
    }
    
    $userId = getCurrentUserId();
    
    try {
        // Verify ownership
        $stmt = $pdo->prepare("SELECT user_id FROM book_exchanges WHERE id = ?");
        $stmt->execute([$input['id']]);
        $listing = $stmt->fetch();
        
        if (!$listing || $listing['user_id'] != $userId) {
            http_response_code(403);
            echo json_encode(['error' => 'Not authorized']);
            return;
        }
        
        // Update status
        $stmt = $pdo->prepare("UPDATE book_exchanges SET status = ? WHERE id = ?");
        $stmt->execute([$input['status'] ?? 'available', $input['id']]);
        
        echo json_encode([
            'success' => true,
            'message' => 'Listing updated'
        ]);
        
    } catch (PDOException $e) {
        error_log("Update listing error: " . $e->getMessage());
        http_response_code(500);
        echo json_encode(['error' => 'Failed to update listing']);
    }
}

/**
 * Delete a listing
 */
function handleDeleteListing($pdo) {
    if (!isLoggedIn()) {
        http_response_code(401);
        echo json_encode(['error' => 'Not logged in']);
        return;
    }
    
    $listingId = $_GET['id'] ?? null;
    
    if (!$listingId) {
        http_response_code(400);
        echo json_encode(['error' => 'Listing ID is required']);
        return;
    }
    
    $userId = getCurrentUserId();
    
    try {
        // Delete only if user owns it
        $stmt = $pdo->prepare("DELETE FROM book_exchanges WHERE id = ? AND user_id = ?");
        $stmt->execute([$listingId, $userId]);
        
        if ($stmt->rowCount() > 0) {
            echo json_encode([
                'success' => true,
                'message' => 'Listing deleted'
            ]);
        } else {
            http_response_code(404);
            echo json_encode(['error' => 'Listing not found or not authorized']);
        }
        
    } catch (PDOException $e) {
        error_log("Delete listing error: " . $e->getMessage());
        http_response_code(500);
        echo json_encode(['error' => 'Failed to delete listing']);
    }
}
