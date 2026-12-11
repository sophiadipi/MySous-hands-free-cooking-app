<?php 
/*******************************************************************************
 * COMP 3451 Project Phase 4
 * Sophia DiPietro
 * November 21, 2026
 *
 * MySous - util
 *
 * authentication.php
 * 
 * This file provides helper functions for authentication.
 *
 ******************************************************************************/
require_once __DIR__ . '/formInput.php';

/* Redirect guests before displaying private account pages */
function requireLogin() {
    if (!isset($_SESSION['user_id'])) {
        header('Location: index.php?action=show_login');
        exit();
    }
}

/* Require and verify the current password for sensitive changes */
function checkAccountPassword($fields, string $name, $user) {
    $password = getPostString($name);
    if ($password === '') {
        $fields->getField($name)->setErrorMessage('Required.');
    } elseif (!password_verify($password, $user->getPasswordHash())) {
        $fields->getField($name)->setErrorMessage('Incorrect current password.');
    }
}