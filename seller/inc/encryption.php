<?php
/**
 * Encryption Helper
 * Provides secure encryption/decryption for sensitive data like API secrets
 */

class Encryption {
    // Encryption key should be stored in environment variable or config
    // Generate with: bin2hex(random_bytes(32))
    private static $key = null;
    private static $cipher = 'AES-256-CBC';
    
    /**
     * Initialize encryption key
     * Must be called once before using encrypt/decrypt
     */
    public static function init($key = null) {
        if ($key !== null) {
            self::$key = $key;
        } elseif (defined('ENCRYPTION_KEY')) {
            self::$key = ENCRYPTION_KEY;
        } else {
            // Fallback key - in production, always use environment variable
            // Generate your own key and store securely
            self::$key = 'your-32-byte-secret-key-here-xx';
        }
    }
    
    /**
     * Encrypt a string
     * @param string $data The data to encrypt
     * @return string|false The encrypted data as base64, or false on failure
     */
    public static function encrypt($data) {
        if (empty($data)) {
            return null;
        }
        
        if (self::$key === null) {
            self::init();
        }
        
        $iv = openssl_random_pseudo_bytes(openssl_cipher_iv_length(self::$cipher));
        $encrypted = openssl_encrypt($data, self::$cipher, self::$key, 0, $iv);
        
        if ($encrypted === false) {
            return false;
        }
        
        // Combine IV and encrypted data
        return base64_encode($iv . '::' . $encrypted);
    }
    
    /**
     * Decrypt a string
     * @param string $data The base64 encoded encrypted data
     * @return string|false The decrypted data, or false on failure
     */
    public static function decrypt($data) {
        if (empty($data)) {
            return null;
        }
        
        if (self::$key === null) {
            self::init();
        }
        
        $decoded = base64_decode($data);
        if ($decoded === false) {
            return false;
        }
        
        $parts = explode('::', $decoded, 2);
        if (count($parts) !== 2) {
            // Try legacy base64 decode (for backward compatibility)
            return base64_decode($data);
        }
        
        list($iv, $encrypted) = $parts;
        
        $decrypted = openssl_decrypt($encrypted, self::$cipher, self::$key, 0, $iv);
        
        return $decrypted;
    }
}
?>
