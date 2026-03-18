<?php
/**
 * Book Reviews API
 * Handles creating, viewing, and managing book reviews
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

switch ($method) {
    case 'GET':
        handleGetReviews($pdo);
        break;
    
    case 'POST':
        handleCreateReview($pdo);
        break;
    
    case 'PUT':
        handleUpdateReview($pdo);
        break;
    
    case 'DELETE':
        handleDeleteReview($pdo);
        break;
    
    default:
        http_response_code(405);
        echo json_encode(['error' => 'Method not allowed']);
}

/**
 * Get reviews for a book or by a user
 */
function handleGetReviews($pdo) {
    $bookId = $_GET['book_id'] ?? null;
    $userId = $_GET['user_id'] ?? null;
    $action = $_GET['action'] ?? null;
    
    try {
        if ($action === 'my' && isLoggedIn()) {
            // Get current user's reviews
            $stmt = $pdo->prepare("
                SELECT r.*, u.username, u.full_name 
                FROM book_reviews r
                JOIN users u ON r.user_id = u.id
                WHERE r.user_id = ?
                ORDER BY r.created_at DESC
            ");
            $stmt->execute([getCurrentUserId()]);
        } elseif ($bookId) {
            // Get all reviews for a specific book
            $stmt = $pdo->prepare("
                SELECT r.*, u.username, u.full_name, u.avatar_url
                FROM book_reviews r
                JOIN users u ON r.user_id = u.id
                WHERE r.book_id = ?
                ORDER BY r.created_at DESC
            ");
            $stmt->execute([$bookId]);
        } else {
            // Get recent reviews
            $limit = isset($_GET['limit']) ? min((int)$_GET['limit'], 50) : 20;
            $stmt = $pdo->prepare("
                SELECT r.*, u.username, u.full_name
                FROM book_reviews r
                JOIN users u ON r.user_id = u.id
                ORDER BY r.created_at DESC
                LIMIT ?
            ");
            $stmt->execute([$limit]);
        }
        
        $reviews = $stmt->fetchAll();
        
        // Calculate average rating if book_id provided
        $avgRating = null;
        if ($bookId) {
            $avgStmt = $pdo->prepare("SELECT AVG(rating) as avg_rating, COUNT(*) as count FROM book_reviews WHERE book_id = ?");
            $avgStmt->execute([$bookId]);
            $avgData = $avgStmt->fetch();
            $avgRating = $avgData['avg_rating'] ? round($avgData['avg_rating'], 1) : null;
        }
        
        echo json_encode([
            'success' => true,
            'reviews' => $reviews,
            'count' => count($reviews),
            'averageRating' => $avgRating
        ]);
        
    } catch (PDOException $e) {
        error_log("Get reviews error: " . $e->getMessage());
        http_response_code(500);
        echo json_encode(['error' => 'Failed to retrieve reviews']);
    }
}

/**
 * Create a new review
 */
function handleCreateReview($pdo) {
    if (!isLoggedIn()) {
        error_log("Review submission failed: User not logged in. Session data: " . json_encode($_SESSION));
        http_response_code(401);
        echo json_encode(['error' => 'Please log in to write a review', 'debug' => 'Not logged in']);
        return;
    }
    
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!$input || empty($input['book_id']) || !isset($input['rating'])) {
        error_log("Review submission failed: Missing required fields. Input: " . json_encode($input));
        http_response_code(400);
        echo json_encode(['error' => 'Book ID and rating are required', 'debug' => 'Missing fields']);
        return;
    }
    
    $rating = floatval($input['rating']);
    if ($rating < 1 || $rating > 5) {
        error_log("Review submission failed: Invalid rating: " . $rating);
        http_response_code(400);
        echo json_encode(['error' => 'Rating must be between 1 and 5', 'debug' => 'Invalid rating']);
        return;
    }
    
    $userId = getCurrentUserId();
    error_log("Review submission: User ID = " . $userId . ", Book ID = " . $input['book_id']);
    
    try {
        // Check if user already reviewed this book
        $checkStmt = $pdo->prepare("SELECT id FROM book_reviews WHERE user_id = ? AND book_id = ?");
        $checkStmt->execute([$userId, $input['book_id']]);
        
        if ($checkStmt->fetch()) {
            error_log("Review submission failed: User already reviewed this book");
            http_response_code(409);
            echo json_encode(['error' => 'You have already reviewed this book. Edit your existing review instead.']);
            return;
        }
        
        $stmt = $pdo->prepare("
            INSERT INTO book_reviews (user_id, book_id, rating, review_text)
            VALUES (?, ?, ?, ?)
        ");
        
        $stmt->execute([
            $userId,
            $input['book_id'],
            $rating,
            $input['review_text'] ?? null
        ]);
        
        $reviewId = $pdo->lastInsertId();
        
        error_log("Review submitted successfully. Review ID: " . $reviewId);
        
        echo json_encode([
            'success' => true,
            'message' => 'Review submitted successfully',
            'reviewId' => $reviewId
        ]);
        
    } catch (PDOException $e) {
        error_log("Create review error: " . $e->getMessage() . " | Code: " . $e->getCode());
        http_response_code(500);
        echo json_encode(['error' => 'Failed to submit review', 'debug' => $e->getMessage()]);
    }
}

/**
 * Update an existing review
 */
function handleUpdateReview($pdo) {
    if (!isLoggedIn()) {
        http_response_code(401);
        echo json_encode(['error' => 'Not logged in']);
        return;
    }
    
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!$input || !isset($input['review_id'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Review ID is required']);
        return;
    }
    
    $userId = getCurrentUserId();
    
    try {
        // Verify ownership
        $checkStmt = $pdo->prepare("SELECT id FROM book_reviews WHERE id = ? AND user_id = ?");
        $checkStmt->execute([$input['review_id'], $userId]);
        
        if (!$checkStmt->fetch()) {
            http_response_code(403);
            echo json_encode(['error' => 'You can only edit your own reviews']);
            return;
        }
        
        $updates = [];
        $params = [];
        
        if (isset($input['rating'])) {
            $rating = floatval($input['rating']);
            if ($rating >= 1 && $rating <= 5) {
                $updates[] = "rating = ?";
                $params[] = $rating;
            }
        }
        
        if (isset($input['review_text'])) {
            $updates[] = "review_text = ?";
            $params[] = $input['review_text'];
        }
        
        if (empty($updates)) {
            http_response_code(400);
            echo json_encode(['error' => 'No valid fields to update']);
            return;
        }
        
        $params[] = $input['review_id'];
        $stmt = $pdo->prepare("UPDATE book_reviews SET " . implode(", ", $updates) . " WHERE id = ?");
        $stmt->execute($params);
        
        echo json_encode([
            'success' => true,
            'message' => 'Review updated successfully'
        ]);
        
    } catch (PDOException $e) {
        error_log("Update review error: " . $e->getMessage());
        http_response_code(500);
        echo json_encode(['error' => 'Failed to update review']);
    }
}

/**
 * Delete a review
 */
function handleDeleteReview($pdo) {
    if (!isLoggedIn()) {
        http_response_code(401);
        echo json_encode(['error' => 'Not logged in']);
        return;
    }
    
    $reviewId = $_GET['id'] ?? null;
    
    if (!$reviewId) {
        http_response_code(400);
        echo json_encode(['error' => 'Review ID is required']);
        return;
    }
    
    $userId = getCurrentUserId();
    
    try {
        // Verify ownership and delete
        $stmt = $pdo->prepare("DELETE FROM book_reviews WHERE id = ? AND user_id = ?");
        $stmt->execute([$reviewId, $userId]);
        
        if ($stmt->rowCount() === 0) {
            http_response_code(404);
            echo json_encode(['error' => 'Review not found or not authorized']);
            return;
        }
        
        echo json_encode([
            'success' => true,
            'message' => 'Review deleted successfully'
        ]);
        
    } catch (PDOException $e) {
        error_log("Delete review error: " . $e->getMessage());
        http_response_code(500);
        echo json_encode(['error' => 'Failed to delete review']);
    }
}
