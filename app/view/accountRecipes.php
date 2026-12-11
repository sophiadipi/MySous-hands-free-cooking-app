<?php
/*******************************************************************************
 * COMP 3451 Project Phase 4
 * Sophia DiPietro
 * November 21, 2026
 *
 * MySous - View
 *
 * accountRecipes.php
 *
 * This file acts as the view for the My Recipes and Favourites pages of the
 * MySous application.
 *
 ******************************************************************************/

// Prevent direct access to this view. Must be loaded through the controller.
if (empty($_SESSION['user_id'])|| !isset($recipes, $collectionTitle)) {
    header('Location: /MySous/web/index.php?action=show_login');
    exit();
}

$showFavouriteButtons = !$showAddRecipe;
$favouriteRecipeIDs = [];

if ($showAddRecipe) {
    $cardAction = 'delete';
} else {
    $cardAction = 'favourite';

    foreach ($recipes as $recipe) {
        $favouriteRecipeIDs[] = (int) $recipe->getID();
    }
}

include __DIR__ . '/layout/header.php';
?>

<main class="accountCollectionPage">
    <a class="accountBackLink" href="index.php?action=account">
        &larr; My Account
    </a>

    <div class="accountPageHeading">
        <div>
            <h1><?php echo htmlspecialchars($collectionTitle); ?></h1>
            <p><?php echo htmlspecialchars($collectionDescription); ?></p>
        </div>

        <?php if ($showAddRecipe): ?>
            <a class="accountButton" href="index.php?action=add_recipe">
                <i class="fa-solid fa-plus"></i>Add New Recipe
            </a>
        <?php endif; ?>
    </div>

    <?php if ($showAddRecipe && isset($_SESSION['recipe_delete_error'])): ?>
        <p class="accountNotice accountNoticeError">
            <?php echo htmlspecialchars($_SESSION['recipe_delete_error']); ?>
        </p>
        <?php unset($_SESSION['recipe_delete_error']); ?>
    <?php endif; ?>

    <?php if (empty($recipes)): ?>
        <div class="accountCollectionEmpty">
            <p><?php echo htmlspecialchars($collectionEmptyMessage); ?></p>

            <?php if (!$showAddRecipe): ?>
                <a class="accountButton" href="index.php?action=browse">
                    Browse recipes
                </a>
            <?php endif; ?>
        </div>

    <?php else: ?>
        <div class="recipeGrid">
            <?php foreach ($recipes as $recipe): ?>
                <?php include __DIR__ . '/layout/recipeCard.php'; ?>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <?php if ($showAddRecipe): ?>
        <dialog class="cookingDialog accountDeleteDialog" id="deleteRecipeDialog">
            <h2 id="deleteRecipeTitle">Delete recipe?</h2>
            <p id="deleteRecipeDescription"></p>

            <form id="deleteRecipeForm" method="post" action="index.php?action=delete_recipe">
                <input type="hidden" name="recipe_id" id="deleteRecipeID">
                <div class="accountDeleteDialogActions">
                    <button type="button" id="cancelDeleteRecipe">Cancel</button>
                    <button type="submit" class="cookingPrimaryButton" id="confirmDeleteRecipe">Delete recipe</button>
                </div>
            </form>
        </dialog>
    <?php endif; ?>
</main>

<?php if ($showAddRecipe): ?>
    <script src="resources/javascript/deleteRecipe.js" defer></script>
<?php endif; ?>

<?php if ($showFavouriteButtons): ?>
    <script src="resources/javascript/favourites.js" defer></script>
<?php endif; ?>

<?php include __DIR__ . '/layout/footer.php'; ?>