<?php
/**
 * Analytics Constants
 * Configurable thresholds for AI insights and automation rules
 */

// CLV to CAC ratio threshold (industry standard is 3:1)
define('MIN_CLV_CAC_RATIO', 3.0);
define('CRITICAL_CLV_CAC_RATIO', 2.0);

// Churn rate threshold (percentage)
define('MAX_CHURN_RATE', 10.0);
define('CRITICAL_CHURN_RATE', 20.0);

// Conversion rate threshold (percentage)
define('MIN_CONVERSION_RATE', 2.0);

// Abandoned cart rate threshold (percentage)
define('MAX_ABANDONED_CART_RATE', 70.0);

// Refund/return rate threshold (percentage)
define('MAX_REFUND_RATE', 5.0);

// Sales trend threshold (percentage change to trigger alerts)
define('SALES_DECLINE_THRESHOLD', -10.0);
define('SALES_GROWTH_THRESHOLD', 20.0);

// Cart abandonment time threshold (hours)
define('CART_ABANDONMENT_HOURS', 24);

// Encryption key (in production, use environment variable)
// Generate a secure key: bin2hex(random_bytes(32))
// Set ECOMCORE_ENCRYPTION_KEY in your environment or .htaccess
if (!defined('ENCRYPTION_KEY')) {
    $env_key = getenv('ECOMCORE_ENCRYPTION_KEY');
    if ($env_key && strlen($env_key) >= 32) {
        define('ENCRYPTION_KEY', $env_key);
    } else {
        // WARNING: Default key - MUST change in production!
        // Generate new key with: php -r "echo bin2hex(random_bytes(32));"
        define('ENCRYPTION_KEY', 'ecomcore2-default-key-change-in-production-32chars');
        error_log('WARNING: Using default ENCRYPTION_KEY. Set ECOMCORE_ENCRYPTION_KEY environment variable for production.');
    }
}

// Allowed platforms for API integrations
define('ALLOWED_PLATFORMS', serialize(array(
    'Facebook',
    'Instagram',
    'Google Ads',
    'Twitter',
    'TikTok',
    'YouTube'
)));

// Allowed marketing channels
define('ALLOWED_CHANNELS', serialize(array(
    'Facebook',
    'Google',
    'Instagram',
    'Twitter',
    'YouTube',
    'TikTok',
    'Email',
    'Other'
)));

// Allowed social media platforms
define('ALLOWED_SOCIAL_PLATFORMS', serialize(array(
    'Facebook',
    'Instagram',
    'Twitter',
    'YouTube',
    'TikTok',
    'LinkedIn'
)));

// Metric types for automation rules
define('METRIC_TYPES', serialize(array(
    'CAC' => 'Customer Acquisition Cost (CAC)',
    'CLV' => 'Customer Lifetime Value (CLV)',
    'conversion_rate' => 'Conversion Rate',
    'churn_rate' => 'Churn Rate',
    'abandoned_cart_rate' => 'Abandoned Cart Rate',
    'order_completion_rate' => 'Order Completion Rate',
    'customer_retention_rate' => 'Customer Retention Rate',
    'refund_return_rate' => 'Refund/Return Rate',
    'csat' => 'CSAT Score',
    'nps' => 'NPS Score',
    'revenue' => 'Revenue'
)));

// Action types for automation rules
define('ACTION_TYPES', serialize(array(
    'email' => 'Send Email Alert',
    'notification' => 'Show Notification',
    'tag_customer' => 'Tag Customers'
)));

// Condition types for automation rules
define('CONDITION_TYPES', serialize(array(
    'above' => 'Above',
    'below' => 'Below',
    'equals' => 'Equals'
)));

/**
 * Get allowed platforms
 * @return array
 */
function getAllowedPlatforms() {
    return unserialize(ALLOWED_PLATFORMS);
}

/**
 * Get allowed channels
 * @return array
 */
function getAllowedChannels() {
    return unserialize(ALLOWED_CHANNELS);
}

/**
 * Get allowed social platforms
 * @return array
 */
function getAllowedSocialPlatforms() {
    return unserialize(ALLOWED_SOCIAL_PLATFORMS);
}

/**
 * Get metric types
 * @return array
 */
function getMetricTypes() {
    return unserialize(METRIC_TYPES);
}

/**
 * Get action types
 * @return array
 */
function getActionTypes() {
    return unserialize(ACTION_TYPES);
}

/**
 * Get condition types
 * @return array
 */
function getConditionTypes() {
    return unserialize(CONDITION_TYPES);
}
?>
