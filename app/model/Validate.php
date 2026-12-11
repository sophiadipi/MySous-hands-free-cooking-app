<?php
/*******************************************************************************
 * COMP 3451 Project Phase 4
 * Sophia DiPietro
 * November 21, 2026
 *
 * MySous - Model
 *
 * Validate.php
 *
 * The Validate class provides input validation methods. It works with the
 * Fields and Field classes to store validation error messages for form fields. 
 * Each validation method checks a value and sets or clears the appropraite 
 * error message for the corresponding Field object. 
 *
 ******************************************************************************/

require_once __DIR__ . '/Fields.php';

class Validate {
    private $fields;
    
    /* Creates a Validate object and initializes its Fields collection */
    public function __construct() {
        $this->fields = new Fields();
    }
    
    public function getFields() {
        return $this->fields;
    }
    
    /* Validates a generic text field. If required, the value must not be empty.
     * Must be within the specified min and max length. 
     */
    public function text($name, $value, $required = true, $min = 1, $max = 255) {
        $field = $this->fields->getField($name);
    
        if (!is_string($value)) {
            $field->setErrorMessage('Invalid value.');
            return;
        }
    
        if ($value === '') {
            if ($required) {
                $field->setErrorMessage('Required.');
            } else {
                $field->clearErrorMessage();
            }
    
            return;
        }
    
        if (strlen($value) < $min) {
            $field->setErrorMessage('Too short.');
        } elseif (strlen($value) > $max) {
            $field->setErrorMessage('Too long.');
        } else {
            $field->clearErrorMessage();
        }
    }
    
    /* Validates a generic number field. Uses text() validation first to check
     * if the value is required/empty, and then verifies that the value is
     * numeric. 
     */
    public function number($name, $value, $required = TRUE) {
        // Get Field object
        $field = $this->fields->getField($name);
        
        // Call the text method and exit if it yields an error
        $this->text($name, $value, $required);
        if ($field->hasError()) {
            return;
        }
        
        // Validate that the value is numeric
        if (!is_numeric($value)) {
            $field->setErrorMessage('Must be a valid number.');
        } else {
            $field->clearErrorMessage();
        }
    }
    
    /* Validates a field value against a regex. If the value does not match the
     * pattern, the error message is set. 
     */
    public function pattern($name, $value, $pattern, $message, $required = TRUE) {
        // Get Field object
        $field = $this->fields->getField($name);
        
        // If field is not required and empty, remove errors and exit
        if (!$required && empty($value)) {
            $field->clearErrorMessage();
            return;
        }
        
        // Test the value against the regex provided
        $match = preg_match($pattern, $value);
        if ($match === FALSE) {
            $field->setErrorMessage('Error testing field.');
        } else if ($match != 1) {
            $field->setErrorMessage($message);
        } else {
            $field->clearErrorMessage();
        }
    }
    
    /* Validates a phone number using a regex. Accepts common phone number 
     * formats like (123) 456-7890, 1234567890, 123-456-7890, etc.
     */
    public function phone ($name, $value, $required = FALSE) {
        $field = $this->fields->getField($name);
        
        // Call the text method and exit if it yield an error
        $this->text($name, $value, $required);
        if ($field->hasError()) {
            return;
        }
        
        // Call the pattern method to validate a phone number
        $pattern = '/^(\([[:digit:]]{3}\)\s?|[[:digit:]]{3}[- ]?)'
                . '[[:digit:]]{3}[- ]?[[:digit:]]{4}$/';
        $message = 'Invalid phone number.';
        $this->pattern($name, $value, $pattern, $message, $required);
    }
    
    /* Validates an email address. Uses text() validation first, and then uses
     * FILTER_VALIDATE_EMAIL to confirm the value is in a valid email format. 
     */
     public function email($name, $value, $required = true) {
        $field = $this->fields->getField($name);
        
        // If field is not required and empty, remove errors and exit
        if (!$required && empty($value)) {
            $field->clearErrorMessage();
            return;
        }
        
        // Call the text method and exit if it yields an error
        $this->text($name, $value, $required);
        if ($field->hasError()) {
            return;
        }
      
        // Validate email is in a valid format
        if (filter_var($value, FILTER_VALIDATE_EMAIL) === false) {
            $field->setErrorMessage('Invalid email address.');
            return;
        } else {
            $field->clearErrorMessage();
        }
    }
    
