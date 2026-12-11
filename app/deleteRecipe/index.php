<?php
/*******************************************************************************
 * COMP 3451 Project Phase 4
 * Sophia DiPietro
 * November 21, 2026
 *
 * MySous - Delete Recipe 
 *
 * index.php
 *
 * This script acts as the controller for the Delete Recipe module of MySous.
 * It processes recipe deletion requests.
 *
 ******************************************************************************/

require_once __DIR__ . '/../model/RecipeDB.php';
require_once __DIR__ . '/../model/UserDB.php';
require_once __DIR__ . '/../util/formInput.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php?action=my_recipes');
    exit();
}

// Check that the user is logged in and redirect to login page if not
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php?action=show_login');
    exit();
}

// Get and validate the submitted recipe ID
$recipeID = filter_var(getPostString('recipe_id'), FILTER_VALIDATE_INT);
if (!is_int($recipeID) || $recipeID < 1) {
    $_SESSION['recipe_delete_error'] = 'Invalid request.';
} else {
    try {
        // Delete recipe from DB
        $imagePaths = RecipeDB::deleteRecipe($recipeID, $_SESSION['user_id']);

        if ($imagePaths === null) {
            $_SESSION['recipe_delete_error'] = 'This recipe is not available to delete.';
        } else {
            UserDB::removeUnusedUploads($imagePaths);
        }
    } catch (Throwable $e) {
        error_log($e);
        $_SESSION['recipe_delete_error'] = 'Could not delete your recipe. Please try again.';
    }
}

// Return to the collection after processing the form.
header('Location: index.php?action=my_recipes');
exit();
