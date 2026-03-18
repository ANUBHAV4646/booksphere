<?php
/**
 * Search History API
 * Handles saving and retrieving search history for logged-in users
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
        // Get search history for logged-in user
        handleGetHistory($pdo);
        break;
    
    case 'POST':
        // Save new search to history
        handleSaveSearch($pdo);
        break;
    
    case 'DELETE':
        // Clear search history
        handleClearHistory($pdo);
        break;
    
    default:
        http_response_code(405);
        echo json_encode(['error' => 'Method not allowed']);
}

/**
 * Get user's search history
 */
function handleGetHistory($pdo) {
    if (!isLoggedIn()) {
        echo json_encode([
            'success' => true,
            'history' => [],
            'loggedIn' => false,
            'message' => 'Not logged in - using localStorage'
        ]);
        return;
    }
    
    $userId = getCurrentUserId();
    $limit = isset($_GET['limit']) ? min((int)$_GET['limit'], 100) : 50;
    
    try {
        $stmt = $pdo->prepare("
            SELECT query, categories, authors, searched_at 
            FROM search_history 
            WHERE user_id = ? 
            ORDER BY searched_at DESC 
            LIMIT ?
        ");
        $stmt->execute([$userId, $limit]);
        $history = $stmt->fetchAll();
        
        // Decode JSON fields
        foreach ($history as &$item) {
            $item['categories'] = json_decode($item['categories'], true) ?? [];
            $item['authors'] = json_decode($item['authors'], true) ?? [];
        }
        
        // Reverse to get chronological order (oldest first)
        $history = array_reverse($history);
        
        echo json_encode([
            'success' => true,
            'history' => $history,
            'loggedIn' => true,
            'count' => count($history)
        ]);
        
    } catch (PDOException $e) {
        error_log("Get history error: " . $e->getMessage());
        http_response_code(500);
        echo json_encode(['error' => 'Failed to retrieve history']);
    }
}

/**
 * Save a search to history
 */
function handleSaveSearch($pdo) {
    if (!isLoggedIn()) {
        echo json_encode([
            'success' => false,
            'loggedIn' => false,
            'message' => 'Not logged in - save to localStorage instead'
        ]);
        return;
    }
    
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!$input || !isset($input['query'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Missing search query']);
        return;
    }
    
    $userId = getCurrentUserId();
    $query = trim($input['query']);
    $categories = isset($input['categories']) ? json_encode($input['categories']) : '[]';
    $authors = isset($input['authors']) ? json_encode($input['authors']) : '[]';
    
    if (empty($query)) {
        http_response_code(400);
        echo json_encode(['error' => 'Query cannot be empty']);
        return;
    }
    
    try {
        // Check if same query was searched recently (within last minute)
        $stmt = $pdo->prepare("
            SELECT id FROM search_history 
            WHERE user_id = ? AND query = ? AND searched_at > DATE_SUB(NOW(), INTERVAL 1 MINUTE)
        ");
        $stmt->execute([$userId, $query]);
        
        if ($stmt->fetch()) {
            echo json_encode([
                'success' => true,
                'message' => 'Duplicate search skipped'
            ]);
            return;
        }
        
        // Insert new search
        $stmt = $pdo->prepare("
            INSERT INTO search_history (user_id, query, categories, authors) 
            VALUES (?, ?, ?, ?)
        ");
        $stmt->execute([$userId, $query, $categories, $authors]);
        
        // Keep only last 100 searches per user
        $stmt = $pdo->prepare("
            DELETE FROM search_history 
            WHERE user_id = ? 
            AND id NOT IN (
                SELECT id FROM (
                    SELECT id FROM search_history 
                    WHERE user_id = ? 
                    ORDER BY searched_at DESC 
                    LIMIT 100
                ) as recent
            )
        ");
        $stmt->execute([$userId, $userId]);
        
        echo json_encode([
            'success' => true,
            'message' => 'Search saved'
        ]);
        
    } catch (PDOException $e) {
        error_log("Save search error: " . $e->getMessage());
        http_response_code(500);
        echo json_encode(['error' => 'Failed to save search']);
    }
}

/**
 * Clear user's search history
 */
function handleClearHistory($pdo) {
    if (!isLoggedIn()) {
        http_response_code(401);
        echo json_encode(['error' => 'Not logged in']);
        return;
    }
    
    $userId = getCurrentUserId();
    
    try {
        $stmt = $pdo->prepare("DELETE FROM search_history WHERE user_id = ?");
        $stmt->execute([$userId]);
        
        echo json_encode([
            'success' => true,
            'message' => 'History cleared'
        ]);
        
    } catch (PDOException $e) {
        error_log("Clear history error: " . $e->getMessage());
        http_response_code(500);
        echo json_encode(['error' => 'Failed to clear history']);
    }
}