    /* Validates a date value. Uses text() validation first and then checks
     * that the value is a valid date using strtotime(). */
    public function date($name, $value, $required = true) {
        $field = $this->fields->getField($name);
        
        // If field is not required and empty, remove errors and exit
        if (!$required && empty($value)) {
            $field->clearErrorMessage();
            return;
        }
        
        // Call the text method and exit if it yields an error
        $this->text($name, $value, $required);
        if ($field->hasError()) {
            return;
        }
        
        // Comfirm that the value is a valid date
        $isValidDate = strtotime($value);
        if ($isValidDate === false) {
            $field->setErrorMessage('Invalid date.');
            return;
        }
        
        $field->clearErrorMessage();
    }
    
    public function password ($name, $value, $required = true) {
        $field = $this->fields->getField($name);
        
        // Call the text method and exit if it yields an error
        $this->text($name, $value, $required, 8, 16);
        if ($field->hasError() || $value === '') {
            return;
        }
        
        // Call the pattern method to validate a password
        $pattern = '/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[^A-Za-z\d]).{8,16}$/';
        $message = 'Invalid password.';
        $this->pattern($name, $value, $pattern, $message, $required);
    }

    /* Validates an integer in the specified range */
    public function integer($name, $value, $minimum, $maximum, $required = true) {
        $field = $this->getFields()->getField($name);
        
        // Allow empty values if field is optional
        if ($value === '' || $value === null) {
            if ($required) { 
                $field->setErrorMessage('Required.');
            } else {
                $field->clearErrorMessage();
            }

            return null;
        }

        // Ensure value is an integer in the specified range
        $number = filter_var($value, FILTER_VALIDATE_INT);

        if ($number === false || $number < $minimum || $number > $maximum) {
            $field->setErrorMessage('Enter a whole number.');
            return null;
        }

        $field->clearErrorMessage();
        return $number;
    }

    /* Validate an optional image upload */
    public function image($name) {
        $field = $this->fields->getField($name);
        $field->clearErrorMessage();

        // Allow the form to be submitted without an image
        if (!isset($_FILES[$name])) {
            return null;
        }

        $image = $_FILES[$name];

        // Check upload information
        if (!is_array($image) || !isset($image['error']) || !is_int($image['error'])) {
            $field->setErrorMessage('Invalid image upload.');
            return null;
        }

        if ($image['error'] === UPLOAD_ERR_NO_FILE) {
            return null;
        }

        // Check whether the upload exceeded PHP's size limit
        if ($image['error'] === UPLOAD_ERR_INI_SIZE || 
        $image['error'] === UPLOAD_ERR_FORM_SIZE) {
            $field->setErrorMessage('The image exceeds the upload size limit.');

        // Reject other upload failures
        } else if ($image['error'] !== UPLOAD_ERR_OK) {
            $field->setErrorMessage('Upload failed.');

        } else if (!isset($image['tmp_name']) || !is_string($image['tmp_name'])
        || !is_uploaded_file($image['tmp_name'])) {
            $field->setErrorMessage('Invalid image upload.');

        } else {
            $tempPath = $image['tmp_name'];
            $fileSize = filesize($tempPath);

            // Reject empty or unreadable files
            if ($fileSize === false || $fileSize === 0) {
                $field->setErrorMessage('File is empty or unreadable.');

            // Reject files larger than 5 MB
            } else if ($fileSize > 5 * 1024 * 1024) {
                $field->setErrorMessage('Max 5 MB.');

            } else {
                // Check MIME type
                $fileInfo = finfo_open(FILEINFO_MIME_TYPE);
                $fileType = finfo_file($fileInfo, $tempPath);
                finfo_close($fileInfo);

                $allowedTypes = ['image/png' => 'png', 'image/jpeg' => 'jpg',
                    'image/webp' => 'webp'];

                // Reject unsupported image formats
                if (!is_string($fileType) || !array_key_exists($fileType, $allowedTypes)) {
                    $field->setErrorMessage('Invalid file type.');
                } else {
                    return [
                        'temporaryPath' => $tempPath,
                        'extension' => $allowedTypes[$fileType]
                    ];
                }

            }
        }

        return null;
    }
}


