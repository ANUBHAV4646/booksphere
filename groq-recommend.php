<?php
/**
 * Groq AI Book Recommendation API
 * Uses Groq's free API with Llama/Mixtral models
 * Get your free API key at: https://console.groq.com/keys
 */

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

// Handle preflight requests
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Only accept POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit();
}

// Groq API Configuration
// Get your FREE API key at: https://console.groq.com/keys
// Set your API key in config.php or as environment variable GROQ_API_KEY
$groq_api_key = getenv('GROQ_API_KEY') ?: (defined('GROQ_API_KEY_CONFIG') ? GROQ_API_KEY_CONFIG : '');
if (file_exists(__DIR__ . '/config.php')) {
    include_once __DIR__ . '/config.php';
    $groq_api_key = defined('GROQ_API_KEY_CONFIG') ? GROQ_API_KEY_CONFIG : $groq_api_key;
}
define('GROQ_API_KEY', $groq_api_key);
define('GROQ_API_URL', 'https://api.groq.com/openai/v1/chat/completions');
define('GROQ_MODEL', 'llama-3.3-70b-versatile'); // Fast & free model

/**
 * Call Groq API with a prompt
 */
function callGroqAPI($prompt) {
    $data = [
        'model' => GROQ_MODEL,
        'messages' => [
            [
                'role' => 'system',
                'content' => 'You are an expert book recommendation AI. Always respond with valid JSON only, no markdown or extra text.'
            ],
            [
                'role' => 'user',
                'content' => $prompt
            ]
        ],
        'temperature' => 0.7,
        'max_tokens' => 1024,
        'response_format' => ['type' => 'json_object']
    ];
    
    $ch = curl_init();
    curl_setopt_array($ch, [
        CURLOPT_URL => GROQ_API_URL,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => json_encode($data),
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER => [
            'Content-Type: application/json',
            'Authorization: Bearer ' . GROQ_API_KEY
        ],
        CURLOPT_TIMEOUT => 30,
        CURLOPT_SSL_VERIFYPEER => true,
        CURLOPT_SSL_VERIFYHOST => 2
    ]);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);
    curl_close($ch);
    
    if ($error) {
        return ['error' => 'CURL error: ' . $error];
    }
    
    if ($httpCode !== 200) {
        $decoded = json_decode($response, true);
        $errorMsg = isset($decoded['error']['message']) ? $decoded['error']['message'] : $response;
        return ['error' => 'API error: HTTP ' . $httpCode . ' - ' . $errorMsg, 'response' => $response];
    }
    
    $result = json_decode($response, true);
    
    if (isset($result['choices'][0]['message']['content'])) {
        return ['success' => true, 'text' => $result['choices'][0]['message']['content']];
    }
    
    return ['error' => 'Unexpected API response', 'response' => $result];
}

/**
 * Parse AI response to extract book recommendations
 */
function parseRecommendations($aiResponse) {
    $text = $aiResponse['text'];
    
    // Try to parse as JSON directly first
    $decoded = json_decode($text, true);
    if (json_last_error() === JSON_ERROR_NONE) {
        // Check if it's wrapped in a "recommendations" key
        if (isset($decoded['recommendations']) && is_array($decoded['recommendations'])) {
            return $decoded['recommendations'];
        }
        // Or if it's already an array
        if (is_array($decoded) && isset($decoded[0])) {
            return $decoded;
        }
    }
    
    // Try to extract JSON array from the response
    if (preg_match('/\[[\s\S]*\]/', $text, $matches)) {
        $jsonStr = $matches[0];
        $recommendations = json_decode($jsonStr, true);
        
        if (json_last_error() === JSON_ERROR_NONE && is_array($recommendations)) {
            return $recommendations;
        }
    }
    
    return null;
}

// Get POST data
$input = json_decode(file_get_contents('php://input'), true);

if (!$input || !isset($input['history'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Missing search history data']);
    exit();
}

$history = $input['history'];

// Build the prompt for Groq
$historyText = '';
foreach (array_slice($history, -20) as $item) {
    $query = $item['query'] ?? '';
    $categories = isset($item['categories']) ? implode(', ', $item['categories']) : '';
    $authors = isset($item['authors']) ? implode(', ', $item['authors']) : '';
    
    $historyText .= "- Search: \"$query\"";
    if ($categories) $historyText .= " | Categories: $categories";
    if ($authors) $historyText .= " | Authors: $authors";
    $historyText .= "\n";
}

$prompt = <<<PROMPT
Analyze this user's book search history and provide personalized recommendations.

USER'S SEARCH HISTORY:
$historyText

Based on this, provide exactly 5 book recommendation categories. Return ONLY valid JSON in this exact format:
{
  "recommendations": [
    {
      "category": "Category Title",
      "icon": "fas fa-icon-name",
      "reason": "Brief explanation why this matches their interests",
      "queries": ["search query 1", "search query 2"]
    }
  ]
}

Use Font Awesome 6 icon classes (fas fa-*). Be creative and insightful.
PROMPT;

// Check if API key is configured
if (GROQ_API_KEY === 'YOUR_GROQ_API_KEY_HERE') {
    // Return mock data for testing
    echo json_encode([
        'success' => true,
        'recommendations' => [
            [
                'category' => 'Based on Your Interests',
                'icon' => 'fas fa-sparkles',
                'reason' => 'AI recommendations will appear here once you configure your Groq API key',
                'queries' => ['bestseller fiction', 'popular books 2024']
            ],
            [
                'category' => 'Trending Now',
                'icon' => 'fas fa-fire',
                'reason' => 'Popular books that match your reading patterns',
                'queries' => ['new releases', 'award winning books']
            ]
        ],
        'note' => 'Using mock data. Get your FREE Groq API key at https://console.groq.com/keys'
    ]);
    exit();
}

// Call Groq API
$aiResponse = callGroqAPI($prompt);

if (isset($aiResponse['error'])) {
    http_response_code(500);
    echo json_encode(['error' => $aiResponse['error']]);
    exit();
}

// Parse recommendations
$recommendations = parseRecommendations($aiResponse);

if ($recommendations === null) {
    echo json_encode([
        'success' => false,
        'error' => 'Failed to parse AI response',
        'raw' => $aiResponse['text']
    ]);
    exit();
}

// Return successful response
echo json_encode([
    'success' => true,
    'recommendations' => $recommendations,
    'aiSource' => 'Groq Llama 3.3 70B',
    'debug' => 'Real AI recommendations generated'
]);
