<?php
/*******************************************************************************
 * COMP 3451 Project Phase 4
 * Sophia DiPietro
 * November 21, 2026
 *
 * MySous - Model
 * 
 * User.php
 *
 * The User class represents a user object in the MySous application.
 * It stores user information including user ID, username, email, and a hash
 * of the user's password. The class provides getter and setter methods
 * for accessing and modifying object properties. 
 * 
 ******************************************************************************/

class User {
    private $userID, $username, $email, $passwordHash;

    public function __construct($username, $email, $passwordHash) {
        $this->username = $username;
        $this->email = $email; 
        $this->passwordHash = $passwordHash;
    }

    public function getID() {
        return $this->userID;
    }

    public function setID($userID) {
        $this->userID = $userID;
    }

    public function getUsername() {
        return $this->username;
    }

    public function setUsername($username) {
        $this->username = $username;
    }

    public function getEmail() {
        return $this->email;
    }

    public function setEmail($email) {
        $this->email = $email; 
    }

    public function getPasswordHash() {
        return $this->passwordHash;
    }

    public function setPasswordHash($hash) {
        $this->passwordHash = $hash;
    }
 }