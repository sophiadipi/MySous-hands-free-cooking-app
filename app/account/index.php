<?php
/*******************************************************************************
 * COMP 3451 Project Phase 4
 * Sophia DiPietro
 * November 21, 2026
 *
 * MySous - Account
 *
 * index.php
 *
 * This script acts as the controller for the Account module of the MySous 
 * application. It handles incoming user requests, performs database operations, 
 * and allows users to manage their account details.
 *
 ******************************************************************************/

require_once __DIR__ . '/../model/Validate.php';
require_once __DIR__ . '/../model/RecipeDB.php';
require_once __DIR__ . '/../model/UserDB.php';
require_once __DIR__ . '/../util/authentication.php';
require_once __DIR__ . '/../util/formInput.php';

/* Store a success message and redirect after the POST */
function accountSaved($message) {
    $_SESSION['account_success'] = $message;
    header('Location: index.php?action=account');
    exit();
}

// Get requested action
if (!isset($action) || !is_string($action) || $action === '') {
    $action = filter_input(INPUT_GET, 'action');

    if (!is_string($action) || $action === '') {
        $action = 'account';
    }
}

// Display account forms and process requested updates
if ($action === 'account') {
    requireLogin();

    $userID = (int) $_SESSION['user_id'];
    $user = UserDB::getUserByID($userID);

    if ($user === null) {
        unset($_SESSION['user_id'], $_SESSION['username']);
        header('Location: index.php?action=show_login');
        exit();
    }

    $pageTitle = 'My Account | MySous';
    $username = $user->getUsername();
    $email = $user->getEmail();
    $formError = '';
    $successMessage = '';
    $operation = '';
    $deleteConfirmed = false;

    // Create Validate object and set up fields that will be validated
    $validate = new Validate();
    $fields = $validate->getFields();
    $fieldNames = ['username', 'email', 'detailsPassword', 'currentPassword',
                   'newPassword', 'confirmPassword', 'deletePassword',
                   'deleteConfirmed'];

    foreach ($fieldNames as $name) {
        $fields->addField($name);
    }

    // Read and clear stored success message before redirect
    if (isset($_SESSION['account_success'])
        && is_string($_SESSION['account_success'])) {
        $successMessage = $_SESSION['account_success'];
    }
    unset($_SESSION['account_success']);

    // Process requested operation
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $successMessage = '';
        $operation = getPostString('operation');

        try {
            if ($operation === 'details') {
                $username = trim(getPostString('username'));
                $email = $user->getEmail();
                $validate->text('username', $username, true, 3, 50);

                // Validate the new username
                if (!$fields->getField('username')->hasError()) {
                    $validate->pattern('username', $username,
                        '/^[A-Za-z0-9_]+$/',
                        'Use letters, numbers, and underscores only.');
                }

                // Verify password before updating account details
                checkAccountPassword($fields, 'detailsPassword', $user);

                // Check for duplicate usernames
                if (!$fields->getField('username')->hasError() 
                && UserDB::usernameInUse($username, $userID)) {
                    $fields->getField('username')->setErrorMessage(
                        'This username is already in use.');
                }

                // Save account details and update session array values
                if (!$fields->hasErrors()) {
                    UserDB::updateDetails($userID, $username, $email,
                        $user->getPasswordHash());
                    $_SESSION['username'] = $username;
                    accountSaved('Your account details have been updated.');
                }

            } elseif ($operation === 'password') {
                // Verify current password and get new password
                checkAccountPassword($fields, 'currentPassword', $user);
                $password = getPostString('newPassword');
                $confirmPassword = getPostString('confirmPassword');

                // Validate new password 
                $validate->password('newPassword', $password, true);
                $validate->text('confirmPassword', $confirmPassword, true);

                // Ensure the password and confirm password inputs match
                if (!$fields->getField('confirmPassword')->hasError()
                    && $password !== $confirmPassword) {
                    $fields->getField('confirmPassword')->setErrorMessage(
                        'Passwords must match.');
                }

                // Prevent reuse of current password
                if (!$fields->getField('newPassword')->hasError()
                    && password_verify($password, $user->getPasswordHash())) {
                    $fields->getField('newPassword')->setErrorMessage(
                        'Choose a different password from your current one.');
                }

                // Update password and replace session ID
                if (!$fields->hasErrors()) {
                    UserDB::updatePassword($userID, $password, $user->getPasswordHash());
                    session_regenerate_id(true);
                    accountSaved('Your password has been updated.');
                }

            } elseif ($operation === 'delete') {
                // Verify password before deleting account
                checkAccountPassword($fields, 'deletePassword', $user);

                // Ensure the confirmation checkbox was selected
                $deleteConfirmed = false; 
                if (getPostString('deleteConfirmed') === '1') {
                    $deleteConfirmed = true;
                }

                if (!$deleteConfirmed) {
                    $fields->getField('deleteConfirmed')->setErrorMessage(
                        'Select the checkbox to confirm account deletion.');
                }

                // Delete the account and remove uploaded images
                if (!$fields->hasErrors()) {
                    $images = UserDB::deleteAccount($userID, $user->getPasswordHash());
                    UserDB::removeUnusedUploads($images);

                    // Clear session data and destroy session on server
                    $_SESSION = array();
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
            }

        } catch (Throwable $e) {
            error_log((string) $e);
            $formError = 'Your changes could not be saved. Please try again.';
        }
    }

    include __DIR__ . '/../view/account.php';

// Display the user's uploaded recipes
} else if ($action === 'my_recipes') {
    requireLogin();

    $pageTitle = 'My Recipes | MySous';
    $collectionTitle = 'My Recipes';
    $collectionDescription = 'View your recipes or add something new to your collection.';
    $collectionEmptyMessage = "You haven't uploaded any recipes yet.";
    $showAddRecipe = true; 

    $recipes = RecipeDB::getRecipesByUserID($_SESSION['user_id']);        
         
    include __DIR__ . '/../view/accountRecipes.php';

// Display the user's favourites
} else if ($action === 'favourites') {
    requireLogin();

    $pageTitle = 'Favourites | MySous';
    $collectionTitle = 'Favourites';
    $collectionDescription = 'Your saved recipes, all in one place.';
    $collectionEmptyMessage = "You haven't favourited any recipes yet.";
    $showAddRecipe = false;

    $recipes = RecipeDB::getFavouritesByUserID((int) $_SESSION['user_id']);

    include __DIR__ . '/../view/accountRecipes.php';
}
