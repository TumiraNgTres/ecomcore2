<?php
/**
 * Business Information Validator Class
 * Validates seller business information and documents
 */

class BusinessInfoValidator {
    private $pdo;
    public $errors = array();
    
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }
    
    /**
     * Validate Philippine TIN format
     * Format: ###-###-###-### (12 digits with hyphens)
     */
    public function validateTIN($tin) {
        if (empty($tin)) {
            $this->errors[] = "Taxpayer Identification Number (TIN) is required.";
            return false;
        }
        
        // Remove spaces and check format
        $tin = trim($tin);
        
        // Accept format: ###-###-###-### or just 9-12 digits
        $pattern = '/^\d{3}-\d{3}-\d{3}(-\d{3})?$/';
        
        if (!preg_match($pattern, $tin)) {
            $this->errors[] = "TIN format is invalid. Expected format: ###-###-###-### (9 or 12 digits with hyphens).";
            return false;
        }
        
        return true;
    }
    
    /**
     * Validate email format
     */
    public function validateEmail($email, $fieldName = 'Email') {
        if (empty($email)) {
            $this->errors[] = "$fieldName is required.";
            return false;
        }
        
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->errors[] = "$fieldName format is invalid.";
            return false;
        }
        
        return true;
    }
    
    /**
     * Validate Philippine phone number format
     * Accepts: 09123456789, +639123456789, (02) 1234-5678
     */
    public function validatePhone($phone, $fieldName = 'Phone number') {
        if (empty($phone)) {
            $this->errors[] = "$fieldName is required.";
            return false;
        }
        
        // Remove spaces, hyphens, parentheses
        $cleanPhone = preg_replace('/[\s\-\(\)]/', '', $phone);
        
        // Check if it matches Philippine mobile (11 digits starting with 09) or landline
        $mobilePattern = '/^(09|\+639|639)\d{9}$/';
        $landlinePattern = '/^(0[2-8]\d{7,8})$/';
        
        if (!preg_match($mobilePattern, $cleanPhone) && !preg_match($landlinePattern, $cleanPhone)) {
            $this->errors[] = "$fieldName format is invalid. Expected Philippine format (e.g., 09123456789 or 02-1234567).";
            return false;
        }
        
        return true;
    }
    
    /**
     * Validate required fields based on seller type
     */
    public function validateRequiredFields($sellerType, $data) {
        $valid = true;
        
        switch ($sellerType) {
            case 'sole_proprietorship':
                // Sole proprietors need individual name
                if (empty($data['first_name'])) {
                    $this->errors[] = "First name is required for Sole Proprietorship.";
                    $valid = false;
                }
                if (empty($data['last_name'])) {
                    $this->errors[] = "Last name is required for Sole Proprietorship.";
                    $valid = false;
                }
                break;
                
            case 'corporation_partnership_cooperative':
            case 'one_person_corporation':
                // Corporations need business name
                if (empty($data['business_name_trade_name'])) {
                    $this->errors[] = "Business Name/Trade Name is required for this seller type.";
                    $valid = false;
                }
                break;
        }
        
        // Common required fields for all types
        if (empty($data['general_location'])) {
            $this->errors[] = "General Location is required.";
            $valid = false;
        }
        
        if (empty($data['registered_address'])) {
            $this->errors[] = "Registered Address is required.";
            $valid = false;
        }
        
        if (empty($data['zip_code'])) {
            $this->errors[] = "Zip Code is required.";
            $valid = false;
        }
        
        return $valid;
    }
    
    /**
     * Validate uploaded file
     */
    public function validateFile($file, $fieldName, $allowedTypes = array('pdf', 'jpg', 'jpeg', 'png'), $maxSizeMB = 5) {
        if (!isset($file['name']) || empty($file['name'])) {
            $this->errors[] = "$fieldName is required.";
            return false;
        }
        
        // Check for upload errors
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $this->errors[] = "Error uploading $fieldName. Please try again.";
            return false;
        }
        
        // Check file size (convert MB to bytes)
        $maxSize = $maxSizeMB * 1024 * 1024;
        if ($file['size'] > $maxSize) {
            $this->errors[] = "$fieldName must be less than {$maxSizeMB}MB.";
            return false;
        }
        
        // Check file extension
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, $allowedTypes)) {
            $allowedStr = implode(', ', $allowedTypes);
            $this->errors[] = "$fieldName must be one of: $allowedStr";
            return false;
        }
        
        // Check MIME type for security
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mimeType = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);
        
        $allowedMimes = array(
            'application/pdf',
            'image/jpeg',
            'image/jpg',
            'image/png'
        );
        
        if (!in_array($mimeType, $allowedMimes)) {
            $this->errors[] = "$fieldName file type is not allowed.";
            return false;
        }
        
        return true;
    }
    
    /**
     * Check if all required documents are uploaded
     */
    public function validateAllDocuments($data) {
        $valid = true;
        
        // Primary business document is required
        if (empty($data['primary_business_document'])) {
            $this->errors[] = "Primary Business Document is required.";
            $valid = false;
        }
        
        // Government ID (front and back) required
        if (empty($data['government_id_front'])) {
            $this->errors[] = "Government ID (Front) is required.";
            $valid = false;
        }
        
        if (empty($data['government_id_back'])) {
            $this->errors[] = "Government ID (Back) is required.";
            $valid = false;
        }
        
        // BIR Certificate of Registration is required
        if (empty($data['bir_certificate_registration'])) {
            $this->errors[] = "BIR Certificate of Registration is required.";
            $valid = false;
        }
        
        return $valid;
    }
    
    /**
     * Validate that BIR CoR taxpayer name matches registered name
     * Note: This is a simplified check. In production, you might want OCR or manual verification
     */
    public function validateBIRNameMatch($birTaxpayerName, $registeredName) {
        if (empty($birTaxpayerName)) {
            $this->errors[] = "BIR Taxpayer Name is required.";
            return false;
        }
        
        // Normalize strings for comparison (remove extra spaces, case-insensitive)
        $bir = strtolower(trim(preg_replace('/\s+/', ' ', $birTaxpayerName)));
        $reg = strtolower(trim(preg_replace('/\s+/', ' ', $registeredName)));
        
        // Allow partial match (at least 70% similarity)
        similar_text($bir, $reg, $percent);
        
        if ($percent < 70) {
            $this->errors[] = "BIR Taxpayer Name must match your registered business/individual name. Current match: " . round($percent) . "%";
            return false;
        }
        
        return true;
    }
    
    /**
     * Sanitize filename for safe storage
     */
    public function sanitizeFilename($filename) {
        // Remove any path components
        $filename = basename($filename);
        
        // Remove special characters, keep only alphanumeric, dash, underscore, and extension
        $ext = pathinfo($filename, PATHINFO_EXTENSION);
        $name = pathinfo($filename, PATHINFO_FILENAME);
        
        // Replace spaces and special chars with underscore
        $name = preg_replace('/[^a-zA-Z0-9_-]/', '_', $name);
        
        // Limit length
        $name = substr($name, 0, 50);
        
        return $name . '.' . $ext;
    }
    
    /**
     * Generate unique filename with seller ID prefix
     */
    public function generateUniqueFilename($sellerId, $originalFilename) {
        $ext = pathinfo($originalFilename, PATHINFO_EXTENSION);
        $sanitized = $this->sanitizeFilename($originalFilename);
        $name = pathinfo($sanitized, PATHINFO_FILENAME);
        
        // Format: seller_{id}_{timestamp}_{random}_{name}.{ext}
        $uniqueName = sprintf(
            'seller_%d_%s_%s_%s.%s',
            $sellerId,
            date('Ymd_His'),
            substr(md5(uniqid()), 0, 8),
            $name,
            $ext
        );
        
        return $uniqueName;
    }
    
    /**
     * Get all validation errors
     */
    public function getErrors() {
        return $this->errors;
    }
    
    /**
     * Check if there are any errors
     */
    public function hasErrors() {
        return !empty($this->errors);
    }
    
    /**
     * Clear all errors
     */
    public function clearErrors() {
        $this->errors = array();
    }
    
    /**
     * Get errors as formatted string
     */
    public function getErrorString($separator = "\n") {
        return implode($separator, $this->errors);
    }
}
