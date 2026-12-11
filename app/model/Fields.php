<?php
/*******************************************************************************
 * COMP 3451 Project Phase 4
 * Sophia DiPietro
 * November 21, 2026
 *
 * MySous - Model
 *
 * Fields.php
 *
 * This file defines Field and Fields to hold validation messages, retrieve
 * named fields, and determine whether a form contains errors.
 *
 ******************************************************************************/

class Field {
    private $name;
    private $message = '';
    private $hasError = false;
    
    /* Creates a Field object with an optional message */
    public function __construct($name, $message = '') {
        $this->name = $name;
        $this->message = $message;
    }
    
    public function getName() {
        return $this->name;
    }
    
    public function getMessage() {
        return $this->message;
    }
    
    public function hasError() {
        return $this->hasError;
    }
    
    /* Sets an error message and marks the field as invalid */
    public function setErrorMessage($message) {
        $this->message = $message;
        $this->hasError = true;
    }
    
    /* Clears the error message and marks the field as valid */
    public function clearErrorMessage() {
        $this->message = '';
        $this->hasError = false;
    }
    
    /* Returns the Field object's error message as HTML */
    public function getHTML() {
        $message = htmlspecialchars($this->message);
        if ($this->hasError()) {
            return '<span class="error">' . $message . '</span>';
        } else {
            return '<span>' . $message . '</span>';
        }
    }
}

class Fields {
    private $fields = array();
    
    /* Adds a new Field object to the collection */
    public function addField($name, $message = '') {
        $field = new Field($name, $message);
        $this->fields[$field->getName()] = $field;
    }
    
    public function getField($name) {
        return $this->fields[$name];
    }
    
    /* Returns true if any Field object in the collection contains an error */
    public function hasErrors() {
        foreach ($this->fields as $field) {
            if ($field->hasError()) {
                return true;
            }
        }
        
        return false;
    }
}