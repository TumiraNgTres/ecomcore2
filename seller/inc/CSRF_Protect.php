<?php
/**
 * CSRF Protection Class
 * Enhanced with better token management and GET action nonces
 */
class CSRF_Protect {

    /**
     * Generate and store a new CSRF token in session
     */
    public function insert_token() {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    /**
     * Get the current CSRF token (creates one if doesn't exist)
     * @return string The CSRF token
     */
    public function get_token() {
        if (!isset($_SESSION['csrf_token']) || empty($_SESSION['csrf_token'])) {
            $this->insert_token();
        }
        return $_SESSION['csrf_token'];
    }

    /**
     * Get HTML hidden input for CSRF token
     * @return string HTML input element
     */
    public function get_token_field() {
        return '<input type="hidden" name="csrf_token" value="' . htmlspecialchars($this->get_token()) . '">';
    }

    /**
     * Validate CSRF token from POST request
     * @return bool True if token is valid
     */
    public function validate_token() {
        if (isset($_POST['csrf_token']) && isset($_SESSION['csrf_token'])) {
            if (hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
                return true;
            }
        }
        return false;
    }

    /**
     * Generate a nonce for GET requests (action-specific)
     * @param string $action The action identifier
     * @param int|string $id Optional ID for the action
     * @return string The nonce
     */
    public function create_nonce($action, $id = '') {
        $token = $this->get_token();
        return substr(hash_hmac('sha256', $action . $id, $token), 0, 16);
    }

    /**
     * Verify a nonce for GET requests
     * @param string $nonce The nonce to verify
     * @param string $action The action identifier
     * @param int|string $id Optional ID for the action
     * @return bool True if nonce is valid
     */
    public function verify_nonce($nonce, $action, $id = '') {
        $expected = $this->create_nonce($action, $id);
        return hash_equals($expected, $nonce);
    }

    /**
     * Build a URL with nonce parameter
     * @param string $url Base URL
     * @param string $action Action name
     * @param int|string $id Optional ID
     * @return string URL with nonce
     */
    public function nonce_url($url, $action, $id = '') {
        $nonce = $this->create_nonce($action, $id);
        $separator = (strpos($url, '?') !== false) ? '&' : '?';
        return $url . $separator . '_nonce=' . urlencode($nonce);
    }

    /**
     * Verify nonce from GET request
     * @param string $action Action name
     * @param int|string $id Optional ID
     * @return bool True if nonce is valid
     */
    public function verify_nonce_request($action, $id = '') {
        if (!isset($_GET['_nonce'])) {
            return false;
        }
        return $this->verify_nonce($_GET['_nonce'], $action, $id);
    }
    
    /**
     * Alias for get_token_field() for compatibility
     * Echoes the HTML input field with the token
     */
    public function echoInputField() {
        echo $this->get_token_field();
    }
}
?>
