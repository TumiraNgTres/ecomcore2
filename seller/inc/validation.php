<?php
/**
 * Validation Helper
 * Reusable validation functions for form handling
 */

class Validator {
    private $errors = array();
    private $data = array();
    
    /**
     * Create a new validator with POST data
     * @param array $data The data to validate (usually $_POST)
     */
    public function __construct($data = array()) {
        $this->data = $data;
    }
    
    /**
     * Validate required fields
     * @param array $fields Associative array of field => label
     * @return Validator
     */
    public function required($fields) {
        foreach ($fields as $field => $label) {
            if (!isset($this->data[$field]) || trim($this->data[$field]) === '') {
                $this->errors[] = $label . ' is required.';
            }
        }
        return $this;
    }
    
    /**
     * Validate numeric fields
     * @param array $fields Associative array of field => label
     * @return Validator
     */
    public function numeric($fields) {
        foreach ($fields as $field => $label) {
            if (isset($this->data[$field]) && $this->data[$field] !== '' && !is_numeric($this->data[$field])) {
                $this->errors[] = $label . ' must be a valid number.';
            }
        }
        return $this;
    }
    
    /**
     * Validate email fields
     * @param array $fields Associative array of field => label
     * @return Validator
     */
    public function email($fields) {
        foreach ($fields as $field => $label) {
            if (isset($this->data[$field]) && $this->data[$field] !== '' && !filter_var($this->data[$field], FILTER_VALIDATE_EMAIL)) {
                $this->errors[] = $label . ' must be a valid email address.';
            }
        }
        return $this;
    }
    
    /**
     * Validate date fields
     * @param array $fields Associative array of field => label
     * @return Validator
     */
    public function date($fields) {
        foreach ($fields as $field => $label) {
            if (isset($this->data[$field]) && $this->data[$field] !== '') {
                $date = DateTime::createFromFormat('Y-m-d', $this->data[$field]);
                if (!$date || $date->format('Y-m-d') !== $this->data[$field]) {
                    $this->errors[] = $label . ' must be a valid date.';
                }
            }
        }
        return $this;
    }
    
    /**
     * Validate minimum length
     * @param string $field Field name
     * @param int $length Minimum length
     * @param string $label Field label
     * @return Validator
     */
    public function minLength($field, $length, $label) {
        if (isset($this->data[$field]) && strlen($this->data[$field]) < $length) {
            $this->errors[] = $label . ' must be at least ' . $length . ' characters.';
        }
        return $this;
    }
    
    /**
     * Validate maximum length
     * @param string $field Field name
     * @param int $length Maximum length
     * @param string $label Field label
     * @return Validator
     */
    public function maxLength($field, $length, $label) {
        if (isset($this->data[$field]) && strlen($this->data[$field]) > $length) {
            $this->errors[] = $label . ' must not exceed ' . $length . ' characters.';
        }
        return $this;
    }
    
    /**
     * Validate field is in allowed values
     * @param string $field Field name
     * @param array $allowed Allowed values
     * @param string $label Field label
     * @return Validator
     */
    public function inArray($field, $allowed, $label) {
        if (isset($this->data[$field]) && $this->data[$field] !== '' && !in_array($this->data[$field], $allowed)) {
            $this->errors[] = $label . ' contains an invalid value.';
        }
        return $this;
    }
    
    /**
     * Add a custom error
     * @param string $message Error message
     * @return Validator
     */
    public function addError($message) {
        $this->errors[] = $message;
        return $this;
    }
    
    /**
     * Check if validation passed
     * @return bool
     */
    public function passes() {
        return empty($this->errors);
    }
    
    /**
     * Check if validation failed
     * @return bool
     */
    public function fails() {
        return !empty($this->errors);
    }
    
    /**
     * Get all errors
     * @return array
     */
    public function getErrors() {
        return $this->errors;
    }
    
    /**
     * Get errors as HTML string
     * @return string
     */
    public function getErrorsHtml() {
        return implode('<br>', array_map('htmlspecialchars', $this->errors));
    }
    
    /**
     * Get a sanitized value
     * @param string $field Field name
     * @param mixed $default Default value if not set
     * @return mixed
     */
    public function getValue($field, $default = null) {
        return isset($this->data[$field]) ? trim($this->data[$field]) : $default;
    }
    
    /**
     * Get a sanitized integer value
     * @param string $field Field name
     * @param int $default Default value if not set
     * @return int
     */
    public function getInt($field, $default = 0) {
        return isset($this->data[$field]) ? intval($this->data[$field]) : $default;
    }
    
    /**
     * Get a sanitized float value
     * @param string $field Field name
     * @param float $default Default value if not set
     * @return float
     */
    public function getFloat($field, $default = 0.0) {
        return isset($this->data[$field]) ? floatval($this->data[$field]) : $default;
    }
}

/**
 * Quick validation helper function
 * @param array $data Data to validate
 * @return Validator
 */
function validate($data = null) {
    if ($data === null) {
        $data = $_POST;
    }
    return new Validator($data);
}
?>
