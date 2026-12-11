<?php
/*******************************************************************************
 * COMP 3451 Project Phase 4
 * Sophia DiPietro
 * November 21, 2026
 *
 * MySous - Home
 * 
 * index.php
 *
 * This script acts as the controller for the Home module of the MySous 
 * application. It handles incoming user requests, performs database operations,
 * and loads the appropriate view.
 * 
 ******************************************************************************/

require_once __DIR__ . '/../model/RecipeDB.php';

// Get requested action
if (!isset($action) || !is_string($action) || $action === '') {
    $action = filter_input(INPUT_GET, 'action');
    if (!is_string($action) || $action === '') {
        $action = 'home';
    }
}

// Display browse recipes page
if ($action === 'browse') {
    $pageTitle = 'Browse Recipes | MySous';

    $search = filter_input(INPUT_GET, 'query');

    if (is_string($search)) {
        $search = trim($search);
    } else {
        $search = '';
    }

    // Read selected category labels 
    $selectedCats = filter_input(INPUT_GET, 'categories', FILTER_DEFAULT, FILTER_REQUIRE_ARRAY);
    if (!is_array($selectedCats)) {
        $selectedCats = [];
    }

    // Read selected dietary preferences
    $selectedDiets = filter_input(INPUT_GET, 'dietary_restrictions', FILTER_DEFAULT, FILTER_REQUIRE_ARRAY);
    if (!is_array($selectedDiets)) {
        $selectedDiets = [];
    }

    $hasFilters = false;
    if ($search !== '' || !empty($selectedCats) || !empty($selectedDiets)) {
        $hasFilters = true;
    }

    // Load categories and dietary restrictions from database
    $categories = RecipeDB::getCategoryNames();
    $dietaryRestrictions = RecipeDB::getDietaryRestrictionNames();

    // Find recipes that match the search selected filters
    $recipes = RecipeDB::searchAndFilterPublicRecipes($search, $selectedCats, $selectedDiets);

    // Show up to 24 recipes per page
    $recipesPerPage = 24;
    $totalRecipes = count($recipes);
    $totalPages = max(1, (int) ceil($totalRecipes / $recipesPerPage));

    // Validate the requested page and ensure it is in range
    $currentPage = 1;
    $requestedPage = filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT);
    if (is_int($requestedPage) && $requestedPage >= 1) {
        $currentPage = min($requestedPage, $totalPages);
    }

    // Keep only the current page and calculate the displayed result range
    $offset = ($currentPage - 1) * $recipesPerPage;
    $recipes = array_slice($recipes, $offset, $recipesPerPage);

    if ($totalRecipes > 0) {
        $firstRecipe = $offset + 1;
        $lastRecipe = $offset + count($recipes);
    } else {
        $firstRecipe = 0;
        $lastRecipe = 0;
    }

    // Keep the search and filters when changing pages
    $paginationParams = ['action' => 'browse', 
                         'query' => $search, 
                         'categories' => $selectedCats, 
                         'dietary_restrictions' => $selectedDiets];

    // Build the Previous link
    $previousPageParams = $paginationParams;
    $previousPageParams['page'] = max(1, $currentPage - 1);

    $previousPageURL = 'index.php?' . http_build_query($previousPageParams);

    // Build the Next link
    $nextPageParams = $paginationParams;
    $nextPageParams['page'] = min($totalPages, $currentPage + 1);

    $nextPageURL = 'index.php?' . http_build_query($nextPageParams);

    // Load saved IDs so cards show correct heart state
    $favouriteRecipeIDs = [];

    if (isset($_SESSION['user_id'])) {
        $favouriteRecipeIDs = RecipeDB::getFavouriteRecipeIDs((int) $_SESSION['user_id']);
    }

    include __DIR__ . '/../view/browse.php';

} else if ($action === 'recipe') {
    // Get requested recipe ID
    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

    $recipe = null;
    $userID = null;
    $ingredients = [];
    $steps = [];
    $isFavourite = false;

    if (isset($_SESSION['user_id'])) {
        $userID = (int) $_SESSION['user_id'];
    }

    // Retrieve only a public recipe or a private recipe owned by this user
    if (is_int($id) && $id >= 1) {
        $recipe = RecipeDB::getAccessibleRecipeByID($id, $userID);
    }

    if ($recipe === null) {
        http_response_code(404);
        $pageTitle = 'Recipe not found | MySous';
    } else {
        $pageTitle = $recipe->getName() . ' | MySous';

        // Get recipe ingredients and steps from DB
        $ingredients = RecipeDB::getIngredientsByRecipeID($recipe->getID());
        $steps = RecipeDB::getStepsByRecipeID($recipe->getID());

        // Check if user has this recipe favourited
        if ($userID !== null) {
            $isFavourite = RecipeDB::isFavourite($userID, $recipe->getID());
        }
    }

    include __DIR__ . '/../view/recipe.php';

} else if ($action === 'cook') {
    // Get requested recipe ID
    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

    $recipe = null;
    $userID = null;

    if (isset($_SESSION['user_id'])) {
        $userID = (int) $_SESSION['user_id'];
    }

    // Retrieve only a public recipe or a private recipe owned by this user
    if (is_int($id) && $id >= 1) {
        $recipe = RecipeDB::getAccessibleRecipeByID($id, $userID);
    }

    if ($recipe === null) {
        http_response_code(404);
        $pageTitle = 'Recipe not found | MySous';
        $ingredients = [];
        $steps = [];

        include __DIR__ . '/../view/recipe.php';
        return;
    }

    $pageTitle = 'Cooking Mode | MySous';

    // Get recipe ingredients and steps from DB
    $ingredients = RecipeDB::getIngredientsByRecipeID($recipe->getID());
    $steps = RecipeDB::getStepsByRecipeID($recipe->getID());

    include __DIR__ . '/../view/cook.php';

} else if ($action === 'home') {
    $pageTitle = 'MySous';

    // Get public recipes from DB
    $recipes = RecipeDB::getPublicRecipes();

    // Randomize the public homepage preview and limit to three cards
    shuffle($recipes);
    $recipes = array_slice($recipes, 0, 3);

    $userID = null;
    $myRecipes = [];
    $favourites = [];
    $favouriteRecipeIDs = [];

    if (isset($_SESSION['user_id'])) {
        $userID = (int) $_SESSION['user_id'];

        // Get current user's recipes and favourites from DB
        $myRecipes = RecipeDB::getRecipesByUserID($userID);
        $favourites = RecipeDB::getFavouritesByUserID($userID);

        foreach ($favourites as $recipe) {
            $favouriteRecipeIDs[] = (int) $recipe->getID();
        }
    }

    include __DIR__ . '/../view/home.php';
}
