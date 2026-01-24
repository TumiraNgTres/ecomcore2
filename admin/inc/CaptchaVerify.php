<?php
/**
 * CAPTCHA Verification Helper Class
 * Handles Google reCAPTCHA v2 verification
 */

class CaptchaVerify {
    
    /**
     * Verify reCAPTCHA response
     * @param string $response The g-recaptcha-response from the form
     * @return array ['success' => bool, 'message' => string]
     */
    public static function verify($response = null) {
        // Check if CAPTCHA is enabled
        if (!defined('RECAPTCHA_ENABLED') || RECAPTCHA_ENABLED !== true) {
            return [
                'success' => true,
                'message' => 'CAPTCHA verification skipped (disabled).'
            ];
        }
        
        // Get response from POST if not provided
        if ($response === null) {
            $response = isset($_POST['g-recaptcha-response']) ? $_POST['g-recaptcha-response'] : '';
        }
        
        // Check if response is empty
        if (empty($response)) {
            return [
                'success' => false,
                'message' => 'Please complete the CAPTCHA verification.'
            ];
        }
        
        // Get secret key
        $secretKey = defined('RECAPTCHA_SECRET_KEY') ? RECAPTCHA_SECRET_KEY : '';
        
        if (empty($secretKey) || $secretKey === 'your-secret-key-here') {
            error_log('CAPTCHA Error: Secret key not configured');
            return [
                'success' => true, // Skip if not configured
                'message' => 'CAPTCHA verification skipped (not configured).'
            ];
        }
        
        // Verify with Google
        $url = 'https://www.google.com/recaptcha/api/siteverify';
        $data = [
            'secret' => $secretKey,
            'response' => $response,
            'remoteip' => $_SERVER['REMOTE_ADDR']
        ];
        
        // Use cURL
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);
        
        $result = curl_exec($ch);
        $error = curl_error($ch);
        curl_close($ch);
        
        if ($error) {
            error_log('CAPTCHA cURL Error: ' . $error);
            return [
                'success' => false,
                'message' => 'CAPTCHA verification failed. Please try again.'
            ];
        }
        
        $responseData = json_decode($result, true);
        
        if ($responseData && isset($responseData['success']) && $responseData['success'] === true) {
            return [
                'success' => true,
                'message' => 'CAPTCHA verification successful.'
            ];
        }
        
        // Log error codes for debugging
        if (isset($responseData['error-codes'])) {
            error_log('CAPTCHA Error Codes: ' . implode(', ', $responseData['error-codes']));
        }
        
        return [
            'success' => false,
            'message' => 'CAPTCHA verification failed. Please try again.'
        ];
    }
    
    /**
     * Get the reCAPTCHA widget HTML
     * @return string HTML for the reCAPTCHA widget
     */
    public static function getWidget() {
        if (!defined('RECAPTCHA_ENABLED') || RECAPTCHA_ENABLED !== true) {
            return ''; // Return empty if disabled
        }
        
        $siteKey = defined('RECAPTCHA_SITE_KEY') ? RECAPTCHA_SITE_KEY : '';
        
        if (empty($siteKey) || $siteKey === 'your-site-key-here') {
            return ''; // Return empty if not configured
        }
        
        return '<div class="g-recaptcha" data-sitekey="' . htmlspecialchars($siteKey) . '"></div>';
    }
    
    /**
     * Get the reCAPTCHA script tag
     * @return string HTML script tag for reCAPTCHA
     */
    public static function getScript() {
        if (!defined('RECAPTCHA_ENABLED') || RECAPTCHA_ENABLED !== true) {
            return ''; // Return empty if disabled
        }
        
        return '<script src="https://www.google.com/recaptcha/api.js" async defer></script>';
    }
    
    /**
     * Check if CAPTCHA is enabled
     * @return bool
     */
    public static function isEnabled() {
        return defined('RECAPTCHA_ENABLED') && RECAPTCHA_ENABLED === true;
    }
}
?>
