<?php
/**
 * AI-Powered Shop Slug and SEO Generator API
 * Generates SEO-friendly slugs and metadata for shop pages
 */

// Start session to validate seller
session_start();

// Check if seller is logged in
if(!isset($_SESSION['seller'])) {
    http_response_code(401);
    echo json_encode([
        'success' => false,
        'message' => 'Unauthorized. Please log in.'
    ]);
    exit;
}

// Set JSON response header
header('Content-Type: application/json');

// Get POST data
$input = json_decode(file_get_contents('php://input'), true);

if(!$input) {
    $input = $_POST;
}

$action = $input['action'] ?? '';
$shop_name = trim($input['shop_name'] ?? '');
$shop_description = trim($input['shop_description'] ?? '');

// Validate input
if(empty($action)) {
    echo json_encode([
        'success' => false,
        'message' => 'Action parameter is required.'
    ]);
    exit;
}

/**
 * Generate URL-friendly slug from shop name
 */
function generateSlug($name) {
    if(empty($name)) {
        return '';
    }
    
    // Convert to lowercase
    $slug = strtolower($name);
    
    // Replace special characters and spaces with hyphens
    $slug = preg_replace('/[^a-z0-9\s-]/', '', $slug);
    $slug = preg_replace('/[\s-]+/', '-', $slug);
    
    // Remove leading and trailing hyphens
    $slug = trim($slug, '-');
    
    // Limit length to 100 characters
    $slug = substr($slug, 0, 100);
    
    return $slug;
}

/**
 * Generate SEO-optimized meta title
 */
function generateMetaTitle($name, $description = '') {
    if(empty($name)) {
        return '';
    }
    
    // Extract key product/category keywords from description
    $keywords = extractKeywords($description);
    
    // Create variations based on content
    $templates = [
        "{name} - Quality Products Online",
        "{name} | Shop Now",
        "Buy from {name} - Best Deals",
        "{name} - {keyword} & More",
        "Shop {name} - Trusted Seller"
    ];
    
    // If we have keywords, use template with keyword
    if(!empty($keywords)) {
        $keyword = ucfirst($keywords[0]);
        $title = str_replace(['{name}', '{keyword}'], [$name, $keyword], $templates[3]);
    } else {
        // Randomly select a template
        $template = $templates[array_rand($templates)];
        $title = str_replace('{name}', $name, $template);
    }
    
    // Ensure it's under 60 characters for optimal SEO
    if(strlen($title) > 60) {
        $title = substr($name, 0, 57) . '...';
    }
    
    return $title;
}

/**
 * Generate SEO-optimized meta description
 */
function generateMetaDescription($name, $description = '') {
    if(empty($name)) {
        return '';
    }
    
    $desc = '';
    
    if(!empty($description)) {
        // Clean and shorten the description
        $desc = strip_tags($description);
        $desc = preg_replace('/\s+/', ' ', $desc);
        
        // If description is long enough, use it
        if(strlen($desc) > 50) {
            // Trim to 155 characters (optimal for search engines)
            if(strlen($desc) > 155) {
                $desc = substr($desc, 0, 152) . '...';
            }
        } else {
            // Description too short, enhance it
            $desc = "Visit {$name} for quality products and great deals. {$desc}";
            if(strlen($desc) > 155) {
                $desc = substr($desc, 0, 152) . '...';
            }
        }
    } else {
        // No description provided, create generic one
        $templates = [
            "Discover amazing products at {$name}. Shop with confidence and enjoy the best shopping experience online.",
            "Welcome to {$name}. Browse our wide selection of quality products with competitive prices and excellent service.",
            "Shop at {$name} for the best deals on quality products. Fast shipping, secure checkout, and customer satisfaction guaranteed."
        ];
        
        $desc = $templates[array_rand($templates)];
        $desc = str_replace('{$name}', $name, $desc);
    }
    
    return $desc;
}

/**
 * Generate meta keywords
 */
function generateMetaKeywords($name, $description = '') {
    $keywords = [];
    
    // Add shop name as keyword
    $keywords[] = strtolower($name);
    
    // Extract keywords from description
    if(!empty($description)) {
        $extracted = extractKeywords($description);
        $keywords = array_merge($keywords, $extracted);
    }
    
    // Add generic shop-related keywords
    $genericKeywords = ['online shop', 'buy online', 'shop', 'store', 'products'];
    $keywords = array_merge($keywords, $genericKeywords);
    
    // Remove duplicates and limit to 10 keywords
    $keywords = array_unique($keywords);
    $keywords = array_slice($keywords, 0, 10);
    
    return implode(', ', $keywords);
}

