<?php
/*******************************************************************************
 * COMP 3451 Project Phase 4
 * Sophia DiPietro
 * November 21, 2026
 *
 * MySous - Authentication
 *
 * index.php
 *
 * This script acts as the controller for the Authentication module of the MySous
 * application. It handles incoming user requests, validates input, performs 
 * database operations, and loads the appropriate view. 
 *
 ******************************************************************************/

require_once __DIR__ . '/../model/Validate.php';
require_once __DIR__ . '/../model/UserDB.php';
require_once __DIR__ . '/../util/formInput.php';

// Create Validate object and set up fields that will be validated
$validate = new Validate();
$fields = $validate->getFields();
$fieldNames = ['username', 'email', 'password', 'confirmPassword'];

foreach ($fieldNames as $name) {
    $fields->addField($name);
}

// Get requested action
$action = filter_input(INPUT_POST, 'action');
if ($action === null) {
    $action = filter_input(INPUT_GET, 'action');
}

if (!is_string($action) || $action === '') {
    $action = 'show_login';
}

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    if ($action === 'login') {
        $action = 'show_login';
    } else if ($action === 'register') {
        $action = 'show_register';
    }
}

// Redirect authenticated users to the homepage
if (isset($_SESSION['user_id']) && $action !== 'logout') {
    header('Location: index.php');
    exit();
}

$formError = '';

// Display login form
if ($action === 'show_login') {
    $pageTitle = 'Log in | MySous';
    $email = '';
    include __DIR__ . '/../view/login.php';

// Process the submitted login form
} else if ($action === 'login') {
    // Only accept POST requests
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        header('Allow: POST');
        exit('Please use the Log in form.');
    }

    $pageTitle = 'Log in | MySous';
    $email = trim(getPostString('email'));
    $password = getPostString('password');

    $validate->email('email', $email, true);
    $validate->text('password', $password, true);

    if ($fields->hasErrors()) {
        include __DIR__ . '/../view/login.php';
        exit();
    }

    $user = UserDB::getUserByEmail($email);
    if ($user === null || !password_verify($password, $user->getPasswordHash())) {
        $fields->getField('password')->setErrorMessage('Invalid email or password.');
        include __DIR__ . '/../view/login.php';
        exit();
    }

    // Update session and return to homepage
    session_regenerate_id(true);
    $_SESSION['user_id'] = (int) $user->getID();
    $_SESSION['username'] = $user->getUsername();
    header('Location: index.php');
    exit();

// Display registration form
} else if ($action === 'show_register') {
    $pageTitle = 'Sign up | MySous';
    $username = '';
    $email = '';
    include __DIR__ . '/../view/register.php';

// Process the submitted registration form
} else if ($action === 'register') {
    // Only accept POST requests
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        header('Allow: POST');
        exit('Please use the Sign up form.');
    }

    $pageTitle = 'Sign up | MySous';
    $username = trim(getPostString('username'));
    $email = trim(getPostString('email'));
    $password = getPostString('password');
    $confirmPassword = getPostString('confirmPassword');

    $validate->text('username', $username, true, 3, 50);
    if (!$fields->getField('username')->hasError()) {
        $validate->pattern('username', $username, '/^[A-Za-z0-9_]+$/',
            'Use letters, numbers, and underscores only.');
    }
    $validate->email('email', $email, true);
    $validate->password('password', $password, true);
    $validate->text('confirmPassword', $confirmPassword, true);

    if (!$fields->getField('confirmPassword')->hasError() 
    && $confirmPassword !== $password) {
        $fields->getField('confirmPassword')->setErrorMessage('Passwords must match.');
    }

    if ($fields->hasErrors()) {
        include __DIR__ . '/../view/register.php';
        exit();
    }

    // Add the user to the DB
    try {
        // Check for duplicate emails and usernames
        if (UserDB::usernameExists($username)) {
            $fields->getField('username')->setErrorMessage('This username is already in use.');
        }
        if (UserDB::emailExists($email)) {
            $fields->getField('email')->setErrorMessage('This email is already in use.');
        }
        if ($fields->hasErrors()) {
            include __DIR__ . '/../view/register.php';
            exit();
        }

        $userCreated = UserDB::addUser($username, $email, $password);
        if (!$userCreated) {
            $formError = 'Your account could not be created. Please try again.';
            include __DIR__ . '/../view/register.php';
            exit();
        }

        // Get new user from DB and update session
        $user = UserDB::getUserByEmail($email);
        if ($user === null) {
            $formError = 'Your account was created. Please log in.';
            include __DIR__ . '/../view/register.php';
            exit();
        }
        session_regenerate_id(true);
        $_SESSION['user_id'] = (int) $user->getID();
        $_SESSION['username'] = $user->getUsername();
        header('Location: index.php');
        exit();

    } catch (PDOException $e) {
        error_log($e);
        $formError = 'Your account could not be created. Please try again later.';
        include __DIR__ . '/../view/register.php';
    }

// Process logout requests
} else if ($action === 'logout') {
    // Only accept POST requests
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        header('Allow: POST');
        exit('Please use the Log out button to log out.');
    }

    // Clear session data and destroy session on server
    $_SESSION = [];
    session_destroy();

    // Remove session cookie from browser
    $name = session_name();
    $expire = strtotime('-1 year');
    $params = session_get_cookie_params();
    $path = $params['path'];
    $domain = $params['domain'];
    $secure = $params['secure'];
    $httponly = $params['httponly'];

    setcookie($name, '', $expire, $path, $domain, $secure, $httponly);

    // Go back to home page
    header('Location: index.php');
    exit();
}
