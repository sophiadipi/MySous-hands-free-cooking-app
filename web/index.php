<?php
/*******************************************************************************
 * DONE
 * COMP 3451 Project Phase 4
 * Sophia DiPietro
 * November 21, 2026
 * 
 * MySous
 * 
 * index.php
 * 
 * This file acts as the main entry point for the MySous application. It 
 * initializes the session and directs requests to appropriate controller. 
 * 
 ******************************************************************************/


// Start session management with a session cookie if no session exists
if (session_id() === '') {
    $lifetime = 0;
    $path = '/MySous/web/';
    $domain = '';
    $secure = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    $httponly = true;

    session_set_cookie_params($lifetime, $path, $domain, $secure, $httponly);

    session_start();
}

require_once __DIR__ . '/../app/util/timeDisplay.php';

// Get requested action
$action = filter_input(INPUT_POST, 'action');
if ($action === null) {
    $action = filter_input(INPUT_GET, 'action');
}

if (!is_string($action)) {
    $action = '';
}

// Load the appropriate controller for the requested action
if ($action === 'browse') {
    include __DIR__ . '/../app/home/index.php';

} elseif ($action === 'recipe') {
    include __DIR__ . '/../app/home/index.php';

} elseif ($action === 'cook') {
    include __DIR__ . '/../app/home/index.php';

} elseif ($action === 'show_login' || $action === 'login') {
    include __DIR__ . '/../app/authentication/index.php';

} elseif ($action === 'show_register' || $action === 'register') {
    include __DIR__ . '/../app/authentication/index.php';

} elseif ($action === 'logout') {
    include __DIR__ . '/../app/authentication/index.php';

} elseif ($action === 'update_favourite') {
    include __DIR__ . '/../app/favourites/index.php';

} elseif ($action === 'delete_recipe') {
    include __DIR__ . '/../app/deleteRecipe/index.php';

} elseif ($action === 'add_recipe') {
    include __DIR__ . '/../app/addRecipe/index.php';

} elseif ($action === 'account') {
    include __DIR__ . '/../app/account/index.php';

} elseif ($action === 'my_recipes') {
    include __DIR__ . '/../app/account/index.php';

} elseif ($action === 'favourites') {
    include __DIR__ . '/../app/account/index.php';

} else {
    $action = 'home';
    include __DIR__ . '/../app/home/index.php';
}