/**
 * Extract relevant keywords from text
 */
function extractKeywords($text, $limit = 5) {
    if(empty($text)) {
        return [];
    }
    
    // Remove HTML tags and clean text
    $text = strip_tags($text);
    $text = strtolower($text);
    
    // Remove common words (stop words)
    $stopWords = ['the', 'is', 'at', 'which', 'on', 'a', 'an', 'and', 'or', 'but', 'in', 'with', 'to', 'for', 'of', 'as', 'by', 'from', 'this', 'that', 'these', 'those', 'are', 'was', 'were', 'been', 'be', 'have', 'has', 'had', 'do', 'does', 'did', 'will', 'would', 'should', 'could', 'may', 'might', 'can'];
    
    // Extract words (3 or more characters)
    preg_match_all('/\b[a-z]{3,}\b/', $text, $matches);
    $words = $matches[0];
    
    // Filter out stop words
    $words = array_filter($words, function($word) use ($stopWords) {
        return !in_array($word, $stopWords);
    });
    
    // Count word frequency
    $wordCount = array_count_values($words);
    
    // Sort by frequency
    arsort($wordCount);
    
    // Get top keywords
    $keywords = array_slice(array_keys($wordCount), 0, $limit);
    
    return $keywords;
}

// Process the action
$response = ['success' => false, 'message' => 'Invalid action'];

switch($action) {
    case 'generate_slug':
        if(empty($shop_name)) {
            $response = [
                'success' => false,
                'message' => 'Shop name is required to generate slug.'
            ];
        } else {
            $slug = generateSlug($shop_name);
            $response = [
                'success' => true,
                'data' => [
                    'slug' => $slug
                ],
                'message' => 'Slug generated successfully!'
            ];
        }
        break;
    
    case 'generate_meta_title':
        if(empty($shop_name)) {
            $response = [
                'success' => false,
                'message' => 'Shop name is required to generate meta title.'
            ];
        } else {
            $metaTitle = generateMetaTitle($shop_name, $shop_description);
            $response = [
                'success' => true,
                'data' => [
                    'meta_title' => $metaTitle
                ],
                'message' => 'Meta title generated successfully!'
            ];
        }
        break;
    
    case 'generate_meta_description':
        if(empty($shop_name)) {
            $response = [
                'success' => false,
                'message' => 'Shop name is required to generate meta description.'
            ];
        } else {
            $metaDescription = generateMetaDescription($shop_name, $shop_description);
            $response = [
                'success' => true,
                'data' => [
                    'meta_description' => $metaDescription
                ],
                'message' => 'Meta description generated successfully!'
            ];
        }
        break;
    
    case 'generate_meta_keywords':
        if(empty($shop_name)) {
            $response = [
                'success' => false,
                'message' => 'Shop name is required to generate meta keywords.'
            ];
        } else {
            $metaKeywords = generateMetaKeywords($shop_name, $shop_description);
            $response = [
                'success' => true,
                'data' => [
                    'meta_keywords' => $metaKeywords
                ],
                'message' => 'Meta keywords generated successfully!'
            ];
        }
        break;
    
    case 'generate_all_seo':
        if(empty($shop_name)) {
            $response = [
                'success' => false,
                'message' => 'Shop name is required to generate SEO metadata.'
            ];
        } else {
            $metaTitle = generateMetaTitle($shop_name, $shop_description);
            $metaDescription = generateMetaDescription($shop_name, $shop_description);
            $metaKeywords = generateMetaKeywords($shop_name, $shop_description);
            
            $response = [
                'success' => true,
                'data' => [
                    'meta_title' => $metaTitle,
                    'meta_description' => $metaDescription,
                    'meta_keywords' => $metaKeywords
                ],
                'message' => 'All SEO metadata generated successfully!'
            ];
        }
        break;
    
    default:
        $response = [
            'success' => false,
            'message' => 'Unknown action: ' . htmlspecialchars($action)
        ];
        break;
}

echo json_encode($response);
