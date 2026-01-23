<?php
/**
 * File Upload Handler for Business Documents
 * AJAX endpoint for uploading seller business documents
 */

session_start();
require_once('inc/config.php');
require_once('inc/business-info-validator.php');

header('Content-Type: application/json');

// Check if seller is logged in
if(!isset($_SESSION['seller'])) {
    echo json_encode(array(
        'success' => false,
        'message' => 'Unauthorized. Please log in.'
    ));
    exit;
}

$sellerId = $_SESSION['seller']['seller_id'];
$validator = new BusinessInfoValidator($pdo);

// Check if file was uploaded
if(!isset($_FILES['file']) || !isset($_POST['document_type'])) {
    echo json_encode(array(
        'success' => false,
        'message' => 'No file uploaded or document type not specified.'
    ));
    exit;
}

$file = $_FILES['file'];
$documentType = $_POST['document_type']; // bir_certificate, government_id_front, government_id_back, business_document

// Validate document type
$allowedTypes = array('bir_certificate', 'government_id_front', 'government_id_back', 'business_document');
if(!in_array($documentType, $allowedTypes)) {
    echo json_encode(array(
        'success' => false,
        'message' => 'Invalid document type.'
    ));
    exit;
}

// Determine allowed file types based on document type
$allowedFileTypes = array('pdf', 'jpg', 'jpeg', 'png');
if($documentType === 'bir_certificate' || $documentType === 'business_document') {
    // BIR and business documents can be PDF or images
    $allowedFileTypes = array('pdf', 'jpg', 'jpeg', 'png');
} else {
    // IDs should be images only
    $allowedFileTypes = array('jpg', 'jpeg', 'png');
}

// Validate file
$fieldName = ucwords(str_replace('_', ' ', $documentType));
if(!$validator->validateFile($file, $fieldName, $allowedFileTypes, 5)) {
    echo json_encode(array(
        'success' => false,
        'message' => $validator->getErrorString('<br>')
    ));
    exit;
}

// Determine upload directory
$baseDir = '../assets/uploads/seller_documents/';
switch($documentType) {
    case 'bir_certificate':
        $uploadDir = $baseDir . 'bir_certificates/';
        break;
    case 'government_id_front':
    case 'government_id_back':
        $uploadDir = $baseDir . 'government_ids/';
        break;
    case 'business_document':
        $uploadDir = $baseDir . 'business_docs/';
        break;
    default:
        $uploadDir = $baseDir;
}

// Create directory if it doesn't exist
if(!file_exists($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

// Generate unique filename
$uniqueFilename = $validator->generateUniqueFilename($sellerId, $file['name']);
$uploadPath = $uploadDir . $uniqueFilename;

// Move uploaded file
if(move_uploaded_file($file['tmp_name'], $uploadPath)) {
    // Store relative path for database
    $relativePath = 'seller_documents/' . basename($uploadDir) . '/' . $uniqueFilename;
    
    echo json_encode(array(
        'success' => true,
        'message' => 'File uploaded successfully.',
        'file_path' => $relativePath,
        'file_name' => $uniqueFilename
    ));
} else {
    echo json_encode(array(
        'success' => false,
        'message' => 'Error moving uploaded file. Please check directory permissions.'
    ));
}
