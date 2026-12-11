<?php
/*******************************************************************************
 * COMP 3451 Project Phase 4
 * Sophia DiPietro
 * November 21, 2026
 *
 * MySous - View
 *
 * recipeCard.php
 *
 * Displays a linked recipe card.
 *
 ******************************************************************************/

$recipeID = (int) $recipe->getID();
$recipeName = $recipe->getName();
$isFavourite = false;

if ($cardAction === 'favourite') {
    $isFavourite = in_array($recipeID, $favouriteRecipeIDs, true);
}

if ($isFavourite) {
    $favouriteLabel = 'Remove ' . $recipeName . ' from favourites';
} else {
    $favouriteLabel = 'Save ' . $recipeName . ' to favourites';
}

$imagePath = $recipe->getImagePath();
$prepTime = $recipe->getPrepTime();
$cookTime = $recipe->getCookTime();

if ($prepTime !== null && $cookTime !== null) {
    $totalTime = $prepTime + $cookTime;
} else {
    $totalTime = null;
}
?>

<div class="browseCardWrapper">
    <a
        class="recipeCard recipeCardLink"
        href="index.php?action=recipe&amp;id=<?php echo $recipeID; ?>"
    >
        <img class="recipeCardPhoto" src="<?php echo htmlspecialchars($imagePath); ?>"
            alt="" loading="lazy">

        <div class="recipeCardBody">
            <h3><?php echo htmlspecialchars($recipeName); ?></h3>

            <?php if ($totalTime !== null): ?>
                <p><i class="fa-regular fa-clock"></i> <?php echo formatTime($totalTime); ?></p>
            <?php endif; ?>
        </div>
    </a>

    <?php if (isset($_SESSION['user_id'])): ?>
        <?php if ($cardAction === 'delete'): ?>
            <button type="button" class="recipeDeleteButton"
                title="Delete recipe"
                data-recipe-id="<?php echo $recipeID; ?>"
                data-recipe-name="<?php echo htmlspecialchars($recipeName); ?>"
            >
                <i class="fa-solid fa-trash-can"></i>
            </button>

        <?php elseif ($cardAction === 'favourite'): ?>
            <button type="button" class="recipeFavouriteButton"
                aria-pressed="<?php if ($isFavourite) { echo 'true'; } else { echo 'false'; } ?>"
                title="<?php echo htmlspecialchars($favouriteLabel); ?>"
                data-recipe-id="<?php echo $recipeID; ?>"
                data-recipe-name="<?php echo htmlspecialchars($recipeName); ?>"
            >
                <?php if ($isFavourite): ?>
                    <i class="fa-solid fa-heart"></i>
                <?php else: ?>
                    <i class="fa-regular fa-heart"></i>
                <?php endif; ?>
            </button>
        <?php endif; ?>
    <?php endif; ?>
</div>