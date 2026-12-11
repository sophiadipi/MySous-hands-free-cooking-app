<?php
/*******************************************************************************
 * COMP 3451 Project Phase 4
 * Sophia DiPietro
 * November 21, 2026
 *
 * MySous - Favourites
 *
 * index.php
 *
 * This script acts as the controller for the Favourites module of the MySous 
 * application. It handles incoming user requests, performs database operations,
 * and allows users to save or remove favourites. 
 * 
 ******************************************************************************/

require_once __DIR__ . '/../model/RecipeDB.php';
require_once __DIR__ . '/../util/formInput.php';

/* Return a response to the browser */
function respond($status, $message = 'Could not update your favourites. Please try again.') {
    http_response_code($status);
    header('Content-Type: text/plain; charset=UTF-8');
    header('Cache-Control: no-store');
    echo $message;
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    respond(405);
}

// Ensure user is authenticated before updating favourites
if (!isset($_SESSION['user_id'])) {
    respond(401);
}

// Read submitted recipe ID and requested operation
$recipeID = filter_var(getPostString('recipe_id'), FILTER_VALIDATE_INT);
$operation = getPostString('operation');

// Ensure recipe ID is an int > 0 and requested operation is valid
if (!is_int($recipeID) || $recipeID < 1 || !in_array($operation, ['save', 'remove'], true)) {
    respond(400);
}

$userID = (int) $_SESSION['user_id'];

try {
    // Ensure the recipe is public or belongs to current user
    if (!RecipeDB::canAccessRecipe($userID, $recipeID)) {
        respond(404);
    }

    // Save or remove the favourite
    if ($operation === 'save') {
        RecipeDB::addFavourite($userID, $recipeID);
    } else {
        RecipeDB::removeFavourite($userID, $recipeID);
    }

    // Ensure favourite is saved correctly in DB
    $saved = RecipeDB::isFavourite($userID, $recipeID);

    // Ensure the DB state matches the requested operation
    $shouldBeSaved = false;
    if ($operation === 'save') {
        $shouldBeSaved = true;
    }

    if ($saved !== $shouldBeSaved) {
        throw new RuntimeException('Favourite update failed.');
    }

    // Send state to JS
    if ($saved) {
        respond(200, 'saved');
    } else {
        respond(200, 'removed');
    }
    
} catch (Throwable $e) {
    error_log($e);
    respond(500);
}

