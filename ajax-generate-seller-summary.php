<?php
/**
 * AJAX endpoint to generate AI summary for seller reviews
 */
session_start();
require_once('admin/inc/config.php');
require_once('admin/inc/AIReviewSummarizer.php');

header('Content-Type: application/json');

// Check if seller_id is provided
if (!isset($_POST['seller_id']) || empty($_POST['seller_id'])) {
    echo json_encode(['success' => false, 'message' => 'Seller ID is required']);
    exit;
}

$seller_id = intval($_POST['seller_id']);

try {
    // Get seller reviews
    $stmt = $pdo->prepare("SELECT * FROM tbl_seller_reviews WHERE seller_id = ? AND status = 'active' ORDER BY created_at DESC");
    $stmt->execute([$seller_id]);
    $reviews = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if (count($reviews) < 3) {
        echo json_encode(['success' => false, 'message' => 'At least 3 reviews are required to generate a summary']);
        exit;
    }
    
    // Initialize AI Summarizer
    $summarizer = new AIReviewSummarizer($pdo);
    
    // Generate summary for seller (force regenerate)
    $result = $summarizer->getSummary('seller', $seller_id, true);
    
    if ($result) {
        echo json_encode(['success' => true, 'message' => 'Summary generated successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to generate summary. Please check AI API settings.']);
    }
    
} catch (Exception $e) {
    error_log("Error generating seller summary: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'An error occurred while generating the summary']);
}
