<?php
/*******************************************************************************
 * COMP 3451 Project Phase 4
 * Sophia DiPietro
 * November 21, 2026
 *
 * MySous - View
 *
 * recipe.php
 * 
 * This view displays a recipe with its photo, description, times,
 * categories, ingredients, and instructions. Users can also enter cooking
 * mode from this page using the cooking "Start Cooking" button. 
 *
 ******************************************************************************/

include __DIR__ . '/layout/header.php'; ?>

<main class="recipePage">
    <a class="recipeBackLink" href="index.php?action=browse">
        &larr; Browse Recipes
    </a>

    <?php if ($recipe === null): ?>
        <h1>Recipe not found</h1>
        <p>This recipe may have been removed or is no longer public.</p>
    <?php else: ?>
        <?php
            $imagePath = $recipe->getImagePath();
            $description = $recipe->getDescription();
            $servings = $recipe->getServings();
            $prepTime = $recipe->getPrepTime();
            $cookTime = $recipe->getCookTime();
        ?>

        <section class="recipeOverview">
            <div class="recipeDetailPhotoWrapper">
                <img class="recipeDetailPhoto" src="<?php echo htmlspecialchars($imagePath); ?>"
                    alt="">

                <?php if (isset($_SESSION['user_id'])): ?>
                    <?php
                    if ($isFavourite) {
                        $favouriteLabel = 'Remove ' . $recipe->getName() . ' from favourites';
                        $heartClass = 'fa-solid';
                    } else {
                        $favouriteLabel = 'Save ' . $recipe->getName() . ' to favourites';
                        $heartClass = 'fa-regular';
                    }
                    ?>

                    <button type="button" class="recipeFavouriteButton"
                        aria-pressed="<?php if ($isFavourite) {echo 'true';} else {echo 'false';} ?>"
                        title="<?php echo htmlspecialchars($favouriteLabel); ?>"
                        data-recipe-id="<?php echo (int) $recipe->getID() ?>"
                        data-recipe-name="<?php echo htmlspecialchars($recipe->getName()); ?>"
                    >
                        <i class="<?php echo $heartClass; ?> fa-heart"></i>
                    </button>
                <?php endif; ?>
            </div>

            <div class="recipeOverviewContent">
                <h1 id="recipeTitle">
                    <?php echo htmlspecialchars($recipe->getName()); ?>
                </h1>

                <?php if ($description !== null && $description !== ''): ?>
                    <p class="recipeDescription">
                        <?php echo htmlspecialchars($description); ?>
                    </p>
                <?php endif; ?>

                <div class="recipeFactsRow">
                    <dl class="recipeFacts">
                        <?php if ($servings !== null): ?>
                            <div>
                                <dt>Servings</dt>
                                <dd><?php echo $servings; ?></dd>
                            </div>
                        <?php endif; ?>

                        <?php if ($prepTime !== null): ?>
                            <div>
                                <dt>Prep time</dt>
                                <dd><?php echo formatTime($prepTime); ?></dd>
                            </div>
                        <?php endif; ?>

                        <?php if ($cookTime !== null): ?>
                            <div>
                                <dt>Cook time</dt>
                                <dd><?php echo formatTime($cookTime); ?></dd>
                            </div>
                        <?php endif; ?>
                    </dl>
                </div>

                <?php if (!empty($recipe->getCategories())): ?>
                    <div class="recipeTagGroup">
                        <h2>Categories</h2>
                        <ul class="recipeTags">
                            <?php foreach ($recipe->getCategories() as $category): ?>
                                <li>
                                    <?php echo htmlspecialchars($category); ?>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <?php if (!empty($recipe->getDietaryRestrictions()) || !empty($steps)): ?>
                    <div class="recipeDietaryRow">
                        <?php if (!empty($recipe->getDietaryRestrictions())): ?>
                            <div class="recipeTagGroup">
                                <h2>Dietary preferences</h2>
                                <ul class="recipeTags">
                                    <?php foreach ($recipe->getDietaryRestrictions() as $restriction): ?>
                                        <li>
                                            <?php echo htmlspecialchars($restriction); ?>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        <?php endif; ?>

                        <?php if (!empty($steps)): ?>
                            <a
                                class="homeHeroLink recipeStartCooking"
                                href="index.php?action=cook&amp;id=<?php echo (int) $recipe->getID(); ?>"
                            >
                                Start Cooking &rarr;
                            </a>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
        </section>

         <div class="recipeDetails">
            <section class="recipeIngredients">
                <h2 id="ingredientsTitle">Ingredients</h2>

                <?php if (empty($ingredients)): ?>
                    <p>No ingredients have been added yet.</p>
                <?php else: ?>
                    <ul>
                        <?php foreach ($ingredients as $ingredient): ?>
                            <?php
                                $amount = $ingredient->getAmount();
                                $unit = $ingredient->getUnit();
                            ?>

                            <li>
                                <?php if ($amount !== null && $amount !== ''): ?>
                                    <?php echo htmlspecialchars($amount); ?>
                                <?php endif; ?>

                                <?php if ($unit !== null && $unit !== ''): ?>
                                    <?php echo htmlspecialchars($unit); ?>
                                <?php endif; ?>

                                <?php echo htmlspecialchars($ingredient->getName()); ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </section>

            <section class="recipeInstructions">
                <h2 id="instructionsTitle">Instructions</h2>

                <?php if (empty($steps)): ?>
                    <p>No instructions have been added yet.</p>
                <?php else: ?>
                    <ol>
                        <?php foreach ($steps as $step): ?>
                            <li value="<?php echo (int) $step->getStepNumber(); ?>">
                                <?php echo htmlspecialchars($step->getInstruction()); ?>
                            </li>
                        <?php endforeach; ?>
                    </ol>
                <?php endif; ?>
            </section>
        </div>
    <?php endif; ?>
</main>

<?php if ($recipe !== null && isset($_SESSION['user_id'])): ?>
    <script src="resources/javascript/favourites.js" defer></script>
<?php endif; ?>

<?php include __DIR__ . '/layout/footer.php'; ?>
