<?php
/**
 * AJAX endpoint to generate AI summary for product reviews
 */
session_start();
require_once('admin/inc/config.php');
require_once('admin/inc/AIReviewSummarizer.php');

header('Content-Type: application/json');

// Check if product_id is provided
if (!isset($_POST['product_id']) || empty($_POST['product_id'])) {
    echo json_encode(['success' => false, 'message' => 'Product ID is required']);
    exit;
}

$product_id = intval($_POST['product_id']);

try {
    // Get product reviews count (only with comments)
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM tbl_rating WHERE p_id = ? AND (status IS NULL OR status = 'active') AND comment IS NOT NULL AND comment != ''");
    $stmt->execute([$product_id]);
    $reviewCount = $stmt->fetchColumn();
    
    if ($reviewCount < 3) {
        echo json_encode(['success' => false, 'message' => 'At least 3 product reviews with comments are required to generate a summary']);
        exit;
    }
    
    // Initialize AI Summarizer
    $summarizer = new AIReviewSummarizer($pdo);
    
    // Generate summary for product (force regenerate)
    $result = $summarizer->getSummary('product', $product_id, true);
    
    if ($result) {
        echo json_encode([
            'success' => true, 
            'message' => 'Summary generated successfully',
            'data' => [
                'sentiment' => $result['sentiment'] ?? 'positive',
                'summary' => $result['summary'] ?? '',
                'pros' => $result['pros'] ?? [],
                'cons' => $result['cons'] ?? []
            ]
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to generate summary. Please check AI API settings.']);
    }
    
} catch (Exception $e) {
    error_log("Error generating product summary: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'An error occurred while generating the summary']);
}
